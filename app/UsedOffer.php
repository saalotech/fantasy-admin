<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UsedOffer extends Model
{
    
    protected $table = 'usedoffers';
    protected $fillable = ['id', 'user_id', 'offer_id', 'amount'];

    public function offer(){
        return $this->belongsTo(Offer::class, 'id', 'offer_id');
    }

}
