<?php
namespace App;

use Eloquent;
use App\Models\User as UserTable; 

class JoinInfo extends Eloquent{
    protected $table = 'joininfo';
    protected $fillable = ['id','joinid','userid','challengeid','teamid','matchkey','refercode','transaction_id','series'] ;
    
    public function joinTeam(){
        return $this->hasMany(JoinTeam::class,'id','teamid');
    }
    
    public function userDetails(){
        return $this->belongsTo(UserTable::class,'userid','id');
    }
}
