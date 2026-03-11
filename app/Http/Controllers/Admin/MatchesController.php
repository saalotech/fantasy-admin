<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
    use DB;
    use Session;
    use bcrypt;
    use Config;
    use Redirect;
    use App\Helpers\Helpers;
    use File;
    use Auth;
    use Hash;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Support\Facades\Input;
    use App\Http\Controllers\CricketapiController;
    use Log;
    use Illuminate\Database\Query\Builder;
    use App\UserBalance;
    use App\Models\User;
    use App\Paymentprocess;
    use App\Jobs\ConProfitjob;
    use Storage;
    use App\Jobs\Getscoresupdates;
    use App\Leaugestransactions;
    use App\Userprofilestat;
    use Aws\S3\S3Client;
    use League\Flysystem\AwsS3v3\AwsS3V3Adapter;
    use League\Flysystem\Filesystem;

class MatchesController extends Controller
{
   public function updateallplayerdetailss(){
            Helpers::sendnotification('abcd','abcd','',6);
            // $findallplayers = DB::table('players')->get();
            // if(!empty($findallplayers)){u
                // foreach($findallplayers as $fplayer){
                    // $findexist = DB::table('playerdetails')->where('player_key',$fplayer->player_key)->first();
                    // if(empty($findexist)){
                        // $findplayerdata['fullname'] = $fplayer->player_name;
                        // $findplayerdata['player_key'] = $fplayer->player_key;
                        // DB::table('playerdetails');
                        // DB::table('playerdetails')->insert($findplayerdata);
                    // }
                // }
            // }
        }
        public function updateallteamnames(){
            $findallteams = DB::table('teams')->get();
            if(!empty($findallteams)){
                foreach($findallteams as $team){
                    $data=array();
                    $data['short_name'] = $team->team_key;
                    DB::table('teams');
                    DB::table('teams')->where('id',$team->id)->update($data);
                }
            }
        }
        public function updatesquadstatus(Request $request){
            date_default_timezone_set('Asia/Kolkata');
            $mkey = $request->matchkey;
            $allmatches = DB::table('listmatches')->where('matchkey',$mkey)->where('matchkey', 'not like', "_2%")->get();
            if(!empty($allmatches)){
                foreach($allmatches as $mm){
                    $findsquaddetials = CricketapiController::getmatchdetails($mm->matchkey);
                    if(empty($findsquaddetials['data'])){
                        $findsquaddetials= CricketapiController::GetLocalMatchdetails($mm->matchkey);
                    }
                    if(!empty($findsquaddetials)){
                        $matchadata['squadstatus'] = 'no';
                        $squadteam1players = array();$squadteam2players=array();
                        if(isset($findsquaddetials['data']['card']['teams']['a']['match']['players'])){ 
                            $squadteam1players = $findsquaddetials['data']['card']['teams']['a']['match']['players'];
                        }
                        if(isset($findsquaddetials['data']['card']['teams']['b']['match']['players'])){ 
                            $squadteam2players = $findsquaddetials['data']['card']['teams']['b']['match']['players'];
                        }
                        if((!empty($squadteam1players)) && (!empty($squadteam2players))){
                            $matchadata['squadstatus'] = 'yes';
                        }
                        $matchdate = date('Y-m-d h:i:s',strtotime($findsquaddetials['data']['card']['start_date']['iso']));
                        //$cuurectdate = Carbon::parse($matchdate )->addHours(5)->addMinutes(30); 
                        //$matchadata['start_date'] = $cuurectdate;
                        $matchadata['status'] = $request->status;
                        DB::table('listmatches')->where('id',$mm->id)->update($matchadata);
                    }
                }
                //die;
                Session::flash('message', 'Match status successfully!');
                Session::flash('alert-class', 'alert-success');
                return Redirect::back();
            }
        }
        //
        public function insertManually(Request $request){
            if ($request->isMethod('post')){
                $matchkey = $request->matchkey;
                if($matchkey!=""){
                    $data['final_status']=$matchkey;
                    DB::table('listmatches')->where('matchkey',$matchkey)->update($data);
                }
                Session::flash('message', 'Match status successfully!');
                Session::flash('alert-class', 'alert-success');
                return Redirect::back();
            }
        }

    
    //      public function importdatafromapi(){ 
    //          $getdayslist = CricketapiController::getscedulematches();
    //          // echo "<pre>";
    //          // print_r($getdayslist);
    //          // die;
    //          //  $getdayslist = CricketapiController::seasonmatches('c.season.ecs.4164d');
    //          // ** Start -- Code for Virtual match schedule import
    //          //   $getdayslist = CricketapiController::seasonmatches('iccrzt20_2020_vg');
    //               if($getdayslist){
    //                  ManualMatchController::listmatch($getdayslist);
    //              }
    //              // ** End -- Code for virtual match schedule improt. comment this code to import other matches
                
    //              // $getdayslist = CricketapiController::recentseasons();
    //         // echo "<pre>"; print_r($getdayslist); die;
    //          date_default_timezone_set('Asia/Kolkata'); 
    // //           $getdayslist = CricketapiController::recentmatches();
    //             if(!empty($getdayslist)){
    //              foreach($getdayslist  as $daylist){
    //                  if(isset($daylist['matches'])){
    //                      $getlist = $daylist['matches'];
    //                      // $getli = $daylist;
    //                      if(!empty($getlist)){
    //                          foreach($getlist as $getli){
    //                              $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
    //                              $matchadata=array();
    //                              //////NEW CODE
    //                              $findmatchexist = DB::table('listmatches')->where('matchkey',$getli['key'])->where('launch_status','launched')->first();
                                    
    //                              if(empty($findmatchexist)){
    //                                  //find squad details//
    //                               $findsquaddetials = CricketapiController::getmatchdetails($getli['key']);
                                        
    //                               if(!empty($findsquaddetials)){
    //                                      $squadteam1players = array();$squadteam2players=array();
    //                                      if(isset($findsquaddetials['data']['card']['teams']['a']['match']['players'])){ 
    //                                          $squadteam1players = $findsquaddetials['data']['card']['teams']['a']['match']['players'];
    //                                      }
    //                                      if(isset($findsquaddetials['data']['card']['teams']['b']['match']['players'])){ 
    //                                          $squadteam2players = $findsquaddetials['data']['card']['teams']['b']['match']['players'];
    //                                      }
    //                                      if((!empty($squadteam1players)) && (!empty($squadteam2players))){
    //                                          $matchadata['squadstatus'] = 'yes';
    //                                      }
    //                                  }
    //                                  // team details update// 
    //                                  $team1key = $getli['teams']['a']['key'];
    //                                  $team2key = $getli['teams']['b']['key'];
    //                                  // insert team 1//
    //                                  if(($team1key != '') && ($team2key != '')){
    //                                  $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
    //                                  if(empty($findteam1)){
    //                                      $data['team_key'] = $team1key;
    //                                      $data['team'] = $getli['teams']['a']['name'];
    //                                      $data['short_name'] = $team1key;
    //                                      $team1id = DB::table('teams')->insertGetId($data);
                                            
    //                                  }else{
    //                                      $team1id = $findteam1->id;
    //                                  }
    //                                  // insert team 2//
    //                                  $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
    //                                  if(empty($findteam2)){
    //                                      $data1['team_key'] = $team2key;
    //                                      $data1['team'] = $getli['teams']['b']['name'];
    //                                      $data1['short_name'] = $team2key;
    //                                      $team2id = DB::table('teams')->insertGetId($data1);
    //                                  }
    //                                  else{
    //                                      $team2id = $findteam2->id;
    //                                  }
    //                                  // insert match data//
    //                                  $matchadata['status'] = $getli['status'];
    //                                  $matchadata['name'] = $getli['name'];
    //                                  $matchadata['matchtype'] = 'cricket';
    //                                  $matchadata['short_name'] = $getli['short_name'];
    //                                  $matchadata['season'] = $getli['season']['name'];
    //                                  $matchadata['title'] = $getli['title'];
    //                                  $matchadata['format'] = $getli['format'];
    //                                  $matchadata['team1'] = $team1id;    
    //                                  $matchadata['team2'] = $team2id;      
    //                                  $matchadata['team1display'] = $getli['teams']['a']['key'];
    //                                  $matchadata['team2display'] = $getli['teams']['b']['key'];
    //                                  $matchadata['matchkey'] = $getli['key'];
    //                                  $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
    //                                  $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30); 
    //                                  $matchadata['start_date'] = $matchdate;
    //                                  $findmatchexist1 = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
    //                                  //dd($matchadata);
    //                                  if(empty($findmatchexist1)){  
    //                                      DB::table('listmatches')->insert($matchadata); 
    //                                  }else{
    //                                      $matchdata = array();
    //                                      $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
    //                                      $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30); 
    //                                      $matchadata['start_date'] = $matchdate;
    //                                      DB::table('listmatches')->where('matchkey',$getli['key'])->where('launch_status','launched')->update($matchadata);
    //                                  }
    //                              }
    //                              }
                            
    //                          }
    //                      }
    //              } else{
    //                  foreach($getdayslist as $daylist){
    //                      if(isset($daylist['matches'])){
    //                          $getlist = $daylist['matches'];
    //                         // $getli = $daylist;
    //                      }
    //                      if(!empty($getlist)){
    //                          foreach($getlist as $getli){
    //                              $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
    //                              $matchadata=array();
    //                              $findmatchexist = DB::table('listmatches')->where('matchkey',$getli['key'])->where('launch_status','launched')->first();
    //                              if(empty($findmatchexist)){
    //                                  //find squad details//
    //                                  $findsquaddetials = CricketapiController::getmatchdetails($getli['key']);
    //                                  if(!empty($findsquaddetials)){
    //                                      $squadteam1players = array();$squadteam2players=array();
    //                                      if(isset($findsquaddetials['data']['card']['teams']['a']['match']['players'])){ 
    //                                          $squadteam1players = $findsquaddetials['data']['card']['teams']['a']['match']['players'];
    //                                      }
    //                                      if(isset($findsquaddetials['data']['card']['teams']['b']['match']['players'])){ 
    //                                          $squadteam2players = $findsquaddetials['data']['card']['teams']['b']['match']['players'];
    //                                      }
    //                                      if((!empty($squadteam1players)) && (!empty($squadteam2players))){
    //                                          $matchadata['squadstatus'] = 'yes';
    //                                      }
    //                                  }
    //                                  // team details update//
    //                                  $team1key = $getli['teams']['a']['key'];
    //                                  $team2key = $getli['teams']['b']['key'];
    //                                  // insert team 1//
    //                                  $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
    //                                  if(empty($findteam1)){
    //                                      $data['team_key'] = $team1key;
    //                                      $data['team'] = $getli['teams']['a']['name'];
    //                                      $data['short_name'] = $team1key;
    //                                      $team1id = DB::table('teams')->insertGetId($data);
    //                                  }else{
    //                                      $team1id = $findteam1->id;
    //                                  }
    //                                  // insert team 2//
    //                                  $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
    //                                  if(empty($findteam2)){
    //                                      $data1['team_key'] = $team2key;
    //                                      $data1['team'] = $getli['teams']['b']['name'];
    //                                      $data1['short_name'] = $team2key;
    //                                      $team2id = DB::table('teams')->insertGetId($data1);
    //                                  }
    //                                  else{
    //                                      $team2id = $findteam2->id;
    //                                  }
    //                                  // insert match data//
    //                                  $matchadata['status'] = $getli['status'];
    //                                  $matchadata['name'] = $getli['name'];
    //                                  $matchadata['matchtype'] = 'cricket';
    //                                  $matchadata['short_name'] = $getli['short_name'];
    //                                  $matchadata['season'] = $getli['season']['name'];
    //                                  $matchadata['title'] = $getli['title'];
    //                                  $matchadata['format'] = $getli['format'];
    //                                  $matchadata['team1'] = $team1id;
    //                                  $matchadata['team2'] = $team2id;
    //                                  $matchadata['team1display'] = $getli['teams']['a']['key'];
    //                                  $matchadata['team2display'] = $getli['teams']['b']['key'];
    //                                  $matchadata['matchkey'] = $getli['key'];
    //                                  $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
    //                                  $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30);
    //                                  $matchadata['start_date'] = $matchdate;
    //                                  $findmatchexist1 = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
    //                                  if(empty($findmatchexist1)){
    //                                      DB::table('listmatches')->insert($matchadata);
    //                                  }else{
    //                                      DB::table('listmatches')->where('matchkey',$getli['key'])->update($matchadata);
    //                                  }
    //                                  $team2key = $getli['teams']['b']['key'];
    //                                  if(($team1key != '') && ($team2key != '')){
    //                                      // insert team 1//
    //                                      $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
    //                                      if(empty($findteam1)){
    //                                          $data['team_key'] = $team1key;
    //                                          $data['team'] = $getli['teams']['a']['name'];
    //                                          $data['short_name'] = $team1key;
    //                                          $team1id = DB::table('teams')->insertGetId($data);
    //                                      }else{
    //                                          $team1id = $findteam1->id;
    //                                      }
    //                                      // insert team 2//
    //                                      $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
    //                                      if(empty($findteam2)){
    //                                          $data1['team_key'] = $team2key;
    //                                          $data1['team'] = $getli['teams']['b']['name'];
    //                                          $data1['short_name'] = $team2key;
    //                                          $team2id = DB::table('teams')->insertGetId($data1);
    //                                      }
    //                                      else{
    //                                          $team2id = $findteam2->id;
    //                                      }
    //                                      // insert match data//
    //                                      $matchadata['status'] = $getli['status'];
    //                                      $matchadata['name'] = $getli['name'];
    //                                      $matchadata['matchtype'] = 'cricket';
    //                                      $matchadata['short_name'] = $getli['short_name'];
    //                                      $matchadata['season'] = $getli['season']['name'];
    //                                      $matchadata['title'] = $getli['title'];
    //                                      $matchadata['format'] = $getli['format'];
    //                                      $matchadata['team1'] = $team1id;
    //                                      $matchadata['team2'] = $team2id;
    //                                      $matchadata['team1display'] = $getli['teams']['a']['key'];
    //                                      $matchadata['team2display'] = $getli['teams']['b']['key'];
    //                                      $matchadata['matchkey'] = $getli['key'];
    //                                      $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
    //                                      $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30); 
    //                                      $matchadata['start_date'] = $matchdate;
    //                                      $findmatchexist1 = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
    //                                      if(empty($findmatchexist1)){
    //                                          DB::table('listmatches')->insert($matchadata);
    //                                      }else{
    //                                          DB::table('listmatches')->where('matchkey',$getli['key'])->update($matchadata);
    //                                      }
    //                                  }
    //                              } 
    //                          } 
    //                      }
                    
    //                  }  
    //              }
    //              }
    //          }
                
    //          $this->GetLocalseason();
    //          return redirect()->action('MatchesController@matchmapping');
            
    //      }


    public function importdatafromapi(){
        $getdayslist = CricketapiController::getscedulematches();
        
        date_default_timezone_set('Asia/Kolkata');
        // $getdayslist = CricketapiController::recentmatches();
        if(!empty($getdayslist)){
            foreach($getdayslist as $daylist){
                if(isset($daylist['matches'])){
                    $getlist = $daylist['matches'];
                    // $getli = $daylist;
                    if(!empty($getlist)){
                        foreach($getlist as $getli){
                            $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                            $matchadata=array();
                            //////NEW CODE
                            $findmatchexist = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
                                if(empty($findmatchexist) && empty($findmatchexist2)){
                                    //find squad details//
                                    $findsquaddetials = CricketapiController::getmatchdetails($getli['key']);
                                    if(!empty($findsquaddetials)){
                                        $squadteam1players = array();$squadteam2players=array();
                                        if(isset($findsquaddetials['data']['card']['teams']['a']['match']['players'])){
                                            $squadteam1players = $findsquaddetials['data']['card']['teams']['a']['match']['players'];
                                        }
                                        if(isset($findsquaddetials['data']['card']['teams']['b']['match']['players'])){
                                            $squadteam2players = $findsquaddetials['data']['card']['teams']['b']['match']['players'];
                                        }
                                        if((!empty($squadteam1players)) && (!empty($squadteam2players))){
                                            $matchadata['squadstatus'] = 'yes';
                                        }
                                    }
                                    // team details update//
                                    $team1key = $getli['teams']['a']['key'];
                                    $team2key = $getli['teams']['b']['key'];
                                    // insert team 1//
                                    if(($team1key != '') && ($team2key != '')){
                                        $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                                        if(empty($findteam1)){
                                        $data['team_key'] = $team1key;
                                        $data['team'] = $getli['teams']['a']['name'];
                                        $data['short_name'] = $team1key;
                                        $team1id = DB::table('teams')->insertGetId($data);

                                        }else{
                                            $team1id = $findteam1->id;
                                        }
                                        // insert team 2//
                                        $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                        if(empty($findteam2)){
                                            $data1['team_key'] = $team2key;
                                            $data1['team'] = $getli['teams']['b']['name'];
                                            $data1['short_name'] = $team2key;
                                            $team2id = DB::table('teams')->insertGetId($data1);
                                        }
                                        else{
                                            $team2id = $findteam2->id;
                                        }
                                        // insert match data//
                                        $matchadata['status'] = $getli['status'];
                                        $matchadata['name'] = $getli['name'];
                                        $matchadata['matchtype'] = 'cricket';
                                        $matchadata['short_name'] = $getli['short_name'];
                                        $matchadata['season'] = $getli['season']['name'];
                                        $matchadata['title'] = $getli['title'];
                                        $matchadata['format'] = $getli['format'];
                                        $matchadata['team1'] = $team1id;
                                        $matchadata['team2'] = $team2id;
                                        $matchadata['team1display'] = $getli['teams']['a']['key'];
                                        $matchadata['team2display'] = $getli['teams']['b']['key'];
                                        $matchadata['matchkey'] = $getli['key'];
                                        $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                        $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30);
                                        $matchadata['start_date'] = $matchdate;
                                        $findmatchexist1 = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
                                        if(empty($findmatchexist1)){
                                            DB::table('listmatches')->insert($matchadata);

                                        }else{
                                            $matchdata = array();
                                            $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                            $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30);
                                            // $matchadata['start_date'] = $matchdate;
                                            DB::table('listmatches')->where('matchkey',$getli['key'])->where('launch_status','launched')->update($matchadata);
                                        }
                                    }
                                }

                                }
                            }
                    } else{
                        foreach($getdayslist as $daylist){
                            if(isset($daylist['matches'])){
                                $getlist = $daylist['matches'];
                            // $getli = $daylist;
                            }
                            if(!empty($getlist)){
                                foreach($getlist as $getli){
                                    $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                    $matchadata=array();
                                    $findmatchexist = DB::table('listmatches')->where('matchkey',$getli['key'])->where('launch_status','launched')->first();
                                    if(empty($findmatchexist)){
                                        //find squad details//
                                        $findsquaddetials = CricketapiController::getmatchdetails($getli['key']);
                                        if(!empty($findsquaddetials)){
                                            $squadteam1players = array();$squadteam2players=array();
                                            if(isset($findsquaddetials['data']['card']['teams']['a']['match']['players'])){
                                                $squadteam1players = $findsquaddetials['data']['card']['teams']['a']['match']['players'];
                                            }
                                            if(isset($findsquaddetials['data']['card']['teams']['b']['match']['players'])){
                                                $squadteam2players = $findsquaddetials['data']['card']['teams']['b']['match']['players'];
                                            }
                                            if((!empty($squadteam1players)) && (!empty($squadteam2players))){
                                                $matchadata['squadstatus'] = 'yes';
                                            }
                                        }
                                        // team details update//
                                        $team1key = $getli['teams']['a']['key'];
                                        $team2key = $getli['teams']['b']['key'];
                                        // insert team 1//
                                        $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                                        if(empty($findteam1)){
                                            $data['team_key'] = $team1key;
                                            $data['team'] = $getli['teams']['a']['name'];
                                            $data['short_name'] = $team1key;
                                            $team1id = DB::table('teams')->insertGetId($data);
                                        }else{
                                            $team1id = $findteam1->id;
                                        }
                                        // insert team 2//
                                        $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                        if(empty($findteam2)){
                                            $data1['team_key'] = $team2key;
                                            $data1['team'] = $getli['teams']['b']['name'];
                                            $data1['short_name'] = $team2key;
                                            $team2id = DB::table('teams')->insertGetId($data1);
                                        }
                                        else{
                                            $team2id = $findteam2->id;
                                        }
                                        // insert match data//
                                        $matchadata['status'] = $getli['status'];
                                        $matchadata['name'] = $getli['name'];
                                        $matchadata['matchtype'] = 'cricket';
                                        $matchadata['short_name'] = $getli['short_name'];
                                        $matchadata['season'] = $getli['season']['name'];
                                        $matchadata['title'] = $getli['title'];
                                        $matchadata['format'] = $getli['format'];
                                        $matchadata['team1'] = $team1id;
                                        $matchadata['team2'] = $team2id;
                                        $matchadata['team1display'] = $getli['teams']['a']['key'];
                                        $matchadata['team2display'] = $getli['teams']['b']['key'];
                                        $matchadata['matchkey'] = $getli['key'];
                                        $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                        $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30);

                                        $findmatchexist1 = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
                                        if(empty($findmatchexist1)){
                                            $matchadata['start_date'] = $matchdate;
                                            DB::table('listmatches')->insert($matchadata);
                                        }else{
                                            DB::table('listmatches')->where('matchkey',$getli['key'])->update($matchadata);
                                        }
                                        $team2key = $getli['teams']['b']['key'];
                                        if(($team1key != '') && ($team2key != '')){
                                            // insert team 1//
                                            $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                                            if(empty($findteam1)){
                                                $data['team_key'] = $team1key;
                                                $data['team'] = $getli['teams']['a']['name'];
                                                $data['short_name'] = $team1key;
                                                $team1id = DB::table('teams')->insertGetId($data);
                                            }else{
                                                $team1id = $findteam1->id;
                                            }
                                            // insert team 2//
                                            $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                            if(empty($findteam2)){
                                                $data1['team_key'] = $team2key;
                                                $data1['team'] = $getli['teams']['b']['name'];
                                                $data1['short_name'] = $team2key;
                                                $team2id = DB::table('teams')->insertGetId($data1);
                                            }
                                            else{
                                             $team2id = $findteam2->id;
                                            }
                                            // insert match data//
                                            $matchadata['status'] = $getli['status'];
                                            $matchadata['name'] = $getli['name'];
                                            $matchadata['matchtype'] = 'cricket';
                                            $matchadata['short_name'] = $getli['short_name'];
                                            $matchadata['season'] = $getli['season']['name'];
                                            $matchadata['title'] = $getli['title'];
                                            $matchadata['format'] = $getli['format'];
                                            $matchadata['team1'] = $team1id;
                                            $matchadata['team2'] = $team2id;
                                            $matchadata['team1display'] = $getli['teams']['a']['key'];
                                            $matchadata['team2display'] = $getli['teams']['b']['key'];
                                            $matchadata['matchkey'] = $getli['key'];
                                            $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                            $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30);
                                            
                                            $findmatchexist1 = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
                                            if(empty($findmatchexist1)){
                                                $matchadata['start_date'] = $matchdate;
                                            DB::table('listmatches')->insert($matchadata);
                                            }else{
                                                DB::table('listmatches')->where('matchkey',$getli['key'])->update($matchadata);
                                            }
                                        }
                                    }
                                }
                            }

                        }
                    }
                }
        }

        $this->GetLocalseason();
        return redirect()->route('all.matches.matchmapping');

    } 
                    
                        public function matchmapping(){
                            $locktime = Carbon::now()->addMinutes(30);
                            $currentdate = date('Y-m-d H:i:s');
                            $getcurrentdate = date('Y-m-d H:i:s', strtotime('-30 second',strtotime($currentdate)));
                            $findalllistmatches = DB::table('listmatches')->where('listmatches.start_date','>',$currentdate)->leftjoin('series','listmatches.series','=','series.id')->join('teams as t1','t1.id','=','listmatches.team1')->join('teams as t2','t2.id','=','listmatches.team2')->select('t1.id as team1id','t2.id as team2id','t1.short_name as team1name','t2.short_name as team2name','t1.team_key as team1key','t2.team_key as team2key','t1.logo as team1logo','t2.logo as team2logo','t2.team_key as team2key','listmatches.id as listmatchid','series.name as seriesname','listmatches.*')->where('status','!=','completed')->orderBY('start_date','ASC')->get();
                            return view('matches.matchmapping',compact('findalllistmatches'));
                        }
                    public function importsquad($matchid){
                        // echo $matchid; exit;
                        $check2inning= DB :: table('listmatches')->where('matchkey',$matchid)->where('second_inning',1)->count();

                                if($check2inning>0){
                                    $matchkey_new = substr($matchid, 0, -2);
                                    $getdetails = CricketapiController::getmatchdetails($matchkey_new);
                                    if(empty($getdetails['data'])){
                                        $getdetails= CricketapiController::GetLocalMatchdetails($matchkey_new);
                                    }
                                }else{
                                    $getdetails = CricketapiController::getmatchdetails($matchid);
                                    if(empty($getdetails['data'])){
                                        $getdetails= CricketapiController::GetLocalMatchdetails($matchid);
                                    }
                                }

                            if(!empty($getdetails)){
                                $matchkikey = $getdetails['data']['card']['key'];
                                if(isset($getdetails['data']['card']['teams']['a']['match']['players']) && (isset($getdetails['data']['card']['teams']['b']['match']['players']))){
                                    $team1players = $getdetails['data']['card']['teams']['a']['match']['players'];
                                    $team2players = $getdetails['data']['card']['teams']['b']['match']['players'];
                                    // team details update//
                                    $team1key = $getdetails['data']['card']['teams']['a']['key'];
                                    $team2key = $getdetails['data']['card']['teams']['b']['key'];
                                    // insert team 1//
                                    $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                                    if(empty($findteam1)){
                                        $mpdata['team_key'] = $team1key;
                                        $mpdata['team'] = $getdetails['data']['card']['teams']['a']['name'];
                                        $mpdata['short_name'] = $team1key;
                                        $team1id = DB::table('teams')->insertGetId($mpdata);
                                    }else{
                                        $team1id = $findteam1->id;
                                    }
                                    
                                    // insert team 2//
                                    $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();

                                    if(empty($findteam2)){
                                        $mpdata1['team_key'] = $team2key;
                                        $mpdata1['team'] = $getdetails['data']['card']['teams']['b']['name'];
                                        $mpdata1['short_name'] = $team2key;
                                        $team2id = DB::table('teams')->insertGetId($mpdata1);
                                    }
                                    else{
                                        $team2id = $findteam2->id;
                                    }

                                    if((!empty($team1players)) && (!empty($team2players))){
                                        if(!empty($team1players)){
                                            foreach($team1players as $players1){
                                                $playerkey = $players1;
                                                // insert players details which we get from api//
                                                $teamkey = $getdetails['data']['card']['teams']['a']['key'];
                                                $findmatchexist = DB::table('teams')->where('team_key',$teamkey)->select('id')->first();

                                                if(!empty($findmatchexist)){
                                                    $findp1 = DB::table('playerdetails')->where('player_key',$players1)->first();
                                                    $findplayerexist = DB::table('players')->where('player_key',$players1)->where('team',$findmatchexist->id)->first();
                                                    $p_name = $data['player_name'] = $getdetails['data']['card']['players'][$players1]['fullname'];
                                                    $data['player_key'] = $playerkey;
                                                    $plaerdetailsdata['fullname'] = $getdetails['data']['card']['players'][$players1]['fullname'];
                                                    $plaerdetailsdata['player_key'] = $playerkey;
                                                    if(empty($findplayerexist)){
                                                        $data['team'] = $findmatchexist->id;
                                                        if($getdetails['data']['card']['players'][$players1]['seasonal_role']==""){
                                                            $data['role'] = 'allrounder';
                                                        }
                                                        else{
                                                            $data['role'] =  $getdetails['data']['card']['players'][$players1]['seasonal_role'];
                                                        }

                                                        $playerid = DB::table('players')->insertGetId($data);
                                                        $credit=8.5;
                                                    }
                                                    else{

                                                        $p_name = $findplayerexist->player_name;
                                                        $playerid = $findplayerexist->id;
                                                        $credit = $findplayerexist->credit;
                                                        $data['role'] = $findplayerexist->role;
                                                        $getdetails['data']['card']['players'][$players1]['seasonal_role']= $findplayerexist->role;
                                                    }
                                                    /* insert in player details table*/

                                                    if(empty($findp1)){
                                                        DB::table('playerdetails')->insert($plaerdetailsdata);
                                                    }
                                                    // insert players for a match//

                                                    $findplayer1entry = DB::table('matchplayers')->where('matchkey',$matchid)->where('playerid',$playerid)->first();

                                                    if(empty($findplayer1entry)){
                                                        $matchplayerdata['matchkey'] = $matchid;
                                                        $matchplayerdata['playerid'] = $playerid;
                                                        $matchplayerdata['role'] = $data['role'];
                                                        $matchplayerdata['name'] = $p_name;
                                                        $matchplayerdata['credit'] = $credit;
                                                        $matchplayerdata['player_key'] = $playerkey;
                                                        DB::table('matchplayers')->insert($matchplayerdata);
                                                    }
                                                }
                                            }
                                        }
                                        if(!empty($team2players)){
                                            foreach($team2players as $players2){
                                                $playerkey2 = $players2;
                                                $playerid="";
                                                $findplayer2exist=array();
                                                $data=array();
                                                $team2key = $getdetails['data']['card']['teams']['b']['key'];
                                                $findmatchexist = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                                if(!empty($findmatchexist)){
                                                    $findp2 = DB::table('playerdetails')->where('player_key',$players2)->first();
                                                    $findplayer2exist = DB::table('players')->where('player_key',$players2)->where('team',$findmatchexist->id)->first();
                                                    $p_name1 = $data['player_name'] = $getdetails['data']['card']['players'][$players2]['fullname'];
                                                    $data['player_key'] = $playerkey2;
                                                    $plaerdetailsdata2['fullname'] = $getdetails['data']['card']['players'][$players2]['fullname'];
                                                    $plaerdetailsdata2['player_key'] = $playerkey2;
                                                    if(empty($findplayer2exist)){
                                                        $data['team'] = $findmatchexist->id;
                                                        if($getdetails['data']['card']['players'][$players2]['seasonal_role']==""){
                                                            $data['role'] =  'allrounder';
                                                        }else{
                                                            $data['role']=$getdetails['data']['card']['players'][$players2]['seasonal_role'];
                                                        }
                                                        $playerid =  DB::table('players')->insertGetId($data);
                                                        $credit=8.5;
                                                    }
                                                    else{
                                                        $p_name1 = $findplayer2exist->player_name;
                                                        $playerid = $findplayer2exist->id;
                                                        $credit = $findplayer2exist->credit;
                                                        $getdetails['data']['card']['players'][$players2]['seasonal_role']= $findplayer2exist->role;
                                                        $data['role'] =  $findplayer2exist->role;
                                                    }
                                                    
                                                    /* insert in player details table*/
                                                    if(empty($findp2)){
                                                        DB::table('playerdetails')->insert($plaerdetailsdata2);
                                                    }
                                                    $findplayer2entry = DB::table('matchplayers')->where('matchkey',$matchid)->where('playerid',$playerid)->first();
                                                    if(empty($findplayer2entry)){
                                                        $matchplayerdata['matchkey'] = $matchid;
                                                        $matchplayerdata['playerid'] = $playerid;
                                                        if($data['role']!=""){
                                                            $matchplayerdata['role'] = $data['role'];
                                                        }
                                                        $matchplayerdata['name'] = $p_name1;
                                                        $matchplayerdata['credit'] = $credit;
                                                        $matchplayerdata['player_key'] = $playerkey2;
                                                        DB::table('matchplayers')->insert($matchplayerdata);
                                                    }
                                                }
                                            }
                                        }
                                        $matchadata['team1'] = $team1id;
                                        $matchadata['team2'] = $team2id;
                                        $matchadata['team1display'] = $getdetails['data']['card']['teams']['a']['key'];
                                        $matchadata['team2display'] = $getdetails['data']['card']['teams']['b']['key'];
                                    if($check2inning==0){
                                        $matchadata['name'] = $getdetails['data']['card']['name'];
                                        $matchadata['title'] = $getdetails['data']['card']['title'];
                                        $matchadata['short_name'] = $getdetails['data']['card']['short_name'];
                                    }

                                        $matchadata['squadstatus'] = 'yes';
                                        DB::table('listmatches')->where('matchkey',$matchid)->update($matchadata);
                                        Session::flash('message', 'Successfully updated!');
                                        Session::flash('alert-class', 'alert-success');
                                        return redirect()->back();
                                    }else{
                                        Session::flash('danger', 'Not imported!');
                                        Session::flash('alert-class', 'alert-success');
                                        return redirect()->back();
                                    }
                                }else{
                                    Session::flash('danger', 'Not imported!');
                                        Session::flash('alert-class', 'alert-danger');
                                    return redirect()->back();
                                }
                            }
                        }


                        public function deletematchdetails($matchid){
                            DB::table('matchplayers')->where('matchkey', $matchid)->delete();
                        }
                        public function viewmatchdetails($matchid){
                            $findmatch = DB::table('listmatches')->where('matchkey',$matchid)->first();
                            if(!empty($findmatch)){
                                if($findmatch->launch_status!='launched'){
                                        $getdetails = CricketapiController::getmatchdetails($matchid);
                                    
                                        if(empty($getdetails['data'])){
                                            $getdetails= CricketapiController::GetLocalMatchdetails($matchid);
                                    
                                        }
                                        
                                        if(!empty($getdetails)){
                                            $matchkikey = $getdetails['data']['card']['key'];
                                            $team1players=array();
                                            $team2players=array();
                                            if(isset($getdetails['data']['card']['teams']['a']['match']['players'])){
                                                $team1players = $getdetails['data']['card']['teams']['a']['match']['players'];
                                            }
                                            if(isset($getdetails['data']['card']['teams']['b']['match']['players'])){
                                                $team2players = $getdetails['data']['card']['teams']['b']['match']['players'];
                                            }
                                            
                                            if(!empty($team1players)){
                                            foreach($team1players as $players1){
                                                
                                                $playerkey = $players1;
                                                // insert players details which we get from api//
                                                $teamkey = $getdetails['data']['card']['teams']['a']['key'];
                                                        
                                                $findmatchexist = DB::table('teams')->where('team_key',$teamkey)->select('id')->first();
                                                
                                                if(!empty($findmatchexist)){
                                                    $findp1 = DB::table('playerdetails')->where('player_key',$players1)->first();
                                                    $findplayerexist = DB::table('players')->where('player_key',$players1)->where('team',$findmatchexist->id)->first();
                                                    
                                                    $player_name = $data['player_name'] = $getdetails['data']['card']['players'][$players1]['fullname'];
                                                    $data['player_key'] = $playerkey;
                                                    $plaerdetailsdata['fullname'] = $getdetails['data']['card']['players'][$players1]['fullname'];
                                                    $plaerdetailsdata['player_key'] = $playerkey;
                                                    if(empty($findplayerexist)){
                                                        $data['team'] = $findmatchexist->id;
                                                        if($getdetails['data']['card']['players'][$players1]['seasonal_role']==""){
                                                            $data['role'] = 'allrounder';
                                                        }
                                                        else{
                                                            $data['role'] =  $getdetails['data']['card']['players'][$players1]['seasonal_role'];
                                                        }
                                                        $playerid = DB::table('players')->insertGetId($data);
                                                        $credit=8.5;
                                                    }
                                                    else{
                                                        $player_name = $findplayerexist->player_name;
                                                        $playerid = $findplayerexist->id;
                                                        $credit = $findplayerexist->credit;
                                                        $data['role'] = $findplayerexist->role;
                                                        $getdetails['data']['card']['players'][$players1]['seasonal_role']= $findplayerexist->role;
                                                    }
                                                    /* insert in player details table*/
                                                    if(empty($findp1)){
                                                        DB::table('playerdetails')->insert($plaerdetailsdata);
                                                    }
                                                    // insert players for a match//
                                                    $findplayer1entry = DB::table('matchplayers')->where('matchkey',$matchkikey)->where('playerid',$playerid)->first();
                                                    
                                                    if(empty($findplayer1entry)){
                                                        $matchplayerdata['matchkey'] = $matchkikey;
                                                        $matchplayerdata['playerid'] = $playerid;
                                                        $matchplayerdata['role'] = $data['role'];
                                                        $matchplayerdata['name'] = $player_name;
                                                        $matchplayerdata['credit'] = $credit;
                                                        $matchplayerdata['player_key'] = $playerkey;
                                                        DB::table('matchplayers')->insert($matchplayerdata);
                                                    }
                                                    $findplayer1entry1 = DB::table('matchplayers')->where('matchkey',$matchkikey)->where('playerid',$playerid)->first();
                                                    
                                                }
                                            }
                                        }
                                        if(!empty($team2players)){
                                            foreach($team2players as $players2){
                                                $playerkey2 = $players2;
                                                $playerid="";
                                                $findplayer2exist=array();
                                                $data=array();
                                                $team2key = $getdetails['data']['card']['teams']['b']['key'];
                                                $findmatchexist = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                            
                                                if(!empty($findmatchexist)){
                                                    $findp2 = DB::table('playerdetails')->where('player_key',$players2)->first();
                                                    $findplayer2exist = DB::table('players')->where('player_key',$players2)->where('team',$findmatchexist->id)->first();
                                                    
                                                    $player_name1 = $data['player_name'] = $getdetails['data']['card']['players'][$players2]['fullname'];
                                                    $data['player_key'] = $playerkey2;
                                                    $plaerdetailsdata2['fullname'] = $getdetails['data']['card']['players'][$players2]['fullname'];
                                                    $plaerdetailsdata2['player_key'] = $playerkey2;
                                                    if(empty($findplayer2exist)){
                                                        $data['team'] = $findmatchexist->id;
                                                        if($getdetails['data']['card']['players'][$players2]['seasonal_role']==""){
                                                            $data['role'] =  'allrounder';
                                                        }else{
                                                            $data['role']=$getdetails['data']['card']['players'][$players2]['seasonal_role'];
                                                        }
                                                        $playerid =  DB::table('players')->insertGetId($data);
                                                        $credit=8.5;
                                                    }
                                                    else{
                                                        $player_name1 = $findplayer2exist->player_name;
                                                    
                                                        $playerid = $findplayer2exist->id;
                                                        $credit = $findplayer2exist->credit;
                                                        $getdetails['data']['card']['players'][$players2]['seasonal_role']= $findplayer2exist->role;
                                                        $data['role'] =  $findplayer2exist->role;
                                                    }
                                                    
                                                    /* insert in player details table*/
                                                    if(empty($findp2)){
                                                        DB::table('playerdetails')->insert($plaerdetailsdata2);
                                                    }
                                                    $findplayer2entry = DB::table('matchplayers')->where('matchkey',$matchkikey)->where('playerid',$playerid)->first();
                                                
                                                    if(empty($findplayer2entry)){
                                                        $matchplayerdata['matchkey'] = $matchkikey;
                                                        $matchplayerdata['playerid'] = $playerid;
                                                        if($data['role']!=""){
                                                            $matchplayerdata['role'] = $data['role'];
                                                        }
                                                        $matchplayerdata['name'] = $player_name1;
                                                        $matchplayerdata['credit'] = $credit;
                                                        $matchplayerdata['player_key'] = $playerkey2;
                                                        DB::table('matchplayers')->insert($matchplayerdata);
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    ////// NEW CODE
                                    if(!empty($team2players) && !empty($team1players)){
                                        DB::table('listmatches')->where('matchkey',$matchid)->update(['squadstatus' => 'yes']);
                                    }
                                }
                            }
                        }

                        /* New Edit match */
                        public function editmatch($matchkey,Request $request){
                            $currentdate = date('Y-m-d');
                            
                            if ($request->isMethod('post')){

                                $input= $request->all();
                                $input_second_inning_start_date = $input['second_inning_start_date'];
                                unset($input['second_inning_start_date']);

                                if(isset($input['team1'])){
                                    $gg[0] = $input['team1'];
                                    $gg[1] = $input['team2'];
                                    $displayteams = DB::table('teams')->whereIn('id',$gg)->select('id','short_name')->get();
                                    foreach($displayteams as $myteam){
                                        if($myteam->id == $input['team1']){
                                            $input['team1display'] = $myteam->short_name;
                                        }
                                        if($myteam->id == $input['team2']){
                                            $input['team2display'] = $myteam->short_name;
                                        }
                                    }
                                }
                                unset($input['_token']);
                                if(isset($input['order'])){
                                    if($input['order'] == 1){
                                        $va = DB::table('listmatches')->orderBy('order_no','desc')->first();
                                        $check = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                                        if($check->order_no == 0){
                                            $input['order_no'] = $va->order_no + 1;
                                        }
                                    }else{
                                        $input['order_no'] = 0;
                                    }
                                    unset($input['order']);
                                }
                                DB::table('listmatches')->where('matchkey',$matchkey)->update($input);

                                if(isset($input['second_inning_allow']) && $input['second_inning_allow'] == 1){
                            $firstInningMatch = DB::table('listmatches')->where('matchkey',$matchkey)->where('second_inning_allow',1)->first();
                                if(!empty($firstInningMatch)){
                                $firstInningMatch->second_inning_allow = 0;
                                $firstInningMatch->id = '';
                                $firstInningMatch->second_inning = 1;
                                $firstInningMatch->matchkey = $firstInningMatch->matchkey . "_2";
                                $firstInningMatch->start_date = $input_second_inning_start_date;
                                $firstInningMatch->name = $firstInningMatch->name." Second Inning";
                                $firstInningMatch->title = $firstInningMatch->title." Second Inning";
                                $firstInningMatch->squadstatus = "no";
                                $firstInningMatch->launch_status = 'pending';
                                $findSecondInning = DB::table('listmatches')->where('matchkey',$matchkey."_2")->where('second_inning',1)->first();
                                if(empty($findSecondInning)){
                                DB::table('listmatches')->insert((array) $firstInningMatch);
                                }else{
                                $updateSecondInnData['start_date'] = $input_second_inning_start_date;
                                DB::table('listmatches')->where('id', $findSecondInning->id)->update($updateSecondInnData);
                                }


                            $findMatchPlayers = DB::table('matchplayers')->where('matchkey', $matchkey)->get();
                            if(!empty($findMatchPlayers)){
                                foreach($findMatchPlayers as $record){
                                    unset($record->id);
                                    $record->matchkey = $record->matchkey."_2";
                                    $findplayer1entry = DB::table('matchplayers')->where('matchkey',$record->matchkey)->where('playerid',$record->playerid)->first();
                                    if(empty($findplayer1entry)){

                                    DB::table('matchplayers')->insert(get_object_vars($record));
                                    }else{
                                    DB::table('matchplayers')->where('matchkey', $record->matchkey)->where('playerid',$record->playerid)->update(get_object_vars($record));
                                    }

                                }
                            }



                                }
                            }


                                Session::flash('message', 'Successfully updated match details!');
                                Session::flash('alert-class', 'alert-success');

                                return redirect()->route('all.matches.matchmapping');
                            }
                            $findmatchdetails = DB::table('listmatches')->join('teams as t1','t1.id','=','listmatches.team1')->join('teams as t2','t2.id','=','listmatches.team2')->where('matchkey',$matchkey)->select('t1.id as team1id','t2.id as team2id','t1.team as team1name','t2.team as team2name','t1.team_key as team1key','t2.team_key as team2key','listmatches.id as listmatchid','listmatches.*')->first();
                            $bb[0] = $findmatchdetails->team1id;
                            $bb[1] = $findmatchdetails->team2id;
                            $allteams = DB::table('teams')->whereIn('id',$bb)->select('id','team')->get();

                            $matchplayers = DB::table('matchplayers')->where('matchkey',$matchkey)->select('id')->first();
                            $findmatchseries = DB::table('series')->where('end_date','>=',$currentdate)->get();
                            return view('admin.matches.editmatch',compact('findmatchdetails','findmatchseries','allteams','matchplayers'));
                        }


                        /* New Eit Match */

                        public function editmatch_old($matchkey,Request $request){
                            $currentdate = date('Y-m-d');

                            if ($request->isMethod('post')){
                                $input= $request->all();
                                if(isset($input['team1'])){
                                    $gg[0] = $input['team1'];
                                    $gg[1] = $input['team2'];
                                    $displayteams = DB::table('teams')->whereIn('id',$gg)->select('id','short_name')->get();
                                    foreach($displayteams as $myteam){
                                        if($myteam->id == $input['team1']){
                                            $input['team1display'] = $myteam->short_name;
                                        }
                                        if($myteam->id == $input['team2']){
                                            $input['team2display'] = $myteam->short_name;
                                        }
                                    }
                                }
                                unset($input['_token']);
                                if(isset($input['order'])){
                                    if($input['order'] == 1){
                                        $va = DB::table('listmatches')->orderBy('order_no','desc')->first();
                                        $check = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                                        if($check->order_no == 0){
                                            $input['order_no'] = $va->order_no + 1;
                                        }
                                    }else{
                                        $input['order_no'] = 0;
                                    }
                                    unset($input['order']);
                                }
                                DB::table('listmatches')->where('matchkey',$matchkey)->update($input);
                                Session::flash('message', 'Successfully updated match details!');
                                Session::flash('alert-class', 'alert-success');
                                return redirect()->action('MatchesController@matchmapping');
                            }
                            $findmatchdetails = DB::table('listmatches')->join('teams as t1','t1.id','=','listmatches.team1')->join('teams as t2','t2.id','=','listmatches.team2')->where('matchkey',$matchkey)->select('t1.id as team1id','t2.id as team2id','t1.team as team1name','t2.team as team2name','t1.team_key as team1key','t2.team_key as team2key','listmatches.id as listmatchid','listmatches.*')->first();
                            $bb[0] = $findmatchdetails->team1id;
                            $bb[1] = $findmatchdetails->team2id;
                            $allteams = DB::table('teams')->whereIn('id',$bb)->select('id','team')->get();
                            
                            $matchplayers = DB::table('matchplayers')->where('matchkey',$matchkey)->select('id')->first();
                            $findmatchseries = DB::table('series')->where('end_date','>=',$currentdate)->get();
                            return view('matches.editmatch',compact('findmatchdetails','findmatchseries','allteams','matchplayers'));
                        }
                        public function teammapping($matchkey){
                            $findmatchdetails = DB::table('listmatches')->join('teams as t1','t1.id','=','listmatches.team1')->join('teams as t2','t2.id','=','listmatches.team2')->where('matchkey',$matchkey)->select('t1.id as team1id','t2.id as team2id','t1.team as team1name','t2.team as team2name','t1.team_key as team1key','t2.team_key as team2key','listmatches.name','listmatches.id as listmatchid','listmatches.start_date','listmatches.matchkey')->first();
                            return view('matches.teammapping',compact('findmatchdetails'));
                            
                        }
                        public function getnewimport($matchkey){
                            $this->viewmatchdetails($matchkey);
                            return redirect()->action('MatchesController@launchmatch',$matchkey);
                        }

                        public function deletenewimport($matchkey){
                            $this->deletematchdetails($matchkey);
                            return redirect()->route('matches.launchmatch',['id'=>$matchkey]);
                        }
                        public function launchmatch($matchkey){
                            $findmatchdetails = DB::table('listmatches')->join('teams as t1','t1.id','=','listmatches.team1')->join('teams as t2','t2.id','=','listmatches.team2')->where('matchkey',$matchkey)->select('t1.id as team1id','t2.id as team2id','t1.team as team1name','t2.team as team2name','t1.team_key as team1key','t2.team_key as team2key','t2.team_key as team2key','t1.logo as team1logo','t2.logo as team2logo','listmatches.id as listmatchid','listmatches.*')->first();
                            $batsman1 = 0;$batsman2 = 0;$bowlers1 = 0;$bowlers2 = 0;$allrounder1 = 0;$allrounder2 = 0;$wk1 = 0;$wk2 = 0;$criteria=1;
                            if(!empty($findmatchdetails)){
                                $team1 = $findmatchdetails->team1;
                                $team2 = $findmatchdetails->team2;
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
                                        }
                                    }
                                }
                            }
                            return view('admin.matches.launchmatch',compact('findmatchdetails','batsman1','batsman2','bowlers1','bowlers2','allrounder1','allrounder2','wk1','wk2'));
                        }
                        public function deleteplayer($id,$matchkey){
                            $gid= unserialize(base64_decode($id));
                            $matchkey= unserialize(base64_decode($matchkey));
                            DB::table('matchplayers')->where('playerid',$gid)->where('matchkey',$matchkey)->delete();
                //          DB::table('players')->where('id',$gid)->delete();
                            return redirect()->action('MatchesController@launchmatch',$matchkey)->with('Successfully Deleted');
                        }
                        
                        
                            public function launch_player1($mkey,$team1){
                            $m = unserialize(base64_decode($mkey));
                            $t = unserialize(base64_decode($team1));
                            $findmatchdetails = DB::table('listmatches')->where('matchkey',$m)->first();

                            $findplayer1details = DB::table('matchplayers')->where('matchplayers.matchkey',$findmatchdetails->matchkey)->where('players.team',$findmatchdetails->team1)->join('players','players.id','=','matchplayers.playerid')->select('matchplayers.*','players.player_key as player_keys')->get();
                //          echo"<pre>"; print_r($findplayer1details); die;
                            $i=1;$JsonFinal=array();
                        if(!empty($findplayer1details))
                        {
                            foreach ($findplayer1details as $value)
                            {
                                $delete =  route('matches.deleteplayer',['id'=>base64_encode(serialize($value->playerid)),'matchkey'=>base64_encode(serialize($value->matchkey))]);
                                $edit = route('matches.playerroles',['id'=>$value->id]);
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

                                if($findmatchdetails->launch_status=='pending'){
                                    /// NEW CODE Change delete id
                                $b ='  <a data-toggle="modal" data-target="#player1ModalDelete'.$i.'" class="btn-primary btn" href="">Delete</a>

                                    <div id="player1ModalDelete'.$i.'" class="modal fade" role="dialog">
                                        <div class="modal-dialog modal-sm">

                                        <!-- Modal content-->
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title">Delete Request</h4>    
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            
                                            </div>
                                            <div class="modal-body">
                                            <p>Are You Sure To Delete This Record .</p>
                                            </div>
                                            <div class="modal-footer">
                                            <a href="'.$delete.'" class="btn-primary btn">Delete</a>
                                            </div>
                                        </div>

                                        </div>
                                    </div>';
                                    }
                                    

                                    if($findmatchdetails->launch_status!='launched'){
                                        $c='<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true" id="player1modal'.$i.'">
                                            <div class="modal-dialog modal-sm">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel2">Change player role<br> and credit</h4>
                                                </div>
                                                <div class="modal-body">
                                                <form action="'.$edit.'" method="post">
                                                <input type="hidden" name="_token" value="'.csrf_token().'">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="name" value="'.ucwords($value->name).'">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" readonly="" value="'.$value->player_keys.'"name="player_key" placeholder="Enter Player Key here">
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" onkeypress="" name="credit" placeholder="Enter player credits" value="'.$value->credit.'">
                                                    </div>
                                                    <div class="form-group">
                                                        <select class="form-control" name="role">
                                                            <option value=""></option>
                                                            <option value="batsman" '.$batman.'>Batsman</option>
                                                            <option value="bowler" '.$bowler.'>Bowler</option>
                                                            <option value="allrounder" '.$allrounder.'>All rounder</option>
                                                            <option value="keeper" '.$keeper.'>Wicket Keeper</option>
                                                        </select>
                                                    </div>
                                                    <div class="checkbox" style="text-align:left;">
                                                        <label>
                                                        <input value="global" name="global" type="checkbox"> Set as global
                                                        </label>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                </form>
                                                </div>
                                                <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                </div>

                                            </div>
                                            </div>
                                        </div>';
                                    } 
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

                            public function launch_player2($mkey,$team2){
                            $m = unserialize(base64_decode($mkey));
                            $t = unserialize(base64_decode($team2));
                            $findmatchdetails = DB::table('listmatches')->where('matchkey',$m)->first();

                            $findplayer2details = DB::table('matchplayers')->where('matchplayers.matchkey',$findmatchdetails->matchkey)->where('players.team',$findmatchdetails->team2)->join('players','players.id','=','matchplayers.playerid')->select('matchplayers.*','players.player_key as player_keys')->get();
                            
                            $i=1;$JsonFinal=array();
                        if(!empty($findplayer2details))
                        {
                            foreach ($findplayer2details as $value)
                            {
                                $delete =  route('matches.deleteplayer',['id'=>base64_encode(serialize($value->playerid)),'matchkey'=>base64_encode(serialize($value->matchkey))]);
                                $edit = route('matches.playerroles',['id'=>$value->id]);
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

                                if($findmatchdetails->launch_status=='pending'){
                                    /// NEW CODE Change delete id
                                $b ='  <a data-toggle="modal" data-target="#player2ModalDelete'.$i.'" class="btn-primary btn" href="">Delete</a>

                                    <div id="player2ModalDelete'.$i.'" class="modal fade" role="dialog">
                                        <div class="modal-dialog modal-sm">

                                        <!-- Modal content-->
                                        <div class="modal-content">
                                            <div class="modal-header">
                                            <h4 class="modal-title">Delete Request</h4>    
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            
                                            </div>
                                            <div class="modal-body">
                                            <p>Are You Sure To Delete This Record .</p>
                                            </div>
                                            <div class="modal-footer">
                                            <a href="'.$delete.'" class="btn-primary btn">Delete</a>
                                            </div>
                                        </div>

                                        </div>
                                    </div>';
                                    }
                                    

                                    if($findmatchdetails->launch_status!='launched'){
                                        $c='<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true" id="player2modal'.$i.'">
                                            <div class="modal-dialog modal-sm">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel2">Change player role<br> and credit</h4>
                                                </div>
                                                <div class="modal-body">
                                                <form action="'.$edit.'" method="post">
                                                <input type="hidden" name="_token" value="'.csrf_token().'">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="name" value="'.ucwords($value->name).'">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" readonly="" value="'.$value->player_keys.'"name="player_key" placeholder="Enter Player Key here">
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" onkeypress="" name="credit" placeholder="Enter player credits" value="'.$value->credit.'">
                                                    </div>
                                                    <div class="form-group">
                                                        <select class="form-control" name="role">
                                                            <option value=""></option>
                                                            <option value="batsman" '.$batman.'>Batsman</option>
                                                            <option value="bowler" '.$bowler.'>Bowler</option>
                                                            <option value="allrounder" '.$allrounder.'>All rounder</option>
                                                            <option value="keeper" '.$keeper.'>Wicket Keeper</option>
                                                        </select>
                                                    </div>
                                                    <div class="checkbox" style="text-align:left;">
                                                        <label>
                                                        <input value="global" name="global" type="checkbox"> Set as global
                                                        </label>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                </form>
                                                </div>
                                                <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                </div>

                                            </div>
                                            </div>
                                        </div>';
                                    } 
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



                    public function launch($matchkey,Request $request){
                        // $this->validate($request,[
                        //    'master' => 'required',
                        // ]);
                        // $pass = DB::table('users')->where('masterpassword','=',request('master'))->first();
                        // if($pass == "")
                        // {
                        //     return redirect()->back()->with('danger','Invalid Master Password');
                        // }
                        $datastatus['launch_status'] = 'launched';
                        $datastatus['disapper'] = 1;
                        $findmatch = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                        if($findmatch->order_no == 0){
                            $findmatch1 = DB::table('listmatches')->orderBy('order_no','Desc')->select('order_no')->first();
                            if($findmatch1->order_no != 0){
                                $datastatus['order_no'] = $findmatch1->order_no + 1;
                            }else{
                                return redirect()->route('all.matches.matchmapping')->withErrors('Invalid match Provided');
                            }
                        }
            
                        if(!empty($findmatch)){
                            if($findmatch->series==0 || $findmatch->series==""){
                                Session::flash('message', 'You cannot launch this match. Series is required in this match.');
                                Session::flash('alert-class', 'alert-danger');
                                return Redirect()->route('matches.launchmatch',['id'=>$matchkey]);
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
                                            $criteria=0;
                                            Session::flash('message', 'You cannot launch this match because the role of '.ucwords($matchplay->name).' is not defined.');
                                            Session::flash('alert-class', 'alert-danger');
                                            return Redirect()->route('matches.launchmatch',['id'=>$matchkey]);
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
                                            return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('You cannot launch this match because the role of '.ucwords($matchplay->name).' is not defined.');
                                        }
                                    }
                                }
                                if($bowlers1<3){
                                    $criteria=0;
                                    return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Minimum 3 bowlers are required in team1 to launch this match');
                                }
                                else if($bowlers2<3){
                                    $criteria=0;
                                    return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Minimum 3 bowlers are required in team2 to launch this match');
                                }
                                else if($batsman1<3){
                                    $criteria=0;
                                    return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Minimum 3 batman are required in team1 to launch this match');
                                }
                                else if($batsman2<3){
                                    $criteria=0;
                                    return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Minimum 3 batman are required in team2 to launch this match');
                                }
                                else if($wk1<1){
                                    $criteria=0;
                                    return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Minimum 1 wicketkeeper is required in team1 to launch this match');
                                }
                                else if($wk2<1){
                                    $criteria=0;
                                    return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Minimum 1 wicketkeeper is required in team2 to launch this match');
                                }
                                else if($allrounder1<1){
                                    $criteria=0;
                                    return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Minimum 1 all rounder are required in team1 to launch this match');
                                }
                                else if($allrounder2<1){
                                    $criteria=0;
                                    return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Minimum 1 all rounder are required in team2 to launch this match');
                                }
                            }else{
                                return Redirect()->route('matches.launchmatch',['id'=>$matchkey])->withErrors('Please import players first');
                                die;
                            }
                            if($criteria==1){
                                DB::table('listmatches')->where('matchkey',$matchkey)->update($datastatus);
                                $findleauges = DB::table('challenges')->where('global',1)->where('contest_cat','<>',0)->get();
                                    $charray = array();
                                    if(!empty($findleauges)){
                                        foreach($findleauges as $ll){
                                            if($ll->multi_entry == ''){
                                                $mulentry = 0;
                                            }
                                            else{
                                                $mulentry = $ll->multi_entry;
                                            }
                                            $data['challenge_id'] = $ll->id;
                                            $data['contest_cat'] = $ll->contest_cat;
                                            $data['contest_type'] = $ll->contest_type;
                                            $data['winning_percentage'] = $ll->winning_percentage;
                                            $data['is_bonus'] = $ll->is_bonus;
                                            $data['bonus_type'] = $ll->bonus_type;
                                            $data['bonus_percentage'] = $ll->bonus_percentage;
                                            $data['multientry_limit'] = $ll->multientry_limit;
                                            $data['entryfee'] = $ll->entryfee;
                                            $data['win_amount'] = $ll->win_amount;
                                            $data['maximum_user'] = $ll->maximum_user;
                                            $data['multi_entry'] = $ll->multi_entry;
                                            $data['confirmed_challenge'] = $ll->confirmed_challenge;
                                            $data['is_running'] = $ll->is_running;
                                            $data['se'] = $ll->se;
                                            $data['seteam'] = $ll->seteam;
                                            $data['sebonus'] = $ll->sebonus;
                                            $data['rejoin'] = $ll->rejoin;
                                            $data['multi_team'] = $ll->multi_team;
                                            $data['matchkey'] = $findmatch->matchkey;
                                            $curttitme = Carbon::now();
                                            $data['created_at'] = $curttitme;
                                            $findchallenge = DB::table('matchchallenges')->where('challenge_id',$ll->id)->where('matchkey',$matchkey)->first();
                                            if(empty($findchallenge)){
                                                DB::table('matchchallenges');
                                                $getcid = DB::table('matchchallenges')->insertGetId($data);
                                                $findpricecrads = DB::table('pricecards')->where('challenge_id',$ll->id)->get();
                                                if(!empty($findpricecrads)){
                                                    $pricecradsData=array();
                                                    foreach($findpricecrads as $pricec){
                                                        $pdata['challenge_id'] = $getcid;
                                                        $pdata['matchkey'] = $findmatch->matchkey;
                                                        $pdata['winners'] = $pricec->winners;
                                                        $pdata['price'] = $pricec->price;
                                                        $pdata['min_position'] = $pricec->min_position;
                                                        $pdata['max_position'] = $pricec->max_position;
                                                        $pdata['description'] = $pricec->description;
                                                        $pdata['total'] = $pricec->total;
                                                        $pdata['type'] = $pricec->type;
                                                        //DB::table('matchpricecards');
                                                        array_push($pricecradsData,$pdata);
                                                    }
                                                    if(!empty(count($pricecradsData))){
                                                        DB::table('matchpricecards')->insert($pricecradsData);
                                                    }
            
            
            
                                                }
                                            }
                                        }
                                    }
                                Session::flash('message', 'Successfully launched this match!');
                                Session::flash('alert-class', 'alert-success');
                            //  return Redirect::back();
                                return redirect()->route('all.matches.matchmapping');
                            }
                        }else{
                             return redirect()->route('all.matches.matchmapping')->withErrors('Invalid match Provided');
                        }
                    }

                            
                        
                        public function activatematch($matchkey){
                            $datastatus['launch_status'] = 'activated';
                            $findmatch = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                            if(!empty($findmatch)){
                                DB::table('listmatches')->where('matchkey',$matchkey)->update($datastatus);
                                Session::flash('message', 'Successfully activated this match!');
                                Session::flash('alert-class', 'alert-success');
                                return redirect()->action('MatchesController@matchmapping');
                            }else{
                                return redirect()->action('MatchesController@matchmapping')->withErrors('Invalid match Provided');
                            }
                        }
                //      public function playerroles($playerid,Request $request){
                //          $findplayerdetails = DB::table('matchplayers')->where('id',$playerid)->first();
                //          if ($request->isMethod('post')){
                //              $input= Input::all();
                //              $data['role'] = $input['role'];
                //              $data['credit'] = $input['credit'];
                //              $data['name'] = $input['name'];
                //              DB::table('matchplayers')->where('id',$playerid)->update($data);
                //              if(isset($input['global'])){
                //                  unset($data['name']);
                //                     $data['player_name'] = $input['name'];
                //                  DB::table('players')->where('id',$findplayerdetails->playerid)->update($data);
                //              }
                //          }
                //          Session::flash('message', 'Successfully updated the player roles and credit!');
                //          Session::flash('alert-class', 'alert-success');
                //          return Redirect::back();
                //      }
                        public function playerroles($playerid, Request $request){
                            $findplayerdetails = DB::table('matchplayers')->where('id',$playerid)->first();
                            if ($request->isMethod('post')){
                                $input= $request->all();
                                
                                $data['role'] = $input['role'];
                                $data['credit'] = $input['credit'];
                                $data['name'] = $input['name'];
                                $data1['player_key'] = $input['player_key'];
                                if($request->file('image')) {
                                $image = $request->file('image');
                                $filename = 'player_'.time();
                                $destination = public_path().'/players/';
                                $data1['image'] = Helpers::UploadImage($image,$destination,$filename);
                                DB::table('players')->where('id',$findplayerdetails->playerid)->update($data1);
                                }
                                DB::table('matchplayers')->where('id',$playerid)->update($data);
                                if(isset($input['global'])){
                                    unset($data['name']);
                                    $data1['player_name'] = $input['name'];
                                    $data1['role'] = $input['role'];
                                    $data1['credit'] = $input['credit'];
                                    $data1['player_key'] = $input['player_key'];
                                    DB::table('players')->where('id',$findplayerdetails->playerid)->update($data1);
                                }
                            }
                            Session::flash('message', 'Successfully updated the player roles and credit!');
                            Session::flash('alert-class', 'alert-success');
                            return Redirect::back();
                        }
                        public function updatelogo($teamid,Request $request){
                            if ($request->isMethod('post')){
                                $findteam = DB::table('teams')->where('id',$teamid)->select('team','logo')->first();
                                $input = $request->all();
                                unset($input['_token']);
                                $file = $inputt['image'];
                                if(!empty($inputt['image'])){
                                        if(!empty($file)){
                                        $destinationPath = 'uploads/teams';
                                        $fileName = 'sekect2win-team-'.$findteam->team;
                                        $imageName = Helpers::imageUpload($file,$destinationPath,$fileName);
                                        if($findteam->logo!=""){
                                            File::delete($destinationPath.'/'.$findteam->logo);
                                        }
                                        $datateam['logo'] = $imageName;
                                        DB::table('teams')->where('id',$teamid)->update($datateam);
                                        }
                        if ($request->isMethod('post')){
                            $findteam = DB::table('teams')->where('id',$teamid)->select('team','logo')->first();
                            $input = $request->all();
                            unset($input['_token']);   
                                    if(!empty($request->file('image'))){
                                        $path = $request->file('image')->store('teams', 's3');
                                        Storage::disk('s3')->setVisibility($path, 'public');
                                    //$destinationPath = 'uploads/teams'; 
                                    //$fileName = 'sekect2win-team-'.$findteam->team;
                                    // $imageName = Helpers::imageUpload($file,$destinationPath,$fileName);
                                    //if($findteam->logo!=""){  
                                        //File::delete($destinationPath.'/'.$findteam->logo);
                                    //}
                                    $datateam['logo'] = $path;
                                    DB::table('teams')->where('id',$teamid)->update($datateam);
                                    }
                                Session::flash('message', 'Successfully updated the team logo!');
                                Session::flash('alert-class', 'alert-success');
                                return Redirect::back();
                        }
                    }
                }
                }
                        

                        public function updatescores($matchkey){
                            $getdata = $this->getscoresupdates($matchkey);
                            if($getdata==1){ 
                                Session::flash('message', 'Scores has been refreshed.!');
                                Session::flash('alert-class', 'alert-success');
                                return redirect()->route('matches.match_points',['id'=>$matchkey]);
                            }else{
                                Session::flash('message', 'Scores has been refreshed.!');
                                Session::flash('alert-class', 'alert-success');
                                return redirect()->route('matches.match_points',['id'=>$matchkey]);
                            }
                        }
                        public function updatescoreboard($matckkey){
                            $giveresresult = CricketapiController::getmatchdetails($matchkey);
                            if(empty($giveresresult['data'])){
                                $giveresresult= CricketapiController::GetLocalMatchdetails($matchkey);
                            }
                        //  $matchkey = 'icc_wc_2019_g43';
                        //  echo"<pre>"; print_r($giveresresult); die;
                            if(isset($giveresresult['data']['card']['now'])){
                                $getcurrentdata = $giveresresult['data']['card']['now'];
                                $getplayer = DB::table('result_matches')->join('matchplayers','matchplayers.playerid','=','result_matches.player_id')->where('matchplayers.matchkey',$matchkey);
                                $battingteam = $getcurrentdata['batting_team'];
                                $striker = $getcurrentdata['striker'];
                                $getstrikervalue = DB::table('result_matches')->join('matchplayers','matchplayers.playerid','=','result_matches.player_id')->where('matchplayers.matchkey',$matchkey)->where('result_matches.player_key',$striker)->select('matchplayers.name as playername','result_matches.runs','result_matches.bball')->first();
                                $strikername = $getstrikervalue->playername;
                                $strikerdata = $giveresresult['data']['card']['players'][$bowler]['match']['innings'][1]['batting'];
                                $strikerruns = $strikerdata['runs'];
                                $strikerbballs = $strikerdata['balls'];
                                
                                $nonstriker = $getcurrentdata['nonstriker'];
                                $getnonstrikervalue = DB::table('result_matches')->join('matchplayers','matchplayers.playerid','=','result_matches.player_id')->where('matchplayers.matchkey',$matchkey)->where('result_matches.player_key',$nonstriker)->select('matchplayers.name as playername','result_matches.runs','result_matches.bball')->first();
                            //  echo"<pre>"; print_r($getnonstrikervalue); die;
                                $nonstrikername = $getnonstrikervalue->playername;
                                $nonstrikerdata = $giveresresult['data']['card']['players'][$bowler]['match']['innings'][1]['batting'];
                                $nonstrikerruns = $nonstrikerdata['runs'];
                                $nonstrikerbballs = $nonstrikerdata['balls'];
                                
                                $bowling_team = $getcurrentdata['bowling_team'];
                                
                                
                                $bowler = $getcurrentdata['bowler'];
                                $getbowlervalue = DB::table('result_matches')->join('matchplayers','matchplayers.playerid','=','result_matches.player_id')->where('matchplayers.matchkey',$matchkey)->where('result_matches.player_key',$bowler)->select('matchplayers.name as playername','result_matches.runs','result_matches.bball')->first();
                            //  echo"<pre>"; print_r($getbowlervalue); die;
                                $bowlername = $getbowlervalue->playername;
                                $bowlerdata = $giveresresult['data']['card']['players'][$bowler]['match']['innings'][1]['bowling'];
                                $bowlerover = $bowlerdata['overs'];
                                $bowlereconomy = $bowlerdata['economy'];
                                $bowlerrun = $bowlerdata['runs'];
                                $run_rate = $getcurrentdata['run_rate'];
                                
                                $insertdata['strikername'] = $strikername;
                                $insertdata['strikerruns'] = $strikerruns;
                                $insertdata['strikerbowl'] = $strikerbballs;
                                $insertdata['nonstrikername'] = $nonstrikername;
                                $insertdata['nonstrikerruns'] = $nonstrikerruns;
                                $insertdata['nonstrikerbowl'] = $nonstrikerbballs;
                                $insertdata['bowlername'] = $bowlername;
                                $insertdata['bowlover'] = $bowlerover;
                                $insertdata['bowleconomy'] = $bowlereconomy;
                                $insertdata['bolwerrun'] = $bowlerrun;
                                $insertdata['run_rate'] = $run_rate;
                                $insertdata['matchkey'] = $matchkey;
                                $findmatch = DB::table('getlivescore')->where('matchkey',$matchkey)->first();
                                if(empty($findmatch)){
                                    DB::table('getlivescore')->insert($insertdata);
                                }else{
                                    DB::table('getlivescore')->where('matchkey',$matchkey)->update($insertdata);
                                }
                            }
                                                    
                        }
                        public function updatedetail(){
                            date_default_timezone_set('Asia/Kolkata');
                            DB::table('registerusers')->orderBy('created_at')->chunk(35000, function ($alluser) {
                                foreach($alluser as $get){
                                    $countrefers=0;$rewarddays="";
                                    $countrefers = DB::table('registerusers')->where('refer_id',$get->id)->count();
                                    $getdate =  $get->created_at;
                                    $todaydate = strtotime(date('Y-m-d H:i:s'));
                                    $getdate =  strtotime($get->created_at);
                                    $diff = $todaydate - $getdate;
                                    $rewarddays = round($diff / 86400);
                                    $bonusexpire = date('Y-m-d H:i:s',strtotime('+45 days', strtotime($get->created_at)));
                                    $androidapp1 = DB::table('androidappid')->where('userid',$get->id)->first();
                                    if(!empty($androidapp1)){
                                        $and1 = DB::table('androidappid')->where('appkey',$androidapp1->appkey)->count();
                                        $aaaappiiiidd = $androidapp1->appkey;
                                    }else{
                                        $and1 = 0;
                                        $aaaappiiiidd = '';
                                    }
                                    if($and1 == 1){
                                        $countapp = 1;
                                    }else{
                                        $countapp = 0;
                                    }
                                    if(!empty($androidapp1)){
                                        $u = 1;
                                    }else{
                                        $u = 0;
                                    }
                                    $isdeposit = DB::table('referedusers')->where('userid',$get->id)->where('referid',$get->refer_id)->count();
                                    if(!empty($isdeposit)){
                                        $iiii = 1;
                                    }else{
                                        $iiii = 0;
                                    }
                                    $inuser['userid'] = $get->id;
                                    $inuser['countrefer'] = $countrefers;
                                    $inuser['rewarddays'] = $rewarddays;
                                    $inuser['bonusexpire'] = $bonusexpire;
                                    $inuser['appid'] = $aaaappiiiidd;
                                    $inuser['uniqueapp'] = $countapp;
                                    $inuser['downloadapp'] = $u;
                                    $inuser['isdeposit'] = $iiii;
                                    $chek = DB::table('userdetails')->where('userid',$get->id)->first();
                                    if(empty($chek)){
                                        DB::table('userdetails')->insert($inuser);
                                    }else{
                                        DB::table('userdetails')->where('userid',$get->id)->update($inuser);
                                    }
                                }
                            });
                        }
                        
                // public function showplayingdata(){
                //  date_default_timezone_set('Asia/Kolkata');
                //  // $findmatchexist = DB::table('listmatches')->whereDate('start_date','<=',date('Y-m-d'))->where('is_manual',0)->where('launch_status','launched')->where('status','!=','completed')->where('second_inning',0)->where( function ($qq){
                //  //  $qq->where('final_status','!=','winnerdeclared')->Where('final_status','!=','IsCanceled')->where('matchkey','lplt20_2021_g2')->Where('final_status','!=','IsAbandoned'); })->get();

                //     $findmatchexist = DB::table('listmatches')->whereDate('start_date','<=',date('Y-m-d'))->where('is_manual',0)->where('launch_status','launched')->where('status','!=','completed')->where('second_inning',0)->where( function ($qq){
                //      $qq->where('final_status','!=','winnerdeclared')->where('matchkey','lplt20_2021_g2')->Where('final_status','!=','IsCanceled')->where('matchkey','lplt20_2021_g2')->Where('final_status','!=','IsAbandoned'); })->get();     $mynewqq1='';
                //  // echo "<pre>"; print_r($findmatchexist); exit;    
                //      if(!empty($findmatchexist)){
                //          foreach($findmatchexist as $val){
                //              $statstarted = $val->status;
                //              $match_key = $val->matchkey;
                            
                //             // if($checkmath != 22){
                //                  $match_type = $val->format;
                //                  $getcurrentdate = date('Y-m-d H:i:s');
                //                  $matchtimings1 = date('Y-m-d H:i:s', strtotime('-60 minutes', strtotime($val->start_date)));
                //                  if($getcurrentdate>$matchtimings1){
                                        
                //                      if($val->status != 'started'){
                //                          $giveresresult = CricketapiController::getmatchdetails($match_key);
                //                          if(empty($giveresresult['data'])){
                //                              $giveresresult = CricketapiController::GetLocalMatchdetails($match_key);
                //                          }
                //                          // dd($giveresresult);
                //                          if((isset($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])) && (isset($giveresresult['data']['card']['teams']['b']['match']['playing_xi']))){
                //                              // echo "< br/> TEam A ";
                //                              if(isset($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                                                    
                //                                  if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                //                                      $mynewqq = $giveresresult['data']['card']['teams']['a']['match']['playing_xi'];
                                                        

                //                                      $teamaa = array();
                //                                       $team1key = $giveresresult['data']['card']['teams']['a']['key'];
                                                        
                //                                      foreach($mynewqq as $vall1){
                //                                          $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->where('players.player_key',$vall1)->select('matchplayers.id','playingstatus','players.id as pid')->first();
                //                                          // echo "<pre>"; print_r($getid); exit;
                //                                          if(!empty($getid)){
                //                                              $getcurrentdate = date('Y-m-d H:i:s');
                //                                              $dddjdh['playingstatus'] = 1;
                //                                              $dddjdh['playingtime'] = $getcurrentdate;
                //                                              DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                //                                              $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1)->where('result_matches.match_key',$match_key)->where('result_matches.innings','1')->select('result_matches.id')->first();
                //                                              if(!empty($findplayerhits)){
                //                                                   $datahits['startingpoints']='2';
                //                                                   DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key)->update($datahits);
                //                                                   $datahitss['starting11']='1';
                //                                                   DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key)->update($datahitss);
                //                                              }
                //                                          }else{
                                                                
                //                                              $findmatchexist = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                //                                              if(!empty($findmatchexist)){
                //                                                  $getplayer = DB::table('players')->where('player_key',$vall1)->where('team',$findmatchexist->id)->first();
                //                                                  if(!empty($getplayer)){
                //                                                      $result = DB::table('matchplayers')->where('matchkey',$match_key)->where('playerid',$getplayer->id)->first();
                //                                                      if(empty($result)){
                //                                                          $data['matchkey']=$match_key;
                //                                                          $data['playerid']=$getplayer->id;
                //                                                          $data['role']=$getplayer->role;
                //                                                          $data['credit']=$getplayer->credit;
                //                                                          $data['name']=$getplayer->player_name;
                //                                                          $data['playingstatus']=1;
                //                                                          // echo "</br><pre>"; print_r($data);
                //                                                          DB::table('matchplayers')->insert($data);
                //                                                      }
                //                                                  }else{
                //                                                      $this->importplayers($giveresresult);
                //                                                  }
                //                                              }
                //                                          } 
                //                                      }
                                                        
                //                                  } 
                                                    
                //                              }
                //                              // echo "< br/> TEam B ";
                //                              if(isset($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                //                                  if(!empty($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                //                                      $mynewqq1 = $giveresresult['data']['card']['teams']['b']['match']['playing_xi'];
                //                                       $team2key = $giveresresult['data']['card']['teams']['b']['key'];
                //                                      foreach($mynewqq1 as $vall1z){
                //                                          $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->where('players.player_key',$vall1z)->select('matchplayers.id','players.id as pid')->first();
                //                                          if(!empty($getid)){
                //                                              $getcurrentdate = date('Y-m-d H:i:s');
                //                                              $dddjdh['playingstatus'] = 1;
                //                                              $dddjdh['playingtime'] = $getcurrentdate;
                //                                              DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                //                                              $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1z)->where('result_matches.match_key',$match_key)->where('result_matches.innings','1')->select('result_matches.id')->first();
                //                                              if(!empty($findplayerhits)){
                //                                                  $dataahitss['startingpoints']='2';
                //                                                  DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key)->update($dataahitss);
                //                                                   $datahitsss['starting11']='1';
                //                                                   DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key)->update($datahitsss);
                //                                              }
                //                                          }else{
                //                                              $findmatchexist = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                //                                              if(!empty($findmatchexist)){
                //                                                  $getplayer = DB::table('players')->where('player_key',$vall1z)->where('team',$findmatchexist->id)->first();
                //                                                  if(!empty($getplayer)){
                //                                                      $result = DB::table('matchplayers')->where('matchkey',$match_key)->where('playerid',$getplayer->id)->first();
                //                                                      if(empty($result)){
                //                                                          $data['matchkey']=$match_key;
                //                                                          $data['playerid']=$getplayer->id;
                //                                                          $data['role']=$getplayer->role;
                //                                                          $data['credit']=$getplayer->credit;
                //                                                          $data['name']=$getplayer->player_name;
                //                                                          $data['playingstatus']=1;
                //                                                          // echo "</br><pre>"; print_r($data);
                //                                                          DB::table('matchplayers')->insert($data);
                //                                                      }
                //                                                  }else{
                //                                                      $this->importplayers($giveresresult);
                //                                                  }
                //                                              }
                //                                          }
                //                                      }
                //                                  }
                //                              }
                                                
                //                              if(!empty($mynewqq) && !empty($mynewqq1)){
                //                                  $newplaying_xi= array_merge($mynewqq1,$mynewqq);
                //                                  $getplayers = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->select('players.player_key','matchplayers.id')->get();
                //                                  if(!empty($getplayers)){
                //                                      $i=0;
                //                                      foreach($getplayers as $players){
                //                                          if(in_array($players->player_key, $newplaying_xi)){
                //                                              $datas['playingstatus']=1;
                //                                              DB::table('matchplayers')->where('id',$players->id)->update($datas);
                //                                          }else{
                //                                              $datas['playingstatus']=0;
                //                                              DB::table('matchplayers')->where('id',$players->id)->update($datas);
                //                                          }
                //                                      $i++;
                //                                      }
                //                                  }
                //                              }
                //                              if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                //                                  $playingstat['playingstatus'] = '1';
                //                                  DB::table('listmatches')->where('matchkey',$match_key)->update($playingstat);
                //                              }
                //                          }
                                            
                //                      }
                //                 }
                //                  // }

                //             // if($statstarted != 'started'){
                // //                   $checknotify = DB::table('playingnotification')->where('matchkey',$match_key)->first();
                // //                   if(empty($checknotify)){
                // //                       if($checkmath == 22){
                // //                           $mmmmmm['matchkey'] = $match_key;
                // //                           DB::table('playingnotification')->insert($mmmmmm);
                // //                             $usersaray = array();
                // //                           $allusers = DB::table('registerusers')->select('id')->get();
                // //                           $teamssdta = DB::table('listmatches')->where('matchkey',$match_key)->select('short_name')->first();
                // //                           $msg = 'Create/Edit Your Team & Join The Contests Before The Deadline. Hurry!';
                // //                           $titleget = $teamssdta->short_name. ' Playing XI Out!';
                // //                           foreach($allusers as $users){
                // //                               $usersaray[] = $users->id;
                // //                             }
                // //                             $regIdChunk=array_chunk($usersaray,500);
                // //                             foreach($regIdChunk as $RegId){
                // //                                 // echo'hii'; die;
                // //                                 $message_status = Helpers::sendmultiplenotification($titleget,$msg,'',$RegId);
                // //                             }

                // //                       }
                // //                   }
                //             // }
                //          }
                //      }
                // }
                // showplaying latest start
                public function showplayingdata(){
                    date_default_timezone_set('Asia/Kolkata');

                    $findmatchexist = DB::table('listmatches')
                    // ->whereDate('start_date','>=',date('Y-m-d'))
                    // ->where('launch_status','launched')
                    // ->where('is_manual','!=',1)
                    // // // ->where('status','!=','completed')
                    // // ->where('second_inning','==',0)
                    // ->where( function ($qq){
                    //     $qq->where('final_status','!=','winnerdeclared')->Where('final_status','!=','IsCanceled')->Where('final_status','!=','IsAbandoned')->Where('final_status','!=','IsReviewed'); })
                    // ->get();    

                    ->whereDate('start_date','>=',date('Y-m-d', strtotime("-3 day")))
                    ->where('launch_status','launched')
                    ->where('is_manual',0)
                    ->where('status','!=','completed')
                    // ->where('second_inning',0)
                    ->where( function ($qq){
                        $qq->where('final_status','!=','winnerdeclared')->Where('final_status','!=','IsCanceled')->Where('final_status','!=','IsAbandoned'); })->get();

                    // dd( $findmatchexist);
                    


                        /*#####For Test Cron Manual of Given Match  ###*/

                        
                    $statstarted = '';
                    if(!empty($findmatchexist)){
                        foreach($findmatchexist as $val){
                                $statstarted = $val->status;
                                $match_key=$val->matchkey;
                    
                            // if($checkmath != 22){
                                    $match_type = $val->format;
                                    $getcurrentdate = date('Y-m-d H:i:s');
                                    $matchtimings1 = date('Y-m-d H:i:s', strtotime( '-30 minutes', strtotime($val->start_date)));

                                    $matchtimings1 = date('Y-m-d H:i:s', strtotime( '-60 minutes', strtotime($val->start_date)));
                                if($getcurrentdate>$matchtimings1){
                                                if($val->status != 'started'){
                                                                        $giveresresult = CricketapiController::getmatchdetails($match_key);
                                                                        if(empty($giveresresult['data'])){
                                                        $giveresresult= CricketapiController::GetLocalMatchdetails($match_key);
                                                    }
                                                        $is_Secondinning = DB :: table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->exists();

                                                            if((isset($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])) && (isset($giveresresult['data']['card']['teams']['b']['match']['playing_xi']))){

                                                            if(isset($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){


                                                                                            if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){

                                                                                                            $mynewqq = $giveresresult['data']['card']['teams']['a']['match']['playing_xi'];
                                                                                                            $teamaa = array();
                                                                                                    foreach($mynewqq as $vall1){

                                                                                                            $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->where('players.player_key',$vall1)->select('matchplayers.id','playingstatus')->first();

                                                                                                                if(!empty($getid)){
                                                                                                                    $getcurrentdate = date('Y-m-d H:i:s');
                                                                                                                    $dddjdh['playingstatus'] = 1;
                                                                                                                    $dddjdh['playingtime'] = $getcurrentdate;

                                                                                                                    DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                                                                                                                    $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1)->where('result_matches.match_key',$match_key)->where('result_matches.innings','1')->select('result_matches.id')->first();
                                                                                                                            if(!empty($findplayerhits)){
                                                                                                                                    $datahits['startingpoints']='2';
                                                                                                                                DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key)->update($datahits);
                                                                                                                                $datahitss['starting11']='1';
                                                                                                                                DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key)->update($datahitss);
                                                                                                                            }else{
                                                                                                                                //   $datahits['startingpoints']='2';
                                                                                                                                //DB::table('result_points')->insert($datahits);
                                                                                                                                //$datahitss['starting11']='1';
                                                                                                                                //DB::table('result_matches')->insert($datahitss);
                                                                                                                            }
                                                                                                            }else{
                                                                                                                $getplayer = DB::table('players')->where('player_key',$vall1)->first();
                                                                                                                if(!empty($getplayer)){
                                                                                                                    $data['matchkey']=$match_key;
                                                                                                                    $data['playerid']=$getplayer->id;
                                                                                                                    $data['role']=$getplayer->role;
                                                                                                                    $data['credit']=$getplayer->credit;
                                                                                                                    $data['name']=$getplayer->player_name;
                                                                                                                    $data['playingstatus']=1;
                                                                                                                    $result = DB::table('matchplayers')->where('matchkey',$match_key)->where('playerid',$getplayer->id)->first();
                                                                                                                    if(empty($result)){
                                                                                                                            DB::table('matchplayers')->insert($data);
                                                                                                                    }
                                                                                                                }
                                                                                                            }
                                                                                                    }
                                                                                            }
                                                                                    if($is_Secondinning){

                                                                                        if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                                                                                                        $mynewqq = $giveresresult['data']['card']['teams']['a']['match']['playing_xi'];
                                                                                                        $teamaa = array();

                                                                                                foreach($mynewqq as $vall1){
                                                                                                        $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key.'_2')->where('players.player_key',$vall1)->select('matchplayers.id','playingstatus')->first();

                                                                                                        if(!empty($getid)){
                                                                                                                $getcurrentdate = date('Y-m-d H:i:s');
                                                                                                                $dddjdh['playingstatus'] = 1;
                                                                                                                $dddjdh['playingtime'] = $getcurrentdate;

                                                                                                                DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);

                                                                                                                $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1)->where('result_matches.match_key',$match_key.'_2')->where('result_matches.innings','1')->select('result_matches.id')->first();

                                                                                                                        if(!empty($findplayerhits)){
                                                                                                                                $datahits['startingpoints']='2';
                                                                                                                            DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key.'_2')->update($datahits);
                                                                                                                            $datahitss['starting11']='1';
                                                                                                                            DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key.'_2')->update($datahitss);
                                                                                                                            // echo "done"; exit;
                                                                                                                        }else{
                                                                                                                                //   $datahits['startingpoints']='2';
                                                                                                                            //DB::table('result_points')->insert($datahits);
                                                                                                                            //$datahitss['starting11']='1';
                                                                                                                            //DB::table('result_matches')->insert($datahitss);
                                                                                                                        }
                                                                                                        }else{
                                                                                                            $getplayer = DB::table('players')->where('player_key',$vall1)->first();
                                                                                                            if(!empty($getplayer)){
                                                                                                                $data['matchkey']=$match_key.'_2';
                                                                                                                $data['playerid']=$getplayer->id;
                                                                                                                $data['role']=$getplayer->role;
                                                                                                                $data['credit']=$getplayer->credit;
                                                                                                                $data['name']=$getplayer->player_name;
                                                                                                                $data['playingstatus']=1;
                                                                                                                $result = DB::table('matchplayers')->where('matchkey',$match_key.'_2')->where('playerid',$getplayer->id)->first();
                                                                                                                if(empty($result)){
                                                                                                                        DB::table('matchplayers')->insert($data);
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                }
                                                                                        }

                                                                                    }

                                                                                }

                                                                                if(isset($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                                                                                            if(!empty($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                                                                                                    $mynewqq1 = $giveresresult['data']['card']['teams']['b']['match']['playing_xi'];

                                                                                                    foreach($mynewqq1 as $vall1z){
                                                                                                            $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->where('players.player_key',$vall1z)->select('matchplayers.id')->first();
                                                                                                            if(!empty($getid)){
                                                                                                                    $getcurrentdate = date('Y-m-d H:i:s');
                                                                                                                    $dddjdh['playingstatus'] = 1;
                                                                                                                    $dddjdh['playingtime'] = $getcurrentdate;
                                                                                                                    DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                                                                                                                    $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1z)->where('result_matches.match_key',$match_key)->where('result_matches.innings','1')->select('result_matches.id')->first();
                                                                            if(!empty($findplayerhits)){
                                                                                    $dataahitss['startingpoints']='2';
                                                                                DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key)->update($dataahitss);
                                                                                $datahitsss['starting11']='1';
                                                                                DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key)->update($datahitsss);
                                                                            }else{
                                                                                //  $dataahitss['startingpoints']='2';
                                                                                //DB::table('result_points')->insert($dataahitss);
                                                                                //$datahitsss['starting11']='1';
                                                                                //DB::table('result_matches')->insert($datahitsss);
                                                                            }
                                                                                                            }else{
                                                                                                                $getplayer = DB::table('players')->where('player_key',$vall1z)->first();
                                                                                                                if(!empty($getplayer)){
                                                                                                                    $data['matchkey']=$match_key;
                                                                                                                    $data['playerid']=$getplayer->id;
                                                                                                                    $data['role']=$getplayer->role;
                                                                                                                    $data['credit']=$getplayer->credit;
                                                                                                                    $data['name']=$getplayer->player_name;
                                                                                                                    $data['playingstatus']=1;
                                                                                                                    $result = DB::table('matchplayers')->where('matchkey',$match_key)->where('playerid',$getplayer->id)->first();
                                                                                                                    if(empty($result)){
                                                                                                                            DB::table('matchplayers')->insert($data);
                                                                                                                    }
                                                                                                                }
                                                                                                            }
                                                                                                    }
                                                                                            }
                                                                                    if($is_Secondinning){

                                                                                        if(!empty($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                                                                                                $mynewqq1 = $giveresresult['data']['card']['teams']['b']['match']['playing_xi'];
                                                                                                foreach($mynewqq1 as $vall1z){
                                                                                                        $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key.'_2')->where('players.player_key',$vall1z)->select('matchplayers.id')->first();
                                                                                                        if(!empty($getid)){
                                                                                                                $getcurrentdate = date('Y-m-d H:i:s');
                                                                                                                $dddjdh['playingstatus'] = 1;
                                                                                                                $dddjdh['playingtime'] = $getcurrentdate;
                                                                                                                DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                                                                                                                $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1z)->where('result_matches.match_key',$match_key.'_2')->where('result_matches.innings','1')->select('result_matches.id')->first();
                                                                        if(!empty($findplayerhits)){
                                                                                $dataahitss['startingpoints']='2';
                                                                            DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key.'_2')->update($dataahitss);
                                                                            $datahitsss['starting11']='1';
                                                                            DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key.'_2')->update($datahitsss);
                                                                        }else{
                                                                            //  $dataahitss['startingpoints']='2';
                                                                            //DB::table('result_points')->insert($dataahitss);
                                                                            //$datahitsss['starting11']='1';
                                                                            //DB::table('result_matches')->insert($datahitsss);
                                                                        }
                                                                                                        }else{

                                                                                                            $getplayer = DB::table('players')->where('player_key',$vall1z)->first();
                                                                                                            if(!empty($getplayer)){
                                                                                                                $data['matchkey']=$match_key.'_2';
                                                                                                                $data['playerid']=$getplayer->id;
                                                                                                                $data['role']=$getplayer->role;
                                                                                                                $data['credit']=$getplayer->credit;
                                                                                                                $data['name']=$getplayer->player_name;
                                                                                                                $data['playingstatus']=1;
                                                                                                                $result = DB::table('matchplayers')->where('matchkey',$match_key.'_2')->where('playerid',$getplayer->id)->first();
                                                                                                                if(empty($result)){
                                                                                                                        DB::table('matchplayers')->insert($data);
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                }
                                                                                        }


                                                                                    }
                                                                                    }

                                                                    if(!empty($mynewqq) && !empty($mynewqq1)){
                                                                                        $newplaying_xi= array_merge($mynewqq1,$mynewqq);
                                                                                        $getplayers = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->select('players.player_key','matchplayers.id')->get();
                                                                                        if(!empty($getplayers)){
                                                                                            $i=0;
                                                                                            foreach($getplayers as $players){
                                                                                                if(in_array($players->player_key, $newplaying_xi)){
                                                                                                    $datas['playingstatus']=1;
                                                                                                                DB::table('matchplayers')->where('id',$players->id)->update($datas);
                                                                                                }else{
                                                                                                    $datas['playingstatus']=0;
                                                                                                                DB::table('matchplayers')->where('id',$players->id)->update($datas);
                                                                                                }
                                                                                            $i++;
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                    if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                                                                                $playingstat['playingstatus'] = '1';
                                                                                    DB::table('listmatches')->where('matchkey',$match_key)->update($playingstat);
                                                                                        $is_Secondinning11 = DB :: table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->exists();
                                                                                        if($is_Secondinning11){
                                                                                            $playingstat['playingstatus'] = '1';
                                                                                                DB::table('listmatches')->where('matchkey',$match_key.'_2')->update($playingstat);
                                                                                        }
                                                                                    }

                                                    }

                                                }

                                    }
                            // }
                            // if($statstarted != 'started'){
                    //                  $checknotify = DB::table('playingnotification')->where('matchkey',$match_key)->first();
                    //                  if(empty($checknotify)){
                    //                      if($checkmath == 22){
                    //                          $mmmmmm['matchkey'] = $match_key;
                    //                          DB::table('playingnotification')->insert($mmmmmm);
                    //                             $usersaray = array();
                    //                          $allusers = DB::table('registerusers')->select('id')->get();
                    //                          $teamssdta = DB::table('listmatches')->where('matchkey',$match_key)->select('short_name')->first();
                    //                          $msg = 'Create/Edit Your Team & Join The Contests Before The Deadline. Hurry!';
                    //                          $titleget = $teamssdta->short_name. ' Playing XI Out!';
                    //                          foreach($allusers as $users){
                    //                              $usersaray[] = $users->id;
                    //                             }
                    //                             $regIdChunk=array_chunk($usersaray,500);
                    //                             foreach($regIdChunk as $RegId){
                    //                                 // echo'hii'; die;
                    //                                 $message_status = Helpers::sendmultiplenotification($titleget,$msg,'',$RegId);
                    //                             }

                    //                      }
                    //                  }
                            // }
                            }
                            }
                            return 'done';
                }
                // show playing latest end
                        public function importplayers($getdetails){
                            if(!empty($getdetails)){
                                $matchkikey = $getdetails['data']['card']['key'];
                                if(isset($getdetails['data']['card']['teams']['a']['match']['players']) && (isset($getdetails['data']['card']['teams']['b']['match']['players']))){
                                    $team1players = $getdetails['data']['card']['teams']['a']['match']['players'];
                                    $team2players = $getdetails['data']['card']['teams']['b']['match']['players'];
                                    // team details update//
                                    $team1key = $getdetails['data']['card']['teams']['a']['key'];
                                    $team2key = $getdetails['data']['card']['teams']['b']['key'];
                                
                                    if((!empty($team1players)) && (!empty($team2players))){
                                        if(!empty($team1players)){
                                            foreach($team1players as $players1){
                                                $playerkey = $players1;
                                                // insert players details which we get from api//
                                                $findmatchexist = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                                                if(!empty($findmatchexist)){
                                                    $findp1 = DB::table('playerdetails')->where('player_key',$players1)->first();
                                                    $findplayerexist = DB::table('players')->where('player_key',$players1)->where('team',$findmatchexist->id)->first();
                                                    $p_name = $data['player_name'] = $getdetails['data']['card']['players'][$players1]['fullname'];
                                                    $data['player_key'] = $playerkey;
                                                    $plaerdetailsdata['fullname'] = $getdetails['data']['card']['players'][$players1]['fullname'];
                                                    $plaerdetailsdata['player_key'] = $playerkey;
                                                    if(empty($findplayerexist)){
                                                        $data['team'] = $findmatchexist->id;
                                                        if($getdetails['data']['card']['players'][$players1]['seasonal_role']==""){
                                                            $data['role'] = 'allrounder';
                                                        }
                                                        else{
                                                            $data['role'] =  $getdetails['data']['card']['players'][$players1]['seasonal_role'];
                                                        }
                                                        $playerid = DB::table('players')->insertGetId($data);
                                                        $credit=8.5;
                                                    }
                                                    else{
                                                        $p_name = $findplayerexist->player_name;
                                                        $playerid = $findplayerexist->id;
                                                        $credit = $findplayerexist->credit;
                                                        $data['role'] = $findplayerexist->role;
                                                        $getdetails['data']['card']['players'][$players1]['seasonal_role']= $findplayerexist->role;
                                                    }
                                                    /* insert in player details table*/
                                                    if(empty($findp1)){
                                                        DB::table('playerdetails')->insert($plaerdetailsdata);
                                                    }
                                                    // insert players for a match//
                                                    $findplayer1entry = DB::table('matchplayers')->where('matchkey',$matchkikey)->where('playerid',$playerid)->first();
                                                    if(empty($findplayer1entry)){
                                                        $matchplayerdata['matchkey'] = $matchkikey;
                                                        $matchplayerdata['playerid'] = $playerid;
                                                        $matchplayerdata['role'] = $data['role'];
                                                        $matchplayerdata['name'] = $p_name;
                                                        $matchplayerdata['credit'] = $credit;
                                                        DB::table('matchplayers')->insert($matchplayerdata);
                                                    }
                                                }
                                            }
                                        }
                                        if(!empty($team2players)){
                                            foreach($team2players as $players2){
                                                $playerkey2 = $players2;
                                                $playerid="";
                                                $findplayer2exist=array();
                                                $data=array();
                                                $team2key = $getdetails['data']['card']['teams']['b']['key'];
                                                $findmatchexist = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                                if(!empty($findmatchexist)){
                                                    $findp2 = DB::table('playerdetails')->where('player_key',$players2)->first();
                                                    $findplayer2exist = DB::table('players')->where('player_key',$players2)->where('team',$findmatchexist->id)->first();
                                                    $p_name1 = $data['player_name'] = $getdetails['data']['card']['players'][$players2]['fullname'];
                                                    $data['player_key'] = $playerkey2;
                                                    $plaerdetailsdata2['fullname'] = $getdetails['data']['card']['players'][$players2]['fullname'];
                                                    $plaerdetailsdata2['player_key'] = $playerkey2;
                                                    if(empty($findplayer2exist)){
                                                        $data['team'] = $findmatchexist->id;
                                                        if($getdetails['data']['card']['players'][$players2]['seasonal_role']==""){
                                                            $data['role'] =  'allrounder';
                                                        }else{
                                                            $data['role']=$getdetails['data']['card']['players'][$players2]['seasonal_role'];
                                                        }
                                                        $playerid =  DB::table('players')->insertGetId($data);
                                                        $credit=8.5;
                                                    }
                                                    else{
                                                        $p_name1 = $findplayer2exist->player_name;
                                                        $playerid = $findplayer2exist->id;
                                                        $credit = $findplayer2exist->credit;
                                                        $getdetails['data']['card']['players'][$players2]['seasonal_role']= $findplayer2exist->role;
                                                        $data['role'] =  $findplayer2exist->role;
                                                    }
                                                    
                                                    /* insert in player details table*/
                                                    if(empty($findp2)){
                                                        DB::table('playerdetails')->insert($plaerdetailsdata2);
                                                    }
                                                    $findplayer2entry = DB::table('matchplayers')->where('matchkey',$matchkikey)->where('playerid',$playerid)->first();
                                                    if(empty($findplayer2entry)){
                                                        $matchplayerdata['matchkey'] = $matchkikey;
                                                        $matchplayerdata['playerid'] = $playerid;
                                                        if($data['role']!=""){
                                                            $matchplayerdata['role'] = $data['role'];
                                                        }
                                                        $matchplayerdata['name'] = $p_name1;
                                                        $matchplayerdata['credit'] = $credit;
                                                        DB::table('matchplayers')->insert($matchplayerdata);
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                        public function update_results_of_matches_new(){
        
            date_default_timezone_set('Asia/Kolkata');

            $ldate = date('Y-m-d', strtotime("-10 day"));
            // $findmatchexist = DB::table('listmatches')->select('start_date','id','matchkey','format')
            $findmatchexist = DB::table('listmatches')
            ->whereDate('start_date','>=',$ldate)
            ->where('launch_status','launched')
            ->where('is_manual','!=',1)
            // // ->where('status','!=','completed')
            // ->where('second_inning','==',0)
            ->where( function ($qq){
                $qq->where('final_status','!=','winnerdeclared')->Where('final_status','!=','IsCanceled')->Where('final_status','!=','IsAbandoned')
                ->Where('final_status','!=','IsReviewed')
                ; })
            ->get();


            // dd($findmatchexist);
            // Log::info('update_results_of_matches '.print_r($findmatchexist, 1));
             //   echo"<pre>"; print_r($findmatchexist); die();
                //  $this->getscoresupdates('c.match.ht_vs_td.6107b');
                //  $this->getscoresupdates('c.match.mtb_vs_is.12f96');
                //  die();

                
                if(!empty($findmatchexist)){
                    foreach($findmatchexist as $val){
                        $match_type = $val->format;
                        $getcurrentdate = date('Y-m-d H:i:s');
                        $matchtimings = date('Y-m-d H:i:s', strtotime($val->start_date));
                        if($getcurrentdate>$matchtimings){
                            $match_key=$val->matchkey;
                    //      echo $match_key;
                            $this->getscoresupdates($match_key);
                            // $data =array( 
                            //  'match_key' => $match_key, 
                            //  );
                            // Getscoresupdates::dispatch($data);
                        }
                    }
                }
                $this->joininfodeletedata();
            return 21;
        }

        public function getscoresupdates($match_key){

            $findmatchtype = DB::table('listmatches')->where('matchkey',$match_key)->select('format','short_name','series')->first();
            
            $giveresresult = CricketapiController::getmatchdetails($match_key);
           
            if(empty($giveresresult['data'])){
                $giveresresult= CricketapiController::GetLocalMatchdetails($match_key);
            }
                                        // echo 1; exit;
                            if(empty($giveresresult['data'])) {
                            // print_r($giveresresult); exit;
                              $giveresresult = array();
                              $giveresresult = CricketapiController::GetLocalMatchdetails($match_key);
                              // if($match_key=='engire_2020_one-day_01') { echo '<pre>'; print_r($giveresresult); exit; }
            
                            }
            
                            // var_dump($giveresresult);exit;
            
                            $findmatchtype = DB::table('listmatches')->where('matchkey',$match_key)->select('format','series','second_inning','short_name','final_status')->first();
            
                            if($findmatchtype->second_inning == 1){
                            $giveresresult = array();
                            }
                          if(!empty($giveresresult)){
            
                            $mainarrayget = $giveresresult['data']['card'];
                            // var_dump($mainarrayget);exit;
            
            
                            $data_matchruns['matchkey'] = $match_key;
            
            
                        $secondInningBattingTeam = '';
                        $secondInningBattingTeam_key = '';
                        $secondInningBowlingTeam = '';
                        $secondInningBowlingTeam_key = '';
                        if(!empty($mainarrayget['toss'])){
                            $toss_won = $mainarrayget['toss']['won'];
                            $toss_decision = $mainarrayget['toss']['decision'];
            
            
                            if($toss_won == 'a'){
                              if($toss_decision == 'bat'){
                                $secondInningBattingTeam = 'b';
                                $secondInningBowlingTeam = 'a';
                              }
                              if($toss_decision == 'bowl'){
                                $secondInningBattingTeam = 'a';
                                $secondInningBowlingTeam = 'b';
                              }
                            }else{
                              if($toss_decision == 'bat'){
                                $secondInningBattingTeam = 'a';
                                $secondInningBowlingTeam = 'b';
                              }
                              if($toss_decision == 'bowl'){
                                $secondInningBattingTeam = 'b';
                                $secondInningBowlingTeam = 'a';
                              }
                            }
            
            
                        }
            
                        if(!empty($mainarrayget['teams'])){
                          foreach($mainarrayget['teams'] as $tp_val => $tp_key){
                            if($tp_val === 'a'){
                              $data_matchruns['teams1'] = $tp_key['name'];
                              if($secondInningBattingTeam == 'a'){
                                  $secondInningBattingTeam_key = $tp_key['key'];
                              }
                              if($secondInningBowlingTeam == 'a'){
                                  $secondInningBowlingTeam_key = $tp_key['key'];
                              }
                            }else if($tp_val === 'b'){
                                $data_matchruns['teams2'] = $tp_key['name'];
                                if($secondInningBattingTeam == 'b'){
                                    $secondInningBattingTeam_key = $tp_key['key'];
                                }
                                if($secondInningBowlingTeam == 'b'){
                                    $secondInningBowlingTeam_key = $tp_key['key'];
                                }
            
                            }
            
                          }
                        }
            
            
            
                        // echo $secondInningBowlingTeam_key; exit;
            
                        if(!empty($mainarrayget['innings'])){
                          foreach($mainarrayget['innings'] as $in_val => $in_key){
                            if(strpos($in_val, "a") !== false){
                                $data_matchruns['runs1'] = $in_key["runs"];
                                $data_matchruns['overs1'] = $in_key["overs"];
                                $data_matchruns['wickets1'] =  $in_key["wickets"];
                            }else if(strpos($in_val, "b") !== false){
                                $data_matchruns['runs2'] = $in_key["runs"];
                                $data_matchruns['overs2'] = $in_key["overs"];
                                $data_matchruns['wickets2'] =  $in_key["wickets"];
                            }
            
                          }
                        }
            
                        if(!empty($mainarrayget['msgs'])){
                          $data_matchruns['winning_status'] = $mainarrayget['msgs']['result'];
                        }
            
                        if(!empty($mainarrayget['start_date'])){
                          // $data_matchruns['match_time'] = $mainarrayget['start_date']['iso'];
                        }
            
                        $db_match_runs = DB::table('matchruns')->where('matchkey',$match_key)->first();
            
                        if(!empty($db_match_runs)){
                          // $data_matchruns['sport_type']
                        DB::table('matchruns')->where('matchkey',$match_key)->update($data_matchruns);
                        }else{
                        DB::table('matchruns')->insert($data_matchruns);
                        }
            
                        $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                        if(!empty($findIsSecondInning)){
                            $data_matchruns['matchkey'] = $match_key."_2";
                    //      echo $data_matchruns['matchkey'];
                              $db_match_runs = DB::table('matchruns')->where('matchkey',$match_key."_2")->first();
            
                              if(!empty($db_match_runs)){
                              DB::table('matchruns')->where('matchkey',$match_key."_2")->update($data_matchruns);
                              }else{
                              DB::table('matchruns')->insert($data_matchruns);
                              }
            
                        }
            
            
            
            
            
                            $getmtdatastatus['status'] = $mainarrayget['status'];
            
                             if($getmtdatastatus['status']=='completed' && $findmatchtype->final_status != 'winnerdeclared'){
                              $getmtdatastatus['final_status'] = 'IsReviewed';
            
                                $mobiArr= ['9410154274','7906474823','9720671771','9756265968'];
                                foreach($mobiArr as $newVal){
                                    $seriesNM = DB::table('series')->where('id',$findmatchtype->series)->select('name')->first();
                                    $nameOfSeries = ($seriesNM) ? $seriesNM->name : '';
                                    $message = 'Kindly Review & Declare the Match -'. $findmatchtype->short_name .'.
                                    Series - '. $nameOfSeries .'  Time :- '.date('Y-m-d H:i:s');
                                //  Helpers::sendTextSmsNew($message,$newVal);
                            }
                        }
                            // if($mainarrayget['data_review_checkpoint']=='post-match-validated'){
                            //   $getmtdatastatus['is_verified'] = 1;
                            // }
                            // print_r($getmtdatastatus); exit;
                            DB::table('listmatches')->where('matchkey',$match_key)->update($getmtdatastatus);
            
                            $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                            if(!empty($findIsSecondInning)){
            
                                DB::table('listmatches')->where('matchkey',$match_key."_2")->update($getmtdatastatus);
            
                            }
                            $findteams = $mainarrayget['teams'];
                            $finalplayingteams = array();
                            if(!empty($findteams)){
                              foreach($findteams as $tp){
                                $findpl = $tp['match']['playing_xi'];
                                if(!empty($findpl)){
                                  foreach($findpl as $fl){
                                      if(($match_key == 'bblt20_2020_e' || $match_key == 'bblt20_2020_k' || $match_key == 'bblt20_2020_c')){
                                        // $finalplayingteams[] = 'a_ross';
                                    } else {
            
                                        $finalplayingteams[] = $fl;
                                    }
                                  }
                                }
                              }
                            }
            
            
                            if(count($finalplayingteams)>=15) {
                            $giveres = $mainarrayget['players'];
                            $matchplayers = DB::table('matchplayers')->join('players','players.id','=','matchplayers.playerid')->where('matchkey',$match_key)->select('matchplayers.*','players.player_key','players.role as playerrole')->get();
                            // print_r($matchplayers); exit;
                            if(!empty($matchplayers)){
                              DB::table('result_matches')->where('match_key', $match_key)->delete();
            
                              $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                              if(!empty($findIsSecondInning)){
            
                                DB::table('result_matches')->where('match_key', $match_key."_2")->delete();
            
                              }
            
                              foreach($matchplayers as $player2){
                              $pid = $player2->playerid;
            
                              $datasv = array();
            
                              $playr = DB::table('players')->where('id',$pid)->select('player_key')->first();
                              $pact_name = $player2->player_key;
            
            
                              $datasv['match_key'] =$match_key;
                                  $datasv['player_key'] =$pact_name;
                                  $datasv['player_id'] =$pid;
                                  $datasv['innings'] =1;
                                  $datasv['starting11']=1;
            
            
                              $find_starting11 = DB::table('result_matches')->where('match_key', $match_key)->where('player_key',$pact_name)->first();
                              if(empty($find_starting11)) {
                                DB::table('result_matches')->insert($datasv);
                              } else {
                                // $datasv['runouts'] = 0;
                                // $datasv['runout_thrower'] = 0;
                                // $datasv['runout_catcher'] = 0;
                                DB::table('result_matches')->where('match_key', $match_key)->where('player_key',$pact_name)->update($datasv);
                              }
            
            
                              $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                              if(!empty($findIsSecondInning)){
            
                              $find_starting11 = DB::table('result_matches')->where('match_key', $match_key."_2")->where('player_key',$pact_name)->first();
                                    $datasv['match_key'] =$match_key."_2";
                              if(empty($find_starting11)) {
                                DB::table('result_matches')->insert($datasv);
                              } else {
                                // $datasv['runouts'] = 0;
                                // $datasv['runout_thrower'] = 0;
                                // $datasv['runout_catcher'] = 0;
                                DB::table('result_matches')->where('match_key', $match_key."_2")->where('player_key',$pact_name)->update($datasv);
                              }
                            }
            
                            }
            
                            $lbwarray = array(); // new points system
                            foreach($matchplayers as $player){
                              $pid = $player->playerid;
            
                              $datasv = array();
            
                              $playr = DB::table('players')->where('id',$pid)->select('player_key')->first();
                              $pact_name = $player->player_key;
            
                              $datasv['match_key'] =$match_key;
                                  $datasv['player_key'] =$pact_name;
                                  $datasv['player_id'] =$pid;
                                  $datasv['innings'] =1;
                                  $datasv['starting11']=1;
            
            
                              $find_starting11 = DB::table('result_matches')->where('match_key', $match_key)->where('player_key',$pact_name)->first();
                              if(empty($find_starting11)) {
                                DB::table('result_matches')->insert($datasv);
                              } else {
                                // $datasv['runouts'] = 0;
                                // $datasv['runout_thrower'] = 0;
                                // $datasv['runout_catcher'] = 0;
                                DB::table('result_matches')
                                ->where('match_key', $match_key)->where('player_key',$pact_name)->update($datasv);
                              }
            
                              $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                              if(!empty($findIsSecondInning)){
            
                              $find_starting11 = DB::table('result_matches')->where('match_key', $match_key."_2")->where('player_key',$pact_name)->first();
                                    $datasv['match_key'] =$match_key."_2";
                              if(empty($find_starting11)) {
                                DB::table('result_matches')->insert($datasv);
                              } else {
                                // $datasv['runouts'] = 0;
                                // $datasv['runout_thrower'] = 0;
                                // $datasv['runout_catcher'] = 0;
                                DB::table('result_matches')->where('match_key', $match_key."_2")->where('player_key',$pact_name)->update($datasv);
                              }
            
                            }
            
                              if(isset($giveres[$pact_name]['match']['innings'])){
                                $inning = $giveres[$pact_name]['match']['innings'];
            
                              if(!empty($inning)){
                                $k=1;
                                foreach($inning as $keyin => $innings){
            
                                  if(isset($inning[$keyin])) {
                                  $datasv=array();
                                  $hitterarray = array();
                                  $throwerarray = array();
                                  $runout_direct_hit = array();
                                  //starting player points//
                                  $catch = 0;$runouts = 0;$stumbed = 0;$batdots = 0;$balldots = 0;$six = 0;$runs = 0;$fours = 0;$miletone_run = 0;$bball = 0;
                                  $strike = 0;$acstrike = 0;$grun = 0;$balls = 0;$bballs = 0;$maiden_over = 0;$wicket = 0;$extra = 0;$overs = 0;
                                  $economy = 0;$duck = 0;$mile_wicket=0;
                                  $datasv = array();
                                  // if($k==1){
                                    if(in_array($pact_name,$finalplayingteams)){
                                      $datasv['starting11']=1;
                                    }
                                    else{
                                      $datasv['starting11'] = 0;
                                      $starting11=0;
                                    }
                                  // }
                                  //fielding points//
                                  $fielding = $inning[$keyin]['fielding'];
                                  if(isset($fielding['catches'])){
                                    $datasv['catch'] = $catch = $catch + $fielding['catches'];
                                  }
            
                                  if(isset($fielding['runouts'])){
                                    // $datasv['runouts'] = 0;
                                    // $datasv['runout_thrower'] = 0;
                                    // $datasv['runout_catcher'] = 0;
                                  }
                                  if(isset($fielding['stumbeds'])){
                                    $datasv['stumbed'] = $stumbed = $stumbed + $fielding['stumbeds'];
                                  }
                                  //batting fields//
                                  $batting = $inning[$keyin]['batting'];
                                  if((!empty($batting))){
                                    if(isset($batting['strike_rate'])){
                                      $datasv['batting'] = 1;
                                      $datasv['strike_rate'] = $batting['strike_rate'];
                                    }
                                    else{
                                      $datasv['batting'] = 0;
                                    }
                                  }
            
                                  if(isset($batting['dots'])){
                                    $datasv['battingdots'] = $batdots = $batdots + $batting['dots'];
                                  }
                                  if(isset($batting['sixes'])){
                                    $datasv['six'] = $six = $six + $batting['sixes'];
                                  }
                                  if(isset($batting['runs'])){
                                    $datasv['runs'] = $runs = $runs +  $batting['runs'];
                                  }
                                  if(isset($batting['fours'])){
                                    $datasv['fours'] = $fours = $fours + $batting['fours'];
                                  }
                                  if(isset($batting['balls'])){
                                    $datasv['bball'] = $bball = $bball + $batting['balls'];
                                  }
                                  //duck out//
                                  $datasv['duck'] = 0;
            
                                  if(isset($batting['dismissed'])){
                                    if($player->playerrole!='bowler'){

                                        
                                      if(($runs == 0) && ($batting['dismissed'] == 1 && $batting['out_str'] != 'Absent hurt')){
                                        $datasv['duck'] = $duck = 1;


                                      }
                                    }else{
                                      $datasv['duck'] = $duck = 0;
                                    }
                                    if($batting['dismissed'] == 1){
                                      $datasv['out_str'] = $batting['out_str'];
                                    }else{
                                      $datasv['out_str'] = 'not out';
                                    }
                                  }
            
            
                                  /*if($batting['ball_of_dismissed']['wicket_type']=='runout') {
                                     if(!empty($batting['ball_of_dismissed']['other_fielder'])) {
                                       $run_thrower = $batting['ball_of_dismissed']['other_fielder'];
                                       $find_thrower_player = DB::table('result_matches')->where('player_key',$run_thrower)->where('match_key',$match_key)->where('innings',$k)->select('id')->first();
                                       if(!empty($find_thrower_player)){
                                         //$data_runout_thrower['runouts'] = $1;
                                         //DB::table('result_matches')->where('id',$findplayerex->id)->update($datasv);
                                       }
                                     } else {
            
                                     }
                                    }*/
            
                                    if(isset($batting['ball_of_dismissed'])){
                                    $d_smm = $batting['ball_of_dismissed'];
                                    if($batting['ball_of_dismissed']['wicket_type']=='runout'){
                                      if(!empty($d_smm['other_fielder'])) {
                                        if(isset($d_smm['other_fielder'])){
                                          if($d_smm['other_fielder']!=""){
                                            $throwerarray[] = $d_smm['other_fielder'].'$$$$'.$keyin;
                                          }
                                        }
                                        if(isset($d_smm['fielder'])){
                                          if(isset($d_smm['fielder']['key'])){
                                            $hitterarray[] = $d_smm['fielder']['key'].'$$$$'.$keyin;
            
                                          }
                                        }
                                      } else {
                                        $runout_direct_hit[] = $d_smm['fielder']['key'].'$$$$'.$keyin;
                                      }
                                    }else if($batting['ball_of_dismissed']['wicket_type']=='lbw' || $batting['ball_of_dismissed']['wicket_type']=='bowled'){ // new point system
            
                                          if(isset($d_smm['bowler'])){
                                            if(isset($d_smm['bowler']['key'])){
                                              $lbwarray[] = $d_smm['bowler']['key'].'$$$$'.$keyin;
            
                                            }
                                          }
            
                                    }
                                  }
                                  //bowling fields//
                                  $bowling = $inning[$keyin]['bowling'];
                                  if(!empty($bowling)){
                                    $datasv['bowling'] = 1;
                                    $datasv['economy_rate'] = $bowling['economy'];
                                  }
                                  if(isset($bowling['runs'])){
                                    $datasv['grun'] = $grun = $grun + $bowling['runs'];
                                  }
                                  if(isset($bowling['dots'])){
                                    $datasv['balldots'] = $balldots = $balldots + $bowling['dots'];
                                  }
            
                                  if(isset($bowling['balls'])){
                                    $datasv['balls'] = $balls = $balls + $bowling['balls'];
                                  }
                                  if(isset($bowling['maiden_overs'])){
                                    $datasv['maiden_over'] = $maiden_over = $maiden_over + $bowling['maiden_overs'];
                                  }
                                  if(isset($bowling['wickets'])){
                                    $datasv['wicket'] = $wicket = $wicket + $bowling['wickets'];
                                  }
                                  if(isset($bowling['extras'])){
                                    $datasv['extra'] = $extra = $extra + $bowling['extras'];
                                  }
                                  if(isset($bowling['overs'])){
                                    $datasv['overs'] = $overs = $overs + $bowling['overs'];
                                  }
                                  $datasv['match_key'] =$match_key;
                                  $datasv['player_key'] =$pact_name;
                                  $datasv['player_id'] =$pid;
                                  $datasv['innings'] =$keyin;
            
                                  $findplayerex = DB::table('result_matches')
                                  ->where('player_key',$pact_name)->where('match_key',$match_key)->where('innings',$keyin)->select('*')->first();
            
                                  if(!empty($findplayerex)){
                                    DB::table('result_matches')->where('id',$findplayerex->id)->update($datasv);
                                  }else{
                                    DB::table('result_matches')->insert($datasv);
                                  }
                                  //update points//
            
                                  $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
            
                                  if(!empty($findIsSecondInning)){
            
                                    $findTeamId_batting = DB::table('teams')->where('team_key',$secondInningBattingTeam_key)->first();
            
                                    $findPlayerExist_db_batting = DB::table('players')
                                    ->join('matchplayers' , 'matchplayers.playerid' , '=' , 'players.id')
->where('matchplayers.player_key' , $pact_name)
->where('matchplayers.matchkey' , $match_key)
                                    // ->where('player_key',$pact_name)
                                    ->where('players.team',$findTeamId_batting->id)->first();
            
                                    // $findBattingPlayer = DB::table('matchplayers')
                                    if(!empty($findPlayerExist_db_batting)){
                                      $findplayerex = DB::table('result_matches')->where('player_key',$pact_name)->where('match_key',$match_key."_2")->where('innings',$keyin)->select('*')->first();
                                      $datasv['match_key'] =$match_key."_2";
                                      if(!empty($findplayerex)){
                                        DB::table('result_matches')->where('id',$findplayerex->id)->update([
                                          'match_key' => $match_key."_2",
                                          'player_key' => $pact_name,
                                          'player_id' => $pid,
                                          'innings'=> $keyin,
                                          'starting11' => $datasv['starting11'],
                                          'batting' => $datasv['batting'],
                                          'strike_rate' => isset($datasv['strike_rate']) ? $datasv['strike_rate'] : '',
                                          'battingdots' => isset($datasv['battingdots']) ? $datasv['battingdots'] : '',
                                          'six' => isset($datasv['six']) ? $datasv['six'] : '',
                                          'runs' => isset($datasv['runs']) ? $datasv['runs'] : '',
                                          'fours' => isset($datasv['fours']) ? $datasv['fours'] : '',
                                          'bball' => isset($datasv['bball']) ? $datasv['bball'] : '',
                                          'duck' => isset($datasv['duck']) ? $datasv['duck'] : '',
                                          'out_str' => isset($datasv['out_str']) ? $datasv['out_str'] : ''
                                        ]);
                                      }else{
                                        DB::table('result_matches')->insert([
                                          'match_key' => $match_key."_2",
                                          'player_key' => $pact_name,
                                          'player_id' => $pid,
                                          'innings'=> $keyin,
                                          'starting11' => $datasv['starting11'],
                                          'batting' => $datasv['batting'],
                                          'strike_rate' => isset($datasv['strike_rate']) ? $datasv['strike_rate'] : '',
                                          'battingdots' => isset($datasv['battingdots']) ? $datasv['battingdots'] : '',
                                          'six' => isset($datasv['six']) ? $datasv['six'] : '',
                                          'runs' => isset($datasv['runs']) ? $datasv['runs'] : '',
                                          'fours' => isset($datasv['fours']) ? $datasv['fours'] : '',
                                          'bball' => isset($datasv['bball']) ? $datasv['bball'] : '',
                                          'duck' => isset($datasv['duck']) ? $datasv['duck'] : '',
                                          'out_str' => isset($datasv['out_str']) ? $datasv['out_str'] : ''
                                        ]);
                                      }
                                    }
            
                                    $findTeamId_bowling = DB::table('teams')->where('team_key',$secondInningBowlingTeam_key)->first();
            
                                    // $findPlayerExist_db_bowling = DB::table('players')->where('player_key',$pact_name)->where('team',$findTeamId_bowling->id)->first();
            
                                    $findPlayerExist_db_bowling = DB::table('players')
                                    ->join('matchplayers' , 'matchplayers.playerid' , '=' , 'players.id')
->where('matchplayers.player_key' , $pact_name)
->where('matchplayers.matchkey' , $match_key)
                                    // ->where('player_key',$pact_name)
                                    ->where('players.team',$findTeamId_bowling->id)->first();

                                    /*if($pact_name=='c.player.richie_richards.94ffb') {
                                        print_r($findPlayerExist_db_bowling); exit;
                                    }*/
            
                                    if(!empty($findPlayerExist_db_bowling)){
            
                                      $findplayerex = DB::table('result_matches')->where('player_key',$pact_name)->where('match_key',$match_key."_2")->where('innings',$keyin)->select('*')->first();
                                      $datasv['match_key'] =$match_key."_2";
                                      if(!empty($findplayerex)){
                                        DB::table('result_matches')->where('id',$findplayerex->id)->update([
                                          'match_key' => $match_key."_2",
                                          'player_key' => $pact_name,
                                          'player_id' => $pid,
                                          'innings'=> $keyin,
                                          'starting11' => $datasv['starting11'],
                                          'catch' => isset($datasv['catch']) ? $datasv['catch'] : '',
                                          'stumbed' => isset($datasv['stumbed']) ? $datasv['stumbed'] : '',
                                          'bowling' => isset($datasv['bowling']) ? $datasv['bowling'] : '',
                                          'economy_rate' => isset($datasv['economy_rate']) ? $datasv['economy_rate'] : '',
                                          'grun' => isset($datasv['grun']) ? $datasv['grun'] : '',
                                          'balldots' => isset($datasv['balldots']) ? $datasv['balldots'] : '',
                                          'balls' => isset($datasv['balls']) ? $datasv['balls'] : '',
                                          'maiden_over' => isset($datasv['maiden_over']) ? $datasv['maiden_over'] : '',
                                          'wicket' => isset($datasv['wicket']) ? $datasv['wicket'] : '',
                                          'extra' => isset($datasv['extra']) ? $datasv['extra'] : '',
                                          'overs' => isset($datasv['overs']) ? $datasv['overs'] : '',
                                         ]);
                                      }else{
                                        DB::table('result_matches')->insert([
                                          'match_key' => $match_key."_2",
                                          'player_key' => $pact_name,
                                          'player_id' => $pid,
                                          'innings'=> $keyin,
                                          'starting11' => $datasv['starting11'],
                                          'catch' => isset($datasv['catch']) ? $datasv['catch'] : '',
                                          'stumbed' => isset($datasv['stumbed']) ? $datasv['stumbed'] : '',
                                          'bowling' => isset($datasv['bowling']) ? $datasv['bowling'] : '',
                                          'economy_rate' => isset($datasv['economy_rate']) ? $datasv['economy_rate'] : '',
                                          'grun' => isset($datasv['grun']) ? $datasv['grun'] : '',
                                          'balldots' => isset($datasv['balldots']) ? $datasv['balldots'] : '',
                                          'balls' => isset($datasv['balls']) ? $datasv['balls'] : '',
                                          'maiden_over' => isset($datasv['maiden_over']) ? $datasv['maiden_over'] : '',
                                          'wicket' => isset($datasv['wicket']) ? $datasv['wicket'] : '',
                                          'extra' => isset($datasv['extra']) ? $datasv['extra'] : '',
                                          'overs' => isset($datasv['overs']) ? $datasv['overs'] : '',
                                        ]);
                                      }
                                }
                              }
            
            
            
                                  if(!empty($hitterarray)){ //print_r($hitterarray);
                                    foreach($hitterarray as $hr){
                                      $dplay = array();
                                      $dplay['match_key'] =$match_key;
                                      $explodarr = explode('$$$$',$hr);
                                      $dplay['player_key'] =$explodarr[0];
                                      $dplay['innings'] =$explodarr[1];
            
                                      $findplayenewentry = DB::table('result_matches')
                                      ->where('player_key',$dplay['player_key'])->where('match_key',$match_key)->where('innings',$dplay['innings'])->select('id','hitter')->first();
                                      if(!empty($findplayenewentry)){
                                        $dplay['hitter'] = $findplayenewentry->hitter+1;
                                        DB::table('result_matches')->where('id',$findplayenewentry->id)->update($dplay);
                                      }
            
                            $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                            if(!empty($findIsSecondInning)){
                                  $findTeamId_bowling = DB::table('teams')->where('team_key',$secondInningBowlingTeam_key)->first();
                                  $findPlayerExist_db_bowling = DB::table('players')->where('player_key',$dplay['player_key'])->where('team',$findTeamId_bowling->id)->first();
                                  if(!empty($findPlayerExist_db_bowling)){
                                    $dplay['match_key'] =$match_key."_2";
                                    $findplayenewentry = DB::table('result_matches')->where('player_key',$dplay['player_key'])->where('match_key',$match_key."_2")->where('innings',$dplay['innings'])->select('id','hitter')->first();
                                    if(!empty($findplayenewentry)){
                                      $dplay['hitter'] = $findplayenewentry->hitter+1;
                                      DB::table('result_matches')->where('id',$findplayenewentry->id)->update($dplay);
                                    }
                                  }
                              }
            
                                    }
                                  }
            
                                  if(!empty($throwerarray)){ //print_r($throwerarray);
                                    foreach($throwerarray as $hr){
                                      $dplay = array();
                                      $dplay['match_key'] =$match_key;
                                      $explodarr = explode('$$$$',$hr);
                                      $dplay['player_key'] =$explodarr[0];
                                      $dplay['innings'] =$explodarr[1];
                                      // print_r($dplay); exit;
                                      $findplayenewentry = DB::table('result_matches')
                                      ->where('player_key',$dplay['player_key'])->where('match_key',$match_key)->where('innings',$dplay['innings'])->select('id','thrower')->first();
                                      // print_r($findplayenewentry); exit;
                                      if(!empty($findplayenewentry)){
                                        $dplay['thrower'] = $findplayenewentry->thrower+1;
                                        DB::table('result_matches')->where('id',$findplayenewentry->id)->update($dplay);
                                      }
            
                              $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                              if(!empty($findIsSecondInning)){
                                    $findTeamId_bowling = DB::table('teams')->where('team_key',$secondInningBowlingTeam_key)->first();
                                    $findPlayerExist_db_bowling = DB::table('players')->where('player_key',$dplay['player_key'])->where('team',$findTeamId_bowling->id)->first();
                                    if(!empty($findPlayerExist_db_bowling)){
                                      $dplay['match_key'] =$match_key."_2";
                                      $findplayenewentry = DB::table('result_matches')->where('player_key',$dplay['player_key'])->where('match_key',$match_key."_2")->where('innings',$dplay['innings'])->select('id','thrower')->first();
                                      if(!empty($findplayenewentry)){
                                        $dplay['thrower'] = $findplayenewentry->thrower+1;
                                        DB::table('result_matches')->where('id',$findplayenewentry->id)->update($dplay);
                                      }
                                    }
                                }
            
                                    }
            
                                  }
            
                                  if(!empty($runout_direct_hit)){
                                    foreach($runout_direct_hit as $hr){
                                      $dplay = array();
                                      $dplay['match_key'] =$match_key;
                                      $explodarr = explode('$$$$',$hr);
                                      $dplay['player_key'] =$explodarr[0];
                                      $dplay['innings'] =$explodarr[1];
                                      $findplayenewentry = DB::table('result_matches')
                                      ->where('player_key',$dplay['player_key'])->where('match_key',$match_key)->where('innings',$dplay['innings'])->select('id','hitter')->first();
                                      if(!empty($findplayenewentry)){
                                        $dplay['runouts'] = $findplayenewentry->hitter+1;
                                        DB::table('result_matches')->where('id',$findplayenewentry->id)->update($dplay);
                                      } // comment me if error
            
            
                            $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                            if(!empty($findIsSecondInning)){
                                  $findTeamId_bowling = DB::table('teams')->where('team_key',$secondInningBowlingTeam_key)->first();
                                  $findPlayerExist_db_bowling = DB::table('players')->where('player_key',$dplay['player_key'])->where('team',$findTeamId_bowling->id)->first();
                                  if(!empty($findPlayerExist_db_bowling)){
                                    $dplay['match_key'] =$match_key."_2";
                                    $findplayenewentry = DB::table('result_matches')->where('player_key',$dplay['player_key'])->where('match_key',$match_key."_2")->where('innings',$dplay['innings'])->select('id','hitter')->first();
                                    if(!empty($findplayenewentry)){
                                      $dplay['runouts'] = $findplayenewentry->hitter+1;
                                      DB::table('result_matches')->where('id',$findplayenewentry->id)->update($dplay);
                                    }
                                  }
                              }
            
                                    }
                                  }
            
                                  $k++;
                                  }
                                }
            
                              }
                             }
                            } //exit;
            
                                                if(!empty($lbwarray)){
                                                  // print_r($lbwarray);exit;
                                                  foreach($lbwarray as $lbwr){
                                                    $dplay = array();
                                                    $dplay['match_key'] =$match_key;
                                                    $explodarr = explode('$$$$',$lbwr);
                                                    $dplay['player_key'] =$explodarr[0];
                                                    $dplay['innings'] =$explodarr[1];
            
                                                    $findplayenewentry = DB::table('result_matches')
                                                    ->where('player_key',$dplay['player_key'])->where('match_key',$match_key)->where('innings',$dplay['innings'])->select('id','lbwBowled')->first();
                                                    if(!empty($findplayenewentry)){
                                                      $dplay['lbwBowled'] = $findplayenewentry->lbwBowled+1;
                                                      DB::table('result_matches')->where('id',$findplayenewentry->id)->update($dplay);
                                                    }
            
                                                $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                                                if(!empty($findIsSecondInning)){
                                                $findTeamId_bowling = DB::table('teams')->where('team_key',$secondInningBowlingTeam_key)->first();
                                                $findPlayerExist_db_bowling = DB::table('players')->where('player_key',$dplay['player_key'])->where('team',$findTeamId_bowling->id)->first();
                                                if(!empty($findPlayerExist_db_bowling)){
                                                  $dplay['match_key'] =$match_key."_2";
                                                  $findplayenewentry = DB::table('result_matches')->where('player_key',$dplay['player_key'])->where('match_key',$match_key."_2")->where('innings',$dplay['innings'])->select('id','lbwBowled')->first();
                                                  if(!empty($findplayenewentry)){
                                                    $dplay['lbwBowled'] = $findplayenewentry->lbwBowled+1;
                                                    DB::table('result_matches')->where('id',$findplayenewentry->id)->update($dplay);
                                                  }
                                                }
                                                }
            
                                                  }
                                                }
            
            
                          }
                        }
            
                                    $findIsSecondInning = DB::table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->first();
                                    if(!empty($findIsSecondInning)){
                                                            $showpoints = MatchesController::player_point($match_key."_2",$findmatchtype->format);
                                                            $refunded = MatchesController::refund_amount($match_key."_2");
                                        }
                                        $showpoints = MatchesController::player_point($match_key,$findmatchtype->format);
                                        $refunded = MatchesController::refund_amount($match_key);
            
                    }
            }
                        public function throwerArray($k,$findplayerthrow,$arrval,$playerkey,$match_key){
                            $thisidone = DB::table('result_matches')->where('player_key',$playerkey)->where('match_key',$match_key)->where('innings',$k)->where('lbwBowled','>',0)->select('id')->get();
                            foreach($thisidone as $thisidonedata){
                                $arrvall = 0;
                                DB::table('result_matches')->where('id',$thisidonedata->id)->update(['lbwBowled' => $arrvall]);
                            }
                            DB::table('result_matches')->where('id',$findplayerthrow->id)->update(['lbwBowled' => $arrval]);
                        }
                        public function getlivescores(Request $request)
                        {
                            $data=$request->all();
                                $matchkey = $data['matchkey'] =  $request->get('matchkey');
                                if(!empty($matchkey)){
                                    $Json=array();
                                    $data1=DB::table('matchruns')->where('matchkey',$matchkey)->first();
                                    if(!empty($data1)){
                                        $textover1 = 0;
                                        $textover2 = 0;
                                        $textrun1 = 0;
                                        $textrun2 = 0;
                                        $textwicket1 = 0;
                                        $textwicket2 = 0;
                                        $over1=explode(',',$data1->overs1);
                                        $over2=explode(',',$data1->overs2);
                                        $wicket1=explode(',',$data1->wickets1);
                                        $wicket2=explode(',',$data1->wickets2);
                                        $runs1=explode(',',$data1->runs1);
                                        $runs2=explode(',',$data1->runs2);
                                        if(!empty($over1[1])) { $textover1 = $over1[1]; }
                                        if(!empty($over2[1])) { $textover2 = $over2[1]; }
                                        if(!empty($runs1[1])) { $textrun1 = $runs1[1]; }
                                        if(!empty($runs2[1])) { $textrun2 = $runs2[1]; }
                                        if(!empty($wicket1[1])) { $textwicket1 = $wicket1[1]; }
                                        if(!empty($wicket2[1])) { $textwicket2 = $wicket2[1]; }
                                        
                                        $Json['Team1']= $data1->teams1;
                                        $Json['Team2']= $data1->teams2;
                                        $Json['Team1_Totalovers']= $over1[0];
                                        $Json['Team1_Totalovers1']= $textover1;
                                        $Json['Team1_Totalruns']= $runs1[0];
                                        $Json['Team1_Totalruns1']= $textrun1;
                                        $Json['Team1_Totalwickets']= $wicket1[0];
                                        $Json['Team1_Totalwickets1']= $textwicket1;
                                        $Json['Team2_Totalwickets']= $wicket2[0];
                                        $Json['Team2_Totalwickets1']= $textwicket2;
                                        $Json['Team2_Totalovers']= $over2[0];
                                        $Json['Team2_Totalovers1']= $textover2;
                                        $Json['Team2_Totalruns']= $runs2[0];
                                        $Json['Team2_Totalruns1']= $textrun2;
                                        $Json['Winning_Status']= ($data1->winning_status != "") ? $data1->winning_status : "";
                                        return response()->json(array($Json));
                                        die;
                                    }else{
                                        if(!empty($data1->teams1)){
                                            $Json['Team1']= $data1->teams1;
                                        }else{
                                        $Json['Team1']='';
                                        }
                                        if(!empty($data1->teams2)){
                                            $Json['Team2']= $data1->teams2;
                                        }else{
                                            $Json['Team2']='';
                                        }
                                    $Json['Team1_Totalovers1']= 0;
                                    $Json['Team1_Totalovers']= 0;
                                    $Json['Team1_Totalruns1']= 0;
                                    $Json['Team1_Totalruns']= 0;
                                    $Json['Team1_Totalwickets1']= 0;
                                    $Json['Team1_Totalwickets']= 0;
                                    $Json['Team2_Totalwickets1']= 0;
                                    $Json['Team2_Totalwickets']= 0;
                                    $Json['Team2_Totalovers1']= 0;
                                    $Json['Team2_Totalovers']= 0;
                                    $Json['Team2_Totalruns1']= 0;
                                    $Json['Team2_Totalruns']= 0;
                                    $Json['Winning_Status']= '';
                                        return response()->json(array($Json));
                                        die;
                                    }
                                }
                        }

                        // public function player_point($match_key,$match){
                        //  $matchplayers = DB::table('result_matches')->where('match_key',$match_key)->get();
                        //  // echo "<pre>"; print_r($matchplayers);
                        //  // exit;
                        //  if(!empty($matchplayers)){
                        //      DB::table('result_points')->where('matchkey',$match_key)->delete();
                        //      foreach($matchplayers as $row){
                        //          $resultmatchupdate = array();
                        //          $result = array();
                        //          $duck= $row->duck;
                        //          $player_key = $row->player_key;
                        //      //  $findplayerid = DB::table('players')->select('id')->where('id',$row->player_id)->first();
                        //          $findplayerrole = DB::table('matchplayers')->where('playerid',$row->player_id)->where('matchkey',$match_key)->select('role')->first();
                        //          $runs = $row->runs;
                        //          $wicket = $row->wicket;
                        //          $catch = $row->catch;
                        //          $stumbed = $row->stumbed;
                        //          $boundary = $row->boundary;
                        //          $six = $row->six;
                        //          $fours = $row->fours;
                        //          $maiden_over = $row->maiden_over;
                        //          $thrower = $row->thrower;
                        //          $hitter = $row->hitter;
                        //          $overs = $row->overs;
                        //          $bballs = $row->bball;    //batting balls
                        //          $erate = $row->economy_rate;
                        //          $strikerate = $row->strike_rate;
                        //          $startingPoint = 0;
                        //          $throwpoint = 0;
                        //          $hittspoints = 0;
                        //          $duckpoint = 0;
                        //          $wkpoints = 0;   //points for wickets
                        //          $catchpoint = 0;
                        //          $stpoint = 0;   // points for stumb
                        //          $boundrypoints = 0;
                        //          $sixpoints = 0;
                        //          $runpoints = 0;
                        //          $centuryPoints = 0;
                        //          $halcenturypoints = 0;
                        //          $maidenpoints = 0;
                        //          $economypoints = 0;
                        //          $strikePoint = 0;
                        //          $total_points=0;
                        //          $batting_points = 0;
                        //          $bowling_points = 0;
                        //          $fielding_points = 0;
                        //          //if($match == 't20' || $match == 't10'){
                        //              if($match == 't20'){
                        //              if($row->starting11==1 && $row->innings==1){
                        //                  $startingpoint = 4;
                        //              }
                        //              else{
                        //                  $startingpoint = 0;
                        //              }
                        //              // batting points given //
                        //              if($findplayerrole!='bowler'){
                        //                  if($row->duck!=0 || $row->duck!=""){
                        //                      $duckpoint = -2;
                        //                  }
                        //              }
                        //              $boundrypoints = $fours*1;
                        //              $sixpoints = $six*2;
                        //              $runpoints = $runs*1;
                        //              if(($runs>=50) && ($runs<100)){
                        //                  $halcenturypoints = 8;
                        //              }
                        //              else if($runs>=100){
                        //                  $centuryPoints = 16;
                        //              }
                        //              $runpoints = $runpoints+$centuryPoints+$halcenturypoints;
                        //              // give points for bowling //
                                        
                        //              if($wicket==4){
                        //                  $wkpoints = $wkpoints+8;
                        //              }
                        //              if($wicket >=5){
                        //                  $wkpoints = $wkpoints+16;
                        //              }
                        //              $wkpoints = $wkpoints+$wicket*25;
                        //              $maidenpoints = $maiden_over*8;

                        //              // fielding points //
                                        
                        //              $catchpoint = $catch*8;
                        //              $stpoint = $stumbed*12;
                        //              $throwpoint = $thrower*6;
                        //              $hittspoints = $hitter*6;
                        //              if($overs>=2){
                        //                  if($erate<4){
                        //                      $economypoints = 6;
                        //                  }
                        //                  else if($erate>=4 && $erate<=4.99){
                        //                      $economypoints = 4;
                        //                  }
                        //                  else if($erate>=5 && $erate<=6){
                        //                      $economypoints = 2;
                        //                  }
                        //                  else if($erate>=5 && $erate<=6){
                        //                      $economypoints = 1;
                        //                  }
                        //                  else if($erate>=9 && $erate<=9.99){
                        //                      $economypoints = -2;
                        //                  }
                        //                  else if($erate>=10 && $erate<=10.99){
                        //                      $economypoints = -4;
                        //                  }
                        //                  else if($erate>=11){
                        //                      $economypoints = -6;
                        //                  }
                        //              }
                        //              if($bballs>=10){
                        //                  if($strikerate>=60 && $strikerate<=70){
                        //                      $strikePoint = -2;
                        //                  }
                        //                  else if($strikerate>=50 && $strikerate<=59.9){
                        //                      $strikePoint = -4;
                        //                  }
                        //              }
                        //          }
                        //          //t10
                        //          else if($match == 't10'){
                        //              if($row->starting11==1 && $row->innings==1){
                        //                  $startingpoint = 4;
                        //              }
                        //              else{
                        //                  $startingpoint = 0;
                        //              }
                        //              // batting points given //
                        //              if($findplayerrole!='bowler'){
                        //                  if($row->duck!=0 || $row->duck!=""){
                        //                      $duckpoint = -2;
                        //                  }
                        //              }
                        //              $boundrypoints = $fours*1;
                        //              $sixpoints = $six*2;
                        //              $runpoints = $runs*1;
                        //              if(($runs>=30) && ($runs<50)){
                        //                  $halcenturypoints = 8;
                        //              }
                        //              else if(($runs>=50) && ($runs<100)){
                        //                  $halcenturypoints = 8;
                        //              }
                        //              else if($runs>=100){
                        //                  $centuryPoints = 32;
                        //              }
                        //              $runpoints = $runpoints+$centuryPoints+$halcenturypoints;
                        //              // give points for bowling //
                                        
                        //              if($wicket==2){
                        //                  $wkpoints = $wkpoints+8;
                        //              }
                        //              if($wicket >=3){
                        //                  $wkpoints = $wkpoints+16;
                        //              }
                        //              $wkpoints = $wkpoints+$wicket*25;
                        //              $maidenpoints = $maiden_over*16;

                        //              // fielding points //
                                        
                        //              $catchpoint = $catch*8;
                        //              $stpoint = $stumbed*12;
                        //              $throwpoint = $thrower*6;
                        //              $hittspoints = $hitter*6;
                        //              if($overs>=2){
                        //                  if($erate<6){
                        //                      $economypoints = 6;
                        //                  }
                        //                  else if($erate>=6 && $erate<=6.99){
                        //                      $economypoints = 4;
                        //                  }
                        //                  else if($erate>=7 && $erate<=8){
                        //                      $economypoints = 2;
                        //                  }
                        //                  else if($erate>=11 && $erate<=12){
                        //                      $economypoints = -2;
                        //                  }
                        //                  else if($erate>=12.1 && $erate<=13){
                        //                      $economypoints = -4;
                        //                  }
                        //                  else if($erate>=13){
                        //                      $economypoints = -6;
                        //                  }
                        //              }
                        //              if($bballs>=10){
                        //                  if($strikerate>=90 && $strikerate<=99.99){
                        //                      $strikePoint = -2;
                        //                  }
                        //                  else if($strikerate>=80 && $strikerate<=89.9){
                        //                      $strikePoint = -4;
                        //                  }
                        //              }
                        //          }
                        //          else if($match == 'one-day'){
                        //              if($row->starting11==1 && $row->innings==1){
                        //                  $startingpoint = 4;
                        //              }
                        //              else{
                        //                  $startingpoint = 0;
                        //              }
                        //              // batting points given //
                        //              if($findplayerrole!='bowler'){
                        //                  if($row->duck!=0 || $row->duck!=""){
                        //                      $duckpoint = -3;
                        //                  }
                        //              }
                        //              $boundrypoints = $fours*1;
                        //              $sixpoints = $six*2;
                        //              $runpoints = $runs*1;
                        //              if(($runs>=50) && ($runs<100)){
                        //                  $halcenturypoints = 4;
                        //              }
                        //              else if($runs>=100){
                        //                  $centuryPoints = 8;
                        //              }
                        //              $runpoints = $runpoints+$halcenturypoints+$centuryPoints;
                        //              // give points for bowling //
                                        
                        //              if($wicket==4){
                        //                  $wkpoints = $wkpoints+4;
                        //              }
                        //              if($wicket >=5){
                        //                  $wkpoints = $wkpoints+8;
                        //              }
                        //              $wkpoints = $wkpoints+$wicket*25;
                        //              $maidenpoints = $maiden_over*4;

                        //              // fielding points //
                                        
                        //              $catchpoint = $catch*8;
                        //              $stpoint = $stumbed*12;
                        //              $throwpoint = $thrower*6;
                        //              $hittspoints = $hitter*6;
                        //              if($overs>=5){
                        //                  if($erate<2.5){
                        //                      $economypoints = 6;
                        //                  }
                        //                  else if($erate>=2.5 && $erate<=3.5){
                        //                      $economypoints = 4;
                        //                  }
                        //                  else if($erate>=3.51 && $erate<=4.5){
                        //                      $economypoints = 2;
                        //                  }
                        //                  else if($erate>=6.51 && $erate<=7.50){
                        //                      $economypoints = -2;
                        //                  }
                        //                  else if($erate>=7.51 && $erate<=8.50){
                        //                      $economypoints = -4;
                        //                  }
                        //                  else if($erate>=8.5){
                        //                      $economypoints = -6;
                        //                  }
                        //              }
                        //              if($bballs>=20){
                        //                  if($strikerate>=50 && $strikerate<=60){
                        //                      $strikePoint = -2;
                        //                  }
                        //                  else if($strikerate>=40 && $strikerate<=49.9){
                        //                      $strikePoint = -4;
                        //                  }
                        //                  else if($strikerate>=60 && $strikerate<=70){
                        //                      $strikePoint = -6;
                        //                  }
                        //              }
                        //          }  
                        //          else{    //test
                        //              if($row->starting11==1 && $row->innings==1){
                        //                  $startingpoint = 4;
                        //              }
                        //              else{
                        //                  $startingpoint = 0;
                        //              }
                        //              // batting points given //
                        //              if($findplayerrole!='bowler'){
                        //                  if($row->duck!=0 || $row->duck!=""){
                        //                      $duckpoint = -4;
                        //                  }
                        //              }
                        //              $boundrypoints = $fours*1;
                        //              $sixpoints = $six*2;
                        //              $runpoints = $runs*1;
                        //              if(($runs>=50) && ($runs<100)){
                        //                  $halcenturypoints = 4;
                        //              }
                        //              else if($runs>=100){
                        //                  $centuryPoints = 8;
                        //              }

                        //              $runpoints = $runpoints+$halcenturypoints+$centuryPoints;
                        //              // give points for bowling //

                        //              if($wicket==4){
                        //                  $wkpoints = $wkpoints+2;
                        //              }
                        //              if($wicket>=5){
                        //                  $wkpoints = $wkpoints+4;
                        //              }
                        //              if($wicket>=5){
                        //                  $wkpoints = $wkpoints+8;
                        //              }

                        //              $wkpoints = $wkpoints+$wicket*16;

                        //              // fielding points //
                                        
                        //              $catchpoint = $catch*8;
                        //              $stpoint = $stumbed*12;
                        //              $throwpoint = $thrower*6;
                        //              $hittspoints = $hitter*6;
                        //          }
                        //          if($row->starting11==1){
                        //              $result['batting_points'] = $runpoints+$sixpoints+$boundrypoints+$strikePoint+$duckpoint;
                        //              $result['fielding_points'] = $catchpoint+$stpoint+$throwpoint+$hittspoints;
                        //              $result['bowling_points'] = $wkpoints+$maidenpoints+$economypoints;
                        //              $total_points = $result['total_points'] = $startingpoint+$runpoints+$sixpoints+$boundrypoints+$strikePoint+$catchpoint+$stpoint+$wkpoints+$maidenpoints+$economypoints+$duckpoint+$hittspoints+$throwpoint;
                        //          }
                        //          else{
                        //              $result['batting_points'] = 0;
                        //              $result['fielding_points'] = 0;
                        //              $result['bowling_points'] = 0;
                        //              $total_points = $result['total_points'] = 0;
                        //          }
                        //          DB::table('result_matches')->where('player_key',$player_key)->where('match_key',$match_key)->where('innings',$row->innings)->update($result);
                        //              //insert in result points//
                        //              $resultpoints['matchkey']= $match_key;
                        //              $resultpoints['playerid']= $row->player_id;
                        //              $resultpoints['resultmatch_id'] = $row->id;
                        //              if($row->starting11==1){
                        //                  $resultpoints['startingpoints']= $startingpoint;
                        //                  $resultpoints['runs']= $runpoints;
                        //                  $resultpoints['fours']= $boundrypoints;
                        //                  $resultpoints['sixs']= $sixpoints;
                        //                  $resultpoints['strike_rate']= $strikePoint;
                        //                  $resultpoints['halfcentury']= $halcenturypoints;
                        //                  $resultpoints['century']= $centuryPoints;
                        //                  $resultpoints['wickets']= $wkpoints;
                        //                  $resultpoints['maidens']= $maidenpoints;
                        //                  $resultpoints['economy_rate']= $economypoints;
                        //                  $resultpoints['catch']= $catchpoint;
                        //                  $resultpoints['stumping']= $stpoint;
                        //                  $resultpoints['thrower']= $throwpoint;
                        //                  $resultpoints['hitter']= $hittspoints;
                        //                  $resultpoints['stumping']= $stpoint;
                        //                  $resultpoints['bonus']= 0;
                        //                  $resultpoints['negative']= $duckpoint;
                        //                  $resultpoints['total']= $total_points;
                        //              }else{   
                        //                  $resultpoints['startingpoints']= 0;
                        //                  $resultpoints['runs']= 0;
                        //                  $resultpoints['fours']= 0;
                        //                  $resultpoints['sixs']= 0;
                        //                  $resultpoints['strike_rate']= 0;
                        //                  $resultpoints['halfcentury']= 0;
                        //                  $resultpoints['century']= 0;
                        //                  $resultpoints['wickets']= 0;
                        //                  $resultpoints['maidens']= 0;
                        //                  $resultpoints['economy_rate']= 0;
                        //                  $resultpoints['catch']= 0;
                        //                  $resultpoints['stumping']= 0;
                        //                  $resultpoints['bonus']= 0;
                        //                  $resultpoints['negative']= 0;
                        //                  $resultpoints['total']= 0;
                        //              }
                        //              DB::table('result_points')->insert($resultpoints);
                                            
                        //              // $finde = DB::table('result_points')->where('matchkey',$match_key)->where('playerid',$row->player_id)->where('resultmatch_id',$row->id)->select('id')->first();
                        //              // if(empty($finde)){
                        //              //  $resultpoints['resultmatch_id']= $row->id;

                        //              //  DB::table('result_points')->insert($resultpoints);
                        //              // }
                        //              // else{
                        //              //  DB::table('result_points')->where('id',$finde->id)->update($resultpoints);
                        //              // }
                        //      }
                        //      $this->updateplayerpoints($match_key);
                        //  }
                            
                        // }
                        
                        public function player_point($match_key,$match){
                            $matchplayers = DB::table('result_matches')->where('match_key',$match_key)->get();
                            if(!empty($matchplayers)){
                                DB::table('result_points')->where('matchkey',$match_key)->delete();
                                foreach($matchplayers as $row){
                                    $resultmatchupdate = array();
                                    $result = array();
                                    $duck= $row->duck;
                                    $player_key = $row->player_key;
                                //  $findplayerid = DB::table('players')->select('id')->where('id',$row->player_id)->first();
                                    $findplayerrole = DB::table('matchplayers')->where('playerid',$row->player_id)->where('matchkey',$match_key)->select('role')->first();
                                    if(!empty($findplayerrole)){
                                    $findplayerrole = $findplayerrole->role;
                                    $playerid = $player_key;
                                    $runs = $row->runs;
                                    $wicket = $row->wicket;
                                    $catch = $row->catch;
                                    $stumbed = $row->stumbed;
                                    $boundary = $row->boundary;
                                    $six = $row->six;
                                    $fours = $row->fours;
                                    $maiden_over = $row->maiden_over;
                                    $thrower = $row->thrower;
                                    $hitter = $row->hitter;
                                    $overs = $row->overs;
                                    $bballs = $row->bball;
                                    $brun =$row->grun;
                                    //batting balls
                                    $erate = $row->economy_rate;
                                    $strikerate = $row->strike_rate;
                                    $lbw_bowled = $row->lbwBowled;
                                    $startingPoint = 0;
                                    $throwpoint = 0;
                                    $hittspoints = 0;
                                    $duckpoint = 0;
                                    $wkpoints = 0;   //points for wickets
                                    $catchpoint = 0;
                                    $stpoint = 0;   // points for stumb
                                    $boundrypoints = 0;
                                    $sixpoints = 0;
                                    $runpoints = 0;
                                    $centuryPoints = 0;
                                    $halcenturypoints = 0;
                                    $maidenpoints = 0;
                                    $economypoints = 0;
                                    $strikePoint = 0;
                                    $total_points=0;
                                    $batting_points = 0;
                                    $bowling_points = 0;
                                    $fielding_points = 0;
                                    $thirtyrunpoints =0;
                                    $lbw_bowled = $row->lbwBowled;
                                    //if($match == 't20' || $match == 't10'){
                                        if($match == 't20'){
                                        if($row->starting11==1 && $row->innings==1){
                                            $startingpoint = 4;
                                        }
                                        else{
                                            $startingpoint = 0;
                                        }
                                        // batting points given //
                                        if($findplayerrole!='bowler'){
                                            if($duck !=0 ){
                                                $duckpoint = -2;
                                            }
                                        }
                                        $boundrypoints = $fours*1;
                                        $sixpoints = $six*2;
                                        $runpoints = $runs*1;
                                        if(($runs>=30) && ($runs<50)){
                                            $thirtyrunpoints = 4;
                                        }
                                        if(($runs>=50) && ($runs<100)){
                                            $halcenturypoints = 8;
                                        }
                                        else if($runs>=100){
                                            $centuryPoints = 16;
                                        }
                                        $runpoints = $runpoints;
                                        // give points for bowling //
                                        if($wicket==3){
                                            $wkpoints = $wkpoints+4;
                                        }
                                        if($wicket==4){
                                            $wkpoints = $wkpoints+8;
                                        }
                                        if($wicket >=5){
                                            $wkpoints = $wkpoints+16;
                                        }
                                        $wkpoints = $wkpoints+$wicket*25;
                                        $maidenpoints = $maiden_over*12;
                                        $lbw_bowled = $lbw_bowled*8;
                                        // fielding points //

                                        $catchpoint = $catch*8;
                                        if($catch > 3){
                                            $catchpoint = $catchpoint + 4;
                                        }
                                        $stpoint = $stumbed*12;
                                        $throwpoint = $thrower*6;
                                        $hittspoints = $hitter*6;


                                        if($overs>=2){
                                            if($erate<5){
                                                $economypoints = 6;
                                            }
                                            else if($erate>=5 && $erate<=5.99){
                                                $economypoints = 4;
                                            }
                                            else if($erate>=6 && $erate<=7){
                                                $economypoints = 2;
                                            }
                                            else if($erate>=10 && $erate<=11){
                                                $economypoints = -2;
                                            }
                                            else if($erate>=11.01 && $erate<=12){
                                                $economypoints = -4;
                                            }
                                            else if($erate>12){
                                                $economypoints = -6;
                                            }
                                            
                                        }
                                        if($findplayerrole != 'bowler' && $bballs>=10){
                                            if($strikerate>170){
                                                $strikePoint = 6;
                                            }
                                            else if($strikerate>=150.01 && $strikerate<=170){
                                                $strikePoint = 4;
                                            }
                                            else if($strikerate>=130 && $strikerate<=150){
                                                $strikePoint = 2;
                                            }
                                            else if($strikerate>=60 && $strikerate<=70){
                                                $strikePoint = -2;
                                            }
                                            else if($strikerate>=50 && $strikerate<=59.99){
                                                $strikePoint = -4;
                                            }
                                            else if($strikerate<50){
                                                $strikePoint = -6;
                                            }
                                        }
                                    }
                                    //t10
                                    else if($match == 't10'){
                                        if($row->starting11==1 && $row->innings==1){
                                            $startingpoint = 4;
                                        }
                                        else{
                                            $startingpoint = 0;
                                        }
                                        // batting points given //
                                        if($findplayerrole!='bowler'){
                                            if($duck !=0 ){
                                                $duckpoint = -2;
                                            }
                                        }
                                        $boundrypoints = $fours*1;
                                        $sixpoints = $six*2;
                                        $runpoints = $runs*1;
                                        if(($runs>=30) && ($runs<50)){
                                            $thirtyrunpoints = 8;
                                        }
                                        else if(($runs>=50) && ($runs<100)){
                                            $halcenturypoints = 16;
                                        }
                                        else if($runs>=100){
                                            $centuryPoints = 32;
                                        }
                                        $runpoints = $runpoints;
                                        // give points for bowling //

                                        if($wicket==2){
                                            $wkpoints = $wkpoints+8;
                                        }
                                        if($wicket >=3){
                                            $wkpoints = $wkpoints+16;
                                        }
                                        $wkpoints = $wkpoints+$wicket*25;
                                        $maidenpoints = $maiden_over*16;
                                        $lbw_bowled = $lbw_bowled*8;
                                        // fielding points //

                                        $catchpoint = $catch*8;
                                        if($catch >= 3 && $catch < 6){
                                            $catchpoint = $catchpoint + 4;
                                        }
                                        if($catch >= 6){
                                            $catchpoint = $catchpoint + 8;
                                        }
                                        $stpoint = $stumbed*12;
                                        $throwpoint = $thrower*6;
                                        $hittspoints = $hitter*6;
                                        if($overs>=1){
                                            if($erate<7){
                                                $economypoints = 6;
                                            }
                                            else if($erate>=7 && $erate<=7.99){
                                                $economypoints = 4;
                                            }
                                            else if($erate>=8 && $erate<=9){
                                                $economypoints = 2;
                                            }
                                            else if($erate>=14 && $erate<=15){
                                                $economypoints = -2;
                                            }
                                            else if($erate>=15.01 && $erate<=16){
                                                $economypoints = -4;
                                            }
                                            else if($erate>16){
                                                $economypoints = -6;
                                            }
                                        }
                                        if($findplayerrole != 'bowler' && $bballs>=5){
                                            if($strikerate>190){
                                                $strikePoint = 6;
                                            }
                                            else if($strikerate>=170.01 && $strikerate<= 190){
                                                $strikePoint = 4;
                                            }
                                            else if($strikerate>=150 && $strikerate<= 170){
                                                $strikePoint = 2;
                                            }
                                            
                                            else if($strikerate>=70 && $strikerate<=80){
                                                $strikePoint = -2;
                                            }
                                            else if($strikerate>=60 && $strikerate<=69.99){
                                                $strikePoint = -4;
                                            }
                                            else if($strikerate<60){
                                                $strikePoint = -6;
                                            }
                                        }
                                    }
                                    else if($match == 'one-day'){
                                        if($row->starting11==1 && $row->innings==1){
                                            $startingpoint = 4;
                                        }
                                        else{
                                            $startingpoint = 0;
                                        }
                                        // batting points given //
                                        if($findplayerrole !='bowler'){

                                            if($duck != 0 ){
                                                
                                                $duckpoint = -3;
                                            }
                                        }
                                        $boundrypoints = $fours*1;
                                        $sixpoints = $six*2;
                                        $runpoints = $runs*1;
                                        if(($runs>=50) && ($runs<100)){
                                            $halcenturypoints = 4;
                                        }
                                        else if($runs>=100){
                                            $centuryPoints = 8;
                                        }
                                        $runpoints = $runpoints;
                                        // give points for bowling //

                                        if($wicket==4){
                                            $wkpoints = $wkpoints+4;
                                        }
                                        if($wicket >=5){
                                            $wkpoints = $wkpoints+8;
                                        }
                                        $wkpoints = $wkpoints+$wicket*25;
                                        $maidenpoints = $maiden_over*4;
                                        $lbw_bowled = $lbw_bowled*8;
                                        // fielding points //

                                        $catchpoint = $catch*8;
                                        if($catch >=3){
                                            $catchpoint = $catchpoint+4;
                                        }
                                        $stpoint = $stumbed*12;
                                        $throwpoint = $thrower*6;
                                        $hittspoints = $hitter*6;
                                        if($overs>=5){
                                            if($erate<2.5){
                                                $economypoints = 6;
                                            }
                                            else if($erate>=2.5 && $erate<=3.49){
                                                $economypoints = 4;
                                            }
                                            else if($erate>=3.5 && $erate<=4.5){
                                                $economypoints = 2;
                                            }
                                            else if($erate>=7 && $erate<=8){
                                                $economypoints = -2;
                                            }
                                            else if($erate>=8.01 && $erate<=9){
                                                $economypoints = -4;
                                            }
                                            else if($erate>9){
                                                $economypoints = -6;
                                            }
                                        }

                                        if($findplayerrole != 'bowler' && $bballs>=20){
                                            if($strikerate>140){
                                                $strikePoint = 6;
                                            }
                                            else if($strikerate>=120.1 && $strikerate<=140){
                                                $strikePoint = 4;
                                            }
                                            else if($strikerate>=100 && $strikerate<=120){
                                                $strikePoint = 2;
                                            }
                                            else if($strikerate>=40 && $strikerate<=50){
                                                $strikePoint = -2;
                                            }
                                            else if($strikerate>=30 && $strikerate<=39.99){
                                                $strikePoint = -4;
                                            }
                                            else if($strikerate<30){
                                                $strikePoint = -6;
                                            }
                                        }
                                    }
                                    else{    //test
                                        if($row->starting11==1 && $row->innings==1){
                                            $startingpoint = 4;
                                        }
                                        else{
                                            $startingpoint = 0;
                                        }
                                        // batting points given //
                                        if($findplayerrole!='bowler'){
                                            if($row->duck!=0 ){
                                                $duckpoint = -4;
                                            }
                                        }
                                        $boundrypoints = $fours*1;
                                        $sixpoints = $six*2;
                                        $runpoints = $runs*1;
                                        if(($runs>=50) && ($runs<100)){
                                            $halcenturypoints = 4;
                                        }
                                        else if($runs>=100){
                                            $centuryPoints = 8;
                                        }

                                        $runpoints = $runpoints;

                                        // give points for bowling //
                                        if($wicket==4){
                                            $wkpoints = $wkpoints+4;
                                        }
                                        if($wicket>=5){
                                            $wkpoints = $wkpoints+8;
                                        }
                                        $wkpoints = $wkpoints+$wicket*16;
                                        // fielding points //
                                        $catchpoint = $catch*8;
                                        $stpoint = $stumbed*12;
                                        $throwpoint = $thrower*6;
                                        $hittspoints = $hitter*6;
                                        $lbw_bowled = $lbw_bowled*8;
                                    }
                                    if($row->starting11==1){
                                        $result['batting_points'] = $runpoints+$sixpoints+$boundrypoints+$strikePoint+$duckpoint+$centuryPoints+$halcenturypoints+$thirtyrunpoints;
                                        $result['fielding_points'] = $catchpoint+$stpoint+$throwpoint+$hittspoints;
                                        $result['bowling_points'] = $wkpoints+$maidenpoints+$economypoints+$lbw_bowled;
                                        $total_points = $result['total_points'] = $startingpoint+$runpoints+$sixpoints+$boundrypoints+$strikePoint+$catchpoint+$stpoint+$wkpoints+$maidenpoints+$economypoints+$duckpoint+$hittspoints+$throwpoint+$centuryPoints+$halcenturypoints+$thirtyrunpoints+$lbw_bowled;
                                    }
                                    else{
                                        $result['batting_points'] = 0;
                                        $result['fielding_points'] = 0;
                                        $result['bowling_points'] = 0;
                                        $total_points = $result['total_points'] = 0;
                                    }
                                    DB::table('result_matches')->where('player_key',$player_key)->where('match_key',$match_key)->where('innings',$row->innings)->update($result);
                                        //insert in result points//
                                        $resultpoints['matchkey']= $match_key;
                                        $resultpoints['playerid']= $row->player_id;
                                        $resultpoints['resultmatch_id'] = $row->id;
                                        if($row->starting11==1){
                                            $resultpoints['startingpoints']= $startingpoint;
                                            $resultpoints['runs']= $runpoints;
                                            $resultpoints['fours']= $boundrypoints;
                                            $resultpoints['sixs']= $sixpoints;
                                            $resultpoints['strike_rate']= $strikePoint;
                                            $resultpoints['halfcentury']= $halcenturypoints;
                                            $resultpoints['century']= $centuryPoints;
                                            $resultpoints['thirty']= $thirtyrunpoints;
                                            $resultpoints['wickets']= $wkpoints;
                                            $resultpoints['lbwBowled']= $lbw_bowled;
                                            $resultpoints['maidens']= $maidenpoints;
                                            $resultpoints['economy_rate']= $economypoints;
                                            $resultpoints['catch']= $catchpoint;
                                            $resultpoints['stumping']= $stpoint;
                                            $resultpoints['thrower']= $throwpoint;
                                            $resultpoints['hitter']= $hittspoints;
                                            $resultpoints['stumping']= $stpoint;
                                            $resultpoints['bonus']= 0;
                                            $resultpoints['negative']= $duckpoint;
                                            $resultpoints['total']= $total_points;
                                            $resultpoints['overs']= $overs;
                                            $resultpoints['brun']= $brun;
                                            $resultpoints['bball']= $bballs;
                                        }else{
                                            $resultpoints['startingpoints']= 0;
                                            $resultpoints['runs']= 0;
                                            $resultpoints['fours']= 0;
                                            $resultpoints['sixs']= 0;
                                            $resultpoints['strike_rate']= 0;
                                            $resultpoints['halfcentury']= 0;
                                            $resultpoints['century']= 0;
                                            $resultpoints['wickets']= 0;
                                            $resultpoints['maidens']= 0;
                                            $resultpoints['economy_rate']= 0;
                                            $resultpoints['catch']= 0;
                                            $resultpoints['stumping']= 0;
                                            $resultpoints['bonus']= 0;
                                            $resultpoints['negative']= 0;
                                            $resultpoints['total']= 0;
                                            $resultpoints['overs']= 0;
                                            $resultpoints['brun']= 0;
                                            $resultpoints['bball']= 0;
                                        }

                                        try{
                                                DB::table('result_points')->insert($resultpoints);

                                        } catch(\Illuminate\Database\QueryException $ex) {
                                                    continue;
                                        }
                                    

                                        // $finde = DB::table('result_points')->where('matchkey',$match_key)->where('playerid',$row->player_id)->where('resultmatch_id',$row->id)->select('id')->first();
                                        // if(empty($finde)){
                                        //  $resultpoints['resultmatch_id']= $row->id;

                                        //  DB::table('result_points')->insert($resultpoints);
                                        // }
                                        // else{
                                        //  DB::table('result_points')->where('id',$finde->id)->update($resultpoints);
                                        // }
                                }else{
                                    $player_id = $row->player_id;
                                    $playerdtl = '';
                                    $playerdtl = DB::table('matchplayers')->where('playerid', $player_id)->first();
                                    if(!empty($playerdtl)){
                                    $player_key = '';
                                    $points = '';
                                    $role = '';
                                    $credit = '';
                                    $name = '';
                                    $playingstatus = '';
                                    $vplaying = '';
                                    $playingtime = '';
                                    $selectper = '';
                                    $player_key = $playerdtl->player_key;
                                    $points = $playerdtl->points;
                                    $role = $playerdtl->role;
                                    $credit = $playerdtl->credit;
                                    $name = $playerdtl->name;
                                    $playingstatus = $playerdtl->playingstatus;
                                    $vplaying = $playerdtl->vplaying;
                                    $playingtime = $playerdtl->playingtime;
                                    $selectper = $playerdtl->selectper;
                                    DB::table('matchplayers')->insert([
                                        'matchkey' => $match_key,
                                        'player_key' => $player_key,
                                        'playerid' => $player_id,
                                        'points' => $points,
                                        'role' => $role,
                                        'credit' => $credit,
                                        'name' => $name,
                                        'playingstatus' => $playingstatus,
                                        'vplaying' => $vplaying,
                                        'playingtime' => $playingtime,
                                        'selectper' => $selectper
                                    ]);
                                    }
                                }
                            }
                                $this->updateplayerpoints($match_key);
                            }
                        }
                        public static function updateplayerpoints($match_key){
                            $findallplayers = DB::table('matchplayers')->where('matchkey',$match_key)->get();
                            if(!empty($findallplayers)){
                                foreach($findallplayers as $player){
                                    $findtotalpoints = DB::table('result_points')->where('matchkey',$match_key)->where('playerid',$player->playerid)->sum('result_points.total');
                                    $data['points'] = $findtotalpoints;
                                    DB::table('matchplayers')->where('id',$player->id)->update($data);
                                }
                                MatchesController::userpoints($match_key);
                            }
                        }
                        public static function userpoints($match_key){
                            $joinlist = DB::table('jointeam')->where('matchkey',$match_key)->get(); 
                            if(!empty($joinlist)){
                                foreach($joinlist as $row2){
                                    $user_points = 0;
                                    $players = explode(',',$row2->players);
                                    $matchplayers = DB::table('matchplayers')->where('matchkey',$match_key)->get();
                                    if(!empty($matchplayers)){
                                        foreach($matchplayers as $row){
                                            $pid = $row->playerid;
                                            if(in_array($pid,$players)){
                                                if($row2->captain == $pid){
                                                    $user_points =$user_points + ($row->points*2);
                                                }else if ($row2->vicecaptain== $pid){
                                                    $user_points =$user_points + ($row->points*1.5);
                                                }else {
                                                    $user_points =$user_points + $row->points;
                                                }
                                            }else{
                                                $user_points = $user_points;
                                            }
                                        }
                                    }
                                    if($row2->points!=$user_points){
                                        $result['lastpoints']=$row2->points;
                                    }
                                    $result['points']=$user_points;
                                    DB::table('jointeam')->where('id',$row2->id)->update($result);
                                }
                            }
                        }
                        // public static  function refund_amount($match_key){
                        //  date_default_timezone_set('Asia/Kolkata');
                        //  DB::table('joinedleauges')->where('matchkey',$match_key)->select('challengeid','userid','id')->orderBy('created_at')
                        //  ->chunk(100, function ($joinedleauges) use ($match_key) {
                        //      $listmatches = DB::table('listmatches')->where('matchkey',$match_key)->first();
                        //      foreach($joinedleauges as $val1){
                        //          $matchchallenges = DB::table('matchchallenges')->where('id',$val1->challengeid)->where('status','!=','canceled')->get();
                        //          foreach($matchchallenges as $val2){
                        //              // calculate the 50% users//
                        //              $takeflag = 0;
                        //              $countusers = (50/100)*$val2->maximum_user;
                        //              if($val2->confirmed_challenge==1){
                                            
                        //              }else{
                        //                  if($val2->maximum_user > $val2->joinedusers){
                        //                      $takeflag = 1;
                        //                  }
                        //              }
                        //              if($takeflag==1){
                        //                  $leaugestransactions = Leaugestransactions::where('matchkey',$match_key)->where('challengeid',$val1->challengeid)->get();
                        //                  foreach($leaugestransactions as $val3){
                        //                          $entryfee=$val2->entryfee;
                        //                          $findlastow = UserBalance::where('user_id',$val3->user_id)->first();
                        //                          if(!empty($findlastow)){
                        //                              $dataq['balance'] =  $findlastow->balance+$val3->balance;
                        //                              $dataq['winning'] =  $findlastow->winning+$val3->winning;
                        //                              $dataq['bonus'] =  $findlastow->bonus+$val3->bonus;
                        //                              $dataq['commission'] =  $findlastow->commission+$val3->commission;
                        //                              UserBalance::where('id',$findlastow->id)->update($dataq);
                        //                              // cancel the challenge //
                        //                              $dasts['status']='canceled';
                        //                              $curttitme = Carbon::now();
                        //                                 $dasts['updated_at'] =  $curttitme;
                        //                              DB::table('matchchallenges')->where('id',$val2->id)->update($dasts);
                        //                              // entry in refund //
                        //                              $refunddata['userid']=$val3->user_id;
                        //                              $refunddata['amount']=$entryfee;
                        //                              $refunddata['joinid']=$val3->joinid;
                        //                              $refunddata['challengeid']=$val3->challengeid ;
                        //                              $refunddata['reason']='Challenge canceled';
                        //                              $refunddata['matchkey']=$match_key;
                        //                              $refunddata['created_at']=date('Y-m-d H:i:s');
                        //                              DB::table('refunds')->insert($refunddata);
                        //                              // end entry in refund data//
                        //                              //transactions//
                        //                              $registeruserdetails = User::where('id',$val3->user_id)->first();
                        //                              $datatr['transaction_id'] = 'REFUND-'.rand(100,999).$val3->user_id;
                        //                              $datatr['type'] = 'Refund amount';
                        //                              $datatr['transaction_by'] = 'SI';
                        //                              $datatr['amount'] = $entryfee;
                        //                              $datatr['paymentstatus'] = 'confirmed';
                        //                              $datatr['challengeid'] = $val3->challengeid;
                        //                              $datatr['bonus_amt'] = $val3->bonus;
                        //                              $datatr['win_amt'] = $val3->winning;
                        //                              $datatr['addfund_amt'] = $val3->balance;
                        //                              $datatr['bal_bonus_amt'] = $dataq['bonus'];
                        //                              $datatr['bal_win_amt'] = $dataq['winning'];
                        //                              $datatr['bal_fund_amt'] = $dataq['balance'];
                        //                              $datatr['userid'] = $val3->user_id;
                        //                              $datatr['created_at'] = date('Y-m-d H:i:s');
                        //                              $datatr['bal_comm_amt'] = $val3->commission;
                        //                              $datatr['total_available_amt'] = $findlastow->balance+$findlastow->winning+$findlastow->bonus+$findlastow->commission+$entryfee;
                        //                              DB::table('transactions')->insert($datatr);
                                                        
                        //                              //totaljoined table start
                        //                              $deductcon = DB::table('totalJoinedStats')->where('matchkey',$match_key)->where('userid',$val3->user_id)->first();
                        //                              if(!empty($deductcon)){
                        //                                  $allcon['totalJoinedContest'] = $deductcon->totalJoinedContest - 1;
                        //                                  DB::table('totalJoinedStats')->where('userid', $val3->user_id)->where('matchkey',$match_key)->update($allcon);
                        //                              }
                        //                              //totaljoined table end
                        //                              //mail//
                        //                              $challengename = "";
                        //                              if($val2->name!=""){
                        //                                  $challengename = $val2->name;
                        //                              }else{
                        //                                  $challengename = 'Win-'.$val2->win_amount;
                        //                              }
                        //                              $email = $registeruserdetails->email;
                        //                              $emailsubject = 'Challenge Cancelled-Refund initiated!';
                        //                              $content='<p><strong>Dear Challenger </strong></p>';
                        //                              $content.='<p>Unfortunately the challenge '.$challengename.' of match '.date('M d Y h:i:a',strtotime($listmatches->start_date)).' '.$listmatches->title.' has cancelled due to lack of users and your entry fee for the match is getting refunded back to your wallet.</p>';
                        //                              $msg = Helpers::mailheader();
                        //                              $msg.= Helpers::mailbody($content);
                        //                              $msg.= Helpers::mailfooter();
                        //                              // Helpers::mailsentFormat($email,$emailsubject,$msg);
                        //                              //notifications//
                        //                              $datan['title'] = 'Refund Amount of Rs.'.$val2->entryfee.' for challenge cancellation';
                        //                              $datan['userid'] = $val3->user_id;
                        //                          //  DB::table('notifications')->insert($datan);
                        //                          }
                        //                      }
                                                
                        //                  }
                        //          }
                        //      }
                        // });
                        // $iscontest['Is_ContestRefund'] = 1;
                        // $listmatches = DB::table('listmatches')->where('matchkey',$match_key)->update($iscontest);
                        // return 1;
                        // }

                        // public static function refund_amount($match_key){
                        //  date_default_timezone_set('Asia/Kolkata');
                        //  DB::table('joinedleauges')->where('matchkey',$match_key)->select('challengeid','userid','id')->orderBy('created_at')
                        //  ->chunk(100, function ($joinedleauges) use ($match_key) {
                        //  $listmatches = DB::table('listmatches')->where('matchkey',$match_key)->first();
                        //  foreach($joinedleauges as $val1){
                        //  $matchchallenges = DB::table('matchchallenges')->where('id',$val1->challengeid)->where('status','!=','canceled')->get();
                        //  foreach($matchchallenges as $val2){
                        //  // calculate the 50% users//
                        //  $takeflag = 0;
                        //  $countusers = (50/100)*$val2->maximum_user;
                        //  if($val2->confirmed_challenge==1){
                            
                        //  }else{
                        //  if($val2->maximum_user > $val2->joinedusers){
                        //  $takeflag = 1;
                        //  }
                        //  }
                        //  if($takeflag==1){
                        //  $leaugestransactions = Leaugestransactions::where('matchkey',$match_key)->where('challengeid',$val1->challengeid)->get();
                        //  foreach($leaugestransactions as $val3){
                        //  $entryfee=$val2->entryfee;
                        //  $findlastow = UserBalance::where('user_id',$val3->user_id)->first();
                        //  if(!empty($findlastow)){
                        //  $dataq['balance'] = $findlastow->balance+$val3->balance;
                        //  $dataq['winning'] = $findlastow->winning+$val3->winning;
                        //  $dataq['bonus'] = $findlastow->bonus+$val3->bonus;
                        //  $dataq['commission'] = $findlastow->commission+$val3->commission;
                        //  UserBalance::where('id',$findlastow->id)->update($dataq);
                        //  // cancel the challenge //
                        //  $dasts['status']='canceled';
                        //  $curttitme = Carbon::now();
                        //  $dasts['updated_at'] = $curttitme;
                        //  DB::table('matchchallenges')->where('id',$val2->id)->update($dasts);
                        //  // entry in refund //
                        //  $refunddata['userid']=$val3->user_id;
                        //  $refunddata['amount']=$entryfee;
                        //  $refunddata['joinid']=$val3->joinid;
                        //  $refunddata['challengeid']=$val3->challengeid ;
                        //  $refunddata['reason']='Challenge canceled';
                        //  $refunddata['matchkey']=$match_key;
                        //  $refunddata['created_at']=date('Y-m-d H:i:s');
                        //  DB::table('refunds')->insert($refunddata);
                        //  // end entry in refund data//
                        //  //transactions//
                        //  $registeruserdetails = User::where('id',$val3->user_id)->first();
                        //  $datatr['transaction_id'] = 'REFUND-'.rand(100,999).$val3->user_id;
                        //  $datatr['type'] = 'Refund amount';
                        //  $datatr['transaction_by'] = 'SI';
                        //  $datatr['amount'] = $entryfee;
                        //  $datatr['paymentstatus'] = 'confirmed';
                        //  $datatr['challengeid'] = $val3->challengeid;
                        //  $datatr['bonus_amt'] = $val3->bonus;
                        //  $datatr['win_amt'] = $val3->winning;
                        //  $datatr['addfund_amt'] = $val3->balance;
                        //  $datatr['bal_bonus_amt'] = $dataq['bonus'];
                        //  $datatr['bal_win_amt'] = $dataq['winning'];
                        //  $datatr['bal_fund_amt'] = $dataq['balance'];
                        //  $datatr['userid'] = $val3->user_id;
                        //  $datatr['created_at'] = date('Y-m-d H:i:s');
                        //  $datatr['bal_comm_amt'] = $val3->commission;
                        //  $datatr['total_available_amt'] = $findlastow->balance+$findlastow->winning+$findlastow->bonus+$findlastow->commission+$entryfee;
                        //  DB::table('transactions')->insert($datatr);
                            
                        //  //totaljoined table start
                        //  $deductcon = DB::table('totalJoinedStats')->where('matchkey',$match_key)->where('userid',$val3->user_id)->first();
                        //  if(!empty($deductcon)){
                        //  $allcon['totalJoinedContest'] = $deductcon->totalJoinedContest - 1;
                        //  DB::table('totalJoinedStats')->where('userid', $val3->user_id)->where('matchkey',$match_key)->update($allcon);
                        //  }
                        //  //totaljoined table end
                        //  //mail//
                        //  $challengename = "";
                        //  if($val2->name!=""){
                        //  $challengename = $val2->name;
                        //  }else{
                        //  $challengename = 'Win-'.$val2->win_amount;
                        //  }
                        //  $email = $registeruserdetails->email;
                        //  $emailsubject = 'Challenge Cancelled-Refund initiated!';
                        //  $content='<p><strong>Dear Challenger </strong></p>';
                        //  $content.='<p>Unfortunately the challenge '.$challengename.' of match '.date('M d Y h:i:a',strtotime($listmatches->start_date)).' '.$listmatches->title.' has cancelled due to lack of users and your entry fee for the match is getting refunded back to your wallet.</p>';
                        //  $msg = Helpers::mailheader();
                        //  $msg.= Helpers::mailbody($content);
                        //  $msg.= Helpers::mailfooter();
                        //  // Helpers::mailsentFormat($email,$emailsubject,$msg);
                        //  //notifications//
                        //  $datan['title'] = 'Refund Amount of Rs.'.$val2->entryfee.' for challenge cancellation';
                        //  $datan['userid'] = $val3->user_id;
                        //  // DB::table('notifications')->insert($datan);
                        //  }
                        //  }
                            
                        //  }
                        //  }
                        //  }
                        //  });
                        //  $iscontest['Is_ContestRefund'] = 1;
                        //  $listmatches = DB::table('listmatches')->where('matchkey',$match_key)->update($iscontest);
                        //  return 1;
                        //  }
                        public static function refund_amount($match_key){
                            date_default_timezone_set('Asia/Kolkata');
                            
                            $listmatches = DB::table('listmatches')->where('matchkey',$match_key)->first(); //print_r($listmatches);
                            $getcurrentdate = date('Y-m-d H:i:s');
                            // echo $getcurrentdate;
                            $matchtimings = $listmatches->start_date;
                            
                            if($getcurrentdate < $matchtimings){
                            return true;
                            }
                            DB::table('joinedleauges')->where('matchkey',$match_key)->select('challengeid','userid','id')->orderBy('created_at')
                            ->chunk(100, function ($joinedleauges) use ($match_key) {
                            $listmatches = DB::table('listmatches')->where('matchkey',$match_key)->first();
                            foreach($joinedleauges as $val1){
                            $matchchallenges = DB::table('matchchallenges')->where('id',$val1->challengeid)->where('status','!=','canceled')->get();
                            foreach($matchchallenges as $val2){
                            // calculate the 50% users//
                            $takeflag = 0;
                            $countusers = (50/100)*$val2->maximum_user;
                            if($val2->confirmed_challenge==1){
                            
                            }else{
                            if($val2->maximum_user > $val2->joinedusers){
                            $takeflag = 1;
                            }
                            }
                            if($takeflag==1){
                            $leaugestransactions = Leaugestransactions::where('matchkey',$match_key)->where('challengeid',$val1->challengeid)->get();
                            foreach($leaugestransactions as $val3){
                            $entryfee=$val2->entryfee;
                            $findlastow = UserBalance::where('user_id',$val3->user_id)->first();
                            if(!empty($findlastow)){
                            $dataq['balance'] = $findlastow->balance+$val3->balance;
                            $dataq['winning'] = $findlastow->winning+$val3->winning;
                            $dataq['bonus'] = $findlastow->bonus+$val3->bonus;
                            $dataq['commission'] = $findlastow->commission+$val3->commission;
                            UserBalance::where('id',$findlastow->id)->update($dataq);
                            // cancel the challenge //
                            $dasts['status']='canceled';
                            $curttitme = Carbon::now();
                            $dasts['updated_at'] = $curttitme;
                            DB::table('matchchallenges')->where('id',$val2->id)->update($dasts);
                            // entry in refund //
                            $refunddata['userid']=$val3->user_id;
                            $refunddata['amount']=$entryfee;
                            $refunddata['joinid']=$val3->joinid;
                            $refunddata['challengeid']=$val3->challengeid ;
                            $refunddata['reason']='Challenge canceled';
                            $refunddata['matchkey']=$match_key;
                            $refunddata['created_at']=date('Y-m-d H:i:s');
                            DB::table('refunds')->insert($refunddata);
                            // end entry in refund data//
                            //transactions//
                            $registeruserdetails = User::where('id',$val3->user_id)->first();
                            $datatr['transaction_id'] = 'REFUND-'.rand(10000,99999).$val3->user_id;
                            $datatr['type'] = 'Refund amount';
                            $datatr['transaction_by'] = 'SI';
                            $datatr['amount'] = $entryfee;
                            $datatr['paymentstatus'] = 'confirmed';
                            $datatr['challengeid'] = $val3->challengeid;
                            $datatr['bonus_amt'] = $val3->bonus;
                            $datatr['win_amt'] = $val3->winning;
                            $datatr['addfund_amt'] = $val3->balance;
                            $datatr['bal_bonus_amt'] = $dataq['bonus'];
                            $datatr['bal_win_amt'] = $dataq['winning'];
                            $datatr['bal_fund_amt'] = $dataq['balance'];
                            $datatr['userid'] = $val3->user_id;
                            $datatr['created_at'] = date('Y-m-d H:i:s');
                            $datatr['bal_comm_amt'] = $val3->commission;
                            $datatr['total_available_amt'] = $findlastow->balance+$findlastow->winning+$findlastow->bonus+$findlastow->commission+$entryfee;
                            DB::table('transactions')->insert($datatr);
                            
                            //totaljoined table start
                            $deductcon = DB::table('totalJoinedStats')->where('matchkey',$match_key)->where('userid',$val3->user_id)->first();
                            if(!empty($deductcon)){
                            $allcon['totalJoinedContest'] = $deductcon->totalJoinedContest - 1;
                            DB::table('totalJoinedStats')->where('userid', $val3->user_id)->where('matchkey',$match_key)->update($allcon);
                            }
                            //totaljoined table end
                            //mail//
                            $challengename = "";
                            if($val2->name!=""){
                            $challengename = $val2->name;
                            }else{
                            $challengename = 'Win-'.$val2->win_amount;
                            }
                            $email = $registeruserdetails->email;
                            $emailsubject = 'Challenge Cancelled-Refund initiated!';
                            $content='<p><strong>Dear Challenger </strong></p>';
                            $content.='<p>Unfortunately the challenge '.$challengename.' of match '.date('M d Y h:i:a',strtotime($listmatches->start_date)).' '.$listmatches->title.' has cancelled due to lack of users and your entry fee for the match is getting refunded back to your wallet.</p>';
                            $msg = Helpers::mailheader();
                            $msg.= Helpers::mailbody($content);
                            $msg.= Helpers::mailfooter();
                            // Helpers::mailsentFormat($email,$emailsubject,$msg);
                            //notifications//
                            $datan['title'] = 'Refund Amount of Rs.'.$val2->entryfee.' for challenge cancellation';
                            $datan['userid'] = $val3->user_id;
                            // DB::table('notifications')->insert($datan);
                            }
                            }
                            
                            }
                            }
                            }
                            });
                            $iscontest['Is_ContestRefund'] = 1;
                            $listmatches = DB::table('listmatches')->where('matchkey',$match_key)->update($iscontest);
                            return 1;
                            }
                        public function sortBySubArrayValue(&$array, $key, $dir='asc') {
                
                            $sorter=array();
                            $rebuilt=array();
                        
                            //make sure we start at the beginning of $array
                            reset($array);
                        
                            //loop through the $array and store the $key's value
                            foreach($array as $ii => $value) {
                            $sorter[$ii]=$value[$key];
                            }
                        
                            //sort the built array of key values
                            if ($dir == 'asc') asort($sorter);
                            if ($dir == 'desc') arsort($sorter);
                        
                            //build the returning array and add the other values associated with the key
                            foreach($sorter as $ii => $value) {
                            $rebuilt[$ii]=$array[$ii];
                            }
                        
                            //assign the rebuilt array to $array
                            $array=$rebuilt;
                        }
                        public function refer_bonus_list(){
                            $user_id = $_GET['userid'];
                            $users = DB::table('refer_bonus')->join('registerusers','registerusers.id','=','refer_bonus.refered_by')->where('refer_bonus.user_id',$user_id)->get();
                            echo json_encode($users);die;
                        }
                        public function distribute_winning_amount($matchkey,$match_type){
                            $entryfee = 0;
                            $winamt = '';
                                $listmatches = DB::table('listmatches')->where('matchkey',$matchkey)->where('final_status','IsClosed')->orWhere('status','completed')->first();
                                if(!empty($listmatches)){
                                    $matchchallenges = DB::table('matchchallenges')->where('matchkey',$matchkey)->where('marathon','!=',1)->where('status','!=','canceled')->get();
                                    if(!empty($matchchallenges)){
                                        foreach($matchchallenges as $val2){
                                            $flag=0;
                                            if($val2->confirmed_challenge==1){
                                                $flag=1;
                                            }else{
                                                if($val2->maximum_user == $val2->joinedusers){
                                                    $flag=1;  
                                                }
                                            }
                                            $challengeid = $val2->id;
                                            $entryfee = $val2->entryfee;
                                            $user_points=array();
                                            if($flag==1){
                                                $joinedleauges = DB::table('joinedleauges')->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')->where('joinedleauges.matchkey',$matchkey)->where('joinedleauges.challengeid',$val2->id)->select('joinedleauges.userid','joinedleauges.teamid','points','joinedleauges.id as jid','matchchallenges.entryfee')->join('jointeam','jointeam.id','=','joinedleauges.teamid')->get();
                                                if(!empty($joinedleauges)){
                                                    $lp=0;
                                                    foreach($joinedleauges as $jntm){
                                                        $user_points[$lp]['id']=$jntm->userid;
                                                        $user_points[$lp]['points']=$jntm->points;
                                                        $user_points[$lp]['joinedid']=$jntm->jid;
                                                        $lp++;
                                                    }
                                                }
                                                // 5% private challenge bonus 
                                                if($val2->created_by !=0 && $flag ==1 ){
                                                    $gainAmount = $val2->win_amount * 0.05;
                                                    $balance_private  = DB::table('userbalances')->where('user_id',$val2->created_by)->first(); 
                                                    $dataUpdate1['bonus'] = $balance_private->bonus + $gainAmount;
                                                    DB::table('userbalances')->where('user_id',$val2->created_by)->update($dataUpdate1);
                                                    $transactionData_private['userid'] = $val2->created_by;
                                                    $transactionData_private['type'] = 'Private Challenge Bonus';
                                                    $transactionData_private['transaction_id'] = 'SI-'.rand(1000,9999).$val2->created_by;
                                                    $transactionData_private['transaction_by'] = 'SI';
                                                    $transactionData_private['amount'] = $gainAmount;
                                                    $transactionData_private['bonus_amt'] = $gainAmount;
                                                    $transactionData_private['bal_bonus_amt'] = $balance_private->bonus + $gainAmount;
                                                    $transactionData_private['bal_win_amt'] = $balance_private->winning;
                                                    $transactionData_private['bal_fund_amt'] = $balance_private->balance;
                                                    $transactionData_private['total_available_amt'] = $balance_private->bonus + $gainAmount + $balance_private->winning + $balance_private->balance;
                                                    $curntime = Carbon::now();
                                                    $transactionData_private['created_at'] = $curntime;
                                                    $transactionData_private['updated_at'] = $curntime;
                                                    DB::table('transactions')->insert($transactionData_private);
                                                    //notifications//
                                                    $titleget = 'Congrats! You earn money for refer.';
                                                    $message = 'You earn bonus of Rs.'.$gainAmount.' for private challenge';
                                                    Helpers::sendnotification($titleget,$message,'',$val2->created_by);
                                                            
                                                }
                                                // end of 5% bonus
                    
                                                if(!empty($user_points)){
                                                    $matchpricecards = DB::table('matchpricecards')->where('matchkey',$matchkey)->where('challenge_id',$val2->id)->get();
                                                    $prc_arr=array();
                                                    if($val2->contest_type == 'Percentage'){
                                                        $gtjnusers = $val2->joinedusers;
                                                        $userstowin = $val2->winning_percentage;
                                                        $this->sortBySubArrayValue($user_points, 'points', 'desc');
                                                        $toWin = floor($gtjnusers*$userstowin/100);
                                                        for($i = 0; $i< $toWin; $i++){
                                                            $prc_arr[$i+1]=$val2->win_amount;
                                                        }
                                                    }
                                                    else
                                                    {
                                                        if(!empty($matchpricecards)){
                                                            foreach($matchpricecards as $prccrd){
                                                                $min_position=$prccrd->min_position;
                                                                $max_position=$prccrd->max_position;
                                                                for($i=$min_position;$i<$max_position;$i++){
                                                                    $prc_arr[$i+1]=$prccrd->price;
                                                                }
                                                            }
                                                        }
                                                        else{
                                                            $prc_arr[1]=$val2->win_amount;
                                                        }
                                                    }
                                                    $count=count($prc_arr);
                                                    $poin_user=array();
                                                    foreach($user_points as $usr){
                    
                                                        $ids_str="";
                                                        $ids_arr = array();
                                                        if(array_key_exists("'".$usr['points']."'",$poin_user)){
                                                                if(isset($poin_user["'".$usr['points']."'"]['joinedid'])){
                                                                    $ids_str=implode(',',$poin_user["'".$usr['points']."'"]['joinedid']);
                                                                }
                                                                $ids_str=$ids_str.','.$usr['joinedid'];
                                                                $ids_arr=explode(',',$ids_str);
                                                                $poin_user["'".$usr['points']."'"]['joinedid']=$ids_arr;
                                                                $poin_user["'".$usr['points']."'"]['points']=$usr['points'];
                                                                $poin_user["'".$usr['points']."'"]['id']=$usr['id'];
                                                            }
                                                            else{
                                                            $poin_user["'".$usr['points']."'"]['id']=$usr['id'];
                                                            $poin_user["'".$usr['points']."'"]['points']=$usr['points'];
                                                            $poin_user["'".$usr['points']."'"]['joinedid'][0]=$usr['joinedid'];
                                                            }
                                                            
                                                    }
                                                    $this->sortBySubArrayValue($poin_user, 'points', 'desc');
                                                    
                                                    $win_usr=array();
                                                    $win_cnt=0;
                                                    foreach($poin_user as $kk=>$pu){
                                                        if($win_cnt < $count){
                                                            $win_usr[$kk]['min']=$win_cnt+1;
                                                            $win_cnt=$win_cnt+count($pu['joinedid']);
                                                            $win_usr[$kk]['max']=$win_cnt;
                                                            $win_usr[$kk]['count']=count($pu['joinedid']);
                                                            $win_usr[$kk]['joinedid']=$pu['joinedid'];
                                                        }else{
                                                            break;
                                                        }
                                                    }
                                                    
                                                    $final_poin_user=array();
                                                    foreach($win_usr as $ks=>$ps){
                                                        if($ps['count']==1){
                                                            $final_poin_user[$ps['joinedid'][0]]['points']=$ks;
                                                            $final_poin_user[$ps['joinedid'][0]]['amount']=$prc_arr[$ps['min']];
                                                            $final_poin_user[$ps['joinedid'][0]]['rank']=$ps['min'];
                                                        }
                                                        else{
                                                            $ttl=0;$avg_ttl=0;
                                                            for($jj=$ps['min'];$jj<=$ps['max'];$jj++){
                                                                $sm=0;
                                                                if(isset($prc_arr[$jj])){
                                                                    $sm=$prc_arr[$jj];
                                                                }
                                                                $ttl=$ttl+$sm;
                                                            }
                                                            $avg_ttl=$ttl/$ps['count'];
                                                            foreach($ps['joinedid'] as $fnl){
                                                                $final_poin_user[$fnl]['points']=$ks;
                                                                $final_poin_user[$fnl]['amount']=$avg_ttl;
                                                                $final_poin_user[$fnl]['rank']=$ps['min'];
                                                            }
                                                        }
                                                    }
                                                    if(!empty($final_poin_user)){
                                                    foreach($final_poin_user as $fpuskjoinid=>$fpusv){
                                                        $finduserid = DB::table('joinedleauges')->where('id',$fpuskjoinid)->select('userid')->first();
                                                        $fpusk = $finduserid->userid;
                                                        $transactionidsave = 'WIN-'.rand(1000,99999).$challengeid;
                                                        $fres['userid'] = $fpusk;
                                                        $fres['points'] = str_replace("'", "", $fpusv['points']);
                                                        $fres['amount'] = round($fpusv['amount'],2);
                                                        $fres['rank'] = $fpusv['rank'];
                                                        $fres['matchkey'] = $matchkey;
                                                        $fres['challengeid'] = $challengeid;
                                                        $fres['transaction_id'] = $transactionidsave;
                                                        $fres['joinedid'] = $fpuskjoinid;
                                                        $findalreexist = DB::table('finalresults')->where('matchkey',$matchkey)->where('challengeid',$challengeid)->where('joinedid',$fpuskjoinid)->where('rank',$fpusv['rank'])->where('amount',round($fpusv['amount'],2))->where('points',str_replace("'", "", $fpusv['points']))->where('userid',$fpusk)->first();
                                                        if(empty($findalreexist)){
                                                            DB::table('finalresults')->insert($fres);
                                                            $fpusv['amount'] = round($fpusv['amount'],2);
                                                            if(($fpusv['amount'] - $entryfee)>10000){
                                                                $tdsdata['tds_amount'] = (31.2/100)*($fpusv['amount'] - $entryfee);
                                                                $tdsdata['amount'] = $fpusv['amount'];
                                                                $remainingamount = $fpusv['amount']-$tdsdata['tds_amount'];
                                                                $tdsdata['userid'] = $fpusk;
                                                                $tdsdata['challengeid'] = $val2->id;
                                                                DB::table('tdsdetails')->insert($tdsdata);
                                                                $fpusv['amount'] = $remainingamount;
                                                                //user balance//
                                                                $registeruserdetails = DB::table('registerusers')->where('id',$fpusk)->first();
                                                                $findlastow = DB::table('userbalances')->where('user_id',$fpusk)->first();
                                                                $dataqs['winning'] =  $findlastow->winning+$fpusv['amount'];
                                                                DB::table('userbalances')->where('id',$findlastow->id)->update($dataqs);
                                                                $winamt = DB::table('totalJoinedStats')->where('userid',$fpusk)->where('matchkey',$matchkey)->first();
                                                                if(!empty($winamt)){
                                                                    $newwin['totalWon'] = $winamt->totalWon + $fpusv['amount'];
                                                                    DB::table('totalJoinedStats')->where('userid',$fpusk)->where('matchkey',$matchkey)->update($newwin);
                                                                }
                                                                //transactions entry//
                                                                $datatr['transaction_id'] = $transactionidsave;
                                                                $datatr['type'] = 'Won A Contest';
                                                                $datatr['transaction_by'] = 'SI';
                                                                $datatr['amount'] = $fpusv['amount'];
                                                                $datatr['paymentstatus'] = 'confirmed';
                                                                $datatr['challengeid'] = $val2->id;
                                                                $datatr['win_amt'] = $fpusv['amount'];
                                                                $datatr['bal_bonus_amt'] = $findlastow->bonus;
                                                                $datatr['bal_win_amt'] = $dataqs['winning'];
                                                                $datatr['bal_fund_amt'] = $findlastow->balance;
                                                                $datatr['userid'] = $fpusk;
                                                                $datatr['total_available_amt'] = $findlastow->balance+$dataqs['winning']+$findlastow->bonus;
                                                                $curntime = Carbon::now();
                                                                $datatr['created_at'] = $curntime;
                                                                $datatr['updated_at'] = $curntime;
                                                                DB::table('transactions')->insert($datatr);
                                                                //notifications entry//
                                                                $datanot['title'] = 'You won amount Rs.'.$fpusv['amount'].' and 30% amount of '.$tdsdata['amount'].' deducted due to TDS.';
                                                                $datanot['userid'] = $fpusk;
                                                                DB::table('notifications')->insert($datanot);
                                                                //ConProfitjob::dispatch($fpusk,$matchkey);
                                                                //push notifications//
                                                                $titleget = 'Congrats! You won a match.';
                                                    //          Helpers::sendnotification($titleget,$datanot['title'],'',$fpusk);
                                                                //end push notifications//
                                                                //mail//  
                                                                $challengename = "";
                                                                if($val2->name==""){
                                                                    $challengename = 'Win-'.$val2->win_amount;
                                                                }else{
                                                                    $challengename = $val2->name;
                                                                }
                                                                $email = $registeruserdetails->email;
                                                                $emailsubject = 'Congrats you won a challenge!';
                                                                $content='<p><strong>Dear Challenger </strong></p>';
                                                                $content.='<p>Congratulations. You have won a challenge of '.$challengename.' for match '.$listmatches->title.'  with points '.$fres['points'].'. An amount of Rs. '.$fpusv['amount'].' is transfered to your wallet and 30% amount is deducted due to Tax deduction as per government regulations. Enjoy!</p>';
                                                                $content.='<p> For details , please check account balance.</p>';
                                                                $msg = Helpers::mailheader();
                                                                $msg.= Helpers::mailbody($content);
                                                                $msg.= Helpers::mailfooter();
                                                            // Helpers::mailsentFormat($email,$emailsubject,$msg);
                                                        }else{
                                                        //user balance//
                                                        $registeruserdetails = DB::table('registerusers')->where('id',$fpusk)->first();
                                                        $findlastow = DB::table('userbalances')->where('user_id',$fpusk)->first();
                                                        $dataqs['winning'] =  $findlastow->winning+$fpusv['amount'];
                                                        DB::table('userbalances')->where('id',$findlastow->id)->update($dataqs);
                                                        $winamt = DB::table('totalJoinedStats')->where('userid',$fpusk)->where('matchkey',$matchkey)->first();
                                                                if(!empty($winamt)){
                                                                    $newwin['totalWon'] = $winamt->totalWon + $fpusv['amount'];
                                                                    DB::table('totalJoinedStats')->where('userid',$fpusk)->where('matchkey',$matchkey)->update($newwin);
                                                                }
                                                        if($fpusv['amount']>0){
                                                            //transactions entry//
                                                            $datatr['transaction_id'] = $transactionidsave;;
                                                            $datatr['type'] = 'Won A Contest';
                                                            $datatr['transaction_by'] = 'SI';
                                                            $datatr['amount'] = $fpusv['amount'];
                                                            $datatr['paymentstatus'] = 'confirmed';
                                                            $datatr['challengeid'] = $val2->id;
                                                            $datatr['win_amt'] = $fpusv['amount'];
                                                            $datatr['bal_bonus_amt'] = $findlastow->bonus;
                                                            $datatr['bal_win_amt'] = $dataqs['winning'];
                                                            $datatr['bal_fund_amt'] = $findlastow->balance;
                                                            $datatr['userid'] = $fpusk;
                                                            $datatr['total_available_amt'] = $findlastow->balance+$dataqs['winning']+$findlastow->bonus;
                                                            $curntime = Carbon::now();
                                                            $datatr['created_at'] = $curntime;
                                                            $datatr['updated_at'] = $curntime;
                                                            DB::table('transactions')->insert($datatr);
                                                            //notifications entry//
                                                            $datanot['title'] = 'You won amount Rs.'.$fpusv['amount'];
                                                            $datanot['userid'] = $fpusk;
                                                            DB::table('notifications')->insert($datanot);
                                                            //ConProfitjob::dispatch($fpusk,$matchkey);
                                                            //push notifications//
                                                            $titleget = 'Congrats! You Won a match!';  
                                                    //      Helpers::sendnotification($titleget,$datanot['title'],'',$fpusk);
                                                            //end push notifications//
                                                            //mail//
                                                            $challengename = "";
                                                            if($val2->name==""){
                                                                $challengename = 'Win-'.$val2->win_amount;
                                                            }else{
                                                                $challengename = $val2->name;
                                                            }
                                                            $email = $registeruserdetails->email;
                                                            $emailsubject = 'Congrats you won a challenge!';
                                                            $content='<p><strong>Dear Challenger </strong></p>';
                                                            $content.='<p>Congratulations. You have won a challenge of '.$challengename.' for match '.$listmatches->title.'  with points '.$fres['points'].'. An amount of Rs. '.$fpusv['amount'].' is transfered to your wallet. Enjoy!</p>';
                                                            $content.='<p> <strong> Note:- </strong> Winning amount will be credited in your wallet after tax deductions as per government regulations.</p>';
                                                            $msg = Helpers::mailheader();
                                                            $msg.= Helpers::mailbody($content);
                                                            $msg.= Helpers::mailfooter();
                                                            // Helpers::mailsentFormat($email,$emailsubject,$msg);
                                                        }
                                                        }
                                                    }   
                                                }
                                                //ConProfitjob::dispatch($matchkey);
                                            }
                                                }
                                                
                                            }
                                        } 
                                    }
                                }

                        }


                        public function refund_allamount($match_key){
                            $joinedleauges = DB::table('joinedleauges')->where('matchkey',$match_key)->select('challengeid','userid','id')->get();
                            $listmatches = DB::table('listmatches')->where('matchkey',$match_key)->first();
                            foreach($joinedleauges as $val1){
                                $matchchallenges = DB::table('matchchallenges')->where('id',$val1->challengeid)->where('status','!=','canceled')->get();
                                foreach($matchchallenges as $val2){
                                    $dasts['status']='canceled';
                                    DB::table('matchchallenges')->where('id',$val2->id)->update($dasts);
                                    $leaugestransactions = DB::table('leaugestransactions')->where('matchkey',$match_key)->where('challengeid',$val1->challengeid)->get();
                                    foreach($leaugestransactions as $val3){
                                        $entryfee=$val2->entryfee;
                                        $findlastow = DB::table('userbalances')->where('user_id',$val3->user_id)->first();
                                        $registeruserdetails = DB::table('registerusers')->where('id',$val3->user_id)->first();
                                        if(!empty($findlastow)){
                                            $dataq['balance'] =  $findlastow->balance+$val3->balance;
                                            $dataq['winning'] =  $findlastow->winning+$val3->winning;
                                            $dataq['bonus'] =  $findlastow->bonus+$val3->bonus;
                                            $dataq['commission'] =  $findlastow->commission+$val3->commission;
                                            $curttitme = Carbon::now();
                                            $dataqs['updated_at'] = $curttitme;
                                            DB::table('userbalances')->where('id',$findlastow->id)->update($dataq);
                                            // $dasts['status']='canceled';
                                            // DB::table('matchchallenges')->where('id',$val2->id)->update($dasts);
                                            // entry in refund //
                                            $findjoinid = 
                                            $refunddata['userid']=$val3->user_id;
                                            $refunddata['amount']=$entryfee;
                                            $refunddata['joinid']=$val3->joinid;
                                            $refunddata['challengeid']=$val1->challengeid;
                                            $refunddata['reason']='Match canceled or abandoned';
                                            $refunddata['matchkey']=$match_key;
                                            $refunddata['created_at'] = $curttitme;
                                            DB::table('refunds')->insert($refunddata);
                                            // end entry in refund data//
                                            //transactions//
                                            $registeruserdetails = DB::table('registerusers')->where('id',$val3->user_id)->first();
                                            $datatr['transaction_id'] = 'SI-REFUND-'.rand(100,999).$val3->user_id;
                                            $datatr['type'] = 'Challenge Joining Fee Refund';
                                            $datatr['transaction_by'] = 'SI';
                                            $datatr['amount'] = $entryfee;
                                            $datatr['paymentstatus'] = 'confirmed';
                                            $datatr['challengeid'] = $val2->id;
                                            $datatr['bonus_amt'] = $val3->bonus;
                                            $datatr['win_amt'] = $val3->winning;
                                            $datatr['addfund_amt'] = $val3->balance;
                                            $datatr['bal_bonus_amt'] = $dataq['bonus'];
                                            $datatr['bal_win_amt'] = $dataq['winning'];
                                            $datatr['bal_fund_amt'] = $dataq['balance'];
                                            $datatr['bal_comm_amt'] = $val3->commission;
                                            $datatr['created_at'] = date('Y-m-d H:i:s');
                                            $datatr['userid'] = $val3->user_id;
                                            $datatr['total_available_amt'] = $findlastow->balance+$findlastow->winning+$findlastow->bonus+$findlastow->commission+$entryfee;
                                            DB::table('transactions')->insert($datatr);
                                            //notifications//
                                            $datan['title'] = 'Refund Amount of Rs.'.$val2->entryfee.' for challenge cancellation';
                                            //push notifications//
                                            $titleget = 'Refund Amount!';
                                            //Helpers::sendnotification($titleget,$datan['title'],'',$val3->user_id);
                                            //end push notifications//
                                        }
                                    }
                                        
                                }
                            }
                            return 1;
                        }
                        
                        
                        public function match_result(){
                            $findalllistmatches = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.start_date as start_date','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->get();
                            
                            // $findwinners = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.end_date as end_date', DB::raw('count(listmatches.series) as total'), DB::raw("SELECT id ,COUNT(*) count FROM listmatches WHERE final_status != 'winnerdeclared'"))->groupBY('series.id')->get();
                            
                            // echo '<pre>';print_r($findwinners);die;
                            
                            // , DB::raw('count(joinedleauges.userid) as total'))->groupBY('matchchallenges.id')
                            return view('admin.matches.match_result',compact('findalllistmatches'));
                        }
                        
                    public function match_result_datatable(Request $request)
                    {
                        $columns = array( 
                                    0=>'series.id',
                                    1=>'series',
                                    2=>'num_of_matches',
                                    3=>'rem_winning_match',
                                );
                
                        $totalData = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.start_date as start_date','series.created_at as created_at','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->count();
                        $totalFiltered = $totalData; 
                        $limit = $request->input('length');
                        $start = $request->input('start');
                        $order = $columns[$request->input('order.0.column')];
                        $dir = $request->input('order.0.dir');
                            
                        if(empty($request->input('search.value')))
                        { 
                            $posts = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->select('series.name as series_name','series.num_of_matches','series.rem_winning_match','series.start_date as start_date','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->offset($start)->limit($limit)->orderBy('series.end_date','desc')->get();
                        }
                        else {
                            $search = $request->input('search.value'); 
                            
                            $posts =  DB::table('series')->join('listmatches','listmatches.series','=','series.id')->select('series.num_of_matches','series.rem_winning_match','series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.start_date as start_date','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->where('series.name', 'LIKE',"%{$search}%")
                                            ->offset($start)
                                            ->limit($limit)
                                            ->orderBy('series.end_date','desc')
                                            ->get();

                            $totalFiltered = $findalllistmatches = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.start_date as start_date','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->where('series.name','LIKE',"%{$search}%")
                                            ->count();
                        }
                        $i = 1;
                        $data = array();
                        if(!empty($posts))
                        {
                            foreach ($posts as $fmatch)
                            {
                                $seeeri = route('matches.match_detail',['id'=>$fmatch->series_id]);
                                $totalmatch = DB::table('listmatches')->where('series',$fmatch->series_id)->count();
                                $findalllistmatches = DB::table('listmatches')->Where('final_status','!=','IsCanceled')->Where('final_status','!=','IsAbandoned')
                                ->where('series',$fmatch->series_id)->where('final_status','!=','winnerdeclared')->count();
                                $td_dt=date('Y-m-d');
                                $mth_end_date=date('Y-m-d',strtotime($fmatch->end_date));
                                if($mth_end_date >= $td_dt){ $sttt = 'background:red;color:#fff;'; }else{ $sttt = 'background:green;color:#fff;'; } 
                                $nestedData['s_no'] = $i;
                                $nestedData['series'] = '<span class="'.$sttt.'"><a href="'.$seeeri.'">'.$fmatch->series_name .'</a></span>';
                                $nestedData['noofmatches'] = $totalmatch;
                                $nestedData['winner'] = $findalllistmatches;
                                // $nestedData['noofmatches'] = $fmatch->num_of_matches;
                                //$nestedData['winner'] = $fmatch->rem_winning_match;
                                $nestedData['date'] = date('d/m/y h:i:s a',strtotime($fmatch->start_date)).' TO '.date('d/m/y h:i:s a',strtotime($fmatch->end_date));
                                $data[] = $nestedData;
                                $i++;
                            }
                        }
                        
                        $json_data = array(
                                    "draw"            => intval($request->input('draw')),  
                                    "recordsTotal"    => intval($totalData),  
                                    "recordsFiltered" => intval($totalFiltered), 
                                    "data"            => $data   
                                    );
                            
                        echo json_encode($json_data); 
                        
                    }
                        
                        public function match_detail($id){
                            $findalllistmatches = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->join('matchchallenges','matchchallenges.matchkey','=','listmatches.matchkey')->where('series.id',$id)->where('listmatches.launch_status','launched')->select('matchchallenges.id as matchchallenges_id','listmatches.title as listmatches_title','listmatches.start_date as listmatches_start_date','listmatches.matchkey as listmatches_matchkey','series.id as series_id','listmatches.status as listmatches_status','listmatches.launch_status as listmatches_launch_status','listmatches.final_status as listmatches_final_status', DB::raw('count(matchchallenges.matchkey) as total_challenge'), DB::raw('sum(matchchallenges.joinedusers) as total_joinedusers'))->groupBY('listmatches.matchkey')->orderBy('listmatches.start_date','DESC')->get();
                            // dd($findalllistmatches);
                            return view('admin.matches.match_detail',compact('findalllistmatches'));
                        }
                        
                        public function PointStats_table($match){
                            $matchkey = unserialize(base64_decode($match));
                                $findmatchdetails = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                //          $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                            if($findmatchdetails->format == 'test'){
                            $match_points = DB::table('result_points')->join('players','players.id','=','result_points.playerid')->join('result_matches','result_matches.id','=','result_points.resultmatch_id')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_points.matchkey',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_points.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','result_matches.innings','teams.short_name as team_short_name')->get(); 
                            } else {
                            $match_points = DB::table('result_points')->join('players','players.id','=','result_points.playerid')->join('result_matches','result_matches.id','=','result_points.resultmatch_id')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_points.matchkey',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('result_points.playerid')->select('result_points.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','result_matches.innings','teams.short_name as team_short_name')->get(); 
                            }
                //          $match_points = DB::table('result_points')->join('players','players.id','=','result_points.playerid')->join('result_matches','result_matches.id','=','result_points.resultmatch_id')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_points.matchkey',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('result_points.playerid')->select('result_points.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','result_matches.innings','teams.short_name as team_short_name')->get(); 
                            //}
                            $i=1;$JsonFinal=array();
                        if(!empty($match_points))
                        {
                            foreach ($match_points as $value)
                            {
                                $data=array(
                                    $value->matchplayers_name.' - '.$value->matchplayers_role.' ('.$value->team_short_name.') ',
                                    $value->startingpoints,
                                    $value->runs,
                                    $value->bball,
                                    $value->fours,
                                    $value->sixs,
                                    $value->thirty,
                                    $value->halfcentury,
                                    $value->century,
                                    //$value->duck,
                                    $value->negative,
                                    $value->strike_rate,
                                    $value->overs,
                                    $value->brun,
                                    $value->wickets,
                                    $value->lbwBowled,
                                    $value->maidens,
                                    $value->economy_rate,
                                    $value->catch,
                                    $value->stumping,
                                    $value->thrower,
                                    $value->hitter,
                                    $value->total,
                                ); 
                                $i++;
                                $JsonFinal[]=$data;
                            }
                        }
                        
                        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
                        echo $jsonFinal1;
                        die;
                        }
                        public function bowler_table($match){
                            $matchkey = unserialize(base64_decode($match));
                                $findmatchdetails = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                                ////if($findmatchdetails->format == 'test'){
                                    $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                                //}else{
                                //$match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('result_matches.player_id')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                                //}
                            //  $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('result_matches.player_id')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                                //}
                //          $match_points = DB::table('result_points')->join('players','players.id','=','result_points.playerid')->join('result_matches','result_matches.id','=','result_points.resultmatch_id')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_points.matchkey',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_points.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','result_matches.innings','teams.short_name as team_short_name')->get(); 
                                $i=1;$JsonFinal=array();
                        if(!empty($match_scores))
                        {
                            foreach ($match_scores as $value)
                            {
                                if($value->bowling==1){
                        
                                $data=array(
                                    $value->matchplayers_name,
                                    $value->overs,
                                    $value->maiden_over,
                                    $value->balls,
                                    $value->grun,
                                    $value->wicket,
                                    $value->balldots,
                                    $value->extra,
                                    $value->economy_rate,
                                ); 
                                $i++;
                                $JsonFinal[]=$data;
                            }
                            }
                        }
                        
                        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
                        echo $jsonFinal1;
                        die;
                    }
                public function fielding_table($match){
                            $matchkey = unserialize(base64_decode($match));
                                $findmatchdetails = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                                if($findmatchdetails->format == 'test'){
                                $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                                }else{
                                $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('result_matches.player_id')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                                }
                            //  }
                //          $match_points = DB::table('result_points')->join('players','players.id','=','result_points.playerid')->join('result_matches','result_matches.id','=','result_points.resultmatch_id')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_points.matchkey',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_points.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','result_matches.innings','teams.short_name as team_short_name')->get(); 
                                $i=1;$JsonFinal=array();
                        if(!empty($match_scores))
                        {
                            foreach ($match_scores as $value)
                            {
                        
                                $data=array(
                                    $value->matchplayers_matchkey,
                                    $value->teams_team_key,
                                    $value->teams_team,
                                    $value->players_player_key,
                                    $value->matchplayers_name,
                                    $value->catch,
                                    $value->stumbed,
                                    $value->runouts,
                                ); 
                                $i++;
                                $JsonFinal[]=$data;
                            
                            }
                        }
                        
                        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
                        echo $jsonFinal1;
                        die;
                    }

                    public function team_table($match){
                            $matchkey = unserialize(base64_decode($match));
                                $findmatchdetails = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                            $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                    
                //          $match_points = DB::table('result_points')->join('players','players.id','=','result_points.playerid')->join('result_matches','result_matches.id','=','result_points.resultmatch_id')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_points.matchkey',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_points.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','result_matches.innings','teams.short_name as team_short_name')->get(); 
                                $i=1;$JsonFinal=array();
                        if(!empty($match_scores))
                        {
                            foreach ($match_scores as $value)
                            {
                                if($value->starting11==1){
                                    $a='True';
                                }else{
                                $a='No'; 
                                }
                                $data=array(
                                    $value->matchplayers_matchkey,
                                    $value->players_player_key,
                                    $value->matchplayers_name,
                                    $value->teams_team_key,
                                    $value->teams_team,
                                    $a,
                                    $value->matchplayers_role,
                                ); 
                                $i++;
                                $JsonFinal[]=$data;
                            }
                        }
                        
                        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
                        echo $jsonFinal1;
                        die;
                    }

                    public function batting_table($match){
                            $matchkey = unserialize(base64_decode($match));
                                $findmatchdetails = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                            //  if($findmatchdetails->format == 'test'){
                            $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                            //  }else{
                            //      $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('result_matches.player_id')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                            //  }

                //          $match_points = DB::table('result_points')->join('players','players.id','=','result_points.playerid')->join('result_matches','result_matches.id','=','result_points.resultmatch_id')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_points.matchkey',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_points.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','result_matches.innings','teams.short_name as team_short_name')->get(); 
                                $i=1;$JsonFinal=array();
                        if(!empty($match_scores))
                        {
                            foreach ($match_scores as $value)
                            {
                                if($value->batting==1){
                                    $number = $value->innings;
                                    $ends = array('th','st','nd','rd','th','th','th','th','th','th');
                                    if (($number %100) >= 11 && ($number%100) <= 13)
                                        $abbreviation = $number. 'th';
                                        else
                                    $abbreviation = $number. $ends[$number % 10];
                        
                                $data=array(
                                    $value->matchplayers_name,
                                    $value->out_str,
                                    $value->runs,
                                    $value->bball,
                                    $value->fours,
                                    $value->six,
                                    $value->duck,
                                    $value->strike_rate,
                                    
                                ); 
                                $i++;
                                $JsonFinal[]=$data;
                            }
                            }
                        }
                        
                        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
                        echo $jsonFinal1;
                        die;
                    }
                        
                        public function match_points($matchkey,Request $request){
                            $findmatchdetails = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                            //echo"<pre>"; print_r($findmatchdetails); die();
                            // if($findmatchdetails->format == 'test'){
                                $query = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid');
                            // }else{
                            //  $query = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('matchplayers.playerid')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid');
                            //}
                            //  $query = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('matchplayers.playerid')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid');
                            //}
                                if($request->has('playerName')){
                                    $query = $query->where('matchplayers.name','LIKE','%'.request('playerName').'%');
                                }
                                $match_scores = $query->get();
                                // dd($match_scores);
                                //echo"<pre>"; print_r($match_scores); die();
                                $match_points = DB::table('result_points')->join('players','players.id','=','result_points.playerid')->join('result_matches','result_matches.id','=','result_points.resultmatch_id')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_points.matchkey',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->groupBy('matchplayers.playerid')->select('result_points.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','result_matches.innings','teams.short_name as team_short_name')->get();
                // dd($match_points);
                            

                            return view('admin.matches.match_points',compact('match_scores','findmatchdetails','match_points'));
                        }
                        
                        public function join_users($matchkey){
                            return view('matches.join_users',compact('matchkey'));
                        }

                        public function select_join_person(Request  $request)
                        {
                            if ($request->isMethod('post')){
                                $matchkey = $request->matchkey;
                                $contest = $request->contest_type;
                                $listmatches = DB::table('listmatches')->where('matchkey',$matchkey)->select('title')->first();
                                if($contest == 'Amount'){
                            return view('matches.amount_based_report',compact('matchkey','listmatches'));
                        }
                        if($contest == 'Percentage'){
                            return view('matches.percent_based_report',compact('matchkey','listmatches'));
                        }
                        }
                }
                        public function percent_based_table($matchkey){
                            
                            $dat = DB::table('matchchallenges')->where('matchkey',$matchkey)->where('contest_type','=','Percentage')->get();

                            $i=1;$JsonFinal=array();
                        if(!empty($dat))
                        {
                            foreach ($dat as $value)
                            {
                                $findifrefunds = DB::table('refunds')->where('challengeid',$value->id)->first();
                                    $total_amt_received= 0;
                                    $profit_loss=0;
                                    $total_winning=0;
                                    $ref = 'No';
                                    $bbbbb = 'No';
                                    $ccccc = 'No';
                                    
                                    $a=0;
                                    $used_bonus_amt = DB::table('leaugestransactions')->where('challengeid',$value->id)->select('bonus')->get();
                                    
                                    foreach($used_bonus_amt as $hap){
                                        $a = $a + $hap->bonus;
                                    }


                                    $used_bonus_amt =$value->joinedusers;

                                    $total_winning=($value->winning_percentage*$value->win_amount*$value->joinedusers)/100;

                                    $total_amt_received = $value->entryfee*$value->joinedusers;

                                    $profit_loss=$total_amt_received - $value->win_amount;
                                    
                                    $amountrecevie = $total_amt_received - $a;
                                    $marginamt = $amountrecevie - $value->win_amount;
                                    if($amountrecevie > 0){
                                        $marginper = round(($marginamt/$amountrecevie)*100,2);
                                    }else{
                                        $marginper = 0;
                                    }
                                    
                                    if($marginamt > 0 && $amountrecevie > 0){
                                        $gstamt = $marginamt * 0.18;
                                        $gstper = round(($gstamt/$amountrecevie) * 100,2);
                                    }else{
                                        $gstamt = 0;
                                        $gstper = 0;
                                    }
                                    $proamt = $marginamt - $gstamt;
                                    if($amountrecevie > 0){
                                        $proper = round(($proamt/$amountrecevie) * 100,2);
                                    }else{
                                        $proper = 0;
                                    }

                                    $findifrefunds = DB::table('refunds')->where('challengeid',$value->id)->first();
                                    if(!empty($findifrefunds)){
                                        $ref = 'Yes';
                                    }
                                    if($value->is_bonus == 1){
                                        $bbbbb = 'Yes';
                                    }
                                    if($value->confirmed_challenge == 1){
                                        $ccccc = 'Yes';
                                    }
                                $data=array(
                                    $i,
                                    'Win-'.$value->win_amount,
                                    $value->contest_type,
                                    $value->winning_percentage,
                                    $value->entryfee,
                                    $value->win_amount,
                                    $value->joinedusers,
                                    $value->maximum_user,
                                    $ref,
                                    $bbbbb,
                                    $ccccc,
                                    $a,
                                    $total_winning,
                                    $total_amt_received,
                                    $amountrecevie,
                                    $a,
                                    $marginamt,
                                    $marginper,
                                    $gstamt,
                                    $gstper,
                                    $proamt,
                                    $proper,
                                
                                ); 
                                $i++;
                                $JsonFinal[]=$data;
                            }
                        }
                        
                        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
                        echo $jsonFinal1;
                        die;
                        }


                        public static function amount_based_table1($matchkey){
                            
                            $dat = DB::table('matchchallenges')->where('matchkey',$matchkey)->where('contest_type','=','Amount')->get();
                            $data = count($dat);
                            // echo '<pre>';print_r($data);die;
                            $i=1;$JsonFinal=array();
                        if(!empty($dat))
                        {
                            foreach ($dat as $value)
                            {
                                    $total_amt_received= 0;
                                    $profit_loss=0;
                                    $ref = 'No';
                                    $bbbbb = 'No';
                                    $ccccc = 'No';

                                    $a=0;



                        // First Level Commission
                        $fstlvlconprft = 0;
                        $firstlevelrefer = '';
                        $secondlevelrefer = '';
                        $secndlvlconprft =0;
                        $thrdlevelrefer = '';
                        $thrdlvlconprft =0;
                        $totalcontestprofit =0;
                            $firstlevelrefer = DB::table('transactions')->select(DB::raw("SUM(amount) as amount"))
                            ->where('type', 'CP Commission From  First level')
                            ->where('challengeid', $value->id)
                            ->first();
                            if(!empty($firstlevelrefer)){
                            $fstlvlconprft = round($firstlevelrefer->amount,2);
                            }
                            // Second Level
                                $secondlevelrefer = DB::table('transactions')->select(DB::raw("SUM(amount) as amount"))
                                ->where('type', 'CP Commission From  Second level')
                                ->where('challengeid', $value->id)
                                ->first();
                                if(!empty($secondlevelrefer)){
                                $secndlvlconprft = round($secondlevelrefer->amount,2);
                                }
                                //Third Level
                                $thrdlevelrefer = DB::table('transactions')->select(DB::raw("SUM(amount) as amount"))
                                    ->where('type', 'CP Commission From  Third level')
                                    ->where('challengeid', $value->id)
                                    ->first();
                                    if(!empty($thrdlevelrefer)){
                                    $thrdlvlconprft = round($thrdlevelrefer->amount,2);
                                    }
                                    $totalcontestprofit = $fstlvlconprft + $secndlvlconprft + $thrdlvlconprft;
                                    $used_bonus_amt = DB::table('transactions')->select('cons_bonus')->where('challengeid',$value->id)->get();
                                    foreach($used_bonus_amt as $hap){
                                        $a = $a + $hap->cons_bonus;
                                    }
                                    $findifrefunds = DB::table('refunds')->where('challengeid',$value->id)->first();
                                    if(!empty($findifrefunds)){
                                        $ref = 'Yes';
                                    }
                                    // sum of consumed bonus and contest commission
                                    $a = $a + $totalcontestprofit;
                                    $total_amt_received=$value->entryfee *$value->joinedusers;

                                    $profit_loss=$total_amt_received - $value->win_amount;
                                    $amountrecevie = $total_amt_received - $a;
                                    $marginamt = $amountrecevie - $value->win_amount;
                                    if($amountrecevie > 0){
                                        $marginper = round(($marginamt/$amountrecevie)*100,2);
                                    }else{
                                        $marginper = 0;
                                    }
                                    
                                    if($marginamt > 0 && $amountrecevie > 0){
                                        $gstamt = $marginamt * 0.18;
                                        $gstper = round(($gstamt/$amountrecevie) * 100,2);
                                    }else{
                                        $gstamt = 0;
                                        $gstper = 0;
                                    }
                                    $proamt = $marginamt - $gstamt;
                                    if($amountrecevie > 0){
                                        $proper = round(($proamt/$amountrecevie) * 100,2);
                                    }else{
                                        $proper = 0;
                                    }
                                    
                                    
                                    if($value->is_bonus == 1){
                                        $bbbbb = 'Yes';
                                    }
                                    if($value->confirmed_challenge == 1){
                                        $ccccc = 'Yes';
                                    }
                                    if($value->win_amount != 0){
                                        $Ratio = round($marginamt/$value->win_amount,10);
                                        
                                    }else{
                                        $Ratio = 0;
                                    }
                                    
                                        $getsaveto = array('contest_name' => 'Win-'.$value->win_amount , 'challengeid' => $value->id , 'matchkey' => $value->matchkey , 'contest_type' => $value->contest_type ,'win_per' => $value->winning_percentage , 'entryfee' => $value->entryfee , 'win_amount' => $value->win_amount , 'joinedusers' => $value->joinedusers , 'maximum_user' => $value->maximum_user , 'is_refund' => $ref , 'is_bonus' => $bbbbb , 'is_confirm' => $ccccc , 'bonus_used' => $a , 'total_amt_received' => $total_amt_received , 'net_amt_received' => $amountrecevie, 'margin_amt' => $marginamt , 'margin_ratio' => $Ratio , 'margin_per' => $marginper , 'gstamt' => $gstamt , 'gstper' => $gstper , 'proamt' => $proamt , 'proper' => $proper);
                                        $hh = DB::table('contest_profit_report')->where('challengeid',$value->id)->select('id')->first();
                                        if(empty($hh)){
                                            DB::table('contest_profit_report')->insert($getsaveto);
                                        }else{
                                            DB::table('contest_profit_report')->where('id',$hh->id)->update($getsaveto);
                                        }
                                $data=array(
                                    $i,
                                    'Win-'.$value->win_amount,
                                    $value->id,
                                    $value->matchkey,
                                    $value->contest_type,
                                    $value->winning_percentage,
                                    $value->entryfee,
                                    $value->win_amount,
                                    $value->joinedusers,
                                    $value->maximum_user,
                                    $ref,
                                    $bbbbb,
                                    $ccccc,
                                    $a,
                                    $total_amt_received,
                                    $amountrecevie,
                                    $a,
                                    $marginamt,
                                    $Ratio,
                                    $marginper,
                                    $gstamt,
                                    $gstper,
                                    $proamt,
                                    $proper,
                                
                                ); 
                                $i++;
                                $JsonFinal[]=$data;
                            }
                        }
                        }
                        public function amount_based_table($matchkey){
                            
                            $dat = DB::table('matchchallenges')->where('matchkey',$matchkey)->where('contest_type','=','Amount')->get();
                            $data = count($dat);
                            // echo '<pre>';print_r($data);die;
                            $i=1;$JsonFinal=array();
                        if(!empty($dat))
                        {
                            foreach ($dat as $value)
                            {
                                    $total_amt_received= 0;
                                    $profit_loss=0;
                                    $ref = 'No';
                                    $bbbbb = 'No';
                                    $ccccc = 'No';

                                    $a=0;
                                    $used_bonus_amt = DB::table('transactions')->where('challengeid',$value->id)->select('cons_bonus')->get();
                                    foreach($used_bonus_amt as $hap){
                                        $a = $a + $hap->cons_bonus;
                                    }
                                    $findifrefunds = DB::table('refunds')->where('challengeid',$value->id)->first();
                                    if(!empty($findifrefunds)){
                                        $ref = 'Yes';
                                    }
                                    

                                    $total_amt_received=$value->entryfee *$value->joinedusers;

                                    $profit_loss=$total_amt_received - $value->win_amount;
                                    $amountrecevie = $total_amt_received - $a;
                                    $marginamt = $amountrecevie - $value->win_amount;
                                    if($amountrecevie > 0){
                                        $marginper = round(($marginamt/$amountrecevie)*100,2);
                                    }else{
                                        $marginper = 0;
                                    }
                                    
                                    if($marginamt > 0 && $amountrecevie > 0){
                                        $gstamt = $marginamt * 0.18;
                                        $gstper = round(($gstamt/$amountrecevie) * 100,2);
                                    }else{
                                        $gstamt = 0;
                                        $gstper = 0;
                                    }
                                    $proamt = $marginamt - $gstamt;
                                    if($amountrecevie > 0){
                                        $proper = round(($proamt/$amountrecevie) * 100,2);
                                    }else{
                                        $proper = 0;
                                    }
                                    
                                    
                                    if($value->is_bonus == 1){
                                        $bbbbb = 'Yes';
                                    }
                                    if($value->confirmed_challenge == 1){
                                        $ccccc = 'Yes';
                                    }
                                    if($value->win_amount != 0){
                                        $Ratio = round($marginamt/$value->win_amount,10);
                                    }else{
                                        $Ratio = 0;
                                    }
                                        $getsaveto = array('contest_name' => 'Win-'.$value->win_amount , 'challengeid' => $value->id , 'matchkey' => $value->matchkey , 'contest_type' => $value->contest_type ,'win_per' => $value->winning_percentage , 'entryfee' => $value->entryfee , 'win_amount' => $value->win_amount , 'joinedusers' => $value->joinedusers , 'maximum_user' => $value->maximum_user , 'is_refund' => $ref , 'is_bonus' => $bbbbb , 'is_confirm' => $ccccc , 'bonus_used' => $a , 'total_amt_received' => $total_amt_received , 'net_amt_received' => $amountrecevie, 'margin_amt' => $marginamt , 'margin_ratio' => $Ratio , 'margin_per' => $marginper , 'gstamt' => $gstamt , 'gstper' => $gstper , 'proamt' => $proamt , 'proper' => $proper);
                                        $hh = DB::table('contest_profit_report')->where('challengeid',$value->id)->select('id')->first();
                                        if(empty($hh)){
                                            DB::table('contest_profit_report')->insert($getsaveto);
                                        }else{
                                            DB::table('contest_profit_report')->where('id',$hh->id)->update($getsaveto);
                                        }
                                $data=array(
                                    $i,
                                    'Win-'.$value->win_amount,
                                    $value->id,
                                    $value->matchkey,
                                    $value->contest_type,
                                    $value->winning_percentage,
                                    $value->entryfee,
                                    $value->win_amount,
                                    $value->joinedusers,
                                    $value->maximum_user,
                                    $ref,
                                    $bbbbb,
                                    $ccccc,
                                    $a,
                                    $total_amt_received,
                                    $amountrecevie,
                                    $a,
                                    $marginamt,
                                    $Ratio,
                                    $marginper,
                                    $gstamt,
                                    $gstper,
                                    $proamt,
                                    $proper,
                                
                                ); 
                                $i++;
                                $JsonFinal[]=$data;
                            }
                        }
                        
                        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
                        echo $jsonFinal1;
                        die;
                        }
                        public function join_users_table($matchkey){
                            $dat = DB::table('matchchallenges')->leftjoin('joinedleauges','joinedleauges.challengeid','=','matchchallenges.id')->where('matchchallenges.matchkey',$matchkey)->select('matchchallenges.id as matchchallenges_id','matchchallenges.entryfee as matchchallenges_entryfee','matchchallenges.win_amount as matchchallenges_win_amount','matchchallenges.maximum_user as matchchallenges_maximum_user','matchchallenges.grand as matchchallenges_grand', DB::raw('count(joinedleauges.userid) as total'))->groupBY('matchchallenges.id')->get();

                    }
                        public function player_points($matchkey,$playerid,Request $request){
                            $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('result_matches.player_id',$playerid)->where('matchplayers.matchkey',$matchkey)->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                            if ($request->isMethod('post')){
                                $input = Input::all();
                                unset($input['_token']);
                                
                                // if(){

                                // }
                                $rowCOllection = DB::table('result_matches')->where('match_key',$matchkey)->where('player_id',$playerid)->update($input);
                                Session::flash('message', 'Successfully updated challenges!');
                                Session::flash('alert-class', 'alert-success');
                                return route('matches.player_points',['id'=>$matchkey,'pid'=>$playerid]);
                            }
                            return view('admin.matches.player_points',compact('match_scores'));
                        }
                        
                        public function updatepoints(Request $request){
                                $matchkey = $request->matchkey;
                                $playerid = $request->playerid;
                                $field = $request->field;
                                $value = $request->value;
                                $innings = $request->innings;
                                $data[$field]=$value;
                                DB::table('result_matches')->where('match_key',$matchkey)->where('player_id',$playerid)->where('innings',$innings)->update($data);
                                
                                $val = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                                $match_type = $val->format;
                                $showpoints = MatchesController::player_point($matchkey,$match_type);
                                echo 1;die;
                            
                        }
                        
                        public function update_result_points(){
                            $matchplayers = DB::table('result_matches')->get();
                            if(!empty($matchplayers)){
                                foreach($matchplayers as $row){
                                    $data['startingpoints']=$row->starting11;
                                    $data['runs']=$row->runs;
                                    $data['fours']=$row->fours;
                                    $data['sixs']=$row->six;
                                    $data['duck']=$row->duck;
                                    $data['strike_rate']=$row->strike_rate;
                                    $data['wickets']=$row->wicket;
                                    $data['maidens']=$row->maiden_over;
                                    $data['economy_rate']=$row->economy_rate;
                                    $data['catch']=$row->catch;
                                    $data['stumping']=$row->stumbed;
                                    $data['negative']=$row->negative_points;
                                    $data['total']=$row->total_points;
                                    DB::table('result_points')->where('matchkey',$row->match_key)->where('playerid',$row->player_id)->update($data);
                                }
                            }
                        }
                        
                        public function updatematchfinalstatus($matchkey,$status,Request $request){
                            if ($request->isMethod('post')){
                                $in = $request->all();
                                $input['final_status']=$status;
                                $useremail = session('AdminDetail')->email;
                                $authuser = DB::table('users')->where('email',$useremail)->first();
                                $checkmpass = $authuser->masterpassword;
                                if(isset($in['master'])){
                                    if(!empty($in['master'])){
                                        if($checkmpass == $in['master']){
                                            $masterpassword = $in['master'];
                                        }else{
                                            Session::flash('message', 'Master password is incorrect!');
                                            Session::flash('alert-class', 'alert-danger');
                                            return redirect()->back();
                                        }
                                    }else{
                                        Session::flash('message', 'Please enter Master password!');
                                        Session::flash('alert-class', 'alert-danger');
                                        return redirect()->back();
                                    }
                                }else{
                                    if($status=='winnerdeclared' || $status=='IsCanceled' || $status=='IsAbandoned'){
                                        if(isset($in['master'])){
                                            if(!empty($in['master'])){
                                                $password = session('AdminDetail')->masterpassword;
                                                if($password != $in['master']){
                                                    Session::flash('message', 'Incorrect masterpassword');
                                                    Session::flash('alert-class', 'alert-danger');
                                                    return redirect::back();
                                                }
                                            }else{
                                                Session::flash('message', 'Please enter masterpassword');
                                                Session::flash('alert-class', 'alert-danger');
                                                return redirect::back();
                                            }
                                        }else{
                                            Session::flash('message', 'Please enter masterpassword');
                                            Session::flash('alert-class', 'alert-danger');
                                            return redirect::back();
                                        }
                                    }
                                }
                                    $findseries = DB::table('listmatches')->where('matchkey',$matchkey)->select('series','format')->first();
                                if($status=='IsAbandoned' || $status=='IsCanceled'){
                                // return Redirect()->action('MatchesController@refund_amount',$matchkey);
                                    $resultpoints = MatchesController::refund_allamount($matchkey);
                                }
                                if($status=='winnerdeclared'){
                                    $res = MatchesController::distribute_winning_amount($matchkey,$findseries->format);
                                }
                                DB::table('listmatches')->where('matchkey',$matchkey)->update($input);
                                    Session::flash('message', 'Match '.$status.' successfully!');
                                    Session::flash('alert-class', 'alert-success');
                                return redirect()->route('matches.match_detail',['id'=>$findseries->series]);
                        }
                        }
                        
                        public function updatemanually(Request $request){
                            if ($request->isMethod('post')){
                                $input = Input::all();
                                $matchkey = $input['matchkey'];
                                if($input['final_status']!=""){
                                    $data['final_status']=$input['final_status'];
                                    DB::table('listmatches')->where('matchkey',$matchkey)->update($data);
                                }
                                Session::flash('message', 'Match status successfully Updated!');
                                Session::flash('alert-class', 'alert-success');
                                return Redirect::back();
                            }
                        }
                        public function match_reviewed(Request $request){
                            if ($request->isMethod('post')){
                                $input = $request->all();
                                $matchkey = $input['matchkey'];
                                $data['final_status']=$input['final_status'];
                                $data['review']=$input['review'];
                                DB::table('listmatches')->where('matchkey',$matchkey)->update($data);
                                Session::flash('message', 'Match Reviewed successfully!');
                                Session::flash('alert-class', 'alert-success');
                                return Redirect::back();
                            }
                        }
                        public function marathon_result(){
                            $finduserpoints = array();
                            $findmarathon = array();
                            $findallseries = DB::table('series')->where('series_status','opened')->get();
                            if(isset($_GET['series'])){
                                $findmarathon = DB::table('marathon')->where('series',$_GET['series'])->first();
                                if(!empty($findmarathon)){
                                    $findbestmatches = $findmarathon->bestmatches;
                                }
                            }
                            return view('matches.marathon_result',compact('findallseries','findmarathon','findbestmatches'));
                        }
                        
                        public function viewwinners($matchkey){
                            $findwinners = array();
                            $this->amount_based_table1($matchkey);
                            return view('matches.viewwinners',compact('matchkey'));
                        }
                        public function viewwinnwers_databasetable(Request $request){
                            $findwinners = array();
                            $JsonFinal = array();
                            $conperuser = 0;
                            $matchkey = $request->matchkey;
                            $finduserjoinedleauges = DB::table('joinedleauges')->where('joinedleauges.matchkey',$matchkey)
                            ->join('jointeam','jointeam.id','=','joinedleauges.teamid')
                            ->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')
                            ->join('registerusers','registerusers.id','=','joinedleauges.userid')
                            ->orderBy('joinedleauges.challengeid','ASC')
                            ->select('matchchallenges.win_amount','matchchallenges.entryfee','matchchallenges.joinedusers',
                            'matchchallenges.name','matchchallenges.is_private','matchchallenges.confirmed_challenge',
                            'matchchallenges.maximum_user','matchchallenges.is_bonus','matchchallenges.grand',
                            'matchchallenges.bonus_type','matchchallenges.bonus_percentage','joinedleauges.*',
                            'registerusers.username as username','registerusers.email','registerusers.team',
                            'jointeam.points','jointeam.teamnumber')->get();
                            // echo"<pre>"; print_r($finduserjoinedleauges); die;
                            $sno = 0; 
                            $chngeid=false;
                            if(!empty($finduserjoinedleauges)){
                                foreach($finduserjoinedleauges as $joindetail){
                                    $cons_bonus = 0;
                                    $register = DB::table('registerusers')->where('id',$joindetail->userid)->select('team','mobile')->first();
                                    
                                    $ch = DB::table('leaugestransactions')->where('matchkey',$matchkey)->where('user_id',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->where('joinid',$joindetail->id)->first();
                                //  $transactionsid = DB::table('transactions')->where('matchkey',$matchkey)->where('user_id',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->where('joinid',$joindetail->id)->first();
                                //  $ch = DB::table('leaugestransactions')->where('matchkey',$matchkey)->where('user_id',$joindetail->userid)->where('challengeid',95994)->first();
                                //  echo"<pre>"; print_r($ch); 
                                    
                                    if(!empty($ch)){
                                        $cons_bonus = ($ch->bonus == 0) ? 0 :$ch->bonus;
                                    }else{
                                        $cons_bonus = 0;
                                    }
                                    $sno++;
                                    $findifrefunds = array();
                                    $findfinalresults = array();
                                    $findifrefunds = DB::table('refunds')->where('userid',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->first();
                                    $findfinalresults = DB::table('finalresults')->where('userid',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->where('joinedid',$joindetail->id)->first();
                                    $isconfirmed="NO";
                                    $contestreport = DB::table('contest_profit_report')->where('matchkey',$joindetail->matchkey)->where('challengeid',$joindetail->challengeid)->first();
                                    //  echo '<pre>';print_r($contestreport);die;
                                    $bonus_used=0;$margin_ratio=0;
                                    if(!empty($contestreport)){
                                        $bonus_used= $contestreport->bonus_used;
                                        $margin_ratio= $contestreport->margin_ratio;
                                    }
                                    if($joindetail->confirmed_challenge==1){
                                        $isconfirmed="YES";
                                    }
                                    $bonusallowed =0;
                                    if($joindetail->bonus_type == 'Percentage'){
                                        $bonusallowed = $joindetail->bonus_percentage;
                                        $bonusallowedamt = (($bonusallowed/100)*($joindetail->entryfee));
                                    }else{
                                        $bonusallowed = 'Rs'. $joindetail->bonus_percentage;
                                        $bonusallowedamt = $joindetail->bonus_percentage;
                                    }
                                    if($joindetail->is_bonus==1){
                                        $isbouns="YES";
                                    }else{
                                        $bonusallowed=0;
                                        $bonusallowedamt=0;
                                        $isbouns="NO";
                                    }
                                    $isprivate = "NO";
                                    if($joindetail->is_private==1){
                                        $isprivate = "YES";
                                    }
                                    $cname="";
                                    if($joindetail->name==""){
                                        if($joindetail->win_amount==0){
                                            $cname  = 'Net practice';
                                        }else{
                                            $cname  = 'Win Rs.'.$joindetail->win_amount;
                                        }
                                    }else{
                                        $cname = ucwords($joindetail->name);
                                    }
                                    $isrefund = "";$refundcreated=""; $refundamount="";
                                    
                                    if(!empty($findifrefunds)){ 
                                        $isrefund =1 ;
                                        $refundcreated = $findifrefunds->created_at;
                                        $refundamount= $findifrefunds->amount;
                                    }
                                    $isfindfinalresults = ""; $wincreated="";$isrank="";$winamount="";$transaction_id="";
                                    if(!empty($findfinalresults)){ 
                                        $isfindfinalresults =1 ;
                                        $wincreated = $findfinalresults->created;
                                        $isrank = $findfinalresults->rank;
                                        $winamount = $findfinalresults->amount;
                                        $transaction_id= $findfinalresults->transaction_id;
                                    }
                                    $findpricecards = DB::table('matchpricecards')
                                    ->where('challenge_id',$joindetail->challengeid)->get();
                                    $winners=0;
                                    if(!empty($findpricecards)){
                                        foreach($findpricecards as $prc){
                                            $winners+=$prc->winners;
                                        }
                                    }else{
                                        $winners=1;
                                    }
                                    $marginamt = 0;
                                    $gstamt = 0;
                                    if(!empty($winamount)){
                                        $marginamt = $winamount * $margin_ratio;
                                        if($marginamt > 0){
                                            $gstamt = $marginamt * 0.18;
                                        }
                                    
                                    }
                                    // First Level Commission
                                    $fstlvlconprft = 0;
                                    $firstlevelreferuser = 0;
                                    $scndlevelreferuser = 0;
                                    $secndlvlconprft =0;
                                    $thrdlevelreferuser =0;
                                    $thrdlvlconprft =0;
                                    $joindetail->userid;
                                    $totalcontestprofit =0;
                                    $firstlevelrefer = DB::table('registerusers')->where('id', $joindetail->userid)->first();
                                    if(!empty($firstlevelrefer)){
                                        $firstlevelreferuser = $firstlevelrefer->refer_id;
                                        $firstlevelrefer = DB::table('transactions')->where('userid',$firstlevelreferuser)
                                        ->where('type', 'CP Commission From  First level')
                                        ->where('challengeid', $joindetail->challengeid)
                                        ->first();
                                        if(!empty($firstlevelrefer)){
                                        $fstlvlconprft = round($firstlevelrefer->amount,2);
                                        }
                                        // Second Level
                                        $secndlevelrefer = DB::table('registerusers')->where('id', $firstlevelreferuser)->first();
                                        if(!empty($secndlevelrefer)){
                                            $scndlevelreferuser = $secndlevelrefer->refer_id;
                                            $secondlevelrefer = DB::table('transactions')->where('userid',$scndlevelreferuser)
                                            ->where('type', 'CP Commission From  Second level')
                                            ->where('challengeid', $joindetail->challengeid)
                                            ->first();
                                            if(!empty($secondlevelrefer)){
                                            $secndlvlconprft = round($secondlevelrefer->amount,2);
                                            }
                                            //Third Level  
                                            $thrdlevelrefer = DB::table('registerusers')->where('id', $scndlevelreferuser)->first();
                                            if(!empty($thrdlevelrefer)){
                                                $thrdlevelreferuser = $thrdlevelrefer->refer_id;
                                            $thrdlevelrefer = DB::table('transactions')->where('userid',$thrdlevelreferuser)
                                                ->where('type', 'CP Commission From  Third level')
                                                ->where('challengeid', $joindetail->challengeid)
                                                ->first();
                                                if(!empty($thrdlevelrefer)){
                                                $thrdlvlconprft = round($thrdlevelrefer->amount,2);
                                                }
                                            }   
                                        }
                                    }
                                    $totalcontestprofit = $fstlvlconprft + $secndlvlconprft + $thrdlvlconprft; 
                                    if($marginamt/$joindetail->joinedusers < 0)
                                    {
                                        $conperuser = 0;
                                    }
                                    else{
                                        $conperuser = $marginamt/$joindetail->joinedusers;
                                    }
                                    $data=array(
                                        $sno,
                                        $matchkey,
                                        $transaction_id,
                                        $joindetail->challengeid,
                                        1,
                                        $isrefund,
                                        $isfindfinalresults,
                                        $joindetail->userid,
                                        $joindetail->created_at,
                                        $refundcreated,
                                        $wincreated,
                                        $joindetail->email,
                                        $joindetail->username,
                                        $isrank,
                                        $refundamount,
                                        $winamount,
                                        $joindetail->points,
                                        $cname,
                                        $joindetail->entryfee,
                                        $isconfirmed,
                                        $bonusallowed,
                                        $bonusallowedamt,
                                        $isbouns,
                                        $cons_bonus,
                                        $joindetail->team,
                                        $joindetail->maximum_user,
                                        $isprivate,
                                        $winners,
                                        $joindetail->joinedusers,
                                        $register->mobile,
                                        $register->team." - ".$joindetail->teamnumber,
                                        $joindetail->win_amount,
                                        $bonus_used,
                                        $margin_ratio,
                                        $marginamt,
                                        $fstlvlconprft + $secndlvlconprft + $thrdlvlconprft,
                                        $fstlvlconprft,
                                        $firstlevelreferuser,
                                        $secndlvlconprft,
                                        $scndlevelreferuser,
                                        $thrdlvlconprft,
                                        $thrdlevelreferuser,
                                        $gstamt,
                                ); 
                                
                                    $JsonFinal[]=$data;
                                } 
                            }
                            $jsonFinal1 = json_encode(array('data' => $JsonFinal));
                        echo $jsonFinal1;
                        die;
                        }
                        
                        public function deductmoney($matchkey){
                            $findallfinalresults = DB::table('finalresults')->where('matchkey',$matchkey)->groupBy('joinedid')->get();
                            if(!empty($findallfinalresults)){
                                foreach($findallfinalresults as $fresults){
                                    $findifduplicate = DB::table('finalresults')->where('matchkey',$matchkey)->where('joinedid',$fresults->joinedid)->where('id','<>',$fresults->id)->get();
                                    if(!empty($findifduplicate)){
                                        foreach($findifduplicate as $duplicate){
                                            $gettransactionid = $duplicate->transaction_id;
                                            $findtransaction = DB::table('transactions')->where('transaction_id',$duplicate->transaction_id)->first();
                                            if(!empty($findtransaction)){
                                                DB::table('transactions')->where('id',$findtransaction->id)->delete();
                                            }
                                            $finduseramount = DB::table('userbalances')->where('user_id',$duplicate->userid)->first();
                                            $findwinning['winning'] = $finduseramount->winning-$duplicate->amount;
                                            
                                            if($findwinning['winning']<0){
                                                $findwinning['winning'] = 0;
                                            }
                                            $curttitme = Carbon::now();
                                            $findwinning['updated_at'] = $curttitme;
                                            DB::table('userbalances')->where('user_id',$duplicate->userid)->update($findwinning);
                                            DB::table('finalresults')->where('id',$duplicate->id)->delete();
                                            
                                        }
                                    }
                                }
                            }
                        }
                        
                        public function orderupcomingmatch(Request $request){
                            $currentt = date('Y-m-d H:i:s');
                            date_default_timezone_set('Asia/Kolkata');
                            $matchdatas = DB::table('listmatches')->where('launch_status','=','launched')->get();
                            
                            $matchdata = array();$matchupdatedata = array();
                            $i = 0;$ii = 0; $jj=2;
                            foreach($matchdatas as $value){
                                $currenttime = date('Y-m-d H:i:s', strtotime($value->start_date));
                                if($currenttime >= date('Y-m-d H:i:s',strtotime($currentt))){
                                    $matchdata[$i]['name'] = $value->name;
                                    $matchdata[$i]['order_no'] = $value->order_no;
                                    $matchdata[$i]['start_date'] = $value->start_date;
                                    $matchdata[$i]['matchkey'] = $value->matchkey;
                                }
                                $i++;
                            }
                            $matchdata = array_values($matchdata);
                            $sort =[];
                            foreach ($matchdata as $key => $part) {
                                $sort[$key] = strtotime($part['start_date']);
                            }
                           array_multisort($sort, SORT_ASC, $matchdata);
                        //  echo"<pre>"; print_r($matchdata); die;
                            if($request->isMethod('post')){
                                $input = $request->all();
                                $order_no  = $input['order_no'];
                                $matchkey  = $input['name'];


                                foreach ($matchdata as $valuess) {
                                    if($matchkey == $valuess['matchkey']){
                                        $updatedate['order_no'] = 1;
                                    }else{
                                        $updatedate['order_no'] = $jj;
                                        $jj++;
                                    }
                                    DB::table('listmatches')->where('matchkey',$valuess['matchkey'])->update($updatedate);
                                    $ii++;
                                }
                                return redirect()->back()->with('Success','Order no is update successful');




                                // $checkmatchdata = DB::table('listmatches')->where('matchkey',$matchkey)->where('launch_status','launched')->where('order_no',$order_no)->get();
                                // if(empty($checkmatchdata)){
                                //     DB::table('listmatches')->where('matchkey',$matchkey)->update($updatedate);
                                //     
                                // }else{
                                //     return redirect()->back()->with('danger','Order no is already in use');
                                // }
                            }
                            return view('admin.matches.orderupcomingmatch',compact('matchdata'));
                        }

                        public function orderdelete($matchkey){
                            date_default_timezone_set('Asia/Kolkata');
                            $listmatchesdata = DB::table('listmatches')->where('launch_status','launched')->where('order_no','<>',0)->orderBy('order_no','ASC')->get();
                            $currentt = date('Y-m-d H:i:s');
                        
                            $matchdata = array();
                            $matchordering = '';
                            $i = 0;$ii = 1;
                            if(!empty($listmatchesdata)){
                                foreach($listmatchesdata as $value){
                                    $currenttime = date('Y-m-d H:i:s', strtotime($value->start_date));
                                    if($currenttime >= date('Y-m-d H:i:s',strtotime($currentt))){
                                        $matchdata[$i]['name'] = $value->name;
                                        $matchdata[$i]['order_no'] = $value->order_no;
                                        $matchdata[$i]['start_date'] = $value->start_date;
                                        $matchdata[$i]['matchkey'] = $value->matchkey;
                                    }
                                    $i++;
                                }
                                $matchdata = array_values($matchdata);
                                foreach($matchdata as $values){
                                    if($matchkey == $values['matchkey']){
                                        $matchordering = $values['order_no'];
                                    }
                                }
                                if(!empty($matchordering)){
                                    $arrayindex = $matchordering-1;
                                    unset($matchdata[$arrayindex]);
                                }
                                $matchdata = array_values($matchdata);
                                foreach($matchdata as $valuesss){
                                    $order_noupadet['order_no'] = $ii;
                                    $matchordering = $valuesss['matchkey'];
                                    DB::table('listmatches')->where('matchkey',$matchordering)->update($order_noupadet);
                                    $ii++;
                                }
                                $order_noupadetre['order_no'] = 0;
                                DB::table('listmatches')->where('matchkey',$matchkey)->update($order_noupadetre);
                                if($request->isMethod('post')){
                                    return redirect()->action('MatchesController@orderupcomingmatch')->with('success','Order remove successfully');
                                }
                            }
                        }

                        public function orderupdate(){
                            $listmatchesdata = DB::table('listmatches')->where('launch_status','launched')->where('order_no','<>',0)->orderBy('order_no','ASC')->get();
                            $currentt = date('Y-m-d H:i:s');

                            if(!empty($listmatchesdata)){
                                foreach($listmatchesdata as $value){
                                    $currenttime = date('Y-m-d H:i:s', strtotime($value->start_date));
                                    if($currenttime == date('Y-m-d H:i:s',strtotime($currentt))){
                                        $matchdata = $value->matchkey;

                                        $this->orderdelete($matchdata);
                                    }
                                }
                            }
                        }
                    public function joininfodeletedata(){
                        $locktime = Carbon::now();
                        $findmatches = DB::table('listmatches')->Where('listmatches.status','started')
                        ->where('listmatches.second_inning', 0)
                        ->join('joininfo','listmatches.matchkey','=','joininfo.matchkey')->select('listmatches.matchkey','listmatches.id','listmatches.status')->groupBy('joininfo.matchkey')->get();
                        if(!empty($findmatches)){
                            foreach($findmatches as $match){
                                    DB::table('joininfo')->where('matchkey',$match->matchkey)->delete();
                        }
                        }
                    }
                    public static function GetLocalseason(){
                        $boarddata = DB::table('cricket_board')->get();
                        
                        if(!empty($boarddata)){
                            foreach($boarddata as $scheduledata){
                                $result= CricketapiController::GetLocalScheduleMatch($scheduledata->board_key);
                                if(!empty($result['data']['seasons'])){
                                    $seasons= $result['data']['seasons'];
                                    foreach ($seasons as $value) {
                                        $recentmatches= CricketapiController::GetLocalRecentSchedule($value['key']);
                                        if(!empty($recentmatches['data']['months'])){
                                            $recentmatch= $recentmatches['data']['months'];
                                            foreach ($recentmatch as $months) {
                                                if(!empty($months)){
                                                    $days= $months['days'];
                                                    foreach($days as $matches){
                                                        $recntmatches= $matches['matches'];
                                                    if(!empty($recntmatches)){
                                                            foreach($recntmatches as $match){
                                                                $matchadata=array();
                                                                $findmatchexist =DB::table('listmatches')->where('matchkey',$match['key'])->select('id')->first();
                                                                if(empty($findmatchexist)){
                                                                    $team1key = $match['teams']['a']['key'];
                                                                    $team2key = $match['teams']['b']['key'];
                                                                    $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                                                                    if(empty($findteam1)){ 
                                                                        $existteam1 = DB::table('teams')->select('id')->where('team','=',$match['teams']['a']['name'])->where('short_name','=',$team1key)->first();
                                                                        if(empty($existteam1)){
                                                                            $data['team_key'] = $team1key;
                                                                            $data['team'] = $match['teams']['a']['name'];
                                                                            $data['short_name'] = $team1key;
                                                                            $team1id = DB::table('teams')->insertGetId($data);
                                                                        }else{
                                                                            $team_data1['team_key'] =$team1key;
                                                                            DB::table('teams')->where('id','=',$existteam1->id)->update($team_data1);
                                                                            $team1id = $existteam1->id;
                                                                        }
                                                                    }else{
                                                                        $team1id = $findteam1->id;
                                                                    }
                                                                    $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                                                    if(empty($findteam2)){
                                                                        $existteam2 = DB::table('teams')->select('id')->where('team','=',$match['teams']['b']['name'])->where('short_name','=',$team2key)->first();
                                                                        if(empty($existteam2)){
                                                                            $data1['team_key'] = $team2key;
                                                                            $data1['team'] = $match['teams']['b']['name'];
                                                                            $data1['short_name'] = $team2key;
                                                                            $team2id = DB::table('teams')->insertGetId($data1);
                                                                        }else{
                                                                            $team_data2['team_key'] =$team2key;
                                                                            DB::table('teams')->where('id','=',$existteam2->id)->update($team_data2);
                                                                            $team2id = $existteam2->id;
                                                                        }
                                                                    }
                                                                    else{
                                                                        $team2id = $findteam2->id;
                                                                    }
                                                                    $cuurectdate = date('Y-m-d H:i:s',strtotime($match['start_date']['iso']));
                                                                //  $cuurectdate = Carbon::parse($cuurectdate)->addHours(5)->addMinutes(30);
                                                                    $matchadata['status'] = $match['status'];
                                                                    $matchadata['name'] = $match['name'];
                                                                    $matchadata['short_name'] = $match['short_name'];
                                                                    $matchadata['season'] = $match['season']['name'];
                                                                    $matchadata['team1'] = $team1id;
                                                                    $matchadata['team2'] = $team2id;
                                                                    $matchadata['series'] = 0;
                                                                    $matchadata['matchkey'] = $match['key'];
                                                                    $matchadata['format'] = $match['format'];
                                                                    $matchadata['launch_status'] = 'pending';
                                                                    $matchadata['final_status'] = 'pending';
                                                                    $matchadata['start_date'] = $cuurectdate;
                                                                    DB::table('listmatches')->insert($matchadata);
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                        public function refreshplayingdata(){
                        //  $giveresresult = CricketapiController::getmatchdetails('icc_wc_2019_g40');
                    //   echo"<pre>"; print_r($giveresresult); die;
                        // $giveresresult = CricketapiController::getmatchdetails('c.match.1st_match.ed03e');
                        //                          echo"<pre>"; print_r($giveresresult); die;
                            date_default_timezone_set('Asia/Kolkata'); 
                            $findmatchexist = DB::table('listmatches')->whereDate('start_date','<=',date('Y-m-d'))->where('launch_status','launched')->where('is_manual',0)->where('status','!=','completed')->where('second_inning','==',0)->where( function ($qq){
                                $qq->where('final_status','!=','winnerdeclared')->where('matchkey','c.match.srj_vs_dub.ab567')->Where('final_status','!=','IsCanceled')->Where('final_status','!=','IsAbandoned'); })->get();
                                // $this->getscoresupdates('iplt20_2019_g51');
                                $statstarted = '';
                                if(!empty($findmatchexist)){
                                    foreach($findmatchexist as $val){
                                    //  echo $val->matchkey."<br>";
                                        $statstarted = $val->status;
                                        $match_key=$val->matchkey;
                                    // $match_key='c.match.kpa_vs_npn.fb1bf';
                                        
                                    // $checkmath =  DB::table('matchplayers')->where('matchplayers.matchkey',$match_key)->where('playingstatus','1')->select('id')->count();
                                    // echo"<pre>"; print_r($checkmath); die;
                                    // if($checkmath != 22){
                                            $match_type = $val->format;
                                            $getcurrentdate = date('Y-m-d H:i:s');
                                            $matchtimings1 = date('Y-m-d H:i:s', strtotime( '-30 minutes', strtotime($val->start_date)));
                                        
                                            $matchtimings1 = date('Y-m-d H:i:s', strtotime( '-60 minutes', strtotime($val->start_date)));
                                        if($getcurrentdate>$matchtimings1){
                                                if($val->status != 'started' || $val->status == 'started'){
                                                    $giveresresult = CricketapiController::getmatchdetails($match_key);
                                                    if(empty($giveresresult['data'])){
                                                        $giveresresult= CricketapiController::GetLocalMatchdetails($match_key);
                                                    }
                                                    if((isset($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])) && (isset($giveresresult['data']['card']['teams']['b']['match']['playing_xi']))){
                                                        if(isset($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                                                            if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                                                                $mynewqq = $giveresresult['data']['card']['teams']['a']['match']['playing_xi'];
                                                                $teamaa = array();
                                                                foreach($mynewqq as $vall1){
                                                                    $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->where('players.player_key',$vall1)->select('matchplayers.id')->first();
                                                                    if(!empty($getid)){

                                                                        // echo $match_key;
                                                                        // echo $getid->id;
                                                                        // echo "<br>";
                                                                        // echo "<pre>";
                                                                        // print_r($getid);
                                                                        $getcurrentdate = date('Y-m-d H:i:s');
                                                                        $dddjdh['playingstatus'] = 1;
                                                                        $dddjdh['playingtime'] = $getcurrentdate;
                                                                        DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);  
                                                                        $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1)->where('result_matches.match_key',$match_key)->where('result_matches.innings','1')->select('result_matches.id')->first();
                                                                        if(!empty($findplayerhits)){
                                                                            $datahits['startingpoints']='2';
                                                                            DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key)->update($datahits);
                                                                            $datahitss['starting11']='1';
                                                                            DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key)->update($datahitss);
                                                                        }else{
                                                                        //   $datahits['startingpoints']='2';
                                                                            //DB::table('result_points')->insert($datahits);
                                                                            //$datahitss['starting11']='1';
                                                                            //DB::table('result_matches')->insert($datahitss);
                                                                        }
                                                                    }
                                                                    
                                                                    else{
                                                                        $getplayer = DB::table('players')->where('player_key',$vall1)->first();
                                                                        if(!empty($getplayer)){
                                                                            $data['matchkey']=$match_key;
                                                                            $data['playerid']=$getplayer->id;
                                                                            $data['role']=$getplayer->role;
                                                                            $data['credit']=$getplayer->credit;
                                                                            $data['name']=$getplayer->player_name;
                                                                            $data['playingstatus']=1;
                                                                            $data['player_key']=$vall1;
                                                                            $result = DB::table('matchplayers')->where('matchkey',$match_key)->where('playerid',$getplayer->id)->first();
                                                                            if(empty($result)){
                                                                                DB::table('matchplayers')->insert($data); 
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                                die;
                                                            }
                                                        }
                                                            
                                                        if(isset($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                                                            if(!empty($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                                                                $mynewqq1 = $giveresresult['data']['card']['teams']['b']['match']['playing_xi'];
                                                                foreach($mynewqq1 as $vall1z){
                                                                    $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->where('players.player_key',$vall1z)->select('matchplayers.id')->first();
                                                                    if(!empty($getid)){
                                                                        $getcurrentdate = date('Y-m-d H:i:s');
                                                                        $dddjdh['playingstatus'] = 1;
                                                                        $dddjdh['playingtime'] = $getcurrentdate;
                                                                        DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                                                                        $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1z)->where('result_matches.match_key',$match_key)->where('result_matches.innings','1')->select('result_matches.id')->first();
                                                                        if(!empty($findplayerhits)){
                                                                            $dataahitss['startingpoints']='2';
                                                                            DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key)->update($dataahitss);
                                                                            $datahitsss['starting11']='1';
                                                                            DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key)->update($datahitsss);
                                                                        }else{
                                                                        //  $dataahitss['startingpoints']='2';
                                                                            //DB::table('result_points')->insert($dataahitss);
                                                                            //$datahitsss['starting11']='1';
                                                                            //DB::table('result_matches')->insert($datahitsss);
                                                                        }
                                                                    }else{
                                                                        $getplayer = DB::table('players')->where('player_key',$vall1z)->first();
                                                                        if(!empty($getplayer)){
                                                                            $data['matchkey']=$match_key;
                                                                            $data['playerid']=$getplayer->id;
                                                                            $data['role']=$getplayer->role;
                                                                            $data['credit']=$getplayer->credit;
                                                                            $data['name']=$getplayer->player_name;
                                                                            $data['playingstatus']=1;
                                                                            $data['player_key']=$vall1;
                                                                            $result = DB::table('matchplayers')->where('matchkey',$match_key)->where('playerid',$getplayer->id)->first();
                                                                            if(empty($result)){
                                                                                DB::table('matchplayers')->insert($data); 
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        
                                                        if(!empty($mynewqq) && !empty($mynewqq1)){
                                                            $newplaying_xi= array_merge($mynewqq1,$mynewqq);
                                                            $getplayers = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->select('players.player_key','matchplayers.id')->get();
                                                            if(!empty($getplayers)){
                                                                $i=0;
                                                                foreach($getplayers as $players){
                                                                    if(in_array($players->player_key, $newplaying_xi)){
                                                                        $datas['playingstatus']=1;
                                                                        DB::table('matchplayers')->where('id',$players->id)->update($datas); 
                                                                    }else{
                                                                        $datas['playingstatus']=0;
                                                                        DB::table('matchplayers')->where('id',$players->id)->update($datas); 
                                                                    }
                                                                $i++;
                                                                }
                                                            }
                                                        }
                                                        if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                                                            $playingstat['playingstatus'] = '1';
                                                            DB::table('listmatches')->where('matchkey',$match_key)->update($playingstat);
                                                        }
                                                    }
                                                }
                                                    
                                        }
                                    // }
                                    // if($statstarted != 'started'){
                        //                  $checknotify = DB::table('playingnotification')->where('matchkey',$match_key)->first();
                        //                  if(empty($checknotify)){
                        //                      if($checkmath == 22){
                        //                          $mmmmmm['matchkey'] = $match_key;
                        //                          DB::table('playingnotification')->insert($mmmmmm);
                        //                             $usersaray = array();
                        //                          $allusers = DB::table('registerusers')->select('id')->get();
                        //                          $teamssdta = DB::table('listmatches')->where('matchkey',$match_key)->select('short_name')->first();
                        //                          $msg = 'Create/Edit Your Team & Join The Contests Before The Deadline. Hurry!';
                        //                          $titleget = $teamssdta->short_name. ' Playing XI Out!';
                        //                          foreach($allusers as $users){
                        //                              $usersaray[] = $users->id;
                        //                             }
                        //                             $regIdChunk=array_chunk($usersaray,500);
                        //                             foreach($regIdChunk as $RegId){
                        //                                 // echo'hii'; die;
                        //                                 $message_status = Helpers::sendmultiplenotification($titleget,$msg,'',$RegId);
                        //                             }
                                            
                        //                      }
                        //                  }
                                    // }
                                    }
                                }
                                return redirect()->back();
                        }
                        public function refreshplayingdataold(){
                        //  $giveresresult = CricketapiController::getmatchdetails('icc_wc_2019_g40');
                    //   echo"<pre>"; print_r($giveresresult); die;
                        // $giveresresult = CricketapiController::getmatchdetails('c.match.1st_match.ed03e');
                        //                          echo"<pre>"; print_r($giveresresult); die;
                            date_default_timezone_set('Asia/Kolkata');
                            // $findmatchexist = DB::table('listmatches')->whereDate('start_date','<=',date('Y-m-d'))->where('launch_status','launched')->where('is_manual',0)->where('status','!=','completed')->where( function ($qq){
                            //     $qq->where('final_status','!=','winnerdeclared')->Where('final_status','!=','IsCanceled')->Where('final_status','!=','IsAbandoned'); })->get();

                                    $findmatchexist = DB::table('listmatches')->whereDate('start_date','<=',date('Y-m-d'))->where('launch_status','launched')->where('is_manual',0)->where('status','!=','completed')->where( function ($qq){
                                        $qq->where('final_status','!=','winnerdeclared')
                                            ->where('matchkey','lplt20_2021_g2')
                                            ->Where('final_status','!=','IsCanceled')->Where('final_status','!=','IsAbandoned'); })->get();

                                // $this->getscoresupdates('iplt20_2019_g51');
                                // echo "<pre>"; print_r($findmatchexist); exit;
                                $statstarted = '';
                                if(!empty($findmatchexist)){
                                    foreach($findmatchexist as $val){
                                        $statstarted = $val->status;
                                        $match_key=$val->matchkey;
                                    // $match_key='c.match.kpa_vs_npn.fb1bf';

                                    // $checkmath =  DB::table('matchplayers')->where('matchplayers.matchkey',$match_key)->where('playingstatus','1')->select('id')->count();
                                    // echo"<pre>"; print_r($checkmath); die;
                                    // if($checkmath != 22){
                                            $match_type = $val->format;
                                            $getcurrentdate = date('Y-m-d H:i:s');
                                            $matchtimings1 = date('Y-m-d H:i
                :s
                ', strtotime( '-30 minutes', strtotime($val->start_date)));

                                            $matchtimings1 = date('Y-m-d H:i
                :s
                ', strtotime( '-60 minutes', strtotime($val->start_date)));
                                        if($getcurrentdate>$matchtimings1){
                                                if($val->status == 'started'){
                                                    $giveresresult = CricketapiController::getmatchdetails($match_key);
                                                    if(empty($giveresresult['data'])){
                                                        $giveresresult= CricketapiController::GetLocalMatchdetails($match_key);
                                                    }
                                                                    $is_Secondinning = DB :: table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->exists();

                                                                        if((isset($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])) && (isset($giveresresult['data']['card']['teams']['b']['match']['playing_xi']))){

                                                        if(isset($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){


                                                            if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){

                                                                        $mynewqq = $giveresresult['data']['card']['teams']['a']['match']['playing_xi'];
                                                                        $teamaa = array();
                                                                foreach($mynewqq as $vall1){

                                                                    $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->where('players.player_key',$vall1)->select('matchplayers.id','playingstatus')->first();

                                                                                                                        if(!empty($getid)){
                                                                        $getcurrentdate = date('Y-m-d H:i:s');
                                                                        $dddjdh['playingstatus'] = 1;
                                                                        $dddjdh['playingtime'] = $getcurrentdate;

                                                                        DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                                                                        $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1)->where('result_matches.match_key',$match_key)->where('result_matches.innings','1')->select('result_matches.id')->first();
                                                                                if(!empty($findplayerhits)){
                                                                                                                            $datahits['startingpoints']='2';
                                                                                                                            DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key)->update($datahits);
                                                                                                                            $datahitss['starting11']='1';
                                                                                                                            DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key)->update($datahitss);
                                                                                                                        }else{
                                                                                                                        //   $datahits['startingpoints']='2';
                                                                                                                            //DB::table('result_points')->insert($datahits);
                                                                                                                            //$datahitss['starting11']='1';
                                                                                                                            //DB::table('result_matches')->insert($datahitss);
                                                                                                                        }
                                                                    }else{
                                                                        $getplayer = DB::table('players')->where('player_key',$vall1)->first();
                                                                        if(!empty($getplayer)){
                                                                            $data['matchkey']=$match_key;
                                                                            $data['playerid']=$getplayer->id;
                                                                            $data['role']=$getplayer->role;
                                                                            $data['credit']=$getplayer->credit;
                                                                            $data['name']=$getplayer->player_name;
                                                                            $data['playingstatus']=1;
                                                                            $result = DB::table('matchplayers')->where('matchkey',$match_key)->where('playerid',$getplayer->id)->first();
                                                                            if(empty($result)){
                                                                                DB::table('matchplayers')->insert($data);
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                                                                if($is_Secondinning){

                                                                                                    if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                                                                                                                    $mynewqq = $giveresresult['data']['card']['teams']['a']['match']['playing_xi'];
                                                                                                                    $teamaa = array();

                                                                                                            foreach($mynewqq as $vall1){
                                                                                                                    $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key.'_2')->where('players.player_key',$vall1)->select('matchplayers.id','playingstatus')->first();

                                                                                                                    if(!empty($getid)){
                                                                                                                            $getcurrentdate = date('Y-m-d H:i:s');
                                                                                                                            $dddjdh['playingstatus'] = 1;
                                                                                                                            $dddjdh['playingtime'] = $getcurrentdate;

                                                                                                                            DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);

                                                                                                                            $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1)->where('result_matches.match_key',$match_key.'_2')->where('result_matches.innings','1')->select('result_matches.id')->first();

                                                                                                                                    if(!empty($findplayerhits)){
                                                                                                                                            $datahits['startingpoints']='2';
                                                                                                                                        DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key.'_2')->update($datahits);
                                                                                                                                        $datahitss['starting11']='1';
                                                                                                                                        DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key.'_2')->update($datahitss);
                                                                                                                                        // echo "done"; exit;
                                                                                                                                    }else{




                                                                                                                                        //   $datahits['startingpoints']='2';
                                                                                                                                        //DB::table('result_points')->insert($datahits);
                                                                                                                                        //$datahitss['starting11']='1';
                                                                                                                                        //DB::table('result_matches')->insert($datahitss);
                                                                                                                                    }
                                                                                                                    }else{
                                                                                                                        $getplayer = DB::table('players')->where('player_key',$vall1)->first();
                                                                                                                        if(!empty($getplayer)){
                                                                                                                            $data['matchkey']=$match_key.'_2';
                                                                                                                            $data['playerid']=$getplayer->id;
                                                                                                                            $data['role']=$getplayer->role;
                                                                                                                            $data['credit']=$getplayer->credit;
                                                                                                                            $data['name']=$getplayer->player_name;
                                                                                                                            $data['playingstatus']=1;
                                                                                                                            $result = DB::table('matchplayers')->where('matchkey',$match_key.'_2')->where('playerid',$getplayer->id)->first();
                                                                                                                            if(empty($result)){
                                                                                                                                    DB::table('matchplayers')->insert($data);
                                                                                                                            }
                                                                                                                        }
                                                                                                                    }
                                                                                                            }
                                                                                                    }

                                                                                                }

                                                        }

                                                        if(isset($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                                                            if(!empty($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                                                                $mynewqq1 = $giveresresult['data']['card']['teams']['b']['match']['playing_xi'];

                                                                foreach($mynewqq1 as $vall1z){
                                                                    $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->where('players.player_key',$vall1z)->select('matchplayers.id')->first();
                                                                    if(!empty($getid)){
                                                                        $getcurrentdate = date('Y-m-d H:i:s');
                                                                        $dddjdh['playingstatus'] = 1;
                                                                        $dddjdh['playingtime'] = $getcurrentdate;
                                                                        DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                                                                        $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1z)->where('result_matches.match_key',$match_key)->where('result_matches.innings','1')->select('result_matches.id')->first();
                                                                        if(!empty($findplayerhits)){
                                                                            $dataahitss['startingpoints']='2';
                                                                            DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key)->update($dataahitss);
                                                                            $datahitsss['starting11']='1';
                                                                            DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key)->update($datahitsss);
                                                                        }else{
                                                                        //  $dataahitss['startingpoints']='2';
                                                                            //DB::table('result_points')->insert($dataahitss);
                                                                            //$datahitsss['starting11']='1';
                                                                            //DB::table('result_matches')->insert($datahitsss);
                                                                        }
                                                                    }else{
                                                                        $getplayer = DB::table('players')->where('player_key',$vall1z)->first();
                                                                        dd($getplayer);
                                                                        if(!empty($getplayer)){
                                                                            $data['matchkey']=$match_key;
                                                                            $data['playerid']=$getplayer->id;
                                                                            $data['role']=$getplayer->role;
                                                                            $data['credit']=$getplayer->credit;
                                                                            $data['name']=$getplayer->player_name;
                                                                            $data['playingstatus']=1;
                                                                            $data['player_key']=$vall1;
                                                                            $result = DB::table('matchplayers')->where('matchkey',$match_key)->where('playerid',$getplayer->id)->first();
                                                                            if(empty($result)){
                                                                                DB::table('matchplayers')->insert($data); 
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                                                                if($is_Secondinning){

                                                                                                    if(!empty($giveresresult['data']['card']['teams']['b']['match']['playing_xi'])){
                                                                                                            $mynewqq1 = $giveresresult['data']['card']['teams']['b']['match']['playing_xi'];
                                                                                                            foreach($mynewqq1 as $vall1z){
                                                                                                                    $getid = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key.'_2')->where('players.player_key',$vall1z)->select('matchplayers.id')->first();
                                                                                                                    if(!empty($getid)){
                                                                                                                            $getcurrentdate = date('Y-m-d H:i:s');
                                                                                                                            $dddjdh['playingstatus'] = 1;
                                                                                                                            $dddjdh['playingtime'] = $getcurrentdate;
                                                                                                                            DB::table('matchplayers')->where('id',$getid->id)->update($dddjdh);
                                                                                                                            $findplayerhits = DB::table('result_matches')->where('result_matches.player_key',$vall1z)->where('result_matches.match_key',$match_key.'_2')->where('result_matches.innings','1')->select('result_matches.id')->first();
                                                                                    if(!empty($findplayerhits)){
                                                                                            $dataahitss['startingpoints']='2';
                                                                                        DB::table('result_points')->where('resultmatch_id',$findplayerhits->id)->where('matchkey',$match_key.'_2')->update($dataahitss);
                                                                                        $datahitsss['starting11']='1';
                                                                                        DB::table('result_matches')->where('id',$findplayerhits->id)->where('match_key',$match_key.'_2')->update($datahitsss);
                                                                                    }else{
                                                                                        //  $dataahitss['startingpoints']='2';
                                                                                        //DB::table('result_points')->insert($dataahitss);
                                                                                        //$datahitsss['starting11']='1';
                                                                                        //DB::table('result_matches')->insert($datahitsss);
                                                                                    }
                                                                                                                    }else{

                                                                                                                        $getplayer = DB::table('players')->where('player_key',$vall1z)->first();
                                                                                                                        if(!empty($getplayer)){
                                                                                                                            $data['matchkey']=$match_key.'_2';
                                                                                                                            $data['playerid']=$getplayer->id;
                                                                                                                            $data['role']=$getplayer->role;
                                                                                                                            $data['credit']=$getplayer->credit;
                                                                                                                            $data['name']=$getplayer->player_name;
                                                                                                                            $data['playingstatus']=1;
                                                                                                                            $result = DB::table('matchplayers')->where('matchkey',$match_key.'_2')->where('playerid',$getplayer->id)->first();
                                                                                                                            if(empty($result)){
                                                                                                                                    DB::table('matchplayers')->insert($data);
                                                                                                                            }
                                                                                                                        }
                                                                                                                    }
                                                                                                            }
                                                                                                    }


                                                                                                }
                                                        }
                                                        
                                                        if(!empty($mynewqq) && !empty($mynewqq1)){
                                                            $newplaying_xi= array_merge($mynewqq1,$mynewqq);
                                                            $getplayers = DB::table('players')->join('matchplayers','matchplayers.playerid','=','players.id')->where('matchplayers.matchkey',$match_key)->select('players.player_key','matchplayers.id')->get();
                                                            if(!empty($getplayers)){
                                                                $i=0;
                                                                foreach($getplayers as $players){
                                                                    if(in_array($players->player_key, $newplaying_xi)){
                                                                        $datas['playingstatus']=1;
                                                                        DB::table('matchplayers')->where('id',$players->id)->update($datas); 
                                                                    }else{
                                                                        $datas['playingstatus']=0;
                                                                        DB::table('matchplayers')->where('id',$players->id)->update($datas); 
                                                                    }
                                                                $i++;
                                                                }
                                                            }
                                                        }
                                                        if(!empty($giveresresult['data']['card']['teams']['a']['match']['playing_xi'])){
                                                            $playingstat['playingstatus'] = '1';
                                                            DB::table('listmatches')->where('matchkey',$match_key)->update($playingstat);
                                                                                                    $is_Secondinning11 = DB :: table('listmatches')->where('matchkey',$match_key)->where('second_inning_allow',1)->exists();
                                                                                                    if($is_Secondinning11){
                                                                                                        $playingstat['playingstatus'] = '1';
                                                                                                            DB::table('listmatches')->where('matchkey',$match_key.'_2')->update($playingstat);
                                                                                                    }
                                                        }

                                                    }

                                                }
                                                    
                                        }
                                    // }
                                    // if($statstarted != 'started'){
                        //                  $checknotify = DB::table('playingnotification')->where('matchkey',$match_key)->first();
                        //                  if(empty($checknotify)){
                        //                      if($checkmath == 22){
                        //                          $mmmmmm['matchkey'] = $match_key;
                        //                          DB::table('playingnotification')->insert($mmmmmm);
                        //                             $usersaray = array();
                        //                          $allusers = DB::table('registerusers')->select('id')->get();
                        //                          $teamssdta = DB::table('listmatches')->where('matchkey',$match_key)->select('short_name')->first();
                        //                          $msg = 'Create/Edit Your Team & Join The Contests Before The Deadline. Hurry!';
                        //                          $titleget = $teamssdta->short_name. ' Playing XI Out!';
                        //                          foreach($allusers as $users){
                        //                              $usersaray[] = $users->id;
                        //                             }
                        //                             $regIdChunk=array_chunk($usersaray,500);
                        //                             foreach($regIdChunk as $RegId){
                        //                                 // echo'hii'; die;
                        //                                 $message_status = Helpers::sendmultiplenotification($titleget,$msg,'',$RegId);
                        //                             }
                                            
                        //                      }
                        //                  }
                                    // }
                                    }
                                }
                                return redirect()->back();
                        }
                        
                        /// New Code
                    public function downloadMatchPoint($matchKey){
                        $output1 = "";
                        $output1 .='"PlayerName",';
                        $output1 .='"SecondName",';
                        $output1 .='"startpoint",';
                        $output1 .='"BattingRun",';
                        $output1 .='"BattingBall",';
                        $output1 .='"Fours",';
                        $output1 .='"Sixs",';
                        $output1 .='"30s",';
                        $output1 .='"50s",';
                        $output1 .='"100s",';
                        $output1 .='"Duck",';
                        $output1 .='"lbwBolwed",';
                        $output1 .='"Overs",';
                        $output1 .='"Maidens",';
                        $output1 .='"BallingBalls",';
                        $output1 .='"BallingRuns",';
                        $output1 .='"Wickets",';
                        $output1 .='"Catch",';
                        $output1 .='"Stumbed",';
                        $output1 .='"run out (thrower)",';
                        $output1 .='"run out (catcher)",';
                        $output1 .='"StrikeRate",';
                        $output1 .='"EconomyRate",';
                        $output1 .='"Player id",';
                        $output1 .="\n";
                        $findmatchdetails = DB::table('listmatches')->where('matchkey',$matchKey)->select('title')->first();
                        $getlist = $match_scores = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchKey)->where('matchplayers.matchkey',$matchKey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid')->get();
                        //      if(request()->has('name')){
                //          $name=request('name');
                //          if($name!=""){
                //              $query->where('username', 'LIKE', '%'.$name.'%');
                //          }
                //      }
                        if(!empty($getlist)){
                                foreach($getlist as $get){
                                    $playerName = $get->matchplayers_name;
                                    $str = $playerName;
                                    $split = explode(" ", $str);
                                    $sname =  $split[count($split)-1];
                                    $output1 .='"'.$playerName.'",';
                                    $output1 .='"'.$sname.'",';
                                    $output1 .='"'.$get->starting11.'",';
                                    $output1 .='"'.$get->runs.'",';
                                    $output1 .='"'.$get->bball.'",';
                                    $output1 .='"'.$get->fours.'",';
                                    $output1 .='"'.$get->six.'",';
                                    $output1 .='"'.$get->thirty.'",';
                                    $output1 .='"'.$get->halfcentury.'",';
                                    $output1 .='"'.$get->century.'",';
                                    $output1 .='"'.$get->duck.'",';
                                    $output1 .='"'.$get->lbwBowled.'",';
                                    $output1 .='"'.$get->overs.'",';
                                    $output1 .='"'.$get->maiden_over.'",';
                                    $output1 .='"'.$get->balls.'",';
                                    $output1 .='"'.$get->grun.'",';
                                    $output1 .='"'.$get->wicket.'",';
                                    $output1 .='"'.$get->catch.'",';
                                    $output1 .='"'.$get->stumbed.'",';
                                    $output1 .='"'.$get->thrower.'",';
                                    $output1 .='"'.$get->hitter.'",';
                                    $output1 .='"'.$get->strike_rate.'",';
                                    $output1 .='"'.$get->economy_rate.'",';
                                    $output1 .='"'.$get->player_id.'",';
                                    $output1 .="\n";
                                }
                            }
                        
                        $filename =  "API Master (".$findmatchdetails->title.").csv";
                        header('Content-type: application/csv');
                        header('Content-Disposition: attachment; filename='.$filename);
                        echo $output1;
                        exit;
                    }  
                    public function hashmake(Request $request){
                        $la = User::where('id','>=','3027')->orderBy('id','asc')->chunk(100, function($inspectors) {
                            foreach ($inspectors as $inspector) {
                                $newTitle['password'] = \Hash::make($inspector->password);
                                $inspector->update($newTitle);
                            }
                        });

                        //  $la = DB::table('registerusers')->where('id','1')->first();
                        //  //echo "<pre>"; print_r($la); die();
                        //  if($la){
                        //      $newTitle = \Hash::make($la->password);
                        //      DB::table('registerusers')->where('id','1')->update(['password' => $newTitle]);
                        //  }
                    }
                    
                    //Download ViewWinner
                    public function downloadWinner($matchkey){
                        $output1 = "";
                        $output1 .='"S No.",';
                        $output1 .='"Matchkey",';
                        $output1 .='"Transaction ID",';
                        $output1 .='"Contest ID",';
                        $output1 .='"IsJoin",';
                        $output1 .='"IsRefund",';
                        $output1 .='"IsWin",';
                        $output1 .='"Userid",';
                        $output1 .='"JoinDate",';
                        $output1 .='"RefundDate",';
                        $output1 .='"WinDate",';
                        $output1 .='"UserEmail",';
                        $output1 .='"UserName",';
                        $output1 .='"TeamRank",';
                        $output1 .='"RefundAmount",';
                        $output1 .='"WinAmount",';
                        $output1 .='"TotalPoints",';
                        $output1 .='"ChallengeName",';
                        $output1 .='"EntryFee",';
                        $output1 .='"ConfirmedLeague",';
                        $output1 .='"Bonous Allowed",';
                        $output1 .='"Bonous Allowed Amount",';
                        $output1 .='"IsBonous",';
                        $output1 .='"Used Bonous Amt",';
                        $output1 .='"User Team Name",';
                        $output1 .='"Maximum Users",';
                        $output1 .='"IsPrivate",';
                        $output1 .='"MaxNumberofWinner",';
                        $output1 .='"Joined User",';
                        $output1 .='"Mobile Number",';
                        $output1 .='"Win Team",';
                        $output1 .='"Price Pool",';
                        $output1 .='"Discount Bonous Amount",';
                        $output1 .='"Margin Ration",';
                        $output1 .='"Margin Amt",';
                        $output1 .='"Contest Comm Dist",';
                        $output1 .='"1stLevelComm",';
                        $output1 .='"1stLevelUserID",';
                        $output1 .='"2ndLevelComm",';
                        $output1 .='"2ndLevelUserID",';
                        $output1 .='"3rdLevelComm",';
                        $output1 .='"3rdLevelUserID",';
                        $output1 .='"GST Amount",';
                        $output1 .="\n";
                        $findwinners = array();
                            $JsonFinal = array();
                            $conperuser = 0;
                            $finduserjoinedleauges = DB::table('joinedleauges')->where('joinedleauges.matchkey',$matchkey)
                            ->join('jointeam','jointeam.id','=','joinedleauges.teamid')
                            ->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')
                            ->join('registerusers','registerusers.id','=','joinedleauges.userid')
                            ->orderBy('joinedleauges.challengeid','ASC')
                            ->select('matchchallenges.win_amount','matchchallenges.entryfee','matchchallenges.joinedusers',
                            'matchchallenges.name','matchchallenges.is_private','matchchallenges.confirmed_challenge',
                            'matchchallenges.maximum_user','matchchallenges.is_bonus','matchchallenges.grand',
                            'matchchallenges.bonus_type','matchchallenges.bonus_percentage','joinedleauges.*',
                            'registerusers.username as username','registerusers.email','registerusers.team',
                            'jointeam.points','jointeam.teamnumber')->get();
                            // echo"<pre>"; print_r($finduserjoinedleauges); die;
                            $sno = 0;
                            $num = 1;
                            $totalcon = 0;
                            $chngeid=false;
                            if(!empty($finduserjoinedleauges)){
                                foreach($finduserjoinedleauges as $joindetail){
                                    $cons_bonus = 0;
                                    $register = DB::table('registerusers')->where('id',$joindetail->userid)->select('team','mobile')->first();
                                    
                                    $ch = DB::table('leaugestransactions')->where('matchkey',$matchkey)->where('user_id',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->where('joinid',$joindetail->id)->first();
                                //  $transactionsid = DB::table('transactions')->where('matchkey',$matchkey)->where('user_id',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->where('joinid',$joindetail->id)->first();
                                //  $ch = DB::table('leaugestransactions')->where('matchkey',$matchkey)->where('user_id',$joindetail->userid)->where('challengeid',95994)->first();
                                //  echo"<pre>"; print_r($ch); 
                                    
                                    if(!empty($ch)){
                                        $cons_bonus = ($ch->bonus == 0) ? 0 :$ch->bonus;
                                    }else{
                                        $cons_bonus = 0;
                                    }
                                    $sno++;
                                    $findifrefunds = array();
                                    $findfinalresults = array();
                                    $findifrefunds = DB::table('refunds')->where('userid',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->first();
                                    $findfinalresults = DB::table('finalresults')->where('userid',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->where('joinedid',$joindetail->id)->first();
                                    $isconfirmed="NO";
                                    $contestreport = DB::table('contest_profit_report')->where('matchkey',$joindetail->matchkey)->where('challengeid',$joindetail->challengeid)->first();
                                    //  echo '<pre>';print_r($contestreport);die;
                                    $bonus_used=0;$margin_ratio=0;
                                    if(!empty($contestreport)){
                                        $bonus_used= $contestreport->bonus_used;
                                        $margin_ratio= $contestreport->margin_ratio;
                                    }
                                    if($joindetail->confirmed_challenge==1){
                                        $isconfirmed="YES";
                                    }
                                    $bonusallowed =0;
                                    if($joindetail->bonus_type == 'Percentage'){
                                        $bonusallowed = $joindetail->bonus_percentage;
                                        $bonusallowedamt = (($bonusallowed/100)*($joindetail->entryfee));
                                    }else{
                                        $bonusallowed = 'Rs'. $joindetail->bonus_percentage;
                                        $bonusallowedamt = $joindetail->bonus_percentage;
                                    }
                                    if($joindetail->is_bonus==1){
                                        $isbouns="YES";
                                    }else{
                                        $bonusallowed=0;
                                        $bonusallowedamt=0;
                                        $isbouns="NO";
                                    }
                                    $isprivate = "NO";
                                    if($joindetail->is_private==1){
                                        $isprivate = "YES";
                                    }
                                    $cname="";
                                    if($joindetail->name==""){
                                        if($joindetail->win_amount==0){
                                            $cname  = 'Net practice';
                                        }else{
                                            $cname  = 'Win Rs.'.$joindetail->win_amount;
                                        }
                                    }else{
                                        $cname = ucwords($joindetail->name);
                                    }
                                    $isrefund = "";$refundcreated=""; $refundamount="";
                                    
                                    if(!empty($findifrefunds)){ 
                                        $isrefund =1 ;
                                        $refundcreated = $findifrefunds->created_at;
                                        $refundamount= $findifrefunds->amount;
                                    }
                                    $isfindfinalresults = ""; $wincreated="";$isrank="";$winamount="";$transaction_id="";
                                    if(!empty($findfinalresults)){ 
                                        $isfindfinalresults =1 ;
                                        $wincreated = $findfinalresults->created;
                                        $isrank = $findfinalresults->rank;
                                        $winamount = $findfinalresults->amount;
                                        $transaction_id= $findfinalresults->transaction_id;
                                    }
                                    $findpricecards = DB::table('matchpricecards')
                                    ->where('challenge_id',$joindetail->challengeid)->get();
                                    $winners=0;
                                    if(!empty($findpricecards)){
                                        foreach($findpricecards as $prc){
                                            $winners+=$prc->winners;
                                        }
                                    }else{
                                        $winners=1;
                                    }
                                    $marginamt = 0;
                                    $gstamt = 0;
                                    if(!empty($winamount)){
                                        $marginamt = $winamount * $margin_ratio;
                                        if($marginamt > 0){
                                            $gstamt = $marginamt * 0.18;
                                        }
                                    
                                    }
                                    // First Level Commission
                                    $fstlvlconprft = 0;
                                    $firstlevelreferuser = 0;
                                    $scndlevelreferuser = 0;
                                    $secndlvlconprft =0;
                                    $thrdlevelreferuser =0;
                                    $thrdlvlconprft =0;
                                    $joindetail->userid;
                                    $totalcontestprofit =0;
                                    $firstlevelrefer = DB::table('registerusers')->where('id', $joindetail->userid)->first();
                                    if(!empty($firstlevelrefer)){
                                        $firstlevelreferuser = $firstlevelrefer->refer_id;
                                        $firstlevelrefer = DB::table('transactions')->where('userid',$firstlevelreferuser)
                                        ->where('type', 'CP Commission From  First level')
                                        ->where('challengeid', $joindetail->challengeid)
                                        ->first();
                                        if(!empty($firstlevelrefer)){
                                        $fstlvlconprft = round($firstlevelrefer->amount,2);
                                        }
                                        // Second Level
                                        $secndlevelrefer = DB::table('registerusers')->where('id', $firstlevelreferuser)->first();
                                        if(!empty($secndlevelrefer)){
                                            $scndlevelreferuser = $secndlevelrefer->refer_id;
                                            $secondlevelrefer = DB::table('transactions')->where('userid',$scndlevelreferuser)
                                            ->where('type', 'CP Commission From  Second level')
                                            ->where('challengeid', $joindetail->challengeid)
                                            ->first();
                                            if(!empty($secondlevelrefer)){
                                            $secndlvlconprft = round($secondlevelrefer->amount,2);
                                            }
                                            //Third Level  
                                            $thrdlevelrefer = DB::table('registerusers')->where('id', $scndlevelreferuser)->first();
                                            if(!empty($thrdlevelrefer)){
                                                $thrdlevelreferuser = $thrdlevelrefer->refer_id;
                                            $thrdlevelrefer = DB::table('transactions')->where('userid',$thrdlevelreferuser)
                                                ->where('type', 'CP Commission From  Third level')
                                                ->where('challengeid', $joindetail->challengeid)
                                                ->first();
                                                if(!empty($thrdlevelrefer)){
                                                $thrdlvlconprft = round($thrdlevelrefer->amount,2);
                                                }
                                            }   
                                        }
                                    }
                                    $totalcontestprofit = $fstlvlconprft + $secndlvlconprft + $thrdlvlconprft; 
                                    if($marginamt/$joindetail->joinedusers < 0)
                                    {
                                        $conperuser = 0;
                                    }
                                    else{
                                        $conperuser = $marginamt/$joindetail->joinedusers;
                                    }
                                    
                                    $totalcon = $fstlvlconprft + $secndlvlconprft + $thrdlvlconprft; 
                                    $output1 .='"'.$sno.'",';
                                    $output1 .='"'.$matchkey.'",';
                                    $output1 .='"'.$transaction_id.'",';
                                    $output1 .='"'.$joindetail->challengeid.'",';
                                    $output1 .='"'.$num.'",';
                                    $output1 .='"'.$isrefund.'",';
                                    $output1 .='"'.$isfindfinalresults.'",';
                                    $output1 .='"'.$joindetail->userid.'",';
                                    $output1 .='"'.$joindetail->created_at.'",';
                                    $output1 .='"'.$refundcreated.'",';
                                    $output1 .='"'.$wincreated.'",';
                                    $output1 .='"'.$joindetail->email.'",';
                                    $output1 .='"'.$joindetail->username.'",';
                                    $output1 .='"'.$isrank.'",';
                                    $output1 .='"'.$refundamount.'",';
                                    $output1 .='"'.$winamount.'",';
                                    $output1 .='"'.$joindetail->points.'",';
                                    $output1 .='"'.$cname.'",';
                                    $output1 .='"'.$joindetail->entryfee.'",';
                                    $output1 .='"'.$isconfirmed.'",';
                                    $output1 .='"'.$bonusallowed.'",';
                                    $output1 .='"'.$bonusallowedamt.'",';
                                    $output1 .='"'.$isbouns.'",';
                                    $output1 .='"'.$cons_bonus.'",';
                                    $output1 .='"'.$joindetail->team.'",';
                                    $output1 .='"'.$joindetail->maximum_user.'",';
                                    $output1 .='"'.$isprivate.'",';
                                    $output1 .='"'.$winners.'",';
                                    $output1 .='"'.$joindetail->joinedusers.'",';
                                    $output1 .='"'.$register->mobile.'",';
                                    $output1 .='"'.$register->team." - ".$joindetail->teamnumber.'",';  
                                    $output1 .='"'.$joindetail->win_amount.'",';
                                    $output1 .='"'.$bonus_used.'",';
                                    $output1 .='"'.$margin_ratio.'",';
                                    $output1 .='"'.$marginamt.'",';
                                    $output1 .='"'.$totalcon.'",';
                                    $output1 .='"'.$fstlvlconprft.'",';
                                    $output1 .='"'.$firstlevelreferuser.'",';
                                    $output1 .='"'.$secndlvlconprft.'",';
                                    $output1 .='"'.$scndlevelreferuser.'",';
                                    $output1 .='"'.$thrdlvlconprft.'",';
                                    $output1 .='"'.$thrdlevelreferuser.'",';
                                    $output1 .='"'.$gstamt.'",';
                                    $output1 .="\n";
                                } 
                            }    
                        $filename =  "View Winner Report (".$matchkey.").csv";
                        header('Content-type: application/csv');
                        header('Content-Disposition: attachment; filename='.$filename);
                        echo $output1;
                        exit;
                    }
                    public function ConProfitjob(){
                        $level1contestprofit = 0;
                            $level2contestprofit = 0;
                            $level3contestprofit = 0;
                            $contestProfitPerUser =0;
                            $listmatches = DB::table('listmatches')->where('con_prf','!=', '0')->select('matchkey')->limit(1)->get();
                            if(!empty($listmatches)){
                            foreach($listmatches as $listmatchesdata){
                                $matchkey = $listmatchesdata->matchkey;

                                $matchchallenges = DB::table('matchchallenges')->where('matchkey',$matchkey)->where('marathon','!=',1)->where('status','!=','canceled')->distinct('matchkey')->limit(1)->get();

                                if(!empty($matchchallenges)){
                                    foreach($matchchallenges as $val2){
                                $joinedleauges = DB::table('joinedleauges')->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')->where('joinedleauges.matchkey',$matchkey)->where('joinedleauges.challengeid',$val2->id)->select('joinedleauges.userid')->join('jointeam','jointeam.id','=','joinedleauges.teamid')->get();

                                if(!empty($joinedleauges)){
                                    foreach ($joinedleauges as $value)
                                    {
                                    $a=0;
                                    $used_bonus_amt = DB::table('transactions')->where('challengeid',$val2->id)->select('cons_bonus')->get();

                                    foreach($used_bonus_amt as $hap){
                                        $a = $a + $hap->cons_bonus;
                                    $challangeid = $val2->id;
                                    $total_amt_received=$val2->entryfee *$val2->joinedusers;
                                    $amountrecevie = $total_amt_received - $a;
                                    $marginamt = $amountrecevie - $val2->win_amount;
                                    $contesttotaljoineduser = $val2->joinedusers;
                                    $contestProfitPerUser = $marginamt/$contesttotaljoineduser;

                                //if($contestProfitPerUser > 0){
                                $level1contestprofit = ($contestProfitPerUser * 30)/100;
                                $level2contestprofit = ($contestProfitPerUser * 10)/100;
                                $level3contestprofit = ($contestProfitPerUser * 5)/100;
                                $registeruserdetails = DB::table('registerusers')->where('id', $value->userid)->first();
                                if(!empty($registeruserdetails)){
                                $level1rferid = $registeruserdetails->refer_id;
                                    $refmoney = Paymentprocess::select(DB::raw("SUM(amount) as amount"))->where('userid', $level1rferid)->where('status','success')->get();

                                    if(!empty($refmoney)){
                                        foreach($refmoney as $refralmoney){
                                            $sumofamount = $refralmoney->amount;
                                        }
                                        if($sumofamount >= 100){
                                            $refral1user = UserBalance::where('user_id', $level1rferid)->first();

                                            $newcommission1 =  $refral1user->commission;
                                            $newcommission11 = $newcommission1 + $level1contestprofit;
                                            $result = UserBalance::where('user_id', $level1rferid)->update(['commission' => $newcommission11]);
                                            // First Level Transaction
                                            $transactionidsave = 'CPC-'.rand(1000,99999).$level1rferid;
                                            //transactions entry//
                                            $datatr['transaction_id'] = $transactionidsave;
                                            $datatr['type'] = 'CP Commission From  First level';
                                            $datatr['transaction_by'] = 'SI';
                                            $datatr['amount'] = round($level1contestprofit,2);
                                            $datatr['paymentstatus'] = 'confirmed';
                                            $datatr['get_commission'] = round($level1contestprofit,2);
                                            $datatr['userid'] = $level1rferid;
                                            $datatr['transactiondate'] = date('Y-m-d');
                                            $datatr['challengeid'] = $val2->id;
                                            DB::table('transactions')->insert($datatr);
                                            //notifications entry//
                                            $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                                            $datanot['userid'] = $level1rferid;
                                            DB::table('notifications')->insert($datanot);
                                        }
                                    }
                                }

                                $referal2 = User::where('id',$level1rferid)->first();
                                if(!empty($referal2)){
                                $referal2id = $referal2->refer_id;
                                    $referal21 = User::where('refer_id',$referal2id)->pluck('id');
                                    $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
                                    ->whereIn('userid', $referal21)
                                    ->where('status','success')
                                    ->where('amount','>=', 100)
                                    ->distinct()
                                    ->count('userid');

                                    if($activerefral >=5){
                                        $refral2user = UserBalance::where('user_id', $referal2id)->first();
                                        if(!empty($refral2user)){
                                        $newcommission2 =  $refral2user->commission;
                                        $newcommission21 = $newcommission2 + $level2contestprofit;
                                        UserBalance::where('user_id', $referal2id)->update(['commission' => $newcommission21]);
                                        $transactionidsave = 'CPC-'.rand(1000,99999).$referal2id;
                                            //transactions entry//
                                        $datatr['transaction_id'] = $transactionidsave;
                                        $datatr['type'] = 'CP Commission From  Second level';
                                        $datatr['transaction_by'] = 'SI';
                                        $datatr['amount'] = round($level2contestprofit,2);
                                        $datatr['paymentstatus'] = 'confirmed';
                                        $datatr['get_commission'] = round($level2contestprofit,2);
                                        $datatr['userid'] = $referal2id;
                                        $datatr['transactiondate'] = date('Y-m-d');
                                        $datatr['challengeid'] = $val2->id;
                                        DB::table('transactions')->insert($datatr);
                                        //notifications entry//
                                        $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                                        $datanot['userid'] = $referal2id;
                                        DB::table('notifications')->insert($datanot);
                                    }
                                }
                            }

                                    $referal3 = User::where('id',$referal2id)->first();
                                    if(!empty($referal3)){
                                        $referal23id = $referal3->refer_id;
                                        $referal31 = User::where('refer_id',$referal23id)->pluck('id');
                                        $activerefral3 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
                                        ->whereIn('userid', $referal31)
                                        ->where('status','success')
                                        ->where('amount','>=', 100)
                                        ->distinct()
                                        ->count('userid');
                                        if($activerefral3 >=10){
                                            $refral3user = UserBalance::where('user_id', $referal23id)->first();
                                            if(!empty($refral3user)){
                                            $newcommission3 =  $refral3user->commission;
                                            $newcommission31 =  $newcommission3 + $level3contestprofit;
                                            UserBalance::where('user_id', $referal23id)->update(['commission' => $newcommission31]);
                                        $transactionidsave = 'CPC-'.rand(1000,99999).$referal23id;
                                            //transactions entry//
                                            $datatr['transaction_id'] = $transactionidsave;
                                            $datatr['type'] = 'CP Commission From  Third level';
                                            $datatr['transaction_by'] = 'SI';
                                            $datatr['amount'] = round($level3contestprofit,2);
                                            $datatr['paymentstatus'] = 'confirmed';
                                            $datatr['get_commission'] = round($level3contestprofit,2);
                                            $datatr['userid'] = $referal23id;
                                            $datatr['transactiondate'] = date('Y-m-d');
                                            $datatr['challengeid'] = $val2->id;
                                            DB::table('transactions')->insert($datatr);

                                            //notifications entry//
                                            $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                                            $datanot['userid'] = $referal23id;
                                            DB::table('notifications')->insert($datanot);
                                        }
                                    }
                                }
                                }
                         //   }
                        }
                        }

                        }
                        }

                        $dasts['con_prf'] = 0;
                        DB::table('listmatches')->where('matchkey',$matchkey)->update($dasts);
                        }
                    }
                    }


                        public static function thisseasonmatchimport($getdayslist){ 
                            //$getdayslist = CricketapiController::seasonmatchimport();
                            //  echo "<pre>";
                            //  print_r($getdayslist);
                            // die;
                        // ** Start -- Code for Virtual match schedule import
                        //   $getdayslist = CricketapiController::seasonmatches('iccrzt20_2020_vg');
                            //   if($getdayslist){
                            //   ManualMatchController::listmatch($getdayslist);
                            //  }
                            $matcharray = $getdayslist['data']['months'][1]['days'];
                            // ** End -- Code for virtual match schedule improt. comment this code to import other matches
                            
                            // $getdayslist = CricketapiController::recentseasons();
                        // echo "<pre>"; print_r($getdayslist); die;
                            date_default_timezone_set('Asia/Kolkata'); 
                        //  $getdayslist = CricketapiController::recentmatches();
                        if(!empty($matcharray)){
                            foreach($matcharray  as $daylist){
                                if(isset($daylist['matches'])){
                                    $getlist = $daylist['matches'];
                                    // $getli = $daylist;
                                    if(!empty($getlist)){
                                        foreach($getlist as $getli){
                                            $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                            $matchadata=array();
                                            //////NEW CODE
                                            $findmatchexist = DB::table('listmatches')->where('matchkey',$getli['key'])->where('launch_status','launched')->first();
                                            
                                            if(empty($findmatchexist)){
                                                //find squad details//
                                            $findsquaddetials = CricketapiController::getmatchdetails($getli['key']);
                                                
                                            if(!empty($findsquaddetials)){
                                                    $squadteam1players = array();$squadteam2players=array();
                                                    if(isset($findsquaddetials['data']['card']['teams']['a']['match']['players'])){ 
                                                        $squadteam1players = $findsquaddetials['data']['card']['teams']['a']['match']['players'];
                                                    }
                                                    if(isset($findsquaddetials['data']['card']['teams']['b']['match']['players'])){ 
                                                        $squadteam2players = $findsquaddetials['data']['card']['teams']['b']['match']['players'];
                                                    }
                                                    if((!empty($squadteam1players)) && (!empty($squadteam2players))){
                                                        $matchadata['squadstatus'] = 'yes';
                                                    }
                                                }
                                                // team details update// 
                                                $team1key = $getli['teams']['a']['key'];
                                                $team2key = $getli['teams']['b']['key'];
                                                // insert team 1//
                                                if(($team1key != '') && ($team2key != '')){
                                                $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                                                if(empty($findteam1)){
                                                    $data['team_key'] = $team1key;
                                                    $data['team'] = $getli['teams']['a']['name'];
                                                    $data['short_name'] = $team1key;
                                                    $team1id = DB::table('teams')->insertGetId($data);
                                                    
                                                }else{
                                                    $team1id = $findteam1->id;
                                                }
                                                // insert team 2//
                                                $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                                if(empty($findteam2)){
                                                    $data1['team_key'] = $team2key;
                                                    $data1['team'] = $getli['teams']['b']['name'];
                                                    $data1['short_name'] = $team2key;
                                                    $team2id = DB::table('teams')->insertGetId($data1);
                                                }
                                                else{
                                                    $team2id = $findteam2->id;
                                                }
                                                // insert match data//
                                                $matchadata['status'] = $getli['status'];
                                                $matchadata['name'] = $getli['name'];
                                                $matchadata['matchtype'] = 'cricket';
                                                $matchadata['short_name'] = $getli['short_name'];
                                                $matchadata['season'] = $getli['season']['name'];
                                                $matchadata['title'] = $getli['title'];
                                                $matchadata['format'] = $getli['format'];
                                                $matchadata['team1'] = $team1id;    
                                                $matchadata['team2'] = $team2id;      
                                                $matchadata['team1display'] = $getli['teams']['a']['key'];
                                                $matchadata['team2display'] = $getli['teams']['b']['key'];
                                                $matchadata['matchkey'] = $getli['key'];
                                                $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                                $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30); 
                                                $matchadata['start_date'] = $matchdate;
                                                $findmatchexist1 = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
                                                //dd($matchadata);
                                                if(empty($findmatchexist1)){  
                                                    DB::table('listmatches')->insert($matchadata); 
                                                }else{
                                                    $matchdata = array();
                                                    $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                                    $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30); 
                                                    $matchadata['start_date'] = $matchdate;
                                                    DB::table('listmatches')->where('matchkey',$getli['key'])->where('launch_status','launched')->update($matchadata);
                                                }
                                            }
                                            }
                                    
                                        }
                                    }
                            } else{
                                foreach($matcharray as $daylist){
                                    if(isset($daylist['matches'])){
                                        $getlist = $daylist['matches'];
                                    // $getli = $daylist;
                                    }
                                    if(!empty($getlist)){
                                        foreach($getlist as $getli){
                                            $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                            $matchadata=array();
                                            $findmatchexist = DB::table('listmatches')->where('matchkey',$getli['key'])->where('launch_status','launched')->first();
                                            if(empty($findmatchexist)){
                                                //find squad details//
                                                $findsquaddetials = CricketapiController::getmatchdetails($getli['key']);
                                                if(!empty($findsquaddetials)){
                                                    $squadteam1players = array();$squadteam2players=array();
                                                    if(isset($findsquaddetials['data']['card']['teams']['a']['match']['players'])){ 
                                                        $squadteam1players = $findsquaddetials['data']['card']['teams']['a']['match']['players'];
                                                    }
                                                    if(isset($findsquaddetials['data']['card']['teams']['b']['match']['players'])){ 
                                                        $squadteam2players = $findsquaddetials['data']['card']['teams']['b']['match']['players'];
                                                    }
                                                    if((!empty($squadteam1players)) && (!empty($squadteam2players))){
                                                        $matchadata['squadstatus'] = 'yes';
                                                    }
                                                }
                                                // team details update//
                                                $team1key = $getli['teams']['a']['key'];
                                                $team2key = $getli['teams']['b']['key'];
                                                if(($team1key != '') && ($team2key != '')){
                                                    // insert team 1//
                                                    $findteam1 = DB::table('teams')->where('team_key',$team1key)->select('id')->first();
                                                    if(empty($findteam1)){
                                                        $data['team_key'] = $team1key;
                                                        $data['team'] = $getli['teams']['a']['name'];
                                                        $data['short_name'] = $team1key;
                                                        $team1id = DB::table('teams')->insertGetId($data);
                                                    }else{
                                                        $team1id = $findteam1->id;
                                                    }
                                                    // insert team 2//
                                                    $findteam2 = DB::table('teams')->where('team_key',$team2key)->select('id')->first();
                                                    if(empty($findteam2)){
                                                        $data1['team_key'] = $team2key;
                                                        $data1['team'] = $getli['teams']['b']['name'];
                                                        $data1['short_name'] = $team2key;
                                                        $team2id = DB::table('teams')->insertGetId($data1);
                                                    }
                                                    else{
                                                        $team2id = $findteam2->id;
                                                    }
                                                    // insert match data//
                                                    $matchadata['status'] = $getli['status'];
                                                    $matchadata['name'] = $getli['name'];
                                                    $matchadata['matchtype'] = 'cricket';
                                                    $matchadata['short_name'] = $getli['short_name'];
                                                    $matchadata['season'] = $getli['season']['name'];
                                                    $matchadata['title'] = $getli['title'];
                                                    $matchadata['format'] = $getli['format'];
                                                    $matchadata['team1'] = $team1id;
                                                    $matchadata['team2'] = $team2id;
                                                    $matchadata['team1display'] = $getli['teams']['a']['key'];
                                                    $matchadata['team2display'] = $getli['teams']['b']['key'];
                                                    $matchadata['matchkey'] = $getli['key'];
                                                    $matchdate = date('Y-m-d H:i:s',strtotime($getli['start_date']['iso']));
                                                    $cuurectdate = Carbon::parse($matchdate)->addHours(5)->addMinutes(30); 
                                                    $matchadata['start_date'] = $matchdate;
                                                    $findmatchexist1 = DB::table('listmatches')->where('matchkey',$getli['key'])->first();
                                                    if(empty($findmatchexist1)){
                                                        DB::table('listmatches')->insert($matchadata);
                                                    }else{
                                                        DB::table('listmatches')->where('matchkey',$getli['key'])->update($matchadata);
                                                    }
                                                }
                                            }
                                        } 
                                    }
                            
                                }  
                            }
                            }
                        }
                        
                    //  $this->GetLocalseason();
                        return redirect()->action('MatchesController@matchmapping');
                    
                    }
                        //By Pramod
                        public function deleteallpending(Request $request){
                            $currentdate = date('Y-m-d H:i:s');
                            DB::table('listmatches')->where('launch_status','pending')->where('start_date','>',$currentdate)->delete();
                            Session::flash('message', 'Pending Matches Deleted Successfully');
                            Session::flash('alert-class', 'alert-danger');
                            return redirect()->action('MatchesController@matchmapping');
                        }
                        public function deletethismatch($matchkey){
                            DB::table('listmatches')->where('matchkey', $matchkey)->delete();
                            Session::flash('message', 'Match Deleted Successfully');
                            Session::flash('alert-class', 'alert-danger');
                            return redirect()->route('all.matches.matchmapping');
                        }
                        // Under Review Match
                        public function match_underReview(){
                            $findalllistmatches = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->where('listmatches.launch_status','launched')->where('listmatches.final_status','IsReviewed')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.start_date as start_date','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->get();
                            return view('admin.matches.match_underReview',compact('findalllistmatches'));
                        }
                        //
                        public function match_underreview_datatable(Request $request)
                        {
                           $columns = array( 
                                        0=>'series.id',
                                        1=>'series',
                                        2=>'num_of_matches',
                                        3=>'rem_winning_match',
                                    );
                    
                            $totalData = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->where('listmatches.launch_status','launched')->where('listmatches.final_status','IsReviewed')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.start_date as start_date','series.created_at as created_at','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->count();
                            $totalFiltered = $totalData; 
                            $limit = $request->input('length');
                            $start = $request->input('start');
                            $order = $columns[$request->input('order.0.column')];
                            $dir = $request->input('order.0.dir');
                                
                            if(empty($request->input('search.value')))
                            { 
                                $posts = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->where('listmatches.launch_status','launched')->where('listmatches.final_status','IsReviewed')->select('series.name as series_name','series.num_of_matches','series.rem_winning_match','series.start_date as start_date','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->offset($start)->limit($limit)->orderBy('series.end_date','desc')->get();
                            }
                            else {
                                $search = $request->input('search.value'); 
                                
                                $posts =  DB::table('series')->join('listmatches','listmatches.series','=','series.id')->where('listmatches.launch_status','launched')->where('listmatches.final_status','IsReviewed')->select('series.num_of_matches','series.rem_winning_match','series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.start_date as start_date','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->where('series.name', 'LIKE',"%{$search}%")
                                                ->offset($start)
                                                ->limit($limit)
                                                ->orderBy('series.end_date','desc')
                                                ->get();
                    
                                $totalFiltered = $findalllistmatches = DB::table('series')->join('listmatches','listmatches.series','=','series.id')->where('listmatches.launch_status','launched')->where('listmatches.final_status','IsReviewed')->select('series.name as series_name','series.id as series_id','listmatches.title as listmatches_title','series.created_at as created_at','series.start_date as start_date','series.end_date as end_date','listmatches.matchkey as listmatches_matchkey')->groupBY('series.id')->where('series.name','LIKE',"%{$search}%")
                                                ->count();
                            }
                            $i = 1;
                            $data = array();
                            if(!empty($posts))
                            {
                                foreach ($posts as $fmatch)
                                {
                                    $seeeri = route('matches.match_detail',['id'=>$fmatch->series_id]);
                                    $totalmatch = DB::table('listmatches')->where('series',$fmatch->series_id)->count();
                                    $findalllistmatches = DB::table('listmatches')->where('launch_status','launched')->Where('final_status','IsReviewed')
                                    ->where('series',$fmatch->series_id)->count();
                                    $td_dt=date('Y-m-d');
                                    $mth_end_date=date('Y-m-d',strtotime($fmatch->end_date));
                                    if($mth_end_date >= $td_dt){ $sttt = 'background:red;color:#fff;'; }else{ $sttt = 'background:green;color:#fff;'; } 
                                    $nestedData['s_no'] = $i;
                                    $nestedData['series'] = '<span class="'.$sttt.'"><a href="'.$seeeri.'">'.$fmatch->series_name .'</a></span>';
                                    $nestedData['noofmatches'] = $totalmatch;
                                    $nestedData['winner'] = $findalllistmatches;
                                    // $nestedData['noofmatches'] = $fmatch->num_of_matches;
                                    //$nestedData['winner'] = $fmatch->rem_winning_match;
                                    $nestedData['date'] = date('d/m/y h:i:s a',strtotime($fmatch->start_date)).' TO '.date('d/m/y h:i:s a',strtotime($fmatch->end_date));
                                    $data[] = $nestedData;
                                    $i++;
                                }
                            }
                            
                            $json_data = array(
                                        "draw"            => intval($request->input('draw')),  
                                        "recordsTotal"    => intval($totalData),  
                                        "recordsFiltered" => intval($totalFiltered), 
                                        "data"            => $data   
                                        );
                                
                            echo json_encode($json_data); 
                            
                            
                        }
                        //Get Latest Score
                        public function getscore($matchkey, Request $request){
                            $result = array();
                            $findmatchdetails = DB::table('listmatches')->where('matchkey',$matchkey)->first();
                                $query = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('matchplayers','matchplayers.playerid','=','players.id')->join('teams','teams.id','=','players.team')->where('result_matches.match_key',$matchkey)->where('matchplayers.matchkey',$matchkey)->orderBy('result_matches.innings')->orderBy('players.team')->select('result_matches.*','matchplayers.matchkey as matchplayers_matchkey','matchplayers.points as matchplayers_points','matchplayers.role as matchplayers_role','matchplayers.name as matchplayers_name','players.player_key as players_player_key','players.team as players_team','teams.team as teams_team','teams.short_name as team_short_name','teams.team_key as teams_team_key','matchplayers.playerid as matchplayers_playerid');
                                if($request->has('playerName')){
                                    $query = $query->where('matchplayers.name','LIKE','%'.request('playerName').'%');
                                }
                                $match_scores = $query->get();
                            $giveresresult = CricketapiController::getmatchdetails($matchkey);
                            if(empty($giveresresult['data'])){
                                $giveresresult= CricketapiController::GetLocalMatchdetails($matchkey);
                            }
                            $mainarrayget = $giveresresult['data']['card'];
                            $getmtdatastatus['status'] = $mainarrayget['status'];
                                //echo"<pre>"; print_r($mainarrayget); die();
                                $result['team1'] = $mainarrayget['teams']['a']['name'];
                                $result['team2'] = $mainarrayget['teams']['b']['name'];
                                $result['result'] = $mainarrayget['msgs']['result'];
                                $result['toss'] = $mainarrayget['toss']['str'];
                            return view('matches.getScore',compact('match_scores','result'));


                        //  $result = array();
                        //  $team1batsman = array();
                        //  $team2batsman = array();
                        //  $team1bowler = array();
                        //  $team2bowler = array();
                        //  $team1playerfullname = array();
                        //  $team1playerfullname1 = array();
                        //  $identified_roles = array();
                        //  $team1playerfullnamekeepaer1 = array();
                        //  $team1playerfullnamebowler1 = array();
                        //  $team1playerfullnamebatsman1 = array();
                        //  $giveresresult = CricketapiController::getmatchdetails($matchkey);
                        //  if(empty($giveresresult['data'])){
                        //      $giveresresult= CricketapiController::GetLocalMatchdetails($matchkey);
                        //  }
                        //  //echo"<pre>"; print_r($giveresresult); die();
                        //  $mainarrayget = $giveresresult['data']['card'];
                        //  $getmtdatastatus['status'] = $mainarrayget['status'];
                        //  if(($getmtdatastatus['status'] == 'completed') && ($mainarrayget['status_overview'] != 'abandoned')){
                        //      //echo"<pre>"; print_r($mainarrayget); die();
                        //      $result['team1'] = $mainarrayget['teams']['a']['name'];
                        //      $result['team2'] = $mainarrayget['teams']['b']['name'];
                        //      $result['result'] = $mainarrayget['msgs']['result'];
                        //      $result['toss'] = $mainarrayget['toss']['str'];
                        //      $result['team1run'] = $mainarrayget['innings']['a_1']['runs'];
                        //      $result['team2run'] = $mainarrayget['innings']['b_1']['runs'];
                        //      $result['team1wkt'] = $mainarrayget['innings']['a_1']['wickets'];
                        //      $result['team2wkt'] = $mainarrayget['innings']['b_1']['wickets'];
                        //      $result['team1ovrs'] = $mainarrayget['innings']['a_1']['overs'];
                        //      $result['team2ovrs'] = $mainarrayget['innings']['b_1']['overs'];
                        //      $result['man_of_match'] = $mainarrayget['man_of_match'];
                        //      $resultman_of_match = $mainarrayget['man_of_match'];
                        //      $result['fullname_man_of_match'] = $mainarrayget['players'][$resultman_of_match]['fullname'];
                        //      $result['team1_player'] = $mainarrayget['teams']['a']['match']['players'];
                        //      $result['team2_player'] = $mainarrayget['teams']['b']['match']['players'];
                        //      $result['team1playercont'] = count($result['team1_player']);
                        //      $result['team2playercont'] = count($result['team2_player']);
                        //      for($i=0; $i<$result['team1playercont']; $i++){
                        //          $team1playerfullname = $result['team1_player'][$i];
                        //          $team1playerfullname1[] = $mainarrayget['players'][$team1playerfullname]['fullname'];
                        //          $identified_roles = $mainarrayget['players'][$team1playerfullname]['identified_roles'];
                        //          if($identified_roles['keeper'] == '1'){
                        //              $team1playerfullnamekeepaer1[] = $mainarrayget['players'][$team1playerfullname]['fullname'];
                        //          }
                        //          if($identified_roles['bowler'] == '1'){
                        //              $team1playerfullnamebowler1[] = $mainarrayget['players'][$team1playerfullname]['fullname'];
                        //              $innings = $mainarrayget['players'][$team1playerfullname]['match']['innings'];
                        //              if(!empty($innings)){
                        //              $team1playerfullnamebowler1['batting'] = $innings['1']['batting'];
                        //              $team1playerfullnamebowler1['bowling'] = $innings['1']['bowling'];
                        //              }
                        //          }
                        //          if($identified_roles['batsman'] == '1'){
                        //              $team1playerfullnamebatsman1[] = $mainarrayget['players'][$team1playerfullname]['fullname'];
                        //              //$team1playerfullnamebatsman1[]['batting'] = $mainarrayget['players'][$team1playerfullname]['match']['innings']['1']['batting'];
                        //              //$team1playerfullnamebatsman1[]['bowling'] = $mainarrayget['players'][$team1playerfullname]['match']['innings']['1']['bowling'];
                        //          }
                        //      }
                        //      $result['team1playerfullname1'] = $team1playerfullname1;
                        //      $result['team1playerfullnamekeepaer1'] = $team1playerfullnamekeepaer1;
                        //      $result['team1playerfullnamebowler1'] = $team1playerfullnamebowler1;
                        //      $result['team1playerfullnamebatsman1'] = $team1playerfullnamebatsman1;
                        //      //$result['players'] = $mainarrayget['players'];
                        //       echo"<pre>"; print_r($result); die();
                        //      return view('matches.getScore', compact('result'));
                                
                        // }
                        // else{
                        //  return "Match is in under Review";
                        // }
                    }
                    public function playerinfos($playerKey){
                        $playerinfo = DB::table('result_matches')->join('players','players.player_key','=','result_matches.player_key')->join('playerdetails','playerdetails.player_key','=','players.player_key')->where('result_matches.player_key',$playerKey)->select('players.*','playerdetails.image')->first();
                        $matchinfoforplayer = DB::table('result_matches')->where('result_matches.player_key',$playerKey)->select('result_matches.match_key')->get();
                        //echo "<pre>";
                        //print_r($playerinfo);
                        return view('matches.playerinfo',compact('playerinfo','matchinfoforplayer'));
                    }
// IMport player
public function import_players_before_match(){
    $sport_type = [1,2,3,4,5,6,7];
      date_default_timezone_set('Asia/Kolkata');
      $formData = Input::post();
      $locktime = date('Y-m-d H:i:s',strtotime('+40 min'));
      $currentdate = date('Y-m-d H:i:s');
      $currdate = date('Y-m-d H:i:s',strtotime('+0 min'));

      $sportTypes = DB::table('sport_types')->orderBy('sort','ASC')->get();
      $sports = [];
      foreach($sportTypes as $sport){
          $sports[$sport->id] = $sport->sport_name;
      }

      $sportsKey = [];
      foreach($sportTypes as $sport){
          $sportsKey[$sport->id] = $sport->sport_key;
      }

      $matchesData = DB::table('listmatches')
          ->leftjoin('series','listmatches.series','=','series.id')
          ->leftjoin('teams as t1','t1.id','=','listmatches.team1')
          ->leftjoin('teams as t2','t2.id','=','listmatches.team2')
          ->select('listmatches.*')
          ->where('status','!=','completed')
          ->whereIn('listmatches.sport_type',$sport_type)
          ->where('listmatches.team1','!=',2457)
          ->where('listmatches.team2','!=',2457)
          ->where('listmatches.start_date','<',$locktime)
          ->where('listmatches.start_date','>',$currentdate)
          // ->where('listmatches.start_date','<',$currdate)

          ->where('listmatches.is_players_deleted', 0)

          ->orderBY('listmatches.start_date','ASC')->get();
          // print_r($matchesData); exit;
          foreach ($matchesData as $key => $value) {
            $sportkey = DB::table('sport_types')->where('id' , $value->sport_type)->first();
            if($value->matchkey=='c.match.igm_vs_rke.99b32') {
              continue;
            }
            $this->importsquad($value->matchkey , $sportkey->sport_key); // done
          }

  }

  //Match Start Date update
  public function changeStartDate(Request $request){
    if(!empty($request)){
    date_default_timezone_set('Asia/Kolkata');
    $mkey = $request->matchkey;
    $startDateTime = $request->startDateTime;
    $allmatches = DB::table('listmatches')->where('matchkey',$mkey)->get();
    if(!empty($allmatches)){
        foreach($allmatches as $mm){
                $matchadata['start_date'] = date('Y-m-d H:i:s',strtotime($startDateTime));
                DB::table('listmatches')->where('id',$mm->id)->update($matchadata);
            }
        }
    }
        Session::flash('message', 'Match Satrt time Updated successfully!');
        Session::flash('alert-class', 'alert-success');
        return Redirect::back();
    }

}
