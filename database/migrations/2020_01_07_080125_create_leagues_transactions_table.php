<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaguesTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leagues_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')-> unique();
            $table->string('matchkey');
            $table->integer('challengeid')-> unique();
            $table->integer('joinid')-> unique();
            $table->double('bonus');
            $table->double('winning');
            $table->double('balance');
            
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
        Schema::dropIfExists('leagues_transactions');
    }
}
