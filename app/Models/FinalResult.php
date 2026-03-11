<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinalResult extends Model
{
    use HasFactory;
    protected $table = 'finalresults';
    public function register_user() {
        return $this->belongsTo('App\RegisterUser');
    }
    public function challenge() {
        return $this->belongsTo('App\Challenge');
    }
    public function joined_league() {
        return $this->hasOne('App\JoinedLeague');
    }
    public function series() {
        return $this->belongsToMany('App\Series');
    }
}
