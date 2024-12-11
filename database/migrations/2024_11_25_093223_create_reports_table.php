<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->bigIncrements('ppid');
            $table->string('product_name')->nullable();
            $table->string('product_company')->nullable();
            $table->string('inventory_name')->nullable();
            $table->string('Sales_represen_name')->nullable();
            $table->integer('product_quantity')->nullable();
            $table->time('recive_time')->nullable();
            $table->integer('sales_quantity')->nullable();
            $table->integer('last_inventory_quantity')->nullable();
            $table->integer('last_sales_quantity')->nullable();
            $table->string('location_inventory')->nullable();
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
        Schema::dropIfExists('reports');
    }
}
