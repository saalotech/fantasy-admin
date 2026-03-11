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
use App\Userprofilestat;
use Carbon\Carbon;
   
// naming conventions yaar EmailJob--yes
class Joinleagues implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public  $data;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function handle()
    { 
        $dataused = array();
        $dataleft = array();
        $updatedata = array();
         $userid = $this->data['userid'];
         $matchkey = $this->data['matchkey'];
         $teamid = $this->data['teamid'];
         $challengeid = $this->data['challengeid'];
         $findchallenge = $this->data['findchallenge'];
         $listmatchestartdate = $this->data['listmatchestartdate'];
         $findexistornot = $this->data['findexistornot'];
         $joinbymul = 0;
         $updatedata['joinedusers'] = $findchallenge->joinedusers + 1;
        if ($findexistornot->isNotEmpty()) {
            if ($findchallenge->multi_entry == 0) {
                $Json[0]['message'] = 'already joined';
                return  response()->json($Json);
            } else {
                foreach ($findexistornot as $ff) {
                    if ($ff->teamid == $teamid) {
                        $Json[0]['message'] = 'team already joined';
                        return  response()->json($Json);
                    }
                }
                /* check if there is any multi entry limit */
                if ($findchallenge->multi_entry == 1) {
                    $userteamscount = count($findexistornot);
                    //if ($userteamscount > 12) {
                    if ($userteamscount == $findchallenge->multi_team) {
                        $Json[0]['message'] = 'You cannot join with more teams now.';
                        return  response()->json($Json);
                    }
                }

            }
        }


         $data['userid'] = $datass['userid'] = $userid;
         $data['matchkey'] = $datass['matchkey'] = $matchkey;
         $data['challengeid'] = $datass['challengeid'] = $challengeid;
         $data['teamid'] = $datass['teamid'] = $teamid;
         //Generate random code//
         $refercode = $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
         $refercode = '';
         $max = strlen($characters) - 1;
         for ($i = 0; $i < 4; $i++) {
             $refercode .= $characters[mt_rand(0, $max)];
         }
         $refercode= 'SI-' . $refercode . '-' . time();
        //  $findexistornot = DB::table('joinedleauges')
        //  ->where('userid', $userid)->where('challengeid', $challengeid)
        //  ->where('matchkey', $matchkey)->select('teamid')->get();
        //start deduct money code for join leauge//

        DB::beginTransaction(); 
        $finduserbalance = DB::table('userbalances')
            ->where('user_id', $userid)
            ->lockForUpdate()
            ->first();

        if (!empty($finduserbalance)) {
            $totalbonus = 0;
            $findentryfee = $findchallenge->entryfee;
            /* find the current balance of users*/
            $dataleft['bonus'] = $findbonusforuser = $finduserbalance->bonus;
            $dataleft['winning'] = $finduserbalance->winning;
            $dataleft['balance'] = $finduserbalance->balance;
            $dataleft['commission'] = $finduserbalance->commission;
            $curttitme = Carbon::now();
            $dataleft['updated_at'] =  $curttitme;
            $totalbonus = 0;
            $finduserbonus = 0;
            if ($findchallenge->is_bonus == 1) {
                $totalbonus = $finduserbonus = $finduserbalance->bonus;
            }
            $usedbonus = 0;
            $canusedbonus = 0;
            $totalwining = $canusedwining = $finduserbalance->winning;
            $totalbalance = $canusedbalance = $finduserbalance->balance;
            $totalcommission = $canusedcommission = $finduserbalance->commission;
            $totbalan = $finduserbalance->bonus + $finduserbalance->winning + $finduserbalance->balance + $finduserbalance->commission;
            //1 April 2022
            $findusablebalance = $finduserbalance->balance + $finduserbalance->winning + $finduserbalance->commission;
            $reminingfee = $findentryfee;
            //start deduct money section//
            $myperagggg = $findchallenge->bonus_percentage;
            $userteamscount1 = count($findexistornot);
            $gggghghj = 0;
            if ($findchallenge->se == 1) {
                $Mycoo = $userteamscount1 + 1;
                if ($Mycoo == $findchallenge->seteam && $Mycoo <= $joinbymul) {
                    $gggghghj = 1;
                    $myperagggg = $findchallenge->bonus_percentage + $findchallenge->sebonus;
                } elseif ($Mycoo == $findchallenge->seteam) {
                    $gggghghj = 1;
                    $myperagggg = $findchallenge->sebonus;
                }
            }
            if ($findchallenge->is_private != 1 && $findchallenge->is_bonus == 1) {
                $menrt = $findchallenge->multientry_limit;
                $joinbymul = 0;
                if (!empty($menrt)) {
                    $joinbymul = $menrt;
                }
                if (!empty($joinbymul)) {
                    if ($userteamscount1 < $joinbymul) {
                        $canu = 0;
                        $totalchalbonus = 0;
                        if ($findchallenge->bonus_type == 'Amount') {
                            $totalchalbonus = $myperagggg;
                        } else {
                            $totalchalbonus = ($myperagggg / 100) * $findentryfee;
                        }
                        if ($finduserbonus >= $totalchalbonus) {
                            $findusablebalance += $totalchalbonus;
                            $canu = $totalchalbonus;
                        } else {
                            $canusedd = $finduserbonus;
                            $findusablebalance += $canusedd;
                            $canu = $canusedd;
                        }
                       // if ($findusablebalance < $findentryfee) {
                        if ($findusablebalance < $findentryfee) {
                            $Json[0]['message'] = 'insufficient balance';
                            return  response()->json($Json);
                        }
                        if ($canu >= $findentryfee) {
                            $remainingbonus1 = $canu - $findentryfee;
                            $remainingbonus = $finduserbonus - $findentryfee;
                            $dataleft['bonus'] = $remainingbonus;
                            $transactiondata['cons_bonus'] = $dataused['bonus'] = $findentryfee;
                            $reminingfee = 0;
                        } else {
                            $reminingfee = $findentryfee - $canu;
                            $remainingbonus = $finduserbonus - $canu;
                            $dataleft['bonus'] = $remainingbonus;
                            $transactiondata['cons_bonus'] = $dataused['bonus'] = $canu;
                        }
                    } else {
                        if ($gggghghj == 1) {
                            $canu = 0;
                            $totalchalbonus = 0;
                            if ($findchallenge->bonus_type == 'Amount') {
                                $totalchalbonus = $myperagggg;
                            } else {
                                $totalchalbonus = ($myperagggg / 100) * $findentryfee;
                            }
                            if ($finduserbonus >= $totalchalbonus) {
                                $findusablebalance += $totalchalbonus;
                                $canu = $totalchalbonus;
                            } else {
                                $canusedd = $finduserbonus;
                                $findusablebalance += $canusedd;
                                $canu = $canusedd;
                            }
                            if ($findusablebalance < $findentryfee) {
                                $Json[0]['message'] = 'insufficient balance';
                                return  response()->json($Json);
                            }
                            if ($canu >= $findentryfee) {
                                $remainingbonus1 = $canu - $findentryfee;
                                $remainingbonus = $finduserbonus - $findentryfee;
                                $dataleft['bonus'] = $remainingbonus;
                                $transactiondata['cons_bonus'] = $dataused['bonus'] = $findentryfee;
                                $reminingfee = 0;
                            } else {
                                $reminingfee = $findentryfee - $canu;
                                $remainingbonus = $finduserbonus - $canu;
                                $dataleft['bonus'] = $remainingbonus;
                                $transactiondata['cons_bonus'] = $dataused['bonus'] = $canu;
                            }
                        }
                    }
                } else {
                    $canu = 0;
                    $totalchalbonus = 0;
                    if ($findchallenge->bonus_type == 'Amount') {
                        $totalchalbonus = $myperagggg;
                    } else {
                        $totalchalbonus = ($myperagggg / 100) * $findentryfee;
                    }
                    if ($finduserbonus >= $totalchalbonus) {
                        $findusablebalance += $totalchalbonus;
                        $canu = $totalchalbonus;
                    } else {
                        $canusedd = $finduserbonus;
                        $findusablebalance += $canusedd;
                        $canu = $canusedd;
                    }
                    if ($findusablebalance < $findentryfee) {
                        $Json[0]['message'] = 'insufficient balance';
                        return  response()->json($Json);
                    }
                    if ($canu >= $findentryfee) {
                        $remainingbonus1 = $canu - $findentryfee;
                        $remainingbonus = $finduserbonus - $findentryfee;
                        $dataleft['bonus'] = $remainingbonus;
                        $transactiondata['cons_bonus'] = $dataused['bonus'] = $findentryfee;
                        $reminingfee = 0;
                    } else {
                        $reminingfee = $findentryfee - $canu;
                        $remainingbonus = $finduserbonus - $canu;
                        $dataleft['bonus'] = $remainingbonus;
                        $transactiondata['cons_bonus'] = $dataused['bonus'] = $canu;
                    }
                }
            }
            if ($gggghghj == 1) {
                $canu = 0;
                $totalchalbonus = 0;
                if ($findchallenge->bonus_type == 'Amount') {
                    $totalchalbonus = $myperagggg;
                } else {
                    $totalchalbonus = ($myperagggg / 100) * $findentryfee;
                }
                if ($finduserbonus >= $totalchalbonus) {
                    $findusablebalance += $totalchalbonus;
                    $canu = $totalchalbonus;
                } else {
                    $canusedd = $finduserbonus;
                    $findusablebalance += $canusedd;
                    $canu = $canusedd;
                }
                if ($findusablebalance < $findentryfee) {
                    $Json[0]['message'] = 'insufficient balance';
                    return  response()->json($Json);
                }
                if ($canu >= $findentryfee) {
                    $remainingbonus1 = $canu - $findentryfee;
                    $remainingbonus = $finduserbonus - $findentryfee;
                    $dataleft['bonus'] = $remainingbonus;
                    $transactiondata['cons_bonus'] = $dataused['bonus'] = $findentryfee;
                    $reminingfee = 0;
                } else {
                    $reminingfee = $findentryfee - $canu;
                    $remainingbonus = $finduserbonus - $canu;
                    $dataleft['bonus'] = $remainingbonus;
                    $transactiondata['cons_bonus'] = $dataused['bonus'] = $canu;
                }
            }
            if ($findusablebalance < $findentryfee) {
                $Json[0]['message'] = 'insufficient balance';
                return  response()->json($Json);
            }
            //New Updated Code start for checked joined user 
            //End
            if ($reminingfee > 0) {
                if ($canusedbalance >= $reminingfee) {
                    $reminingbalance = $canusedbalance - $reminingfee;
                    $dataleft['balance'] = $reminingbalance;
                    $transactiondata['cons_amount'] = $dataused['balance'] = $reminingfee;
                    $reminingfee = 0;
                } else {
                    $dataleft['balance'] = 0;
                    $reminingfee = $reminingfee - $canusedbalance;
                    $transactiondata['cons_amount'] = $dataused['balance'] = $canusedbalance;

                }
            }
            if ($reminingfee > 0) {
                if ($canusedwining >= $reminingfee) {
                    $reminingwining = $canusedwining - $reminingfee;
                    $dataleft['winning'] = $reminingwining;
                    $transactiondata['cons_win'] = $dataused['winning'] = $reminingfee;
                    $reminingfee = 0;
                } else {
                    $dataleft['winning'] = 0;
                    $reminingfee = $reminingfee - $canusedwining;
                    $transactiondata['cons_win'] = $dataused['winning'] = $canusedwining;
                }
            }

            //
            if ($reminingfee > 0) {
                if ($canusedcommission >= $reminingfee) {
                    $reminingwining = $canusedcommission - $reminingfee;
                    $dataleft['commission'] = $reminingwining;
                    $transactiondata['cons_comm'] = $dataused['commission'] = $reminingfee;
                    $reminingfee = 0;
                } else {
                    $dataleft['commission'] = 0;
                    $reminingfee = $reminingfee - $canusedcommission;
                    $transactiondata['cons_comm'] = $dataused['commission'] = $canusedcommission;
                }
            }

            //Count Joined User
            $updatedata['joinedusers'] = $findchallenge->joinedusers + 1;
            if ($findchallenge->contest_type == 'Amount') {
                if ($updatedata['joinedusers'] > $findchallenge->maximum_user) {
                    $Json[0]['message'] = 'leauge closed';
                    return  response()->json($Json);
                }
            }
            //updatewallet table//
            DB::table('userbalances')->where('user_id', $userid)->update($dataleft);
            //Joined User Update start
           // $joineduser = DB::table('joinedleauges')->where('challengeid',$challengeid)->count();
            // $findchallenge->joinedusers = $updatedata['joinedusers'];
            // $findchallenge->save();
            //Joined User Update end
            // Get Team Count start
            $totalteam = JoinedLeauge::where('userid', $userid)->where('matchkey', $matchkey)->where('teamid', $teamid)->get();
            if($totalteam->isNotEmpty())
            {
                $totalteam1 = 0;
            }
            else{
                $totalteam1 = 1;
            }
            // Get Team Count end
            //Userprofile update
            $seriescon = JoinedLeauge::where('userid', $userid)->where('series', $listmatchestartdate->series)->get();
            if($seriescon->isNotEmpty())
            {
                $totalseriescon = 0;
            }
            else{
                $totalseriescon = 1;
            }
            $seriesconmatch = JoinedLeauge::where('userid', $userid)->where('matchkey', $matchkey)->get();
            if($seriesconmatch->isNotEmpty())
            {
                $seriesconmatch = 0;
            }
            else{
                $seriesconmatch = 1;
            }

            // find transaction id//
            $tranid = 'JL-' . $teamid . '-' . time();
            $totalcon = 0;
            $totalcon = DB::table('joinedleauges')->where('transaction_id',$tranid)->count();
            if($totalcon == "0"){
            // to enter in joined leauges table//
            $data['transaction_id'] = $datass['transaction_id'] = $tranid;
            //insert leauge entry//
            $data['series'] = $datass['series'] = $listmatchestartdate->series;
            $data['gblchlgid'] = $findchallenge->challenge_id;
            $curntime = Carbon::now();
            $data['created_at'] = $curntime;
            $data['updated_at'] = $curntime;
            $data['refercode'] = $datass['refercode'] = $refercode . '' . $userid;
            if($findchallenge->contest_cat == 1){
            $curtdate = date('Y-m-d H:i:s');
            $newcurdate = strtotime($curtdate).''.$challengeid;
            $data['created'] = $newcurdate;
            }else{
                $data['created'] = $teamid.''.$refercode.''.$userid;
            }

            if($findchallenge->contest_type == 'Amount') {
                $unique_challenge_join = $challengeid.'_1';
                $last_join_unique_id_q = DB::table('matchchallenges')
                    ->where('id', $challengeid)
                    ->where('status', '=', 'opened')
                    ->select('joinedusers')->first();
                if(!empty($last_join_unique_id_q)) {
                    $unique_jchid = $last_join_unique_id_q->joinedusers+1;
                    if($unique_jchid > $findchallenge->maximum_user)
                        throw new Exception('League closed.'); 
                    else
                        $unique_challenge_join = $challengeid.'_'.$unique_jchid;
                }
                else {
                    throw new Exception('League closed.'); 
                }

                $data['unique_challenge_join'] = $unique_challenge_join;
            }


            $getinsertid = DB::table('joinedleauges')->insertGetId($data);

            DB::commit();
            
            $datass['joinid'] = $getinsertid;
            $datass['created_at'] = $curntime;
            $datass['updated_at'] = $curntime;
            DB::table('joininfo')->insert($datass);
            //$getinsertid = DB::table('joinedleauges')->insertGetId($data);
           // $data['refercode'] = $datass['refercode'] = $refercode . '' . $getinsertid;
            // DB::table('joinedleauges')->where('id', $getinsertid)->update($data);
            //Insert In TotalJoined table $userid
            $totaljoined['totalJoinedContest'] = 1;
            $totaljoined['totalWon'] = 0;
            $totaljoined['matchkey'] = $matchkey;
            $totaljoined['userid'] = $userid;
            $totaljoined['totalJoinedTeams'] = 1;
            $totaljoinedcon = DB::table('totalJoinedStats')->where('userid', $userid)->where('matchkey', $matchkey)->first();
            if((!empty($totaljoinedcon)) && ($findchallenge->multi_entry == 1)){
            $getjoined = DB::table('leaugestransactions')->where('user_id', $userid)->where('matchkey', $matchkey)->where('challengeid', $challengeid)->first();
            if(empty($getjoined)){
                $newcontest = 1;
            }else{
                $newcontest = 0;
            }
            $totaljoined['totalJoinedContest'] = $totaljoinedcon->totalJoinedContest + $newcontest;
            $totaljoined['totalJoinedTeams'] = $totaljoinedcon->totalJoinedTeams + $totalteam1;
            DB::table('totalJoinedStats')->where('userid',$userid)->where('matchkey',$matchkey)->update($totaljoined);
            }

           else if(!empty($totaljoinedcon)){
            $totalJoinedContest = $totaljoinedcon->totalJoinedContest + 1;
            $totaljoined['totalJoinedContest'] = $totalJoinedContest;
            $totaljoined['totalJoinedTeams'] = $totaljoinedcon->totalJoinedTeams + $totalteam1;
            DB::table('totalJoinedStats')->where('userid',$userid)->where('matchkey',$matchkey)->update($totaljoined);
            }
            else{
                DB::table('totalJoinedStats')->insert($totaljoined);
            }

            $userprofile['totalsereis'] = $totalseriescon;
            $userprofile['totalmatches'] = $seriesconmatch;
            $totalcon = Userprofilestat::where('userid',$userid)->first();
            if($totalcon != null){
                $userprofile['totalcontest'] = $totalcon->totalcontest + 1;
                $userprofile['totalsereis'] = $totalcon->totalsereis + $totalseriescon;
                $userprofile['totalmatches'] = $totalcon->totalmatches + $seriesconmatch;
                Userprofilestat::where('userid',$userid)->update($userprofile);
            }else{
                Userprofilestat::create(['userid' => $userid, 'totalcontest' => 1, 'totalsereis'=>$totalseriescon, 'totalmatches' => $seriesconmatch]);
            }
            // $datass['joinid'] = $getinsertid;
            // DB::table('joininfo')->insert($datass);
            // //updatewallet table//
            // DB::table('userbalances')->where('user_id', $userid)->update($dataleft);
            // //Joined User Update start
            // $findchallenge->joinedusers = $updatedata['joinedusers'];
            // $findchallenge->save();
            // //Joined User Update end
            $findnowamount = DB::table('userbalances')->where('user_id', $userid)->first();
            //end deduct money section//
            //start entry in transaction table//
            $transactiondata['type'] = 'Joined A Contest';
            $transactiondata['amount'] = $findentryfee;
            $transactiondata['total_available_amt'] = $totbalan - $findentryfee;
            $transactiondata['transaction_by'] = 'wallet';
            $transactiondata['challengeid'] = $challengeid;
            $transactiondata['userid'] = $userid;
            $transactiondata['paymentstatus'] = 'confirmed';
            $transactiondata['bal_bonus_amt'] = $findnowamount->bonus;
            $transactiondata['bal_win_amt'] = $findnowamount->winning;
            $transactiondata['bal_fund_amt'] = $findnowamount->balance;
            $transactiondata['transaction_id'] = 'SI-' . $tranid;
            $transactiondata['created_at'] = date('Y-m-d H:i:s');
            DB::table('transactions')->insert($transactiondata);

            //entry in leauges transactions//
             $dataused['matchkey'] = $matchkey;
             $dataused['user_id'] = $userid;
             $dataused['challengeid'] = $challengeid;
             $dataused['joinid'] = $getinsertid;
             $curntime = Carbon::now();
             $dataused['created_at'] = $curntime;
             $dataused['updated_at'] = $curntime;
             DB::table('leaugestransactions')->insert($dataused);
        }
    }
    }
}

