<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegisterUserTemp extends Model
{
    use HasFactory;

    protected $table = 'register_user_temps';
    
    protected $fillable = ['username','email','preferance_email','password','mobile','year','month','day','paytm_n','paytm_mobile','payt_benid','banid','link','password_link','dob','refer_id','activation_status','new_phone_verify','pass_token','gender','code','email_code','playing_status','provider','address','city','state','country','pincode','team','mobile_verify','email_verify','pan_verify','bank_verify','refercode','emailbonus','mobilebonus','panbonus','token','signupbonus','referbonus','team','refer_code'];
}
