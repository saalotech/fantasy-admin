<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchPriceCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('match_price_cards', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('matchkey');
            $table->integer('challenge_id')-> unique();
            $table->integer('winners');
            $table->double('price');
            $table->integer('min_position');
            $table->integer('max_position');
            $table->double('total');
            $table->text('description');
            $table->string('type');
            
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
        Schema::dropIfExists('match_price_cards');
    }
}
