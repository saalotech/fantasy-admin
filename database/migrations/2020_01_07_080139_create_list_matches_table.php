<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateListMatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('list_matches', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('short_name');
            $table->string('season');
            $table->string('title');
            $table->string('format');
            $table->integer('team1');
            $table->integer('team2');
            $table->string('team1display');
            $table->string('team2display');
            $table->string('matchkey');
            $table->string('matchtype');
            $table->integer('series');
            $table->datetime('start_date');
            $table->integer('order_no');
            $table->integer('disapper');
            $table->string('guruurl');
            $table->string('matchsequence');
            $table->string('status');
            $table->string('launch_status');
            $table->string('final_status');
            $table->text('review');
            $table->string('winner_team');
            $table->string('squadstatus');
            $table->integer('pdfstatus');
            $table->integer('playingstatus');
            $table->text('matchmessage');
            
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
        Schema::dropIfExists('list_matches');
    }
}
