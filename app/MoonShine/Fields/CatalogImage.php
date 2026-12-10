<?php

namespace App\MoonShine\Fields;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use MoonShine\Fields\Image;

class CatalogImage extends Image
{
    protected static string $view = 'moonshine.catalog-image';

    private ?Closure $emptyAllowed = null;

    public function allowEmptyWhen(Closure $condition): static
    {
        $this->emptyAllowed = $condition;

        return $this;
    }

    public function isUnavailable(Model $item): bool
    {
        if (! $item->exists) {
            return false;
        }

        $path = (string) $item->{$this->field()};
        if (trim($path) === '') {
            return ! ($this->emptyAllowed && ($this->emptyAllowed)($item));
        }

        // The constructor uses the stored path relative to the public disk.
        $disk = Storage::disk($this->getDisk());
        $root = realpath($disk->path(''));
        $file = str_contains($path, "\0") ? false : realpath($disk->path($path));
        if ($root === false || $file === false || ! str_starts_with($file, $root.DIRECTORY_SEPARATOR)
            || ! is_file($file) || ! is_readable($file)) {
            return true;
        }

        if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'svg') {
            $svg = @simplexml_load_file($file, options: LIBXML_NONET);

            return $svg === false || $svg->getName() !== 'svg';
        }

        if (! function_exists('imagecreatefromstring')) {
            return @getimagesize($file) === false;
        }

        $contents = @file_get_contents($file);
        return ! $contents || @imagecreatefromstring($contents) === false;
    }
}
