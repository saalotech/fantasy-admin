<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchPlayersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('match_players', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('matchkey');
            $table->integer('player_key');
            $table->integer('playerid');
            $table->double('points');
            $table->string('role');
            $table->double('credit');
            $table->string('name');
            $table->integer('playingstatus');
            $table->integer('vplaying');
            $table->string('playingtime')-> nullable();
            $table->integer('selectper');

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
        Schema::dropIfExists('match_players');
    }
}
