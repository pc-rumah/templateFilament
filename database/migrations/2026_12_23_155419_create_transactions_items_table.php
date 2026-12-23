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
        Schema::create('transactions_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->string('sku')->nullable();
            $table->text('description');
            $table->decimal('quantity', 12, 2);
            $table->string('unit');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('unit_price_before_tax', 15, 2)->default(0);
            $table->decimal('ppn_per_unit', 15, 2)->default(0);
            $table->text('specification')->nullable();
            $table->decimal('received_good', 12, 2)->default(0);
            $table->decimal('received_damaged', 12, 2)->default(0);
            $table->string('condition')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions_items');
    }
};
