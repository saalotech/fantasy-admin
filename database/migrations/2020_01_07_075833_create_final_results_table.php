<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinalResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('final_results', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('userid')-> unique();
            $table->string('points');
            $table->double('amount');
            $table->string('matchkey');
            $table->integer('challengeid')-> unique();
            $table->string('transaction_id');
            $table->integer('joinedid')-> unique();
            $table->integer('seriesid')-> unique()->default(0);
            $table->integer('rank');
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
        Schema::dropIfExists('final_results');
    }
}
