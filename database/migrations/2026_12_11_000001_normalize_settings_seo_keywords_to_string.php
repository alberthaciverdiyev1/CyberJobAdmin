<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * SEO açar sözlər əvvəllər TagsInput səbəbilə JSON massivi (`["a","b"]`)
 * kimi yazılırdı. Sütun isə adi mətn sütunudur — dəyərləri vergüllə
 * ayrılmış mətnə çeviririk ki, həm form, həm də xarici istifadəçilər
 * eyni formatı görsün.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')
            ->whereNotNull('seo_keywords')
            ->orderBy('id')
            ->each(function (object $row): void {
                $decoded = json_decode((string) $row->seo_keywords, true);

                if (! is_array($decoded)) {
                    return;
                }

                $keywords = array_filter(
                    array_map(static fn (mixed $keyword): string => trim((string) $keyword), $decoded),
                    static fn (string $keyword): bool => $keyword !== '',
                );

                DB::table('settings')
                    ->where('id', $row->id)
                    ->update(['seo_keywords' => implode(', ', $keywords)]);
            });
    }

    public function down(): void
    {
        // Mətn formatı əvvəlki vəziyyətə qaytarılmır — məlumat itkisi olmasın.
    }
};
