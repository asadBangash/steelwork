<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pakistan / PKR / steel-shop defaults for existing installs (steelwork fork).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('currencies')) {
            $row = DB::table('currencies')->where('id', 1)->first();
            if ($row && strtoupper((string) $row->code) !== 'PKR') {
                DB::table('currencies')->where('id', 1)->update([
                    'code' => 'PKR',
                    'name' => 'Pakistani Rupee',
                    'symbol' => 'Rs',
                ]);
            }
        }

        if (Schema::hasTable('settings')) {
            $settings = DB::table('settings')->where('id', 1)->first();
            if ($settings) {
                $updates = ['developed_by' => 'G-TechX'];
                $footer = trim((string) ($settings->footer ?? ''));
                if ($footer === '' || stripos($footer, 'Stocky') !== false) {
                    $updates['footer'] = '© '.date('Y').' G-TechX. All rights reserved.';
                }
                DB::table('settings')->where('id', 1)->update($updates);
            }
        }

        if (Schema::hasTable('clients')) {
            DB::table('clients')->where('id', 1)->where('name', 'walk-in-customer')->update([
                'country' => 'Pakistan',
                'city' => 'Lahore',
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive defaults migration — no rollback.
    }
};