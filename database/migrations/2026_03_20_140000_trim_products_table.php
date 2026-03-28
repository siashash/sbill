<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'primary_uom')) {
                $table->string('primary_uom', 50)->nullable();
            }
            if (! Schema::hasColumn('products', 'primary_uom_price')) {
                $table->decimal('primary_uom_price', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('products', 'sec_uom')) {
                $table->string('sec_uom', 50)->nullable();
            }
            if (! Schema::hasColumn('products', 'sec_uom_price')) {
                $table->decimal('sec_uom_price', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('products', 'discount_percent')) {
                $table->decimal('discount_percent', 5, 2)->default(0);
            }
        });

        if (Schema::hasColumn('products', 'uom')) {
            DB::table('products')->update([
                'primary_uom' => DB::raw('uom'),
            ]);
        }

        if (Schema::hasColumn('products', 'sales_uom')) {
            DB::table('products')->update([
                'sec_uom' => DB::raw('sales_uom'),
            ]);
        }

        if (Schema::hasColumn('products', 'sales_price_bu')) {
            DB::table('products')->update([
                'primary_uom_price' => DB::raw('sales_price_bu'),
            ]);
        }

        if (Schema::hasColumn('products', 'sales_price_su')) {
            DB::table('products')->update([
                'sec_uom_price' => DB::raw('sales_price_su'),
            ]);
        }

        try {
            DB::statement('ALTER TABLE products DROP FOREIGN KEY products_unit_id_foreign');
        } catch (\Throwable $e) {
            // ignore if missing
        }
        try {
            DB::statement('ALTER TABLE products DROP FOREIGN KEY products_base_unit_id_foreign');
        } catch (\Throwable $e) {
            // ignore if missing
        }
        try {
            DB::statement('ALTER TABLE products DROP FOREIGN KEY products_sale_unit_id_foreign');
        } catch (\Throwable $e) {
            // ignore if missing
        }

        Schema::table('products', function (Blueprint $table) {
            $dropColumns = [
                'purchase_price',
                'sales_price_bu',
                'sales_price_su',
                'sale_price',
                'uom',
                'sales_uom',
                'unit_id',
                'base_unit_id',
                'sale_unit_id',
                'conversion_factor',
                'final_price',
                'opening_stock',
                'gst_percent',
            ];

            foreach ($dropColumns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    public function down(): void
    {
        // Intentionally left empty; restoring removed columns is not required.
    }
};
