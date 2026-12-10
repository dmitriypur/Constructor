<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ConstructorQuoteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        // Build the catalog fixture without importing the MySQL snapshot.
        $this->catalogTable('types', ['title', 'price'], [
            [1, 'Дверь в квартиру', '30000'],
            [2, 'Дверь в частный дом', '55000'],
        ]);
        $this->catalogTable('coatings', ['title', 'price', 'type_id', 'sides_id', 'visible'], [
            [1, 'Порошковое покрытие', 1500, 2, 1, 1],
            [4, 'ПВХ-пленка', 6100, 2, 2, 1],
            [14, 'МДФ', 6100, 1, 1, 1],
            [17, 'ПВХ-пленка', 6100, 1, 2, 1],
            [21, 'Декор внутренней панели', 0, 1, 2, 0],
        ]);
        $this->catalogTable('color_categories', ['name', 'coating_id', 'sides_id'], [
            [2, 'Порошковое покрытие', 1, 1],
            [31, 'ПВХ-пленка', 4, 2],
            [20, 'МДФ', 14, 1],
            [42, 'ПВХ-пленка', 17, 2],
        ]);
        $this->catalogTable('colors', ['title', 'price', 'sides_id', 'color_category_id', 'photo', 'img'], [
            [99, 'White gold', 0, 1, 2, 'img/color/melanz-beloe-zoloto.png', null],
            [114, 'Бетон лофт', 6100, 2, 31, null, null],
            [69, 'Дюна Муссон', 6100, 1, 20, null, null],
            [84, 'Бетон лофт', 6100, 2, 42, null, null],
        ]);
        $this->catalogTable('decor_categories', ['name', 'coating_id', 'sides_id', 'type_id'], [
            [95, 'Багеты', 1, 1, null],
            [82, 'Фрезеровка', 21, 2, null],
            [29, 'Фрезеровка', 14, 1, null],
        ]);
        $this->catalogTable('decors', ['title', 'price', 'sides_id', 'decor_category_id', 'photo', 'img'], [
            [90, 'B-06', 5000, 1, 95, null, null],
            [83, '62', 0, 2, 82, null, null],
            [19, 'H-62', 0, 1, 29, null, null],
        ]);
        $this->catalogTable('thresholds', ['title', 'price', 'type_id', 'photo', 'desc', 'img'], [
            [1, 'Никель', '1500', 2, null, null, null],
            [9, 'Никель', '1500', 1, null, null, null],
        ]);
        $this->catalogTable('fitting_categories', ['name'], [
            [1, 'Замки'], [3, 'Дополнительно'], [5, 'Ручки'],
        ]);
        $this->catalogTable('closeds', [
            'title', 'name', 'price', 'type_id', 'fitting_categories_id',
            'electro', 'two_closed', 'options', 'out_photo', 'in_photo', 'description', 'img',
        ], [
            [25, 'Замок цилиндровый Гардиан 72.16', 'closed', '5400', 2, 1, 0, 0, null, null, null, null, null],
            [23, 'Замки Меттэм 151 + Меттэм 713', 'closed', '6120', 1, 1, 0, 1, null, null, null, null, null],
            [10, 'Электронный замок', 'closed', null, 2, 1, 1, 0, null, null, null, null, null],
            [27, 'Pava LD42', 'doorknob', '2000', 2, 5, 0, 0, null, null, null, null, null],
            [9, 'Размеры', 'size', '0', null, 3, 0, 0, json_encode([
                ['name' => '860х2050', 'type' => 'radio', 'price' => '0'],
                ['name' => '960х2050', 'type' => 'radio', 'price' => '0'],
                ['name' => 'Введите размеры', 'type' => 'text', 'price' => '0'],
            ]), null, null, null, null],
        ]);
        $this->catalogTable('decor_options', ['title', 'type', 'desc', 'img', 'options'], [
            [1, 'Фрамуга', 'framuga', null, null, json_encode([
                ['name' => 'Нужен', 'type' => 'radio', 'price' => '1000'],
                ['name' => 'Нет', 'type' => 'radio', 'price' => '0'],
            ])],
        ]);

        $visibility = require database_path('migrations/2026_12_10_190000_add_visibility_to_catalog_items.php');
        $visibility->up();
    }

    /** @dataProvider hiddenPositions */
    public function test_hidden_catalog_positions_disappear_and_cannot_be_quoted(
        string $table, int $id, string $endpoint, array $choices, string $error, string $listing = ''
    ): void {
        $this->getJson('/api/'.$endpoint)->assertOk()->assertJsonFragment(['id' => $id]);
        DB::table($table)->where('id', $id)->update(['visible' => false]);
        $response = $this->getJson('/api/'.$endpoint)->assertOk();
        $this->assertNotContains($id, array_column($response->json($listing ?: null), 'id'));
        $selection = array_replace(self::house(), $choices);
        $this->postJson('/api/constructor/quote', $selection)->assertUnprocessable()->assertJsonValidationErrors($error);
        DB::table($table)->where('id', $id)->update(['visible' => true]);
        $this->postJson('/api/constructor/quote', $selection)->assertOk();
    }

    public static function hiddenPositions(): array
    {
        return [
            'color' => ['colors', 99, 'colors', [], 'out_color_id', 'data'],
            'decor' => ['decors', 90, 'decors', [], 'out_decor_id'],
            'threshold' => ['thresholds', 1, 'threshold', [], 'threshold_id'],
            'lock' => ['closeds', 25, 'closeds', [], 'closed_id'],
            'handle' => ['closeds', 27, 'closeds', ['doorknob_id' => 27], 'doorknob_id'],
            'fitting option' => ['closeds', 9, 'closeds', ['fitting_options' => [['id' => 9, 'index' => 0]]], 'fitting_options.0.id'],
            'decor option' => ['decor_options', 1, 'decor_options', ['decor_options' => [['id' => 1, 'index' => 0]]], 'decor_options.0.id'],
        ];
    }

    public function test_a_coating_can_be_quoted_without_color_when_all_its_colors_are_hidden(): void
    {
        DB::table('colors')->where('id', 99)->update(['visible' => false]);
        $this->getJson('/api/coating_childs')->assertOk()->assertJsonPath('data.0.colorCat', []);
        $this->postJson('/api/constructor/quote', array_replace(self::house(), ['out_color_id' => null]))->assertOk();
    }

    public function test_it_prices_the_house_configuration_from_the_catalog(): void
    {
        $this->postJson('/api/constructor/quote', self::house() + ['total' => 1])
            ->assertOk()
            ->assertJsonPath('data.total', 80600)
            ->assertJsonPath('data.items.0.price', 55000)
            ->assertJsonPath('data.items.2.price', 0)
            ->assertJsonCount(9, 'data.items')
            ->assertJsonStructure(['data' => ['confirmation_id']]);
    }

    public function test_it_prices_the_apartment_configuration_with_two_locks(): void
    {
        $this->postJson('/api/constructor/quote', self::apartment())
            ->assertOk()
            ->assertJsonPath('data.total', 62020)
            ->assertJsonPath('data.items.8.id', 23)
            ->assertJsonPath('data.items.8.price', 6120);
    }

    /** @dataProvider incompatibleSelections */
    public function test_it_rejects_an_incompatible_selection(array $changes, string $field): void
    {
        $this->postJson('/api/constructor/quote', array_replace(self::house(), $changes))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);
    }

    public static function incompatibleSelections(): array
    {
        return [
            'coating for another purpose' => [['out_coating_id' => 14], 'out_coating_id'],
            'color from another coating' => [['out_color_id' => 69], 'out_color_id'],
            'color on the wrong side' => [['out_color_id' => 114], 'out_color_id'],
            'required color missing' => [['out_color_id' => null], 'out_color_id'],
            'decor from another coating' => [['out_decor_id' => 19], 'out_decor_id'],
            'threshold for another purpose' => [['threshold_id' => 9], 'threshold_id'],
            'wrong lock count' => [['lock_count' => 2], 'closed_id'],
            'handle with electronic lock' => [['closed_id' => 10, 'doorknob_id' => 27], 'doorknob_id'],
            'nonexistent option' => [['decor_options' => [['id' => 1, 'index' => 99]]], 'decor_options.0.index'],
            'duplicate option' => [[
                'decor_options' => [['id' => 1, 'index' => 0], ['id' => 1, 'index' => 1]],
            ], 'decor_options.1.id'],
        ];
    }

    public function test_it_prices_catalog_options_and_keeps_custom_dimensions(): void
    {
        $this->postJson('/api/constructor/quote', self::house() + [
            'doorknob_id' => 27,
            'decor_options' => [['id' => 1, 'index' => 0]],
            'fitting_options' => [['id' => 9, 'index' => 2, 'value' => '915х2070']],
        ])->assertOk()
            ->assertJsonPath('data.total', 83600)
            ->assertJsonPath('data.items.4.price', 1000)
            ->assertJsonFragment(['category' => 'Размеры', 'title' => '915х2070', 'price' => 0])
            ->assertJsonFragment(['category' => 'Ручки', 'title' => 'Pava LD42', 'price' => 2000]);
    }

    public function test_it_allows_a_visible_coating_without_color_categories(): void
    {
        DB::table('coatings')->insert(['id' => 40, 'title' => 'Покрытие', 'price' => 0,
            'type_id' => 2, 'sides_id' => 2, 'visible' => 1]);

        $this->postJson('/api/constructor/quote', array_replace(self::house(), [
            'in_coating_id' => 40, 'in_color_id' => null, 'closed_id' => 10,
        ]))->assertOk()->assertJsonPath('data.total', 63000);
    }

    public function test_it_rejects_a_malformed_catalog_price(): void
    {
        DB::table('types')->where('id', 2)->update(['price' => '55000.50']);

        $this->postJson('/api/constructor/quote', self::house())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('type_id');
    }

    public function test_each_render_publishes_two_downloadable_images_from_the_confirmed_catalog(): void
    {
        $catalog = Storage::fake('public');
        Storage::fake('local');
        $this->writeRenderLayer($catalog->path('base.png'), [0 => 0x112233]);
        $this->writeRenderLayer($catalog->path('decor.png'), [0 => 0x223344, 1 => 0x223344]);
        $this->writeRenderLayer($catalog->path('threshold.png'), [0 => 0x334455, 2 => 0x334455]);
        $this->writeRenderLayer($catalog->path('lock.png'), [0 => 0x445566, 3 => 0x445566]);
        $this->writeRenderLayer($catalog->path('handle.png'), [0 => 0x556677]);
        DB::table('colors')->whereIn('id', [99, 114])->update(['photo' => 'base.png']);
        DB::table('decors')->whereIn('id', [90, 83])->update(['photo' => 'decor.png']);
        DB::table('thresholds')->where('id', 1)->update(['photo' => 'threshold.png']);
        DB::table('closeds')->where('id', 25)->update(['out_photo' => 'lock.png', 'in_photo' => 'lock.png']);
        DB::table('closeds')->where('id', 27)->update(['out_photo' => 'handle.png']);

        $confirmation = $this->postJson('/api/constructor/quote', self::house() + ['doorknob_id' => 27])
            ->assertOk()->json('data.confirmation_id');
        $request = ['confirmation_id' => $confirmation, 'out-color' => 'unknown.png'];
        $first = $this->postJson('/api/constructor/images', $request)->assertCreated()->json('data');
        $second = $this->postJson('/api/constructor/images', $request)->assertCreated()->json('data');

        $this->assertNotSame($first['out']['url'], $second['out']['url']);
        $this->assertNotSame($first['in']['url'], $second['in']['url']);
        foreach ([$first, $second] as $pair) {
            $this->assertRenderPixels($pair['out'], [0x556677, 0x223344, 0x334455, 0x445566], 'out');
            $this->assertRenderPixels($pair['in'], [0x445566, 0x223344, 0, 0x445566], 'in');
        }
    }

    public function test_a_missing_base_uses_the_outline_and_unreadable_overlays_are_skipped(): void
    {
        $catalog = Storage::fake('public');
        Storage::fake('local');
        $catalog->makeDirectory('img/color');
        $this->writeRenderLayer($catalog->path('img/color/contur.png'), [0 => 0x778899]);
        $this->writeRenderLayer($catalog->path('lock.png'), [1 => 0x445566]);
        $catalog->put('broken.png', 'Invalid PNG');
        DB::table('decors')->where('id', 90)->update(['photo' => 'broken.png']);
        DB::table('closeds')->where('id', 25)->update(['out_photo' => 'lock.png', 'in_photo' => 'missing.png']);

        $confirmation = $this->postJson('/api/constructor/quote', self::house())
            ->assertOk()->json('data.confirmation_id');
        $pair = $this->postJson('/api/constructor/images', ['confirmation_id' => $confirmation])
            ->assertCreated()->json('data');

        $this->assertRenderPixels($pair['out'], [0x778899, 0x445566], 'out');
        $this->assertRenderPixels($pair['in'], [0x778899, 0], 'in');
    }

    public function test_render_requires_a_known_confirmation_and_rejects_unknown_sides(): void
    {
        $id = '97fa8b74-479f-4d40-b24a-44cbc464307e';
        $this->postJson('/api/constructor/images', ['confirmation_id' => $id])
            ->assertUnprocessable()->assertJsonValidationErrors('confirmation_id');
        $this->get("/api/constructor/images/{$id}/out")->assertNotFound();
        $this->get("/api/constructor/images/{$id}/other")->assertNotFound();
    }

    private function writeRenderLayer(string $file, array $pixels): void
    {
        $image = imagecreatetruecolor(466, 1001);
        imagecolortransparent($image, 0);
        foreach ($pixels as $x => $color) {
            imagesetpixel($image, $x, 0, $color);
        }
        imagepng($image, $file);
    }

    private function assertRenderPixels(array $photo, array $pixels, string $side): void
    {
        $image = $this->get($photo['url'])->assertOk()->assertHeader('Content-Type', 'image/png');
        $download = $this->get($photo['download_url'])->assertOk()->assertDownload("door-{$side}.png");
        $file = $image->baseResponse->getFile()->getPathname();
        $this->assertSame($file, $download->baseResponse->getFile()->getPathname());
        $png = imagecreatefrompng($file);
        $this->assertSame([466, 1001], [imagesx($png), imagesy($png)]);
        $this->assertSame($pixels, array_map(fn ($x) => imagecolorat($png, $x, 0), array_keys($pixels)));
    }

    public function test_the_demo_has_no_contact_submission_endpoint(): void
    {
        Mail::fake();

        $this->postJson('/send', ['name' => 'Покупатель', 'email' => 'buyer@example.test'])
            ->assertNotFound();
        Mail::assertNothingSent();
    }

    public function test_a_direct_visit_to_the_configuration_returns_to_the_constructor(): void
    {
        $this->get('/configuration')->assertRedirect(route('constructor.index'));
    }

    private static function house(): array
    {
        return [
            'type_id' => 2, 'out_coating_id' => 1, 'out_color_id' => 99, 'out_decor_id' => 90,
            'threshold_id' => 1, 'in_coating_id' => 4, 'in_color_id' => 114, 'in_decor_id' => 83,
            'closed_id' => 25, 'lock_count' => 1,
        ];
    }

    private static function apartment(): array
    {
        return [
            'type_id' => 1, 'out_coating_id' => 14, 'out_color_id' => 69, 'out_decor_id' => 19,
            'threshold_id' => 9, 'in_coating_id' => 17, 'in_color_id' => 84, 'in_decor_id' => 83,
            'closed_id' => 23, 'lock_count' => 2,
        ];
    }

    private function catalogTable(string $name, array $columns, array $rows): void
    {
        Schema::create($name, function (Blueprint $table) use ($columns) {
            $table->id();
            foreach ($columns as $column) {
                if (str_ends_with($column, '_id') || in_array($column, ['visible', 'electro', 'two_closed'], true)) {
                    $table->integer($column)->nullable();
                } else {
                    $table->string($column)->nullable();
                }
            }
        });
        DB::table($name)->insert(array_map(fn ($row) => array_combine(['id', ...$columns], $row), $rows));
    }
}
