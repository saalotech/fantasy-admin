<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
    use DB;
    use Session;
    use bcrypt;
    use Config;
    use Redirect;
    use Helpers;
    use File;
    use Auth;
    use Hash;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Support\Facades\Input;
    use App\Http\Controllers\CricketapiController;

class PlayingController extends Controller
{
        
        public function updateplaying11(Request $request){
            $currentdate = date('Y-m-d');
           $listmatch = DB::table('listmatches')
           ->where('start_date','>',$currentdate)
           ->where('launch_status','launched')->select('start_date','short_name','matchkey')->get();  
           if(!empty($_GET['matchkey'])){
                $teamdata = DB::table('listmatches')->where('matchkey',$_GET['matchkey'])->where('start_date','>',$currentdate)->where('launch_status','launched')->select('team1','team2')->first();
                return view('admin.matches.updateplaying11',compact('listmatch','teamdata'));
            }
            return view('admin.matches.updateplaying11',compact('listmatch'));
        }
        
        public function match_player1($mkey,$team1){
            $m = $mkey;
            $t = $team1;
            $findmatchdetails = DB::table('listmatches')->where('matchkey',$m)->first();

            $findplayer1details = DB::table('matchplayers')->where('matchplayers.matchkey',$findmatchdetails->matchkey)->where('players.team',$findmatchdetails->team1)->join('players','players.id','=','matchplayers.playerid')->orderBy('matchplayers.vplaying','desc')->select('matchplayers.*')->get();
            $listmatchdata = DB::table('listmatches')->where('status','completed')->where( function ($rr) use ($team1) { $rr->where('team1',$team1)->orWhere('team2',$team1); })->orderBy('id','desc')->select('id','matchkey')->first();
            
            $findplayer1details1 = DB::table('matchplayers')->where('playingstatus',1)->where('matchplayers.matchkey',$findmatchdetails->matchkey)->where('players.team',$findmatchdetails->team1)->join('players','players.id','=','matchplayers.playerid')->select('matchplayers.playingstatus','matchplayers.playerid')->get();
            // echo"<pre>"; print_r($findplayer1details1); die;
            $chh = DB::table('matchplayers')->where('vplaying',1)->where('matchkey',$m)->first();
            if(empty($chh)){
                if(!empty($findplayer1details1)){
                    foreach($findplayer1details1 as $vb){
                        $vplayupdate['vplaying'] = 1;
                        DB::table('matchplayers')->where('matchkey',$m)->where('playerid',$vb->playerid)->update($vplayupdate);
                    }
                }
            }
            $i=1;$JsonFinal=array();
        if(!empty($findplayer1details))
        {
            foreach ($findplayer1details as $value)
            {
                $delete =  route('matches.deleteplayer',[base64_encode(serialize($value->playerid)),base64_encode(serialize($value->matchkey))]);
                $edit = route('matches.playerroles',$value->id);
                $role =ucwords($value->role);

                $batman =0;
                $a=0;
                $bowler=0;
                $allrounder=0;
                $keeper=0;
                $c="";
                $b="";

                if($value->role=='batsman'){
                $batman= 'selected';
                }

                if($value->credit==""){
                    $a = 0;
                }else{
                    $a = $value->credit;
                 }

                 if($value->role=='bowler'){
                    $bowler= 'selected'; 
                 }

                 if($value->role=='allrounder'){
                  $allrounder= 'selected'; 
                }

                if($value->role=='keeper'){
                $keeper= 'selected'; 
                }
                $assplay= ($value->vplaying == 1) ? 'checked' : 'unchecked';
                   $b = '<input type="checkbox" style="height: 25px; width: 25px;" class="ch1" name="playing[]" '.$assplay.' value="'.$value->playerid.'">';
                $data=array(
                     $i,
                     $value->name,
                     '<a data-toggle="modal" data-target="#player1modal'.$i.'" style="text-decoration:underline;cursor:pointer">'.$role.'</a>'.$c,
                     '<a data-toggle="modal" data-target="#player1modal'.$i.'"  style="text-decoration:underline;cursor:pointer">'.$a.'</a>'.$c,
                     $b,
                ); 

                $i++;
                $JsonFinal[]=$data;
            }
        }
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

            public function match_player2($mkey,$team2){
            $m = $mkey;
            $t = $team2;
            $findmatchdetails = DB::table('listmatches')->where('matchkey',$m)->first();

            $findplayer2details = DB::table('matchplayers')->where('matchplayers.matchkey',$findmatchdetails->matchkey)->where('players.team',$findmatchdetails->team2)->join('players','players.id','=','matchplayers.playerid')->orderBy('matchplayers.vplaying','desc')->select('matchplayers.*')->get();
            $listmatchdata = DB::table('listmatches')->where('status','completed')->where( function ($rr) use ($team2) { $rr->where('team1',$team2)->orWhere('team2',$team2); })->orderBy('id','desc')->select('id','matchkey')->first();
            
            $findplayer1details1 = DB::table('matchplayers')->where('playingstatus',1)->where('matchplayers.matchkey',$findmatchdetails->matchkey)->where('players.team',$findmatchdetails->team2)->join('players','players.id','=','matchplayers.playerid')->select('matchplayers.playingstatus','matchplayers.playerid')->get();
            // 
            $chh = DB::table('matchplayers')->where('vplaying',1)->where('matchkey',$m)->count();
            
            if($chh != 22){
                // echo"<pre>"; print_r($chh); die;
                if(!empty($findplayer1details1)){
                    foreach($findplayer1details1 as $vb){
                        $vplayupdate['vplaying'] = 1;
                        DB::table('matchplayers')->where('matchkey',$m)->where('playerid',$vb->playerid)->update($vplayupdate);
                    }
                }
            }
            $i=1;$JsonFinal=array();
        if(!empty($findplayer2details))
        {
            foreach ($findplayer2details as $value)
            {
                $delete =  route('matches.deleteplayer',[base64_encode(serialize($value->playerid)),base64_encode(serialize($value->matchkey))]);
                $edit = route('matches.playerroles',$value->id);
                $role =ucwords($value->role);

                $batman =0;
                $a=0;
                $bowler=0;
                $allrounder=0;
                $keeper=0;
                $c="";
                $b="";

                if($value->role=='batsman'){
                $batman= 'selected';
                }

                if($value->credit==""){
                    $a = 0;
                }else{
                    $a = $value->credit;
                 }

                 if($value->role=='bowler'){
                    $bowler= 'selected'; 
                 }

                 if($value->role=='allrounder'){
                  $allrounder= 'selected'; 
                }

                if($value->role=='keeper'){
                $keeper= 'selected'; 
                }
                $assplay= ($value->vplaying == 1) ? 'checked' : 'unchecked';

                 $b = '<input type="checkbox" style="height: 25px; width: 25px;" class="ch2" name="playing1[]" '.$assplay.' value="'.$value->playerid.'">';
                 
                $data=array(
                     $i,
                     $value->name,
                     '<a data-toggle="modal" data-target="#player2modal'.$i.'" style="text-decoration:underline;cursor:pointer">'.$role.'</a>'.$c,
                     '<a data-toggle="modal" data-target="#player2modal'.$i.'"  style="text-decoration:underline;cursor:pointer">'.$a.'</a>'.$c,
                     $b,
                ); 

                $i++;
                $JsonFinal[]=$data;
            } 
        }
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    
    public function upp1($mkey,$team1,Request $request){
        $input = $request->all();
        $findmatchdetails = DB::table('listmatches')->where('matchkey',$mkey)->first();
            
            $uu1['vplaying'] = 0;
            $findplayer1details = DB::table('matchplayers')->where('matchplayers.matchkey',$findmatchdetails->matchkey)->where('players.team',$findmatchdetails->team1)->join('players','players.id','=','matchplayers.playerid')->select('matchplayers.*')->update($uu1);
            if(isset($input['playing']) && !empty($input['playing'])){
                if(count($input['playing']) > 11){
                    return redirect()->back()->with('danger','Playing 11 not greater than 11.');
                }
                foreach($input['playing'] as $val){
                    $uu['vplaying'] = 1;
                    DB::table('matchplayers')->where('playerid',$val)->where('matchkey',$mkey)->update($uu);
                }
            }
            return redirect()->back()->with('success','Successfully Updated');
    }

    public function upp2($mkey,$team2,Request $request){
        $input = $request->all();
        
       // echo"<pre>"; print_r($input); die;
        $findmatchdetails = DB::table('listmatches')->where('matchkey',$mkey)->first();
    //  if(!empty($input['playing1'])){
            $uu1['vplaying'] = 0;
            $findplayer1details = DB::table('matchplayers')->where('matchplayers.matchkey',$findmatchdetails->matchkey)->where('players.team',$findmatchdetails->team2)->join('players','players.id','=','matchplayers.playerid')->select('matchplayers.*')->update($uu1);
            if(isset($input['playing1']) && !empty($input['playing1'])){
                if(count($input['playing1']) > 11){
                    return redirect()->back()->with('danger','Playing 11 not greater than 11.');
                }
                foreach($input['playing1'] as $val){
                    $uu['vplaying'] = 1;
                    DB::table('matchplayers')->where('playerid',$val)->where('matchkey',$mkey)->update($uu);
                }
            }
            return redirect()->back()->with('success','Successfully Updated');
       // }else{
       //    return redirect()->back()->with('danger','Select Playing 11');
       // }
    }
    
    public function launchplaying($matchkey){
        $allplayers = DB::table('matchplayers')->where('matchkey',$matchkey)->select('id' ,'vplaying','playerid')->get();
        if(!empty($allplayers)){
            foreach($allplayers as $play){
                $dddjdh['playingstatus'] =$play->vplaying;
                DB::table('matchplayers')->where('id',$play->id)->update($dddjdh);
                $listmatch['playingstatus'] = 1;
                DB::table('listmatches')->where('matchkey',$matchkey)->update($listmatch);
            }
          //return redirect()->back()->with('success','Successfully launched');
            $newmatchkey = '';
            $newmatchkey = $matchkey."_2";
            $allplayers1 = '';
            $allplayers1 = DB::table('matchplayers')->where('matchkey',$newmatchkey)->select('id' ,'vplaying','playerid')->get();
            if(!empty($allplayers1)){
                foreach($allplayers1 as $play1){
                    $allplayers12 = DB::table('matchplayers')->where('matchkey',$matchkey)->where('playerid',$play1->playerid)->select('playingstatus')->first();
                    if(!empty($allplayers12)){
                    $dddjdh['playingstatus'] =$allplayers12->playingstatus;
                    DB::table('matchplayers')->where('id',$play1->id)->update($dddjdh);
                    $listmatch['playingstatus'] = 1;
                    DB::table('listmatches')->where('matchkey',$newmatchkey)->update($listmatch);
                    }
                }
            }
            return redirect()->back()->with('success','Successfully launched');
        }
    }
    public function unlaunchplaying($matchkey){
        $allplayers = DB::table('matchplayers')->where('matchkey',$matchkey)->select('id' ,'vplaying','playerid')->get();
        if(!empty($allplayers)){
            foreach($allplayers as $play){
                $dddjdh['playingstatus'] = -1;
                DB::table('matchplayers')->where('id',$play->id)->update($dddjdh);
                $listmatch['playingstatus'] = -1;
                DB::table('listmatches')->where('matchkey',$matchkey)->update($listmatch);
            }
            return redirect()->back()->with('success','Successfully Unlaunched');
        }
    }

    public function refreshPlaying($matchkey){
        $match = DB::table('listmatches')->where('matchkey',$matchkey)->first();
       // $preMatches = DB::table('listmatches')->where('season',$match->season)->where('format',$match->format)->where('series',$match->series)->first();
        $previousTeam1 = DB::table('listmatches')->where('matchkey', '<', $match->matchkey)->where( function($query) use ($match) { $query->where('team1',$match->team1)->orWhere('team2',$match->team1); })->where('season',$match->season)->where('format',$match->format)->where('series',$match->series)->where('launch_status',"launched")->max('matchkey');
        $previousTeam2 = DB::table('listmatches')->where('matchkey', '<', $match->matchkey)->where( function($query) use ($match) { $query->where('team1',$match->team2)->orWhere('team2',$match->team2); })->where('season',$match->season)->where('format',$match->format)->where('series',$match->series)->where('launch_status',"launched")->max('matchkey');
        
        if($previousTeam1){
            $playerTeam1 = DB::table('matchplayers')->where('matchkey',$previousTeam1)->select('playerid','playingstatus','vplaying')->get();
            if($playerTeam1){
                foreach($playerTeam1 as $playingTeam1){
                   // DB::table('matchplayers')->where('matchkey',$matchkey)->where('playerid',$playingTeam1->playerid)->update(['playingstatus' => -1]);
                    DB::table('matchplayers')->where('matchkey',$matchkey)->where('playerid',$playingTeam1->playerid)->update(['playingstatus' => $playingTeam1->playingstatus,'vplaying' => $playingTeam1->vplaying]);
                }
            }
        }
        if($previousTeam2){
            $playerTeam2 = DB::table('matchplayers')->where('matchkey',$previousTeam2)->select('playerid','playingstatus','vplaying')->get();
            if($playerTeam2){
                foreach($playerTeam2 as $playingTeam2){
                   // DB::table('matchplayers')->where('matchkey',$matchkey)->where('playerid',$playingTeam1->playerid)->update(['playingstatus' => -1]);
                    DB::table('matchplayers')->where('matchkey',$matchkey)->where('playerid',$playingTeam2->playerid)->update(['playingstatus' => $playingTeam2->playingstatus,'vplaying' => $playingTeam2->vplaying]);
                }
            }
        }
        return redirect()->back()->with('success','Successfully Refresh');
    }
    


    
        
}