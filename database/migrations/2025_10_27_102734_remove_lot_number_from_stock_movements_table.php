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
        Schema::table('stock_movements', function (Blueprint $table) {
            if (Schema::hasColumn('stock_movements', 'lot_number')) {
                $table->dropColumn('lot_number');
            }
            // Renommer intended_use en culture
            $table->renameColumn('intended_use', 'culture');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            if (Schema::hasColumn('stock_movements', 'culture')) {
                $table->renameColumn('culture', 'intended_use');
            }
            $table->string('lot_number')->nullable();
        });
    }
};
