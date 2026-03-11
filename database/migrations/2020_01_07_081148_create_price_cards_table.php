<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_cards', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('winners');
            $table->string('price');
            $table->string('price_per');
            $table->integer('min_position');
            $table->integer('max_position');
            $table->text('description');
            $table->string('total');
            $table->integer('challenge_id');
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
        Schema::dropIfExists('price_cards');
    }
}
