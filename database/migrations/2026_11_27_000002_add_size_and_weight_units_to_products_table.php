<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'product_size')) {
                $table->decimal('product_size', 15, 3)->nullable()->after('weight');
            }
            if (! Schema::hasColumn('products', 'size_unit')) {
                $table->string('size_unit', 20)->nullable()->after('product_size');
            }
            if (! Schema::hasColumn('products', 'weight_unit')) {
                $table->string('weight_unit', 20)->nullable()->default('kg')->after('size_unit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['product_size', 'size_unit', 'weight_unit'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};