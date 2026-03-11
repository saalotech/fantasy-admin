<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Userprofilestat extends Model
{
    
    protected $table = 'userprofilestats';
    protected $fillable = ['userid','totalcontest','wincontest','totalsereis', 'totalmatches'] ;

}
