<?php

namespace Tests\Feature;

use App\Models\Coating;
use App\MoonShine\Resources\CoatingResource;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MoonShineCatalogImageTest extends TestCase
{
    /** @dataProvider uploadNames */
    public function test_uploads_do_not_overwrite_other_coating_images(string $firstName, string $secondName, string $legacy): void
    {
        $disk = Storage::fake('public');
        $disk->put($legacy, 'original contents');

        $field = collect((new CoatingResource)->fields())->first(fn ($field) => $field->field() === 'img');
        $first = new Coating(['img' => $legacy]);
        $second = new Coating;
        $firstUpload = UploadedFile::fake()->image($firstName, 10, 10);
        $secondUpload = UploadedFile::fake()->image($secondName, 20, 20);

        $this->app->instance('request', Request::create('/', 'POST', ['hidden_img' => $legacy], [], ['img' => $firstUpload]));
        $field->save($first);
        $this->app->instance('request', Request::create('/', 'POST', [], [], ['img' => $secondUpload]));
        $field->save($second);

        $this->assertNotSame($first->img, $second->img);
        $this->assertSame($firstUpload->get(), $disk->get($first->img));
        $this->assertSame($secondUpload->get(), $disk->get($second->img));
        $this->assertSame('original contents', $disk->get($legacy));
    }

    public static function uploadNames(): array
    {
        return [
            'same name' => ['photo.png', 'photo.png', 'img/coating/photo.png'],
            'different names with dots' => ['photo 10 dec. 2026, 18.00.png', 'photo 10 dec. 2026, 18.01.png', 'img/coating/photo-10-dec. 2026, 18'],
        ];
    }

    public function test_it_warns_about_unavailable_images_without_removing_the_upload_field(): void
    {
        $disk = Storage::fake('public');
        $disk->put('img/coating/empty.png', '');
        $disk->put('img/coating/broken.png', "\x89PNG\r\n\x1a\n");
        $disk->put('img/coating/broken.svg', '<svg>');
        $disk->put('img/coating/valid.svg', '<svg xmlns="http://www.w3.org/2000/svg" width="1" height="1"/>');
        $disk->putFileAs('img/coating', UploadedFile::fake()->image('valid.png'), 'valid.png');

        $resource = new CoatingResource;
        $field = collect($resource->fields())->first(fn ($field) => $field->field() === 'img');
        $message = 'Изображение недоступно. Загрузите исправный файл.';

        foreach ([null, 'missing.png', 'empty.png', 'broken.png', 'broken.svg', 'valid.png', 'valid.svg'] as $name) {
            $path = $name ? 'img/coating/'.$name : null;
            $coating = new Coating;
            $coating->img = $path;
            $coating->exists = true;
            $form = $resource->renderComponent($field, $coating)->render();

            $this->assertStringContainsString('type="file"', $form);
            if ($path) {
                $this->assertStringContainsString('value="'.$path.'"', $form);
            }
            if (in_array($name, ['valid.png', 'valid.svg'], true)) {
                $this->assertStringNotContainsString($message, $form);
            } else {
                $this->assertStringContainsString($message, $form);
            }
        }

        $this->assertStringNotContainsString($message, $resource->renderComponent($field, new Coating)->render());
    }
}
