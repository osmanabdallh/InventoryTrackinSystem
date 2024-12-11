<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('process_products', function (Blueprint $table) {
            $table->bigIncrements('ppid');
            $table->string('product_name');
            $table->string('product_company');
            $table->string('inventory_name');
            $table->string('Sales_represen_name');
            $table->integer('product_quantity');
            $table->time('recive_time');
            $table->integer('sales_quantity');
            $table->integer('last_inventory_quantity');
            $table->string('last_sales_quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('process_product');
    }
}
