<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Logout extends Model
{
    
    protected $table = 'logout';
    protected $fillable = ['id', 'toLogout'];

}
