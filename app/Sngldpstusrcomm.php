<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sngldpstusrcomm extends Model
{
    protected $table = 'sngldpstusrcomms';
    protected $fillable  =  ['userid','fstref','scndref','thrdref'];
}