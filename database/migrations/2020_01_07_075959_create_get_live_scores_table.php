<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGetLiveScoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('get_live_scores', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('matchkey')->nullable();
            $table->string('strikername')->nullable();
            $table->double('strikerruns')->nullable();
            $table->double('strikerbowl')->nullable();
            $table->string('nonstrikername')->nullable();
            $table->double('nonstrikerruns')->nullable();
            $table->double('nonstrikerbowl')->nullable();
            $table->string('bowlername')->nullable();
            $table->double('bowlover')->nullable();
            $table->double('bowleconomy')->nullable();
            $table->double('bowlerrun')->nullable();
            $table->double('run_rate')->nullable();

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
        Schema::dropIfExists('get_live_score');
    }
}
