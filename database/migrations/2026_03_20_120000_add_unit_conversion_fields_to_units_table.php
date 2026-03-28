<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            if (!Schema::hasColumn('units', 'prim_uom')) {
                $table->string('prim_uom', 50)->nullable();
            }
            if (!Schema::hasColumn('units', 'prim_uom_conv')) {
                $table->decimal('prim_uom_conv', 15, 4)->nullable();
            }
            if (!Schema::hasColumn('units', 'sec_uom')) {
                $table->string('sec_uom', 50)->nullable();
            }
            if (!Schema::hasColumn('units', 'sec_uom_conv')) {
                $table->decimal('sec_uom_conv', 15, 4)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn(['prim_uom', 'prim_uom_conv', 'sec_uom', 'sec_uom_conv']);
        });
    }
};
