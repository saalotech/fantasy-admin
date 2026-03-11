<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWithdrawsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('withdraws', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')-> unique();
            $table->double('amount');
            $table->double('paytmamount')-> nullable();
            $table->string('withdraw_request_id');
            $table->text('comment')-> nullable();
            $table->datetime('approved_date')-> nullable();
            $table->integer('status');
            $table->string('type');
            $table->string('withdrawfrom');
            $table->text('ref_no');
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
        Schema::dropIfExists('withdraw');
    }
}
