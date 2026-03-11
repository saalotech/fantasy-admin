<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNetellersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('netellers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('userid');
            $table->text('useremail');
            $table->text('txn_amount');
            $table->text('currency');
            $table->text('txn_id');
            $table->text('slip');
            $table->string('status')->default('0');
            $table->text('txn_date');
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
        Schema::dropIfExists('netellers');
    }
}
