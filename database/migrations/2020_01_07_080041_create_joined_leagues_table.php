<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJoinedLeaguesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('joined_leagues', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('userid')-> unique();
            $table->integer('challengeid')-> unique();
            $table->integer('teamid')-> unique();
            $table->string('matchkey')-> unique();
            $table->string('refercode');
            $table->string('transaction_id');
            $table->integer('series')->default(0);
            $table->integer('pdfcreate')->default(0);
            $table->string('pdfname');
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
        Schema::dropIfExists('joined_leagues');
    }
}
