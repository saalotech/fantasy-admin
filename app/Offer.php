<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    
    protected $table = 'offers';
    protected $fillable = ['id', 'amount_type', 'minamount', 'bonus', 'max_bonus_amount', 'bonus_type', 'limited', 'code', 'start_date', 'expire_date', 'btype', 'status', 'popular', 'description'];

    public function usedOffers(){
        return $this->hasMany(UsedOffer::class, 'offer_id', 'id');
    }

}
