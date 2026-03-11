<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarathonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marathons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->integer('series');
            $table->double('entryfee');
            $table->double('win_amount');
            $table->integer('maximum_user');
            $table->integer('joinedusers');
            $table->integer('bestmatches');
            $table->string('status')->default('pending');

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
        Schema::dropIfExists('marathon');
    }
}
