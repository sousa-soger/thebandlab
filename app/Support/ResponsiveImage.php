<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ResponsiveImage
{
    public const WIDTHS = [400, 800, 1400];

    /** @var array<string, array{width: ?int, height: ?int}> */
    private static array $dimensionCache = [];

    public static function variantPath(string $relativePath, int $width): string
    {
        $info = pathinfo($relativePath);
        $dir = ($info['dirname'] ?? '') !== '.' && ($info['dirname'] ?? '') !== '' ? $info['dirname'].'/' : '';

        return $dir.$info['filename'].'-'.$width.'w.webp';
    }

    public static function generateVariants(string $diskName, string $relativePath): void
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return;
        }

        $disk = Storage::disk($diskName);
        if (! $disk->exists($relativePath)) {
            return;
        }

        $fullPath = $disk->path($relativePath);
        $info = @getimagesize($fullPath);
        if (! is_array($info) || ($info[0] ?? 0) < 1 || ($info[1] ?? 0) < 1) {
            return;
        }

        [$srcWidth, $srcHeight, $type] = $info;
        $source = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($fullPath),
            IMAGETYPE_PNG => @imagecreatefrompng($fullPath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($fullPath) : false,
            default => false,
        };

        if (! $source) {
            return;
        }

        try {
            foreach (self::WIDTHS as $targetWidth) {
                if ($srcWidth < $targetWidth) {
                    continue;
                }
                $targetHeight = (int) round($srcHeight * ($targetWidth / $srcWidth));
                $canvas = imagecreatetruecolor($targetWidth, max(1, $targetHeight));
                if (! $canvas) {
                    continue;
                }
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, max(1, $targetHeight), $srcWidth, $srcHeight);

                $variantRelative = self::variantPath($relativePath, $targetWidth);
                $variantFull = $disk->path($variantRelative);
                $dir = dirname($variantFull);
                if (! is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
                @imagewebp($canvas, $variantFull, 82);
                imagedestroy($canvas);
            }
        } finally {
            imagedestroy($source);
        }
    }

    public static function publicVariantUrl(string $relativePath, int $width = 400): string
    {
        $variant = self::variantPath($relativePath, $width);
        $disk = Storage::disk('public');

        return $disk->exists($variant)
            ? asset('storage/'.$variant)
            : asset('storage/'.$relativePath);
    }

    public static function srcset(string $relativePath): ?string
    {
        $disk = Storage::disk('public');
        $entries = [];

        foreach (self::WIDTHS as $width) {
            $variant = self::variantPath($relativePath, $width);
            if ($disk->exists($variant)) {
                $entries[] = asset('storage/'.$variant).' '.$width.'w';
            }
        }

        return $entries !== [] ? implode(', ', $entries) : null;
    }

    /**
     * @return array{width: ?int, height: ?int}
     */
    public static function dimensions(string $relativePath, bool $isStorage = true): array
    {
        $key = ($isStorage ? 'storage:' : 'public:').$relativePath;
        if (isset(self::$dimensionCache[$key])) {
            return self::$dimensionCache[$key];
        }

        $fullPath = $isStorage ? public_path('storage/'.$relativePath) : public_path($relativePath);
        if (! is_file($fullPath)) {
            return self::$dimensionCache[$key] = ['width' => null, 'height' => null];
        }

        $size = @getimagesize($fullPath);

        return self::$dimensionCache[$key] = is_array($size)
            ? ['width' => (int) $size[0], 'height' => (int) $size[1]]
            : ['width' => null, 'height' => null];
    }
}
