<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAffLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aff_links', function (Blueprint $table) {
            $table-> bigIncrements('id');
            $table-> integer('userid');
            $table-> integer('userclick');
            $table-> integer('appclick')->default(0);
            $table-> integer('registerclick')->default(0);

            $table-> timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('aff_link');
    }
}
