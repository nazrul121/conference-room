<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    public function up(){
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->nullable();
            $table->bigInteger('inserted_by')->unsigned()->nullable();
            $table->bigInteger('last_updated_by')->unsigned()->nullable();
            $table->string('status', 8)->default('active');
            $table->timestamps();
        });

        \DB::table('categories')->insert(['name'=>'Men`s']);
        \DB::table('categories')->insert(['name'=>'Women`s']);
        \DB::table('categories')->insert(['name'=>'Kid`s']);
        \DB::table('categories')->insert(['name'=>'Other']);

    }


    public function down(){
        Schema::dropIfExists('categories');
    }
}
