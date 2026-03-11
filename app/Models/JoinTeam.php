<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JoinTeam extends Model
{
    use HasFactory;
    protected $table = 'jointeam';
    protected $fillable = ['userid','matchkey','captain','players','vicecaptain','teamnumber'];
    public function register_user() {
        return $this->belongsTo('App\RegisterUser');
    }
    public function joined_leagues() {
        return $this->hasMany('App\JoinLeague');
    }
}
