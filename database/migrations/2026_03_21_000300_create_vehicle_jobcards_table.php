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
        if (Schema::hasTable('vehicle_jobcards')) {
            return;
        }

        Schema::create('vehicle_jobcards', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('jcno', 50)->unique();
            $table->string('veh_regno', 100);
            $table->string('odo_reading', 50)->nullable();
            $table->time('time_in');
            $table->time('time_out')->nullable();
            $table->json('jobs')->nullable();
            $table->json('vehicle_body_report')->nullable();
            $table->string('advisor_name', 150)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_jobcards');
    }
};
