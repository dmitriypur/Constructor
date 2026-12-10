<?php

namespace App\Providers;

use App\MoonShine\Resources\AddResource;
use App\MoonShine\Resources\ClosedResource;
use App\MoonShine\Resources\CoatingResource;
use App\MoonShine\Resources\ColorCategoryResource;
use App\MoonShine\Resources\ColorResource;
use App\MoonShine\Resources\DecorCategoryResource;
use App\MoonShine\Resources\DecorOptionResource;
use App\MoonShine\Resources\DecorResource;
use App\MoonShine\Resources\DoorknobResource;
use App\MoonShine\Resources\ThresholdResource;
use App\MoonShine\Resources\TypeResource;
use Illuminate\Support\ServiceProvider;
use MoonShine\MoonShine;
use MoonShine\Menu\MenuGroup;
use MoonShine\Menu\MenuItem;
use MoonShine\Resources\CustomPage;
use MoonShine\Utilities\AssetManager;

class MoonShineServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        app(MoonShine::class)->menu([
//            MenuGroup::make('moonshine::ui.resource.system', [
//                MenuItem::make('moonshine::ui.resource.admins_title', new MoonShineUserResource())
//                    ->translatable()
//                    ->icon('users'),
//                MenuItem::make('moonshine::ui.resource.role_title', new MoonShineUserRoleResource())
//                    ->translatable()
//                    ->icon('bookmark'),
//            ])->translatable(),
            TypeResource::class,
            CoatingResource::class,
            MenuGroup::make('Цвет', [
                ColorCategoryResource::class,
                ColorResource::class,
            ]),
            MenuGroup::make('Декор', [
                DecorCategoryResource::class,
                DecorResource::class,
                DecorOptionResource::class
            ]),
            ThresholdResource::class,
            MenuGroup::make('Фурнитура', [
                MenuItem::make('Замки', new ClosedResource()),
                MenuItem::make('Ручки', new DoorknobResource()),
                MenuItem::make('Дополнительно', new AddResource()),
            ]),
        ]);
        app(AssetManager::class)->add([
            '/vendor/moonshine/js/main.js',
            '/vendor/moonshine/css/main.css',
        ]);
    }
}
