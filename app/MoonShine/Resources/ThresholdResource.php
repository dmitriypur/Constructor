<?php

namespace App\MoonShine\Resources;

use App\Models\Threshold;
use App\MoonShine\Fields\CatalogImage;
use App\MoonShine\Fields\VisibleSwitch;
use Illuminate\Database\Eloquent\Model;

use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\Number;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;

class ThresholdResource extends Resource
{
	public static string $model = Threshold::class;

	public static string $title = 'Порог';

	public function fields(): array
	{
		return [
            ID::make()->hideOnIndex()->sortable(),
            Text::make('Название', 'title')->required()->sortable(),
            Textarea::make('Описание', 'desc')->nullable()->hideOnIndex(),
            BelongsTo::make('Назначение двери', 'type', 'title')->sortable(),
            Number::make('Цена', 'price')
                ->max(500000)->sortable(),
            CatalogImage::make('Миниатюра', 'img')
                ->dir('/img/threshold/thumb') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg']),
            CatalogImage::make('Изображение', 'photo')
                ->dir('/img/threshold') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                ->hideOnIndex(),
            VisibleSwitch::forCatalog(),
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
