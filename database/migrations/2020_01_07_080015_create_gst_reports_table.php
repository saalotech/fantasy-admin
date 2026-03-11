<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGstReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gst_reports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('invoiceno');
            $table->date('invoicedate');
            $table->string('username')-> nullable();
            $table->string('seriesname');
            $table->string('matchkey');
            $table->integer('challengeid');
            $table->string('transation_id')-> nullable();
            $table->string('matchstatus');
            $table->integer('entry_fees');
            $table->integer('joinedusers');
            $table->integer('maximumusers');
            $table->double('win_amount');
            $table->double('pool_prize');
            $table->double('bonus');
            $table->double('ratio');
            $table->double('mrg_ratio');
            $table->integer('gstrate');
            $table->double('gstamt');
            $table->double('igst');
            $table->double('cgst');
            $table->double('sgst');
            $table->integer('userid');
            $table->string('state');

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
        Schema::dropIfExists('gst_report');
    }
}
