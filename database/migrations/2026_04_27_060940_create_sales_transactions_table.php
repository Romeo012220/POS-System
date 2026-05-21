<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_transactions', function (Blueprint $table) {
            $table->id();
            // CUSTOMER INFO
            $table->string('customer_name');
            // ORDER DETAILS
            $table->foreignId('menu_id')
                ->constrained('menus')
                ->cascadeOnDelete();
            $table->integer('quantity')->default(1);
            // PAYMENT DETAILS
            $table->decimal('total', 10, 2);
            $table->decimal('cash', 10, 2);
            $table->decimal('change', 10, 2);
            //$table->foreignId('collection_by')->constrained('users')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_transactions');
    }
};