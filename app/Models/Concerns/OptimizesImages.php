<?php

namespace App\Models\Concerns;

use App\Support\ImageOptimizer;

/**
 * Şəkil sahələri dəyişdikdə faylı avtomatik optimallaşdırır (WebP + ölçü limiti).
 * Modelə əlavə etmək üçün imageOptimizationRules() metodunu təyin edin.
 */
trait OptimizesImages
{
    /**
     * @return array<string, array{0: int, 1: int}> sahə => [maks. en, maks. hündürlük]
     */
    protected function imageOptimizationRules(): array
    {
        return [];
    }

    protected static function bootOptimizesImages(): void
    {
        static::saving(function (self $model): void {
            foreach ($model->imageOptimizationRules() as $attribute => [$maxWidth, $maxHeight]) {
                if (! $model->isDirty($attribute)) {
                    continue;
                }

                $value = $model->getAttribute($attribute);

                if (! is_string($value) || trim($value) === '') {
                    continue;
                }

                try {
                    $optimized = ImageOptimizer::optimize($value, $maxWidth, $maxHeight);

                    if ($optimized !== null) {
                        $model->setAttribute($attribute, $optimized);
                    }
                } catch (\Throwable) {
                    // Optimallaşdırma alınmasa da yükləmə davam edir.
                }
            }
        });
    }
}
