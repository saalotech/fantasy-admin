<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;



use App\Helpers\Helpers;
use App\Http\Controllers\ApiController;
use App\Models\RegisterUser;
use App\Notifications\SendOTP;
use App\TempUser;
use Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Validator;
use Auth;
use Illuminate\Support\Facades\Notification;
use App\Mail\MailVerify;
use App\Mail\ForgotPassword;
use App\Mail\RegisterUser as VerifyEmail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Jobs\Commissionjob;
use App\Userstat;
use App\Models\User;

use App\Models\Upi;

 

class RegisterController extends Controller
{
    public function add_cash(Request $request)
    {
        $amount = $request->amount;
        $data = Upi::where('id',1)->first();
        $Json[0]['status'] = 1;
        $Json[0]['link'] = 'upi://pay?pa='.$data->upi.'&pn='.$data->upi.'&cu=INR&am='.$amount;
        $Json[0]['msg'] = 'Please use the link';
        return response()->json($Json);

    }
     public function refreshToken(Request $request){
        // return 'working';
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
        $checkUser = RegisterUser::where('id',$request->user()->id)->first();
        $token = $checkUser->createToken('MyApp')->accessToken;
        $crypttoken = $token;
        $variable3 = Carbon::now();
        $request->request->add([
            'grant_type' => 'refresh_token',
            'refresh_token' => $token,
            'scope' => '*'
            ]);
            $tokenRequest =$token;
        $response_data = $tokenRequest;
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return $response_data;
        //return json_decode((string) $response->getBody(), true);
    }
     public function forgotPassword(Request $request)
    {   
         $variable1 = "forgotPassword";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        $validator = Validator::make($request->all(), [
            'username' => 'required|email'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $username = $request->username;
        $user = RegisterUser::orWhere('email', $username)->orWhere('mobile', $username)->first();
        if($user){
            $code = rand(1000,9999);

            // $code = '1234';
            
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
                    // Helpers::sendTextSmsNew($message1, $mobile1);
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
    public function registerNew(Request $request){
        try{
            $variable1 = "RegisterNew";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2); 
        if(is_numeric($request->email)){
            $message = [
              'email.digits' => 'The mobile number must be 10 digits.',
              'email.unique' => 'The mobile number is already taken.'  
            ];
            $validator = Validator::make($request->all(), [
                'email' => 'required|digits:10|unique:registerusers,mobile',
                'password' => 'required|min:6',
                'referralCode' => 'sometimes'
            ],$message);
            
        }else{
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|email|unique:registerusers,email',
                'password' => 'required|min:6',
                'referralCode' => 'sometimes',
                'device_id' => 'sometimes'
            ]);
        }
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $devicestatus = '';
        $referalCode = RegisterUser::where('refercode',$request->referralCode)->value('id');
        if($request->device_id != ''){
            $devicestatus = 'Activate';
            $deviceids = 0;
            $deviceids = RegisterUser::wheredevice_id($request->device_id)->count();
            if($deviceids > 0){
                $devicestatus = 'Duplicate';
            }
            }
        if($referalCode != ''){
            $userRegisteredArray['refer_id'] = $referalCode;
        }
        $refercode = $this->generatereferralCode($request->email);
       
        // $code = rand(1000,9999);

        $code = '1234';

        // $message = [
        //     'name' => $request->name,
        //     'message' => $code. ' is the OTP for your Sports Inning account. Never share your OTP with anyone'
        // ];
          
            $userRegistered = TempUser::create(['code' => Hash::make($code), 'verify_details' => 'register','name' => $request->name, 'email' =>$request->email, 'mobile' =>$request->mobile,'password' => $request->password, 'device_id' => $request->device_id,
            'devicestatus'=>$devicestatus, 'refercode' =>$refercode, 'refer_id' => $referalCode, 'uniqueMobEmail' =>$request->email,'orgcode'=>$code]);
            $token = $userRegistered->id.'/'.'mobile'.'/'.Crypt::encrypt($request->password).'/register';
            $crypttoken = Crypt::encrypt($token);
            // if($userRegistered){
            //     Mail::to($request->email)->send(new VerifyEmail($message));
            // }
            $Json[0]['status'] = 1;
            $Json[0]['token'] = $crypttoken;
            $Json[0]['data'] ='Registered successfully. Please find OTP on regsitered email.';
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json, 200);  
        
        } catch (Exception $e) {
            Log::error('Exception in RegisterNew method of RegisterController --- '.$e);
        }
        
    }
    public function userVerify(Request $request)
    {
        $message = [
              'token' => 'The token field is required.',
              'otp.unique' => 'The Otp filed is required.'  
        ];
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'otp' => 'required|min:4',
        ],$message);

        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $variable1 = "userVerify";
        $variable2 = Carbon::now();
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2); 
        

        $otp = $request->get('otp');
        $token = $request->get('token');
        $newtoken = Crypt::decrypt($token);
        $data = explode('/',$newtoken);
        $userid = $data['0'];
        $register = $data['3'];
        $pass = Crypt::decrypt($data['2']);




        $tempUser = TempUser::where('id',$userid)->orderBy('id','desc')->first();




        $password = $request->otp;
        $hash = $tempUser->code;
        // return $password.'akash-'.$hash;
        if(!empty($tempUser)){

            $checkEmail = RegisterUser::orWhere('email', $tempUser->registerusers)->orWhere('mobile', $tempUser->mobile)->first();
            if($checkEmail)
                return response()->json(['success'=>false,'error'=> 'User already register with us try to use forgot password'], 400);


        if(password_verify($password, $hash)){
            
            $userRegisteredArray = [
                'name' => $tempUser->name,
                'email' => $tempUser->email,
                'mobile' => $tempUser->mobile,
                'password' => Hash::make($tempUser->password),
                'device_id' => $tempUser->device_id,
                'devicestatus'=>$tempUser->devicestatus,
                'refercode' => $tempUser->refercode,
                'refer_id' => $tempUser->refer_id,
                'uniqueMobEmail' => $tempUser->uniqueMobEmail,
                'mobile_verify' =>1,
                'email_verify' =>1
                  
            ];
            $userRegisteredArray['email_verify'] = 1;
            $userRegisteredArray['activation_status'] = 'activated';

            $userRegister=RegisterUser::create($userRegisteredArray);
            $newuseradd = array();
            $newuseradd['userid'] = $userRegister->id;
            Userstat::create($newuseradd);
            if(($tempUser->refer_id != '') && (!empty($tempUser->refer_id))){
               $totalcon =  Userstat::where('userid', $tempUser->refer_id)->first();
                Userstat::where('userid', $tempUser->refer_id)->update(['totalfstref' => $totalcon->totalfstref + 1]);
                DB::table('userbalances')->insert(['user_id' => $userRegister->id,'refer_id'=>$tempUser->refer_id,'balance' => 0,'winning' => 0,'bonus' => 200]);
           }else{
                DB::table('userbalances')->insert(['user_id' => $userRegister->id,'refer_id'=>0,'balance' => 0,'winning' => 0,'bonus' => 200]);
           }
           $scndlvluser = RegisterUser::where('id',$tempUser->refer_id)->first();

           if(!empty($scndlvluser)){
            $scndlvluser1 = $scndlvluser->refer_id;
            if($scndlvluser1 != 0){
            $totalcon =  Userstat::where('userid', $scndlvluser1)->first();
            Userstat::where('userid', $scndlvluser1)->update(['totalscndlvlref' => $totalcon->totalscndlvlref + 1]);
            $thrdlvluser = RegisterUser::where('id',$scndlvluser1)->first();
           if(!empty($thrdlvluser)){
            $thrdlvluser1 = $thrdlvluser->refer_id;
            if($thrdlvluser1 != 0){
                $totalcon =  Userstat::where('userid', $thrdlvluser1)->first();
            Userstat::where('userid', $thrdlvluser1)->update(['totalthrdlvlref' => $totalcon->totalthrdlvlref + 1]);
            $finduser =  RegisterUser::where('id', $userRegister->id)->first();
                    $userid = $finduser->id; 
                    $type = 'signupuser';
                    $ifbonusgets = 0;
                    if ($type == 'signupuser') {
                        $data['bonus'] = $amount = 50;
                        if ($finduser->signupbonus == 0) {
                            $ifbonusgets = 1;
                        }
                    }  
                    // if ($ifbonusgets == 1) {
                    //     $data =  ApiController::givebonusToUser($ifbonusgets, $userid, $finduser, $type, $data);
                    //     }
            TempUser::whereid($userid)->delete();
            $data = [
                'email' => $tempUser->email,
                'password' => $tempUser->password
            ];
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return $this->loginUser1($data);
            }

        }else{
            $Json[0]['status'] = 0;
            $Json[0]['msg'] = 'OTP not matched.';
            $json[0]['token'] = 0;
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);

        }
        }else{
            $Json[0]['status'] = 0;
            $Json[0]['msg'] = 'Email Not Found.';
            $json[0]['token'] = 0;
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);

            }
        }
        
        $data = [
            'email' => $tempUser->email,
            'password' => $tempUser->password
        ];
        $checkUser = RegisterUser::where('email',$data['email'])->first();

        if($checkUser){
            if(password_verify($data['password'], $checkUser->password)){
                    $token = $checkUser->createToken('APIToken')->accessToken;
                    $crypttoken = $token;
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                     return response(['token_type' => 'Bearer','expires_in'=>'604799', 'access_token' => $crypttoken,'refresh_token' => $crypttoken],200);
            }
        }else
        {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        }
    }
    }
    public function registerVerify(Request $request)
    {
        $message = [
              'email.digits' => 'The email field is required.',
              'otp.unique' => 'The Otp filed is required.'  
        ];
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:registerusers,email',
            'otp' => 'required|min:4',
        ],$message);

        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $tempUser = TempUser::where('email',$request->email)->orderBy('id','desc')->first();

        $password = $request->otp;
        $hash = $tempUser->code;
        // return $password.'akash-'.$hash;
        if(!empty($tempUser)){
        if(password_verify($password, $hash)){
            
            $userRegisteredArray = [
                'name' => $tempUser->name,
                'email' => $tempUser->email,
                'mobile' => $tempUser->mobile,
                'password' => Hash::make($tempUser->password),
                'device_id' => $tempUser->device_id,
                'devicestatus'=>$tempUser->devicestatus,
                'refercode' => $tempUser->refercode,
                'refer_id' => $tempUser->refer_id,
                'uniqueMobEmail' => $tempUser->uniqueMobEmail,
                'mobile_verify' =>1,
                'email_verify' =>1
                  
            ];
            $userRegisteredArray['email_verify'] = 1;
            $userRegisteredArray['activation_status'] = 'activated';

            $userRegister=RegisterUser::create($userRegisteredArray);
            
            $newuseradd = array();
            $newuseradd['userid'] = $userRegister->id;
            Userstat::create($newuseradd);
            if(($tempUser->refer_id != '') && (!empty($tempUser->refer_id))){
               $totalcon =  Userstat::where('userid', $tempUser->refer_id)->first();
               DB::table('userbalances')->insert(['user_id' => $userRegister->id,'refer_id'=>$tempUser->refer_id,'balance' => 0,'winning' => 0,'bonus' => 200]);
                Userstat::where('userid', $tempUser->refer_id)->update(['totalfstref' => $totalcon->totalfstref + 1]);
           }else{
            DB::table('userbalances')->insert(['user_id' => $userRegister->id,'refer_id'=>0,'balance' => 0,'winning' => 0,'bonus' => 200]);
           }
           $scndlvluser = RegisterUser::where('id',$tempUser->refer_id)->first();

           if(!empty($scndlvluser)){
            $scndlvluser1 = $scndlvluser->refer_id;
            if($scndlvluser1 != 0){
            $totalcon =  Userstat::where('userid', $scndlvluser1)->first();
            Userstat::where('userid', $scndlvluser1)->update(['totalscndlvlref' => $totalcon->totalscndlvlref + 1]);
            $thrdlvluser = RegisterUser::where('id',$scndlvluser1)->first();
           if(!empty($thrdlvluser)){
            $thrdlvluser1 = $thrdlvluser->refer_id;
            if($thrdlvluser1 != 0){
                $totalcon =  Userstat::where('userid', $thrdlvluser1)->first();
            Userstat::where('userid', $thrdlvluser1)->update(['totalthrdlvlref' => $totalcon->totalthrdlvlref + 1]);
            $finduser =  RegisterUser::where('id', $userRegister->id)->first();
                    $userid = $finduser->id; 
                    $type = 'signupuser';
                    $ifbonusgets = 0;
                    if ($type == 'signupuser') {
                        $data['bonus'] = $amount = 50;
                        if ($finduser->signupbonus == 0) {
                            $ifbonusgets = 1;
                        }
                    }  
                    // if ($ifbonusgets == 1) {
                    //     $data =  ApiController::givebonusToUser($ifbonusgets, $userid, $finduser, $type, $data);
                    //     }
            TempUser::whereid($userid)->delete();
            $data = [
                'email' => $tempUser->email,
                'password' => $tempUser->password
            ];
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return $this->loginUser1($data);
            }

        }else{
            $Json[0]['status'] = 0;
            $Json[0]['msg'] = 'OTP not matched.';
            $json[0]['token'] = 0;
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);

        }
        }else{
            $Json[0]['status'] = 0;
            $Json[0]['msg'] = 'Email Not Found.';
            $json[0]['token'] = 0;
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);

            }
        }
        
        $data = [
            'email' => $tempUser->email,
            'password' => $tempUser->password
        ];
        $checkUser = RegisterUser::where('email',$data['email'])->first();

        if($checkUser){
            if(password_verify($data['password'], $checkUser->password)){
                    $token = $checkUser->createToken('APIToken')->accessToken;
                    $crypttoken = $token;
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                     return response(['token_type' => 'Bearer','expires_in'=>'604799', 'access_token' => $crypttoken,'refresh_token' => $crypttoken],200);
            }
        }else
        {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        }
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

        $checkUser = RegisterUser::where('email',$request->email)->first();

        
        if($checkUser){
            if(password_verify($request->password, $checkUser->password)){
                    $token = $checkUser->createToken('APIToken')->accessToken;
            }
            
        }



        return $token;
        // if(Helpers::checkEmail($request->email)){
        //     $type = 'email';
        //     $cred = ['email' => request('email'), 'password' => request('password')];
        // }else{
        //     $type = 'mobile';
        //     $cred = ['mobile' => request('email'), 'password' => request('password')];
        // }
        // if(!Auth::attempt($cred)){
        //     return response()->json([
        //         'message' => 'Unauthorized'
        //     ], 401);
        // }else{
        //     if ((isset($request->androidid) || isset($request->device_id)) && Auth::user()->activation_status == 'activated') {
        //         if (isset($request->androidid)) {
        //             AndroidAppId::updateOrCreate(
        //                 ['userid' => Auth::user()->id],
        //                 ['appkey' => $request->androidid]
        //             );
        //         }
        //         if (isset($request->device_id)) {
        //                 $userid = Auth::user()->id;
        //                 $userdevceid = RegisterUser::whereid($userid)->first();
        //                 $userdeviceid = $userdevceid->device_id;
        //                 if($userdeviceid == NULL){
        //                     $deviceid = $request->device_id;
        //                 }
        //                 else{
        //                     $deviceid = $userdeviceid;
        //                 }
        //                     $devicestatus = 'Activate';
        //                     $deviceids = 0;
        //                     $deviceids = RegisterUser::wheredevice_id($request->device_id)->count();
        //                     if($deviceids > 0){
        //                         $devicestatus = 'Duplicate';
        //                     }
        //             RegisteredUser::whereid($userid)->update(['device_id' =>  $deviceid, 'devicestatus' => $devicestatus]);
        //         }
        //     }
        //     if(auth()->user()->email_verify == 0 && auth()->user()->mobile_verify == 0){
        //         $token = auth()->user()->id.'/'.$type.'/'.Crypt::encrypt($request->password).'/register';
        //         $crypttoken = Crypt::encrypt($token);
        //         $variable3 = Carbon::now();
        //         Log::info('API END Time:- '. $variable3);
        //         return response()->json(['success' => true, 'data'=> ['userVerified'=>false,'token'=>$crypttoken]]);
        //     }
        //     $response_data = $this->createAuthToken($request);
        //     $variable3 = Carbon::now();
        //         Log::info('API END Time:- '. $variable3);

        //     return $response_data;
        // }

    }
    public function loginUser(Request $request)
    {
        // return $request->all();
         $checkUser = User::where('email',$request->email)->first();

        
        if($checkUser){
            if(password_verify($request->password, $checkUser->password)){
                    $token = $checkUser->createToken('MyApp')->accessToken;
                    $crypttoken = $token;
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response(['token_type' => 'Bearer','expires_in'=>'604799', 'access_token' => $token,'refresh_token' => $token],200);
            }else
            { 
                return response()->json([
                'message' => 'Password Not Matched'
            ], 401);
            }
        }else
        {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }



       
        return $token;
    }
    public function userVerify_old(Request $request){

        try {
            $variable1 = "userVerify";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2); 
            $validator = Validator::make($request->all(), [
                'otp' => 'required|digits:4',
                'token' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            $otp = $request->get('otp');
            $token = $request->get('token');
            $newtoken = Crypt::decrypt($token);
            $data = explode('/',$newtoken);
            $userid = $data['0'];
            $register = $data['3'];
            $pass = Crypt::decrypt($data['2']);
            
            
            
            //$tempUser = TempUser::whereuser_id($userid)->where('verify_details',$register)->first();
            $tempUser = TempUser::whereid($userid)->where('verify_details',$register)->first();
            if(!empty($tempUser)){
            if(Hash::check($otp,$tempUser->code)){
                return 'working';
                $userRegisteredArray = [
                    'name' => $tempUser->name,
                    'email' => $tempUser->email,
                    'mobile' => $tempUser->mobile,
                    'password' => Hash::make($tempUser->password),
                    'device_id' => $tempUser->device_id,
                    'devicestatus'=>$tempUser->devicestatus,
                    'refercode' => $tempUser->refercode,
                    'refer_id' => $tempUser->refer_id,
                    'uniqueMobEmail' => $tempUser->uniqueMobEmail
                ];
                    if(Carbon::now()->diffInMinutes(Carbon::parse($tempUser->updated_at)) <= 30){
                       // $registerUser = RegisterUser::whereid($tempUser->user_id);
                        //$finduser = $registerUser->first();
                        $authController = new AuthController;
                        if($data['1']=='email'){
                            //if($registerUser->update(['' => '1','activation_status' => 'activated'])){
                                $userRegisteredArray['email_verify'] = 1;
                                $userRegisteredArray['activation_status'] = 'activated';
                                $userRegister=RegisterUser::create($userRegisteredArray);
                                $newuseradd = array();
                                $newuseradd['userid'] = $userRegister->id;
                                Userstat::create($newuseradd);
                               // if(RegisterUser::whereid($userRegister->id)->where('email_verify' , 0)->where('mobile_verify', 0)->doesntExist()){
                                   if(($tempUser->refer_id != '') && (!empty($tempUser->refer_id))){
                                   $totalcon =  Userstat::where('userid', $tempUser->refer_id)->first();
                                    Userstat::where('userid', $tempUser->refer_id)->update(['totalfstref' => $totalcon->totalfstref + 1]);
                                    DB::table('userbalances')->insert(['user_id' => $userRegister->id,'refer_id'=>$tempUser->refer_id,'balance' => 0,'winning' => 0,'bonus' => 200]);
                                   }else{
                                    DB::table('userbalances')->insert(['user_id' => $userRegister->id,'refer_id'=>0,'balance' => 0,'winning' => 0,'bonus' => 200]);
                                   }
                                   $scndlvluser = RegisterUser::where('id',$tempUser->refer_id)->first();
                                   if(!empty($scndlvluser)){
                                    $scndlvluser1 = $scndlvluser->refer_id;
                                    if($scndlvluser1 != 0){
                                    $totalcon =  Userstat::where('userid', $scndlvluser1)->first();
                                    Userstat::where('userid', $scndlvluser1)->update(['totalscndlvlref' => $totalcon->totalscndlvlref + 1]);
                                    $thrdlvluser = RegisterUser::where('id',$scndlvluser1)->first();
                                   if(!empty($thrdlvluser)){
                                    $thrdlvluser1 = $thrdlvluser->refer_id;
                                    if($thrdlvluser1 != 0){
                                        $totalcon =  Userstat::where('userid', $thrdlvluser1)->first();
                                    Userstat::where('userid', $thrdlvluser1)->update(['totalthrdlvlref' => $totalcon->totalthrdlvlref + 1]);
                                    
                                    }
                                   }
                                    }
                                   }
                                   
                                $finduser =  RegisterUser::where('id', $userRegister->id)->first();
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
                                TempUser::whereid($userid)->delete();
                                $request->request->add([
                                    'email' => $tempUser->email,
                                    'password' => $tempUser->password
                                ]);
                                $request->request->remove('otp');
                                $request->request->remove('token');
                                $variable3 = Carbon::now();
                                Log::info('API END Time:- '. $variable3);
                                return $authController->loginUser1($request);
                            //}
                        } 
                        if($data['1']=='mobile'){
                            //if($registerUser->update(['mobile_verify' => '1','activation_status' => 'activated'])){
                                $userRegisteredArray['mobile_verify'] = 1;
                                $userRegisteredArray['activation_status'] = 'activated';
                                $userRegister = RegisterUser::create($userRegisteredArray);
                                $newuseradd = array();
                                $newuseradd['userid'] = $userRegister->id;
                                Userstat::create($newuseradd);
                               // if(RegisterUser::whereid($userRegister->id)->where('email_verify' , 0)->where('mobile_verify', 0)->doesntExist()){
                                   if(($tempUser->refer_id != '') && (!empty($tempUser->refer_id))){
                                   $totalcon =  Userstat::where('userid', $tempUser->refer_id)->first();
                                   $DbtotalsRef = 0;
                                   if(!empty($totalcon)){
                                       $DbtotalsRef = $totalcon->totalfstref;
                                   }
                                    Userstat::where('userid', $tempUser->refer_id)->update(['totalfstref' => $DbtotalsRef + 1]);
                                    DB::table('userbalances')->insert(['user_id' => $userRegister->id,'refer_id'=>$tempUser->refer_id,'balance' => 0,'winning' => 0,'bonus' => 200]);
                                   }else{
                                    DB::table('userbalances')->insert(['user_id' => $userRegister->id,'refer_id'=>0,'balance' => 0,'winning' => 0,'bonus' => 200]);
                                   }
                                   $scndlvluser = RegisterUser::where('id',$tempUser->refer_id)->first();
                                   if(!empty($scndlvluser)){
                                    $scndlvluser1 = $scndlvluser->refer_id;
                                    if($scndlvluser1 != 0){
                                    $totalcon =  Userstat::where('userid', $scndlvluser1)->first();
                                    $Dbtotalscndlvlref = 0;
                                   if(!empty($totalcon)){
                                    $Dbtotalscndlvlref = $totalcon->totalscndlvlref;
                                   }
                                    Userstat::where('userid', $scndlvluser1)->update(['totalscndlvlref' => $Dbtotalscndlvlref + 1]);
                                    $thrdlvluser = RegisterUser::where('id',$scndlvluser1)->first();
                                   if(!empty($thrdlvluser)){
                                    $thrdlvluser1 = $thrdlvluser->refer_id;
                                    if($thrdlvluser1 != 0){
                                        $totalcon =  Userstat::where('userid', $thrdlvluser1)->first();
                                        $Dbtotalthrdlvlref = 0;
                                   if(!empty($totalcon)){
                                       $Dbtotalthrdlvlref = $totalcon->totalthrdlvlref;
                                   }
                                    Userstat::where('userid', $thrdlvluser1)->update(['totalthrdlvlref' => $Dbtotalthrdlvlref + 1]);
                                    
                                    }
                                   }
                                    }
                                   }
                                   $finduser =  RegisterUser::where('id', $userRegister->id)->first();
                                        $userid = $userRegister->id; 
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
                                TempUser::whereid($userid)->delete();
                                $finduser1 =  RegisterUser::where('id', $userRegister->id);
                                $finduser =$finduser1->first();
                                $type = 'mobile_verify';
                                $userid = $userRegister->id; 
                                $ifbonusgets = 0;
                                if ($type == 'mobile_verify') {
                                    $data['bonus'] = $amount = 50;
                                    if ($finduser->mobilebonus == 0) {
                                        $ifbonusgets = 1;
                                    }
                                }
                                $refralid = $finduser->refer_id;
                                if(!empty($refralid)){
                                    if ($ifbonusgets == 1) {
                                    $data =  ApiController::mobileverify($ifbonusgets, $userid, $finduser, $type, $data);
                                    }
                                }
                                $request->request->add([
                                    'email' => $tempUser->mobile,
                                    'password' => $tempUser->password
                                ]);
                                $request->request->remove('otp');
                                $request->request->remove('token');
                                $variable3 = Carbon::now();
                                Log::info('API END Time:- '. $variable3);
                                return $authController->loginUser1($request);
                        }
                    }else{
                        TempUser::whereid($userid)->delete();
                        $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                        return response()->json(['success' => false, 'message' => 'OTP Expired.'],401);
                    }
        }
        else{
            $Json[0]['status'] = 0;
            $Json[0]['msg'] = 'Credentails required.';
            $json[0]['token'] = 0;
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);

            
            // return response()->json(['success' => false, 'message' => 'OTP Mismatch.'],200);

        }
    }
    else{
        $Json[0]['status'] = 0;
        $Json[0]['msg'] = 'Credentails required.';
        $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }
        } catch (Exception $e) {
            Log::error('Exception in getuserVerify method of RegisterController --- '.$e);
        }
    }


    public function resendOtp(Request $request)
    {
        $variable1 = "resendOtp";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2); 
        try {
            $validator = Validator::make($request->all(), [
                'token' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            
            $token = $request->get('token');
            $newtoken = Crypt::decrypt($token);
            $data = explode('/',$newtoken);
            $userid = $data['0'];
            $userRegistered = TempUser::whereid($userid)->first();
            if($userRegistered){
                $code = rand(1000,9999);
                $message = [
                    'name' => $userRegistered->name,
                    'message' => 'Your otp is '. $code 
                ];
                
                if($data['1']== 'mobile'){
                    if(TempUser::updateOrCreate(['id'=> $userid], ['code' => Hash::make($code), 'verify_details' => 'register'])){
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
                    if(TempUser::updateOrCreate(['id'=> $userid], ['code' => Hash::make($code), 'verify_details' => 'register'])){
                        Mail::to($userRegistered->email)->send(new RegisterUser($message));
                    }
                }
                $Json[0]['success'] = true;
                $Json[0]['token'] = $token;
                $Json[0]['data'] ='Token resend successfully. Please find OTP on regsitered id.';
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json, 200); 
            }else{
                $Json[0]['success'] = false;
                $Json[0]['data'] ='User verified.';
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json, 400); 
            }
        } catch (Exception $e) {
            Log::error('Exception in getOtpVerify method of RegisterController --- '.$e);
        }
    }
//Login resend otp
public function loginResendOtp(Request $request)
    {
        $variable1 = "loginResendOtp";
            $variable2 = Carbon::now();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2); 
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            $code = rand(1000,9999);
            $message = [
                'name' => $request->name,
                'message' => $code. ' is the OTP for your Sports Inning account. Never share your OTP with anyone'
            ];
            if($request->email != ''){
                if(Helpers::checkEmail($request->email)){
                    $userRegistered = TempUser::updateOrCreate(['code' => Hash::make($code), 'verify_details' => 'otpLogin','name' => $request->name, 'mobile' =>$request->email,'orgcode' => $code]);
                    if($userRegistered){
                    Mail::to($request->email)->send(new RegisterUser($message));
                    }
                }  else{
                    $mobile1 = $request->email;
                    $message1 = $message['message'];
                    $userRegistered = TempUser::updateOrCreate(['code' => Hash::make($code), 'verify_details' => 'otpLogin','name' => $request->name, 'mobile' =>$request->email,'orgcode' => $code]);
                        if($userRegistered){
                    Helpers::sendTextSmsNew($message1, $mobile1);
                        }
                    }
                $Json[0]['success'] = true;
                $Json[0]['data'] ='Token resend successfully. Please find OTP on regsitered id.';
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json, 200); 
            }else{
                $Json[0]['success'] = false;
                $Json[0]['data'] ='User verified.';
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json, 400); 
            }
        } catch (Exception $e) {
            Log::error('Exception in loginResendOtp method of RegisterController --- '.$e);
        }
    }

    public function registerUserNew(Request $request){
        try {
            if(is_numeric($request->userSigninId)){
                // dd('here');
                $validator = Validator::make($request->all(), [
                    'userSigninId' => 'required|unique:registerusers,mobile|digits:10',
                    'password' => 'required|confirmed|min:6',
                    'referCode' => 'sometimes',
                    'deviceId' => 'required',
                 ]);
            }else{
                $validator = Validator::make($request->all(), [
                    'userSigninId' => 'required|unique:registerusers,email|email',
                    'password' => 'required|confirmed|min:6',
                    'referCode' => 'sometimes',
                    'deviceId' => 'required',
                ]);
            }
            
            if ($validator->fails()) {
               return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
            }
            $refercode = RegisterUser::where('refercode', $request->referCode)->first();
            if(isset($refercode)){
            $referId = $refercode->refer_id;
            }
            else{
                $referId='';
            }
            if(Helpers::checkEmail($request->userSigninId)){
                $user = RegisterUser::create([
                    'email' => $request->userSigninId,
                    'password' => Hash::make($request->password),
                    'refer_id' => $referId,
                    'device_id' => $request->device_id,
                ]);
                
                $code = rand(1000,9999);
                $data = array(
                    "email" => $request->userSigninId,
                    "otp" => $code
                  );
                if(TempUser::updateOrCreate(['user_id'=> $user->id, 'code' => Hash::make($code), 'verify_details' => $request->userSigninId])){
                   // Mail::to($request->userSigninId)->send(new Test($otp));
                   Mail::to($request->userSigninId)->send(new MailVerify($data));
                    $Json[0]['status'] = 1;
                }
                
            }else{
                $user = RegisterUser::create([
                    'mobile' => $request->userSigninId,
                    'password' => Hash::make($request->password),
                    'refer_id' => $request->refer_id,
                    'device_id' => $request->device_id,
                ]);
                
                
                $code = rand(1000,9999);
                $message = "Your OTP is ".$code." \r\n";
                if(TempUser::updateOrCreate(['user_id'=> $user->id, 'code' => Hash::make($code), 'verify_details' => $request->userSigninId])){
                    $user->notify(new SendOTP($message, $request->userSigninId));
                    $Json[0]['status'] = 1;
                }
            }
            return response()->json($Json);
       }Catch(Exception $e) {
           Log::error('Exception in User Registration method of AuthCntroller --- '.$e);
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
        $findifExist = DB::table('registerusers')->where('refercode',$refer_code)->count();
        if($findifExist==0){
            return $refer_code;
        }else{
            return $refer_code.rand(00,99);
        }
    }
    public function hashmake(Request $request){
        // $la = RegisterUser::orderBy('id','asc')->chunk(100, function($inspectors) {
        //     foreach ($inspectors as $inspector) {
        //         $newTitle['password'] = \Hash::make($inspector->password);
        //         $inspector->update($newTitle);
        //     }
        // });

         $la = DB::table('registerusers')->where('id','1')->first();
         //echo "<pre>"; print_r($la); die();
         if($la){
             $newTitle = \Hash::make($la->password);
             DB::table('registerusers')->where('id','1')->update(['password' => $newTitle]);
         }
    }  
    
    // Refer code start
    public function getReferCode(Request $request) {
        date_default_timezone_set('Asia/Kolkata');
        // $IP = $request->ip;
        $IP = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $IP = $_SERVER['HTTP_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $IP = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $IP = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $IP = $_SERVER['HTTP_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $IP = $_SERVER['HTTP_FORWARDED'];
        else if(isset($_SERVER['REMOTE_ADDR']))
            $IP = $_SERVER['REMOTE_ADDR'];
        else
            $IP = 'UNKNOWN';

        \Log::info("ip from app in register api - ". $IP);

        $refer = DB::table('app_refers')->where('ip',$IP)->whereDate('created','>=',date('Y-m-d',strtotime('-400 minutes')))->orderBy('id','DESC')->first();


        // $refer['refer_code']='ADG435';
        return response()->json(["status" => 1,"result"=>array('refer_code' => @$refer->refer_code ? $refer->refer_code : '')]);
        //return Response::json(["status" => STATUS_SUCCESS,"result"=>array('refer_code' => @$refer->refer_code ? $refer->refer_code : '')]);
 }
// Refer code end
}
