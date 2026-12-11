<?php

use Database\Factories\CompanyFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('şirkət adından avtomatik unikal slug yaradır', function (): void {
    $company = CompanyFactory::new()->create([
        'name' => 'Deel',
        'founded_year' => 2019,
        'slug' => null,
    ]);

    expect($company->fresh()->slug)->toBe('deel');

    // Eyni adlı ikinci şirkət `-1` şəkilçisi alır.
    $duplicate = CompanyFactory::new()->create([
        'name' => 'Deel',
        'slug' => null,
    ]);

    expect($duplicate->fresh()->slug)->toBe('deel-1');
});

it('admin paneldə əl ilə verilmiş slug-ı qoruyur', function (): void {
    $company = CompanyFactory::new()->create([
        'name' => 'Deel',
        'slug' => 'deel-company',
    ]);

    expect($company->fresh()->slug)->toBe('deel-company');
});

it('ad dəyişdikdə mövcud slug-ı dəyişmir', function (): void {
    $company = CompanyFactory::new()->create([
        'name' => 'Köhnə Ad',
        'slug' => 'kohne-ad',
    ]);

    $company->update(['name' => 'Yeni Ad']);

    expect($company->fresh()->slug)->toBe('kohne-ad');
});

it('rəqəmsal slug-ı olan şirkət üçün təkrar yaradılmır', function (): void {
    // Model mövcud slug-a toxunmur; köhnə rəqəmsal slug-ları backfill miqrasiyası düzəldir.
    $company = CompanyFactory::new()->create([
        'name' => 'Deel',
        'slug' => '2019',
    ]);

    expect($company->fresh()->slug)->toBe('2019');
});
