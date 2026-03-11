<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\Youtober as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
class Youtober extends Authenticatable

//class User extends Authenticatable
{
    use Notifiable;

    protected $guard='youtober';
    
    protected $table    =   'registerusers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username','mobile', 'email', 'password'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password','remember_token'
    ];//, 'remember_token',

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
