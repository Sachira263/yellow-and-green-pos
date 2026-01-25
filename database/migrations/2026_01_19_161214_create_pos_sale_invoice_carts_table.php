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
        Schema::create('pos_sale_invoice_carts', function (Blueprint $table) {
            $table->id();
            $table->string('invoiceId');
            $table->string('productId');
            $table->decimal('buyingPrice');
            $table->decimal('sellingPrice');
            $table->decimal('discountPrice');
            $table->integer('qty');
            $table->tinyInteger('isActive')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_sale_invoice_carts');
    }
};