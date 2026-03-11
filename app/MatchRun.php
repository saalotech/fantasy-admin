<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MatchRun extends Model
{
    
    protected $table = 'matchruns';
    protected $fillable  =  ['id', 'matchkey', 'teams1', 'runs1', 'wickets1', 'overs1', 'teams2', 'overs2', 'runs2', 'wickets2', 'winning_status'];

}
