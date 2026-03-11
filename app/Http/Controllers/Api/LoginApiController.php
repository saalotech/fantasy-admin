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

//Resources
use App\Http\Resources\LoginResource;
//end

//Models
use App\Models\State;
use App\Models\RegisterUserTemp;
use App\Models\User;
use App\Models\TempUser;
//end
 

class LoginApiController extends Controller
{
    public function loginOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|digits_between:10,10',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $code = rand(1000,9999);
        $message = [
            'mobile' => $request->mobile,
            'message' => $code. ' is the OTP for your Royal 11 Account. Never share your OTP with anyone'
        ];
        $checkUser = User::select('mobile','id')->where('mobile',$request->mobile)->first();
        if($checkUser){
            $rand2 = rand(100000, 999999);
            $code = $rand2;

            $updateOtp = RegisterUserTemp::where('mobile',$request->mobile)->update(['code'=>$code]);
            //Api for send SMS
            // sendTextSmsNew2($message['message'], $message['mobile']);
            //End
            return response([
                'status' => config('global.STATUS_SUCCESS'),
                'message' => 'Please Check OTP in mobile and Enter!',
           ], 201);
        }else{
            return response([
                'status' => config('global.STATUS_FAILURE'),
                'message' => 'User Not Register with Us. Please Use Register!',
            ], 201);
        }
    }
    public function verifyOtp(Request $request)
    {   
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|digits_between:10,10',
            'otp' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $otp = $request->otp;
        
        $checkUser = User::where('mobile',$request->mobile)->first();
        
        if($checkUser){
            $checkOtp = RegisterUserTemp::where('mobile',$request->mobile)->where('code',$request->otp)->first();
            if($checkOtp)
            {
                $token = $checkUser->createToken('APIToken')->accessToken;
                $updateToken = User::find($checkUser->id);
                $updateToken->jwt_token = $token;
                $updateToken->save();
                $userData =   new LoginResource($updateToken);
                
                return response([
                    'status' => config('global.STATUS_SUCCESS'),
                    'message' => 'Please login with Bearer token!',
                    'user' => $userData, 
                    'token' => $token
                ],200);
            }else
            {
                return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => 'Please enter Valid OTP!',
                ], 201);
            }
        }else{
            return response([
                'status' => config('global.STATUS_FAILURE'),
                'message' => 'User Not Register with Us!',
            ], 201);
       }

    }
}
