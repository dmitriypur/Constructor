<?php

namespace App\Actions;

use App\Models\Closed;
use App\Models\Coating;
use App\Models\Color;
use App\Models\Decor;
use App\Models\DecorOption;
use App\Models\Threshold;
use App\Models\Type;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ConstructorQuote
{
    // The catalog stores shared inner decor under this hidden coating.
    private const SHARED_INNER_DECOR_COATING = 21;
    private const CACHE_PREFIX = 'constructor-quote:';

    public function confirm(array $selection): array
    {
        $items = DB::transaction(fn () => $this->catalogItems($selection));
        $total = array_sum(array_column($items, 'price'));
        if (!is_int($total)) {
            throw $this->invalid('total', 'Не удалось рассчитать стоимость комплектации.');
        }

        $id = (string) Str::uuid();
        $quote = ['confirmation_id' => $id, 'total' => $total, 'items' => $items];
        Cache::put(self::CACHE_PREFIX.$id, $quote, now()->addDay());

        return $quote;
    }

    public function confirmed(string $id): array
    {
        return Cache::get(self::CACHE_PREFIX.$id)
            ?? throw $this->invalid('confirmation_id', 'Подтвердите стоимость комплектации заново.');
    }

    private function catalogItems(array $selection): array
    {
        $typeId = (int) $selection['type_id'];
        $type = Type::find($typeId) ?? throw $this->invalid('type_id');

        $items = [$this->item($type, 'type_id', 'assignment', 'Назначение двери')];
        array_push($items, ...$this->panel($selection, $typeId, 1));
        array_push($items, ...$this->options($selection['decor_options'] ?? [], 'decor_options', $typeId));

        if (isset($selection['threshold_id'])) {
            $threshold = Threshold::visible()->where('type_id', $typeId)->find($selection['threshold_id'])
                ?? throw $this->invalid('threshold_id');
            $items[] = $this->item($threshold, 'threshold_id', 'threshold', 'Порог', $threshold->photo);
        }

        array_push($items, ...$this->panel($selection, $typeId, 2));
        array_push($items, ...$this->hardware($selection, $typeId));
        array_push($items, ...$this->options($selection['fitting_options'] ?? [], 'fitting_options', $typeId));

        return $items;
    }

    private function panel(array $selection, int $typeId, int $side): array
    {
        $prefix = $side === 1 ? 'out' : 'in';
        $label = $side === 1 ? 'внешней панели' : 'внутренней панели';
        $coatingField = $prefix.'_coating_id';
        $colorField = $prefix.'_color_id';
        $decorField = $prefix.'_decor_id';

        $coating = Coating::where('type_id', $typeId)->where('sides_id', $side)
            ->where(fn ($query) => $query->where('visible', '!=', 0)->orWhereNull('visible'))
            ->find($selection[$coatingField]) ?? throw $this->invalid($coatingField);
        $items = [$this->item($coating, $coatingField, $prefix.'-coating', 'Покрытие '.$label)];

        $colorCategoryIds = $coating->colorCat()->withVisibleColors()->where('sides_id', $side)->pluck('id');
        if ($colorCategoryIds->isNotEmpty() || isset($selection[$colorField])) {
            $color = Color::visible()->where('sides_id', $side)->whereIn('color_category_id', $colorCategoryIds)
                ->find($selection[$colorField] ?? null) ?? throw $this->invalid($colorField, 'Выберите цвет для покрытия.');
            $items[] = $this->item($color, $colorField, $prefix.'-color', 'Цвет '.$label, $color->photo);
        }

        if (isset($selection[$decorField])) {
            $decor = Decor::visible()->with('decor_category')->where('sides_id', $side)->find($selection[$decorField]);
            $category = $decor?->decor_category;
            $matchingCoating = (int) $category?->coating_id === $coating->id;
            $sharedInnerDecor = $side === 2 && (int) $category?->coating_id === self::SHARED_INNER_DECOR_COATING;
            if ((int) $category?->sides_id !== $side
                || ($category->type_id !== null && (int) $category->type_id !== $typeId)
                || (!$matchingCoating && !$sharedInnerDecor)) {
                throw $this->invalid($decorField);
            }
            $items[] = $this->item($decor, $decorField, $prefix.'-decor', 'Декор '.$label, $decor->photo);
        }

        return $items;
    }

    private function hardware(array $selection, int $typeId): array
    {
        $items = [];
        $lock = null;
        if (isset($selection['closed_id'])) {
            $lock = $this->fitting($typeId, $selection['closed_id'], 'closed', 1);
            if ((int) $lock->two_closed + 1 !== (int) $selection['lock_count']) {
                throw $this->invalid('closed_id', 'Выберите замок для указанного количества замков.');
            }
            $items[] = $this->item($lock, 'closed_id', 'closed', $lock->fitting_categories->name,
                [$lock->out_photo, $lock->in_photo]);
        }

        if (isset($selection['doorknob_id'])) {
            if ((bool) $lock?->electro) {
                throw $this->invalid('doorknob_id', 'Для электронного замка отдельная ручка недоступна.');
            }
            $handle = $this->fitting($typeId, $selection['doorknob_id'], 'doorknob', 5);
            $items[] = $this->item($handle, 'doorknob_id', 'doorknob', $handle->fitting_categories->name,
                [$handle->out_photo, $handle->in_photo]);
        }

        return $items;
    }

    private function fitting(int $typeId, int $id, string $name, int $category): Closed
    {
        return Closed::visible()->where('type_id', $typeId)->where('name', $name)->where('fitting_categories_id', $category)
            ->whereHas('fitting_categories')->with('fitting_categories')->find($id)
            ?? throw $this->invalid($name.'_id');
    }

    private function options(array $selections, string $field, int $typeId): array
    {
        $isDecor = $field === 'decor_options';
        $items = [];
        foreach ($selections as $key => $selection) {
            $path = $field.'.'.$key;
            $group = $isDecor
                ? DecorOption::visible()->find($selection['id'])
                : Closed::visible()->where('fitting_categories_id', 3)->whereHas('fitting_categories')
                    ->where(fn ($query) => $query->whereNull('type_id')->orWhere('type_id', $typeId))
                    ->find($selection['id']);
            if (!$group) {
                throw $this->invalid($path.'.id');
            }

            $name = $isDecor ? $group->type : $group->name;
            if (isset($items[$name])) {
                throw $this->invalid($path.'.id', 'Выберите только один вариант для каждой опции.');
            }
            $index = (int) $selection['index'];
            $option = $group->options[$index] ?? null;
            if (!$option) {
                throw $this->invalid($path.'.index');
            }

            $value = $selection['value'] ?? null;
            $title = match ($option['type'] ?? null) {
                'radio' => $value === null ? $option['name'] : throw $this->invalid($path.'.value'),
                'text' => $value ?? throw $this->invalid($path.'.value', 'Введите размеры.'),
                default => throw $this->invalid($path.'.index'),
            };
            $items[$name] = [
                'id' => $group->id,
                'type' => $name,
                'category' => $group->title,
                'title' => $title,
                'option_index' => $index,
                'price' => $this->price($option['price'] ?? null, $path.'.index'),
            ];
        }

        return array_values($items);
    }

    private function item(Model $model, string $field, string $type, string $category, string|array|null $photo = null): array
    {
        return [
            'id' => $model->id,
            'type' => $type,
            'category' => $category,
            'title' => $model->title,
            'price' => $this->price($model->price, $field),
            'photo' => $photo,
        ];
    }

    private function price(mixed $value, string $field): int
    {
        // Existing free positions can have an empty price in the catalog.
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_int($value) && $value >= 0) {
            return $value;
        }

        if (is_string($value) && ctype_digit($value)) {
            $digits = ltrim($value, '0') ?: '0';
            $rubles = filter_var($digits, FILTER_VALIDATE_INT);
            if ($rubles !== false) {
                return $rubles;
            }
        }

        throw $this->invalid($field, 'Для выбранной позиции в каталоге указана некорректная цена.');
    }

    private function invalid(string $field, string $message = 'Выбранная позиция недоступна для этой комплектации.'): ValidationException
    {
        return ValidationException::withMessages([$field => $message]);
    }
}
