<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'deleted_at')) {
                    $table->softDeletes();
                }
                if (Schema::hasColumn('products', 'supplier') && !Schema::hasColumn('products', 'supplier_id')) {
                    $table->unsignedBigInteger('supplier_id')->nullable()->after('unit');
                }
                if (!Schema::hasColumn('products', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('description');
                }
                if (Schema::hasColumn('products', 'min_quantity')) {
                    $table->dropColumn('min_quantity');
                }
            });

            // Convert the 'type' column enum values to the expected set if needed
            $connection = Schema::getConnection()->getName();
            if ($connection === 'mysql') {
                try {
                    DB::statement("ALTER TABLE `products` MODIFY `type` ENUM('fertilizer','phytosanitary') NOT NULL");
                } catch (Throwable $e) {
                    // ignore if not supported or already correct
                }
            }

            // Add foreign key for supplier_id if suppliers table exists
            if (Schema::hasTable('suppliers')) {
                Schema::table('products', function (Blueprint $table) {
                    if (Schema::hasColumn('products', 'supplier_id')) {
                        $table->foreign('supplier_id')->references('id')->on('suppliers')->nullOnDelete();
                    }
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasColumn('products', 'supplier_id')) {
                    $table->dropConstrainedForeignId('supplier_id');
                    $table->dropColumn('supplier_id');
                }
                if (Schema::hasColumn('products', 'is_active')) {
                    $table->dropColumn('is_active');
                }
                if (Schema::hasColumn('products', 'deleted_at')) {
                    $table->dropSoftDeletes();
                }
            });
        }
    }
};



