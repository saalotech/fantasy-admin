<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterUser extends Model
{
     use SerializesModels;
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'registerusers';

    protected $fillable = ['username','email','name','preferance_email','password','mobile','year','month','day','paytm_n','paytm_mobile','payt_benid','banid','link','password_link','dob','refer_id','activation_status','new_phone_verify',

        'gender','code','playing_status','provider','address','city','state','country','pincode','team','mobile_verify','email_verify','pan_verify','bank_verify','refercode','emailbonus','mobilebonus','panbonus','token','signupbonus','referbonus','team','refer_code'];

        

    public function bank() {

        return $this->hasOne('App\Bank');

    }

    public function pan_card() {

        return $this->hasOne('App\PanCard');

    }

    public function user_balance() {

        return $this->hasOne('App\UserBalance');

    }

    public function final_results() {

        return $this->hasMany('App\FinalResult');

    }

    public function withdraw() {

        return $this->hasMany('App\Withdraw');

    }

    //  joined_league and user_id will be sharing ManyToMany relationship

    public function join_teams() {

        return $this->hasMany('App\JoinTeam');

    }

    public function notifications() {

        return $this->hasMany('App\Notification');

    }

    public function joined_leagues() {

        return $this->hasMany('App\JoinedLeague');

    }

    public function transactions() {

        return $this->hasMany('App\Transaction');

    }
}
