<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentProcessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_process', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('userid');
            $table->string('paymentmethod');
            $table->float('amount');
            $table->string('orderid');
            $table->string('returnid');
            $table->string('status')->default('pending');
            $table->integer('offerid');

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
        Schema::dropIfExists('payment_process');
    }
}
