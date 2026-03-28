<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE suppliers ADD PRIMARY KEY (supplier_id)');
        DB::statement('ALTER TABLE suppliers MODIFY supplier_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE suppliers MODIFY supplier_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE suppliers DROP PRIMARY KEY');
    }
};
