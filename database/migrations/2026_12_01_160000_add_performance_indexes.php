<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Web tərəfin ən çox istifadə etdiyi filtr və sıralama sorğuları üçün
     * indekslər. Hamısı "IF NOT EXISTS" ilə yazılır — təkrar çalışmaq təhlükəsizdir.
     */
    private array $indexes = [
        // Vakansiya siyahısı: aktiv + silinməmiş + müddəti bitməmiş + sıralama.
        'vacancies_active_expire_created_idx'
            => 'CREATE INDEX IF NOT EXISTS vacancies_active_expire_created_idx
                ON vacancies (is_active, deleted_at, expire_date, created_at DESC)',
        'vacancies_bring_top_premium_created_idx'
            => 'CREATE INDEX IF NOT EXISTS vacancies_bring_top_premium_created_idx
                ON vacancies (is_bring_top DESC, is_premium DESC, created_at DESC)',
        'vacancies_city_id_idx'
            => 'CREATE INDEX IF NOT EXISTS vacancies_city_id_idx ON vacancies (city_id)',
        'vacancies_category_id_idx'
            => 'CREATE INDEX IF NOT EXISTS vacancies_category_id_idx ON vacancies (category_id)',
        'vacancies_company_id_idx'
            => 'CREATE INDEX IF NOT EXISTS vacancies_company_id_idx ON vacancies (company_id)',
        // Şirkət siyahısı.
        'companies_active_created_idx'
            => 'CREATE INDEX IF NOT EXISTS companies_active_created_idx
                ON companies (is_active, deleted_at, created_at DESC)',
        'companies_category_id_idx'
            => 'CREATE INDEX IF NOT EXISTS companies_category_id_idx ON companies (category_id)',
        // Məqalə siyahısı.
        'blogs_active_created_idx'
            => 'CREATE INDEX IF NOT EXISTS blogs_active_created_idx
                ON blogs (is_active, deleted_at, created_at DESC)',
        // Banner sorğusu.
        'banners_active_dates_idx'
            => 'CREATE INDEX IF NOT EXISTS banners_active_dates_idx
                ON banners (is_active, start_at, expiration_date)',
        // Vakansiya ↔ filtr əlaqə cədvəli.
        'vacancy_filters_vacancy_id_idx'
            => 'CREATE INDEX IF NOT EXISTS vacancy_filters_vacancy_id_idx ON vacancy_filters (vacancy_id)',
        'vacancy_filters_filter_id_idx'
            => 'CREATE INDEX IF NOT EXISTS vacancy_filters_filter_id_idx ON vacancy_filters (filter_id)',
    ];

    /**
     * Admin paneldə json sütunlarda ILIKE %axtarış% üçün trigram indeksləri.
     */
    private array $trigramIndexes = [
        'vacancies_name_az_trgm_idx'
            => "CREATE INDEX IF NOT EXISTS vacancies_name_az_trgm_idx
                ON vacancies USING gin (lower(name->>'az') gin_trgm_ops)",
        'companies_name_trgm_idx'
            => 'CREATE INDEX IF NOT EXISTS companies_name_trgm_idx
                ON companies USING gin (lower(name) gin_trgm_ops)',
        'blogs_title_az_trgm_idx'
            => "CREATE INDEX IF NOT EXISTS blogs_title_az_trgm_idx
                ON blogs USING gin (lower(title->>'az') gin_trgm_ops)",
        'company_categories_name_az_trgm_idx'
            => "CREATE INDEX IF NOT EXISTS company_categories_name_az_trgm_idx
                ON company_categories USING gin (lower(name->>'az') gin_trgm_ops)",
    ];

    public function up(): void
    {
        foreach ($this->indexes as $sql) {
            DB::statement($sql);
        }

        // pg_trgm mövcud deyilsə və ya icazə yoxdursa, sadə indekslər kifayətdir.
        try {
            DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');

            foreach ($this->trigramIndexes as $sql) {
                DB::statement($sql);
            }
        } catch (\Throwable) {
            // Trigramsız da işlək qalır.
        }
    }

    public function down(): void
    {
        foreach (array_merge(
            array_keys($this->indexes),
            array_keys($this->trigramIndexes),
        ) as $index) {
            DB::statement("DROP INDEX IF EXISTS {$index}");
        }
    }
};
