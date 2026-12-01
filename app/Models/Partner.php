<?php

namespace App\Models;

use App\Models\Concerns\OptimizesImages;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use OptimizesImages;

    protected $table = 'partners';

    protected $fillable = ['image', 'link', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected function imageOptimizationRules(): array
    {
        return ['image' => [600, 600]];
    }
}
