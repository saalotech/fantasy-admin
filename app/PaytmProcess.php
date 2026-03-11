<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaytmProcess extends Model
{
    protected $table = 'paymentprocess';
    protected $fillable  =  ['userid','paymentmethod','amount','orderid','returnid','status','offerid','txnDate'.'transaction_by', 'referenceId', 'txStatus', 'txMsg','signature'];
     
    public function user(){
        return $this->belongsTo(RegisteredUser::class, 'userid', 'id');
    }
    
}
