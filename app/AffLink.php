<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AffLink extends Model
{
    
    protected $table = 'afflink';
    protected $fillable = ['id','userid','userclick','appclick','registerclick'] ;

}
