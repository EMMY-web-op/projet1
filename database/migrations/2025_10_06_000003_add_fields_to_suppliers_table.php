<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('suppliers', 'specialty')) {
                $table->enum('specialty', ['fertilizer','phytosanitary','both'])->nullable()->after('notes');
            }
            if (!Schema::hasColumn('suppliers', 'website')) {
                $table->string('website')->nullable()->after('specialty');
            }
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (Schema::hasColumn('suppliers', 'website')) {
                $table->dropColumn('website');
            }
            if (Schema::hasColumn('suppliers', 'specialty')) {
                $table->dropColumn('specialty');
            }
        });
    }
};












