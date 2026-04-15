<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShowroomBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('showroom_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('buyer_id');
            $table->foreign('buyer_id')->references('id')->on('buyers');
            $table->string('contact_person');
            $table->string('booked_by');
            $table->date('visit_date');
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->text('purpose');
            $table->string('preferred_studio');

            $table->string('sample_range')->nullable();
            $table->string('resp_designers')->nullable();
            $table->text('other_requirements')->nullable();
            $table->text('location');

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
            $table->string('remark')->nullable();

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
        Schema::dropIfExists('showroom_bookings');
    }
}
