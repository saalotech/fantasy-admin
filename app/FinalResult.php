<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FinalResult extends Model 
{
    protected $table = 'finalresults';
    protected $fillable = ['userid','points','amount','matchkey','challengeid','transaction_id','joinedid','seriesid','rank'] ;
}
