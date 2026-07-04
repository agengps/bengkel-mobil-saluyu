<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      

        Schema::table('invoices', function (Blueprint $table) {

    if (!Schema::hasColumn('invoices', 'payment_proof')) {
        $table->string('payment_proof')->nullable();
    }

    if (!Schema::hasColumn('invoices', 'payment_status')) {
        $table->string('payment_status')->default('belum_bayar');
    }

});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            //
        });
    }
};
