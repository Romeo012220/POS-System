<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('ingredients', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('unit'); // grams, ml, pcs
        $table->decimal('stock', 10, 2)->default(0);

        $table->decimal('unit_quantity', 10, 2)->default(1);

        $table->date('purchase_date')->nullable();
        $table->date('expiration_date')->nullable();

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
