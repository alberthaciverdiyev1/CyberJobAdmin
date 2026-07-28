<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'companies';
    protected $fillable = ['name', 'email', 'phone', 'address','short_address','founded_year', 'about', 'logo', 'cover_image', 'banner_image', 'category_id', 'is_verified', 'is_active'];
    protected $casts = [
        'about' => 'array',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'verified_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $company) {
            if ($company->isDirty('is_verified')) {
                $company->verified_at = $company->is_verified ? now() : null;
            }
        });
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
