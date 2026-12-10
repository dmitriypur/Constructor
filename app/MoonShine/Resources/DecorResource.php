<?php

namespace App\MoonShine\Resources;

use App\Models\Decor;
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

class DecorResource extends Resource
{
    public static string $model = Decor::class;

    public static string $title = 'Декор';
    public static array $with = ['decor_category.coating.type'];

    public function fields(): array
    {
        $withoutElements = fn (Decor $decor): bool => $decor->title === 'Без элементов';

        return [
            ID::make()->hideOnIndex()->sortable(),
            Text::make('Название', 'title')->required()->sortable(),
            BelongsTo::make('Сторона', 'sides', 'title')->sortable()->customView('custom-input'),
            CatalogParent::category('decor_category')->sortable()->nullable(),
            Number::make('Цена', 'price')
                ->default(0)
                ->max(500000)
                ->sortable(),
            CatalogImage::make('Миниатюра', 'img')
                ->allowEmptyWhen($withoutElements)
                ->dir('/img/decor/thumb') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg']),
            CatalogImage::make('Изображение', 'photo')
                ->allowEmptyWhen($withoutElements)
                ->dir('/img/decor') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                ->hideOnIndex(),
            VisibleSwitch::forCatalog(),
        ];
    }

    public function rules(Model $item): array
    {
        return ['title' => ['required']]
            + CatalogParent::sideRules('decor_category_id', 'decor_categories');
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
