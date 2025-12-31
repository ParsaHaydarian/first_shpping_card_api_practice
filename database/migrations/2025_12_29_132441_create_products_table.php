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
            $table->id();
            $table->foreignId('shopper_id')->constrained('shoppers')->cascadeOnDelete();
            $table->string('name');
            $table->json('images');
            $table->json('description');
            $table->unsignedInteger('price');
            $table->unsignedInteger('discount');
            $table->unsignedInteger('price_after_discount')->nullable();
            $table->unsignedInteger('quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
