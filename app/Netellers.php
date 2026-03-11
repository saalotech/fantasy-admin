<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Netellers extends Model
{
    protected $table = 'netellers';
    protected $fillable = ['userid','useremail','txn_amount','currency','txn_id','slip','status','txn_date','comment','net_email','offerId'];
}
