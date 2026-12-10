<?php
// app/Console/Commands/BuildIconSprite.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BuildIconSprite extends Command
{
    protected $signature = 'icons:build';
    protected $description = 'Build public/icons/sprite.svg from config/icons.php';

    public function handle(): int
    {
        $symbols = collect(config('icons'))
            ->map(fn (string $paths, string $name) =>
                sprintf('<symbol id="i-%s" viewBox="0 0 24 24">%s</symbol>', $name, $paths))
            ->implode("\n");

        File::ensureDirectoryExists(public_path('icons'));
        File::put(
            public_path('icons/sprite.svg'),
            '<svg xmlns="http://www.w3.org/2000/svg">' . "\n" . $symbols . "\n</svg>"
        );

        $this->info('Sprite built: ' . count(config('icons')) . ' icons');
        return self::SUCCESS;
    }
}