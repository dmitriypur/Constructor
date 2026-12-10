<?php

namespace App\MoonShine\Resources;

use App\Models\ColorCategory;
use App\MoonShine\Fields\CatalogParent;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;

class ColorCategoryResource extends Resource
{
    public static string $model = ColorCategory::class;

    public static string $title = 'Категории цвета';
    public static array $with = ['coating.type', 'sides'];

    public function fields(): array
    {
        return [
            ID::make()->hideOnIndex()->sortable(),
            Text::make('Название', 'name')->required()->sortable(),
            BelongsTo::make('Сторона', 'sides', 'title')
                ->customView('custom-input')
                ->sortable(),
            CatalogParent::coating()->sortable()->nullable(),
        ];
    }

    public function rules(Model $item): array
    {
        return ['name' => ['required']]
            + CatalogParent::sideRules('coating_id', 'coatings', $item->colors());
    }

    public function search(): array
    {
        return ['id'];
    }

    public function filters(): array
    {
        return [];
    }

    public function actions(): array
    {
        return [
            FiltersAction::make(trans('moonshine::ui.filters')),
        ];
    }
}
