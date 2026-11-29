<?php

namespace App\Console\Commands;

use App\Support\ResponsiveImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateResponsiveImages extends Command
{
    protected $signature = 'editorial:generate-images';

    protected $description = 'Generate 400w, 800w, and 1400w WebP variants for published editorial images.';

    public function handle(): int
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            $this->warn('GD with WebP support is required to generate image variants.');

            return self::FAILURE;
        }

        $disk = Storage::disk('public');
        $count = 0;

        foreach ($disk->allFiles('editorial') as $path) {
            if (preg_match('/-(?:400|800|1400)w\.webp$/i', $path)) {
                continue;
            }
            if (! preg_match('/\.(?:jpe?g|png|webp)$/i', $path)) {
                continue;
            }
            ResponsiveImage::generateVariants('public', $path);
            $count++;
        }

        $this->info("Processed {$count} source image(s).");

        return self::SUCCESS;
    }
}
