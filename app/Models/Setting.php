<?php

namespace App\Models;

use App\Models\Concerns\OptimizesImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Setting extends Model
{
    use OptimizesImages;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            // Formda `about_us->az` kimi nested sahələr array kimi işləyir.
            'about_us' => 'array',
        ];
    }

    protected static function booted(): void
    {
        // .NET saytı yanıtları 5 dəqiqə output cache-də saxlayır; ayar
        // dəyişdikdə cache-i dərhal təmizləyirik ki, dəyişiklik saytda dərhal görünsün.
        static::saved(static function (): void {
            $url = config('services.website.cache_clear_url');

            if (blank($url)) {
                return;
            }

            try {
                Http::timeout(3)->get($url);
            } catch (\Throwable) {
                // Sayt əlçatmaz olsa da ayarların yadda saxlanmasına mane olmuruq.
            }
        });
    }

    protected function imageOptimizationRules(): array
    {
        // Favicon kiçik ikonadır və PNG/ICO olaraq qalmalıdır — çevrilmir.
        return ['logo' => [800, 400]];
    }
}
