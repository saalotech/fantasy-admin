<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    
    protected $table = 'state_list';
    protected $fillable = ['id', 'name', 'created_at', 'updated_at'];

}
