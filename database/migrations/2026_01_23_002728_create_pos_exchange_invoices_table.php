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
        Schema::create('pos_exchange_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('returnId');
            $table->string('invoiceId');
            $table->decimal('exchangeAmount');
            $table->decimal('refundAmount')->default(0);
            $table->decimal('extraPayAmount')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_exchange_invoices');
    }
};