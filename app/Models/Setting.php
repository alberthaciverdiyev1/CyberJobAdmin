<?php

namespace App\Models;

use App\Models\Concerns\OptimizesImages;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use OptimizesImages;

    protected $guarded = [];

    protected function imageOptimizationRules(): array
    {
        // Favicon kiçik ikonadır və PNG/ICO olaraq qalmalıdır — çevrilmir.
        return ['logo' => [800, 400]];
    }
}
