<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-line warehouse for sales that pull stock from multiple locations.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sale_details') && ! Schema::hasColumn('sale_details', 'warehouse_id')) {
            Schema::table('sale_details', function (Blueprint $table) {
                $table->integer('warehouse_id')->nullable()->after('sale_id')->index('sale_details_warehouse_id');
            });
        }

        if (Schema::hasTable('draft_sale_details') && ! Schema::hasColumn('draft_sale_details', 'warehouse_id')) {
            Schema::table('draft_sale_details', function (Blueprint $table) {
                $table->integer('warehouse_id')->nullable()->after('draft_sale_id')->index('draft_sale_details_warehouse_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sale_details') && Schema::hasColumn('sale_details', 'warehouse_id')) {
            Schema::table('sale_details', function (Blueprint $table) {
                $table->dropColumn('warehouse_id');
            });
        }

        if (Schema::hasTable('draft_sale_details') && Schema::hasColumn('draft_sale_details', 'warehouse_id')) {
            Schema::table('draft_sale_details', function (Blueprint $table) {
                $table->dropColumn('warehouse_id');
            });
        }
    }
};