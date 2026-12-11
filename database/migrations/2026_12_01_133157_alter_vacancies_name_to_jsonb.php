<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // SQLite (test mühiti) JSONB tipini dəstəkləmir; bu miqrasiya yalnız PostgreSQL üçündür.
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // `name` daha önce varchar(255) idi; model ise 'array' cast kullanıyordu.
        // Bu uyumsuzluk hem arama sorgularında (varchar ->> json path) hata
        // veriyor hem de üç dilli JSON 255 karakteri aşınca veri kaybına yol açıyordu.
        DB::statement(<<<'SQL'
            ALTER TABLE vacancies
            ALTER COLUMN name TYPE jsonb
            USING CASE
                WHEN name IS NULL OR btrim(name) = '' THEN jsonb_build_object('az', '')
                WHEN name ~ '^\s*\{' THEN name::jsonb
                ELSE jsonb_build_object('az', name::text)
            END
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement(<<<'SQL'
            ALTER TABLE vacancies
            ALTER COLUMN name TYPE character varying(255)
            USING name::text
        SQL);
    }
};
