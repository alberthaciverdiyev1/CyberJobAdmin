<?php

namespace App\Console\Commands;

use App\Models\Company;
use Illuminate\Console\Command;

class FixCompanyVerified extends Command
{
    protected $signature = 'fix:company-verified';
    protected $description = 'Reset is_verified to false for companies that should not be verified (run after adding boolean cast)';

    public function handle()
    {
        $this->info('Current is_verified values:');
        $this->table(
            ['ID', 'Name', 'is_verified (raw)', 'is_verified (bool)'],
            Company::all()->map(fn ($c) => [
                $c->id,
                $c->name,
                var_export($c->getRawOriginal('is_verified'), true),
                $c->is_verified ? 'true' : 'false',
            ])
        );

        if ($this->confirm('Do you want to mark all companies as unverified? You can re-enable them manually.')) {
            Company::query()->update(['is_verified' => false]);
            $this->info('All companies set to unverified. Use admin panel to re-enable blue ticks.');
        }
    }
}
