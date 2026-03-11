<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Withdraw extends Model
{
    protected $table = 'withdraw';
    protected $fillable = ['user_id ','amount','paytmamount','withdraw_request_id','comment','approved_date','status','type','witdrawfrom','ref_no','created','modified'];
}
