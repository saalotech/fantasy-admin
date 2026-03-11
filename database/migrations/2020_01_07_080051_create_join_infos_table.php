<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJoinInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('join_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('joinid')->default(0);
            $table->integer('userid');
            $table->integer('challengeid');
            $table->integer('teamid');
            $table->string('matchkey');
            $table->string('refercode');
            $table->string('transaction_id');
            $table->integer('series');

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
        Schema::dropIfExists('join_info');
    }
}
