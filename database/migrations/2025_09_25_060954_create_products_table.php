<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateProductsTable extends Migration
{
public function up()
{
Schema::create('products', function (Blueprint $table) {
$table->id();
$table->string('name');
$table->string('sku')->unique();
$table->string('type')->nullable(); // e.g. pulsa, paket_data, game, pln
$table->bigInteger('price');
$table->integer('stock')->default(0);
$table->json('meta')->nullable();
$table->timestamps();
});
}


public function down() { Schema::dropIfExists('products'); }
}
