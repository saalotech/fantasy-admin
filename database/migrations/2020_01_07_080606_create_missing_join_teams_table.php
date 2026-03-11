<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMissingJoinTeamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('missing_join_teams', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('userid')-> unique();
            $table->string('matchkey')-> unique();
            $table->integer('teamnumber')-> unique();
            $table->text('players');
            $table->integer('vicecaptain');
            $table->integer('captain');
            $table->double('points');
            $table->double('lastpoints');
            $table->string('teamtype');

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
        Schema::dropIfExists('missing_join_team');
    }
}
