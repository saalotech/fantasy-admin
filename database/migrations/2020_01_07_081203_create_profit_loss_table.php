<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfitLossTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profit_loss', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('matchkey');
            $table->string('matchname');
            $table->datetime('startdate');
            $table->string('series');
            $table->bigInteger('uniqueusers');
            $table->integer('totaljoined');
            $table->double('totalrefund');
            $table->double('totalrefundamt');
            $table->double('totalentryfee');
            $table->double('totalwin');
            $table->double('actualentry');
            $table->double('bonusenrtycount');
            $table->double('bonusenrtyamt');
            $table->double('bonusused');
            $table->double('moneyreceived');
            $table->double('proffitb');
            $table->double('proffit');
            $table->double('margin');
            $table->double('gst');
            $table->double('netpay');
            $table->double('netpayper');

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
        Schema::dropIfExists('profit_loss');
    }
}
