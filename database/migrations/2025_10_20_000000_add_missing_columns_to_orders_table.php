<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'buyer_sku_code')) {
                $table->string('buyer_sku_code')->nullable()->after('target');
            }

            if (!Schema::hasColumn('orders', 'customer_no')) {
                $table->string('customer_no')->nullable()->after('buyer_sku_code');
            }

            if (!Schema::hasColumn('orders', 'total')) {
                $table->bigInteger('total')->nullable()->after('customer_no');
            }

            if (!Schema::hasColumn('orders', 'notes')) {
                $table->json('notes')->nullable()->after('total');
            }

            if (!Schema::hasColumn('orders', 'payment_url')) {
                $table->text('payment_url')->nullable()->after('notes');
            }

            if (!Schema::hasColumn('orders', 'payment_gateway_response')) {
                $table->json('payment_gateway_response')->nullable()->after('payment_url');
            }

            if (!Schema::hasColumn('orders', 'digiflazz_response')) {
                $table->json('digiflazz_response')->nullable()->after('payment_gateway_response');
            }

            if (!Schema::hasColumn('orders', 'digiflazz_callback')) {
                $table->json('digiflazz_callback')->nullable()->after('digiflazz_response');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = [
                'buyer_sku_code',
                'customer_no',
                'total',
                'notes',
                'payment_url',
                'payment_gateway_response',
                'digiflazz_response',
                'digiflazz_callback',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
