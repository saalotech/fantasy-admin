<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserBalance extends Model
{
    use HasFactory;
    protected $table = 'userbalances';
    protected $fillable = ['user_id','refer_id','balance','winning','bonus'];

    public function register_user() {
        return $this->belongsTo('App\RegisterUser');
    }
}
