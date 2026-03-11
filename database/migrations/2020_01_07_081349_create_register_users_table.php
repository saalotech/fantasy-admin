<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegisterUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('register_users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('refer_id')->default(0);
            $table->string('username')->nullable();
            $table->string('mobile')->nullable()->default('0');
            $table->string('email');
            $table->string('dob');
            $table->string('gender');
            $table->string('password');
            $table->string('image')->nullable();
            $table->string('activation_status')->default('pending');
            $table->string('code');
            $table->string('playing_status')->default('activated');
            $table->string('provider')->default('web');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('pincode')->nullable();
            $table->string('team');
            $table->integer('mobile_verify')->default(0);
            $table->integer('email_verify')->default(0);
            $table->integer('pan_verify')->nullable()->default(-1);
            $table->integer('bank_verify')->default(-1);
            $table->string('refercode');
            $table->string('paytm_number');
            $table->integer('androidbonus')->default(0);
            $table->integer('mobilebonus')->default(0);
            $table->integer('panbonus')->default(0);
            $table->integer('bankbonus')->default(0);
            $table->text('token');
            $table->rememberToken();
            $table->integer('is_partner')->default(0);
            $table->integer('signupbonus');
            $table->integer('referbonus');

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
        Schema::dropIfExists('register_users');
    }
}
