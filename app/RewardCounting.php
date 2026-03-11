<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RewardCounting extends Model
{
    
    protected $table = 'rewardcounting';
    protected $fillable = ['id', 'user_id', 'price', 'users', 'days'];

}
