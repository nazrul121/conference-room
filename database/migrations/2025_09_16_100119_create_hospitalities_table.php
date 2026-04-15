<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospitalities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->nullable();
            $table->bigInteger('inserted_by')->unsigned()->nullable();
            $table->bigInteger('last_updated_by')->unsigned()->nullable();
            $table->string('status', 8)->default('active');
            $table->timestamps();
        });

        \DB::table('hospitalities')->insert(['name'=>'Berakfast']);
        \DB::table('hospitalities')->insert(['name'=>'Lunch']);
        \DB::table('hospitalities')->insert(['name'=>'Dinner']);
        \DB::table('hospitalities')->insert(['name'=>'Snacks / Tea / Coffee']);

    }


    public function down(){
        Schema::dropIfExists('hospitalities');
    }
}
