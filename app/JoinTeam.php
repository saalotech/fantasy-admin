<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JoinTeam extends Model
{
    protected $table = 'jointeam';
    protected $fillable = ['userid','matchkey','teamnumber','players','vicecaptain','captain','points','lastpoints','teamtype'];
    
    public function viceCaptainName(){
        return $this->hasOne(MatchPlayer::class,'playerid','vicecaptain')->select('playerid','name');
    } 
    public function captainName(){
        return $this->hasOne(MatchPlayer::class,'playerid','captain')->select('playerid','name');
    }
    public function joinInfo(){
        return $this->hasMany(JoinInfo::class, 'teamid','id');
    }
    
    public function listMatches(){
        return $this->belongsTo(ListMatch::class, 'matchkey', 'matchkey')->with('teamA','teamB');
    }

}
