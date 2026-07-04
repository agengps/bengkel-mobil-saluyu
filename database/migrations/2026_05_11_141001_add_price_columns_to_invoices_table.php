<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->bigInteger('service_price')->default(0);
            $table->bigInteger('sparepart_price')->default(0);

        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->dropColumn([
                'service_price',
                'sparepart_price'
            ]);

        });
    }
};