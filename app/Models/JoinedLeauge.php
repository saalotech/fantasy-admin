<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JoinedLeauge extends Model
{
    protected $table = 'joinedleauges';
    protected $fillable = ['id','userid','challengeid','teamid','matchkey','refercode','transaction_id','series','pdfcreate','pdfname'];
    
    protected $appends = ['matchStatus'];
    public function getMatchStatusAttribute()
    {
        return $this->hasMany(ListMatch::class, 'matchkey', 'matchkey')->value('final_status');
    }
    
    public function listMatches(){
        return $this->hasMany(ListMatch::class, 'matchkey', 'matchkey')->groupBy('series')->pluck('series');
    }
    
    public function listMatchesFullDetails(){
        return $this->hasOne(ListMatch::class, 'matchkey', 'matchkey');
    }
    public function listMatchesSeries(){
        return $this->hasOne(ListMatch::class, 'matchkey', 'matchkey')->with('seriesName', 'teamA', 'teamB');
    }
      public function winnerdeclared(){
          return $this->hasOne(ListMatch::class, 'matchkey', 'matchkey')->where('final_status','==','winnerdeclared')->with('seriesName', 'teamA', 'teamB')->orderBy('start_date','desc')->limit(20);
      }
    
    public function matchChallenge(){
        return $this->hasOne(Matchchallenges::class, 'id', 'challengeid')->where('status','!=', 'canceled')->where('marathon', 0)->orderBy('win_amount','DESC');
    }
    
    public function joinedTeam(){
        return $this->hasOne(JoinTeam::class, 'id', 'teamid');
    }

    public function registeredUser(){
        return $this->belongsTo(RegisteredUser::class, 'userid', 'id');
    }
}
