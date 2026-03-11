<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePancardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pancards', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('userid')-> unique();
            $table->string('pan_name');
            $table->date('pan_dob');
            $table->text('image');
            $table->integer('status')->default(0);
            $table->text('comment');
            $table->string('pan_number');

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
        Schema::dropIfExists('pancard');
    }
}
