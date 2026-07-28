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
                    ->options(fn (): array => self::getFontAwesomeIcons())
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

    private static function getFontAwesomeIcons(): array
    {
        $sets = [
            'fas' => ['dir' => 'solid', 'label' => 'Solid'],
            'far' => ['dir' => 'regular', 'label' => 'Regular'],
            'fab' => ['dir' => 'brands', 'label' => 'Brands'],
        ];

        $icons = [];

        foreach ($sets as $prefix => $set) {
            $path = resource_path('icons/blade-fontawesome/' . $set['dir']);

            if (!is_dir($path)) {
                continue;
            }

            $files = scandir($path);
            sort($files);

            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'svg') {
                    $name = pathinfo($file, PATHINFO_FILENAME);
                    $value = $prefix . '-' . $name;

                    $svgContent = file_get_contents($path . '/' . $file);
                    $label = self::formatIconLabel($name, $svgContent, $set['label']);
                    $icons[$value] = $label;
                }
            }
        }

        return $icons;
    }

    private static function formatIconLabel(string $name, string $svg, string $group = ''): string
    {
        $badge = $group ? '<span class="text-xs text-gray-400 font-mono ml-auto">' . $group . '</span>' : '';
        return '<div class="flex items-center gap-3 w-full">'
            . '<span style="width:20px;height:20px;display:inline-flex;align-items:center;color:rgb(107,114,128);flex-shrink:0">'
            . $svg
            . '</span>'
            . '<span>' . self::formatIconName($name) . '</span>'
            . $badge
            . '</div>';
    }



    private static function formatIconName(string $name): string
    {
        return str($name)
            ->replace(['-', '_'], ' ')
            ->title();
    }
}
