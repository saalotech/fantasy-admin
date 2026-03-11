<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $table = 'players';
    protected $fillable  =  ['player_name','player_key','team','credit','role','image','points'];

    public function teams(){
        return $this->belongsTo(Team::class, 'team', 'id');
    }

    public function playerDetail(){
        return $this->hasOne(PlayerDetail::class, 'player_key', 'player_key');
    }

    public function matchplayer(){
        return $this->belongsTo(MatchPlayer::class, 'playerid', 'id');
    }

    
    public function resultPoint(){
        return $this->belongsTo(ResultPoint::class, 'playerid', 'id');
    }
}
 