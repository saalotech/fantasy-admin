<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listmatch extends Model
{
    use HasFactory;
    function team1()
    {
        return $this->hasone('App\Models\Team','id','team1');
    }
}
