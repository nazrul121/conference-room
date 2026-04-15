<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDesignationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('designations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status',15)->default('active');
            $table->timestamps();
        });

        \DB::table('designations')->insert(['name'=>'Manager']);
        \DB::table('designations')->insert(['name'=>'S. Manager']);
        \DB::table('designations')->insert(['name'=>'Deputy. Manager']);
        \DB::table('designations')->insert(['name'=>'Executive']);
        \DB::table('designations')->insert(['name'=>'S. Executive']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('designations');
    }
}
