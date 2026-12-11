<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Şirkət slug-ları sonradan əlavə olunduğu üçün mövcud şirkətlərin slug-ı boş
 * qalmışdı və .NET saytı linkləri `/companies/{id}` kimi qururdu. Rəqəmsal
 * slug-lar isə `{id:int}` route-u ilə toqquşub 404 verirdi. Bu miqrasiya:
 * - boş slug-ları şirkət adından yaradır,
 * - yalnız rəqəmlərdən ibarət (məs. təsis ili) slug-ları da addan yenidən yaradır.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('companies')
            ->select(['id', 'name', 'slug'])
            ->orderBy('id')
            ->chunkById(500, function ($companies): void {
                foreach ($companies as $company) {
                    $slug = trim((string) $company->slug);

                    // Mövcud mətn slug-ı toxunulmadan saxlanılır.
                    if ($slug !== '' && ! ctype_digit($slug)) {
                        continue;
                    }

                    $base = Str::slug((string) $company->name);
                    $base = $base !== '' ? $base : 'sirket';

                    $candidate = $base;
                    $i = 1;

                    while (DB::table('companies')
                        ->where('slug', $candidate)
                        ->where('id', '!=', $company->id)
                        ->exists()) {
                        $candidate = $base.'-'.$i++;
                    }

                    DB::table('companies')
                        ->where('id', $company->id)
                        ->update(['slug' => $candidate]);
                }
            });
    }

    public function down(): void
    {
        // Slug-lar məzmunlu məlumatdır — geri qaytarmaq mənasızdır.
    }
};
