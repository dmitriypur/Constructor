<?php

namespace App\MoonShine\Resources;

use App\Models\Closed;
use App\MoonShine\Fields\VisibleSwitch;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\Image;
use MoonShine\Fields\Json;
use MoonShine\Fields\Number;
use MoonShine\Fields\Select;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;

class AddResource extends Resource
{
	public static string $model = Closed::class;

	public static string $title = 'Дополнительно';
    public static array $with = ['fitting_categories', 'type'];
    public static array $activeActions = ['edit', 'show'];
    public function query(): Builder
    {
        return parent::query()->where('fitting_categories_id', '=', 3);
    }

	public function fields(): array
	{
		return [
            ID::make()->sortable(),
            Text::make('Название', 'title')->required()->sortable()->readonly(),
            Select::make('Тип', 'name')
                ->options([
                    'glaz' => 'Глазок',
                    'strag' => 'Ночной страж',
                    'key' => 'Ключ вертушка',
                    'size' => 'Размеры',
                ])
                ->required()->hideOnForm(),
            BelongsTo::make('Категория', 'fitting_categories', 'name')->default(3)->disabled()->hideOnIndex()->hideOnForm(),
            BelongsTo::make('Назначение двери', 'type', 'title')->nullable()->default(null)->sortable()->hideOnForm(),
            Json::make('Опции товара', 'options')
                ->fields([
                    Text::make('Тип', 'type')->readonly(),
                    Text::make('Название', 'name'),
                    Text::make('Цена', 'price'),
                ])
                ->nullable()
                ->removable()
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
