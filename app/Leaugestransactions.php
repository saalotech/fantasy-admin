<?php

namespace App;

use Auth;
use Illuminate\Database\Eloquent\Model;

class Leaugestransactions extends Model
{
    protected $table = 'leaugestransactions';
    protected $fillable = ['user_id','matchkey','challengeid','joinid','bonus','balance','commission'] ;
    
}
