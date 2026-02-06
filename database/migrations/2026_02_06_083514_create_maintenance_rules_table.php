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
        Schema::create('maintenance_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Oil Change"
            $table->string('category'); // matches service_record categories
            $table->integer('meter_interval')->nullable(); // every X miles/hours
            $table->integer('day_interval')->nullable(); // every X days
            $table->integer('last_meter')->nullable(); // meter at last service
            $table->date('last_service_date')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_rules');
    }
};
