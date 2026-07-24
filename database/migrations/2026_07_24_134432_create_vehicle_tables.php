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
        Schema::create('vehicle_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('current_km');
            $table->decimal('fuel_cost', 10, 2)->nullable();
            $table->decimal('fuel_gallons', 6, 2)->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('vehicle_maintenances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('item_name', 100);
            $table->integer('last_service_km');
            $table->integer('interval_km');
            $table->integer('next_due_km')->virtualAs('last_service_km + interval_km');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_maintenances');
        Schema::dropIfExists('vehicle_logs');
    }
};
