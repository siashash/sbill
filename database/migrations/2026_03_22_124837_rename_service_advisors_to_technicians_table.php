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
        if (Schema::hasTable('service_advisors')) {
            Schema::rename('service_advisors', 'technicians');
        }

        Schema::table('technicians', function (Blueprint $table) {
            if (Schema::hasColumn('technicians', 'adv_name')) {
                $table->renameColumn('adv_name', 'Name');
            }
            if (!Schema::hasColumn('technicians', 'Tech_Profile')) {
                $table->string('Tech_Profile', 255)->nullable()->after('Name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('technicians', function (Blueprint $table) {
            if (Schema::hasColumn('technicians', 'Name')) {
                $table->renameColumn('Name', 'adv_name');
            }
            if (Schema::hasColumn('technicians', 'Tech_Profile')) {
                $table->dropColumn('Tech_Profile');
            }
        });

        if (Schema::hasTable('technicians')) {
            Schema::rename('technicians', 'service_advisors');
        }
    }
};
