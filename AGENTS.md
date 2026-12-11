# CyberJobAdmin — AGENTS.md

## Project Overview

Laravel 12 + Filament 5 admin panel for a job portal (Azerbaijani market). Manages vacancies, companies, categories, cities, banners, blogs, FAQs, filters, partners, subscriptions, settings, and legal agreements.

**Stack**: PHP 8.2+, Laravel 12, Filament 5, MySQL, Tailwind CSS 4, Vite 7, FontAwesome 7, Pest PHP

---

## Directory Structure

```
app/
├── Filament/
│   ├── Resources/{Entity}/
│   │   ├── {Entity}Resource.php          # Main resource (model, nav, pages)
│   │   ├── Pages/{Create,Edit,List,View}Entity.php
│   │   ├── Schemas/{Entity}Form.php      # Form definitions
│   │   ├── Tables/{Entity}Table.php      # Table definitions
│   │   └── RelationManagers/             # Relation managers
│   └── Widgets/                          # Dashboard widgets
├── Models/
│   ├── Banner.php
│   ├── Blog.php
│   ├── Category.php
│   ├── City.php
│   ├── Company.php
│   ├── CompanyCategory.php
│   ├── Faq.php
│   ├── Filter.php
│   ├── LegalTermAndUserAgreement.php
│   ├── Partner.php
│   ├── Setting.php
│   ├── Subscribe.php
│   ├── SubscriptionPlan.php
│   ├── SubscriptionPlanOption.php
│   ├── User.php
│   └── Vacancy.php
└── Providers/
config/
database/
├── factories/       # 11 factories
├── migrations/      # ~30 migrations
└── seeders/         # 12 seeders
resources/views/
routes/
└── web.php
tests/
├── Feature/
├── Unit/
├── Pest.php
└── TestCase.php
```

---

## Coding Conventions

### General
- PSR-4 autoloading (`App\` → `app/`)
- Return type hints on all methods
- Nullable return types with `?Type` syntax
- Null-safe `?->` operator preferred
- Labels in Azerbaijani (UI-facing strings)

### Eloquent Models
- `protected $fillable = [...]` for mass-assignment
- `protected $casts = [...]` with specific types (`boolean`, `datetime`, `date`, `integer`, `float`, `array`)
- Multi-language fields stored as JSON `array` cast (e.g. `name => 'array'` with `name->az` accessor)
- Relationship methods with return type hints (`BelongsTo`, `HasMany`, `BelongsToMany`)

### Filament Resources
- Pattern: `App\Filament\Resources\{Entity}\{Entity}Resource.php`
- Form schema in separate `Schemas\{Entity}Form.php` with `public static function configure(Schema $schema): Schema`
- Table config in separate `Tables\{Entity}Table.php` with `public static function configure(Table $table): Table`
- Relation managers in `RelationManagers/` subdirectory
- Navigation groups in Azerbaijani (e.g. `'İşlər'`, `'Sayt'`)
- `$modelLabel`, `$pluralModelLabel`, `$navigationLabel` in Azerbaijani
- `$navigationIcon` using `Heroicon::Outlined*`
- `$recordTitleAttribute` for global search

### Filament Forms
- `Section::make('Başlıq')->schema([...])` for grouping
- `Grid::make(N)->schema([...])` for columns
- Components: `TextInput`, `Select`, `RichEditor`, `FileUpload`, `Toggle`, `DateTimePicker`
- Relationship selects: `->relationship('relation', 'name->az')` for translated fields
- Inline dynamic selects via `afterStateHydrated` / `saveRelationshipsUsing` closures

### Filament Tables
- `TextColumn`, `IconColumn`, `ToggleColumn` with `onColor`/`offColor`
- `ToggleColumn` for boolean toggles
- `->badge()` with `->color()` for status indicators
- `->toggleable(isToggledHiddenByDefault: true)` for optional columns
- `->date('d.m.Y')` for date formatting
- `->words(N)` for truncation
- `->searchable()` on searchable columns
- `->sortable()` on sortable columns
- `->defaultSort('created_at', 'desc')`
- Record actions: `EditAction`, `ViewAction`, `DeleteAction`
- Bulk actions via `BulkActionGroup`

### Migrations
- Timestamp-prefixed filenames
- Schema builder with `Blueprint`
- `$table->id()`, `$table->foreignId()->constrained()->cascadeOnDelete()`
- Incremental additions via separate migration files

### Seeders
- Called from `DatabaseSeeder::run()` in order
- `use WithoutModelEvents` trait
- `Seeder::call()` for ordered execution

### Tests
- Pest PHP framework
- Located in `tests/Feature/` and `tests/Unit/`

### Git
- Descriptive commit messages summarizing changes
- Co-Authored-By trailer for AI-assisted commits

---

## Commands

```bash
# Dev server (parallel: serve + queue + logs + vite)
composer dev

# Run tests
composer test
# or
php artisan test

# Code style
./vendor/bin/pint

# Migrate
php artisan migrate

# Migrate + seed
php artisan migrate --seed

# Create migration
php artisan make:migration add_field_to_entities_table

# Make model with migration
php artisan make:model Entity -m
```
