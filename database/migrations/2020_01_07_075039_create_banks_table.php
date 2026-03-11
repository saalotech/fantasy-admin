<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('userid')-> unique();
            $table->string('accountholder');
            $table->string('name');
            $table->string('accno');
            $table->string('ifsc');
            $table->string('bankname');
            $table->string('bankbranch');
            $table->string('state');
            $table->string('status')->default('0');
            $table->text('image');
            $table->text('comment');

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
        Schema::dropIfExists('bank');
    }
}
