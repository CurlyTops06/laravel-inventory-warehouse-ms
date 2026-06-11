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
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('products_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('warehouses_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->string('transaction_type')->nullable();
            $table->unsignedInteger('quantity')->default(0);
            $table->string('reference_no')->unique();
            $table->string('remarks')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
