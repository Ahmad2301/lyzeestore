<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom 'phone' sudah ada di tabel customers,
        // jadi kita gak perlu nambahin lagi.
        if (!Schema::hasColumn('customers', 'avatar')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('avatar')->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (Schema::hasColumn('customers', 'avatar')) {
                $table->dropColumn('avatar');
            }
        });
    }
};
