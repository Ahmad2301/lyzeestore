<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateOrdersTable extends Migration
{
public function up()
{
Schema::create('orders', function (Blueprint $table) {
$table->id();
$table->foreignId('customer_id')->constrained('customers');
$table->foreignId('product_id')->constrained('products');
$table->integer('qty')->default(1);
$table->bigInteger('price');
$table->string('status')->default('pending');
$table->string('ref_id')->unique();
$table->string('payment_method')->nullable();
$table->string('payment_status')->default('unpaid');
$table->string('sn')->nullable();
$table->string('target')->nullable(); // nomor tujuan / id game / meter
$table->timestamps();
});
}
public function down() { Schema::dropIfExists('orders'); }
}
