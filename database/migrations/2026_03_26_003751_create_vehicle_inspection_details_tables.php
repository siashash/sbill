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
        Schema::create('vehicle_inspection_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_inspection_id');
            $table->unsignedBigInteger('service_job_id')->nullable();
            $table->string('service_name');
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('vehicle_inspection_id')->references('id')->on('vehicle_inspections')->onDelete('cascade');
            $table->foreign('service_job_id')->references('id')->on('vehicle_service_jobs')->onDelete('set null');
        });

        Schema::create('vehicle_inspection_spares', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_inspection_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('spare_name');
            $table->decimal('quantity', 10, 2)->default(1.00);
            $table->decimal('unit_price', 10, 2)->default(0.00);
            $table->decimal('total_price', 10, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('vehicle_inspection_id')->references('id')->on('vehicle_inspections')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_inspection_spares');
        Schema::dropIfExists('vehicle_inspection_services');
    }
};
