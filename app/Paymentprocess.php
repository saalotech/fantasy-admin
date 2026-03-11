<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Paymentprocess extends Model
{
    
    protected $table = 'paymentprocess';
    protected $fillable = ['id', 'userid', 'paymentmethod', 'amount',
     'orderid', 'returnid', 'status', 'offerid', 'created_at','updated_at'];

     
    public function refralid()
    {
        return $this->hasMany(RegisteredUser::class,'refer_id','userid');
    }
    
}