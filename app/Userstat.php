<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Userstat extends Model
{
    
    protected $table = 'userStats';
    protected $fillable = ['userid','fstlvlcomm','scndlvlcomm','thrdlvlcomm', 'fstlvlcnf', 'scndlvlcnf', 'thrdlvlcnf', 'totalfstref', 'totalscndlvlref', 'scndlvlacref', 'totalthrdlvlref', 'thrdlvlacref' ] ;

}
