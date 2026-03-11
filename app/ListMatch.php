<?php

namespace App;

use Auth;
use Illuminate\Database\Eloquent\Model;

class ListMatch extends Model
{
    protected $table = 'listmatches';
    protected $fillable = ['name','short_name','season','title','format','team1','team2','team1display','team2display','matchkey','matchtype','series','start_date','order_no','disapper','guruurl','matchsequence','status','launch_status','final_status','review','winner_team','squadstatus','pdfstatus','playingstatus','is_display','is_manual','matchmessage','desc', 'con_prf', 'Is_ContestRefund','second_inning'] ;
    
    public function seriesName()
    {
        return $this->hasOne(Series::class, 'id', 'series');
    }
    
    public function teamA(){
        return $this->hasOne(Team::class, 'id', 'team1');
    }
    public function teamB(){
        return $this->hasOne(Team::class, 'id', 'team2');
    }
    
    public function joinedLeagues(){
        return $this->hasMany(JoinedLeauge::class, 'matchkey', 'matchkey');
    }
    public function joinedTeams(){
        return $this->hasMany(JoinTeam::class, 'matchkey', 'matchkey');
    }
    

    public function joinleague()
    {
        return $this->hasMany('App\JoinedLeauge', 'matchkey', 'matchkey');
    }
    public function newjoinleague()
    {
        return $this->hasMany('App\JoinedLeauge', 'matchkey', 'matchkey')->groupBy('series');;
    }

    public function matchplayer(){
        return $this->belongsTo(MatchPlayer::class, 'matchkey', 'matchkey');
    }

    public function resultPoint(){
        return $this->hasMany(ResultPoint::class, 'matchkey', 'matchkey');
    }
}
