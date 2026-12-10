<?php

namespace App\Actions;

use GdImage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class RenderConstructorImages
{
    private const SIZE = [467, 1001];
    private const OUTLINE = 'img/color/contur.png';
    private const DEFAULT_COLORS = [
        'out' => 'img/color/antik-bronza.png',
        'in' => 'img/color/muar-grafit.png',
    ];

    public function render(array $confirmed): string
    {
        $catalog = realpath(Storage::disk('public')->path(''));
        if ($catalog === false || !extension_loaded('gd')) {
            throw new RuntimeException('The catalog image directory or GD is unavailable.');
        }

        $photos = array_column($confirmed['items'], 'photo', 'type');
        $id = (string) Str::uuid();
        $destination = $this->directory($id);
        $staging = dirname($destination).'/.'.$id;
        if (!@mkdir($staging, 0755, true)) {
            throw new RuntimeException('Could not create the constructor image staging directory.');
        }

        try {
            foreach (['out', 'in'] as $index => $side) {
                $base = array_key_exists($side.'-color', $photos)
                    ? $photos[$side.'-color']
                    : self::DEFAULT_COLORS[$side];
                $layers = [
                    $photos[$side.'-decor'] ?? null,
                    $side === 'out' ? ($photos['threshold'] ?? null) : null,
                    $photos['closed'][$index] ?? null,
                    $photos['doorknob'][$index] ?? null,
                ];
                $image = $this->compose($catalog, $base, $layers);
                $file = $staging.'/'.$side.'.png';
                if (!@imagepng($image, $file) || !is_file($file) || filesize($file) === 0) {
                    throw new RuntimeException('Could not write a constructor PNG.');
                }
            }

            if (!@rename($staging, $destination)) {
                throw new RuntimeException('Could not publish the constructor image pair.');
            }
        } finally {
            File::deleteDirectory($staging);
        }

        return $id;
    }

    public function path(string $id, string $side): string
    {
        return $this->directory($id).'/'.$side.'.png';
    }

    private function directory(string $id): string
    {
        return Storage::disk('local')->path('constructor-images/'.$id);
    }

    private function compose(string $catalog, ?string $base, array $layers): GdImage
    {
        $image = $this->readLayer($catalog, $base) ?? $this->readLayer($catalog, self::OUTLINE)
            ?? throw new RuntimeException('The constructor outline image is unavailable.');

        foreach ($layers as $path) {
            $layer = $this->readLayer($catalog, $path);
            if ($layer !== null) {
                imagecopy($image, $layer, 0, 0, 0, 0, ...self::SIZE);
            }
        }

        return $image;
    }

    private function readLayer(string $catalog, ?string $path): ?GdImage
    {
        if ($path === null || $path === '' || str_contains($path, "\0")) {
            return null;
        }

        $file = realpath($catalog.DIRECTORY_SEPARATOR.$path);
        if (!$file || !str_starts_with($file, $catalog.DIRECTORY_SEPARATOR) || !is_file($file) || !is_readable($file)) {
            return null;
        }

        // GD can warn on corrupt PNGs and on recoverable metadata in the existing catalog.
        return @imagecreatefrompng($file) ?: null;
    }
}
