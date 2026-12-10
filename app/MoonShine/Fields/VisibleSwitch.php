<?php

namespace App\MoonShine\Fields;

use MoonShine\Fields\SwitchBoolean;

class VisibleSwitch extends SwitchBoolean
{
    public static function forCatalog(): static
    {
        return static::make('Показывать', 'visible')->default(1)->onValue(1)->offValue(0);
    }
}
