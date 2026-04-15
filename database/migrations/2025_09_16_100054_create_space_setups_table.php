<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpaceSetupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('space_setups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->nullable();
            $table->bigInteger('inserted_by')->unsigned()->nullable();
            $table->bigInteger('last_updated_by')->unsigned()->nullable();
            $table->string('status', 8)->default('active');
            $table->timestamps();
        });
        \DB::table('space_setups')->insert(['name'=>'Garment Display']);
        \DB::table('space_setups')->insert(['name'=>'Fabric Display']);
        \DB::table('space_setups')->insert(['name'=>'Range Presentation']);
        \DB::table('space_setups')->insert(['name'=>'Buyer setting / Meeting']);
        \DB::table('space_setups')->insert(['name'=>'AV Support']);

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('space_setups');
    }
}
