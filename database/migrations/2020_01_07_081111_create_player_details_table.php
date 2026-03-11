<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlayerDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('player_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('player_key')-> nullable();
            $table->text('profile');
            $table->string('batting_style')-> nullable();
            $table->string('bowling_style')-> nullable();
            $table->string('fullname')-> nullable();
            $table->date('dob');
            $table->string('country')-> nullable();
            $table->string('image')-> nullable();
            $table->string('imageURL')-> nullable();
            $table->text('majorTeams');
            $table->string('currentAge')-> nullable();
            $table->string('born')-> nullable();
            $table->string('playingRole')-> nullable();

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
        Schema::dropIfExists('player_details');
    }
}
