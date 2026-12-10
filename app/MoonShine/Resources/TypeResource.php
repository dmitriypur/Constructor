<?php

namespace App\MoonShine\Resources;

use App\Models\Type;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\Code;
use MoonShine\Fields\ID;
use MoonShine\Fields\Number;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;


class TypeResource extends Resource
{
	public static string $model = Type::class;

	public static string $title = 'Назначение двери';
    public static array $activeActions = ['edit'];

    public function fields(): array
	{
		return [
            ID::make()->hideOnIndex()->sortable(),
            Text::make('Название', 'title')->required()->sortable(),
            Number::make('Цена', 'price')
                ->max(500000)
                ->required()
                ->sortable(),
            Number::make('Старая цена', 'old_price')
                ->default(0)
                ->nullable()
                ->max(500000),
            Code::make('Код', 'code')
                ->language('html')
                ->lineNumbers()
                ->hideOnIndex()
        ];
	}

	public function rules(Model $item): array
	{
        return [
            'title' => ['required'],
            'price' => ['required'],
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
