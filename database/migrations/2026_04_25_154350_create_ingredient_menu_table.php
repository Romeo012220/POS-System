<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredient_menu', function (Blueprint $table) {
            $table->id();

            $table->foreignId('menu_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('ingredient_id')
                ->constrained()
                ->onDelete('cascade');

            // 🔥 how much used per pizza
            $table->decimal('quantity', 10, 2);

            // 🔥 IMPORTANT: unit of measurement
            $table->string('unit'); // grams, kg, ml, pcs

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredient_menu');
    }
};