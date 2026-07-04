<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | HAPUS KOLOM LAMA
            |--------------------------------------------------------------------------
            */
            if (Schema::hasColumn('invoices', 'service_price')) {

                $table->dropColumn('service_price');

            }

            if (Schema::hasColumn('invoices', 'sparepart_price')) {

                $table->dropColumn('sparepart_price');

            }

        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->bigInteger('service_price')->default(0);

            $table->bigInteger('sparepart_price')->default(0);

        });
    }
};