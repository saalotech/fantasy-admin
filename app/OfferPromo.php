<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OfferPromo extends Model
{
    
    protected $table = 'offer_promo';
    protected $fillable = ['id', 'title', 'description', 'image', 'youtube'];

}
