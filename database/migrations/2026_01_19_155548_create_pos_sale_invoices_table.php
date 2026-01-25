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
        Schema::create('pos_sale_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoiceId');
            $table->decimal('totalAmount');
            $table->decimal('paidAmount');
            $table->string('paymentMethod');
            $table->date('date');
            $table->tinyInteger('isActive')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_sale_invoices');
    }
};