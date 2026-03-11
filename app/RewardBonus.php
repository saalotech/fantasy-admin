<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RewardBonus extends Model
{
    
    protected $table = 'rewards_bonus';
    protected $fillable = ['id', 'user_id', 'reward_id', 'amount', 'txn_id', 'status'];

}
