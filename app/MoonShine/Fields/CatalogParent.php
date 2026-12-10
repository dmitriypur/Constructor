<?php

namespace App\MoonShine\Fields;

use App\Models\Coating;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\Rule;
use MoonShine\Fields\BelongsTo;

class CatalogParent extends BelongsTo
{
    protected static string $view = 'custom-input';

    public static function coating(): static
    {
        return static::make('Покрытие', 'coating', fn (?Coating $coating) => self::coatingLabel($coating))
            ->valuesQuery(fn ($query) => $query->with('type'))
            ->setAttribute('data-filter-by-side', '1');
    }

    public static function category(string $relation): static
    {
        return static::make('Категория', $relation, fn (?Model $category) => $category
            ? $category->name.' - '.self::coatingLabel($category->coating)
            : '')
            ->valuesQuery(fn ($query) => $query->with('coating.type'))
            ->setAttribute('data-filter-by-side', '1');
    }

    public function relatedValues(Model $item): array
    {
        $query = $this->getRelated($item)->newModelQuery();

        return ($this->valuesQuery)($query)->get()->mapWithKeys(fn (Model $option) => [
            $option->getKey() => [
                'label' => ($this->valueCallback())($option),
                'side' => $option->sides_id,
            ],
        ])->all();
    }

    public static function sideRules(string $field, string $table, ?HasMany $children = null): array
    {
        $sideRules = ['bail', 'required', 'integer', Rule::exists('sides', 'id')];

        if ($children?->getParent()->exists) {
            $sideRules[] = function ($attribute, $value, $fail) use ($children) {
                if ((int) $value === (int) $children->getParent()->sides_id) {
                    return;
                }

                if ($children->where(fn ($query) => $query->where('sides_id', '!=', $value)->orWhereNull('sides_id'))->exists()) {
                    $fail('Сторона категории должна совпадать со стороной её вариантов.');
                }
            };
        }

        return [
            'sides_id' => $sideRules,
            $field => ['bail', 'required', 'integer', Rule::exists($table, 'id')->where('sides_id', request()->integer('sides_id'))],
        ];
    }

    private static function coatingLabel(?Coating $coating): string
    {
        return $coating ? $coating->title.' - '.$coating->type?->title : '';
    }
}
