<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReferedUser extends Model
{
    protected $table = 'referedusers';
    protected $fillable = ['userid','referid','claim_status','reward_status','reward_id','rewardcount'];
}
