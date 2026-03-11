<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchRunsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('match_runs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('matchkey');
            $table->string('teams1');
            $table->string('runs1');
            $table->string('wickets1');
            $table->string('overs1');
            $table->string('teams2');
            $table->string('overs2');
            $table->string('runs2');
            $table->string('wickets2');
            $table->string('winning_status')-> nullable();
            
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
        Schema::dropIfExists('match_runs');
    }
}
