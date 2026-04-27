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
            $table->string('model');
            $table->string('license_plate')->unique();
            $table->string('vehicle_type'); // Sedan, SUV, Luxury, etc.
            $table->decimal('daily_rate', 8, 2);
            $table->string('status')->default('available'); // available, rented, maintenance
            $table->year('year')->nullable();
            $table->string('color')->nullable();
            $table->integer('mileage')->default(0);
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
