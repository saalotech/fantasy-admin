<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultMatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_matches', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('player_id')-> unique();
            $table->string('player_key');
            $table->string('match_key');
            $table->integer('innings');
            $table->integer('batting')->default(0);
            $table->integer('bowling')->default(0);
            $table->integer('runs');
            $table->integer('boundary');
            $table->integer('six');
            $table->integer('fours');
            $table->integer('hitter');
            $table->integer('thrower');
            $table->integer('duck');
            $table->integer('wicket');
            $table->integer('maiden_over');
            $table->integer('catch');
            $table->integer('stumbed');
            $table->integer('runouts');
            $table->integer('player12');
            $table->integer('starting11');
            $table->integer('bball');
            $table->integer('balls');
            $table->double('overs');
            $table->string('out_str');
            $table->double('batting_points');
            $table->double('bowling_points');
            $table->double('fielding_points');
            $table->double('extra_points');
            $table->double('negative_points');
            $table->double('strike_rate');
            $table->double('economy_rate');
            $table->double('grun');
            $table->double('battingdots');
            $table->double('balldots');
            $table->double('total_points');
            $table->string('man_of_match');
            $table->double('extra');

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
        Schema::dropIfExists('result_matches');
    }
}
