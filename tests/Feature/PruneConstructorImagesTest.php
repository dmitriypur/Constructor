<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PruneConstructorImagesTest extends TestCase
{
    public function test_it_only_removes_expired_generated_pairs(): void
    {
        $disk = Storage::fake('local');
        $old = 'constructor-images/'.Str::uuid();
        $new = 'constructor-images/'.Str::uuid();
        $extra = 'constructor-images/'.Str::uuid();
        foreach ([$old, $new, $extra, 'constructor-images/other'] as $directory) {
            $disk->put("$directory/out.png", 'out');
            $disk->put("$directory/in.png", 'in');
            if ($directory === $extra) {
                $disk->put("$directory/keep.txt", 'keep');
            }
            if ($directory !== $new) {
                touch($disk->path($directory), now()->subDays(3)->timestamp);
            }
        }

        $this->artisan('constructor:prune-images')->assertSuccessful();
        $disk->assertMissing(["$old/out.png", "$old/in.png"]);
        $disk->assertExists(["$new/out.png", "$new/in.png", "$extra/keep.txt", 'constructor-images/other/in.png']);
    }
}
