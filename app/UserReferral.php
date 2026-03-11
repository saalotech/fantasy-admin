<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserReferral extends Model
{
    protected $table = 'userreferrals';
    protected $fillable  =  ['userid','fstref','scndref','thrdref'];
}