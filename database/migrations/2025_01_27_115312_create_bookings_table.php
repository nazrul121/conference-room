<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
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
            $table->unsignedBigInteger('room_id');
            $table->foreign('room_id')->references('id')->on('rooms');
            $table->date('booking_date');
      
            $table->unsignedBigInteger('request_by')->nullable();
            $table->foreign('request_by')->references('id')->on('users');
            $table->string('requester')->nullable();
            $table->string('empId')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            $table->unsignedBigInteger('check_by')->nullable();
            $table->foreign('check_by')->references('id')->on('users');
            $table->date('check_date')->nullable();

            $table->unsignedBigInteger('recommand_by')->nullable();
            $table->foreign('recommand_by')->references('id')->on('users');
            $table->date('recommand_date')->nullable();

            $table->unsignedBigInteger('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('users');
            $table->date('approved_date')->nullable();

            $table->unsignedBigInteger('reject_by')->nullable();
            $table->foreign('reject_by')->references('id')->on('users');
            $table->date('reject_date')->nullable();


            $table->string('status',25);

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
}
