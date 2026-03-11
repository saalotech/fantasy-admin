<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ApiCricketController as CricketApi;
use Illuminate\Http\Request;
use App\Models\Listmatch;
use App\Models\Team;
use App\Models\Series;
use App\Models\Playerdetail;
use App\Models\Matchplayer;
use App\Models\Player;
use App\Models\Sport;
use DB;
 
class MatchController extends Controller
{
    public function matchMapping()
    {
       $sport_type = 1;
       $locktime = date('Y-m-d H:i:s',strtotime('-60 min'));
       $this->data['data'] = Listmatch::orderBy('start_date','ASC')->where('status','!=','completed')
            ->where('sport_type',$sport_type)
            ->where('start_date','>',$locktime)->get();
       return view('admin.front.match.view',$this->data);
    }
    public function match_result(){
        $findalllistmatches = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.start_date as start_date','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->get();
        
        // $findwinners = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.end_date as end_date', DB::raw('count(listmatches.series) as total'), DB::raw("SELECT id ,COUNT(*) count FROM listmatches WHERE final_status != 'winnerdeclared'"))->groupBY('series.id')->get();
        
        // echo '<pre>';print_r($findwinners);die;
        
        // , DB::raw('count(joinedleauges.userid) as total'))->groupBY('matchchallenges.id')
        return view('matches.match_result',compact('findalllistmatches'));
    }
    public function editMatch(Request $request)
    {
      $this->data['matchDetail'] = Listmatch::select('id','series','name','matchkey','format','team1display','team2display','start_date')->where('matchkey',base64_decode($request->id))->first();
      $this->data['series'] = Series::select('id','name','display_name')->get();
      return view('admin.front.match.edit',$this->data);
        
    }
    public function saveMatchDetails(Request $request)
    {
        // dd($request->all());       
        $dataInsert = Listmatch::find(base64_decode($request->id));
        $dataInsert->name = $request->name;
        $dataInsert->format = $request->format;
        $dataInsert->start_date = date('Y-m-d h:i:s',strtotime($request->start_date));
        $dataInsert->series = $request->series;
        $dataInsert->announcement = $request->announced;
        $dataInsert->sort = $request->sort;
        $dataInsert->mega_contest_prize = $request->mega_contest_prize;
        if(!empty($request->image))
        {
            $dataInsert->image =$request->image;
        }
        $dataInsert->save();
        // dd($dataInsert);
        if($dataInsert)
           return redirect()->back()->with(['status' => 3,'message' => 'Match Update Successfully!']);
        else
          return redirect()->back()->with(['status' => 2,'message' => 'Issue in update']);
     
    }
    public function importMatchPlayer(Request $request)
    {
        $sportType = 1;
        $match = Listmatch::where('id', base64_decode($request->id))->where('sport_type',$sportType)->first();
        $this->import_match_squad($match->matchkey, $match->competition_id,1);
        return redirect()->back()->with(['status' => 3,'message' => 'Import Done Successfully!']);
       
    }
    private function import_match_squad($maychKey, $compId , $sportType)
    {
        $squads = CricketApi::get_match_squad($maychKey, $compId);
        $match_id = $maychKey;
        if($squads !='Error') {
          foreach ($squads as $key2 => $value2) {
            $players = $value2->players;
            if(!empty($players)) {
                $match_data['squadstatus'] = 'yes';
                Listmatch::where('matchkey',$match_id)->where('sport_type',$sportType)->update($match_data);
            } else {
                $players = array();
            }
            foreach ($players as $key => $value) {
               if(isset($value->pid)) {
                  $teamkey = $value2->team_id;
                                    $players1 = $value->pid;
                                    $playerkey = $players1;
                                    $findmatchexist = Team::where('team_key',$teamkey)->where('sport_type',$sportType)->select('id')->first();
                                    if(!empty($findmatchexist)){
                                        $findp1 = Playerdetail::where('player_key',$players1)->where('sport_type',1)->first();
                                        $findplayerexist = Player::where('player_key',$players1)->where('team',$findmatchexist->id)->where('sport_type',1)->first();
                                        $data['player_name'] = $value->title;
                                        $data['player_key'] = $playerkey;
                                        $plaerdetailsdata['fullname'] = $value->title;
                                        $plaerdetailsdata['player_key'] = $playerkey;
                                        if(empty($findplayerexist)){
                                            $data['team'] = $findmatchexist->id;
                                            if($value->playing_role=="bat"){
                                                $data['role'] = 'batsman';
                                            } elseif ($value->playing_role=="all") {
                                                $data['role'] = 'allrounder';
                                            } elseif ($value->playing_role=="bowl") {
                                                $data['role'] = 'bowler';
                                            } elseif ($value->playing_role=="wk") {
                                                $data['role'] = 'keeper';
                                            } elseif ($value->playing_role=="wkbat") {
                                                $data['role'] = 'keeper';
                                            }
                                            else{
                                                $data['role'] =  'allrounder';
                                          }
                                            // $data['']
                                            $playerid = Player::insertGetId($data);
                                            $credit=$value->fantasy_player_rating;
                                        }
                                        else{
                                            $playerid = $findplayerexist->id;
                                            $credit = $value->fantasy_player_rating;
                                            if($value->playing_role=="bat"){
                                                $data['role'] = 'batsman';
                                            } elseif ($value->playing_role=="all") {
                                                $data['role'] = 'allrounder';
                                            } elseif ($value->playing_role=="bowl") {
                                                $data['role'] = 'bowler';
                                            } elseif ($value->playing_role=="wk") {
                                                $data['role'] = 'keeper';
                                            } elseif ($value->playing_role=="wkbat") {
                                              $data['role'] = 'keeper';
                                            }
                                            else{
                                                $data['role'] =  'allrounder';
                                            }
                                        }
                                        /* insert in player details table*/

                                        if(empty($findp1)){

                                            Playerdetail::insert($plaerdetailsdata);

                                        } else {

                                            Playerdetail::where('id', $findp1->id)->update($plaerdetailsdata);

                                        }

                                        // insert players for a match//

                                        $findplayer1entry = Matchplayer::where('matchkey',$match_id)->where('playerid',$playerid)->first();

                                        // print_r($findplayer1entry);

                                        if(empty($findplayer1entry)){

                                            $matchplayerdata['matchkey'] = $match_id;

                                            $matchplayerdata['playerid'] = $playerid;
                                            $matchplayerdata['player_key'] = $playerkey;

                                            $matchplayerdata['role'] = $data['role'];

                                            $matchplayerdata['name'] = $data['player_name'];

                                            $matchplayerdata['credit'] = $credit;

                                            Matchplayer::insert($matchplayerdata);

                                        } 

                                    }

                                }

                            }

          }
        }

                       
    }
    public function launchMatch(Request $request)
    {
        $matchkey = base64_decode($request->id);
        $sport_type = 1;

        $findmatchdetails = Listmatch::find($matchkey);
        $findmatchdetails->join('teams as t1','t1.id','=','listmatches.team1');
        $findmatchdetails->join('teams as t2','t2.id','=','listmatches.team2');
        $findmatchdetails->first();
            
        $batsman1 = 0;$batsman2 = 0; $bowlers1 = 0; $bowlers2 = 0; $allrounder1 = 0;
        $allrounder2 = 0; $wk1 = 0; $wk2 = 0; $criteria=1;
        if(!empty($findmatchdetails)){
            $team1 = $findmatchdetails->team1;
            $team2 = $findmatchdetails->team2;
            $findallmatchplayers = DB::table('matchplayers')->where('matchkey',$matchkey)->where('matchplayers.sport_type', $sport_type)->join('players','matchplayers.playerid','=','players.id')->select('players.team','matchplayers.*')->get();
            
        }
        return view('admin.front.match.launchmatch',compact('findmatchdetails','batsman1','batsman2','bowlers1','bowlers2','allrounder1','allrounder2','wk1','wk2'));
    }
    public function launchMatchNow(Request $request)
    {
        $datastatus['launch_status'] = 'launched';
        $id = base64_decode($request->id);
        $sport_type = $request->sport_type;
        $findmatch = Listmatch::where('id',$id)->where('sport_type',$request->sport_type)->first();
        $matchkey = $findmatch->matchkey; 
        if(!empty($findmatch)){
            $errorMessag = "Somthing went wrong!";
            if($findmatch->series==0 || $findmatch->series==""){
                Session::flash('message', 'You cannot launch this match. Series is required in this match.');
                Session::flash('alert-class', 'alert-danger');
                return Redirect::back();
            }
            $team1 = $findmatch->team1;
            $team2 = $findmatch->team2;
            $batsman1 = 0;$batsman2 = 0;$bowlers1 = 0;$bowlers2 = 0;$allrounder1 = 0;$allrounder2 = 0;$wk1 = 0;$wk2 = 0;$criteria=1;
            $findallmatchplayers = DB::table('matchplayers')->where('matchkey',$matchkey)->join('players','matchplayers.playerid','=','players.id')->select('players.team','matchplayers.*')->get();

            if(!empty($findallmatchplayers)){

                foreach($findallmatchplayers as $matchplay){

                    if($matchplay->team==$team1){

                        if($matchplay->role=='bowler'){

                            $bowlers1++;

                        }

                        if($matchplay->role=='batsman'){

                            $batsman1++;

                        }

                        if($matchplay->role=='allrounder'){

                            $allrounder1++;

                        }

                        if($matchplay->role=='keeper'){

                            $wk1++;

                        }

                        if($matchplay->role==""){
                            // echo 1; exit;
                            $criteria=0;

                            Session::flash('message', 'You cannot launch this match because the role of '.ucwords($matchplay->name).' is not defined.');

                            Session::flash('alert-class', 'alert-danger');

                            return Redirect::back();

                        }

                    }

                    if($matchplay->team==$team2){

                        if($matchplay->role=='bowler'){

                            $bowlers2++;

                        }

                        if($matchplay->role=='batsman'){

                            $batsman2++;

                        }

                        if($matchplay->role=='allrounder'){

                            $allrounder2++;

                        }

                        if($matchplay->role=='keeper'){

                            $wk2++;

                        }

                        if($matchplay->role==""){

                            $criteria=0;
                            $errorMessag = 'You cannot launch this match because the role of '.ucwords($matchplay->name).' is not defined.';
                           // =launchmatch',$matchkey)->withErrors('; // return Redirect()->action('MatchesController@
                           //  // return Redirect::back()->withErrors('You cannot launch this match because the role of '.ucwords($matchplay->name).' is not defined.');;

                        }

                    }

                }
                if($bowlers1<3){

                    // $criteria=0;

                    $errorMessag ='Minimum 3 bowlers are required in team1 to launch this match'; // return Redirect::back()->withErrors(
                    echo 1;

                }

                else if($bowlers2<3){
                    echo 2;
                    // $criteria=0;

                    $errorMessag ='Minimum 3 bowlers are required in team2 to launch this match'; // return Redirect::back()->withErrors(

                }

                else if($batsman1<3){
                    echo 3;
                    // $criteria=0;

                    $errorMessag ='Minimum 3 batman are required in team1 to launch this match'; // return Redirect::back()->withErrors(

                }

                else if($batsman2<3){
                    echo 5;
                    // $criteria=0;

                    $errorMessag ='Minimum 3 batman are required in team2 to launch this match'; // return Redirect::back()->withErrors(

                }

                else if($wk1<1){
                    echo 4;
                    $criteria=0;

                    $errorMessag ='Minimum 1 wicketkeeper is required in team1 to launch this match'; // return Redirect::back()->withErrors(

                }

                else if($wk2<1){
                    echo 6;
                    $criteria=0;

                    $errorMessag ='Minimum 1 wicketkeeper is required in team2 to launch this match'; // return Redirect::back()->withErrors(

                }

                else if($allrounder1<1){
                    echo 7;
                    // $criteria=0;

                    $errorMessag ='Minimum 1 all rounder are required in team1 to launch this match'; // return Redirect::back()->withErrors(

                }

                else if($allrounder2<1){
                    echo 8;
                    // $criteria=0;

                    $errorMessag ='Minimum 1 all rounder are required in team2 to launch this match'; // return Redirect::back()->withErrors(

                }

            }
            // echo $criteria; exit;
            if($criteria==1) {
                // dd('working');
                return redirect()->route('selectleaguesforlaunch',['matchkey'=>$matchkey,'sport_type'=>$sport_type]);
                // return redirect()->action('Admin\MatchesController@selectleaguesforlaunch',[$matchkey,$sport_type]);
            
            }
            Session::flash('message', $errorMessag);
              //
            Session::flash('alert-class', 'alert-danger');

            return Redirect::back();

        }
        else{

         return redirect()->action('MatchesController@matchmapping')->withErrors('Invalid match Provided');

      }
    }
    public function selectleaguesforlaunch($matchkey,$sport_type = 1){
        $allchallengecategory = DB::table('challenges_category')->where('status','1')->get();
        return view("admin.front.match.selectleaguesforlaunch",compact('allchallengecategory' , 'matchkey' , 'sport_type'));
    }
    public function getMatchesApi(){
            $sportsType = 'CRICKET';
            $matchlist = CricketApi::getMatches();
            // print_r($matchlist); 
            if($matchlist != 'Error'){
            foreach ($matchlist as $key => $value) {
                 //Assign Variables
                 $match_id = $matchkey = $value->match_id;
                 $name = $value->title;
                 $short_name = $value->teama->short_name.' VS '.$value->teamb->short_name;
                 $season = $value->competition->title;
                 $comp_id = $value->competition->cid;

                 $title = $value->title;
                 $format = $value->format;
                 if($format==1 || $format==4 || $format==5 || $format==7 || $format==9) {
                     $format = 'one-day';
                 }
                 else if($format==3 || $format==6 || $format==8 || $format==10) {
                     $format = 't20';
                 }
                 else if($format==2) {
                     $format = 'test';
                 }
                 else {
                     $format = 'other';
                 }

                 //Get Teams
                 $team1key = $value->teama->team_id;
                 $team2key = $value->teamb->team_id;
                 //Get Team1

                 $team1_detail = Team::where('team_key', $team1key)->where('sport_type',1)->first();
                 if(empty($team1_detail)) {
                     $team1 = array();
                     $team1['team'] = $value->teama->name;
                     $team1['logo'] = '';
                     $team1['team_key'] = $team1key;
                     $team1['sport_type'] = 1;
                     $team1['short_name'] = $value->teama->short_name;
                     $team1['color'] = '';
                     $team1['created_at'] = date('Y-m-d H:i:s');
                     $team1id = Team::insertGetId($team1);
                     $team1display = $value->teama->short_name;
                 } else {
                     $team1id = $team1_detail->id;
                     $team1display = $team1_detail->short_name;
                 }
                 //Get Team2
                 $team2_detail = Team::where('team_key', $team2key)->where('sport_type',1)->first();
                 if(empty($team2_detail)) {
                     $team2 = array();
                     $team2['team'] = $value->teamb->name;
                     $team2['logo'] = '';
                     $team2['team_key'] = $team2key;
                     $team2['sport_type'] = 1;
                     $team2['short_name'] = $value->teamb->short_name;
                     $team2['color'] = '';
                     $team2['created_at'] = date('Y-m-d H:i:s');
                     $team2id = Team::insertGetId($team2);
                     $team2display = $value->teamb->short_name;
                 } else {
                     $team2id = $team2_detail->id;
                     $team2display = $team2_detail->short_name;
                 }
                 $series = 0;
                 $start_date = date('Y-m-d H:i:s', strtotime('+330 minutes', strtotime($value->date_start)));
                 $status = 'notstarted';
                 $launch_status = 'pending';
                 $final_status = 'pending';
                 $final_status = 'pending';
                 $created_at = date('Y-m-d H:i:s');
                 $match_detail = Listmatch::where('matchkey', $match_id)->where('sport_type',1)->first();

                 if(empty($match_detail)) {
                     $match_data = array();
                     $match_data['name'] = $name;
                     $match_data['sport_type'] = 1;
                     $match_data['short_name'] = $short_name;
                     $match_data['season'] = $season;
                     $match_data['title'] = $title;
                     $match_data['format'] = $format;
                     $match_data['team1'] = $team1id;
                     $match_data['team2'] = $team2id;
                     $match_data['team1display'] = $team1display;
                     $match_data['team2display'] = $team2display;
                     $match_data['matchkey'] = $matchkey;
                     $match_data['series'] = 0;
                     $match_data['start_date'] = $start_date;
                     $match_data['status'] = $status;
                     $match_data['launch_status'] = $launch_status;
                     $match_data['final_status'] = $final_status;
                     $match_data['competition_id'] = $comp_id;
                     $match_data['created_at'] = $created_at;

                     Listmatch::insert($match_data);
                 } elseif ($match_detail->launch_status=='pending') {

                     $match_data['name'] = $name;
                     $match_data['short_name'] = $short_name;
                     $match_data['sport_type'] = 1;
                     $match_data['season'] = $season;
                     $match_data['title'] = $title;
                     $match_data['format'] = $format;
                     $match_data['team1'] = $team1id;
                     $match_data['team2'] = $team2id;
                     $match_data['team1display'] = $team1display;
                     $match_data['team2display'] = $team2display;
                     $match_data['matchkey'] = $matchkey;
                     $match_data['series'] = $match_detail->series;
                     $match_data['start_date'] = $start_date;
                     $match_data['status'] = $match_detail->status;
                     $match_data['launch_status'] = $match_detail->launch_status;
                     $match_data['final_status'] = $match_detail->final_status ;
                     $match_data['competition_id'] = $comp_id;
                     $match_data['created_at'] = $created_at;

                     Listmatch::where('matchkey',$match_id)->where('sport_type',1)->update($match_data);

                 }
             }
             return redirect()->back()->with(['status' => 3,'message' => 'All Data Import Form Api Successfully!']);
         }else
         return redirect()->back()->with(['status' => 2,'message' => 'Issue in update']);
  
}        

}
