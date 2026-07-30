<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Dillər')
                    ->tabs([
                        self::makeLanguageTab('Azərbaycan', 'az'),
                        self::makeLanguageTab('English', 'en'),
                        self::makeLanguageTab('Русский', 'ru'),
                    ])->columnSpanFull(),

                Select::make('parent_id')
                    ->label('Üst Kateqoriya')
                    ->relationship('parent', 'name->az')
                    ->placeholder('Ana Kateqoriya Olaraq Təyin Et')
                    ->searchable()
                    ->preload(),

                Select::make('icon')
                    ->label('İkon')
                    ->options(fn (): array => self::getPhosphorIcons())
                    ->allowHtml()
                    ->native(false)
                    ->searchable()
                    ->columnSpanFull(),
            ]);
    }

    private static function makeLanguageTab(string $label, string $code): Tabs\Tab
    {
        return Tabs\Tab::make($label)
            ->schema([
                TextInput::make("name.{$code}")
                    ->label("Kateqoriya Adı ({$label})")
                    ->required($code === 'az')
                    ->placeholder($label . ' dilində ad daxil edin...'),
            ]);
    }

    private static function getPhosphorIcons(): array
    {
        $svgPath = base_path('vendor/codeat3/blade-phosphor-icons/resources/svg');
        $icons = [];

        if (!is_dir($svgPath)) {
            return $icons;
        }

        $files = scandir($svgPath);
        sort($files);

        foreach ($files as $file) {
            if (str_ends_with($file, '-bold.svg')) {
                $name = pathinfo($file, PATHINFO_FILENAME);
                $value = 'ph-' . $name;

                $svgContent = file_get_contents($svgPath . '/' . $file);
                $displayName = self::formatIconName($name);
                $badge = '<span class="text-xs text-gray-400 font-mono ml-auto">Phosphor</span>';

                $icons[$value] = '<div class="flex items-center gap-3 w-full">'
                    . '<span style="width:20px;height:20px;display:inline-flex;align-items:center;color:rgb(107,114,128);flex-shrink:0">'
                    . $svgContent
                    . '</span>'
                    . '<span>' . $displayName . '</span>'
                    . $badge
                    . '</div>';
            }
        }

        return $icons;
    }

    private static function formatIconName(string $name): string
    {
        // Remove trailing -bold or other style suffixes for display
        $display = preg_replace('/-(bold|fill|light|thin|duotone)$/', '', $name);
        return str($display)
            ->replace(['-', '_'], ' ')
            ->title();
    }
}
