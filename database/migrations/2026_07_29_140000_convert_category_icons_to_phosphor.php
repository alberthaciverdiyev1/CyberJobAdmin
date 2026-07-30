<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const ICON_MAP = [
        // Technology
        'fas-display' => 'ph-monitor-bold',
        'fas-code' => 'ph-code-bold',
        'fas-database' => 'ph-database-bold',
        'fas-globe' => 'ph-globe-bold',
        'fas-server' => 'ph-server-bold',
        'fas-network-wired' => 'ph-network-bold',
        'fas-shield-halved' => 'ph-shield-bold',
        'fas-cloud' => 'ph-cloud-bold',
        'fas-mobile-screen-button' => 'ph-device-mobile-bold',
        'fas-pen-ruler' => 'ph-ruler-bold',
        'fas-chart-line' => 'ph-chart-line-bold',
        'fas-brain' => 'ph-brain-bold',
        'fas-robot' => 'ph-robot-bold',
        'fas-gears' => 'ph-gear-bold',

        // Business
        'fas-briefcase' => 'ph-briefcase-bold',
        'fas-building' => 'ph-building-bold',
        'fas-bullhorn' => 'ph-megaphone-bold',

        // Finance
        'fas-dollar-sign' => 'ph-currency-dollar-bold',

        // Healthcare
        'fas-heart' => 'ph-heart-bold',
        'fas-palette' => 'ph-palette-bold',
        'fas-chart-bar' => 'ph-chart-bar-bold',

        // Education
        'fas-graduation-cap' => 'ph-graduation-cap-bold',
        'fas-envelope' => 'ph-envelope-bold',
        'fas-cart-shopping' => 'ph-shopping-cart-bold',
        'fas-camera' => 'ph-camera-bold',
        'fas-headset' => 'ph-headset-bold',

        // Logistics & Transport
        'fas-truck' => 'ph-truck-bold',

        // Service
        'fas-hand' => 'ph-hand-bold',

        // Legal
        'fas-scale-balanced' => 'ph-scales-bold',

        // Heroicon-o → Phosphor
        'heroicon-o-computer-desktop' => 'ph-monitor-bold',
        'heroicon-o-briefcase' => 'ph-briefcase-bold',
        'heroicon-o-currency-dollar' => 'ph-currency-dollar-bold',
        'heroicon-o-heart' => 'ph-heart-bold',
        'heroicon-o-academic-cap' => 'ph-graduation-cap-bold',
        'heroicon-o-building-office' => 'ph-building-bold',
        'heroicon-o-megaphone' => 'ph-megaphone-bold',
        'heroicon-o-truck' => 'ph-truck-bold',
        'heroicon-o-hand-raised' => 'ph-hand-bold',
        'heroicon-o-scale' => 'ph-scales-bold',
    ];

    private const FA_PREFIXES = ['fas-', 'far-', 'fab-'];
    private const HEROICON_PREFIXES = ['heroicon-o-', 'heroicon-s-'];

    public function up(): void
    {
        DB::table('categories')
            ->whereNotNull('icon')
            ->orderBy('id')
            ->get()
            ->each(function (object $category) {
                $icon = $category->icon;
                $newIcon = self::ICON_MAP[$icon] ?? null;

                if ($newIcon) {
                    DB::table('categories')
                        ->where('id', $category->id)
                        ->update(['icon' => $newIcon]);
                } else {
                    // Try to auto-convert: if it starts with fas-/far-/fab-, map to phosphor if possible
                    foreach (self::FA_PREFIXES as $prefix) {
                        if (str_starts_with($icon, $prefix)) {
                            $name = substr($icon, strlen($prefix));
                            $phosphorName = 'ph-' . $name . '-bold';
                            $svgPath = base_path('vendor/codeat3/blade-phosphor-icons/resources/svg/' . $name . '-bold.svg');
                            if (file_exists($svgPath)) {
                                DB::table('categories')
                                    ->where('id', $category->id)
                                    ->update(['icon' => $phosphorName]);
                            }
                            break;
                        }
                    }
                    // Try heroicon prefix
                    foreach (self::HEROICON_PREFIXES as $prefix) {
                        if (str_starts_with($icon, $prefix)) {
                            $name = substr($icon, strlen($prefix));
                            $phosphorName = 'ph-' . $name . '-bold';
                            $svgPath = base_path('vendor/codeat3/blade-phosphor-icons/resources/svg/' . $name . '-bold.svg');
                            if (file_exists($svgPath)) {
                                DB::table('categories')
                                    ->where('id', $category->id)
                                    ->update(['icon' => $phosphorName]);
                            }
                            break;
                        }
                    }
                }
            });
    }

    public function down(): void
    {
        $reverseMap = [];
        foreach (self::ICON_MAP as $old => $ph) {
            $reverseMap[$ph] = $old;
        }

        DB::table('categories')
            ->whereNotNull('icon')
            ->orderBy('id')
            ->get()
            ->each(function (object $category) use ($reverseMap) {
                $icon = $category->icon;
                if (isset($reverseMap[$icon])) {
                    DB::table('categories')
                        ->where('id', $category->id)
                        ->update(['icon' => $reverseMap[$icon]]);
                } elseif (str_starts_with($icon, 'ph-')) {
                    $name = substr($icon, 3);
                    $faName = preg_replace('/-(bold|fill|light|thin|duotone)$/', '', $name);
                    DB::table('categories')
                        ->where('id', $category->id)
                        ->update(['icon' => 'heroicon-o-' . $faName]);
                }
            });
    }
};
