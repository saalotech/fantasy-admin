<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\User;
use App\JoinInfo;
use App\JoinTeam;
use App\MatchPlayer;
use App\ResultPoint;
use App\ListMatch;
use App\Team;
use Auth; 
use DB;
use Validator;
use Storage;
use Carbon\Carbon;
use Log;
use Illuminate\Support\Facades\Crypt;

class TeamController extends Controller
{
    public function viewTeam(Request $request)
    {
        $variable1 = "viewTeam";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'teamId' => 'required',
            'teamNumber' => 'sometimes',
            'matchKey' => 'sometimes'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $storage = Storage::disk('s3');
        $teamId = $request->teamId;
        $userid = $request->user()->id;
        $teamNumber = $request->teamNumber;
        $matchKey = $request->matchKey;
            if($teamId){
                    $jointeam = DB::table('jointeam')->where('id',$teamId)->select('*')->get();

                }
                if($teamNumber && $matchKey){
                    $jointeam = DB::table('jointeam')->where('matchkey',$matchKey)
                    ->where('teamnumber',$teamNumber)
                    ->where('userid',$userid)->select('*')->get();
                }
                $Json = array();
                if(!empty($jointeam)){
                    $findmatch = DB::table('listmatches')
                    ->where('matchkey',$jointeam[0]->matchkey)
                    ->join('teams as t1','t1.id','=','listmatches.team1')
                    ->join('teams as t2','t2.id','=','listmatches.team2')
                    ->select('listmatches.team1','listmatches.team2','t1.short_name as team1display','t2.short_name as team2display')->first();
                    foreach($jointeam as $team){
                        $playersarr = explode(',',$team->players);
                        $boplayerdetails = DB::table('matchplayers')->whereIn('matchplayers.playerid',$playersarr)->where('matchkey',$team->matchkey)->join('players','matchplayers.playerid','=','players.id')->join('playerdetails','players.player_key','=','playerdetails.player_key')->select('players.team','matchplayers.role as playerrole','matchplayers.credit as playercredit','matchplayers.role','matchplayers.playingstatus','players.player_name as playername','playerdetails.image as playerimage','matchplayers.playerid as pid','matchplayers.points as totalpoints')->get();
                        if(!empty($boplayerdetails)){
                            $j=0;
                            foreach($boplayerdetails as $bowler){
                                $resultpoints = DB::table('result_points')->where('playerid',$bowler->pid)->where('matchkey',$team->matchkey)->select(DB::raw('sum(total) as total'),'thirty','halfcentury','century','thrower','hitter','lbwBowled')->first();
                                $Json[$j]['id'] = $bowler->pid;
                                $Json[$j]['name'] = $bowler->playername;
                                $Json[$j]['isSelected'] = false;
                                $Json[$j]['role'] = $bowler->playerrole;
                                $Json[$j]['credit'] = $bowler->playercredit;
                                $Json[$j]['playingstatus'] = $bowler->playingstatus;
                                if($resultpoints != ''){
                                $Json[$j]['points'] =  ($resultpoints->total!=null) ? $resultpoints->total : 0;
                                $Json[$j]['thirty'] = $resultpoints->thirty;
                                $Json[$j]['halfcentury'] = $resultpoints->halfcentury;
                                $Json[$j]['century'] = $resultpoints->century;
                                $Json[$j]['thrower'] = $resultpoints->thrower;
                                $Json[$j]['hitter'] = $resultpoints->hitter;
                                $Json[$j]['lbwBowled'] = $resultpoints->lbwBowled;
                                
                                }else{
                                    $Json[$j]['points'] = $bowler->totalpoints;
                                }

                                if($bowler->team==$findmatch->team1){
                                        $Json[$j]['team'] = 'team1';
                                        $Json[$j]['teamname'] = $findmatch->team1display;
                                }else{
                                    $Json[$j]['team'] = 'team2';
                                    $Json[$j]['teamname'] = $findmatch->team2display;
                                }
                                $captain=0;
                                if($team->captain==$bowler->pid){
                                    $captain=1;
                                }
                                $Json[$j]['captain'] = $captain;
                                $vcaptain=0;
                                if($team->vicecaptain==$bowler->pid){
                                    $vcaptain=1;
                                }
                                $Json[$j]['vicecaptain'] = $vcaptain;
                                if($bowler->playerimage!=""){
                                    $Json[$j]['image'] = $storage->url($bowler->playerimage);
                                }else{
                                    $Json[$j]['image'] = url('images/im.png') ;
                                }
                                $Json[$j]['status'] =1;
                                $j++;
                            }
                        }
                    }
                }
                else{
                    $Json[0]['status'] =0;
                }
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json);
    }

    public function getJoinedTeamPlayers(Request $request)
    {
        $variable1 = "getJoinedTeamPlayers";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'teamid' => 'required',
            'matchkey' => 'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $storage = Storage::disk('s3');
        $userid = $request->user()->id;
        $teamid = $request->teamid;
        $matchkey = $request->matchkey;
        $jointeam = DB::table('jointeam')->where('matchkey', $matchkey)->where('id', $teamid)->first();
        if(!empty($jointeam)){
            $Json = [];
            $players = explode(',',$jointeam->players);
            $i=0;
            foreach($players as $player){
                $resultpoints = DB::table('result_points')->where('result_points.matchkey',$matchkey)->where('result_points.playerid',$player)->join('matchplayers','matchplayers.playerid','=','result_points.playerid')->join('players','players.id','=','matchplayers.playerid')->join('playerdetails','playerdetails.player_key','=','players.player_key')->select('result_points.*','playerdetails.image as playersimage','matchplayers.credit','matchplayers.name','matchplayers.points')->first();

                if(!empty($resultpoints)){
                    $Json[$i]['player_name'] = $resultpoints->name;
                    if($jointeam->captain == $player){
                        $Json[$i]['captain'] = 1;
                    }else{
                        $Json[$i]['captain'] = 0;
                    }
                    if($jointeam->vicecaptain == $player){
                        $Json[$i]['vicecaptain'] = 1;
                    }else{
                        $Json[$i]['vicecaptain'] = 0;
                    }
                    if(!empty($resultpoints->playersimage)){
                        $Json[$i]['playerimage'] = $storage->url($resultpoints->playersimage);
                    }else{
                        $Json[$i]['playerimage'] = url('images/im.png');
                    }
                    $Json[$i]['credit'] = $resultpoints->credit;
                    $Json[$i]['playerid'] = $resultpoints->playerid;
                    $Json[$i]['startingpoints'] = $resultpoints->startingpoints;
                    $Json[$i]['runs'] = ($resultpoints->runs != 0) ? $resultpoints->runs-$resultpoints->century-$resultpoints->halfcentury : $resultpoints->runs;
                    $Json[$i]['fours'] = $resultpoints->fours;
                    $Json[$i]['sixs'] = $resultpoints->sixs;
                    $Json[$i]['strike_rate'] = $resultpoints->strike_rate;
                    $Json[$i]['century'] = $resultpoints->century;
                    $Json[$i]['halfcentury'] = $resultpoints->halfcentury;
                    $Json[$i]['thirty'] = $resultpoints->thirty;
                    $Json[$i]['wickets'] = $resultpoints->wickets;
                    $Json[$i]['maidens'] = $resultpoints->maidens;
                    $Json[$i]['economy_rate'] = $resultpoints->economy_rate;
                    $Json[$i]['runouts'] = $resultpoints->runouts;
                    $Json[$i]['catch_points'] = $resultpoints->catch;
                    $Json[$i]['stumping'] = $resultpoints->stumping;
                    $Json[$i]['thrower'] = $resultpoints->thrower;
                    $Json[$i]['hitter'] = $resultpoints->hitter;
                    $Json[$i]['bonus'] = $resultpoints->bonus;
                    $Json[$i]['negative'] = $resultpoints->negative;
                    $Json[$i]['total'] = $resultpoints->total;
                    $Json[$i]['lbwBowled'] = $resultpoints->lbwBowled;
                    $Json[$i]['duck'] = $resultpoints->negative;
                    //Actual Score
                    $actualscore = DB::table('result_matches')->where('match_key',$matchkey)->where('player_id',$player)->first();
                    $Json[$i]['actualPlayerkey'] = $actualscore->player_key;
                    $Json[$i]['actualInnings'] = $actualscore->innings;
                    $Json[$i]['actualBatting'] = $actualscore->batting;
                    $Json[$i]['actualBowling'] = $actualscore->bowling;
                    $Json[$i]['actualRuns'] = $actualscore->runs;
                    $Json[$i]['actualBoundary'] = $actualscore->boundary;
                    $Json[$i]['actualSix'] = $actualscore->six;
                    $Json[$i]['actualFours'] = $actualscore->fours;
                    $Json[$i]['actualHitter'] = $actualscore->hitter;
                    $Json[$i]['actualThrower'] = $actualscore->thrower;
                    $Json[$i]['actualDuck'] = $actualscore->duck;
                    $Json[$i]['actualWicket'] = $actualscore->wicket;
                    $Json[$i]['actualMaidenover'] = $actualscore->maiden_over;
                    $Json[$i]['actualCatch'] = $actualscore->catch;
                    $Json[$i]['actualStumbed'] = $actualscore->stumbed;
                    $Json[$i]['actualRunouts'] = $actualscore->runouts;
                    $Json[$i]['actualPlayer12'] = $actualscore->player12;
                    $Json[$i]['actualStarting11'] = $actualscore->starting11;
                    $Json[$i]['actualBall'] = $actualscore->bball;
                    $Json[$i]['actualBalls'] = $actualscore->balls;
                    $Json[$i]['actualOvers'] = $actualscore->overs;
                    $Json[$i]['actualBattingpoints'] = $actualscore->batting_points;
                    $Json[$i]['actualBattingpoints'] = $actualscore->bowling_points;
                    $Json[$i]['actualFieldingpoints'] = $actualscore->fielding_points;
                    $Json[$i]['actualExtrapoints'] = $actualscore->extra_points;
                    $Json[$i]['actualNegativepoints'] = $actualscore->negative_points;
                    $Json[$i]['actualStrikerate'] = $actualscore->strike_rate;
                    $Json[$i]['actualEconomyrate'] = $actualscore->economy_rate;
                    $Json[$i]['actualGrun'] = $actualscore->grun;
                    $Json[$i]['actualBattingdots'] = $actualscore->battingdots;
                    $Json[$i]['actualBalldots'] = $actualscore->balldots;
                    $Json[$i]['actualTotalpoints'] = $actualscore->total_points;
                    $Json[$i]['actualExtra'] = $actualscore->extra;
                    $Json[$i]['actualLbwBowled'] = $actualscore->lbwBowled;
                    $Json[$i]['actualThirty'] = $actualscore->thirty;
                    $Json[$i]['actualHalfcentury'] = $actualscore->halfcentury;
                    $Json[$i]['actualcentury'] = $actualscore->century;
                    $Json[$i]['actualBonusPoints'] = $resultpoints->bonus;
                    $finduselectthisplayer = DB::table('jointeam')->where('matchkey',$matchkey)->select('players')->get();
                    $countlenght = count($finduselectthisplayer);
                    $allplayers=array();$countplayer=0;
                    if(!empty($finduselectthisplayer)){
                        foreach($finduselectthisplayer as $pp){
                            $fplayers = array();
                            $fplayers = explode(',',$pp->players);
                            foreach($fplayers as $fpl){
                                $allplayers[] = $fpl;
                            }
                        }
                    }
                    if(!empty($allplayers)){
                        foreach($allplayers as $pl){
                            if($pl==$player){
                                $countplayer++;
                            }
                        }
                    }
                    if($countplayer>0){
                        $countper = round(($countplayer/$countlenght)*100,2);
                    }else{
                        $countper = 0;
                    }
                    $Json[$i]['selectper'] = $countper.'%';
                    $i++;
                }
            }
            $Json = array('status' => '1',
             'data' => $Json);
        }
        else{ 
            $Json = array('status' => 0, 'message'=> 'No Record Found');
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
        
    }

    public function viewJoinedTeam(Request $request)
    {
        $variable1 = "viewJoinedTeam";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'challengeId' => 'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $geturl = $this->geturl();
        $userId  = $request->user()->id;
        $challengeId = $request->challengeId;
        $j = 0;
        $userno = 0;
        $Json = array();

        $resJoinedTeams = JoinInfo::with([
            'joinTeam' => function($query){
                $query->select('id', 'teamnumber',);
            },
            'userDetails' => function($query){
                $query->select('id', 'image', 'team');
            }
        ])->where('joininfo.challengeid', $challengeId)->get();
        // return $resJoinedTeams;

        if($resJoinedTeams->count()>0){
            foreach($resJoinedTeams as $key => $resJoinedTeam){
                $Json[$key]['team'] = $resJoinedTeam->userDetails->team;
                $Json[$key]['teamnumber'] = $resJoinedTeam->joinTeam[0]->teamnumber;
                $Json[$key]['teamid'] = $resJoinedTeam->joinTeam[0]->id;
                $Json[$key]['jid'] = $resJoinedTeam->joinid;
                $Json[$key]['userid'] = $resJoinedTeam->userid;

                if ($resJoinedTeam->userid == $userId) {
                    $userno++;
                    $Json[$key]['usernumber'] = $userno;
                } else {
                    $Json[$key]['usernumber'] = 0;
                }
                if ($resJoinedTeam->userDetails->image == "" || $resJoinedTeam->userDetails->image == 'null') {
                    $Json[$key]['image'] = url('images/playe21.png');
                } else {
                    $Json[$key]['image'] = url($resJoinedTeam->userDetails->image);
                }
            } 
            if (!empty($Json))
            {
                $Json = $this->multid_sort($Json, 'usernumber');
                $Json = array('status' => '1',
             'data' => $Json);
            }
        }
        else{
            $Json = array('status' => 0, 'message'=> 'No Record Found');
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }

    // public function createMyTeam(Request $request)
    // {
    //     $variable1 = "createMyTeam";
    //     $variable2 = Carbon::now();
    //     $userid = $request->user()->id;
    //     Log::info('API Name:- '. $variable1);
    //     Log::info('API Start Time:- '. $variable2);
    //     Log::info('User ID:- '. $userid);
    //     $validator = Validator::make($request->all(), [
    //         'matchkey' => 'required',
    //         'teamnumber' => 'required',
    //         'players' => 'required',
    //         'captain' => 'required',
    //         'vicecaptain' => 'required',
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
    //     } 
    //         $userid = auth()->user()->id;
    //         $matchkey = $request->get('matchkey');
    //         $teamnumber = $request->get('teamnumber');
    //         // $players1 = $request->get('players');
    //         // $players = Crypt::decrypt($players1);
    //         $players = $request->get('players');
    //         $captain = $request->get('captain');
    //         $vicecaptain = $request->get('vicecaptain');
    //         if($captain == $vicecaptain){
    //                 $Json[0]['status'] = 'Captain & Vicecaptain cant be same';
    //                 return response()->json($Json);
    //                 die;
    //         }
    //         $json = array();
    //         $playersarray = array_filter(explode(',', $players));
    //         $findmatchdetails = DB::table('listmatches')->where('matchkey', $matchkey)->select('start_date','status')->first();
    //         if (!empty($findmatchdetails)) {
    //             $getcurrentdate = date('Y-m-d H:i:s');
    //             //$getcurrentdate = date('Y-m-d H:i:s', strtotime('-30 second', strtotime($getcurrentdate1)));
    //             $matchlockdate = date('Y-m-d H:i:s', strtotime($findmatchdetails->start_date));
    //             //if (($getcurrentdate > $matchlockdate) || ($findmatchdetails->status == "started")) {
    //                 if ($getcurrentdate > $matchlockdate) {
    //                 $Json[0]['status'] = 'match closed';
    //                 $variable3 = Carbon::now();
    //                 Log::info('API END Time:- '. $variable3);
    //                 return response()->json($Json);
    //                 die;
    //             }
    //         }
    //         $data['userid'] = $userid;
    //         $data['matchkey'] = $matchkey;
    //         $data['teamnumber'] = $teamnumber;
    //         $data['players'] = $players;
    //         $data['captain'] = $captain;
    //         $data['vicecaptain'] = $vicecaptain;
    //         $variable5 = Carbon::now();
    //         date_default_timezone_set('Asia/Kolkata');
    //         $findcreateteam = DB::table('jointeam')->where('userid', $userid)->where('matchkey', $matchkey)->where('teamnumber', $teamnumber)->first();
    //         if (!empty($findcreateteam)) {
    //             $data['updated_at'] = $variable5;
    //             $data['TeamEdited_at'] = $variable5;
    //             DB::table('jointeam')->where('id', $findcreateteam->id)->update($data);
    //             $getteamid = $findcreateteam->id;
    //         } else {
    //             $findlastteam = DB::table('jointeam')->where('userid', $userid)->where('matchkey', $matchkey)->orderBy('teamnumber', 'DESC')->select('teamnumber')->first();
    //             if (!empty($findlastteam)) {
    //                 $finnewteamnumber = $findlastteam->teamnumber + 1;
    //               //  if ($finnewteamnumber < 12) {
    //                 if ($finnewteamnumber < 23) {
    //                     $data['teamnumber'] = $finnewteamnumber;
    //                 } else {
    //                     $Json[0]['msg'] = 'Limit exceed';
    //                     $Json[0]['status'] = 0;
    //                     $variable3 = Carbon::now();
    //                     Log::info('API END Time:- '. $variable3);
    //                     return response()->json($Json);
    //                     die;
    //                 }
    //             } else {
    //                 $data['teamnumber'] = 1;
    //             }
    //             // if ($data['teamnumber'] < 12) {
    //                 if ($data['teamnumber'] < 23) {
    //                 $saveteam = Carbon::now();
    //                 $data['created_at'] = $saveteam;
    //                 $data['updated_at'] = $saveteam;
    //                 $getteamid = DB::table('jointeam')->insertGetId($data);
    //             } else {
    //                 $Json[0]['msg'] = 'Limit exceed';
    //                 $Json[0]['status'] = 0;
    //                 $variable3 = Carbon::now();
    //                 Log::info('API END Time:- '. $variable3);
    //                 return response()->json($Json);
    //                 die;
    //             }
    //         }
    //         $Json[0]['status'] = 1;
    //         $Json[0]['msg'] = 'Team Created Successfully';
    //         $Json[0]['teamid'] = $getteamid;
    //         $variable3 = Carbon::now();
    //         Log::info('API END Time:- '. $variable3);
    //         return response()->json($Json);
    //         die;
     
    // }
    public function createMyTeam(Request $request)
    {
        $variable1 = "createMyTeam";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required',
            'teamnumber' => 'required',
            'players' => 'required',
            'captain' => 'required',
            'vicecaptain' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        } 
            $userid = auth()->user()->id;
            $matchkey = $request->get('matchkey');
            $teamnumber = $request->get('teamnumber');
            if(!empty($teamnumber) && $teamnumber > 0) {
            $findcreateteam = DB::table('jointeam')->where('userid', $userid)->where('matchkey', $matchkey)->where('teamnumber', $teamnumber)->first();
              
              if(!empty($findcreateteam)) {
                  $matchkey = $findcreateteam->matchkey;
              }
            }
            // $players1 = $request->get('players');
            // $players = Crypt::decrypt($players1);
            $players = $request->get('players');
            $captain = $request->get('captain');
            $vicecaptain = $request->get('vicecaptain');
            if($captain == $vicecaptain){
                    $Json[0]['status'] = 'Captain & Vicecaptain cant be same';
                    return response()->json($Json);
                    die;
            }
            $json = array();
            $playersarray = array_filter(explode(',', $players));
            $findmatchdetails = DB::table('listmatches')->where('matchkey', $matchkey)->select('start_date','status')->first();
            if (!empty($findmatchdetails)) {
                $getcurrentdate = date('Y-m-d H:i:s');
                //$getcurrentdate = date('Y-m-d H:i:s', strtotime('-30 second', strtotime($getcurrentdate1)));
                $matchlockdate = date('Y-m-d H:i:s', strtotime($findmatchdetails->start_date));
                //if (($getcurrentdate > $matchlockdate) || ($findmatchdetails->status == "started")) {
                    if ($getcurrentdate > $matchlockdate) {
                    $Json[0]['status'] = 'match closed';
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json($Json);
                    die;
                }
            }
            $data['userid'] = $userid;
            $data['matchkey'] = $matchkey;
            $data['teamnumber'] = $teamnumber;
            $data['players'] = $players;
            $data['captain'] = $captain;
            $data['vicecaptain'] = $vicecaptain;
            $variable5 = Carbon::now();
            date_default_timezone_set('Asia/Kolkata');
            
            if (!empty($findcreateteam)) {
                $data['updated_at'] = $variable5;
                $data['TeamEdited_at'] = $variable5;
                DB::table('jointeam')->where('id', $findcreateteam->id)->update($data);
                $getteamid = $findcreateteam->id;
            } else {
                $findlastteam = DB::table('jointeam')->where('userid', $userid)->where('matchkey', $matchkey)->orderBy('teamnumber', 'DESC')->select('teamnumber')->first();
                if (!empty($findlastteam)) {
                    $finnewteamnumber = $findlastteam->teamnumber + 1;
                  //  if ($finnewteamnumber < 12) {
                    if ($finnewteamnumber < 23) {
                        $data['teamnumber'] = $finnewteamnumber;
                    } else {
                        $Json[0]['msg'] = 'Limit exceed';
                        $Json[0]['status'] = 0;
                        $variable3 = Carbon::now();
                        Log::info('API END Time:- '. $variable3);
                        return response()->json($Json);
                        die;
                    }
                } else {
                    $data['teamnumber'] = 1;
                }
                // if ($data['teamnumber'] < 12) {
                    if ($data['teamnumber'] < 23) {
                    $saveteam = Carbon::now();
                    $data['created_at'] = $saveteam;
                    $data['updated_at'] = $saveteam;
                    $getteamid = DB::table('jointeam')->insertGetId($data);
                } else {
                    $Json[0]['msg'] = 'Limit exceed';
                    $Json[0]['status'] = 0;
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    return response()->json($Json);
                    die;
                }
            }
            $Json[0]['status'] = 1;
            $Json[0]['msg'] = 'Team Created Successfully';
            $Json[0]['teamid'] = $getteamid;
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);
            die;
     
    }

    public function myTeam(Request $request)
    {
        $variable1 = "myTeam";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $matchkey = $request->matchkey;
        $userid = $request->user()->id;
        $storage = Storage::disk('s3');
        $findJoinTeams = JoinTeam::
            where('matchkey', $matchkey)
            ->where('userid', $userid)
            ->orderBy('userid', 'ASC')
            ->select('id', 'matchkey', 'players', 'teamnumber', 'captain', 'vicecaptain')
            ->with('listMatches')
            ->get();
        $findJoinTeams = $findJoinTeams->map(function($item){
            $playerId = explode(',', $item->players);
            $playerDetails = MatchPlayer::with('player')
            ->whereIn('playerid',$playerId)->where('matchkey', $item->matchkey)->get();
            $item['playerDetails'] = $playerDetails;
            return $item;
        });
       $Json =array();
        if(count($findJoinTeams) != 0){
            foreach($findJoinTeams as $key => $findJoinTeam){
                $Json[$key]['teamnumber'] = $findJoinTeam->teamnumber;
                $Json[$key]['teamid'] = $findJoinTeam->id;
                foreach($findJoinTeam->playerDetails as $k => $playerDetail){
                    
                    $Json[$key]['player'][$k]['id'] = $playerDetail->player->id; 
                    $Json[$key]['player'][$k]['name'] = $playerDetail->player->player_name;
                    $Json[$key]['player'][$k]['role'] = $playerDetail->role;
                    $Json[$key]['player'][$k]['credit'] = $playerDetail->credit;
                    $Json[$key]['player'][$k]['playingstatus'] = $playerDetail->playingstatus;

                    if($findJoinTeam->listMatches->team1 == $playerDetail->player->team)
                        $Json[$key]['player'][$k]['team'] = 'team1';
                    else{
                        $Json[$key]['player'][$k]['team'] = 'team2';
                    }
                    $player_key = $playerDetail->player->player_key;
                    $playerimage = DB::table('playerdetails')->where('player_key', $player_key)->first();
                    if($playerimage->image != ""){
                    $Json[$key]['player'][$k]['image'] = $storage->url($playerimage->image);
                    } 
                    else{
                        $Json[$key]['player'][$k]['image'] = url('images/im.png') ;
                    }
                    
                    if($playerDetail->player->id == $findJoinTeam->vicecaptain){
                        $Json[$key]['player'][$k]['vicecaptain'] = 1;
                        $vicecaptain = 1;
                    }
                    else{
                        $Json[$key]['player'][$k]['vicecaptain'] = 0;
                        $vicecaptain = 0;
                    }
                    
                    if($playerDetail->player->id == $findJoinTeam->captain){
                        $Json[$key]['player'][$k]['captain'] = 1;
                        $captain = 1;
                    }
                    else{
                        $Json[$key]['player'][$k]['captain'] = 0;
                        $captain = 0;
                    }

                    if($captain == 1){
                        $Json[$key]['player'][$k]['points'] = $playerDetail->player->points * 2;
                    }
                    elseif($vicecaptain == 1){
                        $Json[$key]['player'][$k]['points'] = $playerDetail->player->points * 1.5;
                    }
                    else{
                        $Json[$key]['player'][$k]['points'] = $playerDetail->player->points;
                    }
                
                }

            }
        }else{
            $Json[0]['status'] = '0';
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }  

    public function switchteams(Request $request)
    {
        $variable1 = "switchteams";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        if ($request->isMethod('post')) {
            $input = $request->all();
            $teamid = array();
            $joinid = array();
            unset($input['auth_key']);
            $matchkey = $data['matchkey'] = $request->matchkey;
            $teamid = explode(',', $request->teamid);
            $joinid = explode(',', $request->joinid);
            $userid = $data['userid'] = $request->user()->id;
            $challenge_id = $data['challengeid'] = $request->challenge_id;
            $findmatchdetails = DB::table('listmatches')->where('matchkey', $matchkey)->select('start_date')->first();
            if (!empty($findmatchdetails)) {
                $getcurrentdate = date('Y-m-d H:i:s');
                if ($getcurrentdate >= $findmatchdetails->start_date) {
                    $Json['status'] = 0;
                    $Json['success'] = false;
                    $Json['msg'] = 'match closed';
                    return response()->json($Json);
                    $variable3 = Carbon::now();
                    Log::info('API END Time:- '. $variable3);
                    die;
                }
            }
            $findchallenge = DB::table('matchchallenges')->where('id', $challenge_id)->first();
            if (!empty($findchallenge)) {
                $i = 0;
                foreach ($teamid as $teamvalue) {
                    $data['teamid'] = $teamvalue;
                    DB::table('joinedleauges')
                        ->where('challengeid', $challenge_id)
                        ->where('id', '=', $joinid[$i])
                        ->update($data);
                    DB::table('joininfo')
                        ->where('challengeid', $challenge_id)
                        ->where('joinid', '=', $joinid[$i])
                        ->update($data);
                    $i++;
                }
                $Json['msg'] = 'Team Updated';
                $Json['status'] = 1;
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json);
            } else {
                $Json['msg'] = 'challenge not exist';
                $Json['status'] = 0;
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json($Json);
            }
        } else {
            $Json['status'] = 0;
            $Json['msg'] = 'Unauthorized Request';
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);
        }
    }

    public function getMyTeams(Request $request)
    {
        $variable1 = "getMyTeams";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required',
            'challengeid' => 'sometimes'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $matchkey = $request->get('matchkey');
        $userid = $request->user()->id;
        $joinedTeams = JoinTeam::with([
            'viceCaptainName', 'captainName', 
            'joinInfo' => function($query) use($request){
                $query->where('challengeid', $request->challengeid);
            }
        ])->where('matchkey', $matchkey)
        ->where('userid', $userid)
        ->orderBy('teamnumber', 'ASC')->get();
        $Json = array();
        $i = 0;
        if (!empty($joinedTeams)) {
            foreach ($joinedTeams as $jointeam) {
                $Json[$i]['isSelected'] = false;
                $Json[$i]['teamnumber'] = $jointeam->teamnumber;
                $Json[$i]['teamid'] = $jointeam->id;
                if (!empty($jointeam->captainName)) {
                    $Json[$i]['captain'] = $jointeam->captainName->name;
                }
                if (!empty($jointeam->viceCaptainName)) {
                    $Json[$i]['vicecaptain'] = $jointeam->viceCaptainName->name;
                }
                if (!empty($jointeam->joinInfo) && count($jointeam->joinInfo) > 0) {
                    $Json[$i]['isSelected'] = true;
                }
                $Json[$i]['status'] = 1;
                $i++;
            }
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }


    /*
     * Helper functions: available in ApiCOntroller.php also
     */
    public function geturl()
    {
        return 'https://myexpert11.com/admin/';
    }

    public function accessrules()
    {

        date_default_timezone_set('Asia/Kolkata');
    }
    public function multid_sort($arr, $index)
    {
        $b = array();
        $c = array();

        foreach ($arr as $key => $value) {
            $b[$key] = $value[$index];
        }
        arsort($b);
        foreach ($b as $key => $value) {
            $c[] = $arr[$key];
        }
        return $c;
    }

}