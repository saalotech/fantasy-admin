<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReferralBonus extends Model
{
    protected $table = 'referral_bonus';
    protected $fillable = ['id','user_id','refer_id','status','amount'];

}
