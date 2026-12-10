<?php

namespace App\MoonShine\Resources;

use App\Models\DecorCategory;
use App\MoonShine\Fields\CatalogParent;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;

class DecorCategoryResource extends Resource
{
    public static string $model = DecorCategory::class;

    public static string $title = 'Категории декора';
    public static array $with = ['coating.type', 'sides'];

    public function fields(): array
    {
        return [
            ID::make()->hideOnIndex()->sortable(),
            Text::make('Название', 'name')->required()->sortable(),
            BelongsTo::make('Сторона', 'sides', 'title')->sortable()->customView('custom-input'),
            CatalogParent::coating()->sortable()->nullable(),
        ];
    }

    public function rules(Model $item): array
    {
        return ['name' => ['required']]
            + CatalogParent::sideRules('coating_id', 'coatings', $item->decors());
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
