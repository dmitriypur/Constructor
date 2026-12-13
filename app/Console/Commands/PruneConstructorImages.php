<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PruneConstructorImages extends Command
{
    protected $signature = 'constructor:prune-images';
    protected $description = 'Удалить пары PNG конструктора старше 48 часов';

    public function handle(): int
    {
        $root = Storage::disk('local')->path('constructor-images');
        if (!is_dir($root) || is_link($root)) {
            return self::SUCCESS;
        }

        $cutoff = now()->subHours(48)->timestamp;
        foreach (new \FilesystemIterator($root) as $pair) {
            if ($pair->isLink() || !$pair->isDir() || !Str::isUuid($pair->getFilename())
                || $pair->getMTime() >= $cutoff) {
                continue;
            }

            $path = $pair->getPathname();
            if (scandir($path) !== ['.', '..', 'in.png', 'out.png']) {
                continue;
            }

            unlink($path.'/in.png');
            unlink($path.'/out.png');
            rmdir($path);
        }

        return self::SUCCESS;
    }
}
