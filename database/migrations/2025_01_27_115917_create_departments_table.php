<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status',15)->default('active');
            $table->timestamps();
        });
        \DB::table('departments')->insert(['name'=>'IT and MIS']);
        \DB::table('departments')->insert(['name'=>'Marchandising']);
        \DB::table('departments')->insert(['name'=>'Accounce']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('departments');
    }
}
