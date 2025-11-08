<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('stock_movements')) {
            return;
        }
        // Étend l'ENUM pour inclure 'initial' en MySQL. Les autres SGBD ignorent.
        try {
            $driver = DB::getDriverName();
        } catch (Throwable $e) {
            $driver = null;
        }
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `stock_movements` MODIFY `direction` ENUM('in','out','initial') NOT NULL");
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('stock_movements')) {
            return;
        }
        try {
            $driver = DB::getDriverName();
        } catch (Throwable $e) {
            $driver = null;
        }
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `stock_movements` MODIFY `direction` ENUM('in','out') NOT NULL");
        }
    }
};






