<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Helpers;
use DB;
use Session;
use bcrypt;
use Config;
use Redirect;
use Hash;
use File;
use Carbon\Carbon;
use PHPExcel_IOFactory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use App\Helpers\PHPMailer;

class NotificationController extends Controller
{
    public function pushnotifications(Request $request){
        if ($request->isMethod('post')){
            $input = $request->all();
              $usertype = $input['usertype'];
            $uservalues = $input['uservalues'];
          if($usertype == 'csv'){
              $iii['title'] = $input['title'];
              $iii['message'] = $input['message'];
              $iii['file'] = $input['csv'];
              $this->uploadnotificationexcel($iii);
              die;
          }
          if($usertype == 'specific'){
              date_default_timezone_set('Asia/Kolkata');
                if(!empty($input['cat_type'])){
                    if($input['cat_type'] == 'pending_withdrawal_request'){
                        $myi = 0;
                        $myarr = array();
                        $withdrawdetail = DB::table('withdraw')->where('status',0)->select('user_id')->get();
                        if(!empty($withdrawdetail)){
                            foreach($withdrawdetail as $myval){
                                $myarr[$myi] = $myval->user_id;
                                $myi++;
                            }
                        }
                        $uservalues = implode(',',$myarr);
                    }
                    if($input['cat_type'] == 'bank_account_rejected_users'){
                        $myi1 = 0;
                        $myarr1 = array();
                        $bankreject = DB::table('bank')->where('status',2)->select('userid')->get();
                        if(!empty($bankreject)){
                            foreach($bankreject as $myval1){
                                $myarr1[$myi1] = $myval1->userid;
                                $myi1++;
                            }
                        }
                        $uservalues = implode(',',$myarr1);
                    }
                    if($input['cat_type'] == 'pan_rejected_users'){
                        $myi2 = 0;
                        $myarr2 = array();
                        $panreject = DB::table('pancard')->where('status',2)->select('userid')->get();
                        if(!empty($panreject)){
                            foreach($panreject as $myval2){
                                $myarr2[$myi2] = $myval2->userid;
                                $myi2++;
                            }
                        }
                        $uservalues = implode(',',$myarr2);
                    }
                    if($input['cat_type'] == 'pan_verified_users'){
                        $myi3 = 0;
                        $myarr3 = array();
                        $panverify = DB::table('pancard')->where('status',1)->select('userid')->get();
                        if(!empty($panverify)){
                            foreach($panverify as $myval3){
                                $myarr3[$myi3] = $myval3->userid;
                                $myi3++;
                            }
                        }
                        $uservalues = implode(',',$myarr3);
                    }
                    if($input['cat_type'] == 'bank_verified_users'){
                        $myi4 = 0;
                        $myarr4 = array();
                        $bankreject = DB::table('bank')->where('status',1)->select('userid')->get();
                        if(!empty($bankreject)){
                            foreach($bankreject as $myval4){
                                $myarr4[$myi4] = $myval4->userid;
                                $myi4++;
                            }
                        }
                        $uservalues = implode(',',$myarr4);
                    }
                    if($input['cat_type'] == 'inactive_users'){
                        $myi5 = 0;
                        $myarr5 = array();

                        $data = DB::table('registerusers')->where('activation_status','activated')->select('id')->get();
                        foreach($data as $vvv){
                            $prevdate = date('Y-m-d',strtotime(Carbon::now()->subDays(15)));
                            $withdrawdetail = DB::table('transactions')->where('userid',$vvv->id)->select('userid','created_at')->orderby('id','desc')->first();
                            if($withdrawdetail->created_at <= $prevdate){
                                $myarr5[$myi5] = $withdrawdetail->userid;
                                $myi5++;
                            }
                        }
                        $uservalues = implode(',',$myarr5);
                    }
                    if($input['cat_type'] == 'all_partners'){
                        $myi6 = 0;
                        $myarr6 = array();
                        $allpartner = DB::table('partners')->where('status',1)->select('userid')->get();
                        if(!empty($allpartner)){
                            foreach($allpartner as $myval6){
                                $myarr6[$myi6] = $myval6->userid;
                                $myi6++;
                            }
                        }
                        $uservalues = implode(',',$myarr6);
                    }
                    if($input['cat_type'] == 'all_reward_achievers'){
                        $myi7 = 0;
                        $myarr7 = array();
                        $rewardachievers = DB::table('rewards_bonus')->where('status',1)->select('user_id')->groupBy('user_id')->get();
                        if(!empty($rewardachievers)){
                            foreach($rewardachievers as $myval7){
                                $myarr7[$myi7] = $myval7->user_id;
                                $myi7++;
                            }
                        }
                        $uservalues = implode(',',$myarr7);
                    }
                    if($input['cat_type'] == 'all_bonus_holders'){
                        $myi8 = 0;
                        $myarr8 = array();
                        $bonusholder = DB::table('userbalances')->where('bonus','>=',10)->select('user_id')->get();
                        if(!empty($bonusholder)){
                            foreach($bonusholder as $myval8){
                                $myarr8[$myi8] = $myval8->user_id;
                                $myi8++;
                            }
                        }
                        $uservalues = implode(',',$myarr8);
                    }
                    if($input['cat_type'] == 'user_id_range'){
                        $myi9 = 0;
                        $myarr9 = array();
                        $query = DB::table('registerusers')->where('activation_status','activated');
                        if(request()->has('start_date')){
                            $start = request('start_end');
                            if($start!=""){
                                $query->whereDate('created_at', '>=',date('Y-m-d',strtotime($start)));
                            }
                        }
                        if(request()->has('end_date')){
                            $end = request('end_date');
                            if($end!=""){
                                $query->whereDate('created_at', '<=',date('Y-m-d',strtotime($end)));
                            }
                        }
                        $getuser = $query->select('user_id')->get();
                        if(!empty($getuser)){
                            foreach($getuser as $myval9){
                                $myarr9[$myi9] = $myval9->user_id;
                                $myi9++;
                            }
                        }
                        $uservalues = implode(',',$myarr9);
                    }
                }
               if($uservalues!=""){
                  $explodearray = explode(',',$uservalues);
                    if(!empty($explodearray)){
                        $usersaray = array();
                        foreach($explodearray as $earray){
                          $finduseremail = DB::table('registerusers')->where('id',$earray)->select('id')->first();
                            if(!empty($finduseremail)){
                                $titleget = $input['title'];
                                $msg = $input['message'];
                                $data = array();
                                $usersaray[] = $finduseremail->id;
                            }
                        }
                        $regIdChunk=array_chunk($usersaray,500);
                        foreach($regIdChunk as $RegId){
                            // try{
                            foreach($RegId as $rusuid){
                                $insertdtanotify['userid'] = $rusuid;
                                $insertdtanotify['type'] = $usertype;
                                $insertdtanotify['message'] = $msg;
                                $insertdtanotify['title'] = $titleget;
                                DB::table('pushnotification')->insert($insertdtanotify);
                            }
                                $message_status = Helpers::sendmultiplenotification($titleget,$msg,'',$RegId);
                                // }
                            // catch (\Exception $e) {
                            //     echo  $e->getMessage();
                            //     die;
                            // }
                        }
                     // Helpers::sendmultiplenotification($titleget,$msg,'',$usersaray);
                    }
                }
            }
            else{
               $findlallusers = DB::table('registerusers')->select('id')->get();
               $usersaray = array();
                if(!empty($findlallusers)){
                    $titleget = $input['title'];
                    $msg = $input['message'];

                    $insertdtanotify1['userid'] = 0;
                    $insertdtanotify1['type'] = $usertype;
                    $insertdtanotify1['message'] = $msg;
                    $insertdtanotify1['title'] = $titleget;
                    DB::table('pushnotification')->insert($insertdtanotify1);
                    foreach($findlallusers as $user){
                        $usersaray[] = $user->id;
                    }
                    $regIdChunk=array_chunk($usersaray,500);
                    foreach($regIdChunk as $RegId){
                        $message_status = Helpers::sendmultiplenotification($titleget,$msg,'',$RegId);
                    }
                   /* entry in notification table */

                }
            }

            Session::flash('message', 'notifications send!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }
        return view('admin.notifications.sendnotifications');
    }

    public function smsnotifications(Request $request){
        if ($request->isMethod('post')){
            $input = $request->all();
            $usertype = $input['usertype'];
            $uservalues = $input['uservalues'];
            if($usertype == 'specific'){
                date_default_timezone_set('Asia/Kolkata');
                if(!empty($input['cat_type'])){
                    if($input['cat_type'] == 'pending_withdrawal_request'){
                        $myi = 0;
                        $myarr = array();
                        $withdrawdetail = DB::table('withdraw')->where('status',0)->select('user_id')->get();
                        if(!empty($withdrawdetail)){
                            foreach($withdrawdetail as $myval){
                                $myarr[$myi] = $myval->user_id;
                                $myi++;
                            }
                        }
                        $uservalues = implode(',',$myarr);
                    }
                    if($input['cat_type'] == 'bank_account_rejected_users'){
                        $myi1 = 0;
                        $myarr1 = array();
                        $bankreject = DB::table('bank')->where('status',2)->select('userid')->get();
                        if(!empty($bankreject)){
                            foreach($bankreject as $myval1){
                                $myarr1[$myi1] = $myval1->userid;
                                $myi1++;
                            }
                        }
                        $uservalues = implode(',',$myarr1);
                    }
                    if($input['cat_type'] == 'pan_rejected_users'){
                        $myi2 = 0;
                        $myarr2 = array();
                        $panreject = DB::table('pancard')->where('status',2)->select('userid')->get();
                        if(!empty($panreject)){
                            foreach($panreject as $myval2){
                                $myarr2[$myi2] = $myval2->userid;
                                $myi2++;
                            }
                        }
                        $uservalues = implode(',',$myarr2);
                    }
                    if($input['cat_type'] == 'pan_verified_users'){
                        $myi3 = 0;
                        $myarr3 = array();
                        $panverify = DB::table('pancard')->where('status',1)->select('userid')->get();
                        if(!empty($panverify)){
                            foreach($panverify as $myval3){
                                $myarr3[$myi3] = $myval3->user_id;
                                $myi3++;
                            }
                        }
                        $uservalues = implode(',',$myarr3);
                    }
                    if($input['cat_type'] == 'bank_verified_users'){
                        $myi4 = 0;
                        $myarr4 = array();
                        $bankreject = DB::table('bank')->where('status',1)->select('userid')->get();
                        if(!empty($bankreject)){
                            foreach($bankreject as $myval4){
                                $myarr4[$myi4] = $myval4->userid;
                                $myi4++;
                            }
                        }
                        $uservalues = implode(',',$myarr4);
                    }
                    if($input['cat_type'] == 'inactive_users'){
                        $myi5 = 0;
                        $myarr5 = array();

                        $data = DB::table('registerusers')->where('activation_status','activated')->select('id')->get();
                        foreach($data as $vvv){
                            $prevdate = date('Y-m-d',strtotime(Carbon::now()->subDays(15)));
                            $withdrawdetail = DB::table('transactions')->where('userid',$vvv->id)->select('userid','created_at')->orderby('id','desc')->first();
                            if($withdrawdetail->created_at <= $prevdate){
                                $myarr5[$myi5] = $withdrawdetail->userid;
                                $myi5++;
                            }
                        }
                        $uservalues = implode(',',$myarr5);
                    }
                    if($input['cat_type'] == 'all_partners'){
                        $myi6 = 0;
                        $myarr6 = array();
                        $allpartner = DB::table('partners')->where('status',1)->select('userid')->get();
                        if(!empty($allpartner)){
                            foreach($allpartner as $myval6){
                                $myarr6[$myi6] = $myval6->userid;
                                $myi6++;
                            }
                        }
                        $uservalues = implode(',',$myarr6);
                    }
                    if($input['cat_type'] == 'all_reward_achievers'){
                        $myi7 = 0;
                        $myarr7 = array();
                        $rewardachievers = DB::table('rewards_bonus')->where('status',1)->select('user_id')->groupBy('user_id')->get();
                        if(!empty($rewardachievers)){
                            foreach($rewardachievers as $myval7){
                                $myarr7[$myi7] = $myval7->user_id;
                                $myi7++;
                            }
                        }
                        $uservalues = implode(',',$myarr7);
                    }
                    if($input['cat_type'] == 'all_bonus_holders'){
                        $myi8 = 0;
                        $myarr8 = array();
                        $bonusholder = DB::table('userbalances')->where('bonus','>=',10)->select('user_id')->get();
                        if(!empty($bonusholder)){
                            foreach($bonusholder as $myval8){
                                $myarr8[$myi8] = $myval8->user_id;
                                $myi8++;
                            }
                        }
                        $uservalues = implode(',',$myarr8);
                    }
                    if($input['cat_type'] == 'user_id_range'){
                        $myi9 = 0;
                        $myarr9 = array();
                        $query = DB::table('registerusers')->where('activation_status','activated');
                        if(request()->has('start_date')){
                            $start = request('start_end');
                            if($start!=""){
                                $query->whereDate('created_at', '>=',date('Y-m-d',strtotime($start)));
                            }
                        }
                        if(request()->has('end_date')){
                            $end = request('end_date');
                            if($end!=""){
                                $query->whereDate('created_at', '<=',date('Y-m-d',strtotime($end)));
                            }
                        }
                        $getuser = $query->select('user_id')->get();
                        if(!empty($getuser)){
                            foreach($getuser as $myval9){
                                $myarr9[$myi9] = $myval9->user_id;
                                $myi9++;
                            }
                        }
                        $uservalues = implode(',',$myarr9);
                    }
                }
                $explodearray = explode(',',$uservalues);
                   if(!empty($explodearray)){
                       foreach($explodearray as $earray){
                           $finduseremail = DB::table('registerusers')->where('id',$earray)->select('mobile')->first();
                           if(!empty($finduseremail)){
                                $msg = $input['message'];
                                if($finduseremail->mobile != "")
                                    Helpers::sendTextSmsNew($msg,$finduseremail->mobile);
                           }
                       }
                   }
            }else{
               $findlallusers = DB::table('registerusers')->select('mobile')->get();
                if(!empty($findlallusers)){
                    foreach($findlallusers as $user){
                        //$titleget = $input['title'];
                        $msg = $input['message'];
                        Helpers::sendTextSmsNew($msg,$user->mobile);
                    }
                }
            }
            Session::flash('message', 'sms sent!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }
        return view('admin.notifications.smsnotification');
    }

    public function emailnotifications(Request $request){
        if ($request->isMethod('post')){
            $input = $request->all();
            $usertype = $input['usertype'];
            $uservalues = $input['uservalues'];
            if($usertype == 'specific'){
               if($uservalues!=""){
                   date_default_timezone_set('Asia/Kolkata');
                if(!empty($input['cat_type'])){
                    if($input['cat_type'] == 'pending_withdrawal_request'){
                        $myi = 0;
                        $myarr = array();
                        $withdrawdetail = DB::table('withdraw')->where('status',0)->select('user_id')->get();
                        if(!empty($withdrawdetail)){
                            foreach($withdrawdetail as $myval){
                                $myarr[$myi] = $myval->user_id;
                                $myi++;
                            }
                        }
                        $uservalues = implode(',',$myarr);
                    }
                    if($input['cat_type'] == 'bank_account_rejected_users'){
                        $myi1 = 0;
                        $myarr1 = array();
                        $bankreject = DB::table('bank')->where('status',2)->select('userid')->get();
                        if(!empty($bankreject)){
                            foreach($bankreject as $myval1){
                                $myarr1[$myi1] = $myval1->userid;
                                $myi1++;
                            }
                        }
                        $uservalues = implode(',',$myarr1);
                    }
                    if($input['cat_type'] == 'pan_rejected_users'){
                        $myi2 = 0;
                        $myarr2 = array();
                        $panreject = DB::table('pancard')->where('status',2)->select('userid')->get();
                        if(!empty($panreject)){
                            foreach($panreject as $myval2){
                                $myarr2[$myi2] = $myval2->userid;
                                $myi2++;
                            }
                        }
                        $uservalues = implode(',',$myarr2);
                    }
                    if($input['cat_type'] == 'pan_verified_users'){
                        $myi3 = 0;
                        $myarr3 = array();
                        $panverify = DB::table('pancard')->where('status',1)->select('userid')->get();
                        if(!empty($panverify)){
                            foreach($panverify as $myval3){
                                $myarr3[$myi3] = $myval3->user_id;
                                $myi3++;
                            }
                        }
                        $uservalues = implode(',',$myarr3);
                    }
                    if($input['cat_type'] == 'bank_verified_users'){
                        $myi4 = 0;
                        $myarr4 = array();
                        $bankreject = DB::table('bank')->where('status',1)->select('userid')->get();
                        if(!empty($bankreject)){
                            foreach($bankreject as $myval4){
                                $myarr4[$myi4] = $myval4->userid;
                                $myi4++;
                            }
                        }
                        $uservalues = implode(',',$myarr4);
                    }
                    if($input['cat_type'] == 'inactive_users'){
                        $myi5 = 0;
                        $myarr5 = array();

                        $data = DB::table('registerusers')->where('activation_status','activated')->select('id')->get();
                        foreach($data as $vvv){
                            $prevdate = date('Y-m-d',strtotime(Carbon::now()->subDays(15)));
                            $withdrawdetail = DB::table('transactions')->where('userid',$vvv->id)->select('userid','created_at')->orderby('id','desc')->first();
                            if($withdrawdetail->created_at <= $prevdate){
                                $myarr5[$myi5] = $withdrawdetail->userid;
                                $myi5++;
                            }
                        }
                        $uservalues = implode(',',$myarr5);
                    }
                    if($input['cat_type'] == 'all_partners'){
                        $myi6 = 0;
                        $myarr6 = array();
                        $allpartner = DB::table('partners')->where('status',1)->select('userid')->get();
                        if(!empty($allpartner)){
                            foreach($allpartner as $myval6){
                                $myarr6[$myi6] = $myval6->userid;
                                $myi6++;
                            }
                        }
                        $uservalues = implode(',',$myarr6);
                    }
                    if($input['cat_type'] == 'all_reward_achievers'){
                        $myi7 = 0;
                        $myarr7 = array();
                        $rewardachievers = DB::table('rewards_bonus')->where('status',1)->select('user_id')->groupBy('user_id')->get();
                        if(!empty($rewardachievers)){
                            foreach($rewardachievers as $myval7){
                                $myarr7[$myi7] = $myval7->user_id;
                                $myi7++;
                            }
                        }
                        $uservalues = implode(',',$myarr7);
                    }
                    if($input['cat_type'] == 'all_bonus_holders'){
                        $myi8 = 0;
                        $myarr8 = array();
                        $bonusholder = DB::table('userbalances')->where('bonus','>=',10)->select('user_id')->get();
                        if(!empty($bonusholder)){
                            foreach($bonusholder as $myval8){
                                $myarr8[$myi8] = $myval8->user_id;
                                $myi8++;
                            }
                        }
                        $uservalues = implode(',',$myarr8);
                    }
                    if($input['cat_type'] == 'user_id_range'){
                        $myi9 = 0;
                        $myarr9 = array();
                        $query = DB::table('registerusers')->where('activation_status','activated');
                        if(request()->has('start_date')){
                            $start = request('start_end');
                            if($start!=""){
                                $query->whereDate('created_at', '>=',date('Y-m-d',strtotime($start)));
                            }
                        }
                        if(request()->has('end_date')){
                            $end = request('end_date');
                            if($end!=""){
                                $query->whereDate('created_at', '<=',date('Y-m-d',strtotime($end)));
                            }
                        }
                        $getuser = $query->select('user_id')->get();
                        if(!empty($getuser)){
                            foreach($getuser as $myval9){
                                $myarr9[$myi9] = $myval9->user_id;
                                $myi9++;
                            }
                        }
                        $uservalues = implode(',',$myarr9);
                    }
                }
                   $explodearray = explode(',',$uservalues);
                   if(!empty($explodearray)){
                       foreach($explodearray as $earray){
                           $finduseremail = DB::table('registerusers')->where('id',$earray)->select('email')->first();
                           if(!empty($finduseremail)){
                                $titleget = $input['title'];
                                 $msg = $input['message'];
                                Helpers::mailsentFormat($finduseremail->email,$titleget,$msg);
                       //         $datamessage['email'] = $finduseremail->email;
                                // $datamessage['subject'] = $titleget;
                                // $datamessage['content'] = $msg;
                       //         Helpers::mailSmtpSend($datamessage);
                           }
                       }
                   }
               }


            }
            else{
                $findlallusers = DB::table('registerusers')->select('email')->get();
                if(!empty($findlallusers)){
                    foreach($findlallusers as $user){
                        $titleget = $input['title'];
                        $msg = $input['message'];
                //         $datamessage['email'] = $user->email;
                //      $datamessage['subject'] = $titleget;
                //      $datamessage['content'] = $msg;
                     //   Helpers::mailSmtpSend($datamessage);
                        Helpers::mailsentFormat($user->email,$titleget,$msg);
                    }
                }
            }
            Session::flash('message', 'Email send!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }

        return view('admin.notifications.emailnotification');
    }

    public function bannernotifications(Request $request){
        $input = $request->all();
        $dataa1='';
        // echo'<pre>'; print_r($input); die;
        if($request->isMethod('post')){
            if($request->get('id')){
                $rules = array(
                    'type' => 'required',
                    'where_to_show' => 'required',
                    'start_date' => 'required',
                    'end_date' => 'required',
                    'image' => 'required',
                );
            }else{
                $rules = array(
                    'type' => 'required',
                    'where_to_show' => 'required',
                    'start_date' => 'required',
                    'end_date' => 'required',
                    'image' => 'required',
                );
            }
            $validator = Validator::make($input,$rules);
            if($validator->fails()) {
                return redirect()->back()->withErrors($validator);
            }
            if($request->file('image')){
                $image = $request->file('image');
                $destination = public_path('banner_notification');
                $filename = 'banner_'.time();
                $input['image'] = Helpers::imageSingleUpload($image,$destination,$filename);
                if($input['image']==''){
                    Session::flash('message', 'Invalid extension of file you uploaded. You can only upload image or pdf.');
                    Session::flash('alert-class', 'alert-danger');
                    return redirect()->back()->with('danger','Invalid extension of file you uploaded. You can only upload image or pdf.');
                }
            }
            $input['start_date'] = date('Y-m-d',strtotime($input['start_date']));
            $input['end_date'] = date('Y-m-d',strtotime($input['end_date']));
            unset($input['_token']);
            $input['url'] = url('/').'/banner_notification/'.$input['image'];
            if($request->get('id')){
                $ids = $request->get('id');
                DB::table('banner_notification')->where('id',$ids)->update($input);
                Session::flash('message', 'Banner Updated Successfully!');
                Session::flash('alert-class', 'alert-success');
            }else{
                DB::table('banner_notification')->insert($input);
                Session::flash('message', 'Banner Added Successfully!');
                Session::flash('alert-class', 'alert-success');
            }
            return redirect()->back();
        }

        if($request->get('id')){
            $ids = $request->get('id');
            $dataa1 = DB::table('banner_notification')->where('id',$ids)->first();
        }
        $dataa = DB::table('banner_notification')->get();
        return view('admin.notifications.banner',compact('dataa','dataa1'));
    }

    public function deletebanner(Request $request,$gid){
        $id = $request->id;
        $oldimage = DB::table('banner_notification')->where('id',$id)->first();
        if(!empty($oldimage)){
            $filename= $oldimage->image;
            $filenamep = public_path().'/banner_notification/'.$filename;
            File::delete($filenamep);
        }

        DB::table('banner_notification')->where('id',$id)->delete();
        return redirect()->route('bannernotifications')->with('success','Banner notifications delete successfully');

    }

    public function uploadnotificationexcel($input){
        // require_once("./phpexcel/PHPExcel.php");
         // $objPHPExcel = new PHPExcel;
         // $inputFileName = 'discussdesk.xlsx';

        if(isset($input['file'])){
            $image = $input['file'];
            $filename=$image->getClientOriginalName();;
            $realpath = $image->getRealPath();
            $file = fopen($realpath, "r");
            $header = fgetcsv($file);

            $escapedHeader=[];
            //validate
            foreach ($header as $key => $value) {
                $lheader=strtolower($value);
                $escapedItem=preg_replace('/[^a-z]/', '', $lheader);
                array_push($escapedHeader, $escapedItem);
            }
            //looping through othe columns
            while($columns=fgetcsv($file))
            {
                if($columns[0]=="")
                {
                    continue;
                }
                //trim data
                // foreach ($columns as $key => &$value) {
                    // $value=preg_replace('/\D/','',$value);
                // }
               $data= array_combine($escapedHeader, $columns);
            //   echo"<pre>"; print_r($data); die;
               // setting type
              if($data['userid']!=""){
                    $uid=$data['userid'];
                    $dataupa['userid'] = $data['userid'];
                    $dataupa['title'] = $input['title'];
                    $dataupa['message'] = $input['message'];
                    $dataupa['type'] = 'specific';
                    //notifications//
                    DB::table('pushnotification')->insert($dataupa);
                    //push notifications//
                    Helpers::sendnotification($input['title'],$input['message'],'',$data['userid']);
                    //end push notifications//
                }
            }
            //message show//
            Session::flash('message', 'Notification send successfully!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }
        die;
    }

    function import()
    {
        require_once('./PHPExcel/PHPExcel/IOFactory.php');
        if(isset($_FILES["file"]["name"]))
        {
            $path = $_FILES["file"]["tmp_name"];
            $object = PHPExcel_IOFactory::load($path);

            foreach($object->getWorksheetIterator() as $worksheet)
            {
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();
                $starti=1;
                $counti=1;
                for($row=2; $row<=$highestRow; $row++)
                {
                    $id = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                    $email = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                    $mobile = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                    $query = DB::table('registerusers')->select('id','email','mobile');
                         if(!empty($id)){
                              $query->where('id',$id);
                          }
                          if(!empty($mobile)){
                              $query->where('mobile',$mobile);
                          }
                          if(!empty($email)){
                              $query->where('email',$email);
                          }
                          $excel_data[] = $query->get();


                }
                return view('admin.notifications.sendnotifications')->with('excel_data', $excel_data);
            }

        }
    }



}?>
