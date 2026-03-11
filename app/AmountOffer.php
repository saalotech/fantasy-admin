<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AmountOffer extends Model
{
    
    protected $table = 'amount_offers';
    protected $fillable = ['id', 'bonus', 'min_amt', 'max_amt'];

}
