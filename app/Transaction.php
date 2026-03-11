<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
	protected $table = 'transactions';
    protected $fillable = ['userid','refer_id','type','transaction_id','transaction_by','amount','paymentstatus','challangeid','seriesid','bonus_amt','win_amt','addfund_amt','bal_bonus_amt','bal_win_amt','total_available_amt','challenge_join_amt','withdraw_amt','cons_bonus','cons_win','cons_amount'];

    public function register_user() {
    	return $this->belongsTo('App\RegisterUser');
    } 
}
