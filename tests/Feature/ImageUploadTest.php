<?php

use App\Filament\Resources\Banners\Pages\EditBanner;
use App\Models\User;
use Database\Factories\BannerFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

/**
 * Admin paneldə FileUpload bileseninin PNG/JPG/WebP qəbul edib
 * public diskə yazdığını yoxlayır.
 */
it('PNG, JPG və WebP şəkilləri admin formundan yükləyir', function (string $name, string $base64): void {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());

    $banner = BannerFactory::new()->create([
        'location' => 'small',
    ]);

    $file = UploadedFile::fake()->createWithContent($name, base64_decode($base64));

    Livewire::test(EditBanner::class, ['record' => $banner->id])
        ->fillForm(['image' => $file])
        ->call('save')
        ->assertHasNoFormErrors();

    $saved = $banner->fresh();

    expect($saved->image)->not->toBeNull()
        ->and(Storage::disk('public')->exists($saved->image))->toBeTrue();
})->with([
    'png' => [
        'test.png',
        'iVBORw0KGgoAAAANSUhEUgAAAHgAAABQAQMAAADoVSPKAAAAIGNIUk0AAHomAACAhAAA+gAAAIDoAAB1MAAA6mAAADqYAAAXcJy6UTwAAAADUExURf8AABniCTcAAAAHdElNRQfqDAsLLRBYMl0uAAAAJXRFWHRkYXRlOmNyZWF0ZQAyMDI2LTEyLTExVDExOjQ1OjE2KzAwOjAw/2PuhgAAACV0RVh0ZGF0ZTptb2RpZnkAMjAyNi0xMi0xMVQxMTo0NToxNiswMDowMI4+VjoAAAAodEVYdGRhdGU6dGltZXN0YW1wADIwMjYtMTItMTFUMTE6NDU6MTYrMDA6MDDZK3flAAAAEklEQVQ4y2NgGAWjYBSMgpEJAAUAAAEvwYmaAAAAAElFTkSuQmCC',
    ],
    'jpg' => [
        'test.jpg',
        '/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAMCAgICAgMCAgIDAwMDBAYEBAQEBAgGBgUGCQgKCgkICQkKDA8MCgsOCwkJDRENDg8QEBEQCgwSExIQEw8QEBD/2wBDAQMDAwQDBAgEBAgQCwkLEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBD/wAARCABQAHgDAREAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAb/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFgEBAQEAAAAAAAAAAAAAAAAAAAgJ/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEQMRAD8Au0Ps4gAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAH/2Q==',
    ],
    'webp' => [
        'test.webp',
        'UklGRl4AAABXRUJQVlA4IFIAAADwBACdASp4AFAAPpFIoUylpCMiIMgAsBIJaQAABkuLAPqlrG1DnGUA91N9G1DnAAAA/vVYv//7nA//2cD//ZwP46//Xqlrk6P4IEcRwAAAAAAA',
    ],
]);
