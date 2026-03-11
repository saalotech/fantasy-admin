<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Affcomm extends Model
{
    protected $table = 'affcoms';
    protected $fillable  =  ['fstref','scndref','thrdref'];
}