<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use DB;
use App\Matchchallenges;
use Auth;
use App\JoinedLeauge;
use App\Jobs\Joinleagues;

class joinleaugeController extends Controller
{
    public function joinleauge(Request $request)
    {

        if ($request->isMethod('post')) {
            $joinbymul = '';
            $data['gblchlgid'] = '';
            $totalteam = ''; 
            $totaljoinedteams = '';
            $totaljoinedcon = '';
            $totaljoined = array();
            $getjoined = '';
            $findusablebalance = 0;
            $findentryfee = 0;
            date_default_timezone_set('Asia/Kolkata');
            $userid = $data['userid'] = $datass['userid'] = $request->user()->id;
            $matchkey = $data['matchkey'] = $datass['matchkey'] = $request->get('matchkey');
            $challengeid = $data['challengeid'] = $datass['challengeid'] = $request->get('challengeid');
            $findchallenge = DB::table('matchchallenges')->where('id', $challengeid)->where('matchkey', $matchkey)->first();
            $finduserbalance = DB::table('userbalances')
            ->where('user_id', $userid)
            ->lockForUpdate()
            ->first();
            if(!empty($finduserbalance)){
                $findusablebalance = $finduserbalance->balance + $finduserbalance->winning + $finduserbalance->commission;
            }
            if(!empty($findchallenge)){
                $findentryfee = $findchallenge->entryfee;
            }
            if ($findusablebalance < $findentryfee && $findchallenge->is_bonus != 1) {
                $Json[0]['message'] = 'insufficient balance';
                return  response()->json($Json);
            }
            if ($findchallenge->is_bonus == 1 && ($finduserbalance->bonus < $findentryfee && $findusablebalance < $findentryfee-$finduserbalance->bonus)) {
                $Json[0]['message'] = 'insufficient balance';
                return  response()->json($Json);
            }
            
            $listmatchestartdate = DB::table('listmatches')->where('matchkey', $matchkey)->first();
            $getcurrentdate = date('Y-m-d H:i:s');
            //$getcurrentdate = date('Y-m-d H:i:s', strtotime('-30 second', strtotime($getcurrentdate1)));
            if($listmatchestartdate != ''){
                if($listmatchestartdate->start_date != ''){
                    $sdate = $listmatchestartdate->start_date;
                }
                else{
                    $sdate = '';
                }
                if ($getcurrentdate > date('Y-m-d H:i:s', strtotime($sdate))) {
                    $Json[0]['message'] = 'match closed';
                    return  response()->json($Json);
                }
            }
            $explo = explode(',', $request->get('teamid'));
            //  echo"<pre>"; print_r($explo); die;
            $Json = array();

            $joinedSuccArr = array();
            $tLoop = 0;
            $errorInLoop=1;

            // return $explo;
            
            while($tLoop < count($explo)){

                $teamid = $data['teamid'] = $datass['teamid'] = $explo[$tLoop];
                // echo "$teamid"; die();
                $findchallenge = DB::table('matchchallenges')->where('id', $challengeid)->where('matchkey', $matchkey)->first();
                if (empty($findchallenge)) {
                    $Json[0]['message'] = 'invalid challenge';
                    return  response()->json($Json);
                }
                if ($findchallenge->status == 'closed') {
                    if(count($joinedSuccArr) > 0) {
                        $Json[0]['message'] = 'Contest joined';
                        $Json[0]['status'] = true;
                    }
                    else {
                        $Json[0]['message'] = 'leauge closed';
                    }
                    return  response()->json($Json);
                }

                $updatedata['joinedusers'] = $findchallenge->joinedusers + 1;
                if ($findchallenge->contest_type == 'Amount') {
                    if ($updatedata['joinedusers'] > $findchallenge->maximum_user) {
                        // $Json[0]['message'] = 'leauge closed';
                        if(count($joinedSuccArr) > 0) {
                            $Json[0]['message'] = 'Contest joined';
                            $Json[0]['status'] = true;
                        }
                        else {
                            $Json[0]['message'] = 'leauge closed';
                        }
                        return  response()->json($Json);
                    }
                }

                //find leauges already exist or not //
                $findexistornot = DB::table('joinedleauges')
                    ->where('userid', $userid)
                    ->where('challengeid', $challengeid)
                    ->where('matchkey', $matchkey)
                    ->select('teamid')
                    ->get();
                
                try {
                    $data =array(  
                        'userid' => $userid,
                        'matchkey' => $matchkey, 
                        'teamid' => $teamid,
                        'challengeid' => $challengeid,
                        'findchallenge' => $findchallenge,
                        'listmatchestartdate' => $listmatchestartdate,
                        'findexistornot' => $findexistornot
                    );

                    Joinleagues::dispatch($data); 
                    $Json[0]['message'] = 'Contest joined';
                    $Json[0]['status'] = true;
                    $tLoop++;
                    $errorInLoop=1;
                    $joinedSuccArr[] = $teamid;
                    
                } catch (\Exception $e) {
                    DB::rollBack();

                    $Json[0]['status'] = false;
                    if(strpos($e->getMessage(), ' 1062 Duplicate entry') > 0) {
                        $Json[0]['message'] = "League closed.";
                        if($errorInLoop < 3) {
                            $errorInLoop++;
                        }
                        else {
                            break;
                        }
                    }
                    else {
                        $Json[0]['message'] = $e->getMessage();
                        break;
                    }
                }
            }

            if(count($joinedSuccArr) > 1) {
                $Json[0]['message'] = 'Contest joined';
                $Json[0]['status'] = true;
            }
            return  response()->json($Json);
        }
    }
}
