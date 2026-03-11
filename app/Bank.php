<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $table = 'bank';
    protected $fillable = ['userid','accountholder','name','accno','ifsc','bankname','bankbranch','state','status','image','comment','created','modified'];
}
