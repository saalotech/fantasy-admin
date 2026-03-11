<?php

namespace App\Http\Controllers\Api;


use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\AndroidAppId;
use App\Channels\Messages\SmsMessage;
use App\DeviceDetail;
use App\Helpers\Helpers;
use App\Http\Controllers\ApiController;
use App\LinkedSocialAccount;
use App\Mail\ForgotPassword;
use App\Mail\Test;
use App\Notifications\SendOTP;
use Auth;
use Carbon\Carbon;
use Config;
use DB;
use Route;
use Validator;
use App\TempUser;
use Hash;
use Illuminate\Support\Facades\Crypt;
use Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use App\OauthAccessToken;
use GuzzleHttp\Client;

class AuthController extends Controller
{
    
    public function userFullDetails(Request $request)
    {
            $variable1 = "userFullDetails";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
       // $result  = '';
        $id = $request->user()->id;
        
        Log::info('User ID:- '. $id);
        $userDetails = User::with('userBalance','joinedLeagues','finalResult')->where('id',$id)->get();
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
     public function userStat(Request $request){
        $variable1 = "userStat";
        $variable2 = Carbon::now();

        $userid = $request->user();;
        return $userid;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $selfuserid = Auth::id();
        $otheruserid = $request->otherUserId;
        $JoinedLeauge = JoinedLeauge::with('listMatchesFullDetails')->where('userid', $otheruserid)->get();
        $challengesplayed  = $JoinedLeauge->count();
        $matchesplayed  = $JoinedLeauge->groupBy('matchkey')->count();
        $seriesplayed  = $JoinedLeauge->pluck('listMatchesFullDetails')->groupBy('series')->count();
        $wonchallenges = FinalResult::whereuserid($otheruserid)->count();
        $userdata = RegisteredUser::whereid($otheruserid)->first();
        $checkfollows = DB::table('getfollower')->get();
        $checkfollow = $checkfollows->where('userid', $otheruserid)->first();
        
        $countfollower = 0;
        $isfollow = 0;
        if (!empty($checkfollow)) {
            $getfollower = explode(',', $checkfollow->follower);
            $countfollower = count($getfollower);
            if (in_array($selfuserid, $getfollower)) {
                $isfollow = 1;
            }
        }
        $count = 0;
        if (!empty($checkfollows)) {
            foreach ($checkfollows as $vals) {
                $myfolow = explode(',', $vals->follower);
                if (in_array($otheruserid, $myfolow)) {
                    $count++;
                }
            }
        }
        $json = array();
        $json['challengesplayed'] = $challengesplayed;
        $json['matchesplayed'] = $matchesplayed;
        $json['seriesplayed'] = $seriesplayed;
        $json['wonchallenges'] = $wonchallenges;
        $json['userteam'] = $userdata->team;
        $json['userstate'] = $userdata->state;
        if (empty($userdata->image)) {
            $json['userimage'] = url('images/playe21.png');
        } else {
            $json['userimage'] = $userdata->image;
        }
        $json['userfollower'] = $countfollower;
        $json['userfollowing'] = $count;
        $json['isfollow'] = $isfollow;
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json(array($json));
    }

    public function forgotPassword(Request $request)
    {   
        $variable1 = "forgotPassword";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        if(is_numeric($request->username)){
            $validator = Validator::make($request->all(), [
                'username' => 'required|digits:10'
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'username' => 'required|email'
            ]);
        }
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $username = $request->username;
        $user = RegisteredUser::orWhere('email', $username)->orWhere('mobile', $username)->first();
        if($user){
            $code = rand(1000,9999);
            $message = [
                'name' => $username,
                'message' => $code.' is the OTP to reset your Sports Inning account password. Never share your OTP with anyone' 
            ];
            if(Helpers::checkEmail($username)){
                if(TempUser::updateOrCreate(['user_id'=> $user->id], ['code' => Hash::make($code), 'verify_details' => 'forgot'])){
                    Mail::to($username)->send(new ForgotPassword($message));
                }
            }else{
                if(TempUser::updateOrCreate(['user_id'=> $user->id], ['code' => Hash::make($code), 'verify_details' => 'forgot'])){
                  // Send Otp Using AWS sns
                     //$user->notify(new SendOTP($message['message'], $username));
                  //Send Otp Using treemultisoft
                   $mobile1 = '';
                    $message1 = '';
                    $mobile1 = $username;
                    $message1 = $message['message'];
                    Helpers::sendTextSmsNew($message1, $mobile1);
                }
            }   
            $Json[0]['success'] = true;
            $Json[0]['data'] = 'OTP for reseting password is sent successfully.';
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json, 200);
        }else{
            $Json[0]['success'] = false;
            $Json[0]['data'] = 'Credetials invaild.';
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json,400);
        }
    }

    

    public function matchCodeForReset(Request $request)
    {
        //if ($request->isMethod('post')){
            //dd($request);
            $variable1 = "matchCodeForReset";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        $username = $request->username;
        $code = $request->code;
        $newmailaddress = Helpers::getnewmail($username);
        $findlogin = DB::table('registerusers')->where(function ($query) use ($username, $newmailaddress) {
            $query->where('email', '=', $username);
            $query->orwhere('email', '=', $newmailaddress);
            $query->orwhere('mobile', $username);
        })->first();
        //Code Match with otp
        $tempUser = TempUser::whereuser_id($findlogin->id)->where('verify_details','forgot')->first();
        if(Hash::check($code,$tempUser->code)){
            TempUser::whereuser_id($findlogin->id)->delete();
            $json[0]['status'] = 1;
            $json[0]['token'] = Crypt::encrypt($findlogin->id);
            $json[0]['msg'] = 'Otp matched.';
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($json);
            die;
        } else {
            $json[0]['status'] = 0;
            $json[0]['token'] = 0;
            $json[0]['status'] = 0;
            $json[0]['msg'] = 'Invalid OTP';
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($json);
            die;
        }
        //}
    }

    public function verifyCode(Request $request){
            $variable1 = "verifyCode";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        if ($request->isMethod('post')) {
            $code = $request->code;
            $mobile = $request->number;
            $email = $request->email;
            $input['userid'] = $userid = Auth::id();
           // $finduserinfo = DB::table('registerusers')->where('id', $userid)->where('code', $code)->first();
            $thisfinduserinfo =  TempUser::where('code', $code)->where('user_id',$userid)->first();
            if (!empty($thisfinduserinfo)) {
                if ($email != '') {
                    $finduser =  TempUser::where('code', $code)->where('email',$email)->where('user_id',$userid)->first();
                    if($code === $finduser->code){
                    $dataupdate['email_verify'] = 1;
                    $dataupdate['email'] = $request->email;
                } else {
                    $json[0]['msg'] = 'Invalid Code';
                    $json[0]['status'] = 0;
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json($json);
                    die;
                }
                
            }
                if ($mobile != '') {
                    $finduser =  TempUser::where('code', $code)->where('mobile',$mobile)->where('user_id',$userid)->first();
                   if(!empty($finduser)){
                    if($code === $finduser->code){
                    $type = 'mobile_verify';
                    $ifbonusgets = 0;
                    if ($type == 'mobile_verify') {
                        $data['bonus'] = $amount = 50;
                            $ifbonusgets = 1;
                    }
                        if ($ifbonusgets == 1) {
                            $data =  ApiController::mobileverify($ifbonusgets, $userid, $finduser, $type, $data);
                        }
                    $dataupdate['mobile_verify'] = 1;
                    $dataupdate['mobile'] = $mobile;
                }
                else {
                    $json[0]['msg'] = 'Invalid Code';
                    $json[0]['status'] = 0;
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json($json);
                    die;
                }
                    }
                }
                $dataupdate['code'] = "";
                DB::table('registerusers')->where('id', $userid)->update($dataupdate);
                TempUser::where('user_id',$userid)->delete();
                $json[0]['msg'] = 'Verified succcessfully';
                $json[0]['status'] = 1;
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($json);
                die;
            
        }
        else {
            $json[0]['msg'] = 'Invalid Code';
            $json[0]['status'] = 0;
            return response()->json($json);
        }
        }
    }

    public function resetpassword(Request $request)
    {
            $variable1 = "resetpassword";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        if ($request->isMethod('post')) {
            $gettoken = Crypt::decrypt($request->get('token'));
            $data['password'] = Hash::make($request->password);
            $findloginforcode = DB::table('registerusers')->where('id', $gettoken)->first();
            if (!empty($findloginforcode)) {
                $data['code'] = 0;
                $findlogin = DB::table('registerusers')->where('id', $gettoken)->update($data);
                //Logout from All devices Start
                $data1['revoked'] = 1;
                DB::table('oauth_access_tokens')->where('user_id', $gettoken)->update($data1);
               //Logout from All devices End
                $json[0]['status'] = 1;
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($json);
            } else {
                $json[0]['status'] = 0;
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($json);
            }

        }
    }

    public function verifyMobileNumber(Request $request)
    {
        $variable1 = "verifyMobileNumber";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        $input['mobile'] = $mobile = $request->get('mobile');
        $input['userid'] = Auth::id();
        if (!preg_match('/^[0-9]{10}$/', $input['mobile'])) {
            $json[0]['msg'] = 'Please enter some valid mobile number';
            $json[0]['status'] = 0;
            return response()->json($json);
            die;
        }
        $findthisemail = DB::table('registerusers')->where('mobile', $input['mobile'])->first();
        if (!empty($findthisemail)) {
            $json[0]['msg'] = 'The mobile number you have entered is already in use.';
            $json[0]['status'] = 0;
            return response()->json($json);
            die;
        }
            $finduserinfo = RegisteredUser::where('id',$input['userid'])->first();
            if ($finduserinfo->mobile_verify == 1) {
                $json[0]['msg'] = 'You have already verified mobile number. You cannot change number now';
                $json[0]['status'] = 0;
                return response()->json($json);
                die;
            }
            $input['code'] = rand(1000, 9999);
            $message = "Your OTP is " . $input['code'] . " \r\n";
            //Send Otp Using AWS sns
            //$finduserinfo->notify(new SendOTP($message, $input['mobile']));
            // Send Otp Using treemultisoft
            $mobile1 = '';
            $message1 = '';
            $mobile1 = $input['mobile'];
            $message1 = $message;
            Helpers::sendTextSmsNew($message1, $mobile1);

            // $updatedata['code'] = $input['code'];
            // $updatedata['mobile'] = $input['mobile'];
            $code = $input['code'];
            $mobile = $input['mobile'];
            $userid = $input['userid'];
            TempUser::create(['code' => $code, 'verify_details' => 'VerifyMobile','mobile' => $mobile, 'user_id' =>$userid]);
            //DB::table('registerusers')->where('id', $input['userid'])->update($updatedata);
            $json[0]['msg'] = 'OTP Sent.';
            $json[0]['status'] = 1;
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($json);
            die;
    }

    public function allVerify(Request $request)
    {
        $variable1 = "allVerify";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        $id = auth()->user()->id;
        $userdata = RegisteredUser::find($id);
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($userdata->toArray());
    }

    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required'
        ]);
    if ($validator->fails()) {
        return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
    }
        $variable1 = "verifyEmail";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        $input['email'] = $email = $request->get('email');
        $ifEmail = Helpers::checkEmail($input['email']);
        if ($ifEmail != true) {
            $json[0]['msg'] = 'Please enter valid email address';
            $json[0]['status'] = 0;
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json($json);
            die;
        }
        $input['userid'] = Auth::id();
        $findthisemail = DB::table('registerusers')->where('email', $input['email'])->first();
        if (!empty($findthisemail)) {
            $json[0]['msg'] = 'The email address you have entered is already in use.';
            $json[0]['status'] = 0;
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json($json);
            die;
        }
            $finduserinfo = DB::table('registerusers')->where('id', $input['userid'])->first();
            if ($finduserinfo->email_verify == 1) {
                $json[0]['msg'] = 'You have already verified email address. You cannot change your email address now';
                $json[0]['status'] = 0;
                $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                return response()->json($json);
                die;
            }
            $code = rand(1000,9999);
            $username = 'User';
            $message = [
                'name' => $username,
                'message' => $code. ' is the OTP for your Sports Inning account. Never share your OTP with anyone.' 
            ];
            Mail::to($email)->send(new RegisterUser($message));
            // $updatedata['code'] = $code;
            // $updatedata['email'] = $input['email'];
            $email = $input['email'];
            $userid = $input['userid'];
            TempUser::create(['code' => $code, 'verify_details' => 'VerifyEmail','email' => $email, 'user_id' =>$userid]);
            //DB::table('registerusers')->where('id', $input['userid'])->update($updatedata);
            $json[0]['msg'] = 'OTP Sent.';
            $json[0]['status'] = 1;
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json($json);
            die;
    }

    public function logoutuser(Request $request)
    {
        $variable1 = "logoutuser";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        if ($request->user()) {
            $user = $request->user()->Token();
            $user->revoke();
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json([
                'status' => 1,
                'message' => 'Logout successfully'
            ]);
        }else {
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json([
                'status' => 0,
                'message' => 'Unable to Logout'
            ]);
        }
    }

    public function changepassword_android() //copied to authcontroller.php
    {
        $variable1 = "changepassword_android";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        $getid = $_GET['user_id'];
        $oldpassword = $_GET['oldpassword'];
        $newpassword = $_GET['newpassword'];
        $findusers = DB::table('registerusers')->where('id', $getid)->select('id', 'password')->first();
        if (!empty($findusers)) {
            if ($oldpassword != $findusers->password) {
                // echo json_encode(0);die;

                $json[0]['msg'] = 'Old password not matched.';
                $json[0]['status'] = 0;
                $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                return response()->json($json);
                die;

            } else {
                $data['password'] = $newpassword;
                DB::table('registerusers')->where('id', $findusers->id)->update($data);
                // echo json_encode(1);die;

                $json[0]['msg'] = 'Password updated succcessfully.';
                $json[0]['status'] = 1;
                $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
                return response()->json($json);
                die;
            }
        } else {
            // echo json_encode(0);die;

            $json[0]['msg'] = 'In valid user id.';
            $json[0]['status'] = 0;
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json($json);
            die;
        }
    }

    public function mystatusreview(Request $request)
    {
        $variable1 = "mystatusreview";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        $data['userid'] = $userid = $request->get('user_id');
        $findallreviews = DB::table('reviews')->where('userid', $userid)->first();
        $Json = array();
        $i = 0;
        if (empty($findallreviews)) {
            $Json[$i]['status'] = 'Not submit';
        } else {
            if ($findallreviews->status == 'pending') {
                $Json[$i]['status'] = 'pending';
            } else {
                $Json[$i]['status'] = 'approved';
            }
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }

    /*
     * Helper functions, available in ApiController and AndroidApiController also
     */
    public function registerprocess($request, $getinsertid)// duplicate: available in APiContoller.php also
    {
        $variable1 = "registerprocess";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        // check for a partner system //
        $findifPartner = DB::table('partners')->where('email', $request->get('username'))->first();

        $update['refercode'] = 'SI' . $this->generatereferralCode($request->get('username'));
        if (!empty($findifPartner)) {
            if ($findifPartner->status == 1) {
                $update['refercode'] = $findifPartner->partnercode;
                $update['is_partner'] = 1;
            }
        }
        // end for partner system //
        DB::table('registerusers')->where('id', $getinsertid)->update($update);
        // update in balance table//
        $blns['user_id'] = $getinsertid;
        $blns['balance'] = 0;
        $findifbalance = DB::table('userbalances')->where('user_id', $getinsertid)->first();
        if (empty($findifbalance)) {
            DB::table('userbalances')->insert($blns);
        }
        if ($request->get('device_id')) {
            $appid = $appdata['appkey'] = $request->get('device_id');
            $appdata['userid'] = $getinsertid;
            $findexist = DB::table('androidappid')->where('userid', $getinsertid)->where('appkey', $appid)->first();
            if (empty($findexist)) {
                DB::table('androidappid')->insert($appdata);
            }
        }
        // Bonus Given //
        $this->getbonus($getinsertid, 'signup');
        // if($request->get('androidid')){
        //  $this->getbonus($getinsertid,'android');
        // }
        // check for bounty system //
        if ($request->get('shareid')) {
            $decryptid = Crypt::decrypt($request->get('shareid'));
            $finduser = DB::table('registerusers')->where('id', $decryptid)->first();
            if (!empty($finduser)) {
                $this->getbonus($finduser->id, $request->get('sharevia'));
            }
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return 1;
    }

    public function tempUserEntry($input, $datau) // duplicate: available in APiContoller.php also
    {
        $variable1 = "tempUserEntry";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        $findifuser = DB::table('tempusers')->where('username', $input['username'])->first();
        if (!empty($findifuser)) {
            DB::table('tempusers')->where('id', $findifuser->id)->update($datau);
        } else {
            DB::table('tempusers')->insert($datau);
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        }
    }

    public static function getbonus($userid, $type)// duplicate: available in APiContoller.php also
    {
        $variable1 = "getbonus";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        date_default_timezone_set('Asia/Kolkata');

        $finduser = DB::table('registerusers')->where('id', $userid)->select('refer_id', 'signupbonus', 'androidbonus', 'referbonus', 'id')->first();
        $ifbonusgets = 0;
        if ($type == 'signup') {
           // $data['bonus'] = $amount = 51;
           $data['bonus'] = $amount = 60;
            if ($finduser->signupbonus == 0) {
                $ifbonusgets = 1;
            }
        }
        // else if($type=='android'){
        //  $androidapp = DB::table('androidappid')->get();
        //  ;
        //  $androidapp1 = DB::table('androidappid')->where('userid',$userid)->first();
        //      $appdaat = in_array($androidapp1->appkey,$androidapp);
        //  if(empty($appdaat)){
        //      $data['bonus'] =$amount =  51;
        //      if($finduser->androidbonus==0){
        //          $ifbonusgets=1;
        //      }
        //  }
        // }
        else if ($type == 'pan') {
            $data['bonus'] = $amount = 10;
            $ifbonusgets = 1;
        } else if ($type == 'bank') {
            $data['bonus'] = $amount = 10;
            $ifbonusgets = 1;
        } else if ($type == 'facebook') {
            $data['bonus'] = $amount = 111;
            $ifbonusgets = 1;
        } else if ($type == 'twitter') {
            $data['bonus'] = $amount = 111;
            $ifbonusgets = 1;
        } else if ($type == 'whatsapp') {
            $data['bonus'] = $amount = 111;
            $ifbonusgets = 1;
        }
        /* bonus to main user */
        if ($ifbonusgets == 1) {
            ApiController::givebonusToUser($ifbonusgets, $userid, $finduser, $type, $data);
        }
        /* bonus for the refered user */
        // if($finduser->refer_id!=0){
        // $referid = $finduser->refer_id;
        // $ifbonusget = 0;
        // $data=array();
        // if($type=='signup'){
        // $data['bonus'] = $amount =  60;
        // $ifbonusget = 1;
        // }
        // else if($type=='android'){
        // $data['bonus'] = $amount =  51;
        // if($finduser->androidbonus==0){
        // $ifbonusget=1;
        // }
        // }
        // ApiController::givebonusToUser($ifbonusget,$referid,$finduser,$type,$data,1);
        // }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
    }

    // public function accessrules() // duplicate: available in AndroidApiCOntroller.php
    // {
    //     header('Access-Control-Allow-Origin: *');
    //     header("Access-Control-Allow-Credentials: true");
    //     header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
    //     header('Access-Control-Max-Age: 1000');
    //     header('Access-Control-Allow-Headers: Authorization');
    //     header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token');
    // }
    public static function generatereferralCode($username){
        $refercode = $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $refercode = '';
        $max = strlen($characters) - 1;
        for ($i = 0; $i < 4; $i++){
            $refercode.= $characters[mt_rand(0, $max)];
        }
        $charcode =strtoupper(substr($username, 0, 3));
        $refer_code = $charcode.$refercode;
        $findifExist = DB::table('registerusers')->where('refercode',$refer_code)->count();
        if($findifExist==0){
            return $refer_code;
        }else{
            return $refer_code.rand(00,99);
        }
    }
    //login with otp match
    public function otpLogin(Request $request){
        $variable1 = "otpLogin";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        $check  = '';
        if(is_numeric($request->email)){
            $message = [
              'email.digits' => 'The mobile number must be 10 digits.',
            ];
            $validator = Validator::make($request->all(), [
                'email' => 'required|digits:10'
            ],$message);
            
        }else{
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'device_id' => 'sometimes'
            ]);
        }
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $devicestatus = '';
        if($request->device_id != ''){
            $devicestatus = 'Activate';
            $deviceids = 0;
            $deviceids = RegisteredUser::wheredevice_id($request->device_id)->count();
            if($deviceids > 0){
                $devicestatus = 'Duplicate';
            }
        }
        
        $code = rand(1000,9999);
        $message = [
            'name' => $request->name,
            'message' => $code. ' is the login OTP for your Sports Inning account'
        ];
            if(is_numeric($request->email)){
                $check = RegisteredUser::wheremobile($request->email)->first();
                if(empty($check)){
                    return response()->json([
                        'message' => 'Unauthorized'
                    ], 401);
                }
                $userRegistered = TempUser::create(['code' => Hash::make($code), 'verify_details' => 'otpLogin', 'mobile' =>$request->email, 'device_id' => $request->device_id,
                'devicestatus'=>$devicestatus]);
                if($userRegistered){
                    //Send Otp Using AWS sns
                    //$userRegistered->notify(new SendOTP($message['message'], $userRegistered->mobile));
                     // Send Otp Using treemultisoft
                    $mobile1 = '';
                    $message1 = '';
                    $mobile1 = $userRegistered->mobile;
                    $message1 = $message['message'];
                    Helpers::sendTextSmsNew($message1, $mobile1);
                }
            }else{
                $check = RegisteredUser::whereemail($request->email)->first();
                if(empty($check)){
                    return response()->json([
                        'message' => 'Unauthorized'
                    ], 401);
                }
                $userRegistered = TempUser::create(['code' => Hash::make($code), 'verify_details' => 'otpLogin','email' =>$request->email, 'device_id' => $request->device_id,
                'devicestatus'=>$devicestatus]);
                if($userRegistered){
                    Mail::to($request->email)->send(new RegisterUser($message));
                }
            }
            if(is_numeric($request->email)){
                $token = $userRegistered->id.'/'.'mobile'.'/'.'/otpLogin';
                $crypttoken = Crypt::encrypt($token);
                $Json['status'] = 1;
                $Json['token'] = $crypttoken;
                $Json['data'] ='OTP sent. Please find it.';
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json, 200); 
            }else{
                $token = $userRegistered->id.'/'.'email'.'/'.'/otpLogin';
                $crypttoken = Crypt::encrypt($token);
                $Json['status'] = 1;
                $Json['token'] = $crypttoken;
                $Json['data'] ='OTP sent. Please find it.';
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json, 200);  
            }
        //}
    }
    //Login with OTP , OTP match
    public function loginOTPMatch(Request $request){
        try {
        $variable1 = "loginOTPMatch";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
            $validator = Validator::make($request->all(), [
                'otp' => 'required|digits:4',
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            $otp = $request->otp;
            $tempUser = TempUser::where('verify_details','otpLogin')->where('orgcode',$otp)->first();
            if(!empty($tempUser)){
            if(Hash::check($otp,$tempUser->code)){
                $Json['status'] = 1;
                $Json['msg'] = 'OTP Match.';
                TempUser::whereorgcode($otp)->delete();
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
            }
        }
        else{
            $Json['status'] = 0;
            $Json['msg'] = 'Incorrect OTP.';
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
        }
    
    return response()->json($Json);

        } catch (Exception $e) {
            Log::error('Exception in loginOTPMatch method of AuthController --- '.$e);
        }
    }

    public function loginUser1(Request $request){
        $variable1 = "loginUser";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        if(Helpers::checkEmail($request->email)){
            $type = 'email';
            $cred = ['email' => request('email'), 'password' => request('password')];
        }else{
            $type = 'mobile';
            $cred = ['mobile' => request('email'), 'password' => request('password')];
        }
        if(!Auth::attempt($cred)){
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }else{
            if ((isset($request->androidid) || isset($request->device_id)) && Auth::user()->activation_status == 'activated') {
                if (isset($request->androidid)) {
                    AndroidAppId::updateOrCreate(
                        ['userid' => Auth::user()->id],
                        ['appkey' => $request->androidid]
                    );
                }
                if (isset($request->device_id)) {
                        $userid = Auth::user()->id;
                        $userdevceid = RegisteredUser::whereid($userid)->first();
                        $userdeviceid = $userdevceid->device_id;
                        if($userdeviceid == NULL){
                            $deviceid = $request->device_id;
                        }
                        else{
                            $deviceid = $userdeviceid;
                        }
                            $devicestatus = 'Activate';
                            $deviceids = 0;
                            $deviceids = RegisteredUser::wheredevice_id($request->device_id)->count();
                            if($deviceids > 0){
                                $devicestatus = 'Duplicate';
                            }
                    RegisteredUser::whereid($userid)->update(['device_id' =>  $deviceid, 'devicestatus' => $devicestatus]);
                }
            }
            if(auth()->user()->email_verify == 0 && auth()->user()->mobile_verify == 0){
                $token = auth()->user()->id.'/'.$type.'/'.Crypt::encrypt($request->password).'/register';
                $crypttoken = Crypt::encrypt($token);
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json(['success' => true, 'data'=> ['userVerified'=>false,'token'=>$crypttoken]]);
            }
            $response_data = $this->createAuthToken($request);
            $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
            return $response_data;
        }
    }


    //lgoin with password
    public function loginUser(Request $request){
        $variable1 = "loginUser";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $devicestatus = '';
        if($request->device_id != ''){
            $devicestatus = 'Activate';
            $deviceids = 0;
            $deviceids = RegisteredUser::wheredevice_id($request->device_id)->count();
            if($deviceids > 0){
                $devicestatus = 'Duplicate';
            }
        }
        $code = rand(1000,9999);
        $message = [
            'name' => $request->name,
            'message' => $code. ' is the OTP for your Sports Inning account. Never share your OTP with anyone'
        ];
        if(Helpers::checkEmail($request->email)){
            $type = 'email';
            $cred = ['email' => request('email'), 'password' => request('password')];
            
        }else{
            $type = 'mobile';
            $cred = ['mobile' => request('email'), 'password' => request('password')];
            
        }
        if(!Auth::attempt($cred)){
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }else{
            if(Helpers::checkEmail($request->email)){
            $userRegistered = TempUser::create(['code' => Hash::make($code), 'verify_details' => 'otpLogin','name' => $request->name, 'mobile' =>$request->email,'device_id' => $request->device_id,
            'devicestatus'=>$devicestatus,'orgcode' => $code]);
            if($userRegistered){
            Mail::to($request->email)->send(new RegisterUser($message));
            }
        }  else{
            $mobile1 = $request->email;
            $message1 = $message['message'];
            $userRegistered = TempUser::create(['code' => Hash::make($code), 'verify_details' => 'otpLogin','name' => $request->name, 'mobile' =>$request->email,'device_id' => $request->device_id,
                'devicestatus'=>$devicestatus,'orgcode' => $code]);
                if($userRegistered){
            Helpers::sendTextSmsNew($message1, $mobile1);
                }
            }
            if ((isset($request->androidid) || isset($request->device_id)) && Auth::user()->activation_status == 'activated') {
                if (isset($request->androidid)) {
                    AndroidAppId::updateOrCreate(
                        ['userid' => Auth::user()->id],
                        ['appkey' => $request->androidid]
                    );
                }
                if (isset($request->device_id)) {
                        $userid = Auth::user()->id;
                        $userdevceid = RegisteredUser::whereid($userid)->first();
                        $userdeviceid = $userdevceid->device_id;
                        if($userdeviceid == NULL){
                            $deviceid = $request->device_id;
                        }
                        else{
                            $deviceid = $userdeviceid;
                        }
                            $devicestatus = 'Activate';
                            $deviceids = 0;
                            $deviceids = RegisteredUser::wheredevice_id($request->device_id)->count();
                            if($deviceids > 0){
                                $devicestatus = 'Duplicate';
                            }
                    RegisteredUser::whereid($userid)->update(['device_id' =>  $deviceid, 'devicestatus' => $devicestatus]);
                }
            }
            if(auth()->user()->email_verify == 0 && auth()->user()->mobile_verify == 0){
                $token = auth()->user()->id.'/'.$type.'/'.Crypt::encrypt($request->password).'/register';
                $crypttoken = Crypt::encrypt($token);
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json(['success' => true, 'data'=> ['userVerified'=>false,'token'=>$crypttoken]]);
            }
            $response_data = $this->createAuthToken($request);
            $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
            return $response_data;
        }
    }
    public function createAuthToken($request){
       $request->request->add([
                'username' => request('email'),
                'password' => request('password'),
                'grant_type' => 'password',
                'client_id' => Config::get('constants.ID'),
                'client_secret' => Config::get('constants.SECRET'),
                'scope' => '*'
        ]);
        $tokenRequest =$request->create(
                env('APP_URL').'/oauth/token',
                'post'
        );
        $response_data = Route::dispatch($tokenRequest);
        return $response_data;
    }
    // login with mobile token generate
    public function createAuthToken1($request){
        $variable1 = "createAuthToken1";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        if(is_numeric($request->email)){
                 $email  = $request->email;
                 $user = RegisteredUser::where('mobile', $email)->first();
                 Auth::login($user);
                 $user = Auth::user(); 
                 $success =  $user->createToken('MyApp')->accessToken;
                 $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                 return response()->json(['access_token' => $success,"status" => "success"]);
     }else{
                 $email  = $request->email;
                 $user = RegisteredUser::where('email', $email)->first();
                 Auth::login($user);
                 $user = Auth::user(); 
                 $success =  $user->createToken('MyApp')->accessToken; 
                 $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                 return response()->json(['access_token' => $success,"status" => "success"]);
                 
     }
    }
    
    public function authWithSocialAccount(Request $request)
    {
        try {
            $variable1 = "authWithSocialAccount";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
            if($request->social_type == 'google'){
                $client = new \Google_Client(['client_id' => Config::get('constants.GOOGLE_CLIENT_ID')]);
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
                $accessToken =Config::get('constants.FACEBOOK_APP_ID').'|'.Config::get('constants.FACEBOOK_SECRET');
                $url = "https://graph.facebook.com/debug_token?access_token=".$accessToken."&input_token=".$request->access_token;
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "GET",
                ));
                $response = curl_exec($curl);
                curl_close($curl);
                $requestArray = json_decode($response,1);
                $userId = $requestArray['data']['user_id'];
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
        } catch (\Exception $e) {
            Log::error("Error while authWithSocialAccount-->" . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Something went wrong. Kindly try after sometime.'
            ], __(500));
        }
    }
    public function refreshToken(Request $request){
        return 'working';
        $variable1 = "refreshToken";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        $validator = Validator::make($request->all(), [
            'refreshToken' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        // $refreshtoken = $request->get('refreshToken');
        // DB::table('oauth_access_tokens')
        // ->join('oauth_refresh_tokens', 'oauth_access_tokens.id', 'oauth_refresh_tokens.access_token_id')
        //  ->where('oauth_refresh_tokens.id', $refreshtoken)
        //  ->delete();
        $request->request->add([
            'grant_type' => 'refresh_token',
            'refresh_token' => $request->get('refreshToken'),
            'client_id' => Config::get('constants.ID'),
            'client_secret' => Config::get('constants.SECRET'),
            'scope' => '*'
    ]);
        $tokenRequest =$request->create(
            env('APP_URL').'/oauth/token',
            'post'
    );
    $response_data = Route::dispatch($tokenRequest);
    $variable3 = Carbon::now();
    Log::info('API END Time:- '. $variable3);
    return $response_data;
        //return json_decode((string) $response->getBody(), true);
    }
    // public function testMail(){
    //     // dd(auth()->user());
    //     RegisteredUser::find(auth()->user()->id)->notify(new SendOTP('title', '+918894666684'));
    //     return 'success';
    //     // Mail::to('ashishchauhan9596@gmail.com')->send(new Test($otp));
    // }


}
