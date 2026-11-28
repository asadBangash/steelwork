<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fix "Invalid key supplied" (Passport / OAuth2) on production after deploy.
 * Keys are never committed to git — generate them on each server.
 */
class EnsurePassportKeys extends Command
{
    protected $signature = 'passport:ensure-keys';

    protected $description = 'Generate Passport RSA keys and a personal access client when missing';

    public function handle(): int
    {
        $private = storage_path('oauth-private.key');
        $public = storage_path('oauth-public.key');

        if (! $this->keysLookValid($private, $public)) {
            $this->warn('Passport keys missing or invalid — generating new keys…');
            Artisan::call('passport:keys', ['--force' => true]);
            $this->line(Artisan::output());
        } else {
            $this->info('Passport RSA keys already present.');
        }

        @chmod($private, 0600);
        @chmod($public, 0600);

        if (Schema::hasTable('oauth_clients') && ! $this->hasPersonalAccessClient()) {
            $this->warn('No personal access OAuth client — running passport:install…');
            Artisan::call('passport:install', ['--force' => true]);
            $this->line(Artisan::output());
        }

        $this->newLine();
        $this->info('Done. All users must sign in again (old API tokens were signed with any previous keys).');

        return self::SUCCESS;
    }

    private function keysLookValid(string $private, string $public): bool
    {
        foreach ([$private, $public] as $path) {
            if (! is_file($path) || filesize($path) < 32) {
                return false;
            }
            $head = @file_get_contents($path, false, null, 0, 40);

            if ($head === false || ! str_contains($head, 'BEGIN')) {
                return false;
            }
        }

        return true;
    }

    private function hasPersonalAccessClient(): bool
    {
        return DB::table('oauth_clients')
            ->where('personal_access_client', true)
            ->where('revoked', false)
            ->exists();
    }
}