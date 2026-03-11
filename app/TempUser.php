<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class TempUser extends Model
{
    use Notifiable; 
    protected $table = 'temp_users';
    protected $fillable = ['user_id','code', 'verify_details', 'name', 'mobile', 'password', 'device_id', 'devicestatus', 'email','refercode','refer_id', 'orgcode','uniqueMobEmail'];
    
}
