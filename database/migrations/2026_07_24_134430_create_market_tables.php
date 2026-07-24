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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 150)->unique();
            $table->string('category', 50)->nullable();
            $table->string('unit_measure', 20)->default('unit');
            $table->timestamps();
        });

        Schema::create('market_purchases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('store_name', 100)->nullable();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->date('purchase_date')->default(now());
            $table->timestamps();
        });

        Schema::create('market_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('purchase_id')->constrained('market_purchases')->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained('products');
            $table->decimal('quantity', 8, 2)->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('previous_price', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('market_items');
        Schema::dropIfExists('market_purchases');
        Schema::dropIfExists('products');
    }
};
