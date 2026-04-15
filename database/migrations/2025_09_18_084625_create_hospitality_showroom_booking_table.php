<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalityShowroomBookingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospitality_showroom_booking', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospitality_id');
            $table->foreign('hospitality_id')->references('id')->on('hospitalities');

            $table->unsignedBigInteger('showroom_booking_id');
            $table->foreign('showroom_booking_id')->references('id')->on('showroom_bookings');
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
        Schema::dropIfExists('hospitality_showroom_booking');
    }
}
