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
        if (!Schema::hasTable('stock_movements')) {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->enum('direction', ['in', 'out']);
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('lots')->nullOnDelete();
            $table->decimal('quantity', 12, 3);
            $table->string('unit', 32);
            $table->date('movement_date')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('intended_use')->nullable(); // culture concernée, etc.
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['product_id', 'movement_date', 'direction']);
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
