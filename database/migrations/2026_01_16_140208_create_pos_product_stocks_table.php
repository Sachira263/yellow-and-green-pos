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
        Schema::create('pos_product_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('productId');
            $table->string('stockId');
            $table->integer('qty')->default(0);
            $table->decimal('buyingPrice');
            $table->decimal('sellingPrice');
            $table->decimal('discountPrice');
            $table->tinyInteger('isActive')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_product_stocks');
    }
};