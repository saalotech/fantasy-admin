<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('userid')-> unique();
            $table->string('type');
            $table->string('transaction_id');
            $table->string('transaction_by');
            $table->double('amount');
            $table->string('paymentstatus');
            $table->integer('challengeid')-> unique();
            $table->integer('seriesid');
            $table->double('bonus_amt');
            $table->double('win_amt');
            $table->double('addfund_amt');
            $table->double('bal_bonus_amt');
            $table->double('bal_win_amt');
            $table->double('bal_fund_amt');
            $table->double('total_available_amt');
            $table->double('challenge_join_amt');
            $table->double('withdraw_amt');
            $table->double('cons_bonus');
            $table->double('cons_win');
            $table->double('cons_amount');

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
        Schema::dropIfExists('transactions');
    }
}
