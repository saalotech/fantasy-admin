<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DeviceDetail extends Model
{
    protected $table = 'devicedetail';
    protected $fillable = ['userid','device_id','status','created_at','updated_at'] ;
}
