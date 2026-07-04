<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {

            $table->id();

            // relasi ke booking
            $table->foreignId('booking_id')
                ->unique()
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->string('invoice_number')->unique();

            // total tagihan
            $table->decimal('service_total', 15, 2)->default(0);
            $table->decimal('sparepart_total', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);

            // pembayaran
            $table->enum('payment_method', ['cash', 'transfer'])->default('cash');

            $table->enum('payment_status', [
                'belum_lunas',
                'lunas'
            ])->default('belum_lunas');

            // bukti pembayaran
            $table->string('payment_proof')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoices');
    }
};