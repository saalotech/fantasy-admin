<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDashboardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dashboards', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('users');
            $table->integer('panreq');
            $table->integer('panver');
            $table->integer('bankreq');
            $table->integer('bankver');
            $table->integer('withreq');
            $table->integer('withamt');
            $table->integer('tmatches');
            $table->integer('teams');
            $table->integer('players');
            $table->integer('leauges');
            $table->double('amt_recevied');
            $table->double('mywinamt');
            $table->double('amt_bonus');
            $table->double('rew_bonus');
            $table->integer('app_download');
            $table->double('affiliate_recevied');
            $table->double('totalbonus');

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
        Schema::dropIfExists('dashboards');
    }
}
