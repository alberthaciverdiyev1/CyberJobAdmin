<?php

namespace App\Models;

use App\Models\Concerns\OptimizesImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Blog extends Model
{
    use OptimizesImages;
    use SoftDeletes;

    protected $table = 'blogs';

    protected $fillable = ['slug', 'title', 'description', 'image', 'read_count', 'is_active'];

    protected $casts = [
        'image' => 'string',
        'title' => 'array',
        'description' => 'array',
        'is_active' => 'boolean',
    ];

    protected function imageOptimizationRules(): array
    {
        return ['image' => [1600, 900]];
    }

    protected static function booted(): void
    {
        // Yeni məqalə üçün avtomatik, unikal slug (soft-deleted kayıtlar dahil).
        static::creating(function (self $blog) {
            if (blank($blog->slug)) {
                $blog->slug = $blog->generateSlug();
            }
        });
    }

    public function generateSlug(): string
    {
        $title = $this->title;
        $base = is_array($title) ? ($title['az'] ?? reset($title)) : $title;

        $slug = Str::slug((string) $base);
        $slug = $slug !== '' ? $slug : 'meqale';

        $original = $slug;
        $i = 1;
        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $original.'-'.$i++;
        }

        return $slug;
    }
}
