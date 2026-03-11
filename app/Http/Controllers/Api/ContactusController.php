<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\SendMail;
use Validator;
use App\RegisteredUser;
use App\Jobs\Emailjob;
use App\Jobs\ContactWeb;

use Auth;
use Log;
use Carbon\Carbon;
use App\GetFollower;


class ContactusController extends Controller
{ 
    public function contact(Request $request) {
        $variable1 = "contact";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validate = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required|max:10',
            'subject' => 'required',
            'message' => 'required',
            'region' => 'required',
            'teamname' => 'required',  
        ]);
        if ($validate->fails()){
            $msgg['status'] = 0;
            $msgg['msg'] = 'Please Enter Field';
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json($msgg);
        }
        $data =array(
            'name' => $request->get('name'),
            'email'=> $request->get('email'),
            'mobile' => $request->get('mobile'),
            'subject'=> $request->get('subject'),
            'message'=> $request->get('message')
        );
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        Emailjob::dispatch($data)->delay(now()->addSeconds(15)); 
    }
    
    
    public function contactUs(Request $request) {
        $variable1 = "contactUs";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validate = Validator::make($request->all(),[
            'title' => 'required',
            'category' => 'required',
            'message' => 'required',
        ]);
        
        if ($validate->fails()) {
            return response()->json(['success'=>false,'error'=>$validate->errors()], 400);
        }
        else{
            $Json = array();
        $id = $request->user()->id;
        $rslt= RegisteredUser::whereid($id)->first();
        $team = $rslt->team;
        $mobile = $rslt->mobile;
        $email = $rslt->email;
        if($mobile == ''){
            $mobile= 'Not Available';
        }
        $data =array(  
            'title' => $request->get('title'),
            'category'=> $request->get('category'),
            'message' => $request->get('message'),
            'mobile' => $mobile,
            'team' => $team,
            'email' => $email
        );
        Emailjob::dispatch($data)->delay(now()->addSeconds(15)); 
        $Json = array('status' => 1, 'message'=> 'Thanks for Connecting With Us');
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }
    }
    public function contactWeb(Request $request){
        $variable1 = "contactWeb";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $data =array(  
        'name' => $request->name,
        'email' => $request->email, 
        'message' => $request->message,
        'subject' => $request->subject,
        'mobile' => $request->mobile 
        );
        ContactWeb::dispatch($data)->delay(now()->addSeconds(15)); 
        $Json = array('status' => 1, 'message'=> '<h3>'.'Thank you for contacting us.'.'</h3>'.'Write to us if you have any questions, queries or suggestions regarding any page/content published on sportsinning.com.<br>
        Your feedback matters.');
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }
}
 