<?php

namespace Tests\Feature;

use App\MoonShine\Resources\ColorCategoryResource;
use App\MoonShine\Resources\ColorResource;
use App\MoonShine\Resources\DecorCategoryResource;
use App\MoonShine\Resources\DecorResource;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class MoonShineCatalogRelationsTest extends TestCase
{
    public function test_catalog_forms_require_the_parent_to_match_the_selected_side(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');

        Schema::create('sides', fn (Blueprint $table) => $table->id());
        DB::table('sides')->insert([['id' => 1], ['id' => 2]]);

        foreach (['coatings', 'color_categories', 'decor_categories'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->integer('sides_id');
            });
            DB::table($name)->insert([['id' => 10, 'sides_id' => 1], ['id' => 20, 'sides_id' => 2]]);
        }

        foreach ([
            [new ColorResource, 'title', 'color_category_id'],
            [new DecorResource, 'title', 'decor_category_id'],
            [new ColorCategoryResource, 'name', 'coating_id'],
            [new DecorCategoryResource, 'name', 'coating_id'],
        ] as [$resource, $label, $parent]) {
            $item = $resource->getModel();
            $data = [$label => 'Проверка', 'sides_id' => 2, $parent => 10];
            request()->replace($data);
            $this->assertTrue(Validator::make($data, $resource->rules($item))->errors()->has($parent));

            $data[$parent] = 20;
            request()->replace($data);
            $this->assertTrue(Validator::make($data, $resource->rules($item))->passes());
        }
    }
}
