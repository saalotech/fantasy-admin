<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Referred extends Model
{
    
    protected $table = 'referred';
    protected $fillable = ['sno', 'no_of_referral', 'time', 'price', 'type'];

}
