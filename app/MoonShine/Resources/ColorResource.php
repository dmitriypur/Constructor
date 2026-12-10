<?php

namespace App\MoonShine\Resources;

use App\Models\Color;
use App\MoonShine\Fields\CatalogImage;
use App\MoonShine\Fields\CatalogParent;
use App\MoonShine\Fields\VisibleSwitch;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\Number;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;

class ColorResource extends Resource
{
    public static string $model = Color::class;

    public static string $title = 'Цвет';
    public static array $with = ['color_category.coating.type', 'sides'];

    public function fields(): array
    {
        return [
            ID::make()->hideOnIndex()->sortable(),
            Text::make('Название', 'title')->required()->sortable(),
            BelongsTo::make('Сторона', 'sides', 'title')->sortable()->customView('custom-input'),
            CatalogParent::category('color_category')->sortable()->nullable(),
            Number::make('Цена', 'price')
                ->default(0)
                ->max(500000)
                ->sortable()
                ->hideOnIndex(),
            CatalogImage::make('Миниатюра', 'img')
                ->removable()
                ->dir('/img/color/thumb') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg']),
            CatalogImage::make('Изображение', 'photo')
                ->removable()
                ->dir('/img/color') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                ->hideOnIndex(),
            VisibleSwitch::forCatalog(),
        ];
    }

    public function rules(Model $item): array
    {
        return ['title' => ['required']]
            + CatalogParent::sideRules('color_category_id', 'color_categories');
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
