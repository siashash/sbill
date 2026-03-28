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
        if (Schema::hasTable('vehicle_service_jobs')) {
            return;
        }

        Schema::create('vehicle_service_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_name', 255);
            $table->decimal('amount', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_service_jobs');
    }
};
