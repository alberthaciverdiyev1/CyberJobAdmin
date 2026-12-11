<?php

namespace App\Models;

use App\Models\Concerns\OptimizesImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Company extends Model
{
    use OptimizesImages;

    protected $table = 'companies';

    protected $fillable = ['slug', 'name', 'email', 'phone', 'address', 'short_address', 'founded_year', 'about', 'logo', 'cover_image', 'banner_image', 'category_id', 'is_verified', 'is_active'];

    protected $casts = [
        'about' => 'array',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'verified_at' => 'datetime',
    ];

    protected function imageOptimizationRules(): array
    {
        return [
            'logo' => [800, 800],
            'banner_image' => [1920, 600],
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $company) {
            // Yeni şirkətdə və ya slug boş buraxıldıqda avtomatik, unikal slug.
            if (blank($company->slug)) {
                $company->slug = $company->generateSlug();
            }

            if ($company->isDirty('is_verified')) {
                $company->verified_at = $company->is_verified ? now() : null;
            }
        });
    }

    public function generateSlug(): string
    {
        $slug = Str::slug((string) $this->name);
        $slug = $slug !== '' ? $slug : 'sirket';

        $original = $slug;
        $i = 1;
        while (static::where('slug', $slug)
            ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists()) {
            $slug = $original.'-'.$i++;
        }

        return $slug;
    }

    public function category()
    {
        return $this->belongsTo(CompanyCategory::class, 'category_id');
    }

    public function vacancies()
    {
        return $this->hasMany(Vacancy::class, 'company_id');
    }
}
