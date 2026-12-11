<?php

use App\Filament\Resources\Settings\Pages\EditSetting;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function settingsPageKw(mixed $keywords): mixed
{
    test()->actingAs(User::factory()->create());
    $setting = Setting::create(['site_name' => 'X', 'seo_keywords' => $keywords]);
    $page = Livewire::test(EditSetting::class, ['record' => $setting->id])->instance();

    return data_get($page->getSchema('form')?->getComponent(
        fn ($component) => $component->getStatePath() === 'data.seo_keywords'
    )?->getState(), null);
}

it('seo_keywords null olanda boş array kimi hidratlanır', function (): void {
    expect(settingsPageKw(null))->toBe([]);
});

it('seo_keywords mətnini vergüllə bölüb trim edir', function (): void {
    expect(settingsPageKw('a, b ,c'))->toBe(['a', 'b', 'c']);
});

it('seo_keywords array kimi saxlananda vergüllü mətnə çevrilir', function (): void {
    $this->actingAs(User::factory()->create());
    $setting = Setting::create(['site_name' => 'X', 'seo_keywords' => null]);

    Livewire::test(EditSetting::class, ['record' => $setting->id])
        ->fillForm(['seo_keywords' => ['iş', 'vakansiya']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($setting->fresh()->seo_keywords)->toBe('iş, vakansiya');
});
