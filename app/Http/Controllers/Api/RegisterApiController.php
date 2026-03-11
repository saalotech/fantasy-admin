<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

use App\Http\Controllers\CricketapiController;

use Hash;
use Auth,Validator;
use Carbon\Carbon;

//Models
use App\Models\State;
use App\Models\RegisterUserTemp;
use App\Models\Registerusers;
use App\Models\Otp;
use App\Models\User;
//end

class RegisterApiController extends Controller
{
   public function state_list()
    {
        $stateData = State::select('id','name')->get();
        return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => 'Please Find the State List.!',
                    'result' => $stateData 
        ], 201);
    }
    public function register_mobile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|digits_between:10,10|unique:registerusers,mobile',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }

        //////////      TO CHECK LIMIT TO SEND MAXIMUM OTP    /////////////////////////
        
        $otp = Otp::select('count','id')->where('mobile', $request->mobile)->first();
        if (!empty($otp)) {
            if ($otp->count >= config('global.OTP_MAX_LIMIT')) {

                return response([
                    'status' =>  config('global.STATUS_FAILURE'),
                    'message' => 'You have reached maximum OTP limit on your phone number. Please contact to support.!',
                    // 'result' => ["tempUserId"=>$userRegistered->id]
                ], 201);

           
            } else {
          
                $otpUpdate =Otp::where('id',$otp->id)->update(['count'=>$otp->count+1]); 
            }
        } else {
            Otp::create([
                'mobile' => $request->mobile,
                'count'  => 0
            ]);
        }      

        $rand = rand(1000000, 9999999);

        $refer_code = 'royal11';
        
        $refer_code_making = strtoupper(str_replace('@', '', str_replace('.', '', substr($refer_code, 0, 5)))) . $rand;

        if (!empty($request->refer_code)) {

            $finduser = RegisterUser::where('refercode', $request->refer_code)->first();
        } else {

            $finduser = "";
        }

        if ($finduser == "") {

            $refer_id_register = "";

            $refer_id_balance = "";
        } else {

            $balance_in_referer = UserBalance::where('user_id', $finduser->id)->first();

            $refer_id_register = $finduser->id;

            $refer_id_balance = $finduser->id;
        }



        $rand2 = rand(100000, 999999);

        $code = $rand2;

        $emailotp_rand = rand(100000, 999999);

        $email_code = $emailotp_rand;


        $deviceId = $request->deviceId ;

        $fcmToken = $request->fcmToken;

        $activation_status = 'activated';

        $checkRegisterUser = RegisterUserTemp::select('id')->where('mobile',$request->mobile)->first();

        if($checkRegisterUser) {
           $userUpdate  = RegisterUserTemp::find($checkRegisterUser->id);
           $userUpdate->email = $request->email;
           $userUpdate->password = Hash::make($request->password);
           $userUpdate->pass_token = $request->password;
           $userUpdate->mobile = $request->mobile;
           $userUpdate->activation_status = $activation_status;
           if(!empty($deviceId))
            $userUpdate->device_id = $deviceId;
           $userUpdate->fcmToken  = $fcmToken;
           $userUpdate->refercode = $refer_code_making;
           $userUpdate->refer_id  = isset($finduser->id) ? $finduser->id : 0;
           $userUpdate->code    = $code;
           $userUpdate->email_code = $email_code;
           $userUpdate->save();
       }
     
        else
        RegisterUserTemp::create([

            'email' => $request->email,
            'password' => Hash::make($request->password),
            'pass_token' => $request->password,
            'mobile' => $request->mobile,
            'activation_status' => $activation_status,
            'device_id' => $deviceId,
            'fcmToken'  => $fcmToken,
            'refercode' => $refer_code_making,
            'refer_id'  => isset($finduser->id) ? $finduser->id : 0,
            'code'    => $code,
            'email_code' => $email_code,
     
        ]);



        $find_user = RegisterUserTemp::where('email', $request->email)->orderBy('id', 'DESC')->first();

        $user_id = $find_user->id;

        $balance_bls = 0;

        $balance_wng = 0;

        $balance_bns = 0;

        $user_info_return = RegisterUserTemp::where('email', $request->email)->orderBy('id', 'DESC')->first();

        $randum = rand(100000, 999999);

        $custom_token = $user_id . $randum;

        $user_info_return->custom_user_token = $custom_token;

        $txtmsg = 'Dear Royal11 user Your Verification code is: ' . $code . '. Thank You For Choosing Royal11.' . "\n\n " . config('global.OTP_AUTO_VERIFY');

        $txtmsg_notify = 'Your Verification code is: ' . $code;
        $titleget = 'Verification OTP!';
        // Helpers::sendnotification_sms_fix($titleget,$txtmsg,'',$fcmToken);


        // Helpers::sendTextSmsNew($txtmsg, $request->mobile);

        // MailController::sendVerificationMailOnRegister($request->email);
        


        return response([
                    'status' => config('global.STATUS_SUCCESS'),
                    'message' => 'Please Enter OTP to Continue!',
                    // 'result' => ["tempUserId"=>$userRegistered->id]
        ], 201);

    }
    public function registerMobileOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' =>'required',
            'mobile' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $checkRegisterStatus = RegisterUserTemp::where('mobile',$request->mobile)->first();

        if($checkRegisterStatus){
            if($checkRegisterStatus->status == 3)
                return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => 'User Already Register Please use Forgot Password!',
                ], 201);
            else{
                if($checkRegisterStatus->code == $request->otp){
                    // $team = explode(' ',$checkRegisterStatus->name);
                    // $team = $team[0].$checkRegisterStatus->refercode;
                    $createUser = User::create([
                        'mobile' => $checkRegisterStatus->mobile,
                        'activation_status' => $checkRegisterStatus->activation_status,
                        'device_id' => $checkRegisterStatus->deviceId,
                        'fcmToken'  => $checkRegisterStatus->fcmToken,
                        'refercode' => $checkRegisterStatus->refercode,
                    ]);
                    $checkRegisterStatusUpdate = RegisterUserTemp::find($checkRegisterStatus->id);
                    $checkRegisterStatusUpdate->status = 3;
                    $checkRegisterStatusUpdate->save();
                    if($createUser)
                        return response([
                            'status' => config('global.STATUS_SUCCESS'),
                            'message' => 'User Successfully Register Please Login!',
                        ], 201);
                    else{
                        return response([
                            'status' => config('global.STATUS_FAILURE'),
                            'message' => 'Problem in adding the user',
                        ], 201);
                    }
                }else
                {
                    return response([
                        'status' => config('global.STATUS_FAILURE'),
                        'message' => "Otp does't Match",
                    ], 201);
                }
            }
        }else{
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => 'User Not found Please do registration Again',
            ], 201);
        }

    }

    public static function generatereferralCode($username){
        $refercode = $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $refercode = '';
        $max = strlen($characters) - 1;
        for ($i = 0; $i < 4; $i++){
            $refercode.= $characters[mt_rand(0, $max)];
        }
        $charcode =strtoupper(substr($username, 0, 3));
        $refer_code = $charcode.$refercode;
        $findifExist = RegisteredUser::where('refercode',$refer_code)->count();
        if($findifExist==0){
            return $refer_code;
        }else{
            return $refer_code.rand(00,99);
        }
    }
}
