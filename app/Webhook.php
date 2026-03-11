<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    
    protected $table = 'webhook';
    protected $fillable = ['id', 'userId', 'orderId', 'txnId', 'paymentBy', 'amount', 'status', 'created_at', 'updated_at'];

}
