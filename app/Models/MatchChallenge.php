<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchChallenge extends Model
{
    use HasFactory;
    protected $table = 'matchchallenges';
    protected $fillable = ['name','matchkey','challenge_id','entryfee','win_amount','maximum_user','joinedusers'];
}
