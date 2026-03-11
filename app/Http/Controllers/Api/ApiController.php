<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Storage;
//Models
use App\Models\User;
use App\Models\sport_types;
use App\Models\Otp;
use Log;
use Google\Client as Google_Client;
use Google\Auth\Cache\MemoryCacheItemPool;
use App\Models\Listmatch;
use App\Models\UserBalance;
use App\Models\JoinedLeague;
use App\Models\FinalResult;
use App\Models\Transaction;
use App\Models\ExtraTransactionAverage;
use App\Models\Sport;
use App\Models\AndroidVersion;
use App\Models\Advertisement;
use App\Models\Notification;
use App\Models\JoinTeam;
use App\RegisterUserTemp;
use App\Models\ChallengeCategory;
use App\Models\ResultPoint;
use App\Models\MatchPlayer;
use App\Models\MatchChallenge;
use App\Models\MatchPriceCard;
use App\Models\Leaderboard;
//end
use Illuminate\Support\Facades\URL;
//resources
use App\Http\Resources\MatchListResource;

use App\Http\Resources\LeagueListResource;
use App\Http\Resources\MatchPlayerResource;
use App\Http\Resources\TeamResource;
//end
use App\Http\Controllers\CricketapiController;
use Hash;
use GuzzleHttp\Exception\RequestException;
use Auth,Validator,DB,Response,Cache;
use Carbon\Carbon; 

class ApiController extends Controller
{
    public function authWithSocialAccount(Request $request)
    {
        // try {
            $variable1 = "authWithSocialAccount";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
            if($request->social_type == 'google'){
                $client = new Google_Client(['client_id' => '515734275266-o4arb68druf097te3bhgog9e9k74d89b.apps.googleusercontent.com']);

                $payload = $client->verifyIdToken($request->access_token);
                if($payload) {
                    $userId = $payload['sub'];
                }else{
                    return response()->json([
                        'success' => false,
                        'error' => 'Google token is not valid try again.'
                    ], __(500));
                }
            }else{
                // $accessToken =Config::get('constants.FACEBOOK_APP_ID').'|'.Config::get('constants.FACEBOOK_SECRET');
                // $url = "https://graph.facebook.com/debug_token?access_token=".$accessToken."&input_token=".$request->access_token;
                // $curl = curl_init();
                // curl_setopt_array($curl, array(
                //     CURLOPT_URL => $url,
                //     CURLOPT_RETURNTRANSFER => true,
                //     CURLOPT_ENCODING => "",
                //     CURLOPT_MAXREDIRS => 10,
                //     CURLOPT_TIMEOUT => 0,
                //     CURLOPT_FOLLOWLOCATION => true,
                //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                //     CURLOPT_CUSTOMREQUEST => "GET",
                // ));
                // $response = curl_exec($curl);
                // curl_close($curl);
                // $requestArray = json_decode($response,1);
                // $userId = $requestArray['data']['user_id'];
            }
            Log::info('userId '. $userId);
            $socialAccount = LinkedSocialAccount::where('provider_name', $request->social_type)->where('provider_id', $userId)->first();
            if($socialAccount){
                $request->request->add([
                    'provider_id' => $socialAccount->provider_id,
                    'provider_name' => $socialAccount->provider_name
                ]);
            }else{
                if ($email = $request->email) {
                    $user = RegisteredUser::where('email', $email)->first();
                }
                if (! $user) {
                    $referalCode =0;
                    if($request->referralCode != ''){
                    $referalCode = RegisteredUser::whererefercode($request->referralCode)->value('id');
                    }
                    if($request->device_id != ''){
                        $devicestatus = 'Activate';
                        $deviceids = 0;
                        $deviceids = RegisteredUser::wheredevice_id($request->device_id)->count();
                        if($deviceids > 0){
                            $devicestatus = 'Duplicate';
                        }
                        }
                    $user = RegisteredUser::create([
                        'name' => $request->name,
                        'email' => $request->email,
                        'refercode' => $this->generatereferralCode($request->email),
                        'activation_status' => 'activated',
                        'refer_id'=>$referalCode,
                        'email_verify'=> '1',
                        'device_id' =>$request->device_id,
                        'devicestatus'=>$devicestatus
                        
                    ]);
                    $finduser =  RegisteredUser::where('email', $request->email)->first();
                    $userid = $finduser->id; 
                    $type = 'signupuser';
                    $ifbonusgets = 0;
                    if ($type == 'signupuser') {
                        $data['bonus'] = $amount = 50;
                        if ($finduser->signupbonus == 0) {
                            $ifbonusgets = 1;
                        }
                    }  
                    if ($ifbonusgets == 1) {
                        $data =  ApiController::givebonusToUser($ifbonusgets, $userid, $finduser, $type, $data);
                        }
                }
                $linkedSocialAccount = new LinkedSocialAccount();
                $linkedSocialAccount->provider_id = $userId;
                $linkedSocialAccount->provider_name = $request->social_type;
                $linkedSocialAccount->user_id = $user->id;
                $linkedSocialAccount->save();
                $request->request->add([
                    'provider_id' => $linkedSocialAccount->provider_id,
                    'provider_name' => $linkedSocialAccount->provider_name
                ]);
            }
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            if($request->has('provider_id') && $request->has('provider_name')){
                return IssueTokenTrait::issueToken($request, 'social');
            }
        // } catch (\Exception $e) {
        //     Log::error("Error while authWithSocialAccount-->" . $e->getMessage());
        //     return response()->json([
        //         'success' => false,
        //         'error' => 'Something went wrong. Kindly try after sometime.'
        //     ], __(500));
        // }
    }

    public function __construct(){
        date_default_timezone_set('Asia/Kolkata');
        $this->_date = date('Y-m-d H:i:s');
        $this->_playerLimit = [
            'CRICKET' => ['maxplayers' => 11 ,'team_max_player' => 7 ,'total_credits' => 100] ,
            'FOOTBALL' => ['maxplayers' => 11 ,'team_max_player' => 7 ,'total_credits' => 100] ,
            'BASKETBALL' => ['maxplayers' => 8 ,'team_max_player' => 5 ,'total_credits' => 100] ,
            'KABADDI' => ['maxplayers' => 7 ,'team_max_player' => 5 ,'total_credits' => 100]
         ];
    }
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'email|required|unique:registerusers,email',
            'mobile' => 'required|digits_between:10,10|unique:registerusers,mobile',
            'password' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $otpCheck = Otp::firstOrCreate([
             'mobile' => $request->mobile
        ]);
        if($otpCheck->count >= config('global.OTP_MAX_LIMIT')){
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => 'You have reached maximum OTP limit on your phone number. Please contact to support.!'
            ], 401);
        }else{
            $otpUpdate = Otp::where('id',$otpCheck->id)->update(['count'=>($otpCheck->count+1)]);

        }

        $dob = isset($request->dob) ? $request->dob : '';
        $email = $request->email;
        $rand = rand(1000000, 9999999);
        $activation_status = 'activated';
        $newmailaddress = $request->email;
        $refer_code_making = strtoupper(str_replace('@', '', str_replace('.', '', substr($newmailaddress, 0, 5)))) . $rand;

        if (!empty($request->refer_code)) 
            $finduser = User::where('refercode', $request->refer_code)->first();
        else 
            $finduser = "";
        
        $rand2 = rand(100000, 999999);

        $code = $rand2;
        $deviceId = $request->deviceId;

        $fcmToken = $request->fcmToken;

        $userCreate = User::firstOrCreate([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'mobile' => $request->mobile,
            'activation_status' => $activation_status,
            'fcmToken'  => $fcmToken,
            'refercode' => $refer_code_making,
            'refer_id'  => isset($finduser->id) ? $finduser->id : 0,
            'code'    => $code,
            'dob'     => $dob
        ]);

        $random = rand(100000, 999999);
        $custom_token = $userCreate->id . $random;
        
        $txtmsg = 'Dear '.config('global.APPNAME').' user Your Verification code is: ' . $code . '. Thank You For Choosing '.config('global.APPNAME').' . "\n\n " '. config('global.OTP_AUTO_VERIFY');

        $txtmsg_notify = 'Your Verification code is: ' . $code;
        $titleget = 'Verification OTP!';
        // dd($txtmsg);
        // sendTextSmsNew($txtmsg, $request->mobile);

        return response([
                    'status' => config('global.STATUS_SUCCESS'),
                    'message' => 'You have reached maximum OTP limit on your phone number. Please contact to support.!',
                    'result' => $userCreate
        ], 201);

    }
    public function verifyOtpOnRegister(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
            'user_id' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $userId = $request->user_id;
        $otp = $request->otp;
        $user = User::find($userId);

        if ($user->code == $request->otp) {
            $user->mobile_verify = 1;
            $user->save();
            return response([
                    'status' => config('global.STATUS_SUCCESS'),
                    'message' => 'Otp Verify Successfully!',
                    'result' => $user
            ], 200);
        } else {
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => 'Please Enter Correct OTP.',
            ], 401);
        }


    }
    public function sendNewOtp_new(Request $request)
    {
        
    }
    public function forgetPasswordOtpVerify($value='')
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
            'user_id' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $userId = $request->user_id;
        $otp = $request->otp;
        $user = User::find($userId);

        if ($user->code == $request->otp) {
            return response([
                    'status' => config('global.STATUS_SUCCESS'),
                    'message' => 'Otp Verify Successfully!',
                    'result' => $user
            ], 200);
        } else {
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => 'Please Enter Correct OTP.',
            ], 401);
        }
    }
    public function appSlider(request $request)
    {
        // $user = Helpers::isAuthorize($request);
         $geturl = URL::current();
        $findallbanner = DB::table('slider')
            ->where('type', '=', 'app')
            ->orderBy('updated_at', 'desc')
            ->get();
        $Json = array();
        $i = 0;   
        $count = 0;
        if (!empty($findallbanner)) {
            $storage = Storage::disk('s3');
            foreach ($findallbanner as $bannner) {
                $Json[$i]['id'] = ucfirst($bannner->id);
                $Json[$i]['type_app'] = ucfirst($bannner->type_app);
                $Json[$i]['slider_type'] = ucfirst($bannner->type);
                $Json[$i]['image'] = $storage->url($bannner->image);
                $Json[$i]['url'] = $bannner->url; 
                $Json[$i]['created_at'] = date('d M Y', strtotime($bannner->created_at));
                $Json[$i]['success'] = true;
                $i++;
            }

        } else {
            $Json[$i]['success'] = false;
        }
        return response()->json($Json);
        die;
    }
    public function verifyOtp_new(Request $request)
    {
        
    }

    public function sendNewOtp(Request $request)
    {
        
    }
    public function verifyOtp(Request $request)
    {
        
    }
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'email|required',
            'password' => 'required'
        ]);
        return $request->all();
        $user = User::where('email',$request->email)->first();

        if ($user && password_verify($request->password, $user->password)) {
            $token = $user->createToken('APIToken')->accessToken;

            return response(['token_type' => 'Bearer','expires_in'=>'604799', 'access_token' => $token,'refresh_token' => $token],200);
        }else{
            return response(['error_message' => 'Incorrect Details. 
            Please try again'],401);
        }
    }

    
    public function socialLogin(Request $request)
    {
        // code...
    }
    public function userDetails(Request $request)
    {
        $user = $request->user();
        return response()->json(['data'=>$user]);
    }
    public function userFullDetails(Request $request)
    {
            $variable1 = "userFullDetails";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
       // $result  = '';/v1/userFullDetails
        $id = $request->user();
        return $id; 
        Log::info('User ID:- '. $id);
        $userDetails = RegisteredUser::on('mysql2')->with('userBalance','joinedLeagues','finalResult')->where('id',$id)->get();
        $userDetails = $userDetails->map(function($item){
            $item['totalchallenges'] = $item->joinedLeagues->count();
            $item['totalamountwon'] = $item->finalResult->sum('amount');
            if(isset($item->userBalance)){
                $item['walletamaount'] = round($item->userBalance->balance+$item->userBalance->winning+$item->userBalance->bonus,2);
                unset($item->userBalance);
            }else{
                $item['totalamountwon'] = 0;
            }
            unset($item->joinedLeagues);
            unset($item->finalResult);
            return $item;
        })->first();

        $msgg['id'] = $userDetails->id;
        $msgg['username'] = $userDetails->username;
        $msgg['mobile'] = $userDetails->mobile;
        $msgg['isdeposit'] = (int)$userDetails->checktrans;
        $msgg['totalreferverified'] = $userDetails->totalreferverified;
        $msgg['totalrefer'] = $userDetails->totalrefer;
        $msgg['totalreferuserdonetransaction'] = $userDetails->datatotalrefer;
        $msgg['city'] = $userDetails->city;
        $msgg['email'] = $userDetails->email;
        $msgg['pincode'] = $userDetails->pincode;
        $msgg['address'] = $userDetails->address;
        $msgg['userstatus'] = $userDetails->activation_status;
        $msgg['teamedited'] = $userDetails->teamedited;
        $msgg['isReferCodeEdited'] = $userDetails->isReferCodeEdited;
        $msgg['country'] = $userDetails->country;

        if($userDetails->team!=""){
            $msgg['teamfreeze'] = 1;
        }else{
            $msgg['teamfreeze'] = 0;
        }
        if($userDetails->dob!='0000-00-00' && $userDetails->dob!=''){
            $msgg['dob'] = date('d-M-Y',strtotime($userDetails->dob));
        }else{
            $msgg['dob']="";
        }
        if($userDetails->dob=='0000-00-00' || $userDetails->dob==''){
            $msgg['DayOfBirth'] = "";
            $msgg['MonthOfBirth'] = "";
            $msgg['YearOfBirth'] = "";
        }
        else{
            $msgg['DayOfBirth'] = date('d',strtotime($userDetails->dob));
            $msgg['MonthOfBirth'] = date('m',strtotime($userDetails->dob));
            $msgg['YearOfBirth'] = date('Y',strtotime($userDetails->dob));
        }
        $msgg['gender'] = $userDetails->gender;
        if($userDetails->image=="" || $userDetails->image=='null'){
            $msgg['image'] = url('images/playe21.png');
        }else{
            $msgg['image'] = url('/uploads/players/' . $userDetails->image);
        }
        $msgg['walletamaount'] = $userDetails->walletamaount;
        $msgg['verified'] = (int)$userDetails->userVerified;
        $msgg['activation_status'] = $userDetails->activation_status;
        $msgg['paytm_number'] = $userDetails->paytm_number;
        $msgg['state'] = ucwords($userDetails->state);
        $msgg['team'] = $userDetails->team;
        $msgg['email_verify'] = $userDetails->email_verify;
        $msgg['mobile_verify'] = $userDetails->mobile_verify;
        $msgg['bank_verify'] = $userDetails->bank_verify;
        if($userDetails->pan_verify==1){
            $msgg['dobfreeze'] = 1;
        }
        else{
            $msgg['dobfreeze'] = 0;
        }
        $msgg['pan_verify'] = $userDetails->pan_verify;
        $msgg['refercode'] = $userDetails->refercode;
        $msgg['totalchallenges'] = $userDetails ->totalchallenges;
        $msgg['totalwon'] = $userDetails->totalamountwon;
        if($userDetails->NetellerEmail == NULL){
            $usernetmail = '';
        }
        else{
            $usernetmail = $userDetails->NetellerEmail;
        }
        if($userDetails->SkrillEmail == NULL){
            $userskrillmail = '';
        }
        else{
            $userskrillmail = $userDetails->SkrillEmail;
        }
        $msgg['NetellerEmail'] = $usernetmail;
        $msgg['SkrillEmail'] = $userskrillmail;
        $msgg['refDownloadurl'] = "https://console.sportsinning.com/download/".$userDetails->refercode;
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($msgg);
    // }else{
    //     $Json[0]['status'] = '0';
    //     $Json[0]['data'] = 'Token Expired.';
    //     return response()->json($Json,400);
    // }
    }
    public function userFullDetails2(Request $request)
    {
        $userdata = $request->user();
        $id = $userdata->user_id;

        $totalbalances = 0;
        $verified = 0;

      
        // print_r($userdata);die;

        $findtotalbalanace = UserBalance::where('user_id', $id)->first();



        if (!empty($findtotalbalanace)) {

            $totalbalances = round($findtotalbalanace->balance + $findtotalbalanace->winning + $findtotalbalanace->bonus, 2);
        }
        if (!empty($userdata)) {
            if ($userdata->mobile_verify == 1 && $userdata->email_verify == 1 && $userdata->pan_verify == 1 && $userdata->bank_verify == 1) {

                $verified = 1;
            }



            $msgg['id'] = $userdata->id;

            $msgg['username'] = $userdata->username;

            $msgg['mobile'] = $userdata->mobile == 0 ? "" : $userdata->mobile;

            $msgg['email'] = $userdata->email;



            if ($userdata->dob != '0000-00-00') {

                $msgg['dob'] = ($userdata->dob == null || $userdata->dob == "" || $userdata->dob == "01-Jan-1970" || $userdata->dob == "1970-01-01") ? "" : $userdata->dob;
            } else {

                $msgg['dob'] = ($userdata->dob == null || $userdata->dob == "" || $userdata->dob == "01-Jan-1970" || $userdata->dob == "1970-01-01") ? "" : $userdata->dob;
            }

            if ($userdata->dob == '0000-00-00') {

                $msgg['DayOfBirth'] = "";

                $msgg['MonthOfBirth'] = "";

                $msgg['YearOfBirth'] = "";
            } else {

                $msgg['DayOfBirth'] = date('d', strtotime($userdata->dob));

                $msgg['MonthOfBirth'] = date('m', strtotime($userdata->dob));

                $msgg['YearOfBirth'] = date('Y', strtotime($userdata->dob));
            }

            $msgg['gender'] = $userdata->gender;



            if ($userdata->image == "") {

                $msgg['image'] = config('global.USERS_DIRECTORY_URL') . 'images/defaultimage.png';
            } else {

                $msgg['image'] = $userdata->image;
            }

            if ($userdata->address == "" || $userdata->address == 'null') {

                $msgg['address'] = "";
            } else {

                $msgg['address'] = $userdata->address;
            }

            if ($userdata->city == "" || $userdata->city == 'null') {

                $msgg['city'] = "";
            } else {

                $msgg['city'] = $userdata->city;
            }

            if ($userdata->pincode == "" || $userdata->pincode == 'null') {

                $msgg['pincode'] = "";
            } else {

                $msgg['pincode'] = $userdata->pincode;
            }

            $msgg['walletamaount'] = intval($totalbalances);

            $msgg['verified'] = $verified;

            $msgg['activation_status'] = $userdata->activation_status;

            $msgg['provider'] = $userdata->provider;

            $msgg['state'] = ucwords($userdata->state);

            $msgg['country'] = $userdata->country;

            $msgg['team'] = $userdata->team;

            $msgg['emailfreeze'] = 0;


            //changethis
            if ($userdata->team != "") {

                if ($userdata->is_team_updated === 1) {
                    $msgg['teamfreeze'] = 1;
                } else {
                    $msgg['teamfreeze'] = 0;
                }
            } else {

                $msgg['teamfreeze'] = 0;
            }

            if ($userdata->pan_verify == 1) {

                $msgg['statefreeze'] = 0;
            } else {

                $msgg['statefreeze'] = 0;
            }

            if ($userdata->mobile_verify == 1) {

                $msgg['mobilefreeze'] = 1;
            } else {

                $msgg['mobilefreeze'] = 0;
            }

            if ($userdata->pan_verify == 1) {

                $msgg['dobfreeze'] = 0;
            } else {

                $msgg['dobfreeze'] = 0;
            }

            if ($userdata->pan_verify == 1) {

                $msgg['namefreeze'] = 1;
            } else {

                $msgg['namefreeze'] = 0;
            }

            $msgg['refercode'] = $userdata->refercode;
        }


        $findchallenge = JoinedLeague::where('userid', $request->user_id)->count();

        $msgg['totalchallenges'] = $findchallenge;

        $findwinchallenge = FinalResult::where('userid', $request->user_id)->select(DB::raw('sum(amount) as totalwon'))->get();

        if (count($findwinchallenge)) {

            if ($findwinchallenge[0]->totalwon != "") {

                $msgg['totalwon'] = $findwinchallenge[0]->totalwon;
            } else {

                $msgg['totalwon'] = 0;
            }
        } else {

            $msgg['totalwon'] = 0;
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => ["value" => $msgg]]);
    }
    public function myBalance(Request $request)
    {

        $userdata = $request->user();

        $user_id = $userdata->id;
        
        $currentdate = $this->_date;

        $prevdate = date('Y-m-d', strtotime(Carbon::now()->subDays(15)));

        $findlastow = UserBalance::where('user_id', $user_id)->first();

        if (!empty($findlastow)) {

            $Json['balance'] = number_format((float)$findlastow->balance, 2, '.', '');

            $Json['royal_cash'] = number_format((float)$findlastow->royal_cash, 2, '.', '');

            $Json['winning'] = number_format((float)$findlastow->winning, 2, '.', '');

            $Json['bonus'] = number_format((float)$findlastow->bonus, 2, '.', '');

            $Json['total'] = number_format((float)$findlastow->balance + $findlastow->winning + $findlastow->bonus + $findlastow->royal_cash, 2, '.', '');

            $Json['totalamount'] = number_format((float)$findlastow->balance + $findlastow->winning + $findlastow->bonus + $findlastow->royal_cash, 2, '.', '');
            $Json['user_refer_code'] = $userdata->refercode;

            $expireamount = 0;

            // get to know about the expired bonus //
            $balancebnus = array();
       
            if (!empty($balancebnus)) {

                $totalbonus = 0;

                $consumedbnus = 0;

                $totalbonus = number_format((float)$balancebnus->bal_bonus_amt, 2, '.', '');

                $findconsumedbonus = Transaction::whereDate('created', '>=', $prevdate)->whereDate('created', '<', $currentdate)->where('userid', $user_id)->orderBy('id', 'DESC')->select('cons_bonus')->get();


                $Json['user_refer_code'] = $userdata->refercode;

                if (count($findconsumedbonus)) {

                    foreach ($findconsumedbonus as $bnfind) {

                        $consumedbnus += $bnfind->cons_bonus;
                    }
                }

                if ($consumedbnus < $totalbonus) {

                    $expireamount = $totalbonus - $consumedbnus;
                }
            }

            if ($expireamount > 0) {

                $Json['expireamount'] = intval($expireamount);
            } else {

                $Json['expireamount'] = 0;
            }


            $user = $userdata->first();
            $Json['mobile_verify'] = $user->mobile_verify;
            $Json['email_verify'] = $user->email_verify;
            $Json['bank_verify'] =  $user->bank_verify;
            $Json['pan_verify'] =   $user->pan_verify;

            // $Json['total_interest_earned'] = DB::table("extra_wallet_transaction_average")->where('user_id' , $user_id)->sum("interest_amount");
            $Json['total_interest_earned'] = $findlastow->royal_cash;
            $Json['total_interest_percent'] = "5";


            $JsonFinal[] = $Json;


            return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $JsonFinal]);

            die;
        } else {

            $Json['royal_cash'] = 0;

            $Json['balance'] = 0;

            $Json['winning'] = 0;

            $Json['bonus'] = 0;

            $Json['total'] = 0;

            $Json['totalamount'] = 0;

            $Json['user_refer_code'] = 0;

            $user = $userdata->where('id', $user_id)->first();
            $Json['mobile_verify'] = 0;
            $Json['email_verify'] = 0;
            $Json['bank_verify'] =  0;
            $Json['pan_verify'] =   0;


            $Json['total_interest_earned'] = ExtraTransactionAverage::where('user_id', $user_id)->sum("interest_amount");
            $Json['total_interest_percent'] = "5";

            $JsonFinal[] = $Json;

            return Response::json(["status" =>  config('global.STATUS_FAILURE'), "message" => "No Record Found.", "result" => []]);

            die;
        }
    }
    public function getOffersAndroid(Request $request)
    {


        $version = AndroidVersion::first()->version;

        $findoffers = Advertisement::orderBY('sort', 'DESC')->where('type', '!=', 'popup')->get();

        $unseen_noti = Notification::where('seen', 0)->where('userid', $request->user_id)->first();
        $noti = 0;
        if (!empty($unseen_noti)) {
            $noti = 1;
        } else {
            $noti = 0;
        }

        $Json = array();
     
        $url = config('global.BANNER_DIRECTORY_URL');
        // $url = $UPLOAD_DIRECTORY_URL;
        if (!$findoffers->isEmpty()) {

            $i = 0;

            foreach ($findoffers as $post) {

                $Json[$i]['id'] = $post->id;

                $Json[$i]['title'] = '';

                if (is_null($post->url)) {

                    $Json[$i]['link'] = "";
                } else {

                    $Json[$i]['link'] = $post->url;
                }



                $Json[$i]['image'] = $url . $post->image;
                $Json[$i]['type'] = @$post->type;
                $Json[$i]['offer_code'] = $post->offer_code;

                $i++;
            }
        }

        $visible_sport_arr = array();
        $object = new \stdClass();
        $object->sport_name = "CRICKET";
        $object->sport_key = "CRICKET";
        array_push($visible_sport_arr, $object);

        $object = new \stdClass();
        $object->sport_name = "KABADDI";
        $object->sport_key = "KABADDI";
        // array_push($visible_sport_arr, $object);

        // $object = new \stdClass();
        // $object->sport_name = "LIVE";
        // $object->sport_key = "LIVE";
        // array_push($visible_sport_arr ,$object);
        //
        // $object = new \stdClass();
        // $object->sport_name = "FOOTBALL";
        // $object->sport_key = "FOOTBALL";
        // array_push($visible_sport_arr, $object);

        // $object = new \stdClass();
        // $object->sport_name = "BASKETBALL";
        // $object->sport_key = "BASKETBALL";
        // array_push($visible_sport_arr ,$object);396720

        // if($request->user_id == 395008 || $request->user_id == 396720 || $request->user_id == 395018 || $request->user_id == 5053 || $request->user_id == 195372 || $request->user_id == 397117)
        if (1) {
        }

        $popup_status = 0;
        $popup_image = "";
        $popupBannerList = Advertisement::orderBY('id', 'DESC')->where('type', '=', 'popup')->first();
        if (!empty($popupBannerList) && isset($popupBannerList)) {
            if ($popupBannerList->type == 'popup') {
                $popup_image = $url . $popupBannerList->image;
                $popup_status = 1;
            }
        }


        $is_visible_affiliate = 0;
        $is_visible_promote = 0;
        $is_visible_promoter_requested = 0;
        $check = DB::table('registerusers')
            ->leftJoin('promoter_details', 'promoter_details.user_id', '=', 'registerusers.id')
            ->where('registerusers.id', $request->user_id)
            ->select('registerusers.is_yoububer', 'promoter_details.user_id')->first();

        if (@$check->is_yoububer == 1) {
            $is_visible_affiliate = 1;
            $is_visible_promote = 0;
        } else {
            $is_visible_affiliate = 0;
            $is_visible_promote = 1;
        }

        if (isset($check->user_id) && !empty($check->user_id)) {
            $is_visible_promoter_requested = 1;
        } else {
            $is_visible_promoter_requested = 0;
        }
        $is_visible_promoter_leaderboard = 0;
        if ($is_visible_affiliate == 1) {
            $is_visible_promoter_leaderboard = 1;
        }
        if ($request->has('version') && $request->has('package_name')) {
            $version = $request->version;
        }


        // $is_visible_promoter_leaderboard = 1;
        return Response::json([

            "status" => config('global.STATUS_SUCCESS'),

            "version" => (int)  $version,

            "app_download_url" => config('global.APP_URL'),
            "refer_url" => "https://admin.royal11.in/download/",

            "base_url" => config('global.BASE_URL'),
            "notification" => $noti,

            "api_base_url" => config('global.API_BASE_URL'),

            "version_code" => $version,
            "version_changes" => config('global.VERSIONCHANGE'),

            "popup_status" => $popup_status,

            "popup_image" => $popup_image,
            "is_maintenance" => 0,
            "is_visible_promoter_leaderboard" => !empty($is_visible_promoter_leaderboard) ? $is_visible_promoter_leaderboard : 0,
            "is_visible_affiliate" => $is_visible_affiliate,
            "is_visible_promote" => $is_visible_promote,
            "is_visible_promoter_requested" => $is_visible_promoter_requested,
            "visible_sports" => $visible_sport_arr,
            "result" => $Json
        ]);

        die;
    }
    public function getmatchlist(Request $request)
    {
        date_default_timezone_set("Asia/Kolkata");

        $geturl = config('globalBASE_URL');

        $aftertime = Carbon::now()->addDays(15);

        $beforetime = Carbon::now()->subDays(15);

        $locktime = Carbon::now()->addMinutes(0);

        $date = $this->_date;
    
        $sport_key = (isset($request->sport_key) ? $request->sport_key : config('global.CRICKET'));
        // echo $sport_key; exit;
        $sport_key_arr = explode(',', $sport_key);
        $sportType = Sport::whereIn('sport_key', $sport_key_arr)->get();
        $sportType_arr = json_decode(json_encode($sportType));
        $all_sport_keys = array_column($sportType_arr, 'id');
        $type = (isset($request->type) ? $request->type : "regular");
        if ($sport_key != config('global.CRICKET')) {
            $type = "regular";
        }
        // print_r($all_sport_keys); exit;
        $query = new Listmatch;


        if ($type == '2inning') {
            $query = $query->where('second_inning', "1");
        } else {
            $query = $query->where('second_inning', "0");
        }
        $findmatches = $query->leftjoin('series', 'listmatches.series', '=', 'series.id')

            ->leftJoin('match_playing11', 'match_playing11.match_key', '=', 'listmatches.matchkey')

            ->join('teams as t1', 't1.id', '=', 'listmatches.team1')->join('teams as t2', 't2.id', '=', 'listmatches.team2')->select(DB::raw('"' . $sport_key_arr[0] . '" AS sport_key'), 't1.logo as team1logo', 'match_playing11.player_ids', 't2.logo as team2logo', 't1.short_name as team1key', 't2.short_name as team2key', 'listmatches.id', 'listmatches.short_name', 'listmatches.series as seriesid', 'series.name as seriesname', 'listmatches.status', 'listmatches.name', 'listmatches.sport_type', 'listmatches.team1display', 'listmatches.team2display','listmatches.is_leaderboard', 'listmatches.start_date', 'series.name as seriesname', 'listmatches.start_date', 'listmatches.format', 'listmatches.matchkey', 'listmatches.final_status', 'listmatches.launch_status', 't1.team as team1_name', 't2.team as team2_name', 'listmatches.announcement', 'listmatches.toss', 'listmatches.mega_contest_prize', 'listmatches.banner_image')
            // ->where('listmatches.start_date', '>', $locktime)
            ->where(function ($q) {
                $q->where('listmatches.launch_status', 'launched')
                    ->orWhere('listmatches.is_release', 1);
            })
            ->whereIn('listmatches.sport_type',$all_sport_keys)
            ->where('listmatches.sport_type', $all_sport_keys)
            ->where('listmatches.series', '!=', '0')
            ->where('series.series_status', config('global.OPENED'))
            // ->groupBy('listmatches.matchkey')
            ->orderBY('listmatches.sort', 'ASC')
            ->orderBY('listmatches.start_date', 'ASC')
            ->take(20)->get();


        $date1 = date('Y-m-d H:i:s', strtotime('-24 hours', strtotime(date('Y-m-d H:i:s'))));


        $userid =  $data['userid'] = $request->user_id;

        $locktime = Carbon::now()->addMinutes(24);

        $sport_key = (isset($request->sport_key) ? $request->sport_key : config('global.CRICKET'));
        $sport_key_arr = explode(',', $sport_key);
        $sportType = Sport::whereIn('sport_key', $sport_key_arr)->get();
        $sportType_arr = json_decode(json_encode($sportType));

        $all_sport_keys = array_column($sportType_arr, 'id');


        
        // $findjoinedleauges = JoinTeam::join('listmatches','listmatches.matchkey','=','jointeam.matchkey')->join('series','series.id','=','listmatches.series')->join('teams as t1','t1.id','=','listmatches.team1')->join('teams as t2','t2.id','=','listmatches.team2')
        // // ->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')
        // ->leftJoin('joinedleauges','jointeam.id','=','joinedleauges.teamid')
        // ->where('jointeam.userid',$userid)
        // ->whereIn('listmatches.sport_type',$all_sport_keys)
        // ->where('listmatches.series','!=','0')
        // // ->where('matchchallenges.status','!=','canceled')
        // ->select('listmatches.id','listmatches.series as seriesid','series.name as seriesname','listmatches.matchkey','listmatches.name','listmatches.short_name','listmatches.team1','listmatches.team2','listmatches.team1display','listmatches.format','listmatches.team2display','listmatches.sport_type','listmatches.start_date','listmatches.status','t1.team_key as team1name','t2.team_key as team2name','listmatches.launch_status','listmatches.final_status','series.name as series','t1.logo as team1logo','t2.logo as team2logo')->selectRaw('COUNT(joinedleauges.userid) as total_joined')->orderBY('listmatches.start_date','DESC')->groupBy('jointeam.matchkey')->limit(150)->get();



        $findjoinedleauges = JoinTeam::
        join('listmatches', 'listmatches.matchkey', '=', 'jointeam.matchkey')->
        join('series', 'series.id', '=', 'listmatches.series')->
        join('teams as t1', 't1.id', '=', 'listmatches.team1')->join('teams as t2', 't2.id', '=', 'listmatches.team2')->
        // ->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')
        leftJoin('joinedleauges', 'jointeam.id', '=', 'joinedleauges.teamid')->
        where('jointeam.userid', $userid)->
        whereIn('listmatches.sport_type', $all_sport_keys)->
        where('listmatches.series', '!=', '0')->
        // ->where('matchchallenges.status','!=','canceled')
        // ->where('listmatches.status', '!=','notstarted')
        where('listmatches.start_date', '>', $date1)->
        select('listmatches.id', 'listmatches.series as seriesid', 'series.name as seriesname', 'listmatches.matchkey', 'listmatches.name', 'listmatches.short_name', 'listmatches.team1', 'listmatches.team2', 'listmatches.team1display', 'listmatches.format', 'listmatches.team2display', 'listmatches.sport_type', 'listmatches.start_date', 'listmatches.status', 't1.team as team1_name', 't2.team as team2_name', 'listmatches.launch_status', 'listmatches.final_status', 'series.name as series', 't1.logo as team1logo', 't2.logo as team2logo', 'listmatches.announcement', 'listmatches.toss')->
        // selectRaw('COUNT(joinedleauges.userid) as total_joined')->
        orderBY('listmatches.start_date', 'DESC')->
        // groupBy('jointeam.matchkey')->
        limit(150)->get();
      
        $completedmatches = array();
        $completedmatches = $findjoinedleauges;


        // finished and upcoming matches for user specific

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => MatchListResource::collection($findmatches), "users_matches" => MatchListResource::collection($completedmatches)]);
        die;
        // return Response::json(["status" => STATUS_SUCCESS,"result"=> MatchListResource::collection($findmatches)]);die;
    }
    public function getChallengesByCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required|exists:listmatches,matchkey'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }

        $entryfee = isset($request->entryfee) ? $request->entryfee : 0;

        $winning = isset($request->winning) ? $request->winning : 0;

        $contest_type = isset($request->contest_type) ? $request->contest_type : 0;

        $contest_size = isset($request->contest_size) ? $request->contest_size : 0;



        $sport_type = (isset($request->sport_key) ? $request->sport_key : config('global.CRICKET'));
        $sportType = DB::table('sport_types')->where('sport_key', $sport_type)->first();

        $url = config('global.BASE_URL');

        $matchkey = $request->matchkey;

        
        $matchDetails = DB::table('listmatches')->where('matchkey', $matchkey)->first();

        $userdata = $request->user();

        $user_id = $userdata->id;
        

        $joinedleauges = JoinedLeague::where('matchkey', $matchkey)->where('userid', $user_id)
            ->where('sport_type', $sportType->id)->select('challengeid', 'refercode')->groupBy('challengeid')->get();
        
        // $joinedleauges=DB::table('joinedleauges')->where('matchkey',$matchkey)->where('userid',$user_id)->select('challengeid')->get();

        $challenge_arr = array();

        foreach ($joinedleauges as $key => $value) {

            $challenge_arr[] = $value->challengeid;
        }

      
        $return_data['categories'] = ChallengeCategory::where('status', 1)->orderBY('sort_order', 'ASC')->get();

        $categories = array();

        foreach ($return_data['categories'] as $key => $value) {

            $categories[] = $value->id;
        }


        // return ($categories);die;
        /* Get Challenges */

        if (Cache::has('challenges_for_' . $sportType->id . '_' . $matchkey)) {

            $allchallenges = Cache::get('challenges_for_' . $sportType->id . '_' . $matchkey);
        } else {

            $allchallenges = Cache::remember('challenges_for_' . $sportType->id . '_' . $matchkey, 0, function () use ($matchkey, $categories, $sportType, $user_id) {

                $query = DB::table('matchchallenges');

                /////////////   FILTERS CONTESTS BY ENTRYFEE,WINNING,CONTEST_TYPE,CONTEST_SIZE     ////////////////

                if (isset($entryfee)) {

                    if ($entryfee = 1) {

                        $query->where('entryfee', '>', 0);

                        $query->where('entryfee', '<', 101);
                    } elseif ($entryfee = 2) {

                        $query->where('entryfee', '>', 100);

                        $query->where('entryfee', '<', 1001);
                    } elseif ($entryfee = 3) {

                        $query->where('entryfee', '>', 1000);

                        $query->where('entryfee', '<', 5001);
                    } elseif ($entryfee = 4) {

                        $query->where('entryfee', '>', 5000);
                    }
                }
                //Win Amount Filter

                if (isset($winning)) {

                    if ($winning = 1) {

                        $query->where('win_amount', '>', 0);

                        $query->where('win_amount', '<', 1001);
                    } elseif ($winning = 2) {

                        $query->where('win_amount', '>', 1000);

                        $query->where('win_amount', '<', 10001);
                    } elseif ($winning = 3) {

                        $query->where('win_amount', '>', 10000);

                        $query->where('win_amount', '<', 50001);
                    } elseif ($winning = 4) {

                        $query->where('win_amount', '>', 50000);
                    }
                }



                //Contest Type Filter

                if (isset($contest_type)) {

                    if ($contest_type = 1) {

                        $query->where('multi_entry', 1);
                    } elseif ($contest_type = 2) {

                        $query->where('confirmed_challenge', 1);
                    }
                }



                //Contest Size Filter

                if (isset($contest_size)) {

                    if ($contest_size = 1) {

                        $query->where('maximum_user', 2);
                    } elseif ($contest_size = 2) {

                        $query->where('maximum_user', '>', 2);

                        $query->where('maximum_user', '<', 11);
                    } elseif ($contest_size = 3) {

                        $query->where('maximum_user', '>', 10);

                        $query->where('maximum_user', '<', 21);
                    } elseif ($contest_size = 4) {

                        $query->where('maximum_user', '>', 20);

                        $query->where('maximum_user', '<', 100);
                    } elseif ($contest_size = 5) {

                        $query->where('maximum_user', '>', 100);

                        $query->where('maximum_user', '<', 1001);
                    } elseif ($contest_size = 6) {

                        $query->where('maximum_user', '>', 1000);

                        $query->where('maximum_user', '<', 10001);
                    } elseif ($contest_size = 7) {

                        $query->where('maximum_user', '>', 10000);
                    }
                }
                $query->where('matchchallenges.matchkey', $matchkey)
                    ->where('status', config('global.OPENED'))
                    ->where('sport_type', $sportType->id)
                    ->whereRaw('((SELECT COUNT(id) FROM joinedleauges WHERE challengeid = matchchallenges.id AND userid = "' . $user_id . '") = 0 OR matchchallenges.multi_entry = 1)');
                $query->where('created_by', '<', '1');
                // $query->where('grand','!=','1');

                // $query->where('marathon','!=','1');
                // $query->where('is_private',0);



                /*$query->select(DB::raw('SUM(matchpricecards.winners) as winners'),'matchchallenges.*' , DB::raw('(SELECT IF(COUNT(*) > 0, 1, 0) FROM user_favourite_contest WHERE user_id = '.$user_id.' and challenge_id = matchchallenges.real_challenge_id) as is_selected'));*/
                //addedd
                $query->select(DB::raw('SUM(matchpricecards.winners) as winners,MAX(CAST(matchpricecards.price as UNSIGNED)) as first_rank_prize, (SELECT COUNT(id) FROM joinedleauges WHERE challengeid = matchchallenges.id AND userid = "' . $user_id . '") AS user_joined_count'), 'matchchallenges.*');
                //end added
                $query->leftJoin('matchpricecards', 'matchchallenges.id', '=', 'matchpricecards.challenge_id');

                $query_data = $query


                    //nirmal@rg please uncomment below line

                    // ->whereIn('challenge_category_id', $categories)
                    ->groupBy('matchchallenges.id')->orderBY('show_on_top', 'DESC')->orderBY('entryfee', 'ASC')->get();

                return $query_data;
            });
        }

        $Json = array();
        $i = 0;

        // return($allchallenges);die;



        foreach ($allchallenges as $challenege) {

            $Json[$i]['id'] = $challenege->id;

            if ($challenege->name == "") {

                if ($challenege->win_amount == 0) {

                    $Json[$i]['name']  = 'Net practice';
                } else {

                    $Json[$i]['name']  = 'Win Rs.' . $challenege->win_amount;
                }
            } else {

                $Json[$i]['name'] = ucwords($challenege->name);
            }

            //$Json[$i]['is_selected'] = $challenege->is_selected;
            $Json[$i]['entryfee'] = round($challenege->entryfee);
            $Json[$i]['announcement'] = !empty($matchDetails->announcement) ? $matchDetails->announcement : '';
            $Json[$i]['win_amount'] = $challenege->win_amount;

            $Json[$i]['maximum_user'] = $challenege->maximum_user;

            $Json[$i]['challenge_type'] = $challenege->challenge_type;

            $Json[$i]['winning_percentage'] = $challenege->winning_percentage;


            $Json[$i]['matchkey'] = $challenege->matchkey;



            // $Json[$i]['is_gadget'] = 0;
            // $Json[$i]['gadget_image'] = "https://dev-admin.kuberafantasy.live/uploads/teams/kubera-team-93941";

            $Json[$i]['is_gadget'] = $challenege->is_gadgets;
            $Json[$i]['gadget_image'] = config('global.ADMINURL') . $challenege->gadgets_image;
            // $Json[$i]['gadget_text'] = $challenege->gadget_text;


            if ($challenege->id == '425885' || $challenege->id == '426892') {
                $Json[$i]['is_free'] = !empty($challenege->is_free) ? $challenege->is_free : 1;
            } else {
                $Json[$i]['is_free'] = !empty($challenege->is_free) ? $challenege->is_free : 0;
            }
            //  $Json[$i]['is_free'] = !empty($challenege->is_free) ? $challenege->is_free : 0;

            $Json[$i]['dis_price'] = (string) $challenege->dis_price;

            $Json[$i]['status'] = 1;

            // $Json[$i]['first_rank_prize'] = Helpers::rankOneAmount($challenege->id,$challenege->matchkey);
            $Json[$i]['first_rank_prize'] = !empty($challenege->first_rank_prize) ? $challenege->first_rank_prize : 0;



            $Json[$i]['joinedusers'] = $challenege->joinedusers;

            $Json[$i]['bonus_percent'] = $challenege->bonus_precent . "%";

            $Json[$i]['multi_entry'] = $challenege->multi_entry;
            $Json[$i]['max_multi_entry_user'] = $challenege->max_team_limit;

            $Json[$i]['confirmed_challenge'] = $challenege->confirmed_challenge;
            $Json[$i]['user_joined_count'] = $challenege->user_joined_count ? $challenege->user_joined_count : 0;


            if ($challenege->maximum_user == 0) {

                $joinper = 0;
            } else {

                $joinper = ($challenege->joinedusers / $challenege->maximum_user) * 100;
            }

            $Json[$i]['getjoinedpercentage'] = number_format($joinper, 0);



            $Json[$i]['is_running'] = $challenege->is_running;

            $Json[$i]['is_bonus'] = $this->findIfBonus($challenege);

            //for fav contest display in categories api
            //$Json[$i]['is_fav_contest']=$challenege->is_selected;
            // $Json[$i]['is_fav_contest']=0;
            $Json[$i]['is_fav_visible'] = 1;
            //$Json[$i]['real_challenge_id']=$challenege->real_challenge_id;

            //end for fav contest display in categories api

            // $Json[$i]['bonus_precent'] = $challenege->bonus_precent;

            $Json[$i]['isselected'] = false;

            $Json[$i]['isselectedid'] = "";

            $Json[$i]['challenge_category_id'] = $challenege->challenge_category_id;

            //$joinedleauges=DB::table('joinedleauges')->where('challengeid',$challenege->id)->where('userid',$user_id)->get();

            if (!empty($challenge_arr)) {

                $counted_val = array_count_values($challenge_arr);

                if ($challenege->multi_entry == 1 && isset($counted_val[$challenege->id]) && $counted_val[$challenege->id] < 6) {



                    $Json[$i]['isselected'] = false;
                    $Json[$i]['isjoined'] = true;

                    // $refercode = JoinedLeague::where('userid', $user_id)->where('challengeid', $challenege->id)->first();

                    if (!empty($refercode)) {

                        $Json[$i]['refercode'] = $refercode->refercode;
                    } else {

                        $Json[$i]['refercode'] = "";
                    }
                } else {

                    $Json[$i]['isselected'] = false;

                    $Json[$i]['refercode'] = "";
                }
            } else {
            }

            $winners = 0;

            if ($challenege->challenge_type == 'money') {

                //$winners=DB::table('matchpricecards')->where('matchkey',$challenege->matchkey)->where('challenge_id',$challenege->id)->sum('winners');

                $Json[$i]['totalwinners'] = $challenege->winners ? $challenege->winners : "0";
            } else {

                $Json[$i]['price_card'] = array();
            }

            $i++;
        }




        $fav_contest_arr = array();
        $data = array();

        foreach ($Json as $challenge) {
            // if($challenge['is_selected'] == 0){
            $data[$challenge['challenge_category_id']][] = $challenge;
            // }else{
            // array_push($fav_contest_arr, $challenge);
            // }
        }

        // print_r($fav_contest_arr);exit;

        // print_r($return_data['categories']);exit;
        // var_dump($return_data['categories']);exit;


        foreach ($return_data['categories'] as $key2 => $value2) {
            // print_r($value2->id);



            $leagues = @$data[$value2->id] ? $data[$value2->id] : array();
            if ($value2->id == 9 || $value2->id == 11 || $value2->id == 21) {


                $leagues_news = array_column($leagues, 'entryfee');

                array_multisort($leagues_news, SORT_DESC, $leagues);
            }
            // $leagues = @$data[$value2->id] ? collect($data[$value2->id])->sortByDesc($value2->entryfee)->toArray() : array();
            // $leagues = collect($leagues)->sortByDesc("entryfee")->toArray();
            // if($value2->id == 1000){
            // var_dump($data);exit;
            // }
            // print_r($leagues);
            // exit;

            if (empty($leagues)) {

                unset($return_data['categories'][$key2]);
            } else {

                $return_data['categories'][$key2]->leagues = array_slice($leagues, 0, 4);




                $return_data['categories'][$key2]->total_category_leagues = count($leagues) - count($return_data['categories'][$key2]->leagues);



                $return_data['categories'][$key2]->contest_image_url = config('global.UPLOAD_DIRECTORY_URL') . 'categories/' . $value2->contest_type_image;
            }
        }


        /* Get Challenges */

        // var_dump($return_data['categories']);exit;


        if (!empty($fav_contest_arr)) {

            $fav_obj = array();
            $fav_obj['id']  = 1010101010;
            $fav_obj['name'] = 'Favourite Contest !';
            $fav_obj['sport_type'] = $sportType->id;
            $fav_obj['contest_sub_text'] = 'Users Fav Contest';
            $fav_obj['contest_type_image'] = 'category-image-5287.png';
            $fav_obj['sort_order'] = 0;
            $fav_obj['status'] = 1;
            $fav_obj['leagues'] = $fav_contest_arr;
            // foreach ($fav_contest_arr as $key => $value_arr) {
            //   print_r($value_arr);exit;
            // }
            // array_push($fav_obj->leagues , $fav_contest_arr);
            $data[0][] = $fav_contest_arr;

            $return_data['categories']->prepend($fav_obj);
        }

        $return_data['categories'] = array_values(json_decode(json_encode($return_data['categories']), true));
        $return_data['user_teams'] = JoinTeam::where('userid', $request->user_id)->where('sport_type', $sportType->id)->where('matchkey', $request->matchkey)->count();

        // $return_data['joined_leagues'] = JoinedLeague::where('userid',$request->user_id)->where('matchkey',$request->matchkey)->where('sport_type',$sportType->id)->groupBy('challengeid')->count();
        $return_data['joined_leagues'] = count(JoinedLeague::where('userid', $request->user_id)->where('sport_type', $sportType->id)->where('matchkey', $request->matchkey)->groupBy('challengeid')->get());
        if (Cache::has('total_challenge_' . $sportType->id . '_' . $matchkey)) {

            $allchallenges = Cache::get('total_challenge_' . $sportType->id . '_' . $matchkey);
        } else {

            $allchallenges = Cache::remember('total_challenge_' . $sportType->id . '_' . $matchkey, 0, function () use ($matchkey, $sportType) {




                $query = DB::table('matchchallenges');

                $query->where('matchkey', $matchkey);
                $query->where('grand', '!=', '1');

                $query->where('marathon', '!=', '1');
                $query->where('sport_type', $sportType->id);



                $query_data = $query->where('status', config('global.OPENED'))->count();

                return $query_data;
            });
        }

        $return_data['total_contest'] = $allchallenges;


        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $return_data]);
    }
    public function getplayerlist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required|exists:listmatches,matchkey'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $matchkey = $request->matchkey;
        $sport_type = (isset($request->sport_key) ? $request->sport_key : config('global.CRICKET'));
        $sportType = DB::table('sport_types')->where('sport_key', $sport_type)->first();
        // var_dump($sportType);exit;
        $Json = array();

        $findmatch = ListMatch::where('listmatches.matchkey', $matchkey)->where('listmatches.sport_type', $sportType->id)->join('teams as t1', 't1.id', '=', 'listmatches.team1')
            ->join('teams as t2', 't2.id', '=', 'listmatches.team2')
            ->select('listmatches.team1', 'listmatches.series', 'listmatches.team2', 't1.short_name as team1display', 't2.short_name as team2display', 't1.color as team1color', 't2.color as team2color', 'listmatches.start_date')->first();

        if (!empty($findmatch)) {
            $team1 = $findmatch->team1;
            $team2 = $findmatch->team2;
            $getseries = $findmatch->series;
            $allmatchkey = array();
            // $findallmatches = ListMatch::where('series',$getseries)->select('listmatches.matchkey')->get();
            if ($getseries == 448) {
                $findallmatches = ListMatch::whereIn('series', array(448, 449))->select('listmatches.matchkey')->get();
            } else {
                $findallmatches = ListMatch::where('series', $getseries)->select('listmatches.matchkey')->get();
            }

            if (!empty($findallmatches)) {
                foreach ($findallmatches as $matches) {
                    $allmatchkey[] = $matches->matchkey;
                }
            }

            // return ($allmatchkey); 
            // die;

            $players_points = ResultPoint::whereIn('matchkey', $allmatchkey)->select(DB::raw('SUM(total) as totalpoints, playerid'))->groupBy('playerid')->get();

            $points = array();

            foreach ($players_points as $key => $value) {

                $points[$value->playerid] = $value->totalpoints;
            }

            // print_r($players_points); exit;



            $playing11 = array();

            $getcurrentdate = $this->getDateCommon();

            $tosstime = date('Y-m-d H:i:s', strtotime('-100 minutes', strtotime($findmatch->start_date)));

            $playing11 = 0;

            if ($getcurrentdate > $tosstime) {

                $find_playing_11 = DB::table('match_playing11')->where('match_key', $matchkey)->first();

                if (empty($find_playing_11)) {

                    $playing11 = array();
                    // $playing11 = $this->get_playing_11($matchkey);



                } else {

                    $playing11 = unserialize($find_playing_11->player_ids);
                }

                $playing11 = implode(',', $playing11);
            }

            $findpplayers = MatchPlayer::where('matchkey', $matchkey)
                ->where('matchplayers.sport_type', $sportType->id)
                ->where('players.sport_type', $sportType->id)
                ->where('playerdetails.sport_type', $sportType->id)
                ->join('players', 'matchplayers.playerid', '=', 'players.id')

                ->join('playerdetails', 'players.player_key', '=', 'playerdetails.player_key')

                ->select(DB::raw($team1 . ' AS team1,' . $team2 . ' AS team2,"' . $playing11 . '" AS playing, "' . $findmatch->team1display . '" AS team1display, "' . $findmatch->team2display . '" AS team2display, "' . $findmatch->team1color . '" AS team1color, "' . $findmatch->team2color . '" AS team2color'), 'players.team', 'matchplayers.matchkey', 'matchplayers.role as playerrole', 'matchplayers.credit as playercredit', 'matchplayers.role', 'players.player_name as playername', 'players.id as pid', 'players.points as points', 'playerdetails.player_key as playerkey', 'playerdetails.image as image', 'matchplayers.selected_percent', 'matchplayers.selected_captain_percent', 'matchplayers.selected_vicecaptain_percent', 'matchplayers.last_match_played')->orderBy('matchplayers.credit', 'DESC')->groupBy('players.id')->get();

         
            if (!empty($findpplayers)) {

                $i = 0;

                /*$total_teams = JoinTeam::where('matchkey', $matchkey)->select(DB::raw("COUNT(id) as total_count"))->get();

                $totalTeams = $total_teams[0]->total_count;*/



                foreach ($findpplayers as $key => $value) {

                    $findpplayers[$key]->series_points = $points;
                }



                // print_r($findpplayers);die;


                $lineupText = 'Lineup feature is for your convenience. Please do due research before creating team.';
                $is_visible_lineup = 1;
                return Response::json([
                    "status" => config('global.STATUS_SUCCESS'), "message" => "",
                    "is_visible_lineup" => $is_visible_lineup,
                    "lineup_text" => $lineupText,
                    "result" => MatchPlayerResource::collection($findpplayers), 'limit' => $this->_playerLimit[$sport_type]
                ]);
                die;
            }
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $Json]);

        die;
         
    }
    public function createTeam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required|exists:listmatches,matchkey',
            'players' => 'required',
            'vicecaptain' => 'required',
            'captain' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $userdata = $request->user();
        
        $getteamid = 0;

        $getteamid = $request->teamid;

        $userid = $userdata->id;

        $matchkey = $request->matchkey;

        $players = $request->players;
        $playersarray = array_filter(explode(',', $players));

        $vicecaptain = @$request->vicecaptain ? $request->vicecaptain : 0;

        $captain = $request->captain;
        $Json = array();
        if ($vicecaptain == $captain) {
            $Json['playerlimit'] = 0;
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Invalid Team6", "result" => $Json]);
            die;
        }

        if (!in_array($vicecaptain, $playersarray)) {
            $Json['playerlimit'] = 0;
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Invalid Team7", "result" => $Json]);
            die;
        }

        if (!in_array($captain, $playersarray)) {
            $Json['playerlimit'] = 0;
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Invalid Team7", "result" => $Json]);
            die;
        }

        $teamid_exist = JoinTeam::find($getteamid);

        $sport_type = (isset($request->sport_key) ? $request->sport_key : 'CRICKET');
        $sportType = DB::table('sport_types')->where('sport_key', $sport_type)->first();
        $playerLimit = $this->_playerLimit[$sport_type];
        $json = $Json = array();

        $team1 = 0;
        $team2 = 0;
        $all_players = DB::table('listmatches')->join('matchplayers', 'matchplayers.matchkey', 'listmatches.matchkey')
            ->join('players', 'players.id', '=', 'matchplayers.playerid')
            ->where('matchplayers.matchkey', $matchkey)
            ->where('matchplayers.sport_type', 1)
            ->where('listmatches.sport_type', 1)
            ->whereIn('players.id', $playersarray)
            ->select('players.team', 'matchplayers.role', 'listmatches.team1', 'listmatches.team2')
            ->groupBy('players.id')
            ->get();
        $all_players_arr = array();
        // var_dump($all_players);exit;

        foreach ($all_players as $key => $value) {
            if ($value->team == $value->team1) {
                $team1++;
            } else if ($value->team == $value->team2) {
                $team2++;
            }
            $all_players_arr[$value->role] = $value;
        }


        if ($team1 > 7) {
            $Json['playerlimit'] = 0;
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Invalid Team1", "result" => $Json]);
            die;
        }

        if ($team2 > 7) {
            $Json['playerlimit'] = 0;
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Invalid Team2", "result" => $Json]);
            die;
        }

        // echo $limitArr['maxplayers']."<br>";
        // echo $team1 + $team2;
        // exit;
        if (($team1 + $team2) != 11) {
            $Json['playerlimit'] = 0;
            // return Response::json(["status" => STATUS_FAILURE,"message"=>"Invalid Team3","result"=>$Json]);
            // die;
        }

        //Code By Keshav
        $teamDataa = JoinTeam::where('userid', $userid)->where('matchkey', $matchkey)->where('sport_type', $sportType->id)->get();
        // $checkPlayer[]  = 1;
        if (!$teamDataa->isEmpty()) {
            $checkPlayer  = [];
            if ($teamid_exist) {
                // echo 1; exit;
                foreach ($teamDataa as $playerKey => $playerTeams) {
                    $isPlayer = [];
                    if (count($teamDataa) > 1) {
                        if ($teamid_exist->id != $playerTeams->id) {
                            // pr($playerTeams);
                            if (!empty($playerTeams->players)) {
                                $players2 = array_filter(explode(',', $playerTeams->players));
                                foreach ($players2 as $playerDetail) {
                                    if (in_array($playerDetail, $playersarray) and $playerTeams->vicecaptain == $vicecaptain and $playerTeams->captain == $captain) {
                                        $isPlayer[] = 1;
                                    } else {
                                        $isPlayer[] = 0;
                                    }
                                }
                            }

                            if (in_array(0, $isPlayer)) {
                                $checkPlayer[$playerKey]  = 1;
                            } else {
                                $checkPlayer[$playerKey]  = 0;
                            }
                        }
                        if (in_array(0, $checkPlayer)) {


                            return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Can't create same team multiple time."]);
                        } else {
                        }
                    } else {
                        $checkPlayer[0] = 1;
                    }
                }
            } else { //echo 1; exit;
                foreach ($teamDataa as $playerKey => $playerTeams) {
                    $isPlayer = [];
                    if (!empty($playerTeams->players)) {
                        $players2 = array_filter(explode(',', $playerTeams->players));
                        foreach ($players2 as $playerDetail) {
                            if (in_array($playerDetail, $playersarray) and $playerTeams->vicecaptain == $vicecaptain and $playerTeams->captain == $captain) {
                                $isPlayer[] = 1;
                            } else {
                                $isPlayer[] = 0;
                            }
                        }
                    } //print_r($isPlayer); exit;

                    // if(in_array(0,$isPlayer))
                    if (in_array(0, $isPlayer)) {
                        $checkPlayer[$playerKey]  = 1;
                    } else {
                        $checkPlayer[$playerKey]  = 0;
                    }
                }
                // print_r($checkPlayer); exit;
                if (in_array(0, $checkPlayer)) {


                    return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Can't create same team multiple time."]);
                } else {
                }
            }
        }


        //Code end by keshav

        if (!empty($teamid_exist)) {

            $teamnumber = $teamid_exist->teamnumber;
        } else {

            $check_users_data = JoinTeam::where('userid', $userid)->where('sport_type', $sportType->id)->where('matchkey', $matchkey)->get();

            $teamnumber = count($check_users_data);

            if ($teamnumber + 1 >= config('global.MAX_TEAM_LIMIT')) {

                $Json['creditstatus'] = "could not create team.";

                return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "You have reached maximum limit of creating team.", "result" => $Json]);
            }
        }



        $a = $playersarray;

        $playersarray =  array_unique($a);

        if (count($playersarray) != $playerLimit['maxplayers']) {
            $Json['playerlimit'] = 0;
            return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Total player limit is " . $playerLimit['maxplayers'], "result" => $Json]);

            die;
        }

        //  if(count($playersarray)!=11) {
        //   $Json['creditstatus'] = 0;
        //   return Response::json(["status" => STATUS_FAILURE,"message"=>"Please select 11 players","result"=>$Json]);

        //     die;
        // }


        $findallplayerdetails = MatchPlayer::whereIn('playerid', $playersarray)->where('matchkey', $matchkey)->sum('credit');

        if (!empty($findallplayerdetails)) {

            $allc = 0;

            // if($findallplayerdetails>100){

            //   $Json['creditstatus'] = 0;

            //   return Response::json(["status" => STATUS_SUCCESS,"message"=>"Credits more than 100","result"=>$Json]);

            //   die;

            // }

            if ($findallplayerdetails > $playerLimit['total_credits']) {

                $Json['creditstatus'] = 0;

                return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Players more than " . $playerLimit['total_credits'], "result" => $Json]);

                die;
            }
        }

        $findmatchdetails = ListMatch::where('matchkey', $matchkey)->where('sport_type', $sportType->id)->select('start_date', 'name')->first();

        if (!empty($findmatchdetails)) {

            $getcurrentdate = $this->getDateCommon();

            $matchremainingdate = date('Y-m-d H:i:s', strtotime('-0 minutes', strtotime($findmatchdetails->start_date)));

            if ($getcurrentdate > $matchremainingdate) {

                $Json['message'] = 'Match is closed';

                return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Match is closed", "result" => $Json]);

                die;
            }
        }

        $json['marathonstatus'] = 0;

        $data['userid'] = $userid;

        $data['matchkey'] = $matchkey;

        $data['teamnumber'] = $teamnumber;

        $data['players'] = $players;

        $data['vicecaptain'] = $vicecaptain;

        $data['captain'] = $captain;

        $data['sport_type'] =  $sportType->id;

        if (!empty($teamid_exist)) {

            $get_team_row = JoinTeam::where('id', $teamid_exist->id)->where('userid', $userid)->first();
            if (!empty($get_team_row)) {
                $get_team_row->players = $players;

                $get_team_row->vicecaptain = $vicecaptain;

                $get_team_row->captain = $captain;

                $get_team_row->save();
            } else {
                $myfile = fopen(base_path() . "/test.txt", "a") or die("Unable to open file!");

                $txt = json_encode($request->all()) . "John Doe\n";

                fwrite($myfile, $txt);
                exit;
            }
        } else {

            $findlastteam = JoinTeam::where('userid', $userid)->where('matchkey', $matchkey)->where('sport_type', $sportType->id)->orderBy('teamnumber', 'DESC')->select('teamnumber')->first();

            if (!empty($findlastteam)) {

                $finnewteamnumber = $findlastteam->teamnumber + 1;

                if ($finnewteamnumber < config('global.NEW_TEAM_NUMBER_AFTER_MAX')) {

                    $data['teamnumber'] = $finnewteamnumber;
                }
            } else {

                $data['teamnumber'] = 1;
            }
            if ($data['teamnumber'] <= config('global.NEW_TEAM_NUMBER_AFTER_MAX')) {

                $getteamid = JoinTeam::insertGetId($data);
              

                // check for marathon//

                if ($teamnumber == 1) {

                    $matchkey = $request->matchkey;

                    $user_id = $request->userid;

                    $teamid = $getteamid;

                    $findmatchseries = ListMatch::where('matchkey', $matchkey)->where('sport_type', $sportType->id)->select('series')->first();

                    if (!empty($findmatchseries)) {

                        $findmatchchallenges = array();
                        // $findmatchchallenges = MatchChallenge::where('series_id',$findmatchseries->series)->where('marathon',1)->get();

                        $mtchch = array();

                        if (count($findmatchchallenges)) {

                            foreach ($findmatchchallenges as $ch) {

                                $mtchch[] = $ch->id;
                            }
                        }

                        // $findmatchchallenge = MatchChallenge::where('series_id',$findmatchseries->series)->where('marathon',1)->where('matchkey',$matchkey)->first();
                        $findmatchchallenge = array();

                        if (!empty($findmatchchallenge)) {

                            $findjoinedleauges = JoinedLeague::whereIn('joinedleauges.challengeid', $mtchch)->where('userid', $userid)->where('challengeid', '!=', $findmatchchallenge->id)->get();

                            if (count($findjoinedleauges)) {

                                $refercode = $characters = config('global.ALL_CHARS_STRING') . config('global.SINGLE_NUMBERS_IN_STRING');

                                $refercode = '';

                                $max = strlen($characters) - 1;

                                for ($i = 0; $i < 6; $i++) {

                                    $refercode .= $characters[mt_rand(0, $max)];
                                }

                                $jdata['refercode'] = $refercode . rand(100, 999);

                                $jdata['matchkey'] =  $request->matchkey;

                                $jdata['userid'] =  $request->userid;

                                $jdata['sport_type'] =  $sportType->id;

                                $teamid =  $jdata['teamid'] = $getteamid;

                                $challengeid =  $jdata['challengeid'] = $findmatchchallenge->id;

                                $getinsertid = JoinedLeague::insertGetId($jdata);


                                $json['marathonstatus'] = 1;
                            }
                        }
                    }
                }
            }

            // end for marathon//

        }

        $json['status'] = 1;

        $json['teamid'] = $getteamid;

        //&& $request->userid == 401232
        if (isset($request->teamid) && $request->matchkey == '52694') {
            $this->createTeamHook($request);
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Team created successfully.", "result" => $json]);

        die;
    }
    public function notificationdata(Request $request)
    {
            $userid = $request->user()->id;
            $notify = DB::table('pushnotification')
                ->where(function ($q) use ($userid) {
                    $q->where('userid', $userid)->orWhere('type', '=', 'all');
                })
                ->limit(20)
                ->orderBy('id', 'Desc')
                ->get();
            $i = 0;
            $Json = array();
            if (!empty($notify)) {
                foreach ($notify as $val) {
                    $Json[$i]['userid'] = $userid;
                    $Json[$i]['type'] = $val->type;
                    $Json[$i]['title'] = $val->title;
                    $Json[$i]['message'] = $val->message;
                    $Json[$i]['time'] = $val->created_at;
                    $i++;
                }
            }
            else{
                $Json[0]['status'] = '0';
                $Json[0]['data'] = 'No Record Found';
            }
            return response()->json($Json);
    }
    public function joinleague(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'challengeid' => 'required|exists:matchchallenges,id',
            'teamid' => 'required|exists:jointeam,id',
            
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $myfile = fopen("joinleague.txt", "a") or die("Unable to open file!");
        $txt = json_encode($request->all())."John Doe\n";
        fwrite($myfile, $txt);
        fclose($myfile);
        // exit;
        // Helpers::check_request($request->user_id, $_SERVER);

        $userdata = $request->user();
        $sport_type = (isset($request->sport_key) ? $request->sport_key : 'cricket');
        $sportType = DB::table('sport_types')->where('sport_key', $sport_type)->first();

        $matchkey = $data['matchkey'] =  $request->matchkey;

        $matchkey_data = MatchChallenge::where('id', $request->challengeid)->first();

        $matchkey = $matchkey_data->matchkey;

    

        $userid =  $userdata->id;
        $new_challenge_id = 0;

    

        $listmatchestartdate = DB::table('listmatches')->where('matchkey', $matchkey)->where('sport_type', $sportType->id)->select('start_date')->first();

        $getcurrentdate = date('Y-m-d H:i:s');

        $matchremainingdate = @$listmatchestartdate->start_date;



        if ($getcurrentdate > $matchremainingdate) {

            $Json[0]['message'] = 'Match closed';

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "new_challenge_id" => $new_challenge_id]);

            die;

            // echo json_encode($Json);die;

        }

        $challengeid =  $data['challengeid'] = $request->challengeid;

        $teamids =  array_filter(explode(',', $request->teamid));
        // $teamid =  $data['teamid'] = $teamid[0];

        $Json = array();

        // // New condition for max join limit

        // $challange_info = DB::table('matchchallenges')->where('id',$challengeid)->first();

        // $max_joined = $challange_info->maximum_user;

        // $cur_joined = $challange_info->joinedusers;



        // if($max_joined <= $cur_joined) {

        //  $Json[0]['message'] = 'League already full.';

        //  echo json_encode($Json);die;

        // }

        // // New condition for max join limit

        if (count($teamids)  < 1) {
            $Json[0]['message'] = 'There is some error, Please select team again';
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message']]);
            die;
        }

        $getJoinTeam = DB::table('jointeam')->where('matchkey', $matchkey)->where('userid', $userid)->whereIn('id', $teamids)->count();

        if (count($teamids) != $getJoinTeam) {
            $Json[0]['message'] = 'There is some error, some team is not exist on system';
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "new_challenge_id" => $new_challenge_id]);
            die;
        }

        $userdetailsfind = DB::table('registerusers')->where('id', $userid)->where('activation_status', '!=', 'deactivated')->select('username', 'email', 'state')->first();

        if (empty($userdetailsfind)) {

            $Json[0]['message'] = 'There is some error please login again.';

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "new_challenge_id" => $new_challenge_id]);

            die;

            // echo json_encode($Json);die;

        }

        $refercode = $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        $refercode = '';

        $max = strlen($characters) - 1;

        for ($i = 0; $i < 6; $i++) {

            $refercode .= $characters[mt_rand(0, $max)];
        }

        $data['refercode'] = $refercode;


        $getJoinedTeams = DB::table('joinedleauges')->where('matchkey', $matchkey)->where('userid', $userid)->where('challengeid', $challengeid)->count();
        $findchallenge = DB::table('matchchallenges')->where('id', $challengeid)->first();
        $totalTeamJoin = $getJoinedTeams + count($teamids);

        if ($findchallenge->multi_entry == 1 && $findchallenge->max_team_limit < $totalTeamJoin) {
            $Json[0]['message'] = 'Maximum join team limit for this contest is ' . $findchallenge->max_team_limit;
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "new_challenge_id" => $new_challenge_id]);
            die;
        } else if ($findchallenge->multi_entry == 0 && $totalTeamJoin > 1) {
            $Json[0]['message'] = 'You have already joined this contest with some other team';
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "new_challenge_id" => $new_challenge_id]);
            die;
        }


        if ($findchallenge->status == 'closed') {
            $Json[0]['message'] = 'League closed';

            if ($findchallenge->loops == 0) {
                $new_challenge_id = $this->get_new_challenge($findchallenge->id);
            }
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "new_challenge_id" => $new_challenge_id]);

            die;

            echo json_encode($Json);
            die;
        }

        if ($findchallenge->win_amount > 0) {

            if ($userdetailsfind->state == 'Telangana' || $userdetailsfind->state == 'Orissa' || $userdetailsfind->state == 'Assam' || $userdetailsfind->state == 'Nagaland' || $userdetailsfind->state == 'Orissa' || $userdetailsfind->state == 'Andhra Pradesh') {

                $Json[0]['message'] = 'Ineligible';

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "new_challenge_id" => $new_challenge_id]);

                die;

                echo json_encode($Json);
                die;
            }
        }

        $cur_joined = $findchallenge->joinedusers;
        $cur_joined =  DB::table('joinedleauges')->where('matchkey', $matchkey)->where('challengeid', $challengeid)->count();
        if ($cur_joined == $findchallenge->maximum_user) {
            $update_new_array = array(
                "status" => "closed",
                "joinedusers" => $cur_joined
            );
            DB::table('matchchallenges')->where('id', $findchallenge->id)->update($update_new_array);
        }
        //find leauges already exist or not //

        $findexistornot = DB::table('joinedleauges')->where('userid', $userid)->where('sport_type', $sportType->id)->where('challengeid', $challengeid)->where('matchkey', $matchkey)->select('teamid')->get();

        if (!$findexistornot->isEmpty()) {

            if ($findchallenge->multi_entry == 0) {

                $Json[0]['message'] = 'Already joined';

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message']]);

                die;

                echo json_encode($Json);
                die;
            } else {

                foreach ($findexistornot as $ff) {

                    if (in_array($ff->teamid, $teamids)) {
                        $teamData = DB::table('jointeam')->where('id', $ff->teamid)->first();
                        $Json[0]['message'] = 'Team ' . $teamData->teamnumber . ' already joined';

                        return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message']]);

                        die;
                    }
                }
            }
        }

        //check for leauge closed or not //
        $teamCount  = count($teamids);
        $dataused = array();

        $dataleft = array();

        $updatedata['joinedusers'] = $findchallenge->joinedusers + 1;
        // print_r($updatedata['joinedusers']); exit;

        if ($findchallenge->challenge_type == 'money') {

            if ($updatedata['joinedusers'] > $findchallenge->maximum_user) {

                $Json[0]['message'] = 'League closed';

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message']]);

                die;

                echo json_encode($Json);
                die;
            }
        }



        //start deduct money code for join leauge//

        $finduserbalance = DB::table('userbalances')->where('user_id', $userid)->lockForUpdate()->first();
        if (!empty($finduserbalance)) {

            $findentryfee = $findchallenge->entryfee;
            $findentryfee = $findentryfee * $teamCount;
            $dataleft['bonus'] = $findbonusforuser = $finduserbalance->bonus;

            $dataleft['winning'] = $finduserbalance->winning;

            $dataleft['balance'] = $finduserbalance->balance;
            $dataleft['royal_cash'] = $finduserbalance->royal_cash;

            $totalbonus = $finduserbonus = $finduserbalance->bonus;

            $usedbonus = 0;

            $canusedbonus = 0;

            $totalwining = $canusedwining = $finduserbalance->winning;

            $totalbalance = $canusedbalance = $finduserbalance->balance;
            $total_royal_cash = $canused_royal_cash = $finduserbalance->royal_cash;

            $totbalan = $finduserbalance->bonus + $finduserbalance->winning + $finduserbalance->balance + $finduserbalance->royal_cash;

            $findusablebalance = $finduserbalance->balance + $finduserbalance->winning + $finduserbalance->royal_cash;

            $reminingfee = $findentryfee;

            //find bonus//

            if ($findchallenge->bonus == 1) {

                $bonus_precent = $findchallenge->bonus_precent;

                $bonus_entry_fee = $findentryfee * $bonus_precent / 100;

                // if(($findusablebalance+($finduserbonus*$bonus_precent/100))<$findentryfee)

                $findusablebalance = $findusablebalance + $finduserbonus;

                // $finduserbonus = ($finduserbonus * $bonus_precent) / 100;



                if (($finduserbalance->balance + $finduserbalance->winning + $finduserbalance->royal_cash) < ($findentryfee - $bonus_entry_fee)) {
                    $remainingAmount =  ($findentryfee - $bonus_entry_fee) - ($finduserbalance->balance + $finduserbalance->winning + $finduserbalance->royal_cash);
                    $Json[0]['message'] = 'Insufficient balance, please add ' . $remainingAmount . ' more on your wallet';
                    return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message']]);

                    die;

                    echo json_encode($Json);
                    die;
                }
            }

            //start deduct money section//

            if ($findusablebalance < $findentryfee) {
                $remainingAmount =  $findentryfee - $findusablebalance;
                $Json[0]['message'] = 'Insufficient balance, please add ' . $remainingAmount . ' more on your wallet';

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "new_challenge_id" => $new_challenge_id]);

                die;

                echo json_encode($Json);
                die;
            }



            if ($findchallenge->bonus == 1) {

                if ($finduserbonus >= $bonus_entry_fee) {

                    $remainingbonus = $finduserbonus - $bonus_entry_fee;

                    $dataleft['bonus'] = $dataleft['bonus'] - $bonus_entry_fee;

                    $transactiondata['cons_bonus'] = $dataused['bonus'] = $bonus_entry_fee;

                    $reminingfee = $findentryfee - $bonus_entry_fee;
                } else {

                    $reminingfee = $findentryfee - $finduserbonus;

                    $remainingbonus = 0;

                    $dataleft['bonus'] = $dataleft['bonus'] - $finduserbonus;

                    $transactiondata['cons_bonus'] = $dataused['bonus'] = $finduserbonus;
                }
            }





            if ($totalbalance >= $reminingfee) {

                $dataleft['balance'] = $totalbalance - $reminingfee;

                $transactiondata['cons_amount'] = $dataused['balance'] = $reminingfee;

                $reminingfee = 0;
            } else {

                $reminingfee = $reminingfee - $totalbalance;

                $dataleft['balance'] = 0;

                $transactiondata['cons_amount'] = $dataused['balance'] = $totalbalance;
            }





            if ($totalwining >= $reminingfee) {

                $dataleft['winning'] = $totalwining - $reminingfee;

                $transactiondata['cons_win'] = $dataused['winning'] = $reminingfee;

                $reminingfee = 0;
            } else {

                $reminingfee = $reminingfee - $totalwining;

                $dataleft['winning'] = 0;

                $transactiondata['cons_win'] = $dataused['winning'] = $totalwining;
            }
            //Royal Cash Deduct
            if ($total_royal_cash >= $reminingfee) {

                $dataleft['royal_cash'] = $total_royal_cash - $reminingfee;

                $transactiondata['cons_royal_cash'] = $dataused['royal_cash'] = $reminingfee;

                $reminingfee = 0;
            } else {

                $reminingfee = $reminingfee - $total_royal_cash;

                $dataleft['royal_cash'] = 0;

                $transactiondata['cons_royal_cash'] = $dataused['royal_cash'] = $total_royal_cash;
            }

            // yha tk

            $tranid = time();

            // to enter in joined leauges table//

            $data['transaction_id'] = 'Royal11-JL-' . $tranid . '-' . $userid;



            $data['refercode'] = $refercode . '-' . time() . '' . $userid;



            try {

                if ($findchallenge->challenge_type == 'percentage') {

                    //$result = DB::insert("INSERT INTO `joinedleauges` (`sport_type`,`fantasy_type`, `userid`, `challengeid`, `teamid`, `matchkey`, `refercode`, `transaction_id`, `pdfcreate`, `pdfname`) SELECT ".$sportType.",".$fantasy_type.",".$userid." , ".$challengeid.", ".$teamid.", '".$matchkey."', '".$data['refercode']."', '".$data['transaction_id']."', '0', '' FROM DUAL");
                    foreach ($teamids as $teamid) {
                        $leaguesData[] = ['sport_type' => $sportType->id, 'userid' => $userid, 'challengeid' => $challengeid, 'teamid' => $teamid, 'matchkey' => $matchkey, 'refercode' => $data['refercode'], 'transaction_id' => $data['transaction_id'], 'pdfcreate' => 0, 'pdfname' => ''];
                    }
                    DB::table("joinedleauges")->insert($leaguesData);
                    //$challenge_insert_id = DB::select('SELECT LAST_INSERT_ID()');
                } else {

                    $joinedLeaguesCount = DB::table('joinedleauges')->where('challengeid', $challengeid)->count();
                    if ($joinedLeaguesCount < $findchallenge->maximum_user) {
                        $availableSlot = $findchallenge->maximum_user - $joinedLeaguesCount;
                        if ($availableSlot < $teamCount) {
                            return Response::json(["status" => 2, "message" => 'This contest having ' . $availableSlot . ' left only.']);
                        }
                    }
                    //$result = DB::insert("INSERT INTO `joinedleauges` ( `sport_type`,`fantasy_type`,`userid`, `challengeid`, `teamid`, `matchkey`, `refercode`, `transaction_id`, `pdfcreate`, `pdfname`) SELECT ".$sportType.",".$fantasy_type.",".$userid." , ".$challengeid.", ".$teamid.", '".$matchkey."', '".$data['refercode']."', '".$data['transaction_id']."', '0', '' FROM DUAL WHERE (SELECT COUNT(*) FROM joinedleauges WHERE challengeid=$challengeid) < ".$findchallenge->maximum_user);
                    foreach ($teamids as $teamid) {
                        $leaguesData[] = ['sport_type' => $sportType->id, 'userid' => $userid, 'challengeid' => $challengeid, 'teamid' => $teamid, 'matchkey' => $matchkey, 'refercode' => $data['refercode'], 'transaction_id' => $data['transaction_id'], 'pdfcreate' => 0, 'pdfname' => ''];
                    }
                    // print_r($leaguesData); exit;
                    DB::table("joinedleauges")->insert($leaguesData);
                }
            } catch (\Illuminate\Database\QueryException $ex) {

                dd($ex->getMessage());
            }



            // $getinsertid = @$challenge_insert_id->id ? $challenge_insert_id->id : 0; //echo $getinsertid; exit;





            try {

                DB::beginTransaction();


                $joinedLeagues = DB::table('joinedleauges')->whereIn('teamid', $teamids)->where('challengeid', $challengeid)->where('matchkey', $matchkey)->where('sport_type', $sportType->id)->get();
                //entry in leauges transactions//

                if (isset($dataused['bonus']) && $dataused['bonus'] > 0) {
                    $dataused['bonus'] = $dataused['bonus'] / $teamCount;
                }
                if (isset($dataused['balance']) && $dataused['balance'] > 0) {
                    $dataused['balance'] = $dataused['balance'] / $teamCount;
                }
                if (isset($dataused['winning']) && $dataused['winning'] > 0) {
                    $dataused['winning'] = $dataused['winning'] / $teamCount;
                }

                if (isset($dataused['royal_cash']) && $dataused['royal_cash'] > 0) {
                    $dataused['royal_cash'] = $dataused['royal_cash'] / $teamCount;
                }

                foreach ($joinedLeagues as $joinedLeague) {

                    $dataused['matchkey'] = $matchkey;

                    $dataused['user_id'] = $userid;

                    $dataused['challengeid'] = $challengeid;

                    $dataused['joinid'] = $joinedLeague->id;

                    DB::table('leaugestransactions')->insert($dataused);
                }

                //updatewallet table//

                DB::table('userbalances')->where('user_id', $userid)->update($dataleft);



                DB::commit();



                $findnowamount = DB::table('userbalances')->where('user_id', $userid)->first();

                //end deduct money section//

                //start entry in transaction table//



                $transactiondata['type'] = 'Contest Joining Fee';

                $transactiondata['amount'] = $findentryfee;

                $transactiondata['total_available_amt'] = $totbalan - $findentryfee;

                $transactiondata['transaction_by'] = 'wallet';

                $transactiondata['challengeid'] = $challengeid;

                $transactiondata['userid'] = $userid;

                $transactiondata['paymentstatus'] = 'confirmed';

                $transactiondata['bal_bonus_amt'] = $findnowamount->bonus;

                $transactiondata['bal_win_amt'] = $findnowamount->winning;

                $transactiondata['bal_fund_amt'] = $findnowamount->balance;
                $transactiondata['bal_royal_cash'] = $findnowamount->royal_cash;

                $transactiondata['transaction_id'] = $data['transaction_id'];

                DB::table('transactions')->insert($transactiondata);
            } catch (\Illuminate\Database\QueryException $ex) {


                if ($request->user_id == 4825) {
                    print_r($ex->getMessage());
                    exit;
                }

                DB::rollback();

                $message = $ex->getCode();

                if ($message == 45000) {
                }
            }

        
            $this->addJoinLeagueBonus($userid);

            //end entry in transaction table//

            //entry in notification table//

            $notificationdata['userid'] = $userid;

            $notificationdata['title'] = 'Contest entry fees Rs.' . $findentryfee;

            //DB::table('notifications')->insert($notificationdata);

            $titleget = 'Confirmation - joined challenge!';

            //Helpers::sendnotification($titleget,$notificationdata['title'],'',$userid);

        }

        $updatedata_new = array();



        if (($cur_joined + count($teamids)) >= $findchallenge->maximum_user) {

            //close challenge//

            //
            if ($findchallenge->challenge_type == 'money') {
                $updatedata['status'] = 'closed';
                $updatedata_new['status'] = 'closed';
            }
            if ($findchallenge->challenge_type == 'money' && $findchallenge->loops == 0) {

                $updatedata['status'] = 'closed';

                $updatedata_new['status'] = 'closed';

                //new duplicate challenge//

                $newentry['matchkey'] = $findchallenge->matchkey;

                $newentry['name'] = $findchallenge->name;

                $newentry['challenge_id'] = $findchallenge->id;

                $newentry['entryfee'] = $findchallenge->entryfee;

                $newentry['challenge_type'] = $findchallenge->challenge_type;

                $newentry['win_amount'] = $findchallenge->win_amount;

                $newentry['sport_type'] = $sportType->id;

                $newentry['maximum_user'] = $findchallenge->maximum_user;

                $newentry['bonus'] = $findchallenge->bonus;

                $newentry['bonus_precent'] = $findchallenge->bonus_precent;

                $newentry['multi_entry'] = $findchallenge->multi_entry;
                $newentry['max_team_limit'] = $findchallenge->max_team_limit;

                $newentry['confirmed_challenge'] = $findchallenge->confirmed_challenge;

                $newentry['is_running'] = $findchallenge->is_running;

                $newentry['challenge_category_id'] = $findchallenge->challenge_category_id;

                $findifexist = DB::table('matchchallenges')->where('challenge_id', $findchallenge->id)->get();

                if ($findifexist->isEmpty()) {

                    $getcid = DB::table('matchchallenges')->insertGetId($newentry);

                    // print_r($getcid); exit;


                    $findpricecards = DB::table('matchpricecards')->where('challenge_id', $findchallenge->id)->where('matchkey', $findchallenge->matchkey)->get();

                    if (!$findpricecards->isEmpty()) {

                        $findpricecardexist = DB::table('matchpricecards')->where('challenge_id', $getcid)->where('matchkey', $findchallenge->matchkey)->get();

                        if ($findpricecardexist->isEmpty()) {

                            foreach ($findpricecards as $pricec) {

                                $pdata = array();

                                $pdata['challenge_id'] = $getcid;

                                $pdata['matchkey'] = $findchallenge->matchkey;

                                $pdata['winners'] = $pricec->winners;

                                $pdata['price'] = $pricec->price;

                                $pdata['min_position'] = $pricec->min_position;

                                $pdata['max_position'] = $pricec->max_position;

                                $pdata['description'] = $pricec->description;

                                $pdata['total'] = $pricec->total;

                                DB::table('matchpricecards');

                                DB::table('matchpricecards')->insert($pdata);
                            }
                        }
                    }
                }
            }
        }



        //$updatedata_new['status'] = 'closed';

        $updatedata_new['joinedusers'] = $cur_joined + count($teamids);

        DB::table('matchchallenges')->where('id', $challengeid)->update($updatedata_new);

        $Json[0]['message'] = 'League joined';

        $Json[0]['status'] = true;

        $Json[0]['grand'] = $findchallenge->grand;

        $Json[0]['joinedusers'] = $updatedata_new['joinedusers'];

        if ($findchallenge->is_private != "" || $findchallenge->is_private != 0) {

            $Json[0]['is_private'] = true;
        } else {

            $Json[0]['is_private'] = false;
        }

        if ($findchallenge->multi_entry != "" || $findchallenge->multi_entry != 0) {

            $Json[0]['multi_entry'] = true;
        } else {

            $Json[0]['multi_entry'] = false;
        }

        $Json[0]['refercode'] = $data['refercode'];



        if (1 == 1 || $request->user_id == 401232) {
            $matchkey = DB::table('matchchallenges')
                ->select('matchkey')
                ->where('id', '=', $request->challengeid)
                ->first()->matchkey;

            $challenges = DB::table('matchchallenges')
                ->select('id')
                ->where('matchkey', '=', $matchkey)
                ->whereIn('entryfee', [15, 17, 27])
                ->get()->pluck('id')->toArray();

            if (in_array($request->challengeid, $challenges)) {
                $this->joinleaguehook($request);
            }
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => $Json[0]['message'], "result" => $Json, "new_challenge_id" => $new_challenge_id]);

        die;



        echo json_encode($Json);

        die;
        // code...
    }
    public function myjoinedleagues(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required|exists:listmatches,matchkey',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $userdata = $request->user();

        $matchkey = $data['matchkey'] =  $request->matchkey;

        $userid =  $userdata->id;
        $Json = array();

        $sport_type = (isset($request->sport_key) ? $request->sport_key : config('global.CRICKET'));
        $sportType = DB::table('sport_types')->where('sport_key', $sport_type)->first();
        $findjoinedleauges = JoinedLeague::join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
            ->leftJoin('matchpricecards', 'matchchallenges.id', '=', 'matchpricecards.challenge_id')
            ->where('joinedleauges.matchkey', $matchkey)
            ->where('joinedleauges.sport_type', $sportType->id)
            ->where('marathon', 0)
            ->where('joinedleauges.userid', $userid)
            ->select(
                'joinedleauges.teamid as team_id',
                'joinedleauges.id as joinid',
                'joinedleauges.refercode',
                'matchchallenges.*',
                'joinedleauges.challengeid as challenge_id',
                'matchpricecards.is_gadgets as is_gadgets',
                'matchpricecards.gadgets_image as gadgets_image',
                DB::raw('"1" as is_league_detail2')
            )
            ->groupBy('joinedleauges.challengeid')
            // 'matchchallenges.win_amount', 'matchchallenges.confirmed_challenge', 'matchchallenges.bonus as is_bonus',
            ->orderBy( 'matchchallenges.multi_entry', 'DESC')
            ->get();
        

        if (!empty($findjoinedleauges)) {

            $i = 0;

            $Json = array();

            //Added by kumar 02 May 2018

            $challarr = $jointeamarr = $pricecardarr = [];



            foreach ($findjoinedleauges as $joined) {
                $joined->user_id = $userid;
                $challarr[] = $joined->challengeid;
            }
            // echo "<pre>"; print_r($findjoinedleauges); exit;
            $resjoined = JoinedLeague::whereIn('challengeid', $challarr)->where('joinedleauges.sport_type', $sportType->id)->join('registerusers', 'registerusers.id', '=', 'joinedleauges.userid')->join('jointeam', 'jointeam.id', '=', 'joinedleauges.teamid')->select('registerusers.team', 'registerusers.email', 'jointeam.teamnumber', 'jointeam.points', 'joinedleauges.teamid', 'joinedleauges.userid', 'challengeid')->orderBy('jointeam.points', 'DESC')->get();

            foreach ($resjoined as $joined) {

                $jointeamarr[$joined->challengeid][] = $joined;
            }



            $respricecard = MatchPriceCard::whereIn('challenge_id', $challarr)->orderBY('min_position', 'ASC')->get();

            foreach ($respricecard as $joined) {

                $pricecardarr[$joined->challenge_id][] = $joined;
            }

            // print_r($findjoinedleauges);die;


            $contest = LeagueListResource::collection($findjoinedleauges);

            $findjointeam = JoinTeam::where('jointeam.matchkey', $request->matchkey)

                // ->join('matchplayers','matchplayer.matchkey','=','jointeam.matchkey')

                // ->whereRaw('FIND_IN_SET(match_players.playerid, jointeam.players)')

                ->join('listmatches', 'listmatches.matchkey', '=', 'jointeam.matchkey')

                ->join('teams as t1', 't1.id', '=', 'listmatches.team1')

                ->join('teams as t2', 't2.id', '=', 'listmatches.team2')

                // ->select(DB::raw(''))

                // ->join('matchplayers','matchplayer.playerid')

                ->where('userid', $request->user_id)
                // ->where('listmatches.sport_type',$sportType->id)
                ->orderBy('teamnumber', 'ASC')

                ->select(

                    // DB::raw('CASE WHEN listmatches.team2=t2.id THEN t2.id ELSE t1.id END AS team'),

                    // DB::raw('CASE WHEN listmatches.team2=t2.id THEN t2.color ELSE t1.color END AS teamcolor'),

                    // DB::raw('CASE WHEN listmatches.team2=t2.id THEN listmatches.team1display ELSE listmatches.team1display END AS teamcode'),

                    // 't1.id as idofteam',

                    'jointeam.id',
                    'jointeam.players',
                    'jointeam.teamnumber',
                    'jointeam.matchkey',
                    'jointeam.vicecaptain',
                    'jointeam.captain'
                )->get();

            $players_arr = array();
            $players = '';
            foreach ($findjointeam as $key => $value) {
                $players .= $value->players . ',';
            }
            $players_arr = array_values(array_unique(array_filter(explode(',', $players))));
            // print_r($players_arr); exit;

            foreach ($findjointeam as $key => $value) {
                $findjointeam[$key]->players_arr = $players_arr;
            }



            return Response::json([
                "status" => config('global.STATUS_SUCCESS'), "result" => [
                    "contest" => LeagueListResource::collection($findjoinedleauges),

                    "user_teams" => count(JoinTeam::where('userid', $request->user_id)->where('sport_type', $sportType->id)->where('matchkey', $request->matchkey)->get()),
                    "teams" => TeamResource::collection($findjointeam),
                    "joined_leagues" => count(JoinedLeague::where('userid', $request->user_id)->where('sport_type', $sportType->id)->where('matchkey', $request->matchkey)->groupBy('challengeid')->get())
                ]

            ]);
            die;
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $Json]);

        die;
    }
    public function myjointeam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required|exists:listmatches,matchkey',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $userdata = $request->user();
       
        $user_teams = '';

        $matchkey = $request->matchkey;

        $userid = $userdata->id;

        $sport_type = (isset($request->sport_key) ? $request->sport_key : config('global.CRICKET'));
        $sportType = DB::table('sport_types')->where('sport_key', $sport_type)->first();


        if (isset($request->challenge_id)) {

            $challenge_id = $request->challenge_id;
        } else {

            $challenge_id = 0;
        }



        $findjointeam = JoinTeam::where('jointeam.matchkey', $matchkey)

            // ->join('matchplayers','matchplayer.matchkey','=','jointeam.matchkey')

            // ->whereRaw('FIND_IN_SET(match_players.playerid, jointeam.players)')

            ->join('listmatches', 'listmatches.matchkey', '=', 'jointeam.matchkey')

            ->join('teams as t1', 't1.id', '=', 'listmatches.team1')

            ->join('teams as t2', 't2.id', '=', 'listmatches.team2')

            // ->select(DB::raw(''))

            // ->join('matchplayers','matchplayer.playerid')

            ->where('userid', $userid)
            ->where('listmatches.sport_type', $sportType->id)
            ->orderBy('teamnumber', 'ASC')

            ->select(

                // DB::raw('CASE WHEN listmatches.team2=t2.id THEN t2.id ELSE t1.id END AS team'),

                // DB::raw('CASE WHEN listmatches.team2=t2.id THEN t2.color ELSE t1.color END AS teamcolor'),

                // DB::raw('CASE WHEN listmatches.team2=t2.id THEN listmatches.team1display ELSE listmatches.team1display END AS teamcode'),

                // 't1.id as idofteam',

                'jointeam.id',
                'jointeam.players',
                'jointeam.teamnumber',
                'jointeam.matchkey',
                'jointeam.vicecaptain',
                'jointeam.captain'
            )->get();


        $players_arr = array();
        $players = '';
        foreach ($findjointeam as $key => $value) {
            $players .= $value->players . ',';
        }
        $players_arr = array_values(array_unique(array_filter(explode(',', $players))));
        // print_r($players_arr); exit;

        foreach ($findjointeam as $key => $value) {
            $findjointeam[$key]->players_arr = $players_arr;
        }

        $c = JoinTeam::where('userid', $request->user()->id)->where('sport_type', $sportType->id)->where('matchkey', $request->matchkey)->count();


        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => ["teams" => TeamResource::collection($findjointeam), "user_teams" => $c, "joined_leagues" => JoinedLeague::where('matchkey', $request->matchkey)->where('userid', $request->user()->id)->where('joinedleauges.sport_type', $sportType->id)->groupBy('challengeid')->count()]]);

        die;
    }
    public function getDateCommon()
    {
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');

        return $date;
    }
    public function findIfBonus($findchallengedetails)
    {

        $getbonus = 0;

        $getbonus = $findchallengedetails->bonus;

        return $getbonus;

        if ($findchallengedetails->is_private == 1 || $findchallengedetails->grand == 1) {

            $getbonus = 0;
        } else {

            if ($findchallengedetails->marathon == 1) {

                $getbonus = 1;
            } else {

                if ($findchallengedetails->maximum_user >= 5) {

                    $getbonus = 1;
                } else {

                    $getbonus = 0;
                }
            }
        }

        return $getbonus;
    }

    public static function get_playing_11($matchkey)
    {
        $giveresresult = CricketapiController::get_match_playing_players($matchkey);

        if (!empty($giveresresult)) {

            foreach ($giveresresult as $fl) {

                $finalplayingteams[] = $fl;

                $player_details = Player::join('matchplayers', 'players.id', '=', 'matchplayers.playerid')->where('players.player_key', $fl)->where('matchplayers.matchkey', $matchkey)->select('players.id')->first();

                if (!empty($player_details)) {

                    $players[] = $player_details->id;
                }
            }

            //print_r($players)

            if (count($players) == 22) {

                $insert_data = array(

                    "match_key" => $matchkey,

                    "player_ids" => serialize($players),

                );

                DB::table('match_playing11')->insert($insert_data);

                return $players;
            } else {

                return array();
            }
        }

        return array();
    }
    public function addJoinLeagueBonus($userid = 0)
    {
        $findUser = DB::table('registerusers')->where('id', $userid)->where('refer_id','!=',0)->first();
        if (!empty($findUser)) {
            if ($findUser->is_new_user == 1) {

                $joinedData =  DB::table('joinedleauges')->where('joinedleauges.userid', $userid)
                    ->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
                    ->select(DB::raw('sum(entryfee) as amount'), DB::raw('COUNT(joinedleauges.id) as joinedcount'))
                    ->first();


                if ($joinedData->joinedcount >= 1 || $joinedData->amount > 100) {

                    if ($findUser->is_joined_bonus_given == 0) {

                        $user_balance_self = DB::table('userbalances')->where('user_id', $userid)->first();


                        //$updateBonus['bonus'] = $user_balance_self->bonus+150;
                        $updateBonus['bonus'] = $user_balance_self->bonus + 1000;
                        DB::table('userbalances')->where('user_id', $userid)->update($updateBonus);
                        $rand1 = rand(100000, 999999);


                        $total_balance_self = $user_balance_self->bonus + $user_balance_self->winning + $user_balance_self->balance;
                        // ENTRY FOR SELF USER
                        Transaction::create([
                            'userid' => $userid,
                            'refer_id' => 0,
                            'type' => "Join League Bonus",
                            'transaction_id' => 'Join-League-Bonus-' . $rand1,
                            'transaction_by' => config('global.APP_NAME'),
                            //'amount' => 1500,
                            'amount' => 1000,
                            'addfund_amt' => 0,
                            'paymentstatus' => config('global.CONFIRMED'),
                            'bal_bonus_amt' => $user_balance_self->bonus,
                            'bal_win_amt' => $user_balance_self->winning,
                            'bal_fund_amt' => $user_balance_self->balance,
                            'total_available_amt' => $total_balance_self,
                        ]);

                        $upJOINBonus['is_joined_bonus_given'] = 1;
                        DB::table('registerusers')->where('id', $userid)->update($upJOINBonus);
                    }
                }

                if ($findUser->refer_id != 0) {

                    if ($findUser->is_joined_refral_given == 0) {
                        if ($joinedData->joinedcount >= 1 || $joinedData->amount > 100) {


                            $user_balance_selfReferal = DB::table('userbalances')->where('user_id', $findUser->refer_id)->first();


                            $updateBonusReferal['bonus'] = $user_balance_selfReferal->bonus + 1000;
                            DB::table('userbalances')->where('user_id', $findUser->refer_id)->update($updateBonusReferal);
                            $rand1Referal = rand(100000, 999999);


                            $total_balance_selfReferal = $user_balance_selfReferal->bonus + $user_balance_selfReferal->winning + $user_balance_selfReferal->balance;
                            // ENTRY FOR SELF USER
                            Transaction::create([
                                'userid' => $findUser->refer_id,
                                'refer_id' => 0,
                                'type' => "Join League Referal Bonus",
                                'transaction_id' => 'Royal11-JL-RF-Bonus-' . $rand1Referal,
                                'transaction_by' => config('global.APP_NAME'),
                                'amount' => 1000,
                                'addfund_amt' => 0,
                                'paymentstatus' => config('global.CONFIRMED'),
                                'bal_bonus_amt' => $user_balance_selfReferal->bonus,
                                'bal_win_amt' => $user_balance_selfReferal->winning,
                                'bal_fund_amt' => $user_balance_selfReferal->balance,
                                'total_available_amt' => $total_balance_selfReferal,
                            ]);

                            $upReferal['is_joined_refral_given'] = 1;
                            DB::table('registerusers')->where('id', $userid)->update($upReferal);
                        }
                    }
                }
            }
        }
    }
    //my joinedmatches
    public function myJoinedMatches(Request $request)
    {
        
        $locktime = Carbon::now()->addMinutes(0);

        $geturl = config('global.BASE_URL');

        $userid =  $data['userid'] = $request->user();


        $sport_key = (isset($request->sport_key) ? $request->sport_key : config('global.CRICKET'));
        $sport_key_arr = explode(',', $sport_key);
        $sportType = DB::table('sport_types')->whereIn('sport_key', $sport_key_arr)->get();
        $sportType_arr = json_decode(json_encode($sportType));

        $all_sport_keys = array_column($sportType_arr, 'id');
        $type = (isset($request->type) ? $request->type : "regular");
        if ($sport_key != config('global.CRICKET')) {
            $type = "regular";
        }

        $findjoinedleauges = JoinTeam::join('listmatches', 'listmatches.matchkey', '=', 'jointeam.matchkey')->join('series', 'series.id', '=', 'listmatches.series')->join('teams as t1', 't1.id', '=', 'listmatches.team1')->join('teams as t2', 't2.id', '=', 'listmatches.team2')
            // ->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')
            ->leftJoin('joinedleauges', 'jointeam.id', '=', 'joinedleauges.teamid')
            ->leftJoin('finalresults', 'joinedleauges.id', '=', 'finalresults.joinedid')
            ->where('jointeam.userid', $userid)
            ->whereIn('listmatches.sport_type', $all_sport_keys)
            ->where('listmatches.series', '!=', '0')
            // ->whereIn('listmatches.final_status',array('isAban'))
            ->whereNotIn('listmatches.final_status', ['IsCanceled', 'IsAbandoned']);
        if ($type == '2inning') {
            $findjoinedleauges = $findjoinedleauges->where('listmatches.second_inning', "1");
        } else {
            $findjoinedleauges = $findjoinedleauges->where('listmatches.second_inning', "0");
        }
        // ->where('matchchallenges.status','!=','canceled')
        $findjoinedleauges  =  $findjoinedleauges->select(DB::raw('"' . $sport_key_arr[0] . '" AS sport_key'), 'listmatches.id', 'listmatches.series as seriesid', 'series.name as seriesname', 'listmatches.matchkey', 'listmatches.name', 'listmatches.short_name', 'listmatches.team1', 'listmatches.team2', 'listmatches.team1display', 'listmatches.format', 'listmatches.team2display', 'listmatches.sport_type', 'listmatches.start_date', 'listmatches.status', 't1.team_key as team1name', 't2.team_key as team2name', 'listmatches.launch_status', 'listmatches.final_status', 'series.name as series', 't1.logo as team1logo', 't2.logo as team2logo', 't1.team as team1_name', 't2.team as team2_name')->selectRaw('COUNT(joinedleauges.userid) as total_joined')->selectRaw('COUNT(jointeam.id) as total_teams')->selectRaw('SUM(finalresults.amount) as total_amount')->orderBY('listmatches.start_date', 'DESC')->groupBy('jointeam.matchkey')->limit(50)->get();

        $json = array();
        foreach ($findjoinedleauges as $key => $value_joined) {
            $sport_type = DB::table('sport_types')->where('sport_key', $value_joined->sport_key)->first();

            $findjoinedleauges[$key]->total_joined  = count(DB::table('joinedleauges')
                ->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
                ->where('joinedleauges.userid', $userid)
                ->where('joinedleauges.sport_type', $sport_type->id)
                ->where('joinedleauges.matchkey', $value_joined->matchkey)
                ->where('matchchallenges.status', '!=', 'canceled')
                ->groupBy('joinedleauges.challengeid')->get());


            $findjoinedleauges[$key]->total_teams = JoinTeam::where('userid', $userid)->where('sport_type', $sport_type->id)->where('matchkey', $value_joined->matchkey)->count();
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => MatchListResource::collection($findjoinedleauges)]);
    }
    public function liveMatches(Request $request)
    {
        
        $innings = array();
        $user_id =  $request->user();
        $matchkey = isset($request->matchkey) ? $request->matchkey : "";
        $total_estimated_winning = 0;
        $team_score_query = DB::table('live_teams_score');
        $team_score_query_with_matchkey = $team_score_query->orderBy('updated_at', 'ASC')->first();
        $team_score = $team_score_query->get();
        $first_match_key = $team_score_query->orderBy('updated_at', 'ASC')->first();
        $all_matchkey_live = DB::table('live_teams_score')->select('matchkey')->groupBy('matchkey')->get();

        $i = 0;
        $all_match_keys = array();
        foreach ($all_matchkey_live as $all_match) {
            $all_match_keys[$i] = $all_matchkey_live[$i]->matchkey;
            $i++;
        }


        $findalllivematches = ListMatch::where('status', 'started')->where('launch_status', 'launched')->select('title', 'short_name', 'start_date', 'matchkey', 'format')->get();
        $i = 0;

        $Json = array();
        $match_arr = 0;
        if (!is_null($findalllivematches)) {

            foreach ($findalllivematches as $livematch) {
                $Json = array();

                $matchkey = $livematch->matchkey;

                if (in_array($livematch->matchkey, $all_match_keys)) {


                    $Json['matchkey'] = $livematch->matchkey;
                    $Json['status'] = 1;
                    $Json['teams'] = array();
                    $Json['top_players'] = array();
                    $Json['top_scorer'] = array();

                    if ($livematch->matchkey == $matchkey) {

                        $top_players = MatchPlayer::where('matchkey', $matchkey)
                            ->join('players', 'matchplayers.playerid', '=', 'players.id')
                            ->join('playerdetails', 'playerdetails.player_key', '=', 'players.player_key')
                            ->select('matchplayers.id', 'matchplayers.name', 'matchplayers.points', 'playerdetails.image')->orderBy('points', 'DESC')->take(7)->get();

                        foreach ($top_players as $pl) {
                            $pl->image = config('global.PLAYERS_DIRECTORY_URL') . $pl->image;
                        }
                        $Json['top_players'] = $top_players;

                        $x = 0;
                        $team = DB::table('live_teams_score')->join('teams', 'teams.team_key', '=', 'live_teams_score.team_id')->where('matchkey', $matchkey)->groupBy('team_id')->get();

                        // $team_url = Team::where('team_key',$team->team_id)->select('logo')->first();


                        foreach ($team as $te) {
                            $te->image = config('global.TEAMS_DIRECTORY_URL') . $te->logo;
                            $te->scores = $te->scores;
                            $innings_count_for_match = DB::table('live_teams_score')->where('matchkey', $matchkey)->get();

                            if (count($innings_count_for_match) == 4) {
                                $te->scores_inning_1 = DB::table('live_teams_score')->where('matchkey', $matchkey)->where('inning', 2)->where('team_id', $te->team_id)->first()->scores_full;
                                $te->overs_inning_1 = DB::table('live_teams_score')->where('matchkey', $matchkey)->where('inning', 2)->where('team_id', $te->team_id)->first()->overs;
                            }
                        }
                        $Json['teams'] = $team;
                        $top_scorer = DB::table('live_players_score')->where('matchkey', $matchkey)->groupBy('batsman_id')->orderBy('run', 'DESC')->take(2)->get();

                        $Json['top_scorer'] = $top_scorer;

                        $Json['title'] = $livematch->title;

                        $joined_leagues = JoinedLeague::where('matchkey', $matchkey)->where('userid', $user_id)->select('challengeid')->get();
                        $j = 0;
                        foreach ($joined_leagues as $joined) {
                            $leaderboard[$j] = Leaderboard::where('challenge_id', $joined->challengeid)->where('user_id', $user_id)->select('challenge_id', 'rank')->first();
                            $j++;
                        }
                        if (!empty($leaderboard)) {
                            foreach ($leaderboard as $leader) {
                                $price_card = MatchPriceCard::where('challenge_id', $leader->challenge_id)->get();
                                foreach ($price_card as $price) {
                                    if ($price->min_position <= $leader->rank && $price->max_position > $leader->rank) {
                                        $total_estimated_winning += $price->price;
                                    }
                                }
                            }
                        }
                        $Json['estimated_win'] = $total_estimated_winning;

                        $c = count(JoinTeam::where('userid', $request->user_id)->where('matchkey', $matchkey)->get());
                        $Json['user_teams'] = $c;


                        $Json['short_name'] = $livematch->short_name;

                        $Json['format'] = $livematch->format;

                        $Json['start_date'] = date('M d Y h:i:a', strtotime($livematch->start_date));
                        $teamscore = DB::table('live_teams_score')->where('matchkey', $matchkey)->select('short_name', 'scores_full', 'overs', 'team_id')->groupBy('team_id')->get();
                    }
                    $innings[$match_arr] = (object) $Json;

                    $match_arr++;
                }
                $i++;
            }


            if ($request->user_id != 4825) {
                $innings = [];
            }
            return Response::json(["status" => config('global.STATUS_SUCCESS'), "matches" => $innings]);
        } else {

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "There are no live matches as of Now.", "matches" => $innings]);
        }
    }

    public function refreshScoresNew(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'matchkey' => 'required|exists:listmatches,matchkey',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }

       
        $today_date = $this->getDateCommon();

        $matchkey = "";

        if (!empty($request->matchkey)) {

            $matchkey = $data['matchkey'] =  $request->matchkey;
        }

        $userid =  $data['userid'] =  $request->user()->id;

        $Json = array();

        $listmatchdetail = ListMatch::where('matchkey', $matchkey)->select('final_status', 'status', 'start_date', 'id')->first();

        $queryget = JoinedLeague::where('joinedleauges.userid', $userid)->where('joinedleauges.matchkey', $matchkey)->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid');



        $queryget->leftJoin('leaderboard', function ($join) {

            $join->on('matchchallenges.id', '=', 'leaderboard.challenge_id');

            $join->on('joinedleauges.userid', '=', 'leaderboard.user_id');
        });

        $queryget->leftJoin('finalresults', function ($join) {

            $join->on('matchchallenges.id', '=', 'finalresults.challengeid');

            $join->on('joinedleauges.id', '=', 'finalresults.joinedid');
        });

        // $queryget->where('matchchallenges.marathon','<>',1);
        //
        // $queryget->where(function($query){
        //
        //   $query->where('matchchallenges.status','=','closed')->where('matchchallenges.status','!=','canceled')
        //
        //   ->orWhere('matchchallenges.confirmed_challenge',1)->orWhere('matchchallenges.status','opened');
        //
        // });

        $queryget->leftJoin('matchpricecards', 'matchchallenges.id', '=', 'matchpricecards.challenge_id');


        $findmychallenges = $queryget->select(
            DB::raw('"' . $listmatchdetail->final_status . '" as matchstatus, CONCAT("Win Rs. ", matchchallenges.win_amount) as name, (CASE WHEN `matchchallenges`.`joinedusers`= matchchallenges.maximum_user THEN 1 ELSE 0 END) AS can_invite, "1" as status, (CASE WHEN finalresults.amount IS NULL OR finalresults.amount = "" THEN 0 ELSE ROUND(finalresults.amount,0) END) AS winningamount, (CASE WHEN MIN(leaderboard.rank) IS NULL THEN 1 ELSE MIN(leaderboard.rank) END) AS userrank, (CASE WHEN matchchallenges.challenge_type IS NULL THEN "" ELSE matchchallenges.challenge_type END) AS challenge_type, (CASE WHEN leaderboard.team_number IS NULL THEN 0 ELSE leaderboard.team_number END) AS team_number_get, CONCAT((SELECT COUNT(DISTINCT(joinedleauges.id)) FROM joinedleauges WHERE challengeid = matchchallenges.id AND userid = ' . $userid . '),"") as join_with, MAX(leaderboard.points) as points,MIN(min_position) as min_position, MAX(max_position) as max_position'),
            'matchchallenges.win_amount',
            'matchchallenges.entryfee',
            'matchchallenges.multi_entry',
            'matchchallenges.confirmed_challenge as confirmed',
            'matchchallenges.grand',
            'joinedleauges.teamid',
            'joinedleauges.refercode',
            'joinedleauges.challengeid as id',
            'joinedleauges.id as joinid',
            'matchchallenges.is_gadgets',
            'matchchallenges.gadgets_image',
            'matchchallenges.joinedusers',
            'matchchallenges.maximum_user',
            'matchchallenges.minimum_user',
            'matchchallenges.is_private',
            'matchchallenges.pdf_created',
            'matchchallenges.winning_percentage',
            'matchchallenges.status as challenge_status',
            'matchchallenges.max_team_limit as max_team_limit'
        )->groupBy('matchchallenges.id')->orderBy('leaderboard.points', 'DESC')->get();
        $totalentryfees = 0;
        $total_profit = 0;
        $totalwinamount = 0;
        foreach ($findmychallenges as $key => $value_ch) {
            $finalAmount = 0;
            $final_db = DB::table('finalresults')
                ->where('userid', $userid)
                ->where('matchkey', $matchkey)
                ->where('challengeid', $value_ch->id)->sum('amount');
            if (!empty($final_db)) {

                $finalAmount = $final_db;
            }
            $findmychallenges[$key]->winningamount = $finalAmount;
            if ($value_ch->challenge_status != 'canceled') {
                $totalentryfees += $value_ch->entryfee * $value_ch->join_with;
                $totalwinamount += $findmychallenges[$key]->winningamount;
                $total_profit = $totalwinamount - $totalentryfees;
            }
        }



        // if ($userid == 18) {
        // print_r($findmychallenges);die;
        // }
        // $i = 0;
        // foreach ($findmychallenges as $key => $value) {
        //   // if($listmatchdetail->start_date < $today_date) {
        //   //Commented by keshav 22 aug 2020
        //   if(0) {

        //     $this->createpdfnew($matchkey);

        //   }
        //   // $value->pdf_created = 1;
        //   if($value->pdf_created==1 ){

        //     $pdfname = BASE_URL.'pdffolders/join-leauges-'.$value->id.'.pdf';

        //     $findmychallenges[$i]->pdf = $pdfname;

        //   }
        // }

        $i = 0;
        foreach ($findmychallenges as $key => $value) {
            if ($value->pdf_created == 1) {
                // $pdfname = CDN_URL.'pdffolders/join-leauges-'.$value->id.'.pdf';
                $pdfname = IMAGE_CDN . 'uploads/pdffolders/join-leauges-' . $value->id . '.pdf';
                $findmychallenges[$i]->pdf = $pdfname;
            }
            $findmychallenges[$key]->winners_zone = array();

            if ($value->challenge_status != 'canceled') {
                $find_leaders = Leaderboard::where('challenge_id', $value->id)
                    ->leftJoin('finalresults', 'finalresults.joinedid', '=', 'leaderboard.join_id')
                    ->where('user_id', $userid)
                    ->select('leaderboard.team_id', 'leaderboard.team_name', 'leaderboard.team_number', 'leaderboard.points', 'leaderboard.rank', 'leaderboard.arrowname', 'finalresults.amount')->orderBy('rank', 'ASC')->get();

                foreach ($find_leaders as $key1 => $value1) {
                    if ($value1->rank >= @$value->min_position && $value1->rank <= @$value->max_position) {

                        $find_leaders[$key1]->is_winningzone = 1;
                    } else {
                        $find_leaders[$key1]->is_winningzone = 0;
                    }
                    $find_leaders[$key1]->min_position = $value->min_position;
                    $find_leaders[$key1]->max_position = $value->max_position;
                }
                $findmychallenges[$key]->winners_zone = $find_leaders;
            }


            $findmychallenges[$i]->user_id = $userid; // remove this
            $i++;
        }



        $findmatch_runs_data = DB::table('matchruns')->where('matchkey', $request->matchkey)->first();

        if (!empty($findmatch_runs_data)) {
            $Json['Team1'] = $findmatch_runs_data->teams1;
            $Json['Team2'] = $findmatch_runs_data->teams2;
            $Json['Team1_Totalovers'] = $findmatch_runs_data->overs1;
            $Json['Team1_Totalruns'] = $findmatch_runs_data->runs1;
            $Json['Team1_Totalwickets'] = $findmatch_runs_data->wickets1;
            $Json['Team2_Totalwickets'] = $findmatch_runs_data->wickets2;
            $Json['Team2_Totalovers'] = $findmatch_runs_data->overs2;
            $Json['Team2_Totalruns'] = $findmatch_runs_data->runs2;

            if ($findmatch_runs_data->winning_status == '0') {
                $Json['Winning_Status'] = '';
            } else {
                $Json['Winning_Status'] = $findmatch_runs_data->winning_status;
            }

            // $Json['scorecard_url'] = '';
        } else {
            if (!empty($findmatch_runs_data->teams1)) {
                $Json['Team1'] = $findmatch_runs_data->teams1;
            } else {
                $Json['Team1'] = '';
            }

            if (!empty($findmatch_runs_data->teams2)) {
                $Json['Team2'] = $findmatch_runs_data->teams2;
            } else {
                $Json['Team2'] = '';
            }

            $Json['Team1_Totalovers'] = "0";
            $Json['Team1_Totalruns'] = "0";
            $Json['Team1_Totalwickets'] = "0";
            $Json['Team2_Totalwickets'] = "0";
            $Json['Team2_Totalovers'] = "0";
            $Json['Team2_Totalruns'] = "0";
            $Json['Winning _Status'] = "0";
            // $Json['scorecard_url'] = 'http://app.exchange22.com/admin/get-scorecards-view/'.$matchkey;
            // $Json['scorecard_url'] = '';
        }

        $findjointeam = JoinTeam::where('jointeam.matchkey', $request->matchkey)

            // ->join('matchplayers','matchplayer.matchkey','=','jointeam.matchkey')

            // ->whereRaw('FIND_IN_SET(match_players.playerid, jointeam.players)')

            ->join('listmatches', 'listmatches.matchkey', '=', 'jointeam.matchkey')

            ->join('teams as t1', 't1.id', '=', 'listmatches.team1')

            ->join('teams as t2', 't2.id', '=', 'listmatches.team2')

            // ->select(DB::raw(''))

            // ->join('matchplayers','matchplayer.playerid')

            ->where('userid', $userid)
            // ->where('listmatches.sport_type',$sportType->id)
            ->orderBy('teamnumber', 'ASC')

            ->select(

                // DB::raw('CASE WHEN listmatches.team2=t2.id THEN t2.id ELSE t1.id END AS team'),

                // DB::raw('CASE WHEN listmatches.team2=t2.id THEN t2.color ELSE t1.color END AS teamcolor'),

                // DB::raw('CASE WHEN listmatches.team2=t2.id THEN listmatches.team1display ELSE listmatches.team1display END AS teamcode'),

                // 't1.id as idofteam',

                'jointeam.id',
                'jointeam.players',
                'jointeam.teamnumber',
                'jointeam.matchkey',
                'jointeam.vicecaptain',
                'jointeam.captain',
                'jointeam.points'
            )->get();

        $players_arr = array();
        $players = '';
        foreach ($findjointeam as $key => $value) {
            $players .= $value->players . ',';
        }
        $players_arr = array_values(array_unique(array_filter(explode(',', $players))));
        // print_r($players_arr); exit;

        foreach ($findjointeam as $key => $value) {
            $findjointeam[$key]->players_arr = $players_arr;
        }
        $total_loss = 1;
        if ($total_profit < 0) {
            $total_loss = $total_profit;
        }
        $c = JoinTeam::where('userid', $userid)
            // ->where('sport_type',$sportType->id)
            ->where('matchkey', $request->matchkey)->count();
        // print_r($findmychallenges); exit;
        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => [
            "contest" => LeagueListResource::collection($findmychallenges),
            "user_teams" => $c,
            "teams" => TeamResource::collection($findjointeam),
            "total_investment" =>  round($totalentryfees, 2),
            "total_winning" =>  round($totalwinamount, 2),
            "total_profit" =>  round($total_profit, 2),
            "total_loss" =>  round($total_loss, 2),
            "matchruns" => array($Json)
        ]]);


        exit;
    }
    public function getscorecards(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'matchkey' => 'required|exists:listmatches,matchkey',
            'challenge_id' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }

        $geturl = config('global.BASE_URL');

        $matchkey = "";

        if ($request->matchkey != "") {

            $matchkey = $request->matchkey;
        }

        $challenege_id = $request->challenge_id;



        $allpricecard =  MatchPriceCard::where('matchkey', $matchkey)->where('challenge_id', $challenege_id)->get();

        $j = 0;

        if (count($allpricecard)) {

            $winners = 0;

            // return Response::json(["status" => STATUS_SUCCESS,"result"=> PriceCardResource::collection($allpricecard)

            //     ]); die;

            foreach ($allpricecard as $prc) {


                $Json[$j]['id'] = $prc->id;

                $Json[$j]['pricecard_image'] = config('global.ADMINURL') . $prc->gadgets_image;

                $Json[$j]['is_pricecard_image'] = $prc->is_gadgets;

                $Json[$j]['winners'] = $prc->winners;

                $winners += $prc->winners;

                $Json[$j]['price'] = $prc->price;

                if ($prc->min_position + 1 != $prc->max_position) {

                    $Json[$j]['start_position'] = $prc->min_position + 1 . '-' . $prc->max_position;
                } else {

                    $Json[$j]['start_position'] = '' . $prc->max_position;
                }

                $Json[$j]['total'] = $prc->total;

                $Json[$j]['description'] = $prc->description;

                if ($j == 0) {
                    $Json[0]['first_rank_prize'] = $prc->price;
                }

                $j++;
            }
        } else {

            $Json = array();
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $Json]);

        die;
    }
    public function leaderboard(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'matchkey' => 'required|exists:listmatches,matchkey',
            'challenge_id' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }

        //Helpers::check_request($request->userid, $_SERVER);

        $sport_type = (isset($request->sport_key) ? $request->sport_key : 'cricket');
        $sportType = DB::table('sport_types')->where('sport_key', $sport_type)->first();

        $matchkey = "";

        $page_limit = 300;

        if (!empty($request->matchkey)) {

            $matchkey = $request->matchkey;
        }

        if (!empty($request->page)) {

            $page = $request->page;

            $page_offset = (($page - 1) * $page_limit);
        }

        $userid = $request->user()->id;

        $challenge_id = $request->challenge_id;

        $queryget = DB::table('leaderboard');

        // $queryget->join('registerusers','registerusers.id','=','leaderboard.user_id');
        $queryget->join('matchchallenges', 'matchchallenges.id', '=', 'leaderboard.challenge_id')
            ->join('registerusers', 'registerusers.id', '=', 'leaderboard.user_id');

        $queryget->leftJoin('finalresults', function ($join) {

            $join->on('finalresults.joinedid', '=', 'leaderboard.join_id');

            $join->on('leaderboard.challenge_id', '=', 'finalresults.challengeid');
        });

        if (!empty($page)) {

            $queryget->skip($page_offset)->take($page_limit);
        } else {

            $queryget->skip(0)->take(300);
        }

        $leaderboard = $queryget->where('leaderboard.challenge_id', $challenge_id)
            ->select(DB::raw('CASE WHEN finalresults.amount IS NULL OR finalresults.amount = "" THEN "0" ELSE cast(finalresults.amount AS CHAR) END AS win_amount, CASE WHEN finalresults.rank IS NULL OR finalresults.rank = "" THEN leaderboard.rank ELSE cast(finalresults.rank AS CHAR) END AS userrank, CASE WHEN finalresults.points IS NULL OR finalresults.points = "" THEN ROUND(leaderboard.points,2) ELSE finalresults.points END AS points, (SELECT COUNT(leaderboard.id) as joined_count FROM leaderboard WHERE challenge_id = ' . $challenge_id . ') as joined_count, CONCAT(leaderboard.team_name,"(T",leaderboard.team_number,")") as name,"1" AS is_leaderboard'), 'leaderboard.challenge_id as challenge_id', 'leaderboard.id as id', 'leaderboard.user_id as user_id', 'leaderboard.team_id', 'leaderboard.team_number as teamnumber', 'matchchallenges.confirmed_challenge', 'matchchallenges.bonus as is_bonus', 'matchchallenges.multi_entry', 'registerusers.image as image', 'leaderboard.join_id', 'leaderboard.arrowname')->groupBy('leaderboard.join_id')->orderBy(DB::raw("FIELD(leaderboard.user_id, " . $userid . ")"), 'DESC')
            ->orderBy('leaderboard.rank', 'ASC')->get();


        if (!count($leaderboard)) {

            $this->league_detail2($matchkey, $challenge_id, $userid);
        } else {

            return Response::json([
                "status" => config('global.STATUS_SUCCESS'), "result" => [
                    "contest" => LeagueListResource::collection($leaderboard),

                    "user_teams" => count(JoinTeam::where('userid', $request->user_id)->where('sport_type', $sportType->id)->where('matchkey', $request->matchkey)->get()),
                    "user_teams" => 0,

                    "joinedleauges" => 0
                ]
                // "joinedleauges"=> count(JoinedLeague::where('userid',$request->user_id)->where('matchkey',$request->matchkey)->where('joinedleauges.sport_type',$sportType->id)->groupBy('challengeid')->get())]

            ]);
        }
    }
    public function league_detail2($matchkey, $challenge_id, $userid)
    {

        $league_detail = JoinedLeague::join('jointeam', 'jointeam.id', '=', 'joinedleauges.teamid')
            ->join('registerusers', 'registerusers.id', '=', 'joinedleauges.userid')
            ->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
            ->select(
                DB::raw(' "1" as `userrank` ,"up-arrow" as arrowname, "0" as `points`, "0" as win_amount, (matchchallenges.joinedusers) as joined_count,CONCAT(registerusers.team,"(T",jointeam.teamnumber,")") as name,"1" AS is_leaderboard,"1" as is_league_detail2'),
                'joinedleauges.id as join_id',
                'matchchallenges.confirmed_challenge',
                'matchchallenges.bonus as is_bonus',
                'matchchallenges.multi_entry',
                'joinedleauges.challengeid as challenge_id',
                'registerusers.image as image',
                'joinedleauges.teamid as team_id',
                'joinedleauges.userid as user_id',
                'jointeam.teamnumber as teamnumber'
            )
            ->where('joinedleauges.challengeid', $challenge_id)
            ->orderBy(DB::raw("FIELD(jointeam.userid, " . $userid . ")"), 'DESC')
            ->skip(0)->take(200)->get();

        // print_r($league_detail);die;



        // return Response::json(["status" => STATUS_SUCCESS,"message"=>"success","result"=>$league_detail]);

        // echo json_encode(["status" => STATUS_SUCCESS,"message"=>"success","result"=>["value"=>$league_detail]]);exit;

        echo json_encode([
            "status" => config('global.STATUS_SUCCESS'), "result" => [
                "contest" => LeagueListResource::collection($league_detail),

                "user_teams" => 0,

                "joinedleauges" => 0
            ]

        ]);
        exit;
    }
    public function getSeries(Request $request)
    {
        $series = DB::table('series')
            ->where('is_leaderboard', 1)
            ->where('series_status', "opened")
            ->orderBy('series.sort', 'DESC')
            ->get();
        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $series]);
    }

    //Add Fund API
    public function androidAddFundApi(Request $request)
    {

      

     
    }
    //end

   
}
