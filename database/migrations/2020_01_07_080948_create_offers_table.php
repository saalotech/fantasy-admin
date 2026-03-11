<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('amount_type');
            $table->string('minamount');
            $table->string('bonus');
            $table->integer('max_bonus_amount');
            $table->string('bonus_type');
            $table->string('limited')->default('1');
            $table->string('code');
            $table->date('start_date');
            $table->date('expire_date');
            $table->string('btype');
            $table->integer('status')->default(1);
            $table->integer('popular');
            $table->text('description');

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
        Schema::dropIfExists('offers');
    }
}
