<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaymentMode extends Model
{
    
    protected $table = 'paymentmodes';
    protected $fillable = ['id', 'paymentmode'];

}
