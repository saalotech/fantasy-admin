<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GeneralTab extends Model
{
    
    protected $table = 'general_tabs';
    protected $fillable = ['id', 'type', 'amount'];


}