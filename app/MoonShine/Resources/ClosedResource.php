<?php

namespace App\MoonShine\Resources;

use App\Models\Closed;
use App\MoonShine\Fields\CatalogImage;
use App\MoonShine\Fields\VisibleSwitch;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Flex;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\Json;
use MoonShine\Fields\Number;
use MoonShine\Fields\Select;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;

class ClosedResource extends Resource
{
	public static string $model = Closed::class;

	public static string $title = 'Замки';
    public static array $with = ['fitting_categories', 'type'];
    public function query(): Builder
    {
        return parent::query()->where('fitting_categories_id', '=', 1);
    }

	public function fields(): array
	{
		return [
            ID::make()->sortable(),
            Text::make('Название', 'title')->required()->sortable(),
            Textarea::make('Описание', 'description')->nullable()->hideOnIndex(),
            BelongsTo::make('Назначение двери', 'type', 'title')->sortable(),
            Number::make('Цена', 'price')
                ->max(500000)->sortable(),
            CatalogImage::make('Миниатюра', 'img')
                ->dir('/img/closed/thumb') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->removable()
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg']),
            CatalogImage::make('Изображение внешней стороны', 'out_photo')
                ->dir('/img/closed') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                ->removable()
                ->hideOnIndex(),
            CatalogImage::make('Изображение внутренней стороны', 'in_photo')
                ->dir('/img/closed') // Директория где будут хранится файлы в storage (по умолчанию /)
                ->disk('public') // filesystems disk
                ->allowedExtensions(['jpg', 'gif', 'png', 'svg'])
                ->removable()
                ->hideOnIndex(),
            Flex::make([
                SwitchBoolean::make('Электронный замок', 'electro')
                    ->default(0)
                    ->onValue(1)
                    ->offValue(0),
                SwitchBoolean::make('Двойной замок', 'two_closed')
                    ->default(0)
                    ->onValue(1)
                    ->offValue(0),
            ])
                ->withoutSpace() // Исключить отступы
                ->justifyAlign('start')
                ->itemsAlign('start'),
            Text::make('Тип', 'name')
                ->nullable()
                ->default('closed')
                ->hidden()
                ->disabled()
                ->hideOnIndex(),
            BelongsTo::make('Категория', 'fitting_categories', 'name')
                ->default(1)
                ->hidden()
                ->disabled()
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
