<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class RedisController extends Controller
{
    public function set_redis()
    {
        echo 'working';
        Redis::set('name', 'Taylor');
        $name = Redis::get('name');
        echo $name;
    }
}
