<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use Illuminate\Support\Facades\URL;
use Validator;
use App\ListMatch;
use App\MatchPlayer;
use App\Player;
use App\JoinTeam;
use Auth;
use App\ResultPoint;
use Arr;
use Storage;
use Carbon\Carbon;
use Log;
use Illuminate\Support\Facades\Crypt;

class PlayerController extends Controller
{
    /**
     * @param Request $request, matchkey
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllPlayers(Request $request)
    {
        $newmatch = '';
        $second_inning = '';
        $variable1 = "getAllPlayers";
            $variable2 = Carbon::now();
            $userid = Auth::id();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $matchkey = $request->get('matchkey');
        $Json = array();
        $storage = Storage::disk('s3');
        $findmatch = ListMatch::where('matchkey', $matchkey)->first();
        if (!empty($findmatch)) {
            $team1 = $findmatch->team1;
            $team2 = $findmatch->team2;
            $getseries = $findmatch->series;
            $matchKeys = ListMatch::select('matchkey')->where('series', $getseries)->pluck('matchkey');
            $second_inning = ListMatch::select('second_inning')->where('series', $getseries)->first();
            $findAllPlayers = MatchPlayer::with('playerDetails')->whereIn('matchkey', $matchKeys) 
            ->join('players','players.id','=','matchplayers.playerid')
            ->where(function($q) use ($team1 , $team2){
                  $q->where('players.team', $team1)
                    ->orWhere('players.team', $team2);
              }) 
            ->get();
            $joinedTeam = JoinTeam::where('matchkey', $matchkey)->pluck('players');
            $totalPlayer = $joinedTeam->count();
            if($joinedTeam->count() != 0){
                $allPlayers = [];
                foreach($joinedTeam as $joinedTeam){
                    array_push($allPlayers,explode(',',$joinedTeam));
                }
                $playerSelectionCount = array_count_values(Arr::flatten($allPlayers));
            }
            $findMatchPlayers = $findAllPlayers->where('matchkey',$matchkey);
            if (!empty($findMatchPlayers)) {
                $i = 0;
                foreach ($findMatchPlayers as $player) {
                    //$Json[$i]['id'] = Crypt::encrypt($player->playerid);
                    $Json[$i]['id'] = $player->playerid;
                    $Json[$i]['name'] = $player->playerDetails->player_name;
                    $Json[$i]['role'] = $player->role;
                    $Json[$i]['credit'] = $player->credit;
                    $Json[$i]['playerkey'] = $player->playerDetails->player_key;
                    $Json[$i]['playerfullname'] = $player->name;
                    $Json[$i]['playingstatus'] = $player->playingstatus;
                    $player_key = $player->playerDetails->player_key;
                    $playerimage = DB::table('playerdetails')->where('player_key', $player_key)->first();
                    if($playerimage->image != ""){
                        $Json[$i]['image']= $storage->url($playerimage->image);
                    }else {
                        $Json[$i]['image'] = url('images/im.png');
                    }
                    $Json[$i]['totalpoints'] = DB::table('matchplayers')
                    ->whereIn('matchkey', $matchKeys)
                    ->where('playerid', $player->playerid)->sum('points');
                    
                    $Json[$i]['isSelected'] = false;
                    if ($player->playerDetails->team == $team1) {
                        $Json[$i]['team'] = 'team1';
                        $Json[$i]['teamname'] = strtoupper($findmatch->teamA->short_name);
                    }
                    if ($player->playerDetails->team == $team2) {   
                        $Json[$i]['team'] = 'team2';
                        $Json[$i]['teamname'] = strtoupper($findmatch->teamB->short_name);
                    }
                    if (isset($playerSelectionCount)){
                        if(array_key_exists($player->playerid, $playerSelectionCount)) {
                            $countper = round(($playerSelectionCount[$player->playerid] / $totalPlayer) * 100, 2);
                        }else {
                            $countper = 0;
                        }
                    }else {
                        $countper = 0;
                    }
                    $Json[$i]['selectper'] = $countper;
                    $i++;
                }
            }
        }else{
            $Json[0]['status'] = 0;
            $Json[0]['data'] = "No Record Found";
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
        die;
    }

    public function playerfullinfo(Request $request)
    {
        $variable1 = "playerfullinfo";
            $variable2 = Carbon::now();
            $userid = Auth::id();
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required',
            'playerid' => 'required',
         ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
         }
         $storage = Storage::disk('s3');
         $Json = array();
        $playerid = $request->playerid;
        $matchkey = $request->matchkey;
        $findseries = DB::table('listmatches')->where('matchkey',$matchkey)->select('series')->first();
                $findplayerdetails = DB::table('matchplayers')->join('players','players.id','=','matchplayers.playerid')->join('playerdetails','playerdetails.player_key','=','players.player_key')->where('matchplayers.matchkey',$matchkey)->where('matchplayers.playerid',$playerid)->select('playerdetails.fullname as playername','matchplayers.credit as playercredit','matchplayers.role as playerrole','players.points as playerpoints','playerdetails.image as playerimage','players.player_key as playerkey','playerdetails.batting_style','playerdetails.bowling_style','playerdetails.country','playerdetails.dob','players.id as plrid')->first();
                $Json = array();
                $findjoinedleauges = DB::table('jointeam')->where('jointeam.matchkey',$matchkey)->select('jointeam.players')->get();
                $joinedlength = count($findjoinedleauges);
                $joinplayers = array();
                $joinplayerslist = array();
                if(!empty($findjoinedleauges)){
                    foreach($findjoinedleauges as $joinleauges){
                        $joinplayers[] = $joinleauges->players;
                    }
                }
                if(!empty($joinplayers)){
                    foreach($joinplayers as $jp=>$jpkey){
                        $joinplayerslist[] = explode(',',$jpkey);
                    }
                }
                if(!empty($findplayerdetails)){
                    $Json['playername'] = $findplayerdetails->playername;
                    $Json['playerkey'] = $findplayerdetails->playerkey;
                    $Json['playercredit'] = $findplayerdetails->playercredit;
                    if($findplayerdetails->playerimage==""){
                        $Json['playerimage'] = url('images/im.png');
                    }else{
                        $Json['playerimage'] = $storage->url($findplayerdetails->playerimage);
                    }
                    $findallplayers = DB::table('matchplayers')->join('listmatches','listmatches.matchkey','=','matchplayers.matchkey')->where('playerid',$findplayerdetails->plrid)->where('listmatches.series',$findseries->series)->select(DB::raw("SUM(points) as totalpoints"))->get();
                    $Json['playerpoints'] = $findallplayers[0]->totalpoints;
                    $Json['battingstyle'] = $findplayerdetails->batting_style;
                    $Json['bowlingstyle'] = $findplayerdetails->bowling_style;
                    $Json['country'] = $findplayerdetails->country;
                    if($findplayerdetails->dob!='0000-00-00'){
                        $Json['dob'] = $findplayerdetails->dob;
                    }else{
                        $Json['dob'] = "";
                    }

                    if($findplayerdetails->playerrole=='allrounder'){
                        $Json['playerrole'] = 'All Rounder';
                    }
                    else if($findplayerdetails->playerrole=='keeper'){
                        $Json['playerrole'] = 'Wicket Keeper';
                    }
                    else{
                        $Json['playerrole'] = ucwords($findplayerdetails->playerrole);
                    }
                    $getteam="";
                    $findallteams = DB::table('players')->where('player_key',$findplayerdetails->playerkey)->join('teams','teams.id','=','players.team')->select('teams.team')->get();
                    if(!empty($findallteams)){
                        foreach($findallteams as $teams){
                            $getteam.=$teams->team.', ';
                        }
                    }
                    $Json['teams'] =  rtrim($getteam,', ');
                    $cnt=0;
                    if(!empty($joinplayerslist)){
                        foreach($joinplayerslist as $jn){
                            if(in_array($playerid,$jn)){
                                $cnt++;
                            }
                        }
                        $Json['per']=round((($cnt*100)/$joinedlength),2);
                    }else{
                        $Json['per'] = 0;
                    }

                    $findallmatches = DB::table('listmatches')->join('matchplayers','matchplayers.matchkey','=','listmatches.matchkey')->join('players','players.id','=','matchplayers.playerid')->leftjoin('result_points','result_points.matchkey','=','listmatches.matchkey')->where('players.id',$playerid)->where('listmatches.series',$findseries->series)->select('listmatches.title','listmatches.matchkey as mtckky','listmatches.start_date','listmatches.short_name','result_points.total as totalpoints','result_points.id as rid','players.player_name as playername','players.id as player_id','matchplayers.points as points','result_points.*')->orderBY('listmatches.start_date','DESC')->groupBy('listmatches.matchkey')->get();
                    if(!empty($findallmatches)){

                        $i=0;
                        foreach($findallmatches as $player){
                            $Json['matches'][$i]['playername'] = $findplayerdetails->playername;
                            $Json['matches'][$i]['matchname'] = $player->title;
                            $Json['matches'][$i]['short_name'] = $player->short_name;
                            $Json['matches'][$i]['total_points'] = $player->points;
                            $finduselectthisplayer = DB::table('jointeam')->where('matchkey',$player->mtckky)->select('players')->get();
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
                                    if($pl==$playerid){
                                        $countplayer++;
                                    }
                                }
                            }
                            if($countplayer>0){
                                $countper = round(($countplayer/$countlenght)*100,2);
                            }else{
                                $countper = 0;
                            }
                            $Json['matches'][$i]['selectper'] = $countper.'%';
                            $Json['matches'][$i]['matchdate'] = date('d M, Y',strtotime($player->start_date));
                            $i++;
                        }
                    }

                }
                $variable3 = Carbon::now();
                Log::info('API END Time:- '. $variable3);
                return response()->json(array($Json));die;
    }

    /*
     * Helper functions: available in APiController.php also
     */

    

}
