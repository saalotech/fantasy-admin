<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PlayerDetail extends Model
{
    protected $table = 'playerdetails';
    protected $fillable  =  ['id','player_key','profile','batting_style','bowling_style',
    'fullname','dob','country','image','created_at','updated_at','imageURL','majorTeams',
    'currentAge','born','playingRole'];

    public function teams(){
        return $this->belongsTo(Team::class, 'team', 'id');
    }

    public function player(){
        return $this->belongsTo(PlayerDetail::class, 'player_key', 'player_key');
    }

}
