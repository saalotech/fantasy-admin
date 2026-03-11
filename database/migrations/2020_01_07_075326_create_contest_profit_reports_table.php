<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContestProfitReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contest_profit_reports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('contest_name');
            $table->string('challengeid');
            $table->string('matchkey');
            $table->string('contest_type');
            $table->string('win_per');
            $table->string('entryfee');
            $table->double('win_amount');
            $table->double('joinedusers');
            $table->double('maximum_user');
            $table->string('is_refund');
            $table->string('is_bonus');
            $table->string('is_confirm');
            $table->double('bonus_used');
            $table->double('total_amt_received');
            $table->double('net_amt_received');
            $table->double('margin_amt');
            $table->double('margin_ratio');
            $table->double('margin_per');
            $table->double('gstamt');
            $table->double('gstper');
            $table->double('proamt');
            $table->double('proper');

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
        Schema::dropIfExists('contest_profit_report');
    }
}
