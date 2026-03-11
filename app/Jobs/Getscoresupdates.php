<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Exception;
use Log;
use DB;
use App\Matchchallenges;
use App\JoinedLeauge;
use App\Http\Controllers\CricketapiController;
use App\Helpers\Helpers;
use App\Http\Controllers\MatchesController;

   
class Getscoresupdates implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public  $data;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function handle()
    {   
         $match_key = $this->data['match_key'];
         $hitterarray = array();
			$throwerarray = array();
			$lbwbowled = array();
			$findmatchtype = DB::table('listmatches')->where('matchkey',$match_key)->select('format','short_name','series')->first();
			$giveresresult = CricketapiController::getmatchdetails($match_key);
 			//echo"<pre>"; print_r($giveresresult); die();
			if(empty($giveresresult['data'])){
				$giveresresult= CricketapiController::GetLocalMatchdetails($match_key);
			}
			if(!empty($giveresresult['data']['card'])){
    			$checkpre = DB::table('matchruns')->where('matchkey',$match_key)->first();
				$mainarrayget = $giveresresult['data']['card'];
				$getmtdatastatus['status'] = $mainarrayget['status'];
				$getmtdatastatus['order_no'] = 0;
				if($getmtdatastatus['status']=='completed'){ 
					$getmtdatastatus['final_status'] = 'IsReviewed';
					$mobiArr= ['9410154274','8923522608','7247808362', '8923522608','9720671771'];
					foreach($mobiArr as $newVal){
					    $seriesNM = DB::table('series')->where('id',$findmatchtype->series)->select('name')->first();
					    $nameOfSeries = ($seriesNM) ? $seriesNM->name : '';
					    $message = 'Kindly Review & Declare the Match -'. $findmatchtype->short_name .'.
                                    Series - '. $nameOfSeries .'  Time :- '.date('Y-m-d H:i:s');
					    Helpers::sendTextSmsNew($message,$newVal);
					}
				}
				DB::table('listmatches')->where('matchkey',$match_key)->update($getmtdatastatus);
				$findteams = $mainarrayget['teams'];
				$finalplayingteams = array();
				if(!empty($findteams)){
					foreach($findteams as $tp){
						if(isset($tp['match']['playing_xi'])){
							$findpl = $tp['match']['playing_xi'];
							if(!empty($findpl)){
								foreach($findpl as $fl){
									$finalplayingteams[] = $fl;
								}
							}
						}
					}
				}
				if(empty($checkpre)){
                   
                   $matchdata['matchkey'] = $match_key;
                   $matchdata['teams1'] = $giveresresult['data']['card']['teams']['a']['short_name'];
                   $matchdata['teams2'] = $giveresresult['data']['card']['teams']['b']['short_name'];
                   if(!empty($giveresresult['data']['card']['msgs']['result'])){
                    $matchdata['winning_status'] = $giveresresult['data']['card']['msgs']['result'];
                   }else{
                       $matchdata['winning_status']=0;
                   }
                   if(!empty($giveresresult['data']['card']['innings'])){
                       $gettestscore1 = 0;
                       $gettestscore2 = 0;
                       $gettestwicket1 = 0;
                       $gettestwicket2 = 0;
                       $gettestover1 = 0;
                       $gettestover2 = 0;
                       if(!empty($giveresresult['data']['card']['innings']['b_2'])){
                            $gettestscore2 = $giveresresult['data']['card']['innings']['b_2']['runs'];
                           $gettestscore1 = $giveresresult['data']['card']['innings']['a_2']['runs'];
                           $gettestwicket1 = $giveresresult['data']['card']['innings']['a_2']['wickets'];
                           $gettestwicket2 = $giveresresult['data']['card']['innings']['b_2']['wickets'];
                           $gettestover1 = $giveresresult['data']['card']['innings']['a_2']['overs'];
                           $gettestover2 = $giveresresult['data']['card']['innings']['b_2']['overs'];
                       }
                   if(empty($gettestwicket1)){
                        $matchdata['wickets1'] = $giveresresult['data']['card']['innings']['a_1']['wickets'];
                   }else{
                       $matchdata['wickets1'] = $giveresresult['data']['card']['innings']['a_1']['wickets'].','.$gettestwicket1;
                   }
                   if(empty($gettestwicket2)){
                        $matchdata['wickets2'] = $giveresresult['data']['card']['innings']['b_1']['wickets'];
                   }else{
                       $matchdata['wickets2'] = $giveresresult['data']['card']['innings']['b_1']['wickets'].','.$gettestwicket2;
                   }
                   if(empty($gettestover1)){
                        $matchdata['overs1'] = $giveresresult['data']['card']['innings']['a_1']['overs'];
                   }else{
                       $matchdata['overs1'] = $giveresresult['data']['card']['innings']['a_1']['overs'].','.$gettestover1;
                   }
                   if(empty($gettestover2)){
                        $matchdata['overs2'] = $giveresresult['data']['card']['innings']['b_1']['overs'];
                   }else{
                       $matchdata['overs2'] = $giveresresult['data']['card']['innings']['b_1']['overs'].','.$gettestover2;
                   }
                   if(empty($gettestscore1)){
                        $matchdata['runs1'] = $giveresresult['data']['card']['innings']['a_1']['runs'];
                   }else{
                       $matchdata['runs1'] = $giveresresult['data']['card']['innings']['a_1']['runs'].','.$gettestscore1;
                   }
                   if(empty($gettestscore2)){
                        $matchdata['runs2'] = $giveresresult['data']['card']['innings']['b_1']['runs'];
                   }else{
                       $matchdata['runs2'] = $giveresresult['data']['card']['innings']['b_1']['runs'].','.$gettestscore2;
                   }
                   }else{
                   $matchdata['winning_status'] = 0;
                   $matchdata['wickets1'] = 0;
                   $matchdata['wickets2'] = 0;
                   $matchdata['overs1'] = 0;
                   $matchdata['overs2'] = 0;
                   $matchdata['runs1'] = 0;
                   $matchdata['runs2'] = 0;
                   }
                   DB::table('matchruns')->insert($matchdata);
               }else{
                   $matchdata1['matchkey'] = $match_key;
                   $matchdata1['teams1'] = $giveresresult['data']['card']['teams']['a']['short_name'];
                   $matchdata1['teams2'] = $giveresresult['data']['card']['teams']['b']['short_name'];
                   if(!empty($giveresresult['data']['card']['msgs']['result'])){
                   $matchdata1['winning_status'] = $giveresresult['data']['card']['msgs']['result'];
                   }else{
                       $matchdata1['winning_status'] = 0;
                   }
                   if(!empty($giveresresult['data']['card']['innings'])){
                    $gettestscore1 = 0;
                       $gettestscore2 = 0;
                       $gettestwicket1 = 0;
                       $gettestwicket2 = 0;
                       $gettestover1 = 0;
                       $gettestover2 = 0;
                       if(!empty($giveresresult['data']['card']['innings']['b_2'])){
                            $gettestscore2 = $giveresresult['data']['card']['innings']['b_2']['runs'];
                           $gettestscore1 = $giveresresult['data']['card']['innings']['a_2']['runs'];
                           $gettestwicket1 = $giveresresult['data']['card']['innings']['a_2']['wickets'];
                           $gettestwicket2 = $giveresresult['data']['card']['innings']['b_2']['wickets'];
                           $gettestover1 = $giveresresult['data']['card']['innings']['a_2']['overs'];
                           $gettestover2 = $giveresresult['data']['card']['innings']['b_2']['overs'];
                       }
                   if(empty($gettestwicket1)){
                        $matchdata1['wickets1'] = $giveresresult['data']['card']['innings']['a_1']['wickets'];
                   }else{
                       $matchdata1['wickets1'] = $giveresresult['data']['card']['innings']['a_1']['wickets'].','.$gettestwicket1;
                   }
                   if(empty($gettestwicket2)){
                        $matchdata1['wickets2'] = $giveresresult['data']['card']['innings']['b_1']['wickets'];
                   }else{
                       $matchdata1['wickets2'] = $giveresresult['data']['card']['innings']['b_1']['wickets'].','.$gettestwicket2;
                   }
                   if(empty($gettestover1)){
                        $matchdata1['overs1'] = $giveresresult['data']['card']['innings']['a_1']['overs'];
                   }else{
                       $matchdata1['overs1'] = $giveresresult['data']['card']['innings']['a_1']['overs'].','.$gettestover1;
                   }
                   if(empty($gettestover2)){
                        $matchdata1['overs2'] = $giveresresult['data']['card']['innings']['b_1']['overs'];
                   }else{
                       $matchdata1['overs2'] = $giveresresult['data']['card']['innings']['b_1']['overs'].','.$gettestover2;
                   }
                   if(empty($gettestscore1)){
                        $matchdata1['runs1'] = $giveresresult['data']['card']['innings']['a_1']['runs'];
                   }else{
                       $matchdata1['runs1'] = $giveresresult['data']['card']['innings']['a_1']['runs'].','.$gettestscore1;
                   }
                   if(empty($gettestscore2)){
                        $matchdata1['runs2'] = $giveresresult['data']['card']['innings']['b_1']['runs'];
                   }else{
                       $matchdata1['runs2'] = $giveresresult['data']['card']['innings']['b_1']['runs'].','.$gettestscore2;
                   }
                   }else{
                   $matchdata1['wickets1'] = 0;
                   $matchdata1['wickets2'] = 0;
                   $matchdata1['overs1'] = 0;
                   $matchdata1['overs2'] = 0;
                   $matchdata1['runs1'] = 0;
                   $matchdata1['runs2'] = 0;
                   }
                   DB::table('matchruns')->where('matchkey',$match_key)->update($matchdata1);
               }
				if(isset($mainarrayget['players'])){
					$giveres = $mainarrayget['players'];
					$matchplayers = DB::table('matchplayers')->join('players','players.id','=','matchplayers.playerid')->where('matchkey',$match_key)->select('matchplayers.*','players.player_key','players.role as playerrole')->get();
					if(!empty($matchplayers)){
					foreach($matchplayers as $player){
						$pid = $player->playerid;
						$playr = DB::table('players')->where('id',$pid)->select('player_key')->first();
						$pact_name = $player->player_key;
						if(isset($giveres[$pact_name]['match']['innings'])){
						    $inning = $giveres[$pact_name]['match']['innings'];
						    if($findmatchtype->format == "test"){
							    $countValue = count($inning);
						    }else{
						        $countValue = 1;
						    }
						if(!empty($inning)){
							$k=1;
							for($ijk = 0; $ijk < $countValue;  $ijk++){ 
								$datasv=array();
								$runs = 0;
								$fours = 0;
								$six = 0;
								$duck=0;
								$maiden_over=0;
								$wicket = 0;
								$overs = 0;
								$catch=0;
								$runouts = 0;
								$stumbed = 0;
								$batdots = 0;$balldots = 0;$miletone_run = 0;$bball = 0;$grun = 0;$balls = 0;$bballs = 0;$extra = 0;
								if(in_array($pact_name,$finalplayingteams)){
									$datasv['starting11']=1;
								}
								else{
									$starting11=0;
								}
								$datasv['catch'] = 0;
								$datasv['batting'] = 0;
								$datasv['strike_rate'] = 0;
								$datasv['runs'] = 0;
								$datasv['fours'] = 0;
								$datasv['balls'] = 0;
								$datasv['duck'] = 0;
								$datasv['out_str'] = 0;
								$datasv['maiden_over'] = 0;
								$datasv['wicket'] = 0;
								$datasv['overs'] = 0;
								$datasv['grun'] = 0;
								// batting points //
									$batting = (isset($inning[$k]['batting'])) ? $inning[$k]['batting'] : '';
									if((!empty($batting))){
										if(isset($batting['strike_rate'])){
											$datasv['batting'] = 1;
											$datasv['strike_rate'] = $batting['strike_rate'];
										}
										else{
											$datasv['batting'] = 0;
										}
									}
									/* runs points */
									if(isset($batting['runs'])){
										$datasv['runs'] = $runs = $runs +  $batting['runs'];
									}
									/* fours points */
									
									if(isset($batting['fours'])){
										$datasv['fours'] = $fours = $fours + $batting['fours'];
									}
									if(isset($batting['balls'])){
										$datasv['bball'] = $bball = $bball + $batting['balls'];
									}
									/* sixes Points */
									
									if(isset($batting['sixes'])){
										$datasv['six'] = $six = $six + $batting['sixes'];
									}
									/* duck out points */
									if(isset($batting['dismissed'])){
										if($player->playerrole!='bowler'){
											if(($runs == 0) && ($batting['dismissed'] == 1)){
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
									/* check for run out points */
									
								//$hitterarray = array();
									if(isset($batting['ball_of_dismissed'])){
										$ball_of_dismissed = $batting['ball_of_dismissed'];
										if($batting['ball_of_dismissed']['wicket_type']=='runout'){
											if(isset($ball_of_dismissed['other_fielder'])){
												if($ball_of_dismissed['other_fielder']!=""){
													$throwerarray[] = $ball_of_dismissed['other_fielder'];
												}
											}
											if(isset($ball_of_dismissed['fielder'])){
												if($ball_of_dismissed['fielder']['key']!=""){
													$hitterarray[] = $ball_of_dismissed['fielder']['key'];
													/* check if the player is hitter and thrower both */
													if($ball_of_dismissed['other_fielder']==""){
														$throwerarray[] = $ball_of_dismissed['fielder']['key'];
													}
												}
											}
												//print_r($hitterarray);
										}
										
									}
									//lbw and bowled
									if(isset($batting['ball_of_dismissed'])){
										$ball_of_dismissedbolwed = $batting['ball_of_dismissed']['wicket_type'];
										if($ball_of_dismissedbolwed =='lbw' || $ball_of_dismissedbolwed =='bowled'){
											if($batting['ball_of_dismissed']['bowler']['key'] !=""){
												$lbwbowled[] = $batting['ball_of_dismissed']['bowler']['key'];
											}
										}
									}
			
									if(isset($batting['dots'])){
										$datasv['battingdots'] = $batdots = $batdots + $batting['dots'];
									}
								// bowling points //
									$bowling = (isset($inning[$k]['bowling'])) ? $inning[$k]['bowling'] : "";
									/* check if player is in bowling stage or not */
									if(!empty($bowling)){
										$datasv['bowling'] = 1;
										$datasv['economy_rate'] = $bowling['economy'];
									}
									/* for maiden overs */
									
									if(isset($bowling['maiden_overs'])){
										$datasv['maiden_over'] = $maiden_over = $maiden_over + $bowling['maiden_overs'];
									}
									/* for wickets */
									
									if(isset($bowling['wickets'])){
										$datasv['wicket'] = $wicket = $wicket + $bowling['wickets'];
									}
									/* for overs */
									
									if(isset($bowling['overs'])){
										$datasv['overs'] = $overs = $overs + $bowling['overs'];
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
									if(isset($bowling['extras'])){
										$datasv['extra'] = $extra = $extra + $bowling['extras'];
									}
								// fielding points //
									$fielding = (isset($inning[$k]['fielding'])) ? $inning[$k]['fielding'] : "";
									if(isset($fielding['catches'])){
										$datasv['catch'] = $catch = $catch + $fielding['catches'];
									}
									if(isset($fielding['runouts'])){
										$datasv['runouts'] = $runouts = $runouts + $fielding['runouts'];
									}
									if(isset($fielding['stumbeds'])){
										$datasv['stumbed'] = $stumbed = $stumbed + $fielding['stumbeds'];
									}
								// now update in result matches //
								$datasv['match_key'] =$match_key;
								$datasv['player_key'] =$pact_name;
								$datasv['player_id'] =$pid;
								$datasv['innings'] =$k;
								$findplayerex = DB::table('result_matches')->where('player_key',$pact_name)->where('match_key',$match_key)->where('innings',$k)->select('id')->first();
								if(!empty($findplayerex)){
									DB::table('result_matches')->where('id',$findplayerex->id)->update($datasv);
								}else{
									DB::table('result_matches')->insert($datasv);
								}
								// calculate hitter and thrower and lbwbowled//
								if(!empty($hitterarray)){
									$newarray1 = array_count_values($hitterarray);
									$countarr1 =  count($newarray1);
									$arrval1 = array_values($newarray1);
									$arrkey1 = array_keys($newarray1);
									for($i=0;$i<$countarr1;$i++){
										$datahits['match_key'] =$match_key;
										$datahits['player_key'] =$arrkey1[$i];
										$datahits['innings'] =$k;
										$datahits['hitter'] = $arrval1[$i];
										$findplayerhits = DB::table('result_matches')->where('player_key',$arrkey1[$i])->where('match_key',$match_key)->where('innings',$k)->select('id')->first();
										if(!empty($findplayerhits)){
											DB::table('result_matches')->where('id',$findplayerhits->id)->update($datahits);
										}else{
											DB::table('result_matches')->insert($datahits);
										}
									}
								}
								if(!empty($throwerarray)){
									$newarray2 = array_count_values($throwerarray);
									$countarr2 =  count($newarray2);
									$arrval2 = array_values($newarray2);
									$arrkey2 = array_keys($newarray2);
									for($i=0;$i<$countarr2;$i++){
										$datathrow['match_key'] =$match_key;
										$datathrow['player_key'] =$arrkey2[$i];
										$datathrow['innings'] =$k;
										$datathrow['thrower'] = $arrval2[$i];
										$findplayerthrow = DB::table('result_matches')->where('player_key',$arrkey2[$i])->where('match_key',$match_key)->where('innings',$k)->select('id')->first();
										if(!empty($findplayerthrow)){
											DB::table('result_matches')->where('id',$findplayerthrow->id)->update($datathrow);
										}
										else{
											DB::table('result_matches')->insert($datathrow);
										}
									}
								}
								
								if(!empty($lbwbowled)){
									$newarray = array_count_values($lbwbowled);
									$countarr =  count($newarray);
									$arrval = array_values($newarray);
									$arrkey = array_keys($newarray);
									for($i=0;$i<$countarr;$i++){
									$datathrow['match_key'] =$match_key;
									$datathrow['innings'] =$k;
									$datathrow['player_key'] =$arrkey[$i];
									$datathrow['lbwBowled'] = $arrval[$i];
									$findplayerthrow = DB::table('result_matches')->where('player_key',$arrkey[$i])->where('match_key',$match_key)->where('innings',$k)->select('id')->first();
										if(!empty($findplayerthrow)){
											DB::table('result_matches')->where('id',$findplayerthrow->id)->update($datathrow);
										}
										else{
											DB::table('result_matches')->insert($datathrow);
										}
									}	
								}
								
								
								$k++;
							}
						}
						else{
						    $datasvs['out_str'] = 'not out';
						    $datasvs['match_key'] =$match_key;
							$datasvs['player_key'] =$pact_name;
							$datasvs['player_id'] =$pid;
							$datasvs['innings'] =1;
							$findplayerex = DB::table('result_matches')->where('player_key',$pact_name)->where('match_key',$match_key)->where('innings',1)->select('id')->first();
							if(!empty($findplayerex)){
								DB::table('result_matches')->where('id',$findplayerex->id)->update($datasvs);
							}else{
								DB::table('result_matches')->insert($datasvs);
							}
						}
					 }
					}
					//$showpoints = MatchesController::player_point($match_key,$findmatchtype->format);
					$this->player_point($match_key,$findmatchtype->format);
					$listmatches = DB::table('listmatches')->where('matchkey',$match_key)->where('Is_ContestRefund',0)->first();
			        if(!empty($listmatches)){
					 	//$refunded = MatchesController::refund_amount($match_key);
						 $this->player_point($match_key);
					}
				}
				}
			}
	
			return 1;

        }
}

