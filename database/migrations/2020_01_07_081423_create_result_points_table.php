<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_points', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('matchkey');
            $table->integer('playerid')-> unique();
            $table->integer('resultmatch_id')-> unique();
            $table->double('startingpoints');
            $table->double('runs');
            $table->double('fours');
            $table->double('sixs');
            $table->double('strike_rate');
            $table->double('century');
            $table->double('halfcentury');
            $table->double('wickets');
            $table->double('maidens');
            $table->double('economy_rate');
            $table->double('runouts');
            $table->double('catch');
            $table->double('stumping');
            $table->double('thrower');
            $table->double('hitter');
            $table->double('bonus');
            $table->double('negative');
            $table->double('total');
            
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
        Schema::dropIfExists('result_points');
    }
}
