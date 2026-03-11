<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    
    protected $table = 'deposit';
    protected $fillable = ['id', 'deposit', 'cashback', 'month', 'start_date', 'expire_date',
     'created_at', 'updated_at'];


}