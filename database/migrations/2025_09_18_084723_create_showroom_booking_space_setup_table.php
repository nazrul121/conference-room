<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShowroomBookingSpaceSetupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('showroom_booking_space_setup', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('space_setup_id');
            $table->foreign('space_setup_id')->references('id')->on('space_setups');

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
        Schema::dropIfExists('showroom_booking_space_setup');
    }
}
