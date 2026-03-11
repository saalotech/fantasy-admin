<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChallengesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('contest_cat');
            $table->string('contest_type');
            $table->double('entryfee');
            $table->double('win_amount');
            $table->integer('winning_percentage')->default(0);
            $table->integer('maximum_user')->default(0);
            $table->integer('multi_entry')->default(0);
            $table->integer('confirmed_challenge')->default(0);
            $table->integer('is_running')->default(0);
            $table->integer('is_bonus');
            $table->integer('bonus_percentage')->default(0);
            $table->integer('bonus_type');
            $table->integer('multientry_limit')->default(0);
            $table->integer('global')->default(0);
            $table->string('status');
            $table->integer('se')->default(0);
            $table->integer('seteam')->nullable();
            $table->integer('sebonus')->nullable();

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
        Schema::dropIfExists('challenges');
    }
}
