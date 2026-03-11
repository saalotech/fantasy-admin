<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsedDepositOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('used_deposit_offers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id');
            $table->integer('offer_id');
            $table->integer('amount');
            $table->datetime('start_date');
            $table->integer('paidamt');
            $table->integer('month');
            $table->integer('emi');
            $table->string('transaction_id');
            $table->text('deposittransactionid');
            $table->integer('cashback');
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
        Schema::dropIfExists('used_deposit_offers');
    }
}
