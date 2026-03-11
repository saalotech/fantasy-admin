<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMissingMatchChallangesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('missing_match_challanges', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('contest_cat');
            $table->string('contest_type')->default('Amount');
            $table->integer('winning_percentage');
            $table->integer('is_bonus');
            $table->integer('bonus_percentage');
            $table->string('bonus_type');
            $table->integer('multientry_limit');
            $table->string('name')-> nullable();
            $table->string('matchkey');
            $table->integer('challenge_id');
            $table->double('entryfee');
            $table->double('win_amount');
            $table->integer('maximum_user');
            $table->integer('joinedusers');
            $table->integer('multi_entry')->default(0);
            $table->integer('confirmed_challenge')->default(0);
            $table->integer('is_running')->default(0);
            $table->integer('grand');
            $table->integer('marathon');
            $table->integer('bestmatches');
            $table->integer('series_id');
            $table->integer('is_private')->default(0);
            $table->integer('is_lock')->default(0);
            $table->integer('created_by')->default(0);
            $table->string('status')->default('opened');
            $table->integer('pdf_created');
            $table->integer('se')->default(0);
            $table->integer('sebonus')->default(0);
            $table->integer('seteam')->default(0);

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
        Schema::dropIfExists('missing_match_challanges_1');
    }
}
