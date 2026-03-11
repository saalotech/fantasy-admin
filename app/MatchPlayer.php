<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MatchPlayer extends Model
{
    protected $table = 'matchplayers';
    protected $fillable  = ['matchkey','player_key','playerid','points','role','credit','name','playingstatus','vplaying','playingtime','selectper'];
    
    public function resultPoints()
    {
        return $this->hasOne(ResultPoint::class, 'playerid','playerid')->select('playerid','total');
    }

    public function playerDetails()
    {
        return $this->hasOne(Player::class, 'id', 'playerid');
    }
    public function player()
    {
        return $this->hasOne(Player::class, 'id', 'playerid');
    }
    
    public function listmatches()
    {
        return $this->hasMany(ListMatch::class, 'matchkey', 'matchkey');
    }
}
