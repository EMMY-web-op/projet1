<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lots') && Schema::hasColumn('lots', 'quantity_initial')) {
            Schema::table('lots', function (Blueprint $table) {
                $table->dropColumn('quantity_initial');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('lots') && !Schema::hasColumn('lots', 'quantity_initial')) {
            Schema::table('lots', function (Blueprint $table) {
                $table->decimal('quantity_initial', 12, 3)->default(0);
            });
        }
    }
};






