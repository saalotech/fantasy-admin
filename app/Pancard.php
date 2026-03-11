<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pancard extends Model
{
    protected $table = 'pancard';
    protected $fillable = ['userid','pan_name','pan_number','pan_dob','image','status','comment','created','modified'];
}
