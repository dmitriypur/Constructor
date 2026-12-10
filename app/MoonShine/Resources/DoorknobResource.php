<?php

namespace App\MoonShine\Resources;

use App\Models\Closed;
use App\MoonShine\Fields\CatalogImage;
use App\MoonShine\Fields\VisibleSwitch;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Number;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class DoorknobResource extends Resource
{
	public static string $model = Closed::class;

	public static string $title = 'Ручки';

    public function query(): Builder
    {
        return parent::query()->where('fitting_categories_id', '=', 5);
    }

    public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            Text::make('Название', 'title')->required()->sortable(),
            Textarea::make('Описание', 'description')->nullable()->hideOnIndex(),
            BelongsTo::make('Назначение двери', 'type', 'title')->sortable(),
            Number::make('Цена', 'price')
                ->max(500000)->sortable()->hideOnIndex(),
            CatalogImage::make('Миниатюра', 'img')
                ->dir('/img/doorknob/thumb') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->removable()
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg']),
            CatalogImage::make('Изображение внешней стороны', 'out_photo')
                ->dir('/img/doorknob') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                ->removable()
                ->hideOnIndex(),
            CatalogImage::make('Изображение внутренней стороны', 'in_photo')
                ->dir('/img/doorknob') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                ->removable()
                ->hideOnIndex(),
            Text::make('Тип', 'name')
                ->required()
                ->disabled()
                ->default('doorknob')
                ->hidden()
                ->hideOnIndex(),
            BelongsTo::make('Категория', 'fitting_categories', 'name')
                ->default(5)
                ->disabled()
                ->hidden()
                ->hideOnIndex(),
            VisibleSwitch::forCatalog(),
        ];
	}

	public function rules(Model $item): array
	{
	    return [];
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
