<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

/**
 * Admin paneldən yüklənən şəkilləri ImageMagick CLI ilə optimallaşdırır:
 * - maksimum ölçüyə kiçildir,
 * - metadata-nı silir,
 * - WebP formatına çevirir (müasir brauzerlər dəstəkləyir).
 *
 * PHP-də GD/Imagick uzantısı tələb olunmur; serverdə `magick` əmri varsa işləyir,
 * yoxdursa şəkil olduğu kimi qalır (heç bir xəta atmır).
 */
class ImageOptimizer
{
    /**
     * Yalnız bu formatlar çevrilir. GIF animasiyası və SVG olduğu kimi saxlanılır.
     */
    private const SUPPORTED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * @return string|null Optimallaşdırılmış faylın (public disk üzrə) yolu;
     *                     dəyişiklik edilmədikdə null.
     */
    public static function optimize(
        ?string $path,
        int $maxWidth = 1920,
        int $maxHeight = 1920,
        int $quality = 82,
    ): ?string {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return null;
        }

        $source = $disk->path($path);

        if (! is_file($source)) {
            return null;
        }

        $mime = @mime_content_type($source);

        if (! in_array($mime, self::SUPPORTED_MIME_TYPES, true)) {
            return null;
        }

        $target = self::webpPath($path);
        $targetAbsolute = $disk->path($target);

        // Mənbə artıq WebP-dirsə, müvəqqəti fayla yazıb ölçü müqayisəsi aparırıq.
        $destination = $mime === 'image/webp' ? $targetAbsolute.'.tmp.webp' : $targetAbsolute;

        if (! self::convert($source, $destination, $maxWidth, $maxHeight, $quality)) {
            @unlink($destination);

            return null;
        }

        $sourceSize = filesize($source);
        $destinationSize = filesize($destination);

        if ($destinationSize <= 0 || $destinationSize >= $sourceSize) {
            @unlink($destination);

            return null;
        }

        if ($mime === 'image/webp') {
            // Eyni faylın üzərinə təhlükəsiz şəkildə yaz.
            rename($destination, $targetAbsolute);

            return $target;
        }

        @unlink($source);

        return $target;
    }

    private static function webpPath(string $path): string
    {
        return preg_replace('/\.[^.\\\\\\/]+$/', '', $path).'.webp';
    }

    private static function convert(
        string $source,
        string $destination,
        int $maxWidth,
        int $maxHeight,
        int $quality,
    ): bool {
        $process = new Process([
            'magick',
            $source,
            '-auto-orient',
            '-strip',
            '-resize',
            "{$maxWidth}x{$maxHeight}>",
            '-quality',
            (string) $quality,
            $destination,
        ]);

        $process->setTimeout(30);

        try {
            $process->run();
        } catch (\Throwable) {
            return false;
        }

        return $process->isSuccessful() && is_file($destination);
    }
}
