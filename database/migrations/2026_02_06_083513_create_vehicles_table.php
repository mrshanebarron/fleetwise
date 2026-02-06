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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Truck 1", "Skid Steer A"
            $table->string('type'); // truck, skid_steer, trailer, etc.
            $table->string('vin')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('license_plate')->nullable();
            $table->integer('year')->nullable();
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->string('branch')->nullable(); // assigned location
            $table->string('status')->default('active'); // active, sold, in_repair, retired
            $table->string('meter_type')->default('odometer'); // odometer or hours
            $table->integer('current_meter')->default(0);
            $table->string('image')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
