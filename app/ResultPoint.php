<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResultPoint extends Model
{
    protected $table = 'result_points';  
    protected $fillable = ['matchkey','playerid','resultmatch_id','startingpoints','runs','fours','sixs','strike_rate','century','halfcentury','wickets','maidens','economy_rate','runouts','catch','stumping','thrower','hitter','bonus','negative','total'];
    
    public function matchPlayers(){ 
        return $this->belongsTo(MatchPlayer::class, 'playerid', 'playerid');
    }
    public function players(){
        return $this->belongsTo(Player::class, 'playerid', 'id');
    }

    public function resultMatch(){
        return $this->belongsTo(ResultMatch::class, 'resultmatch_id', 'id');
    }

    public function listmatch(){
        return $this->belongsTo(ListMatch::class, 'matchkey', 'matchkey');
    }

}
