<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class OauthAccessToken extends Model
{
    
    protected $table = 'oauth_access_tokens';
    protected $guarded = [];
    public function hasExpired(){
        return now()->gte($this->updated_at->addSeconds($this->expires_at));
    } 

}
