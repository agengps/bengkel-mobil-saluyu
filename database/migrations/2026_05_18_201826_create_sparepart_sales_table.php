<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSparepartSalesTable extends Migration
{
    public function up()
    {
        Schema::create('sparepart_sales', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sparepart_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('customer_name');

            $table->integer('qty');

            $table->bigInteger('total_price');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sparepart_sales');
    }
}