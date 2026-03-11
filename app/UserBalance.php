<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserBalance extends Model
{
    protected $table = 'userbalances';
    protected $fillable = ['user_id','refer_id','balance','winning','bonus', 'commission'];
    
    public function joinedLeagues(){
        return $this->hasMany(JoinedLeauge::class, 'userid', 'user_id');
    }
    
    public function finalResult(){
        return $this->hasMany(FinalResult::class, 'userid', 'user_id');
    }
}
