<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const DISABLE_KEYS = [
        'assets',
        'projects',
        'bookings',
        'service',
        'fleet',
        'hospital',
        'school',
    ];

    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'module_flags')) {
            return;
        }

        foreach (DB::table('settings')->get(['id', 'module_flags']) as $row) {
            $flags = $row->module_flags ? json_decode($row->module_flags, true) : [];
            if (! is_array($flags)) {
                $flags = [];
            }
            foreach (self::DISABLE_KEYS as $key) {
                $flags[$key] = false;
            }
            DB::table('settings')->where('id', $row->id)->update([
                'module_flags' => json_encode($flags),
            ]);
        }
    }

    public function down(): void
    {
        // Leave flags as-is on rollback.
    }
};