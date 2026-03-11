<?php

namespace App\Http\Controllers\Api;


use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Helpers\Helpers;

use App\JoinedLeauge;

use DB;
use App\FinalResult;
use Auth;
use App\ListMatch;
use Illuminate\Foundation\Console\StorageLinkCommand;
use Validator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Storage;

use Carbon\Carbon;
use Log;

class ProfileController extends Controller
{
     public function userStat(Request $request){
        // $variable1 = "userStat";
        // $variable2 = Carbon::now();
        return $request->user();
     
        $userid = $request->user();
        
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $selfuserid = $request->user()->id;
        $otheruserid = $request->otherUserId;
        $JoinedLeauge = JoinedLeauge::with('listMatchesFullDetails')->where('userid', $otheruserid)->get();
        $challengesplayed  = $JoinedLeauge->count();
        $matchesplayed  = $JoinedLeauge->groupBy('matchkey')->count();
        $seriesplayed  = $JoinedLeauge->pluck('listMatchesFullDetails')->groupBy('series')->count();
        $wonchallenges = FinalResult::whereuserid($otheruserid)->count();
        $userdata = User::whereid($otheruserid)->first();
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

    public function editProfile(Request $request)
    {  $variable1 = "editProfile";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $data = array();
        $id = $request->user()->id;
        $team = User::where('id', $id)->first();
        $userteam = $team->team;
        $userteamedited = $team->teamedited;
        $userusername = $team->username;
        $userdob = $team->dob;
        $usergender = $team->gender;
        $userpincode = $team->pincode;
        $useraddress = $team->address;
        $userstate = $team->state;
        $usercity = $team->city;
        $usercountry = $team->countryName;
        $userrefercode = $team->refercode;
        $userisReferCodeEdited = $team->isReferCodeEdited;
        $data['id'] = $request->user()->id;
        $data['teamedited'] = 0;
        $data['isReferCodeEdited'] = 0;
        
        $referalreay = $request->refercode;
        $teamalreay = str_replace(' ', '', $request->team);
        
        if($request->team == ''){
            $data['team'] =  $userteam;
        }else{
            $data['team'] = str_replace(' ', '', $request->team);
            if(($userteam != $data['team']) && ($userteam != NULL)){
                $data['teamedited'] = 1;
            }
        }
        if($request->refercode == ''){
            $data['refercode'] =  $userrefercode;
        }else{
            $data['refercode'] = str_replace(' ', '', $request->refercode);
            if(($userrefercode != $data['refercode']) && ($userrefercode != NULL)){
                $data['isReferCodeEdited'] = 1;
            }
        }
        if($userteamedited == '1'){
            $data['teamedited'] = 1;
        }
        if($userisReferCodeEdited == '1'){
            $data['isReferCodeEdited'] = 1;
        }
        if($request->username == ''){
            $data['username'] = $userusername;
        }
        else{
        $data['username'] = $request->username;
        }
        if($request->dob == ''){
            $data['dob'] = $userdob;
        }else{
        $data['dob'] = $request->dob;
        }
        if($request->gender == ''){
            $data['gender'] = $usergender;
        }else{
        $data['gender'] = $request->gender;
        }
        if($request->pincode == ''){
            $data['pincode'] = $userpincode;
        }else{
        $data['pincode'] = $request->pincode;
        }
        if($request->address == ''){
            $data['address'] = $useraddress;
        }else{
        $data['address'] = $request->address;
        }
        if($request->state == ''){
            $data['state'] = $userstate;
        }else{
        $data['state'] = $request->state;
        }
        if($request->city == ''){
            $data['city'] = $usercity;
        }else{
        $data['city'] = $request->city;
        }
        if($request->countryName == ''){
            $data['country'] = $usercountry;
        }else{
        $data['country'] = $request->countryName;
        }
        // if($request->refercode == ''){
        //     $data['refercode'] = $userrefercode;
        // }
        // else{
        //     $data['refercode'] = $request->refercode;
        //     }
        $restrictarray = ['madar', 'bhosadi', 'bhosd', 'aand', 'jhaant', 'jhant', 'fuck', 'chut', 'chod', 'gand', 'gaand', 'choot', 'faad', 'loda', 'Lauda', 'maar', '*fuck*', '*chut*', '*chod*', '*gand*', '*gaand*', '*choot*', '*faad*', '*loda*', '*Lauda*', '*maar*'];
        if (in_array($data['team'], $restrictarray)) {
            $msgg['status'] = 3;
            $msgg['msg'] = 'You cannot use abusive words in your team name';
            $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
            return response()->json([$msgg]);
        }
        foreach ($restrictarray as $raray) {
            if (strpos(strtolower($data['team']), $raray) !== false) {
                $msgg['status'] = 3;
                $msgg['msg'] = 'You cannot use abusive words in your team name';
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json([$msgg]);
            }
        }
        if(($teamalreay != '') && ($teamalreay != $userteam)){
        if (User::where('team', '=',  $teamalreay)->exists()) {
            $msgg['status'] = 2;
            $msgg['msg'] = 'This Team Name Is Already Exist. Please Use some Different Name For Your Team';
            $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
            return response()->json([$msgg]);
        }
    }   
            if(($referalreay != '') && ($referalreay != $userrefercode)){
                if (User::where('refercode', '=', $referalreay)->exists()) {
                    $msgg['status'] = 2;
                    $msgg['msg'] = 'This Refercode Name Is Already Exist. Please Use some Different Refercode';
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json([$msgg]);
                }
        }
         

        $updatedData = User::where('id', $id)->update($data);
        $msgg['status'] = 1;
        $msgg['msg'] = 'Your profile has been updated successfully.';
        $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
        return response()->json([$msgg]);
    }  

    public function imageUploadUser(Request $request)
    {  $variable1 = "imageUploadUser";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $geturl = URL::current();
        $id = $request->user()->id;
        $data = array();
        $filename = $request->file('file');
        $validate = Validator::make($request->all(),[
            'file' => 'required|mimes:jpeg,jpg,png,gif,zip,bmp,JPG,PNG',
        ]);
        if ($validate->fails()){
            $msgg['status'] = 0;
            $msgg['msg'] = 'Please Enter Valid Image';
            return response()->json($msgg);
        }
        $storage =  Storage::disk('profile');
        $data['image'] =  $storage->put('app/profile', $filename);
        User::whereid($id)->update($data);
        $msgg['status'] = 1;
        $msgg['msg'] = 'Your profile has been updated successfully.';
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json([$msgg]);
        
    }

   
    public function getFollower(Request $request){
        $variable1 = "getFollower";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
            $selfuserid = $request->user()->id;
            $otheruserid = $request->get('other_userid');
            $checkfollow = DB::table('getfollower')->where('userid', $otheruserid)->first();
            if (empty($checkfollow)) {
                $insertnew['userid'] = $otheruserid;
                $insertnew['follower'] = $selfuserid;
                DB::table('getfollower')->insert($insertnew);
            } else {
                $getfollower = explode(',', $checkfollow->follower);
                if (in_array($selfuserid, $getfollower)) {
                    if (($key = array_search($selfuserid, $getfollower)) !== false) {
                        unset($getfollower[$key]);
                    }
                    $newaa = implode(',', $getfollower);
                    $insertnew1['userid'] = $otheruserid;
                    $insertnew1['follower'] = $newaa;
                } else {
                    $insertnew1['userid'] = $otheruserid;
                    $insertnew1['follower'] = $checkfollow->follower . ',' . $selfuserid;
                }              
                DB::table('getfollower')->whereuserid($otheruserid)->update($insertnew1);
            }
        $json['success'] = true;
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json(array($json));
    }
   
}
