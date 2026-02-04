<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'status')) {
                    $table->enum('status', ['pending', 'waiting_payment', 'completed', 'cancelled'])
                          ->default('pending')
                          ->after('total'); // Removing after payment_method constraint in case column order varies
                }
            });

            // Also ensure payment_method is correct enum
            DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cash', 'qris', 'online') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down needed for safety fix
    }
};
