<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Mövcud (köhnə) vakansiyalar üçün slug generasiya edir.
     * Köhnə linklər id ilə işləməyə davam etdiyi üçün heç bir paylaşım linki pozulmur.
     */
    public function up(): void
    {
        $taken = array_flip(
            DB::table('vacancies')->whereNotNull('slug')->pluck('slug')->all()
        );

        $rows = DB::table('vacancies')
            ->whereNull('slug')
            ->orderBy('id')
            ->get(['id', 'name']);

        foreach ($rows as $row) {
            $name = json_decode((string) $row->name, true);
            $base = is_array($name) ? ($name['az'] ?? reset($name)) : $row->name;

            $slug = Str::slug((string) $base);
            $slug = $slug !== '' ? $slug : 'vakansiya';

            $original = $slug;
            $i = 1;
            while (isset($taken[$slug])) {
                $slug = $original.'-'.$i++;
            }

            $taken[$slug] = true;

            DB::table('vacancies')
                ->where('id', $row->id)
                ->update(['slug' => $slug]);
        }
    }

    /**
     * Geri qaytarmaq təhlükəlidir: hansı slug-ın bu migration tərəfindən
     * yaradıldığını ayırd etmək mümkün deyil, ona görə məlumat silinmir.
     */
    public function down(): void
    {
        //
    }
};
