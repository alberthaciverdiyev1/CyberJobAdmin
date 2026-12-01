<?php

namespace App\Models;

use App\Models\Concerns\OptimizesImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Vacancy extends Model
{
    use OptimizesImages;

    protected $table = 'vacancies';

    protected $fillable = [
        'slug',
        'name',
        'requirements',
        'description',
        'city_id',
        'view_count',
        'expire_date',
        'banner_image',
        'min_salary',
        'max_salary',
        'min_age',
        'max_age',
        'email',
        'application_url',
        'company_id',
        'category_id',
        'is_active',
        'is_premium',
        'is_bring_top',
    ];

    protected $casts = [
        'name' => 'array',
        'requirements' => 'array',
        'description' => 'array',
        'expire_date' => 'datetime',
        'is_active' => 'boolean',
        'is_premium' => 'boolean',
        'is_bring_top' => 'boolean',
        'min_salary' => 'float',
        'max_salary' => 'float',
        'min_age' => 'integer',
        'max_age' => 'integer',
        'view_count' => 'integer',
    ];

    protected function imageOptimizationRules(): array
    {
        return ['banner_image' => [1920, 600]];
    }

    protected static function booted(): void
    {
        // Yalnızca yeni eklenen vakansiyalar için slug üretilir;
        // mevcut (eski) kayıtlar slug'sız kalır ve id ile erişilmeye devam eder.
        static::creating(function (Vacancy $vacancy) {
            if (blank($vacancy->slug)) {
                $vacancy->slug = $vacancy->generateSlug();
            }
        });
    }

    public function generateSlug(): string
    {
        $name = $this->name;
        $base = is_array($name) ? ($name['az'] ?? reset($name)) : $name;

        $slug = Str::slug((string) $base);
        $slug = $slug !== '' ? $slug : 'vakansiya';

        $original = $slug;
        $i = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $original.'-'.$i++;
        }

        return $slug;
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function filters(): BelongsToMany
    {
        return $this->belongsToMany(Filter::class, 'vacancy_filters');
    }
}
