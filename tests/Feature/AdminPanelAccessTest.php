<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('admin panelinə giriş edə bilir', function (): void {
    $user = User::factory()->create();

    // Filament qeyri-local mühitdə FilamentUser olmayan istifadəçini 403 ilə bloklayır.
    $this->actingAs($user)
        ->get('/admin')
        ->assertSuccessful();
});
