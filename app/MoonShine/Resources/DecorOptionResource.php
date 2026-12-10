<?php

namespace App\MoonShine\Resources;

use App\Models\DecorOption;
use App\MoonShine\Fields\CatalogImage;
use App\MoonShine\Fields\VisibleSwitch;
use Illuminate\Database\Eloquent\Model;

use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Block;
use MoonShine\Fields\ID;
use MoonShine\Fields\Json;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;

class DecorOptionResource extends Resource
{
	public static string $model = DecorOption::class;

	public static string $title = 'Опции декора';

	public function fields(): array
	{
		return [
		    Block::make('form-container', [
		        ID::make()->hideOnIndex()->sortable(),
                Text::make('Название', 'title')->required()->sortable(),
                Textarea::make('Описание', 'desc')->nullable()->hideOnIndex(),
                CatalogImage::make('Изображение', 'img')
                    ->dir('/img/decor/options') // Директория где будут хранится файлы в storage (по умолчанию /)
                    ->disk('public') // filesystems disk
                    ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                    ->hideOnIndex(),
                Json::make('Опции', 'options')
                    ->fields([
                        Text::make('Тип', 'type'),
                        Text::make('Название', 'name'),
                        Text::make('Цена', 'price'),
                    ])
                    ->nullable()
                    ->removable()
                    ->hideOnIndex(),
                VisibleSwitch::forCatalog(),
		    ])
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
