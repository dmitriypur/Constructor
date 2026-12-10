<?php

namespace App\MoonShine\Resources;

use App\Models\FittingCategory;
use Illuminate\Database\Eloquent\Model;

use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\ID;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;

class FittingCategoryResource extends Resource
{
	public static string $model = FittingCategory::class;

	public static string $title = 'Категории фурнитуры';

	public function fields(): array
	{
		return [
            ID::make()->hideOnIndex()->sortable(),
            Text::make('Название', 'name')->required()->sortable(),
        ];
	}

	public function rules(Model $item): array
	{
	    return [
            'name' => ['required'],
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
