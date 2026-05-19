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
        schema::create('transaction_detail', function(blueprint $table) {
        $table->id();
        $table->foreignId('transaction_id')->constrained('transaction');
        $table->foreignId('product_id')->constrained('products');
        $table->integer('quantity');
        $table->decimal('unit_price', 10,2);
        $table->integer('subtotal');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
