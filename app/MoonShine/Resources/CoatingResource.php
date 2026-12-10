<?php

namespace App\MoonShine\Resources;

use App\Models\Coating;
use App\MoonShine\Fields\CatalogImage;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\Number;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;

class CoatingResource extends Resource
{
    public static string $model = Coating::class;

    public static string $title = 'Покрытие';

    public string $titleField = 'title';

    public static array $with = ['type', 'sides'];

    public function fields(): array
    {
        return [
            ID::make()->hideOnIndex()->sortable(),
            Text::make('Название', 'title')->required()->sortable(),
            BelongsTo::make('Сторона', 'sides', 'title')->sortable(),
            Textarea::make('Описание', 'desc')->nullable()->hideOnIndex(),
            BelongsTo::make('Назначение двери', 'type', 'title')->sortable(),
            Number::make('Цена', 'price')
                ->max(500000)
                ->nullable()
                ->hideOnIndex(),
            Number::make('Старая цена', 'old_price')
                ->max(500000)
                ->nullable()
                ->hideOnIndex(),
            CatalogImage::make('Изображение', 'img')
                ->dir('/img/coating') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                ->removable(),
            SwitchBoolean::make('Показывать', 'visible')
                ->default(1)
                ->onValue(1)
                ->offValue(0),
        ];
    }

    public function rules(Model $item): array
    {
        return [
            'title' => ['required'],
        ];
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
