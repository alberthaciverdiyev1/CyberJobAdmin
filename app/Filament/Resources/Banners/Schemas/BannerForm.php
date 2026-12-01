<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif'])
                    ->maxSize(5120)
                    ->required()
                    ->disk('public')
                    ->directory('banners')
                    ->visibility('public')
                    ->imageEditor()
                    ->columnSpanFull(),
                Select::make('location')
                    ->label('Yerləşmə')
                    ->options([
                        'home_hero'            => 'Ana səhifə - Əsas banner',
                        'small'                => 'Vakansiya siyahısı - Sol tərəf',
                        'vacancy_card_between' => 'Elanlararası banner',
                        'medium'               => 'Ana səhifə - Yuxarı',
                        'large'                => 'Ana səhifə - Aşağı',
                    ])
                    ->required(),
                TextInput::make('link')
                    ->label('Link'),
                DateTimePicker::make('start_at')
                    ->label('Başlama Tarixi')
                    ->default(now())
                    ->required(),
                DateTimePicker::make('expiration_date')
                    ->label('Bitmə Tarixi')
                    ->default(now()->addDays(30))
                    ->required(),
                Toggle::make('is_active')
                    ->label('Aktiv')
                    ->default(true)
                    ->required(),
                Toggle::make('is_desktop')
                    ->label('Masaüstü üçün')
                    ->required(),
            ]);
    }
}
