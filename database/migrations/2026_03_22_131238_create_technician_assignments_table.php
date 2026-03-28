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
        Schema::create('technician_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jobcard_id');
            $table->unsignedBigInteger('technician_id');
            $table->date('assigned_date');
            $table->string('status')->default('Pending'); // Pending, In Progress, Completed
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('jobcard_id')->references('id')->on('vehicle_jobcards')->onDelete('cascade');
            $table->foreign('technician_id')->references('id')->on('technicians')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technician_assignments');
    }
};
