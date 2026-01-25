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
        Schema::create('pos_suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('supplierId');
            $table->string('supplierName');
            $table->string('shortCode');
            $table->string('phone')->nullable();
            $table->string('isActive')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_suppliers');
    }
};