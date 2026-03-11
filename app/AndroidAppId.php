<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AndroidAppId extends Model
{
    protected $table = 'androidappid';
    protected $fillable = ['userid','appkey','created_at'] ;
}
