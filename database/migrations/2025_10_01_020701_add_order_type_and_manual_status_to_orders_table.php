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
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('order_type', ['auto', 'manual', 'digiflazz', 'digital'])
                  ->default('auto')
                  ->after('status');

            $table->enum('manual_status', ['waiting', 'approved', 'rejected'])
                  ->nullable()
                  ->after('order_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['order_type', 'manual_status']);
        });
    }
};
