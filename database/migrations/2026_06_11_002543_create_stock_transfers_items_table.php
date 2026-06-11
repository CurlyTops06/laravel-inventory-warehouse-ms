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
        Schema::create('stock_transfers_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_transfers_id')->nullable()->constrained('stock_transfers')->nullOnDelete();
            $table->foreignId('products_id')->nullable()->constrained('products')->nullOnDelete();
            $table->unsignedInteger('quantity')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transfers_items');
    }
};
