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
       Schema::create('bookings', function (Blueprint $table) {
             $table->id();
             $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
             $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
             $table->string('vehicle_name');
             $table->string('plate_number');
             $table->string('phone_number');
             $table->date('booking_date');
             $table->text('address')->nullable();
             $table->text('complaint')->nullable();
             $table->enum('status', ['menunggu','disetujui','ditolak','selesai'])->default('menunggu');
             $table->enum('request_type', ['service mesin','service ac','service kelistrikan']);
             $table->text('rejection_reason')->nullable();
             $table->timestamp('finished_at')->nullable();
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
        Schema::dropIfExists('bookings');
    }
};
