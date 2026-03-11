<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;



use Carbon\Carbon;
use App\Referred;
use App\Offer;
use App\UsedOffer;
use Auth;
use App\RegisteredUser;
use App\RewardBonus;
use App\Transaction;
use App\AmountOffer;
use App\OfferPromo;
use DB;
use App\UserBalance;
use App\Paymentprocess;
use App\PaymentMode;
use App\Logout;
use Log;



class BonusController extends Controller
{
    public function getAllRewards(Request $request)
    {
        $variable1 = "getAllRewards";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
        $Json = array();
        $rewards = Referred::all();
        if (!empty($rewards)) {
            foreach ($rewards as $key => $reward) {
                if ($reward->type == 'limited') {
                    $Json[$key]['time'] = $reward->time;
                } else {
                    $Json[$key]['time'] = ucwords($reward->type);
                }
                $Json[$key]['no_of_referral'] = $reward->no_of_referral;
                $Json[$key]['price'] = $reward->price;
            }
        }else{
            $Json[0]['status'] = 0;
            $Json[0]['message'] = 'No Record Found';
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }
    
    public function getalluseroffers(Request $request){
        {
            $variable1 = "getalluseroffers";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
            $userid = Auth::user()->id;
            date_default_timezone_set('Asia/Kolkata');
            $currentdate = date('Y-m-d');
            // $currentdate = '2020-01-14';
            $data = array();
            $json = array();
            $totaloffer = Offer::where('start_date', '<=', $currentdate)
                ->where('expire_date', '>=', $currentdate)
                ->with(['usedOffers' => function($query) use($userid){
                    $query->where('user_id', $userid);
                }])
                ->get();
    
            if(!empty($totaloffer)){
                $sno=0;
                foreach($totaloffer as $offer){
                    $countdaata = explode(',',$offer->minamount);
                    $countdaata1 = explode(',',$offer->bonus);
                    $limitget = $offer->limited;
                    $countusersget = $offer->usedOffers;
                    $amarray = array();
                    if(!empty($countusersget)){
                        foreach($countusersget as $i => $val){
                            $amarray[$i] = $val->amount;
                        }
                    }
                    if(!empty($countdaata)){
                        foreach($countdaata as $i => $count){
                            if(!in_array($count,$amarray)){
                                if(isset($countdaata1[$i])){
                                    $data[$sno]['offerid'] = $offer->id;
                                    $data[$sno]['amount'] = $count;
                                    $data[$sno]['bonus'] = $countdaata1[$i];
                                    $data[$sno]['promocode'] = $offer->code;
                                    $data[$sno]['expire'] = $offer->expire_date;
                                    $sno++;
                                }
                            }
                        }
                    }
                }
            }
            if(!empty($data)){
                $Json = array('status' => '1','data' => $data);
            }
            else{
                $Json = array('status' => 0, 'message'=> 'No Record Found');
            }
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json($Json);
        }
    }

    public function getNumberOfReferUser(Request $request)
    {
        $variable1 = "getNumberOfReferUser";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $Json = array();
        $getuserid = Auth::user()->id;
        $findregisterusercreateddate = RegisteredUser::where('id', $getuserid)
            ->select('id', 'refer_id', 'created_at')
            ->with(['referredUsers' => function($query){
                $query->orderBy('id', 'DESC');
            }])
            ->with('rewardCountings')
            ->first();

        $findmyrewards = Referred::where('no_of_referral', '<=', count($findregisterusercreateddate->referredusers))->get();
        
        $findmyrewards = $findmyrewards->map(function($items) use($getuserid){
            $rewardsBonus = RewardBonus::where('user_id', $getuserid)
                ->where('reward_id', $items->sno)
                ->where('price', $items->price)
                ->where('txn_id', 0)
                ->first();
            $items['rewardsBonus'] = $rewardsBonus;
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return $items;
        });
        
        $getdate = strtotime(date('Y-m-d', strtotime($findregisterusercreateddate->created_at)));
        $now = time();
        $datediff = $now - $getdate;
        $days = round($datediff / (60 * 60 * 24));
        
        $rewarddays = 0;
        if (!empty($findregisterusercreateddate->referredUsers)) {
            $countrefers = count($findregisterusercreateddate->referredUsers);
            if (isset($findregisterusercreateddate->referredUsers[$countrefers - 1]->created_at)) {
                $rewarddate = strtotime(date('Y-m-d', strtotime($findregisterusercreateddate->referredUsers[$countrefers - 1]->created_at)));
                $rewarddayss = $rewarddate - $getdate;
                $rewarddays = round($rewarddayss / (60 * 60 * 24));

            }
        }
        $Json[0]['price'] = 0;
        $Json[0]['claimstatus'] = 0;
        $Json[0]['rewardid'] = "";
        
        $datatotalrefer = count($findregisterusercreateddate->referredUsers->where('claim_status', 0));
        
        $datatotalr2 = count($findregisterusercreateddate->rewardCountings);
        
        if (!empty($findmyrewards)) {
            foreach ($findmyrewards as $re) {
                if ($re->no_of_referral <= $datatotalrefer) {
                    
                    if ($re->type == 'limited') {
                        if ($re->time >= $days) {
                            if ($re->time >= $rewarddays) {
                                $Json[0]['price'] = $re->price;
                                if (empty($cherebo)) {
                                    $Json[0]['claimstatus'] = 1;
                                } else {
                                    $Json[0]['claimstatus'] = -1;
                                }
                                $Json[0]['rewardid'] = $re->sno;
                            }
                        }
                    }
                    if ($re->type == 'lifetime') {
                        $Json[0]['price'] = $re->price;
                        if (empty($cherebo)) {
                            $Json[0]['claimstatus'] = 1;
                        } else {
                            $Json[0]['claimstatus'] = -1;
                        }
                        $Json[0]['rewardid'] = $re->sno;
                    }
                }
            }
        }
        $drefer = 1;
        if (!empty($datatotalr2)) {
            foreach ($datatotalr2 as $rew) {
                
                $Json[$drefer]['price'] = $rew->price;
                $Json[$drefer]['claimstatus'] = 2;
                $Json[$drefer]['rewardid'] = '';
                $Json[$drefer]['referdusers'] = $rew->users;
                $Json[$drefer]['days'] = $rew->days;
                $drefer++;
            }
        }

        $Json[0]['days'] = $days;
        $Json[0]['referdusers'] = $datatotalrefer;
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
        
    }

    public function getAllMyRewards()
    {
        $variable1 = "getAllMyRewards";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $getuserid = Auth::user()->id;
        $Json = array();
        $findallrewards = RewardBonus::where('user_id', $getuserid)
            ->select('amount', 'created_at', 'status')
            ->get();

        if (!empty($findallrewards)) {
            foreach ($findallrewards as $key => $reward) {
                $Json[$key]['status'] = $reward->status;
                $Json[$key]['amount'] = $reward->amount;
                $Json[$key]['date'] = date('d M Y', strtotime($reward->created_at));
            }
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }
  
    public function alloffers(Request $request)
    {
        $variable1 = "alloffers";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $getuserid = Auth::user()->id;
        /* find if this is a first transaction */
        $data = array();
        $i = 0;
        $findintransactions = Transaction::where('userid', $getuserid)
            ->where('addfund_amt', '<>', 0)
            ->first();
        if(empty($findintransactions)){
            $findoffers = AmountOffer::orderBy('min_amt', 'ASC')->get();
            if (!empty($findoffers)) {
                foreach ($findoffers as $offer) {
                    $data[$i]['min_amt'] = $offer->min_amt;
                    $data[$i]['max_amt'] = $offer->max_amt;
                    $data[$i]['bonus'] = $offer->bonus;
                    $i++;
                }
            }
            $Json = array('status' => '1',
            'data' => $data);
        }
        else{
            $Json = array('status' => 0, 'message'=> 'No Record Found');
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);

    }
    public function get_offer_promo(Request $request){
        $variable1 = "get_offer_promo";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $userid =  $request->user()->id;
        $refcod = DB::table('registerusers')->where('id',$userid)->first();
        $offer_promo = OfferPromo::all();
        if($offer_promo->count()>0){
        foreach ($offer_promo as $key => $value){ 
            $data[$key]['title'] = $value->title;
            $data[$key]['description'] = $value->description;
            if($value->youtube!=""){
                $link_array = explode("/watch?v=",$value->youtube);
                $page = end($link_array);
                $data[$key]['youtube'] = $page;
            }else{
                $data[$key]['youtube']="";
            }
            if($value->image!=""){
                $link =asset('images_offer_promo/'.$value->image);
            }else{
                $link="";
            }
            $data[$key]['image'] = $link;
            $data[$key]['status'] = 1;
            $data[$key]['refercode'] = $refcod->refercode;
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($data);
        }else{
            $Json[0]['status'] = 0;
            $Json[0]['msg'] = 'Data Not Found';
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json($Json);
        }   
       
    }  
    public function claimNow(Request $request)
    {
        $variable1 = "claimNow";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        if ($request->isMethod('post')) {
            $data['userid'] = $userid = $request->get('user_id');
            $data['rewardid'] = $rewardid = $request->get('rewardid');
            $today = Carbon::today();
            $Json = array();
            $jsoni = 0;
            $findrewarddetails = $reward = DB::table('referred')->where('sno', $rewardid)->first();
            if (!empty($findrewarddetails)) {
                $findtimeOfReward = $findrewarddetails->time;

                $findregisterusercreateddate = DB::table('registerusers')
                    ->where('id', $data['userid'])
                    ->select('created_at')
                    ->first();

                $getdate = strtotime(date('Y-m-d', strtotime($findregisterusercreateddate->created_at)));
                $now = time();
                $datediff = $now - $getdate;
                $days = round($datediff / (60 * 60 * 24));
                $datefind = date('Y-m-d', strtotime($findregisterusercreateddate->created_at . ' + ' . $findtimeOfReward . ' days'));
                if ($findrewarddetails->type == 'limited') {
                    $findreferedusers = DB::table('referedusers')->where('referid', $userid)->where('claim_status', '0')->whereDate('created_at', '<=', $datefind)->get();
                } else {
                    $findreferedusers = DB::table('referedusers')->where('referid', $userid)->where('claim_status', '0')->get();
                }
                $findreferedusersssss = DB::table('referedusers')->where('referid', $userid)->orderBy('rewardcount', 'DESC')->first();
                $countusers = count($findreferedusers);
                if ($countusers >= $reward->no_of_referral) {
                    for ($userno = 1; $userno <= $reward->no_of_referral; $userno++) {
                        $datauser['claim_status'] = 1;
                        $datauser['reward_status'] = 1;
                        $datauser['reward_id'] = $rewardid;
                        $datauser['rewardcount'] = $findreferedusersssss->rewardcount + 1;
                        DB::table('referedusers')->where('id', $findreferedusers[$userno - 1]->id)->update($datauser);
                    }
                    $txnid = 'Bonus-' . time();
                    // entry in rewards manager //
                    $datareward['reward_id'] = $rewardid;
                    $datareward['user_id'] = $data['userid'];
                    $datareward['amount'] = $reward->price;
                    $datareward['status'] = 1;
                    $datareward['txn_id'] = $txnid;
                    DB::table('rewards_bonus')->insert($datareward);
                    $datareward1['userid'] = $data['userid'];
                    $datareward1['price'] = $reward->price;
                    $datareward1['users'] = $countusers;
                    $datareward1['days'] = $days;
                    DB::table('rewardcounting')->insert($datareward1);
                    // transfer amount in user's bucket//
                    /* update in user's bucket */
                    $userdata = DB::table('userbalances')->where('user_id', $data['userid'])->first();
                    $newdatainseert['balance'] = $userdata->balance + (50 / 100) * $reward->price;
                    $newdatainseert['winning'] = $userdata->winning + (50 / 100) * $reward->price;
                    DB::table('userbalances')->where('user_id', $data['userid'])->update($newdatainseert);
                    /* entry in transactions table */
                    $trdata = array();
                    $trdata['type'] = '50% deposit added for refered users';
                    $trdata['transaction_id'] = $txnid;
                    $trdata['userid'] = $data['userid'];
                    $trdata['amount'] = (50 / 100) * $reward->price;
                    $trdata['addfund_amt'] = (50 / 100) * $reward->price;
                    $this->transactionentry($trdata);
                    $trdata = array();
                    $trdata['type'] = '50% winning amount added for refered users';
                    $trdata['transaction_id'] = $txnid;
                    $trdata['userid'] = $data['userid'];
                    $trdata['amount'] = (50 / 100) * $reward->price;
                    $trdata['win_amt'] = (50 / 100) * $reward->price;
                    $this->transactionentry($trdata);
                    // json array//
                    $Json[$jsoni]['status'] = 1;
                    $Json[$jsoni]['msg'] = 'Claimed';
                    $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                    return response()->json($Json);
                } else {
                    $Json[$jsoni]['status'] = 0;
                    $Json[$jsoni]['msg'] = 'invalid';
                    $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                    return response()->json($Json);
                }
            }

        }
    }

    public function updatestatus(Request $request)
    {
        $variable1 = "updatestatus";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        if ($request->isMethod('post')){
            $data['userid'] = $userid = $request->get('user_id');
            $data['rewardid'] = $rewardid = $request->get('rewardid');
            $reward = DB::table('referred')->where('sno',$rewardid)->first();
            if(!empty($reward))
          {
            $datareward['reward_id'] = $rewardid;
                              $datareward['user_id'] = $data['userid'];
                              $datareward['amount'] = $reward->price;
                              DB::table('rewards_bonus')->insert($datareward);
                              $Json['msg']  = 'Success';
                              $Json['status']  = 1;
                              $variable3 = Carbon::now();
                          Log::info('API END Time:- '. $variable3);
                              return response()->json(array($Json));
          }else{
            $Json['msg']  = 'Failed';
            $Json['status']  = 0;
            return response()->json(array($Json));
          }        
      }
    }

    /*
     * Helper functions: available in ApiController.php
     */

    public function transactionentry($trdata)
    {
        $variable1 = "transactionentry";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        if (!empty($trdata)) {
            /* find for total balance now */
            $bal_bonus_amt = 0;
            $bal_win_amt = 0;
            $bal_fund_amt = 0;
            $total_available_amt = 0;
            $findlastow = DB::table('userbalances')->where('user_id', $trdata['userid'])->first();
            if (!empty($findlastow)) {
                $total_available_amt = $findlastow->balance + $findlastow->winning + $findlastow->bonus;
                $bal_fund_amt = $findlastow->balance;
                $bal_win_amt = $findlastow->winning;
                $bal_bonus_amt = $findlastow->bonus;
            }
            /* entry in transactions  table now with full array details */
            $trdata['paymentstatus'] = 'confirmed';
            $trdata['bal_fund_amt'] = $bal_fund_amt;
            $trdata['bal_win_amt'] = $bal_win_amt;
            $trdata['bal_bonus_amt'] = $bal_bonus_amt;
            $trdata['total_available_amt'] = $total_available_amt;
            DB::table('transactions')->insert($trdata);
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
        }
    }

    public function paymentmode()
    {
        $variable1 = "paymentmode";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $findoffers = PaymentMode::get();
            $paymode = 0;
            if (!empty($findoffers)) {
                foreach ($findoffers as $offer) {
                    if($offer->paymentmode == '0'){
                        $paymode = 0;
                    }
                       if($offer->paymentmode == '1'){
                        $paymode = 1;
                    }
                    if($offer->paymentmode == '2'){
                        $paymode = 2;
                    }
                    $data[0]['paymentmode'] = $paymode;
                }
            $Json = array('status' => 1,
            'data' => $data);
        }
        else{
            $Json = array('status' => 0, 'message'=> 'No Record Found');
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);

    }
    //paymentmodeb2
    public function paymentmodeb2(Request $request)
    {
        $variable1 = "paymentmode";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $findoffers = PaymentMode::get();
            $paymode = 0;
            $paymode1 = 0;
            $paymode2 = 2;
            $paymode3 = 3;
            if (!empty($findoffers)) {
                foreach ($findoffers as $offer) {
                    if($offer->paymentmode == '0'){
                        $items[] =  0;
                    }
                       if($offer->paymentmode == '1'){
                        $items[] = 1;
                    }
                    if($offer->paymentmode == '2'){
                        $items[] =  2;
                    }
                    if($offer->paymentmode == '3'){
                        $items[] =  3;
                    }
                }
                $data[0]['paymentmode'] = $items;
            $Json = array('status' => 1,
            'data' => $data);
        }
        else{
            $Json = array('status' => 0, 'message'=> 'No Record Found');
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }
    public function forcelogout()
    {
        $variable1 = "forcelogout";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $findoffers = Logout::get();
            if (!empty($findoffers)) {
                foreach ($findoffers as $offer) {
                    $data[0]['toLogout'] = $offer->toLogout;
                }
            $Json = array('status' => '1',
            'data' => $data);
        }
        else{
            $Json = array('status' => 0, 'message'=> 'No Record Found');
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);

    }
    

}