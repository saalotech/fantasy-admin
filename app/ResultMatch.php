<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResultMatch extends Model
{
     
    protected $table = 'result_matches';
    protected $fillable = ['id', 'player_id', 'player_key', 'match_key', 'innings', 'batting', 'bowling', 'runs', 'boundary', 'six', 'fours', 'hitter', 'thrower', 'duck', 'wicket', 'maiden_over', 'catch', 'stumbed', 'runouts', 'player12', 'starting11', 'bball', 'balls', 'overs', 'out_str', 'batting_points', 'bowling_points', 'fielding_points', 'extra_points', 'negative_points', 'strike_rate', 'economy_rate', 'grun', 'battingdots', 'balldots', 'total_points', 'man_of_match', 'extra'];

    public $timestamps = false;

}
