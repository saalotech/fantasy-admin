<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

use App\AndroidAppId;
use App\Bank;
use App\Netellers;
use App\Helpers\Helpers;

use App\Pancard;

use App\Models\Transaction;
use Auth;           
use Carbon\Carbon;
use Config;

use DB;
use Exception;           
use Log;
use Session;
use App\Http\Traits\PaytmChecksum;
use Illuminate\Support\Facades\URL;
use Validator;
use Storage;
use App\Deposit;
use App\Matchchallenges;
use App\JoinedLeauge;
use App\GeneralTab;
use App\Notifications\SendOTP;
use App\PaytmProcess;
use App\TempUser;
use App\UsedOffer;
use App\UserBalance;
use App\Withdraw;
use Hash;
use Illuminate\Support\Facades\Notification;
use App\Paymentprocess;
use App\Jobs\Commissionjob;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use App\Webhook;
use App\Userstat;

class BankController extends Controller
{
    public function getVerifyOTP(Request $request){
        try {
        $variable1 = "getVerifyOTP";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $validator = Validator::make($request->all(), [
                'mobile' => 'required|digits:10',
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            $mobile = $request->get('mobile');
            $userid = $request->user()->id;
            if(!empty($mobile) && !empty($userid)){
                if(User::wherepaytm_number($mobile)->doesntExist()){
                    $code = rand(1000,9999);
                   // $message = "Your OTP is ".$code." \r\n";
                   $message = $code. " is the OTP to add " .$mobile. " PayTm number to your Sports Inning account";
                    if(TempUser::updateOrCreate(['user_id'=> $userid], 
                    ['code' => Hash::make($code), 'verify_details' => $mobile])){
                        Log::info($mobile);
                        //Notification::send(auth()->user(), new SendOTP($message, $mobile));
                    $message1 = $message;
                    $mobile1 = $mobile;
                    Helpers::sendTextSmsNew($message1, $mobile1);
                        $Json[0]['status'] = 1;
                        $Json[0]['msg'] = 'OTP sent on your mobile number.';
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json($Json);
                    }else{
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(['success' => false, 'message' => 'Try after sometimes.'],401);
                    }
                }else{
                    $Json[0]['status'] = 0;
                    $Json[0]['msg'] = 'Mobile Number already exist';
                    $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                    return response()->json($Json);
                }
            }
        } catch (Exception $e) {
            Log::error('Exception in getpaytmverifyotp method of BankController --- '.$e);
        }
    }
    public function verifyOTP(Request $request){
        try {
            $variable1 = "verifyOTP";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $validator = Validator::make($request->all(), [
                'otp' => 'required|digits:4',
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            $otp = $request->get('otp');
            $userid = $request->user()->id;
            if(!empty($otp) && !empty($userid)){
                $tempUser = TempUser::whereuser_id($userid)->first();
                if($tempUser){
                    if(Carbon::now()->diffInMinutes(Carbon::parse($tempUser->updated_at)) <= 30){
                        if(Hash::check($otp, $tempUser->code)){
                            if(User::whereid(auth()->user()->id)->update(['paytm_number' => $tempUser->verify_details])){
                                TempUser::whereuser_id($userid)->delete();
                                $Json[0]['status'] = 1;
                                $Json[0]['msg'] = 'Verified successfully.';
                                $variable3 = Carbon::now();
                                Log::info('API END Time:- '. $variable3);
                                return response()->json($Json);
                            }
                        }else{
                            TempUser::whereuser_id($userid)->delete();
                            $variable3 = Carbon::now();
                            Log::info('API END Time:- '. $variable3);
                            return response()->json(['success' => false, 'message' => 'Try after sometimes.'],401);
                        }
                    }else{
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(['success' => false, 'message' => 'OTP Expired.'],401);
                    }
                }else{
                    $Json[0]['status'] = 0;
                    $Json[0]['msg'] = 'Credentails required.';
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json($Json);
                }
            }
        } catch (Exception $e) {
            Log::error('Exception in getpaytmverifyotp method of BankController --- '.$e);
        }
    }
    public function myTransactions(Request $request)
    { 
        $variable1 = "myTransactions";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        date_default_timezone_set("Asia/Kolkata");
        $user_id = $request->user()->id;
        $findlastow = Transaction::with('user')->where('userid', $user_id)
        //->where('created_at','>=',Carbon::now()->subdays(15))
        ->orderBy('id', 'desc')->limit(500)->get();
        // return $findlastow;
         //->orderBy('id', 'desc')->get(); 
        //where order_date> now() - INTERVAL 15 day;
        $Json= array();
        $i=0;              
        if(!empty($findlastow)){
            foreach($findlastow as $val){
                $Json[$i]['id'] = $val->id;
                $Json[$i]['type'] = str_replace('Challenge', 'Contest', $val->type);
                $Json[$i]['amount'] = round($val->amount,2);
                $Json[$i]['status'] = 1;
                $Json[$i]['date_time'] = date('d M Y H:i:s', strtotime($val->created_at));
                $Json[$i]['team'] = $val->user->team;
                $Json[$i]['txnid'] = $val->transaction_id;
                $Json[$i]['matchname'] = $val->matchkey;
                $Json[$i]['teamname'] = $val->team;
                
                $i++;
            }
        }else{
            $Json[$i]['status'] = 0;
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }
    public function requestWithdraw(Request $request)
    {   
        try {   
            $paytmcom = 0;  
            $igst = 0; 
            $totlnewamt  = 0;
            $variable1 = "requestWithdraw";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $validator = Validator::make($request->all(), [
                'amount' => 'required|max:300',
                'type' => 'required',
                'withdrawalFrom' => 'required|in:Paytm,BANK,winning,commission,Neteller,Skrill',
                'NetellerEmail' => 'sometimes',
                'SkrillEmail' => 'sometimes',
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            date_default_timezone_set("Asia/Kolkata");
            $user_id = auth()->user()->id;
            $amount = $request->amount;
            $withdrtype = $request->type;
            $withdrawfrom = $request->withdrawalFrom;
            $NetellerEmail = $request->NetellerEmail;
            $SkrillEmail = $request->SkrillEmail;
            $withdata['user_id'] = $user_id;
            $withdata['amount'] = $amount;
            if($amount > 2400){
                $withdata['netamount'] = $amount - 10;
            }else{
                $withdata['netamount'] = $amount - 5;
            }
            $withdata['type'] = $withdrtype;
            $now = Carbon::now();
            $withdata['witdrawfrom'] = $withdrawfrom;
            $withdata['status'] = 0;
            $withdata['created_at'] = $now;
            $withdata['updated_at'] = $now;    
            $todayswithdate = date('Y-m-d');
                $todaywithdraw = DB::table('withdraw')->whereDate('created_at', '=', $todayswithdate)->count();
                $startd = date('d', strtotime($todayswithdate));
                $startm = date('m', strtotime($todayswithdate));
                $starty = date('y', strtotime($todayswithdate));
                $daate = $starty . $startm . $startd . $todaywithdraw;
                $withdata['withdraw_request_id'] = 'WD' . '-' . $daate;
            if ($withdrtype == 'Paytm') {
                $paytmcom = $amount*2/100;
                $igst = $paytmcom*18/100;
                $totlnewamt = $paytmcom + $igst; 
                $withdata['netamount'] = $amount - $totlnewamt;
                // if (auth()->user()->pan_verify != 1) {
                //     $msg['status'] = false;
                //     $msg['msg'] = "Please complete your  PAN verification process to withdraw this amount";
                //     return response()->json(array($msg));
                // }
                $todaysdate = date('Y-m-d');
                    $todate = date('Y-m-d H:i:s');
                    $findwithdrawalalready = DB::table('withdraw')->where('type', 'Paytm')
                        ->where('user_id', $user_id)->whereDate('created_at', '=', $todaysdate)->first();
                    // if (!empty($findwithdrawalalready))
                    // {
                    //     $msgg['msg'] = "Only one withdrawal transaction can be made in 24 hours.";
                    //     $msgg['status'] = - 1;
                    //     $msgg['amount'] = 0;     
                    //     $msgg['wining'] = 0;
                    //     return response()->json(array(
                    //         $msgg
                    //     ));
                    //     die;
                    // }
                    if (($amount < 500) && ($amount > 1000)) {
                        $msgg['msg'] = "Minimum Paytm withdrawal is Rs 500 and maximum Paytm withdrawal is Rs 1000";
                        $msgg['status'] = -1;
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(array($msgg));
                    }
            //     $findverification = User::where('id', $user_id)->first();
            //     if (!empty($findverification)) {
            //     if ($findverification->paytm_number != null) {
            //     } 
            //     else
            //         {
            //             $msgg['msg'] = "Please enter your paytm number";
            //             $msgg['status'] = 0;
            //             $msgg['amount'] = 0;
            //             $msgg['wining'] = 0;
            //             return response()->json(array(
            //                 $msgg
            //             ));
            //         }
            //         if ($findverification->pan_verify != 1) {
            //             $msgg['msg'] = "Please complete your verification process to withdraw this amount";
            //             $msgg['status'] = 3;
            //             $msgg['amount'] = 0;
            //             $msgg['wining'] = 0;
            //             return response()->json(array($msgg));
            //         }  
            // }
        }
            if ($withdrtype == 'Neteller') {
                    $findwithdrawalalready = Netellers::where('status','1')->where('userid', $user_id)->first();
                    if (!empty($findwithdrawalalready)){
                        $usernetelleremail = User::where('id', $user_id)->first();
                        if($usernetelleremail->NetellerEmail == NULL){
                            $netelleremaail = $NetellerEmail;
                        }
                        else{
                            $netelleremaail = $usernetelleremail->NetellerEmail;
                        }
                        User::where('id', $user_id)->update(['NetellerEmail' =>  $netelleremaail]);
                    }
                    else{
                        $msgg['msg'] = "Sorry! You're not eligible to withdraw funds in Neteller as you've not made any deposite using the same.";
                        $msgg['status'] = - 1;
                        $msgg['amount'] = 0;
                        $msgg['wining'] = 0;
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(array(
                            $msgg
                        ));
                        die;
                    }
                
            }
            if ($withdrtype == 'Skrill') {
                $findwithdrawalalready = Netellers::where('status','1')->where('userid', $user_id)->first();
                if (!empty($findwithdrawalalready)){
                    $usernetelleremail = User::where('id', $user_id)->first();
                    if($usernetelleremail->SkrillEmail == NULL){
                        $netelleremaail = $request->SkrillEmail;
                    }
                    else{
                        $netelleremaail = $usernetelleremail->SkrillEmail;
                    }
                    User::where('id', $user_id)->update(['SkrillEmail' =>  $netelleremaail]);
                }
                else{
                    $msgg['msg'] = "Sorry! You're not eligible to withdraw funds in Skrill as you've not made any deposite using the same.";
                    $msgg['status'] = - 1;
                    $msgg['amount'] = 0;
                    $msgg['wining'] = 0;
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json(array(
                        $msgg
                    ));
                    die;
                }
            
        }
            // $withdata['created'] = $now;
            // $withdata['witdrawfrom'] = $request->withdrawalFrom;
            // $msgg = array();
            //if ($withdrtype == 'Paytm') {
              //  $withdata['status'] = 1;
                //$withdata['approved_date'] = date('Y-m-d H:i:s');
            //} 
            
                
                if ($withdrtype == 'Bank' || $withdrtype == 'upi' ) {
                // check for verification process //
                $findwithdrawalalready1 ='';
                $findverification = User::where('id', $user_id)->first();
                if (!empty($findverification)) {
                    if ($findverification->pan_verify != 1) {
                        $msgg['msg'] = "Please complete your verification process to withdraw this amount";
                        $msgg['status'] = 3;
                        $msgg['amount'] = 0;
                        $msgg['wining'] = 0;
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(array($msgg));
                    }
                    if ($findverification->bank_verify != 1) {
                        $msgg['msg'] = "Please complete your verification process to withdraw this amount";
                        $msgg['status'] = 2;
                        $msgg['amount'] = 0;
                        $msgg['wining'] = 0;
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(array($msgg));
                    }
                    if ($amount < 400 || $amount > 200000) {
                        $msgg['msg'] = "Withdrawl amount should be greater than 400 and less than 200000 for bank withdrawal";
                        $msgg['status'] = -1;
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(array($msgg));
                    }
                    $findwithdrawalalready = DB::table('withdraw')->where('type', 'Bank')
                        ->where('user_id', $user_id)->wherestatus('0')->count();
                    if ($findwithdrawalalready > 0)
                    {
                        $msgg['msg'] = "Withdrawal transaction can be made after the last transaction Approved.";
                        $msgg['status'] = - 1;
                        $msgg['amount'] = 0;
                        $msgg['wining'] = 0;
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(array(
                            $msgg
                        ));
                        die;
                    }
                }
                
            }
            $bal_bonus_amt = 0;
            $bal_win_amt = 0;              
            $bal_fund_amt = 0;
            $total_available_amt = 0;
            $bal_comm_amt = 0;
            $findlastow = UserBalance::where('user_id', $user_id)->first();
            if (!empty($findlastow)) {
                /* check from where user wants to withdraw his money */
                if ($withdrawfrom == 'winning') {
                    $balance = $findlastow->winning;
                }
                elseif ($withdrawfrom == 'commission') {
                    $balance = $findlastow->commission;
                } else {
                    $balance = $findlastow->balance;
                }
                if ($balance >= $amount) {
                    $bal_fund_amt = $findlastow->balance;
                    $bal_comm_amt = $findlastow->commission;
                    $bal_win_amt = $findlastow->winning;
                    $bal_bonus_amt = $findlastow->bonus;
                    if ($withdrawfrom == 'winning') {
                        $dataq['winning'] = $balance - $amount;
                        $dataq['commission'] = $bal_comm_amt;
                    }
                    elseif ($withdrawfrom == 'commission') {
                        $dataq['commission'] = $balance - $amount;
                        $dataq['winning'] = $bal_win_amt; 
                    } else {
                        $dataq['balance'] = $balance - $amount;
                    }
                    UserBalance::where('id', $findlastow->id)->update($dataq);

                    try {
                        $transactioncon = 0;
                        Withdraw::insert($withdata);
                        $total_available_amt = $findlastow->balance + $dataq['winning'] + $findlastow->bonus + $dataq['commission'];
                        $transactioncon = Transaction::where('transaction_id', $withdata['withdraw_request_id'])->count();
                        if($transactioncon == "0"){
                        $transactionsdata['userid'] = $user_id;
                        $transactionsdata['type'] = 'Withdrew Cash';
                        $transactionsdata['transaction_id'] = $withdata['withdraw_request_id'];
                        $transactionsdata['transaction_by'] = 'wallet';
                        $transactionsdata['amount'] = $amount;
                        $transactionsdata['paymentstatus'] = 'pending';
                        $transactionsdata['withdraw_amt'] = $amount;
                        $transactionsdata['created_at'] = date('Y-m-d H:i:s');
                        if ($withdrawfrom == 'winning') {
                            $transactionsdata['bal_fund_amt'] = $bal_fund_amt;
                            $transactionsdata['bal_win_amt'] = $dataq['winning'];
                            $transactionsdata['cons_win'] = $amount;
                        }
                        elseif ($withdrawfrom == 'commission') {
                            $transactionsdata['bal_fund_amt'] = $bal_comm_amt;
                            $transactionsdata['bal_win_amt'] = $dataq['commission'];
                            $transactionsdata['cons_comm'] = $amount;
                        } 
                        else {
                            $transactionsdata['bal_fund_amt'] = $dataq['balance'];
                            $transactionsdata['bal_win_amt'] = $bal_win_amt;
                            $transactionsdata['cons_amount'] = $amount;
                        }
                        $transactionsdata['bal_bonus_amt'] = $bal_bonus_amt;
                        $transactionsdata['total_available_amt'] = $total_available_amt;
                        Transaction::insert($transactionsdata);
                        $msgg['msg'] = "Your withdrawal request of Rs." . $amount . " is successfully submitted. You will receive your withdrawal amount within 12 hours.";
                        $msgg['status'] = 1;
                        $msgg['amount'] = $total_available_amt - $amount;
                        $msgg['winning'] = $bal_win_amt - $amount;
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json(array($msgg));
                    }
                    } catch (\Exception $e) {
                        return $e->getMessage();
                    }
                   
                } else {
                    $msgg['msg'] = "You can withdraw only " . $balance . " rupees.";
                    $msgg['status'] = 0;
                    $msgg['amount'] = 0;
                    $msgg['wining'] = 0;
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json(array($msgg));
                }
            } else {    
                $msgg['msg'] = "Invalid credentials.";
                $msgg['status'] = 0;
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json(array($msgg));
            }
            
        }Catch(Exception $e) {
            Log::error('Exception in requestWithdraw method of BankController --- '.$e);
        }
    }
    public function requestAddCash(Request $request)
    {
        try{
        $variable1 = "requestAddCash";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            //'amount' => 'required|digits_between:2,5',
            'amount' => 'required',
            'paymentby' => 'required|in:paytm,razorPay,cashFree',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $amount = floor($request->get('amount'));
        $id = $request->user()->id;
        $txnid = 'SI-add-' . time() . auth()->user()->id;
        if ($request->get('offerid')) {
            $paymentprocess['offerid'] = $request->get('offerid');
        }
        if($request->paymentby == 'razorPay'){
            if($amount > 200000){
            $Json[0]['message'] = 'Amount Should not be greater than 200000';
            $Json[0]['status'] = 2;
            $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
            return response()->json($Json);
            }
             $key_id = 'rzp_test_yEiGvLbSrvgi86';
             $secret = 'NL2ED7eQlbcNJbVFPyIjkbWX';
             $api = new Api($key_id, $secret);

//$api1 = $api->order->create(array('amount' => 100, 'currency' => 'INR', 'notes'=> array('key1'=> 'value3','key2'=> 'value2')));
           // $api = new Api(config('razorpay.razor_key'), config('razorpay.razor_secret'));
        
            $order = $api->order->create(array(
                'receipt' => $txnid,
                'amount' => $amount*100,
                'currency' => 'INR'
                )
            );
            $txnid = $order->id;
            $paymentprocess['orderid'] = $txnid;
        }else{
            $paymentprocess['orderid'] = $txnid;
        }
        $paymentprocess['userid'] = $id;
        $paymentprocess['amount'] = $amount;
        $paymentprocess['paymentmethod'] = $request->get('paymentby');
        $paymentprocess['created_at'] = date('Y-m-d H:i:s');
        $paymentprocess['updated_at'] = date('Y-m-d H:i:s');
        PaytmProcess::create($paymentprocess);
        $Json[0]['status'] = 1;
        $Json[0]['txnid'] = $txnid;
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }Catch(Exception $e) {
            Log::error('Exception in requestAddcash method of BankController --- '.$e);
        }
        
    }


    public function successPayment(Request $request){
        try {
            $variable1 = "successPayment";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $validator = Validator::make($request->all(), [
                'orderId' => 'required',
                'txnId' => 'required',
                'signature' => 'sometimes',
                'paymentby' => 'required|in:paytm,razorPay',
            ]); 
            if ($validator->fails()) {  
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            date_default_timezone_set('Asia/Kolkata');
            $newresponse['items'][0]['status'] = '';
            $json['body']['resultInfo']['resultStatus'] = '';
            $txnId = null;
            $bankTxnId = null;
            $txnDate = null;
            $resultCode = null;
            $captured = null;
            $method = null;
            if($request->paymentby == 'razorPay'){
                 $key_id = 'rzp_test_yEiGvLbSrvgi86';
             $secret = 'NL2ED7eQlbcNJbVFPyIjkbWX';
            $api = new Api($key_id, $secret);
              //  $api = new Api(config('razorpay.razor_key'), config('razorpay.razor_secret'));
               // $generated_signature = hash_hmac('sha256', $request->orderId."|".$request->txnId, config('razorpay.razor_secret'));
                 $generated_signature = hash_hmac('sha256', $request->orderId."|".$request->txnId, $secret);
                if($generated_signature == $request->signature){
                $curl = curl_init();
                curl_setopt_array($curl, array(
                CURLOPT_URL => "https://api.razorpay.com/v1/orders/".$request->orderId."/payments",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,         
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_POSTFIELDS => array('orderId' => $request->orderId,'txnId' => $request->txnId,'paymentby' => 'razorPay','signature' => $request->signature),
                CURLOPT_HTTPHEADER => array(
                    //"Authorization: Basic cnpwX2xpdmVfNERHWlNGQ25vZFdYNXU6NVZoeXFkMTRkQWZJbmsxQU9UdDVYR3JG"
                   // "Authorization: Basic cnpwX2xpdmVfNFFNMTJFUWRLNVk1RGE6QmVTV0ZsN0kyVFFXYXlxNkRFbVJzUjll"
                   "Authorization: Basic cnpwX3Rlc3RfeUVpR3ZMYlNydmdpODY6TkwyRUQ3ZVFsYmNOSmJWRlB5SWprYldY"
                ),
                ));
                $response = curl_exec($curl);
                $newresponse = json_decode($response,true);
                    //$order = $api->order->fetch($request->orderId);
                    //$response = $api->payment->fetch($request->txnId)->capture(array('amount'=>$order->amount));
            $trdata['orderId'] = $request->orderId;
            $trdata['txnId'] = $request->txnId;
            $trdata['paymentBy'] = $request->paymentby;
            $trdata['userId'] = $request->user()->id;
            $trdata['amount'] = $newresponse['items'][0]['amount']/100;
            $trdata['status'] =  $newresponse['items'][0]['status'];
            $datatr['created_at'] = date('Y-m-d H:i:s');
            //Webhook::create($trdata);
                    if($newresponse['items'][0]['status'] == 'captured'){   
                        //$request->request->add(['orderId'=>$order->receipt]);
                      $datainseert = $newresponse['items'][0]['amount']/100;
                       $captured = $newresponse['items'][0]['captured'];
                      $method = $newresponse['items'][0]['method'];
                      $txnId = null;
                      $bankTxnId = null;
                      $txnDate = null;
                      $resultCode = null;
                    } else{
                        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                        return response()->json([
                            'success' => false,
                            'data'    => 'Something went wrong. Please try again.'
                        ], __(400));
                    }
                } else{
                    $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                    return response()->json([
                        'success' => false,
                        'data'    => 'Something went wrong . Please try again.'
                    ], __(400));
                }
            } 
            // return $request->orderId;              
             if($request->paymentby == 'paytm'){
                 $paytm_conf = Config::get('paytm');
                 $paytmParams = array();
                 $paytmParams["body"] = array(
                         "mid" => $paytm_conf['MID'],
                     "orderId" => $request->orderId
                 );
                $checksum = PaytmChecksum::generateSignature(json_encode($paytmParams["body"], JSON_UNESCAPED_SLASHES), $paytm_conf['AppKey']);
                $paytmParams["head"] = array(
                     "signature"    => $checksum
                 );
            //     /* prepare JSON string for request */
               $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);
            //     $url = "https://securegw.paytm.in/order/status";
            /* for Production */
                 $url = "https://securegw.paytm.in/v3/order/status";
                 $ch = curl_init($url);    
                 curl_setopt($ch, CURLOPT_POST, 1);
                 curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
                 curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
                 curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));  
                 $response = curl_exec($ch);
                 $json = json_decode($response, true);
            $trdata['orderId'] = $request->orderId;
            $trdata['txnId'] = $request->txnId;
            $trdata['paymentBy'] = $request->paymentby;
            $trdata['userId'] = $request->user()->id;
            $trdata['amount'] = $json['body']['txnAmount'];
            $trdata['status'] =  $json['body']['resultInfo']['resultStatus'];
            $datatr['created_at'] = date('Y-m-d H:i:s');
            //Webhook::create($trdata);
                 if($json['body']['resultInfo']['resultStatus'] == 'TXN_SUCCESS'){
                    $datainseert = $json['body']['txnAmount'];
                    $txnId = $json['body']['txnId'];
                    $bankTxnId = $json['body']['bankTxnId'];
                    $txnDate = $json['body']['txnDate'];
                    $resultCode = $json['body']['resultInfo']['resultCode'];
                    $captured = null;
                    $method = null;
                 }else{
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json([
                        'success' => false,
                        'data'    => 'Something went wrong . Please try again2.'
                    ], __(400));
                }
                         }
                         
            if(($newresponse['items'][0]['status'] == 'captured') || ($json['body']['resultInfo']['resultStatus'] == 'TXN_SUCCESS')){
            DB::beginTransaction();
            $paymentProcess = PaytmProcess::with('user')->whereorderid($request->orderId)->wherestatus('pending')->first();
            if(!empty($paymentProcess)){
                $newbal =0;
                $updatePayment = PaytmProcess::whereorderid($request->orderId)->update(['returnid' => $request->txnId , 'status'=>'success', 'txnId' => $txnId, 'bankTxnId' => $bankTxnId,  'transaction_by' => $request->paymentby,  'txnDate' => $txnDate, 'resultCode' => $resultCode, 'captured' => $captured, 'method' => $method]);
                if($updatePayment){
                $userid = $request->user()->id; 
                $paymentProcessamount = $paymentProcess->amount;
                if($paymentProcessamount == $datainseert){
                $userbal = UserBalance::where('user_id',$userid)->first();
                $newbal = $userbal->balance;
                $totalbal= $newbal + $datainseert;
                $transactions = 0;
                $transactions = DB::table('transactions')->where('transaction_id',$request->orderId)->count();
                if($transactions == "0"){
                $curttitme = Carbon::now();
                UserBalance::where('user_id',$userid)->update(['balance' => $totalbal, 'updated_at' => $curttitme]);
                //$transactionidsave = 'DM-'.rand(1000,99999).$userid;
                $transactionidsave = $request->orderId;
                            $datatr['transaction_id'] = $transactionidsave;
                            $datatr['type'] = 'Deposited Cash';
                            $datatr['transaction_by'] = $request->paymentby;
                            $datatr['paymentstatus'] = 'confirmed';
                            $datatr['challengeid'] = $transactionidsave;
                            $datatr['amount'] = $datainseert;
                            $datatr['addfund_amt'] = $datainseert;
                            $datatr['userid'] = $userid;
                            $datatr['created_at'] = date('Y-m-d H:i:s');
                            $datatr['total_available_amt'] = $totalbal+$userbal->winning+$userbal->bonus+$userbal->commission;
                            $datatr['bal_bonus_amt'] = $userbal->bonus;
                            $datatr['modify_transaction_id'] = $transactionidsave;
                            DB::table('transactions')->insert($datatr);
                            //notifications entry//
                            // $datanot['title'] = 'You add amount Rs.'.$datatr['amount'].'as balance';
                            // $datanot['userid'] = $userid;
                            // DB::table('notifications')->insert($datanot);
                            if($paymentProcess->offerid != '0'){
                                $getalloffer = DB::table('offers')->where('id', $paymentProcess->offerid)->first();
                                $offeramount = explode(',',$getalloffer->minamount);
                                $offerbonus = explode(',',$getalloffer->bonus);
                                
                                $igh=0;
                                if(in_array($paymentProcessamount,$offeramount)){
                                    $ussssserrbalnce = DB::table('userbalances')->where('user_id',$userid)->first();
                                    foreach($offeramount as $val){
                                        if($paymentProcessamount == $val){
                                            $useabbonus = $offerbonus[$igh];
                                        }
                                        $igh++;
                                    }
                                    $updated = date('Y-m-d H:i:s');
                                   $totbonus = $useabbonus + $ussssserrbalnce->bonus;
                                    $newresult =  DB::table('userbalances')->where('user_id',$userid)->update(['bonus' => $totbonus, 'updated_at' => $updated]);
                                    
                             $trdata1['transaction_id'] = $transactionidsave;
                             $trdata1['type'] = 'Offer Bonus';
                             $trdata1['transaction_by'] =  $request->paymentby;
                            $trdata1['paymentstatus'] = 'confirmed';
                            $trdata1['amount'] = $useabbonus;
                            $trdata1['bonus_amt'] = $useabbonus;
                            $trdata1['userid'] = $userid;
                            $trdata1['created_at'] = date('Y-m-d H:i:s');
                            $trdata1['total_available_amt'] = $useabbonus+$ussssserrbalnce->winning+$ussssserrbalnce->bonus+$ussssserrbalnce->commission;
                            $trdata1['bal_bonus_amt'] = $ussssserrbalnce->bonus + $useabbonus;
                            $trdata1['modify_transaction_id'] = $transactionidsave;
                            DB::table('transactions')->insert($trdata1);
                            $getinsertid = DB::table('transactions')->insertGetId($trdata1);
                            $data['transaction_id'] = $transactionidsave . '' . $getinsertid;
                            $data['modify_transaction_id'] = $transactionidsave . '' . $getinsertid;
                            DB::table('transactions')->where('id', $getinsertid)->update($data);
                                    //$usedoffer =array();
                                     $usedoffer['user_id'] = $userid;
                                     $usedoffer['offer_id'] = $paymentProcess->offerid;
                                     $usedoffer['amount'] = $useabbonus;
                                    DB::table('usedoffers')->insert($usedoffer);
                                    //$this->transactionentry($trdata1);
                                  }
                              }
                    Commissionjob::dispatch($userid); 
                        } 
                    DB::commit(); 
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3); 
                    return response()->json([
                        'success' => true,
                        'data'    => 'Successfully update your wallet.'
                    ], __(200));
                }
                else{
                    DB::rollBack();
                    $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                    return response()->json([
                        'success' => false,
                        'data'    => 'Something went wrong. Please try again.'
                    ], __(400));
                }
                }else{
                    DB::rollBack();
                    $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                    return response()->json([
                        'success' => false,
                        'data'    => 'Something went wrong. Please try again.'
                    ], __(400));
                }
            }
            else{
            DB::commit();  
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                    return response()->json([
                        'success' => true,
                        'data'    => 'Successfully update your wallet.'
                    ], __(200));
                }
        }

            
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Exception in successPayment method of BankController --- '.$e);
        }
    }
    
    public static function givebonusToUser($ifbonusget,$userid,$finduser,$type,$data,$referes=''){
        $variable1 = "givebonusToUser";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        date_default_timezone_set('Asia/Kolkata');
        $getdata=array();
        $amount = $data['bonus'];
        $transactionsdata=array();
        $transactionsdata['transaction_id'] = 'Bonus-'.rand(1000,9999);
        if($ifbonusget==1){
            $userid = $getdata['userid'] = $userid;
            $userdata = array();
            $datainseert=array();
            $findlastow=array();
            $notificationdata=array();
            $userdata = DB::table('userbalances')->where('user_id',$userid)->first();
            if(!empty($userdata)){
                $datainseert['user_id'] = $getdata['userid'];
                $datainseert['bonus'] = $userdata->bonus+$data['bonus'];
                DB::table('userbalances')->where('user_id',$userid)->update($datainseert);
            }
            $bal_bonus_amt=0;$bal_win_amt=0;$bal_fund_amt=0;$total_available_amt=0;
            $findlastow = DB::table('userbalances')->where('user_id',$userid)->first();
            if(!empty($findlastow)){
                $total_available_amt = $findlastow->balance+$findlastow->winning+$findlastow->bonus;
                $bal_fund_amt = $findlastow->balance;
                $bal_win_amt = $findlastow->winning;
                $bal_bonus_amt = $findlastow->bonus;
            }
            $transactionsdata['userid'] = $userid;
            if($type=='signup'){
                $transactionsdata['type'] = 'Signup Bonus';
                $getbonusu['signupbonus'] = 1;
                DB::table('registerusers')->where('id',$userid)->update($getbonusu);

            }else if($type == 'bankss'){
                $transactionsdata['type'] = 'Account Activation Bonus';
            }else if($type=='pan' || $type=='bank'){
                $transactionsdata['type'] = ucwords($type).' verification bonus';
            }else if($type=='facebook' || $type=='twitter' || $type=='instagram'){
                $transactionsdata['type'] = 'Share via '.ucwords($type).' Registration bonus';
            }else if($type=='referbonus' || $type=='refers'){
                if($finduser->refer_id!=0 && $referes==1){
                    $tnam=DB::table('registerusers')->where('id',$finduser->id)->select('team')->first();
                    if(!empty($tnam->team)){
                        $tnam1 = $tnam->team;
                    }else{
                        $tnam1 = '';
                    }
                    if($type == 'refers'){
                        $transactionsdata['type'] = $tnam1.' Refered Signup bonus';
                    }else{
                        $transactionsdata['type'] = $tnam1.' Refered Account Activation';
                    }
                    /* entry in refered table */
                    $bonus_refered['userid'] = $finduser->refer_id;
                    $bonus_refered['fromid'] = $finduser->id;
                    $bonus_refered['amount'] = $amount;
                    $bonus_refered['type'] = 'Signup Bonus';
                    $bonus_refered['txnid'] = $transactionsdata['transaction_id'];
                    DB::table('bonus_refered')->insert($bonus_refered);
                    $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                }
            }
            $transactioncon = 0;
            $transactionsdata['transaction_by'] = 'Sports Inning';
            $transactionsdata['amount'] = $amount;
            $transactionsdata['bonus_amt'] = $amount;
            $transactionsdata['paymentstatus'] = 'confirmed';
            $transactionsdata['bal_fund_amt'] = $bal_fund_amt;
            $transactionsdata['bal_win_amt'] = $bal_win_amt;
            $transactionsdata['bal_bonus_amt'] = $bal_bonus_amt;
            $transactionsdata['total_available_amt'] = $total_available_amt;
            $transactionsdata['created_at'] = date('Y-m-d H:i:s');
           $transactioncon =  DB::table('transactions')->where('transaction_id',$transactionsdata['transaction_id'])-count();
           if($transactioncon == "0"){ 
           DB::table('transactions')->insert($transactionsdata);
           }
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        }
    }
    public function transactionentry($trdata){
        $variable1 = "transactionentry";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        if(!empty($trdata)){
            /* find for total balance now */
            $bal_bonus_amt=0;$bal_win_amt=0;$bal_fund_amt=0;$total_available_amt=0;
             $findlastow = UserBalance::where('user_id',$trdata['userid'])->first();
             if(!empty($findlastow)){
                $total_available_amt = $findlastow->balance+$findlastow->winning+$findlastow->bonus;
                $bal_fund_amt = $findlastow->balance;
                $bal_win_amt = $findlastow->winning;
                 $bal_bonus_amt = $findlastow->bonus;
             }
            $trdata['transaction_id'];
            $trdata['type'];
            $trdata['userid'];
            $trdata['amount'];
            $trdata['bonus_amt'];
            $trdata['created_at'];
            /* entry in transactions  table now with full array details */
            $trdata['paymentstatus'] = 'confirmed';
            $trdata['bal_fund_amt'] = $bal_fund_amt;
            $trdata['bal_win_amt'] = $bal_win_amt;
            $trdata['bal_bonus_amt'] = $bal_bonus_amt;
            $trdata['total_available_amt'] = $total_available_amt;
            $transactioncon = 0;
            $transactioncon = DB::table('transactions')->where('transaction_id',$trdata['transaction_id'])->count();
            if($transactioncon == "0"){
            DB::table('transactions')->insert($trdata);
            }
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        }
    }
    public function panRequest(Request $request)
    {
        
        $pancard = '';
        try {
            $variable1 = "panRequest";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $validator = Validator::make($request->all(), [
                'panName' => 'required',
                'dob' => 'required|date',
                'panNumber' => 'required|max:10|min:10',
                'panFile' => 'required|mimes:jpg,jpeg,png,pdf|max:810200*100'
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            date_default_timezone_set('Asia/Kolkata');  
            $userid = auth()->user()->id;
            $path = $request->file('panFile')->store('pans', 's3');
            $path = $request->file('panFile')->store('pans', 'public');
            Storage::disk('s3')->setVisibility($path, 'public');
            $pancard = Pancard::where('pan_number',$request->panNumber)->get();
            $pancard1 = $pancard->where('userid',$userid)->where('status',2)->first();
            if(!empty($pancard1) && isset($pancard1)){
                Pancard::where('pan_number',$request->panNumber)->where('userid',$userid)->delete();
            }
            if(count($pancard)>0){
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json([
                    'success' => false,
                    'status' => 3,
                    'data'    => 'The PAN number already exists.'
                ], __(200));
            }
            $path = $request->file('panFile')->store('pans', 's3');
            $path = $request->file('panFile')->store('pans', 'public');
            Storage::disk('s3')->setVisibility($path, 'public');
            //$path = Storage::disk('s3')->put('pans/'.$userid, $request->file('panFile'), 'public');

                DB::beginTransaction();
                User::where('id',auth()->user()->id)->update(['pan_verify' => 0]);
                
                Pancard::updateOrInsert(
                    [
                        'userid'=>$userid                        
                    ],            
                    [
                        'pan_name'=>$request->panName,
                        'pan_number'=>$request->panNumber,
                        'pan_dob'=>$request->dob,
                        'image'=>$path,
                        'status' => 0,
                        'created' =>date('Y-m-d H:i:s'),
                        'modified' =>date('Y-m-d H:i:s')
                    ]
                    );    
                
                DB::commit();
                $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                return response()->json([
                    'success' => true,
                    'data'    => 'Your pan card request has been successfully submitted.'
                ], __(200));
            
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Exception in panRequest method of BankController --- '.$e);
        }
    }
    public function bankRequest(Request $request)
    {
        try {
            $variable1 = "bankRequest";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $validator = Validator::make($request->all(), [
                'accno' => 'required',
                'accountholder' => 'required',
                'ifsc' => 'required|min:11',
                'bankname' => 'required',
                'bankbranch' => 'required',
                'state' => 'required',
                'upiId' => 'required',
                'upiNo' => 'required',
                'bankFile' => 'required|image|mimes:jpg,jpeg,png,pdf|max:810200*100'
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            // $bankImage = $request->file('bankFile');
            // $imageName= auth()->user()->id.'_'.time().'.'.$bankImage->getClientOriginalExtension();
            // if(Storage::disk('s3')->putFileAs('banks', $bankImage,  $imageName)){
            date_default_timezone_set('Asia/Kolkata');
            $path = $request->file('bankFile')->store('banks', 's3');
            $path = $request->file('bankFile')->store('banks', 'public');
            Storage::disk('s3')->setVisibility($path, 'public');
                DB::beginTransaction();
                User::where('id',auth()->user()->id)->update(['bank_verify' => 0]);
                Bank::updateOrInsert(
                    [
                        'userid'=>auth()->user()->id                        
                    ],
                    [
                        'accountholder'=> $request->accountholder,
                        'accno'=>$request->accno,
                        'ifsc'=>$request->ifsc,
                        'bankname'=>$request->bankname,
                        'bankbranch'=>$request->bankbranch,
                        'state'=>$request->state,
                        'upiId'=>$request->upiId,
                        'upiNo'=>$request->upiNo,
                        'image'=>$path,
                        'status' => 0,
                        'created' =>date('Y-m-d H:i:s'),
                        'modified' =>date('Y-m-d H:i:s')
                    ]
                );
                DB::commit();
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json([
                    'success' => true,
                    'data'    => 'Your bank account request has been successfully submitted.'
                ], __(200));
                
            //}
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Exception in panRequest method of BankController --- '.$e);
        }
    }

    public function netellerRequest(Request $request)
    {
        try {
            $variable1 = "netellerRequest";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $validator = Validator::make($request->all(), [
                'txn_amount' => 'required',
                'txn_id' => 'required|digits_between:10,20',
                'slip' => 'required|image|mimes:jpg,jpeg,png,pdf|max:810200*100',
                'txn_date' => 'required',
                'net_email' => 'required',
                'offerId' => 'sometimes',
            ]);   
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            if ($request->txn_amount>200000) { 
                $Json = array('status' => false,
                'message' => 'This Transaction Amount should not be greater than 200000');
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
            return response()->json($Json); 
            }
            if (isset($request->txn_id)) { 
                $transaction = Netellers::where('txn_id', $request->txn_id)->where('status', '!=', 1)->where('userid', auth()->user()->id)->first();
                if (!empty($transaction)) {
                    $Json = array('status' => false,
                    'message' => 'This transaction is already exist, Please try again');
                    $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json); 
                }
            }
            $path = $request->file('slip')->store('neteller', 's3');
            $path = $request->file('slip')->store('neteller', 'public');
            Storage::disk('s3')->setVisibility($path, 'public');
                DB::beginTransaction();
                User::where('id',auth()->user()->id)->update(['neteller_verify' => 0]);
                date_default_timezone_set('Asia/Kolkata');
                Netellers::updateOrInsert(
                    [
                        'userid'=>auth()->user()->id,
                        'usermobile'=>auth()->user()->mobile, 
                        'useremail'=>auth()->user()->email,                       
                    ],
                    [
                        'txn_amount'=> $request->txn_amount,
                        'currency'=> 'INR',
                        'txn_id'=>$request->txn_id,
                        'slip'=>$path,
                        'status' => 0,
                        'txn_date'=>$request->txn_date,
                        'net_email'=>$request->net_email,
                        'offerId'=>$request->offerId,
                        'created_at' =>date('Y-m-d H:i:s'),
                        'updated_at' =>date('Y-m-d H:i:s'),
                    ]
                );
                DB::commit();
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json([
                    'success' => true,
                    'data'    => 'Your Netteler request has been successfully submitted.'
                ], __(200));
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Exception in Neteller Request method of BankController --- '.$e);
        }
    }




    public function getUsableFund(Request $request)
    {
        $variable1 = "getUsableFund";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'challengeid' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $challengeid = $request->get('challengeid');
        $userid = auth()->user()->id;
        /* to find the challenge details */
        $findchallengedetails = Matchchallenges::where('id', $challengeid)->select('bonus_type', 'matchchallenges.entryfee', 'matchchallenges.maximum_user', 'matchchallenges.matchkey', 'matchchallenges.is_private', 'matchchallenges.is_bonus', 'matchchallenges.multientry_limit', 'matchchallenges.bonus_percentage', 'matchchallenges.se', 'matchchallenges.sebonus', 'matchchallenges.seteam')->first();
        $findexistornot = JoinedLeauge::where('userid', $userid)->where('challengeid', $challengeid)->select('teamid')->get();
        if (!empty($findchallengedetails)) {
            $Json['entryfee'] = $entryfee = $findchallengedetails->entryfee;
            $maximumuser = $findchallengedetails->maximum_user;
            /* to get the balance details */
            $findwalletamount = DB::table('userbalances')->where('user_id', $userid)->first();
            if (!empty($findwalletamount)) {
                $findbonus = $findwalletamount->bonus;
                $findbal = $findwalletamount->balance;
                $findwining = $findwalletamount->winning;
                $commission = $findwalletamount->commission;
                $findtotalbalance = $findwalletamount->balance + $findwalletamount->winning + $findwalletamount->commission;
                /* calculate wining amount and balance amount */
                $findusablebalance = $findwalletamount->balance + $findwalletamount->winning + $findwalletamount->commission;
            } else {
                $findbonus = 0;
                $findbal = 0;
                $findwining = 0;
                $findtotalbalance = 0;
                /* calculate wining amount and balance amount */
                $findusablebalance = 0;
            }
            $findbonusamount = 0;
            if ($findbonus != 0) {
                $bbbb = $findchallengedetails->multientry_limit;
                $vvv = count($findexistornot);
                if (!empty($bbbb)) {
                    $ffghf = $bbbb;
                } else {
                    $ffghf = '';
                }
                $dfgh = 0;
                $myperagggg = $findchallengedetails->bonus_percentage;
                if ($findchallengedetails->se == 1) {
                    $Mycoo = $vvv + 1;
                    if ($Mycoo == $findchallengedetails->seteam && $Mycoo <= $bbbb) {
                        $dfgh = 1;
                        $myperagggg = $findchallengedetails->bonus_percentage + $findchallengedetails->sebonus;
                    } elseif ($Mycoo == $findchallengedetails->seteam) {
                        $dfgh = 1;
                        $myperagggg = $findchallengedetails->sebonus;
                    }
                }
                if (!empty($ffghf)) {
                    if ($vvv < $ffghf) {
                        if ($findchallengedetails->is_bonus == 1) {
                            $getbonuspercentage = $myperagggg;
                            if ($getbonuspercentage) {
                                if ($findchallengedetails->bonus_type == 'Amount') {
                                    $findbonusamount = $getbonuspercentage;

                                } else {
                                    $findbonusamount = ($getbonuspercentage / 100) * $entryfee;

                                }
                            }
                        }
                    } else {
                        if ($dfgh == 1) {
                            if ($findchallengedetails->is_bonus == 1) {
                                $getbonuspercentage = $myperagggg;

                                if ($getbonuspercentage) {
                                    if ($findchallengedetails->bonus_type == 'Amount') {
                                        $findbonusamount = $getbonuspercentage;

                                    } else {
                                        $findbonusamount = ($getbonuspercentage / 100) * $entryfee;

                                    }
                                }
                            }
                        }
                    }
                } else {
                    $getbonuspercentage = $myperagggg;
                    if ($getbonuspercentage) {
                        if ($findchallengedetails->bonus_type == 'Amount') {
                            $findbonusamount = $getbonuspercentage;

                        } else {
                            $findbonusamount = ($getbonuspercentage / 100) * $entryfee;

                        }
                    }
                }
                $usedbonus = 0;
                if ($findbonus >= $findbonusamount) {
                    $findusablebalance += $findbonusamount;
                } else {
                    $findusablebalance += $findbonus;
                }
            }
            $Json['usablebalance'] = round($findusablebalance, 2);
            $Json['usertotalbalance'] = round($findtotalbalance, 2);
            $Json['bonusused'] = $findbonusamount;
            $Json['bonusAvailableInWallet'] = $findbonus;
        } else {
            $Json['status'] = 'Invalid details';
        }
        $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }
    public function seePanDetails(Request $request)
    {
        $variable1 = "seePanDetails";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $id = $request->user()->id;
        $JSON = array();
        $pancarddetails = Pancard::whereuserid($request->user()->id)->first();
        $userpan = User::whereid($id)->first();
        if (!empty($pancarddetails)) {
            $storage = Storage::disk('s3');
            $JSON[0]['panname'] = strtoupper($pancarddetails->pan_name);
            $JSON[0]['pannumber'] = strtoupper($pancarddetails->pan_number);
            $JSON[0]['pandob'] = Carbon::parse($pancarddetails->pan_dob)->format('d M ,Y');
            $JSON[0]['comment'] = $pancarddetails->comment;
            $JSON[0]['panstatus'] = $userpan->pan_verify;
            $exists = $storage->exists($pancarddetails->image);
             if($exists == true){  
                $JSON[0]['image'] = 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com/'.$pancarddetails->image;
                 $ext = pathinfo($JSON[0]['image'], PATHINFO_EXTENSION);
                 if($ext != ''){
                    if ($ext == 'pdf') {
                        $ext = 'pdf';
                    } else{
                       $ext  = 'image';
                    }
                }
            
            }else{
                $ext  = '';
                $JSON[0]['image'] = '';
            }
            $JSON[0]['imagetype'] = $ext;
            $JSON[0]['status'] = 1;
        } else {
            $JSON[0]['status'] = 0;
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($JSON);
    }
    public function seeBankDetails(Request $request)
    {
        $variable1 = "seeBankDetails";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $id = $request->user()->id;
        $JSON = array();
        $pancarddetails = Bank::whereuserid($id)->first();
        $userpan = User::whereid($id)->first();
        if (!empty($pancarddetails)) {
            $storage = Storage::disk('s3');
            $JSON[0]['accno'] = $pancarddetails->accno;
            $JSON[0]['ifsc'] = strtoupper($pancarddetails->ifsc);
            $JSON[0]['bankname'] = strtoupper($pancarddetails->bankname);
            $JSON[0]['bankbranch'] = strtoupper($pancarddetails->bankbranch);
            $JSON[0]['state'] = strtoupper($pancarddetails->state);
            $JSON[0]['accountholder'] = strtoupper($pancarddetails->accountholder);
            $JSON[0]['comment'] = $pancarddetails->comment;
            $JSON[0]['upiId'] = $pancarddetails->upiId;
            $JSON[0]['upiNo'] = $pancarddetails->upiNo;
            $JSON[0]['bankstatus'] = $userpan->bank_verify;
            $exists = $storage->exists($pancarddetails->image);
            if($exists == true){
               $JSON[0]['image'] = 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com/'.$pancarddetails->image;
                $ext = pathinfo($JSON[0]['image'], PATHINFO_EXTENSION);
                if($ext != ''){
                    if ($ext == 'pdf') {
                        $ext = 'pdf';
                    } else{
                       $ext  = 'image';
                    }
                }
            
            }else{ 
                $ext = '';
                $JSON[0]['image'] = '';
            }
            $JSON[0]['imagetype'] = $ext;
            $JSON[0]['status'] = 1;
        } else {
            $JSON[0]['status'] = 0;
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($JSON);  
    }  
    function getCashBack(Request $request)
    { 
        $variable1 = "getCashBack";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $current = Carbon::now()->format('Y-m-d');
        $notify = Deposit::where('start_date', '<=', $current)
        ->where('expire_date', '>=', $current)->orderBY('id', 'DESC')->get();
        $i = 0;
        $data = array();
        if ($notify->count()>0) {  
            foreach ($notify as $val) {
                $data[$i]['id'] = $val->id;
                $data[$i]['deposit'] = $val->deposit;
                $data[$i]['cashback'] = $val->cashback;
                $data[$i]['month'] = $val->month;
                $data[$i]['start_date'] = date('d M Y', strtotime($val->start_date));
                $data[$i]['expire_date'] = date('d M Y', strtotime($val->expire_date));
                $i++;
            }
            $Json = array('status' => '1',
            'data' => $data);
        }
        else{
            $Json = array('status' => 0,
            'message' => 'No Record Found');
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);   
    }



    /*
     * Helper functions: also available in APiController
     */
    public function generateorderApp($amount, $currency)
    {
        $variable1 = "generateorderApp";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        require_once("./razorpay/razorpay-php/Razorpay.php");
        require_once("./razorpay/config.php");
        $api = new Api($keyId, $keySecret);
        $orderData = [
            'receipt' => 3456,
            'amount' => $amount * 100,
            'currency' => $currency,
            'payment_capture' => 1
        ];
        $razorpayOrder = $api->order->create($orderData);
        $razorpayOrderId = $razorpayOrder['id'];
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return $razorpayOrderId;
    }    

    /*
    *Paytm initiate start here
    */
    public function initiate(Request $request)
    {
        $variable1 = "initiate";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(),[
            'amount' => 'required|max:300',
            'orderId' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $paytm_conf = Config::get('paytm');
        $clientid = $request->user()->id;
        $value = $request->get('amount');
        $paytmParams = array();
        $paytmParams["body"] = array(
            "requestType"   => $paytm_conf['RequestType'],
            "mid"           => $paytm_conf['MID'],
            "websiteName"   => $paytm_conf['WebsiteName'],
            "orderId"       => $request->orderId,
            "callbackUrl"   => 'https://securegw.paytm.in/theia/paytmCallback?ORDER_ID='.$request->orderId,
            "txnAmount"     => array(
            "value"     => $value,
            "currency"  => $paytm_conf['Currency'],
            ),
            "userInfo"      => array(
                "custId"    => "SI-CUST_".$clientid,                
            ),
        );  
        $checksum = PaytmChecksum::generateSignature(json_encode($paytmParams["body"], JSON_UNESCAPED_SLASHES), $paytm_conf['AppKey']); 
        $paytmParams["head"] = array(
            "signature" => $checksum,
            "clientId" => $clientid,
            "orderId" => $request->orderId,
        );

        $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);

        /* for Staging */
          // $url = "https://securegw-stage.paytm.in/theia/api/v1/initiateTransaction?mid=".$paytm_conf['MID']."&orderId=".$request->orderId;

        /* for Production */
         $url = "https://securegw.paytm.in/theia/api/v1/initiateTransaction?mid=".$paytm_conf['MID']."&orderId=".$request->orderId;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json")); 
        $response = curl_exec($ch);
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json(json_decode($response,1));
    }

    // All Transaction
    function allTransaction()
    { 
        $variable1 = "allTransaction";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $userid = $request->user()->id;
        $transaction = Paymentprocess::where('userid', $userid)->orderBY('id', 'DESC')->get();
        $Json = array();
        $i = 0;
        if (!empty($transaction)) {
            foreach ($transaction as $key => $val) {
                $Json[$key]['id'] = $val->id;
                $Json[$key]['paymentmethod'] = $val->paymentmethod;
                $Json[$key]['amount'] = $val->amount;
                $Json[$key]['orderid'] = $val->orderid;
                $Json[$key]['returnid'] = $val->returnid;
                $Json[$key]['status'] = $val->status;
                $Json[$key]['offerid'] = $val->offerid;
                $Json[$key]['created_at'] = date('d M Y', strtotime($val->created_at));
            }   
            
        }else{
            $Json[$i]['status'] = 0;
            $Json[$i]['Message'] = 'Data Not Found';
            }
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }

    // Total Commission
    public static  function totalCommission($userid)
    { 
        $variable1 = "totalCommission";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $totalcms = 0;
        $totalCommission = UserBalance::where('user_id', $userid)->first();
            if(!empty($totalCommission)){
                $totalcms = round($totalCommission->commission,2);
            }
            $result = array([
                    'totalCommission' => $totalcms
                        ]);
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
        return $result;
    }

    
    //Levelwise Commission
    public static  function fstlevelcms($userid)
    {   $variable1 = "fstlevelcms";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $sumoffstlvlcommission = 0;
        $sumoffstlvlcontestprofit = 0;
        $fstlvlwisecms = 0;
        $secndlvlcommission = Userstat::where('userid',$userid)->first();
        $sumoffstlvlcommission = $secndlvlcommission->fstlvlcomm;
        $sumoffstlvlcontestprofit = $secndlvlcommission->fstlvlcnf;
        return $fstlvlwisecms = round($sumoffstlvlcommission + $sumoffstlvlcontestprofit,2);
          
            //first Level Commisson 70066
        // $fstlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
        //                         ->where('userid',$userid)->where('type','Affiliate Commission From  First level')
        //                         ->groupBy('userid')
        //                         ->first();
        //     if(!empty($fstlvlcommission)){
        //     $sumoffstlvlcommission = $fstlvlcommission->commission;
        //     }
        //     $fstlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
        //                         ->where('userid',$userid)->where('type','Contest Profit From  First level')
        //                         ->groupBy('userid')
        //                         ->first();
        //     if(!empty($fstlvlconstprofit)){
        //     $sumoffstlvlcontestprofit = $fstlvlconstprofit->constprofit;
        //     }
        //     $variable3 = Carbon::now();
        //     Log::info('API END Time:- '. $variable3);
        //    return $fstlvlwisecms = round($sumoffstlvlcommission + $sumoffstlvlcontestprofit,2);
          
    }

    public static function scndlevelcms($userid){
        $variable1 = "scndlevelcms";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $sumofscndlvlcommission = 0;
        $sumofscndlvlcontestprofit =0;
        $secndlvlconstprofit=0;
        $secndlvlwisecms = 0;
        $secndlvlcommission = Userstat::where('userid',$userid)->first();
        $sumofscndlvlcommission = $secndlvlcommission->scndlvlcomm;
        $sumofscndlvlcontestprofit = $secndlvlcommission->scndlvlcnf;
        return $secndlvlwisecms = round($sumofscndlvlcommission + $sumofscndlvlcontestprofit,2);
        //   // second level wise commission
            //   $secndlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
            //                       ->where('userid',$userid)->where('type','Affiliate Commission From  Second level')
            //                       ->groupBy('userid')
            //                       ->first();
            //   if(!empty($secndlvlcommission)){
            //   $sumofscndlvlcommission = $secndlvlcommission->commission;
            //   }
            //    $secndlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
            //                       ->where('userid',$userid)->where('type','Contest Profit From  Second level')
            //                       ->groupBy('userid')
            //                       ->first();
            //   if(!empty($secndlvlconstprofit)){
            //   $sumofscndlvlcontestprofit = $secndlvlconstprofit->constprofit;
            //   }
            //   $variable3 = Carbon::now();
            // Log::info('API END Time:- '. $variable3);
            //  return $secndlvlwisecms = round($sumofscndlvlcommission + $sumofscndlvlcontestprofit,2);
    }

     public static function thirdlevelcms($userid){
        $variable1 = "thirdlevelcms";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $sumofthrdlvlcommission = 0;
        $sumofthrdlvlcontestprofit =0;
        $thrdlvlwisecms =0;
         $thrdlvlcommission = Userstat::where('userid',$userid)->first();
         $sumofthrdlvlcommission = $thrdlvlcommission->thrdlvlcomm;
         $sumofthrdlvlcontestprofit = $thrdlvlcommission->thrdlvlcnf;
         return $thrdlvlwisecms = round($sumofthrdlvlcommission + $sumofthrdlvlcontestprofit,2);
         
            //  $thrdlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
            //                      ->where('userid',$userid)->where('type','Affiliate Commission From  Third level')
            //                      ->groupBy('userid')
            //                      ->first();
            //  if(!empty($thrdlvlcommission)){
            //  $sumofthrdlvlcommission = $thrdlvlcommission->commission;
            //  }
            //  $thrdlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
            //                      ->where('userid',$userid)->where('type','Contest Profit From  Third level')
            //                      ->groupBy('userid')
            //                      ->first();
            //  if(!empty($thrdlvlconstprofit)){
            //  $sumofthrdlvlcontestprofit = $thrdlvlconstprofit->constprofit;
            //  }
            //  $variable3 = Carbon::now();
            //  Log::info('API END Time:- '. $variable3);
            // return $thrdlvlwisecms = round($sumofthrdlvlcommission + $sumofthrdlvlcontestprofit,2);
    }

     //Today Commission
     public static  function fstlevelcmstoday($userid)
    {   $variable1 = "fstlevelcmstoday";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $todaydate = date('Y-m-d');
        $sumoffstlvlcommission = 0;
        $sumoffstlvlcontestprofit = 0;
        $fstlvlwisecms = 0;
            //first Level Commisson 
        $fstlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
                                ->where('userid',$userid)
                                ->where('type','Affiliate Commission From  First level')
                                ->where('created_at', $todaydate)
                                ->groupBy('userid')
                                ->first();
            if(!empty($fstlvlcommission)){
            $sumoffstlvlcommission = $fstlvlcommission->commission;
            }
            $fstlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
                                ->where('userid',$userid)
                                ->where('type','Contest Profit From  First level')
                                ->where('created_at', $todaydate)
                                ->groupBy('userid')
                                ->first();
            if(!empty($fstlvlconstprofit)){
            $sumoffstlvlcontestprofit = $fstlvlconstprofit->constprofit;
            }
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
           return $fstlvlwisecms = round($sumoffstlvlcommission + $sumoffstlvlcontestprofit,2);
    }
    // today Second Level

    public static function scndlevelcmstoday($userid){
        $variable1 = "scndlevelcmstoday";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $todaydate = date('Y-m-d');
        $sumofscndlvlcommission = 0;
        $sumofscndlvlcontestprofit =0;
        $secndlvlconstprofit=0;
        $secndlvlwisecms = 0;
          // second level wise commission
              $secndlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
                                  ->where('userid',$userid)->where('type','Affiliate Commission From  Second level')
                                  ->where('created_at', $todaydate)
                                  ->groupBy('userid')
                                  ->first();
              if(!empty($secndlvlcommission)){
              $sumofscndlvlcommission = $secndlvlcommission->commission;
              }
               $secndlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
                                  ->where('userid',$userid)->where('type','Contest Profit From  Second level')
                                  ->where('created_at', $todaydate)
                                  ->groupBy('userid')
                                  ->first();
              if(!empty($secndlvlconstprofit)){
              $sumofscndlvlcontestprofit = $secndlvlconstprofit->constprofit;
              }
              $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
              return $secndlvlwisecms = round($sumofscndlvlcommission + $sumofscndlvlcontestprofit,2);
    }
    //Today Third Level
    public static function thirdlevelcmstoday($userid){
        $variable1 = "thirdlevelcmstoday";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $todaydate = date('Y-m-d');
        $referid = '';
        $sumofthrdlvlcommission = 0;
        $sumofthrdlvlcontestprofit =0;
        $thrdlvlwisecms =0;
             $thrdlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
                                 ->where('userid',$userid)->where('type','Affiliate Commission From  Third level')
                                 ->where('created_at', $todaydate)
                                 ->groupBy('userid')
                                 ->first();
             if(!empty($thrdlvlcommission)){
             $sumofthrdlvlcommission = $thrdlvlcommission->commission;
             }
             $thrdlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
                                 ->where('userid',$userid)->where('type','Contest Profit From  Third level')
                                 ->where('created_at', $todaydate)
                                 ->groupBy('userid')
                                 ->first();
             if(!empty($thrdlvlconstprofit)){
             $sumofthrdlvlcontestprofit = $thrdlvlconstprofit->constprofit;
             }
             $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return $thrdlvlwisecms = round($sumofthrdlvlcommission + $sumofthrdlvlcontestprofit,2);
    }

    // Last Week First level

    public static  function fstlevelcmsweek($userid)
    {   $variable1 = "fstlevelcmsweek";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $previous_week = strtotime("-1 week +1 day");
        $start_week = strtotime("last sunday midnight",$previous_week);
        $end_week = strtotime("next saturday",$start_week);
        $start_week = date("Y-m-d",$start_week);
        $end_week = date("Y-m-d",$end_week);
        $sumoffstlvlcommission = 0;
        $sumoffstlvlcontestprofit = 0;
        $fstlvlwisecms = 0;
            //first Level Commisson 
        $fstlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
                                ->where('userid',$userid)
                                ->where('type','Affiliate Commission From  First level')
                                ->whereBetween('created_at', [$start_week, $end_week])
                                ->groupBy('userid')
                                ->first();
            if(!empty($fstlvlcommission)){
            $sumoffstlvlcommission = $fstlvlcommission->commission;
            }
            $fstlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
                                ->where('userid',$userid)
                                ->where('type','Contest Profit From  First level')
                                ->whereBetween('created_at', [$start_week, $end_week])
                                ->groupBy('userid')
                                ->first();
            if(!empty($fstlvlconstprofit)){
            $sumoffstlvlcontestprofit = $fstlvlconstprofit->constprofit;
            }
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
           return $fstlvlwisecms = round($sumoffstlvlcommission + $sumoffstlvlcontestprofit,2);
    }
    // Last Week Second Level
    public static function scndlevelcmsweek($userid){
        $variable1 = "scndlevelcmsweek";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $previous_week = strtotime("-1 week +1 day");
        $start_week = strtotime("last sunday midnight",$previous_week);
        $end_week = strtotime("next saturday",$start_week);
        $start_week = date("Y-m-d",$start_week);
        $end_week = date("Y-m-d",$end_week);
        $referid = '';
        $sumofscndlvlcommission = 0;
        $sumofscndlvlcontestprofit =0;
        $secndlvlconstprofit=0;
        $secndlvlwisecms = 0;
              $secndlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
                                  ->where('userid',$userid)->where('type','Affiliate Commission From  Second level')
                                  ->whereBetween('created_at', [$start_week, $end_week])
                                  ->groupBy('userid')
                                  ->first();
              if(!empty($secndlvlcommission)){
              $sumofscndlvlcommission = $secndlvlcommission->commission;
              }
               $secndlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
                                  ->where('userid',$userid)->where('type','Contest Profit From  Second level')
                                  ->whereBetween('created_at', [$start_week, $end_week])
                                  ->groupBy('userid')
                                  ->first();
              if(!empty($secndlvlconstprofit)){
              $sumofscndlvlcontestprofit = $secndlvlconstprofit->constprofit;
              }
              $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
              return $secndlvlwisecms = round($sumofscndlvlcommission + $sumofscndlvlcontestprofit,2);
    }

    //Last Week Third Level
    public static function thirdlevelcmsweek($userid){
        $variable1 = "thirdlevelcmsweek";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $previous_week = strtotime("-1 week +1 day");
        $start_week = strtotime("last sunday midnight",$previous_week);
        $end_week = strtotime("next saturday",$start_week);
        $start_week = date("Y-m-d",$start_week);
        $end_week = date("Y-m-d",$end_week);
        $referid = '';
        $sumofthrdlvlcommission = 0;
        $sumofthrdlvlcontestprofit =0;
        $thrdlvlwisecms =0;
         // Third level wise commission
             $thrdlvlcommission = Transaction::select(DB::raw("SUM(get_commission) as commission"))
                                 ->where('userid',$userid)->where('type','Affiliate Commission From  Third level')
                                 ->whereBetween('created_at', [$start_week, $end_week])
                                 ->groupBy('userid')
                                 ->first();
             if(!empty($thrdlvlcommission)){
             $sumofthrdlvlcommission = $thrdlvlcommission->commission;
             }
             $thrdlvlconstprofit = Transaction::select(DB::raw("SUM(contest_profit) as constprofit"))
                                 ->where('userid',$userid)->where('type','Contest Profit From  Third level')
                                 ->whereBetween('created_at', [$start_week, $end_week])
                                 ->groupBy('userid')
                                 ->first();
             if(!empty($thrdlvlconstprofit)){
             $sumofthrdlvlcontestprofit = $thrdlvlconstprofit->constprofit;
             }
             $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return $thrdlvlwisecms = round($sumofthrdlvlcommission + $sumofthrdlvlcontestprofit,2);
    }

    // my referal
    
    // Direct Referral  
    public static function myReferral($userid)
    { 
        $variable1 = "myReferral";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $activerefral1 = 0;
        $inactiverefral1 = 0;
        $totallev1referal = '';
        $totallev2referal = '';
        $activerefral2 = 0;
        $inactiverefral2 = 0;
        $totallev3referal = '';
        $activerefral3 = 0;
        $inactiverefral3 = 0;
        $userid = $request->user()->id;
        // $totallev1referal = User::where('refer_id',$userid)->pluck('id');
        // //level1
        // if(!empty($totallev1referal)){
        //     $activerefral1 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
        //                     ->whereIn('userid', $totallev1referal)
        //                     ->where('status','success')
        //                     ->where('amount','>=', 100)
        //                     ->distinct()
        //                     ->count('userid');
        //     $inactiverefral1 = User::where('refer_id', $userid)
        //     ->count() - $activerefral1;

        // //level2
        // $totallev2referal = User::where('refer_id',$totallev1referal)->pluck('id');
        // if(!empty($totallev2referal)){
        //     $activerefral2 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
        //                     ->whereIn('userid', $totallev2referal)
        //                     ->where('status','success')
        //                     ->where('amount','>=', 100)
        //                     ->distinct()
        //                     ->count('userid');
        //     $inactiverefral2 = User::where('refer_id', $totallev1referal)
        //     ->count() - $activerefral2;
        
        // //level 3
        // $totallev3referal = User::where('refer_id',$totallev2referal)->pluck('id');
        // if(!empty($totallev2referal)){
        //     $activerefral3 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
        //                     ->whereIn('userid', $totallev3referal)
        //                     ->where('status','success')
        //                     ->where('amount','>=', 100)
        //                     ->distinct()
        //                     ->count('userid');
        //     $inactiverefral3 = User::where('refer_id', $totallev2referal)
        //                          ->count() - $activerefral2;
       
        // $result = array(['myactvrefral' => $activerefral1 + $activerefral2 + $activerefral3,
        //                     'myinactvrefral' => $inactiverefral1 + $inactiverefral2 + $inactiverefral3,
        //                 ]);
        //             }}}
        //             $variable3 = Carbon::now();
        //     Log::info('API END Time:- '. $variable3);
        // return $result;
        $totalrefrral = Userstat::where('userid',$userid)->first();
        $totalfstref = $totalrefrral->totalfstref;
        $totalscndlvlref = $totalrefrral->totalscndlvlref;
        $totalthrdlvlref = $totalrefrral->totalthrdlvlref;
      return  $result = array(['myinactvrefral' => $totalfstref -  $totalrefrral->drtrefac
        + $totalscndlvlref - $totalrefrral->scndlvlacref + $totalthrdlvlref - $totalrefrral->thrdlvlacref,
        'myactvrefral' => $totalrefrral->drtrefac + $totalrefrral->scndlvlacref + $totalrefrral->thrdlvlacref,
                         ]);
    }
    // Levelwise Referral Count
    // first level count
    public static function myReferralfirstlevel($userid)
    {  
        $variable1 = "myReferralfirstlevel";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $activerefral1 = 0;
        $inactiverefral1 = 0;
        $totallev1referal = '';
        
//         $totallev1referal = User::where('refer_id',$userid)->pluck('id');
//         //level1
//         if(!empty($totallev1referal)){
//             $activerefral1 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//                             ->whereIn('userid', $totallev1referal)
//                             ->where('status','success')
//                             ->where('amount','>=', 100)
//                             ->distinct()
//                             ->count('userid');
//             $inactiverefral1 = User::where('refer_id', $userid)
//             ->count() - $activerefral1;
//         }
//         $result = array([
//             'firstlevelactivereferal' => $activerefral1,
//             'firstlevelinactivereferal' => $inactiverefral1
//                 ]);
//                 $variable3 = Carbon::now();
//                 Log::info('API END Time:- '. $variable3);
// return $result;
     $totalrefrral = Userstat::where('userid',$userid)->first();
    return $result = array([
                    'firstlevelactivereferal' => $totalrefrral->drtrefac,
                    'firstlevelinactivereferal' => $totalrefrral->totalfstref-$totalrefrral->drtrefac
                        ]);
    }

    //second Level
    public static function myReferralsecondlevel($userid)
    {
        $variable1 = "myReferralsecondlevel";
        $variable2 = Carbon::now();
        $userid = $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $activerefral2 = 0;
        $inactiverefral2 = 0;
        $totallev1referal = '';
        $totallev2referal = '';
        // $totallev1referal = User::where('refer_id',$userid)->pluck('id');
        // if(!empty($totallev1referal)){
        // $totallev2referal = User::whereIn('refer_id',$totallev1referal)->pluck('id');
        // }
        // if(!empty($totallev2referal)){
        //     $activerefral2 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
        //                     ->whereIn('userid', $totallev2referal)
        //                     ->where('status','success')
        //                     ->where('amount','>=', 100)
        //                     ->distinct()
        //                     ->count('userid');
        //     $inactiverefral2 = User::whereIn('refer_id', $totallev1referal)
        //     ->count() - $activerefral2;
        // }
        // $result = array([
        //     'secondlevelactivereferal' => $activerefral2,
        //     'secondlevelinactivereferal' => $inactiverefral2
        //         ]);
        //         $variable3 = Carbon::now();
        //         Log::info('API END Time:- '. $variable3);
        // return $result;
        $totalrefrral = Userstat::where('userid',$userid)->first();
        return $result = array([
                        'secondlevelactivereferal' => $totalrefrral->scndlvlacref,
                        'secondlevelinactivereferal' => $totalrefrral->totalscndlvlref-$totalrefrral->scndlvlacref
                            ]);
    }

   // Third Level Active and Inactive 
   public static function myReferralthirdlevel($userid)
   {
    $variable1 = "myReferralthirdlevel";
    $variable2 = Carbon::now();
    $userid = $userid;
    Log::info('API Name:- '. $variable1);
    Log::info('API Start Time:- '. $variable2);
    Log::info('User ID:- '. $userid);
        $totallev1referal = '';
        $totallev2referal = '';
        $totallev3referal = '';
        $activerefral3 = 0;
        $inactiverefral3 = 0;
        $totallev1referal = User::where('refer_id',$userid)->pluck('id');
        if(!empty($totallev1referal)){
        $totallev2referal = User::whereIn('refer_id',$totallev1referal)->pluck('id');
        }
        if(!empty($totallev2referal)){
        $totallev3referal = User::whereIn('refer_id',$totallev2referal)->pluck('id');
        }
        // if(!empty($totallev2referal)){
        //     $activerefral3 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
        //                     ->whereIn('userid', $totallev3referal)
        //                     ->where('status','success')
        //                     ->where('amount','>=', 100)
        //                     ->distinct()
        //                     ->count('userid');
        //     $inactiverefral3 = User::whereIn('refer_id', $totallev2referal)
        //                         ->count() - $activerefral3;
        // }
        // $result = array([
        //     'thirdlevelactivereferal' => $activerefral3,
        //     'thirdlevelinactivereferal' => $inactiverefral3
        //         ]);
        //         $variable3 = Carbon::now();
        //         Log::info('API END Time:- '. $variable3);
        //  return $result;
        $totalrefrral = Userstat::where('userid',$userid)->first();
        return $result = array([
                        'thirdlevelactivereferal' => $totalrefrral->thrdlvlacref,
                        'thirdlevelinactivereferal' => $totalrefrral->totalthrdlvlref-$totalrefrral->thrdlvlacref
                            ]);
    }
 
    // Direct Referral
    public function directReferral(Request $request)
    { 
        $variable1 = "directReferral";
    $variable2 = Carbon::now();
    $userid = $request->user()->id;
    Log::info('API Name:- '. $variable1);
    Log::info('API Start Time:- '. $variable2);
    Log::info('User ID:- '. $userid);
        $userid = $request->user()->id;
        $activerefral = 0;
        $inactiverefral = 0;
        $totalreferal = User::where('refer_id',$userid)->pluck('id');
        if(!empty($totalreferal)){
            // $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
            //                 ->whereIn('userid', $totalreferal)
            //                 ->where('status','success')
            //                 ->where('amount','>=', 100)
            //                 ->distinct()
            //                 ->count('userid');
            // $inactiverefral = User::where('refer_id', $userid)
            //                 ->count() - $activerefral;
            $totalrefrral = Userstat::where('userid',$userid)->first();
            $activerefral = $totalrefrral->drtrefac;
            $inactiverefral = $totalrefrral->totalfstref-$totalrefrral->drtrefac;
                                
            $Json['activeuser'] = $activerefral;
            $Json['inactiveuser'] = $inactiverefral;
            $Json['totalCommission'] =  $this->totalCommission($userid);
            $Json['fstlevelcms'] =  $this->fstlevelcms($userid);
            $Json['scndlevelcms'] =  $this->scndlevelcms($userid);
            $Json['thirdlevelcms'] =  $this->thirdlevelcms($userid);
            $Json['fstlevelcmstoday'] =  $this->fstlevelcmstoday($userid);
            $Json['scndlevelcmstoday'] =  $this->scndlevelcmstoday($userid);
            $Json['thirdlevelcmstoday'] =  $this->thirdlevelcmstoday($userid);
            $Json['fstlevelcmsweek'] =  $this->fstlevelcmsweek($userid);
            $Json['scndlevelcmsweek'] =  $this->scndlevelcmsweek($userid);
            $Json['thirdlevelcmsweek'] =  $this->thirdlevelcmsweek($userid);
            $Json['myReferralfirstlevel'] =  $this->myReferralfirstlevel($userid);
            $Json['myReferralsecondlevel'] =  $this->myReferralsecondlevel($userid);
            $Json['myReferralthirdlevel'] =  $this->myReferralthirdlevel($userid);

//            $Json['myReferral'] =  $this->myReferral($userid);
            
        }else{
            $Json['status'] = 0; 
            $Json['Message'] = 'Data Not Found';
            $Json['totalCommission'] =  $this->totalCommission($userid);
            $Json['fstlevelcms'] =  $this->fstlevelcms($userid);
            $Json['scndlevelcms'] =  $this->scndlevelcms($userid);
            $Json['thirdlevelcms'] =  $this->thirdlevelcms($userid);
            $Json['fstlevelcmstoday'] =  $this->fstlevelcmstoday($userid);
            $Json['scndlevelcmstoday'] =  $this->scndlevelcmstoday($userid);
            $Json['thirdlevelcmstoday'] =  $this->thirdlevelcmstoday($userid);
            $Json['fstlevelcmsweek'] =  $this->fstlevelcmsweek($userid);
            $Json['scndlevelcmsweek'] =  $this->scndlevelcmsweek($userid);
            $Json['thirdlevelcmsweek'] =  $this->thirdlevelcmsweek($userid);
            $Json['myReferralfirstlevel'] =  $this->myReferralfirstlevel($userid);
            $Json['myReferralsecondlevel'] =  $this->myReferralsecondlevel($userid);
            $Json['myReferralthirdlevel'] =  $this->myReferralthirdlevel($userid);
  //          $Json['myReferral'] =  $this->myReferral($userid);
        }
        $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }    
    
    
   // Paytm Webhook

//    public function paytmwebhook(){
//     $variable1 = "paytmwebhook";
//     $variable2 = Carbon::now();
//     $userid = $request->user()->id;
//     Log::info('API Name:- '. $variable1);
//     Log::info('API Start Time:- '. $variable2);
//     Log::info('User ID:- '. $userid);
//     /**
//     * import checksum generation utility
//     * You can get this utility from https://developer.paytm.com/docs/checksum/
//     */
//     date_default_timezone_set("Asia/Kolkata");
//     $finduserinfo1 = DB::table('paymentprocess')
//                 ->where('paymentprocess.status', 'pending')
//                 ->where('paymentprocess.paymentmethod', 'paytm')
//                 ->where('paymentprocess.created_at', '>=', Carbon::now()->subMinutes(60)->toDateTimeString())
//                 ->join('registerusers', 'registerusers.id', '=', 'paymentprocess.userid')
//                 ->select('paymentprocess.orderid','registerusers.email', 'registerusers.mobile', 'registerusers.team', 'paymentprocess.amount', 'paymentprocess.paymentmethod', 'registerusers.id as userid', 'paymentprocess.id', 'registerusers.refer_id', 'paymentprocess.status', 'paymentprocess.offerid','paymentprocess.transaction_by')
//                 ->get();
//                 if(!empty($finduserinfo1)){
//                     foreach($finduserinfo1 as $finduserinfo){
//                     $newbal =0; 
//                     $transactions = '';
//                     $paymentProcessamount = $finduserinfo->amount;
//                     $userid = $finduserinfo->userid;
//                     $orderid = $finduserinfo->orderid;
//                     $paytm_conf = Config::get('paytm');
//                      $paytmParams = array();
//                      $paytmParams["body"] = array(
//                              "mid" => $paytm_conf['MID'],
//                          "orderId" => $orderid
//                      );
//                     $checksum = PaytmChecksum::generateSignature(json_encode($paytmParams["body"], JSON_UNESCAPED_SLASHES), $paytm_conf['AppKey']);
//                     $paytmParams["head"] = array(
//                          "signature"    => $checksum
//                      );
//     /* prepare JSON string for request */
//     $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);
//     /* for Staging */
//     //$url = "https://securegw-stage.paytm.in/v3/order/status";
//      $url = "https://securegw.paytm.in/v3/order/status";
     
    
//     $ch = curl_init($url);
//     curl_setopt($ch, CURLOPT_POST, 1);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
//     curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));  
//     $response = curl_exec($ch);
//     $json = json_decode($response, true);
//     if($json['body']['resultInfo']['resultStatus'] == 'TXN_SUCCESS'){
//         $datainseert = $json['body']['txnAmount'];
//         $txnId = $json['body']['txnId'];
//         $bankTxnId = $json['body']['bankTxnId'];
//         $txnDate = $json['body']['txnDate'];
//         $resultCode = $json['body']['resultInfo']['resultCode'];
//         DB::beginTransaction();
//                 $paymentProcess = PaytmProcess::with('user')->whereorderid($orderid)->wherestatus('pending')->first();
//                     $newbal =0;
//                     $updatePayment = PaytmProcess::whereorderid($orderid)->update(['status'=>'success','transaction_by' => 'paytm']);
//                     $paymentProcessamount = $paymentProcess->amount;
//                     $userbal = UserBalance::where('user_id',$userid)->first();
//                     $newbal = $userbal->balance;
//                     $totalbal= $newbal + $paymentProcessamount;
//                     $transactions = DB::table('transactions')->where('transaction_id',$orderid)->count();
//                     if(($transactions == "0") && ($paymentProcessamount == $datainseert)){
//                     UserBalance::where('user_id',$userid)->update(['balance' => $totalbal]);
//                     $transactionidsave = $orderid;
//                                 $datatr['transaction_id'] = $transactionidsave;
//                                 $datatr['type'] = 'Deposited Cash';
//                                 $datatr['transaction_by'] = 'paytm';
//                                 $datatr['paymentstatus'] = 'confirmed';
//                                 $datatr['challengeid'] = $transactionidsave;
//                                 $datatr['amount'] = $paymentProcessamount;
//                                 $datatr['addfund_amt'] = $paymentProcessamount;
//                                 $datatr['userid'] = $userid;
//                                 $datatr['created_at'] = date('Y-m-d H:i:s');
//                                 $datatr['total_available_amt'] = $totalbal+$userbal->winning+$userbal->bonus+$userbal->commission;
//                                 $datatr['bal_bonus_amt'] = $userbal->bonus;
//                                 $datatr['modify_transaction_id'] = $transactionidsave;
//                                 DB::table('transactions')->insert($datatr);
//         //                         //notifications entry//
//                                 // $datanot['title'] = 'You add amount Rs.'.$datatr['amount'].'as balance';
//                                 // $datanot['userid'] = $userid;
//                                 // DB::table('notifications')->insert($datanot);
//                                 if($paymentProcess->offerid != '0'){
//                                 $getalloffer = DB::table('offers')->where('id', $paymentProcess->offerid)->first();
//                                 $offeramount = explode(',',$getalloffer->minamount);
//                                 $offerbonus = explode(',',$getalloffer->bonus);
                                
//                                 $igh=0;
//                                 if(in_array($paymentProcessamount,$offeramount)){
//                                     $ussssserrbalnce = DB::table('userbalances')->where('user_id',$userid)->first();
//                                     foreach($offeramount as $val){
//                                         if($paymentProcessamount == $val){
//                                             $useabbonus = $offerbonus[$igh];
//                                         }
//                                         $igh++;
//                                     }
//                                     $updated = date('Y-m-d H:i:s');
//                                    $totbonus = $useabbonus + $ussssserrbalnce->bonus;
//                                     $newresult =  DB::table('userbalances')->where('user_id',$userid)->update(['bonus' => $totbonus, 'updated_at' => $updated]);
                                    
//                              $trdata1['transaction_id'] = $transactionidsave;
//                              $trdata1['type'] = 'Offer Bonus';
//                              $trdata1['transaction_by'] = 'RazorPay';
//                             $trdata1['paymentstatus'] = 'confirmed';
//                             $trdata1['amount'] = $useabbonus;
//                             $trdata1['bonus_amt'] = $useabbonus;
//                             $trdata1['userid'] = $userid;
//                             $trdata1['created_at'] = date('Y-m-d H:i:s');
//                             $trdata1['modify_transaction_id'] = $transactionidsave;
//                             $trdata1['total_available_amt'] = $useabbonus+$ussssserrbalnce->winning+$ussssserrbalnce->bonus+$ussssserrbalnce->commission;
//                             $trdata1['bal_bonus_amt'] = $ussssserrbalnce->bonus + $useabbonus;
//                             $transactioncon = 0;
//                             $transactioncon = DB::table('transactions')->where('transaction_id',$trdata1['transaction_id'])->count();
//                             if($transactioncon == "0"){
//                             DB::table('transactions')->insert($trdata1);
//                             }
//                                     //$usedoffer =array();
//                                      $usedoffer['user_id'] = $userid;
//                                      $usedoffer['offer_id'] = $paymentProcess->offerid;
//                                      $usedoffer['amount'] = $useabbonus;
//                                     DB::table('usedoffers')->insert($usedoffer);
//                                     //$this->transactionentry($trdata1);
//                                   }
//                               }
//                                     if($paymentProcess->offerid != '0'){
//                                     $getalloffer = DB::table('offers')->where('id', $paymentProcess->offerid)->first();
//                                     $offeramount = explode(',',$getalloffer->minamount);
//                                     $offerbonus = explode(',',$getalloffer->bonus);
                                    
//                                     $igh=0;
//                                     if(in_array($paymentProcessamount,$offeramount)){
//                                         $ussssserrbalnce = DB::table('userbalances')->where('user_id',$userid)->first();
//                                         foreach($offeramount as $val){
//                                             if($paymentProcessamount == $val){
//                                                 $useabbonus = $offerbonus[$igh];
//                                             }
//                                             $igh++;
//                                         }
//                                         $updated = date('Y-m-d H:i:s');
//                                        $totbonus = $useabbonus + $ussssserrbalnce->bonus;
//                                         $newresult =  DB::table('userbalances')->where('user_id',$userid)->update(['bonus' => $totbonus, 'updated_at' => $updated]);
                                        
//                                  $trdata1['transaction_id'] = $transactionidsave;
//                                  $trdata1['type'] = 'Offer Bonus';
//                                  $trdata1['transaction_by'] = 'Paytm';
//                                 $trdata1['paymentstatus'] = 'confirmed';
//                                 $trdata1['amount'] = $useabbonus;
//                                 $trdata1['bonus_amt'] = $useabbonus;
//                                 $trdata1['userid'] = $userid;
//                                 $trdata1['created_at'] = date('Y-m-d H:i:s');
//                                 $trdata1['total_available_amt'] = $useabbonus+$ussssserrbalnce->winning+$ussssserrbalnce->bonus+$ussssserrbalnce->commission;
//                                 $trdata1['bal_bonus_amt'] = $ussssserrbalnce->bonus + $useabbonus;
//                                 $trdata1['modify_transaction_id'] = $transactionidsave;
//                                 $transactioncon = 0;
//                                 $transactioncon = DB::table('transactions')->where('transaction_id',$trdata1['transaction_id'])->count();
//                                if($transactioncon == "0"){
//                                 $getinsertid = DB::table('transactions')->insertGetId($trdata1);
//                             $data['transaction_id'] = $transactionidsave . '' . $getinsertid;
//                             DB::table('transactions')->where('id', $getinsertid)->update($data);
//                                         //$usedoffer =array();
//                                          $usedoffer['user_id'] = $userid;
//                                          $usedoffer['offer_id'] = $paymentProcess->offerid;
//                                          $usedoffer['amount'] = $useabbonus;
//                                         DB::table('usedoffers')->insert($usedoffer);
//                                         //$this->transactionentry($trdata1);
//                                       }
//                                     }
//                                   }
//                                 }
//                         Commissionjob::dispatch($userid);
//                         DB::commit(); 
//                         $variable3 = Carbon::now();
//                         Log::info('API END Time:- '. $variable3); 
//                         return response()->json([
//                             'success' => true,
//                             'data'    => 'Successfully update your wallet.'
//                         ], __(200));
//                 }

//                     }
//                 }
                
//                 else{
//                     $variable3 = Carbon::now();
//                     Log::info('API END Time:- '. $variable3);
//                     return response()->json([
//                         'success' => false,
//                         'data'    => 'Noting to update.'
//                     ], __(400));
//                 }
//                 $variable3 = Carbon::now();
//                 Log::info('API END Time:- '. $variable3);
//                 return response()->json([
//                     'success' => true,
//                     'data'    => 'Successfully update your wallet.'
//                 ], __(200));
    
//     }
   // Paytm Webhook

   public function paytmwebhook(){
    $variable1 = "paytmwebhook";
    $variable2 = Carbon::now();
    $fromDate = Carbon::now()->subMinutes(1440);
    $userid = $request->user()->id;
    Log::info('API Name:- '. $variable1);
    Log::info('API Start Time:- '. $variable2);
    Log::info('User ID:- '. $userid);
    /**
    * import checksum generation utility
    * You can get this utility from https://developer.paytm.com/docs/checksum/
    */
    date_default_timezone_set("Asia/Kolkata");
    $finduserinfo1 = DB::table('paymentprocess')
                ->where('paymentprocess.status', 'pending')
                ->where('paymentprocess.paymentmethod', 'paytm')
                ->whereBetween('paymentprocess.created_at', array($fromDate->toDateTimeString(), $variable2->toDateTimeString()))
              //  ->where('paymentprocess.created_at', '>=', Carbon::now()->subMinutes(60)->toDateTimeString())
                ->join('registerusers', 'registerusers.id', '=', 'paymentprocess.userid')
                ->select('paymentprocess.orderid','registerusers.email', 'registerusers.mobile', 'registerusers.team', 'paymentprocess.amount', 'paymentprocess.paymentmethod', 'registerusers.id as userid', 'paymentprocess.id', 'registerusers.refer_id', 'paymentprocess.status', 'paymentprocess.offerid','paymentprocess.transaction_by')

                ->orderBy('paymentprocess.updated_at', 'asc')
                ->limit(30)
                ->get();
                if(!empty($finduserinfo1)){
                    foreach($finduserinfo1 as $finduserinfo){
                      $updateArray=array();
                      $updateArray['updated_at']=Carbon::now()->format("Y-m-d H:i:s");
                      DB::table('paymentprocess')->where('id',$finduserinfo->id)->update($updateArray);


                    $newbal =0;
                    $transactions = '';
                    $paymentProcessamount = $finduserinfo->amount;
                    $userid = $finduserinfo->userid;
                    $orderid = $finduserinfo->orderid;
                    $paytm_conf = Config::get('paytm');
                     $paytmParams = array();
                     $paytmParams["body"] = array(
                             "mid" => $paytm_conf['MID'],
                         "orderId" => $orderid
                     );
                    $checksum = PaytmChecksum::generateSignature(json_encode($paytmParams["body"], JSON_UNESCAPED_SLASHES), $paytm_conf['AppKey']);
                    $paytmParams["head"] = array(
                         "signature"    => $checksum
                     );
    //prepare JSON string for request /
    $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);
    // for Staging /
    //$url = "https://securegw-stage.paytm.in/v3/order/status";
     $url = "https://securegw.paytm.in/v3/order/status";


    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    $response = curl_exec($ch);
    $json = json_decode($response, true);
    if($json['body']['resultInfo']['resultStatus'] == 'TXN_SUCCESS'){
        $datainseert = $json['body']['txnAmount'];
        $txnId = $json['body']['txnId'];
        $bankTxnId = $json['body']['bankTxnId'];
        $txnDate = $json['body']['txnDate'];
        $resultCode = $json['body']['resultInfo']['resultCode'];
        DB::beginTransaction();
                $paymentProcess = PaytmProcess::with('user')->whereorderid($orderid)->wherestatus('pending')->first();
                    $newbal =0;
                    $updatePayment = PaytmProcess::whereorderid($orderid)->update(['status'=>'success','transaction_by' => 'paytm']);
                    $paymentProcessamount = $paymentProcess->amount;
                    $userbal = UserBalance::where('user_id',$userid)->first();
                    $newbal = $userbal->balance;
                    $totalbal= $newbal + $paymentProcessamount;
                    $transactions = DB::table('transactions')->where('transaction_id',$orderid)->count();
                    if(($transactions == "0") && ($paymentProcessamount == $datainseert)){
                    UserBalance::where('user_id',$userid)->update(['balance' => $totalbal]);
                    $transactionidsave = $orderid;
                                $datatr['transaction_id'] = $transactionidsave;
                                $datatr['type'] = 'Deposited Cash';
                                $datatr['transaction_by'] = 'paytm';
                                $datatr['paymentstatus'] = 'confirmed';
                                $datatr['challengeid'] = $transactionidsave;
                                $datatr['amount'] = $paymentProcessamount;
                                $datatr['addfund_amt'] = $paymentProcessamount;
                                $datatr['userid'] = $userid;
                                $datatr['created_at'] = date('Y-m-d H:i:s');
                                $datatr['total_available_amt'] = $totalbal+$userbal->winning+$userbal->bonus+$userbal->commission;
                                $datatr['bal_bonus_amt'] = $userbal->bonus;
                                $datatr['modify_transaction_id'] = $transactionidsave;
                                DB::table('transactions')->insert($datatr);
        //                         //notifications entry//
                                // $datanot['title'] = 'You add amount Rs.'.$datatr['amount'].'as balance';
                                // $datanot['userid'] = $userid;
                                // DB::table('notifications')->insert($datanot);
                                if($paymentProcess->offerid != '0'){
                                $getalloffer = DB::table('offers')->where('id', $paymentProcess->offerid)->first();
                                $offeramount = explode(',',$getalloffer->minamount);
                                $offerbonus = explode(',',$getalloffer->bonus);

                                $igh=0;
                                if(in_array($paymentProcessamount,$offeramount)){
                                    $ussssserrbalnce = DB::table('userbalances')->where('user_id',$userid)->first();
                                    foreach($offeramount as $val){
                                        if($paymentProcessamount == $val){
                                            $useabbonus = $offerbonus[$igh];
                                        }
                                        $igh++;
                                    }
                                    $updated = date('Y-m-d H:i:s');
                                   $totbonus = $useabbonus + $ussssserrbalnce->bonus;
                                    $newresult =  DB::table('userbalances')->where('user_id',$userid)->update(['bonus' => $totbonus, 'updated_at' => $updated]);

                             $trdata1['transaction_id'] = $transactionidsave;
                             $trdata1['type'] = 'Offer Bonus';
                             $trdata1['transaction_by'] = 'RazorPay';
                            $trdata1['paymentstatus'] = 'confirmed';
                            $trdata1['amount'] = $useabbonus;
                            $trdata1['bonus_amt'] = $useabbonus;
                            $trdata1['userid'] = $userid;
                            $trdata1['created_at'] = date('Y-m-d H:i:s');
                            $trdata1['modify_transaction_id'] = $transactionidsave;
                            $trdata1['total_available_amt'] = $useabbonus+$ussssserrbalnce->winning+$ussssserrbalnce->bonus+$ussssserrbalnce->commission;
                            $trdata1['bal_bonus_amt'] = $ussssserrbalnce->bonus + $useabbonus;
                            $transactioncon = 0;
                            $transactioncon = DB::table('transactions')->where('transaction_id',$trdata1['transaction_id'])->count();
                            if($transactioncon == "0"){
                            DB::table('transactions')->insert($trdata1);
                            }
                                    //$usedoffer =array();
                                     $usedoffer['user_id'] = $userid;
                                     $usedoffer['offer_id'] = $paymentProcess->offerid;
                                     $usedoffer['amount'] = $useabbonus;
                                    DB::table('usedoffers')->insert($usedoffer);
                                    //$this->transactionentry($trdata1);
                                  }
                              }
                                    if($paymentProcess->offerid != '0'){
                                    $getalloffer = DB::table('offers')->where('id', $paymentProcess->offerid)->first();
                                    $offeramount = explode(',',$getalloffer->minamount);
                                    $offerbonus = explode(',',$getalloffer->bonus);

                                    $igh=0;
                                    if(in_array($paymentProcessamount,$offeramount)){
                                        $ussssserrbalnce = DB::table('userbalances')->where('user_id',$userid)->first();
                                        foreach($offeramount as $val){
                                            if($paymentProcessamount == $val){
                                                $useabbonus = $offerbonus[$igh];
                                            }
                                            $igh++;
                                        }
                                        $updated = date('Y-m-d H:i:s');
                                       $totbonus = $useabbonus + $ussssserrbalnce->bonus;
                                        $newresult =  DB::table('userbalances')->where('user_id',$userid)->update(['bonus' => $totbonus, 'updated_at' => $updated]);

                                 $trdata1['transaction_id'] = $transactionidsave;
                                 $trdata1['type'] = 'Offer Bonus';
                                 $trdata1['transaction_by'] = 'Paytm';
                                $trdata1['paymentstatus'] = 'confirmed';
                                $trdata1['amount'] = $useabbonus;
                                $trdata1['bonus_amt'] = $useabbonus;
                                $trdata1['userid'] = $userid;
                                $trdata1['created_at'] = date('Y-m-d H:i:s');
                                $trdata1['total_available_amt'] = $useabbonus+$ussssserrbalnce->winning+$ussssserrbalnce->bonus+$ussssserrbalnce->commission;
                                $trdata1['bal_bonus_amt'] = $ussssserrbalnce->bonus + $useabbonus;
                                $trdata1['modify_transaction_id'] = $transactionidsave;
                                $transactioncon = 0;
                                $transactioncon = DB::table('transactions')->where('transaction_id',$trdata1['transaction_id'])->count();
                               if($transactioncon == "0"){
                                $getinsertid = DB::table('transactions')->insertGetId($trdata1);
                            $data['transaction_id'] = $transactionidsave . '' . $getinsertid;
                            DB::table('transactions')->where('id', $getinsertid)->update($data);
                                        //$usedoffer =array();
                                         $usedoffer['user_id'] = $userid;
                                         $usedoffer['offer_id'] = $paymentProcess->offerid;
                                         $usedoffer['amount'] = $useabbonus;
                                        DB::table('usedoffers')->insert($usedoffer);
                                        //$this->transactionentry($trdata1);
                                      }
                                    }
                                  }
                                }
                        Commissionjob::dispatch($userid);
                        DB::commit();
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json([
                            'success' => true,
                            'data'    => 'Successfully update your wallet.'
                        ], __(200));
                }

                    }
                }

                else{
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json([
                        'success' => false,
                        'data'    => 'Noting to update.'
                    ], __(400));
                }
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json([
                    'success' => true,
                    'data'    => 'Successfully update your wallet.'
                ], __(200));

    }
 
 
    //Commision Test
    public function commission(){
         $userid = $request->user()->id;
        Commissionjob::dispatch($userid)->delay(now()->addSeconds(5));
    }
    
    public function updateallpending(){
        try
        {  $variable1 = "updateallpending";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
            date_default_timezone_set("Asia/Kolkata");
            $finduserinfo1 = DB::table('paymentprocess')
            ->where('status', 'pending')
            ->where('created_at', '<', Carbon::now()->subMinutes(70)->toDateTimeString())
            ->get();
            if(!empty($finduserinfo1)){
                foreach($finduserinfo1 as $finduserinfo){
                $newbal =0; 
                $orderid = $finduserinfo->orderid;
                PaytmProcess::whereorderid($orderid)->update(['status'=>'failed','transaction_by' => 'System Gen']);
                }
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json([
                    'success' => true,
                    'data'    => 'Successfully update your wallet.'
                ], __(200));
            }
            else{
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json([
                    'success' => true,
                    'data'    => 'Successfully update your wallet.'
                ], __(200));
            }
        }catch (Exception $e) {
                Log::error('Exception in updateallpending method of BankController --- '.$e);
            }
    }
//     public function updateusercount(){
//         $fstlvltotluser = 0;
//         //First level user count start
//             $totaluser = Userstat::get();
//             foreach($totaluser as $totaluserid){
//                 $thisuserid = $totaluserid->userid;
//                 $fstlvltotluser = DB::table('registerusers')->where('refer_id', $thisuserid)->count();
//                 if($fstlvltotluser > 0){
//                     Userstat::where('userid',$thisuserid)->update(['totalfstref' => $fstlvltotluser]);
//                     }    
//             }
//         //First level user count end
//         //Second level user count start
//             $totaluser = Userstat::get();
//             foreach($totaluser as $totaluserid){
//                 $thisuserid = $totaluserid->userid;
//                 $allthisid = DB::table('registerusers')->where('refer_id',$thisuserid)->get();
//                 if(!empty($allthisid)){
//                     foreach($allthisid as $allthisiddata){
                                
//                 $fstlvltotluser = DB::table('registerusers')->where('refer_id',$allthisiddata->id)->count();
//                 if($fstlvltotluser > 0){
//                     $totaluser1 = Userstat::where('userid',$thisuserid)->first();
//                     Userstat::where('userid',$thisuserid)->update(['totalscndlvlref' => $totaluser1]);
//                     }    
//             }
//             }
                
//             }
//         //Second level user count end
//         //Third level user count start
//                 $totaluser = Userstat::get();
//             foreach($totaluser as $totaluserid){
//                 $thisuserid = $totaluserid->userid;
//                 $allthisid = DB::table('registerusers')->where('refer_id',$thisuserid)->get();
//                 if(!empty($allthisid)){
//                     foreach($allthisid as $allthisiddata){
//                 $fstlvltotluser = DB::table('registerusers')->where('refer_id',$allthisiddata->id)->get();
//                 if(!empty($fstlvltotluser)){
//                     foreach($fstlvltotluser as $fstlvltotluserdata){
//                     $fstlvltotluser = DB::table('registerusers')->where('refer_id',$fstlvltotluserdata->id)->count();
//                     Userstat::where('userid',$thisuserid)->update(['totalthrdlvlref' => $fstlvltotluser]);
//                     }    
//                 }
//             }
//             }
                
//             }
//         //Third level user count end

//         //Active User Count at first level star
//             $totallev1referal = Userstat::get();
//             foreach($totallev1referal as $totallev1referaldata){
//             $totalreferal = $totallev1referaldata->userid;
//             $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//             ->where('userid', $totalreferal)
//             ->where('status','success')
//             ->where('amount','>=', 100)
//             ->distinct()
//             ->count('userid');
//             if($activerefral>0){
//         $totallev2referal = User::where('refer_id',$totalreferal)->pluck('id');
//         if(!empty($totallev2referal)){
//             $activerefral2 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//                             ->whereIn('userid', $totallev2referal)
//                             ->where('status','success')
//                             ->where('amount','>=', 100)
//                             ->distinct()
//                             ->count('userid');
//             Userstat::where('userid',$totalreferal)->update(['drtrefac' => $activerefral2]);
                    
//         }

//             }
//             }
//             //Active User Count at first level End

//             //Active User Count At Second Level Start
//             $totallev1referal = Userstat::get();
//             foreach($totallev1referal as $totallev1referaldata){
//             $totalreferal = $totallev1referaldata->userid;
//             $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//             ->where('userid', $totalreferal)
//             ->where('status','success')
//             ->where('amount','>=', 100)
//             ->distinct()
//             ->count('userid');
//             if($activerefral>0){
//         $totallev2referal = User::where('refer_id',$totalreferal)->get();
//         if(!empty($totallev2referal)){
//             foreach($totallev2referal as $totallev2referaldata){
//                 $thisid = $totallev2referaldata->id;
//                 $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//             ->where('userid', $thisid)
//             ->where('status','success')
//             ->where('amount','>=', 100)
//             ->distinct()
//             ->count('userid');
//             if($activerefral>0){
//         $totallev2referal = User::where('refer_id',$thisid)->pluck('id');
//         if(!empty($totallev2referal)){
//             $activerefral2 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//                             ->whereIn('userid', $totallev2referal)
//                             ->where('status','success')
//                             ->where('amount','>=', 100)
//                             ->distinct()
//                             ->count('userid');
//             Userstat::where('userid',$totalreferal)->update(['scndlvlacref' => $activerefral2]);
                    
//         }

//             }
//             }       
//         }

//             }
//             }
//         // //Active User Count At Second Level End
//         //Active User Count at third level start
//         $totallev1referal = Userstat::get();
//             foreach($totallev1referal as $totallev1referaldata){
//             $totalreferal = $totallev1referaldata->userid;
//             $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//             ->where('userid', $totalreferal)
//             ->where('status','success')
//             ->where('amount','>=', 100)
//             ->distinct()
//             ->count('userid');
//             if($activerefral>0){
//         $totallev2referal = User::where('refer_id',$totalreferal)->get();
//         if(!empty($totallev2referal)){
//             foreach($totallev2referal as $totallev2referaldata){
//                 $thisid = $totallev2referaldata->id;
//                 $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//             ->where('userid', $thisid)
//             ->where('status','success')
//             ->where('amount','>=', 100)
//             ->distinct()
//             ->count('userid');
//             if($activerefral>0){
//                 $totallev2referal = User::where('refer_id',$thisid)->pluck('id');
//         if(!empty($totallev2referal)){
//             $activerefral2 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
//                             ->whereIn('userid', $totallev2referal)
//                             ->where('status','success')
//                             ->where('amount','>=', 100)
//                             ->distinct()
//                             ->count('userid');
         // $thirdlvlacuser =  Userstat::where('userid',$totalreferal)->first();
          //$thirdlvlacuser1 = $thirdlvlacuser->thrdlvlacref;
          //$thrdlvlacusr3 = $thirdlvlacuser1 + $activerefral2;
//             Userstat::where('userid',$totalreferal)->update(['thrdlvlacref' => $activerefral2]);
//         }
//             //Active User Count at third level end
//     }
// }
// }
//             }
//         }
//     }
      public function deletedata(){
      //  return "We are working on it";
       // Transaction::where('created_at','<', Carbon::now()->subMonths(1)->toDateTimeString())->delete();
        //Paymentprocess::where('created_at','<', Carbon::now()->subMonths(1)->toDateTimeString())->delete();
       $listmatches =  DB::table('listmatches')->where('start_date','<', Carbon::now()->subMonths(1))->get();
       foreach($listmatches as $listmatchesdata){
            DB::table('joinedleauges')->where('matchkey', $listmatchesdata->matchkey)->delete();
            DB::table('joininfo')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('jointeam')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('leaugestransactions')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('matchchallenges')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('matchplayers')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('matchpricecards')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('matchruns')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('refunds')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('result_matches')->where('match_key',$listmatchesdata->matchkey)->delete();
            DB::table('result_points')->where('matchkey',$listmatchesdata->matchkey)->delete();
            DB::table('totalJoinedStats')->where('matchkey',$listmatchesdata->matchkey)->delete();
       }
       
        return "Data Deleted Succesfully";
      }

      public function checkresponse(){
            // $orderid = 'order_HZgFr0KD8HgLxO';
            // $api = new Api(config('razorpay.razor_key'), config('razorpay.razor_secret'));
            // $generated_signature = hash_hmac('sha256', $orderid, config('razorpay.razor_secret'));
            // $curl = curl_init();
            // curl_setopt_array($curl, array(
            // CURLOPT_URL => "https://api.razorpay.com/v1/orders/".$orderid."/payments",
            // CURLOPT_RETURNTRANSFER => true,
            // CURLOPT_ENCODING => "",
            // CURLOPT_MAXREDIRS => 10,
            // CURLOPT_TIMEOUT => 0,         
            // CURLOPT_FOLLOWLOCATION => true,
            // CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            // CURLOPT_CUSTOMREQUEST => "GET",
            // CURLOPT_POSTFIELDS => array('orderId' => $orderid,'paymentby' => 'razorPay','signature' => $generated_signature),
            // CURLOPT_HTTPHEADER => array(
            //     "Authorization: Basic cnpwX2xpdmVfNERHWlNGQ25vZFdYNXU6NVZoeXFkMTRkQWZJbmsxQU9UdDVYR3JG"
            //     //"Authorization: Basic cnpwX3Rlc3RfeFRKNGk4QVJpZnJYUlE6SWVJQ1Zlcmg4Q2RBRG81b2E1Vk43cFNs"
            // ),
            // ));
            // $response = curl_exec($curl);
            // $newresponse = json_decode($response,true);
            // echo "<pre>";
            // print_r($newresponse);
            // die;
            //Paytm
                    $orderid = 'SI-add-162697836548319';
                    $paytm_conf = Config::get('paytm');
                     $paytmParams = array();
                     $paytmParams["body"] = array(
                             "mid" => $paytm_conf['MID'],
                         "orderId" => $orderid
                     );
                    $checksum = PaytmChecksum::generateSignature(json_encode($paytmParams["body"], JSON_UNESCAPED_SLASHES), $paytm_conf['AppKey']);
                    $paytmParams["head"] = array(
                         "signature"    => $checksum
                     );
                    /* prepare JSON string for request */
                    $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);
                    $url = "https://securegw.paytm.in/v3/order/status";
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));  
                    $response = curl_exec($ch);
                    $json = json_decode($response, true);
                    echo "<pre>";
                    print_r($json);
                    die;
      }
           // Cash Free Start
    public function cashFreeInitiate(Request $request){

        $json = array();
        $validator = Validator::make($request->all(), [
            //'amount' => 'required|digits_between:2,5',
            'orderId' => 'required',
            'orderAmount' => 'required',
        ]);

        $id = $request->user()->id;
        Log::info('User ID:- '. $id);
        $userData = User::with('id','username','email','mobile')->where('id',$id)->first();

        $paytmParams = [
            
            "order_amount"=> $request->orderAmount,
            "orderId" => $request->orderId,
            "order_currency"=> "INR",
            "customer_details"=> [
                "customer_id" => 'CUS'.$userData->id,
                "customer_name" => $userData->username,
                "customer_email" => $userData->email,
                "customer_phone" =>  $userData->mobile,
            ],
            "order_meta"=> [
                "notify_url" => "https://test.cashfree.com"
            ]
        ];

        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://sandbox.cashfree.com/pg/orders',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>$paytmParams,
          CURLOPT_HTTPHEADER => array(
            'x-client-id: 1081158ae62c3044de2c3d6b2c511801',
            'x-client-secret: bd8d12977e7d45345c2f3a8c0ab9487f4f78abc4',
            'x-api-version: 2022-09-01',
            'x-request-id: Akash Sharma',
            'Content-Type: application/json'
          ),
        ));

        $json = curl_exec($curl);

        // curl_close($curl);
        // echo $response;









    
        // $curl = curl_init();
        // curl_setopt_array($curl, array(
        // CURLOPT_URL => 'https://api.cashfree.com/api/v2/cftoken/order',
        // CURLOPT_RETURNTRANSFER => true,
        // CURLOPT_ENCODING => '',
        // CURLOPT_MAXREDIRS => 10,
        // CURLOPT_TIMEOUT => 0,
        // CURLOPT_FOLLOWLOCATION => true,
        // CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        // CURLOPT_CUSTOMREQUEST => 'POST',
        // CURLOPT_POSTFIELDS => json_encode($paytmParams["body"]),
        // CURLOPT_HTTPHEADER => array(
        //     'x-client-id: 1570576f545261e84d2402cce7750751',
        //     'x-client-secret: 90b485c32e402908978ded6e8dbd94a3649b6321',
        //     'Content-Type: text/plain'
        // ),
        // ));



        $json = curl_exec($curl);
        $newresponse = json_decode($json,true);
      //  curl_close($curl);
        return response()->json($newresponse);
    }
    
        
        public function cashFreeSuccess(Request $request){

            $validator = Validator::make($request->all(), [
                'orderId' => 'required',
                'orderAmount' => 'required',
                'referenceId' => 'required',
                'txStatus' => 'required',
                'paymentMode' => 'required',
                'txMsg' => 'required',
                'txTime' => 'required',
                'signature' => 'required',
              
            ]); 
            if ($validator->fails()) {  
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }


            $orderId = $request->orderId;
            $orderAmount = $request->orderAmount;
            $referenceId = $request->referenceId;
            $txStatus = $request->txStatus;
            $paymentMode = $request->paymentMode;
            $txMsg = $request->txMsg;
            $txTime = $request->txTime;
            $signature = $request->signature;
            $secretkey = '90b485c32e402908978ded6e8dbd94a3649b6321';
            $data = $orderId.$orderAmount.$referenceId.$txStatus.$paymentMode.$txMsg.$txTime;
            $hash_hmac = hash_hmac('sha256', $data, $secretkey, true) ;
            $computedSignature = base64_encode($hash_hmac);
            if ($signature == $computedSignature) {
                PaytmProcess::whereorderid($request->orderId)->update(['referenceId' => $request->referenceId, 'txStatus' =>$request->txStatus, 'txMsg' => $request->txMsg, 'signature' => $request->signature]);
                DB::beginTransaction();
                $paymentProcess = PaytmProcess::with('user')->whereorderid($request->orderId)->wherestatus('pending')->first();
                if(!empty($paymentProcess)){
                    $newbal =0;
                    $updatePayment = PaytmProcess::whereorderid($request->orderId)->update(['status'=>'success','transaction_by' => $request->paymentMode,  'txnDate' => $txTime]);
                    if($updatePayment){
                    $userid = $request->user()->id; 
                    $paymentProcessamount = $paymentProcess->amount;
                    if($paymentProcessamount == $orderAmount){
                    $userbal = UserBalance::where('user_id',$userid)->first();
                    $newbal = $userbal->balance;
                    $totalbal= $newbal + $orderAmount;
                    $transactions = 0;
                    $transactions = DB::table('transactions')->where('transaction_id',$request->orderId)->count();
                    if($transactions == "0"){
                    $curttitme = Carbon::now();
                    UserBalance::where('user_id',$userid)->update(['balance' => $totalbal, 'updated_at' => $curttitme]);
                    //$transactionidsave = 'DM-'.rand(1000,99999).$userid;
                    $transactionidsave = $request->orderId;
                                $datatr['transaction_id'] = $transactionidsave;
                                $datatr['type'] = 'Deposited Cash';
                                $datatr['transaction_by'] = $request->paymentMode;
                                $datatr['paymentstatus'] = 'confirmed';
                                $datatr['challengeid'] = $transactionidsave;
                                $datatr['amount'] = $orderAmount;
                                $datatr['addfund_amt'] = $orderAmount;
                                $datatr['userid'] = $userid;
                                $datatr['created_at'] = date('Y-m-d H:i:s');
                                $datatr['total_available_amt'] = $totalbal+$userbal->winning+$userbal->bonus+$userbal->commission;
                                $datatr['bal_bonus_amt'] = $userbal->bonus;
                                $datatr['modify_transaction_id'] = $transactionidsave;
                                DB::table('transactions')->insert($datatr);
                                //notifications entry//
                                // $datanot['title'] = 'You add amount Rs.'.$datatr['amount'].'as balance';
                                // $datanot['userid'] = $userid;
                                // DB::table('notifications')->insert($datanot);
                                if($paymentProcess->offerid != '0'){
                                    $getalloffer = DB::table('offers')->where('id', $paymentProcess->offerid)->first();
                                    $offeramount = explode(',',$getalloffer->minamount);
                                    $offerbonus = explode(',',$getalloffer->bonus);
                                    
                                    $igh=0;
                                    if(in_array($paymentProcessamount,$offeramount)){
                                        $ussssserrbalnce = DB::table('userbalances')->where('user_id',$userid)->first();
                                        foreach($offeramount as $val){
                                            if($paymentProcessamount == $val){
                                                $useabbonus = $offerbonus[$igh];
                                            }
                                            $igh++;
                                        }
                                        $updated = date('Y-m-d H:i:s');
                                       $totbonus = $useabbonus + $ussssserrbalnce->bonus;
                                        $newresult =  DB::table('userbalances')->where('user_id',$userid)->update(['bonus' => $totbonus, 'updated_at' => $updated]);
                                        
                                 $trdata1['transaction_id'] = $transactionidsave;
                                 $trdata1['type'] = 'Offer Bonus';
                                 $trdata1['transaction_by'] =  $request->paymentMode;
                                $trdata1['paymentstatus'] = 'confirmed';
                                $trdata1['amount'] = $useabbonus;
                                $trdata1['bonus_amt'] = $useabbonus;
                                $trdata1['userid'] = $userid;
                                $trdata1['created_at'] = date('Y-m-d H:i:s');
                                $trdata1['total_available_amt'] = $useabbonus+$ussssserrbalnce->winning+$ussssserrbalnce->bonus+$ussssserrbalnce->commission;
                                $trdata1['bal_bonus_amt'] = $ussssserrbalnce->bonus + $useabbonus;
                                $trdata1['modify_transaction_id'] = $transactionidsave;
                                DB::table('transactions')->insert($trdata1);
                                $getinsertid = DB::table('transactions')->insertGetId($trdata1);
                                $data['transaction_id'] = $transactionidsave . '' . $getinsertid;
                                $data['modify_transaction_id'] = $transactionidsave . '' . $getinsertid;
                                DB::table('transactions')->where('id', $getinsertid)->update($data);
                                        //$usedoffer =array();
                                         $usedoffer['user_id'] = $userid;
                                         $usedoffer['offer_id'] = $paymentProcess->offerid;
                                         $usedoffer['amount'] = $useabbonus;
                                        DB::table('usedoffers')->insert($usedoffer);
                                        //$this->transactionentry($trdata1);
                                      }
                                  }
                        Commissionjob::dispatch($userid); 
                            } 
                        DB::commit(); 
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3); 
                        return response()->json([
                            'success' => true,
                            'data'    => 'Successfully update your wallet.'
                        ], __(200));
                    }
                    else{
                        DB::rollBack();
                        $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
                        return response()->json([
                            'success' => false,
                            'data'    => 'Something went wrong. Please try again.'
                        ], __(400));
                    }
                    }else{
                        DB::rollBack();
                        $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
                        return response()->json([
                            'success' => false,
                            'data'    => 'Something went wrong. Please try again.'
                        ], __(400));
                    }
            }
            else{   

                DB::commit();  
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                        return response()->json([
                            'success' => true,
                            'data'    => 'Successfully update your wallet.'
                        ], __(200));
                    }
                // return response()->json([
                //     'success' => true,
                //     'data'    => 'Successfully update your wallet.'
                // ], __(200));
            } else {
                 PaytmProcess::whereorderid($request->orderId)->update(['referenceId' => $request->referenceId, 'txStatus' =>$request->txStatus, 'txMsg' => $request->txMsg, 'signature' => $request->signature]);
                return response()->json([
                    'success' => false,
                ], __(200));
            }
            }


            // Cash Free Webhook
            public function cashFreeWebhook(){
                $paymentProcess = PaytmProcess::with('user')->wherepaymentmethod('cashFree')->wherestatus('pending')->where('created_at', '<', Carbon::now()->subMinutes(2)->toDateTimeString())->get();
                if(!empty($paymentProcess)){
                    foreach($paymentProcess as $paymentProcessdata){
                    $client = new \GuzzleHttp\Client();
                    $response = $client->request('GET', 'https://api.cashfree.com/pg/orders/'.$paymentProcessdata->orderid, [
                      'headers' => [
                        'Accept' => 'application/json',
                        'x-api-version' => '2022-01-01',
                        'x-client-id' => '1570576f545261e84d2402cce7750751',
                        'x-client-secret' => '90b485c32e402908978ded6e8dbd94a3649b6321',
                      ],
                    ]);

                    $result =  $response->getBody();
                    $newresult =  json_decode($result);
                    $status = $newresult->order_status;
                  if(!empty($status) && ($status == 'PAID')){
                        DB::beginTransaction();
                    $newbal =0;
                    $updatePayment = PaytmProcess::whereorderid($paymentProcessdata->orderid)->update(['status'=>'success','transaction_by' => 'CashFree']);
                    if($updatePayment){
                    $userid = $paymentProcessdata->userid;
                    $paymentProcessamount = $paymentProcessdata->amount;
                    $userbal = UserBalance::where('user_id',$userid)->first();
                    $newbal = $userbal->balance;
                    $totalbal= $newbal + $paymentProcessamount;
                    $transactions = 0;
                    $transactions = DB::table('transactions')->where('transaction_id',$paymentProcessdata->orderid)->count();
                    if($transactions == "0"){
                    $curttitme = Carbon::now();
                    UserBalance::where('user_id',$userid)->update(['balance' => $totalbal, 'updated_at' => $curttitme]);
                    //$transactionidsave = 'DM-'.rand(1000,99999).$userid;
                    $transactionidsave = $paymentProcessdata->orderid;
                                $datatr['transaction_id'] = $transactionidsave;
                                $datatr['type'] = 'Deposited Cash';
                                $datatr['transaction_by'] = 'CashFree';
                                $datatr['paymentstatus'] = 'confirmed';
                                $datatr['challengeid'] = $transactionidsave;
                                $datatr['amount'] = $paymentProcessamount;
                                $datatr['addfund_amt'] = $paymentProcessamount;
                                $datatr['userid'] = $userid;
                                $datatr['created_at'] = date('Y-m-d H:i:s');
                                $datatr['total_available_amt'] = $totalbal+$userbal->winning+$userbal->bonus+$userbal->commission;
                                $datatr['bal_bonus_amt'] = $userbal->bonus;
                                $datatr['modify_transaction_id'] = $transactionidsave;
                                DB::table('transactions')->insert($datatr);
                                if($paymentProcessdata->offerid != '0'){
                                    $getalloffer = DB::table('offers')->where('id', $paymentProcessdata->offerid)->first();
                                    $offeramount = explode(',',$getalloffer->minamount);
                                    $offerbonus = explode(',',$getalloffer->bonus);
                                    $igh=0;
                                    if(in_array($paymentProcessamount,$offeramount)){
                                        $ussssserrbalnce = DB::table('userbalances')->where('user_id',$userid)->first();
                                        foreach($offeramount as $val){
                                            if($paymentProcessamount == $val){
                                                $useabbonus = $offerbonus[$igh];
                                            }
                                            $igh++;
                                        }
                                        $updated = date('Y-m-d H:i:s');
                                       $totbonus = $useabbonus + $ussssserrbalnce->bonus;
                                        $newresult =  DB::table('userbalances')->where('user_id',$userid)->update(['bonus' => $totbonus, 'updated_at' => $updated]);

                                 $trdata1['transaction_id'] = $transactionidsave;
                                 $trdata1['type'] = 'Offer Bonus';
                                 $trdata1['transaction_by'] =  'CashFree';
                                $trdata1['paymentstatus'] = 'confirmed';
                                $trdata1['amount'] = $useabbonus;
                                $trdata1['bonus_amt'] = $useabbonus;
                                $trdata1['userid'] = $userid;
                                $trdata1['created_at'] = date('Y-m-d H:i:s');
                                $trdata1['total_available_amt'] = $useabbonus+$ussssserrbalnce->winning+$ussssserrbalnce->bonus+$ussssserrbalnce->commission;
                                $trdata1['bal_bonus_amt'] = $ussssserrbalnce->bonus + $useabbonus;
                                $trdata1['modify_transaction_id'] = $transactionidsave;
                                DB::table('transactions')->insert($trdata1);
                                $getinsertid = DB::table('transactions')->insertGetId($trdata1);
                                $data['transaction_id'] = $transactionidsave . '' . $getinsertid;
                                $data['modify_transaction_id'] = $transactionidsave . '' . $getinsertid;
                                DB::table('transactions')->where('id', $getinsertid)->update($data);
                                        //$usedoffer =array();
                                         $usedoffer['user_id'] = $userid;
                                         $usedoffer['offer_id'] = $paymentProcess->offerid;
                                         $usedoffer['amount'] = $useabbonus;
                                        DB::table('usedoffers')->insert($usedoffer);
                                        //$this->transactionentry($trdata1);
                                      }
                                  }
                        Commissionjob::dispatch($userid);
                            }
                        DB::commit();
                     
                    }
                }
                
                  }
                return response()->json([
                    'success' => true,
                    'data'    => 'Successfully update your wallet.'
                ], __(200));
                }
                  else{
                return response()->json([  
                    'success' => false,
            ], __(200));
            }
    }
     // Cash Free End 
}
