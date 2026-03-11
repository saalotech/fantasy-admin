<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Database\Eloquent\Builder;
use App\ContestCategory;
use App\JoinedLeauge;;
use App\ListMatch;
use App\Matchchallenges;
use App\MatchPriceCard;
use App\Series;
use App\ResultPoint;
use App\JoinTeam;
use App\JoinInfo;
use App\MatchRun;
use App\FinalResult;
use Auth;
use Carbon\Carbon;
use DB;
use Config;
use Log;
use Validator;
use App\Transaction;
use App\State;
use App\User;
use Storage;

class MatchesController extends Controller
{

    public function statelist()
    {
        $stalst = array();
        $state = State::get();
        foreach($state as $statelist){
           $statename =  $statelist->name;
           $stalst[] = $statename;
        }
        return response()->json($stalst);
    }
    public function joinedmatches(Request $request)
    {
         $i = 0;
        $json = array();
            $variable1 = "joinedmatches";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
     $userid = $request->user()->id;
     $storage = Storage::disk('s3');
    $findmatches = DB::table('joinedleauges')
            ->join('listmatches as c', 'c.matchkey', '=', 'joinedleauges.matchkey')
            ->join('teams as a', 'a.id', '=', 'c.team1')
            ->join('teams as b', 'b.id', '=', 'c.team2')
            ->join('series', 'series.id', '=', 'c.series')
            ->select('c.matchkey','c.name','c.launch_status','c.final_status','series.name as series_name',
            'c.short_name','a.short_name as team1display','b.short_name as team2display','a.team as team1fullname',
            'b.team as team2fullname', 'a.logo as team1logo', 'b.logo as team2logo', 'c.start_date','c.status','c.final_status','c.launch_status','c.Is_ContestRefund')
            ->where('c.final_status', '!=', 'winnerdeclared')->where('c.final_status', '!=','IsCanceled')
            ->where('c.start_date', '>', now()->subDays(30)->endOfDay())
            ->where('joinedleauges.userid', $userid)
            ->groupBy('joinedleauges.matchkey')->orderBy('c.start_date','desc')->get();
    $i = 0;
    $json = array();
    if (isset($findmatches) && (count($findmatches)>0))
    {
        foreach ($findmatches as $match)
        {
                $json[$i]['matchkey'] = $match->matchkey;
                $json[$i]['team1display'] = $match->team1display;
                $json[$i]['team2display'] = $match->team2display;
                $json[$i]['team1fullname'] = $match->team1fullname;
                $json[$i]['team2fullname'] = $match->team2fullname;
                $json[$i]['start_date'] = date('Y-m-d H:i:s' , strtotime($match->start_date));
                $now2 = Carbon::now()->timezone('Asia/Kolkata');
                $time1 = strtotime($now2);
                $time2 = strtotime($match->start_date);
                $rmg = $time2 - $time1;
                if($rmg < 0){
                    $rmg =0;
                }
                $json[$i]['timeRmg'] = $rmg;
               // $json[$i]['start_date'] = date('Y-m-d H:i:s', strtotime($match->start_date));
                 $locktimes = date('Y-m-d H:i:s', strtotime($match->start_date));
                 if (date('Y-m-d H:i:s') >= $locktimes)
               // $locktimes = date('Y-m-d H:i:s', strtotime($match->start_date));
                //if ($match->Is_ContestRefund == 1)
                {
                    $json[$i]['status'] = 'closed';
                }
                else
                {
                    $json[$i]['status'] = 'opened';
                }
                $json[$i]['launch_status'] = $match->launch_status;
                $json[$i]['final_status'] = $match->final_status;
                $json[$i]['series_name'] = $match->series_name;
                if ($match->team1logo != "")
                {
                    $json[$i]['team1logo'] = $storage->url($match->team1logo);
                }
                else
                {
                    $json[$i]['team1logo'] = url('images/icon_6.png');
                }
                if ($match->team2logo != "")
                {
                    $json[$i]['team2logo'] = $storage->url($match->team2logo);
                }
                else
                {             
                    $json[$i]['team2logo'] = url('images/icon_6.png');
                }
                $json[$i]['available_status'] = 1;
            $datajoincontest = DB::table('totalJoinedStats')->where('matchkey', $match->matchkey)->where('userid', $userid)->first();
           if(!empty($datajoincontest)){
            $json[$i]['totalJoinedContest'] = $datajoincontest->totalJoinedContest;
            $json[$i]['totalJoinedTeams'] = $datajoincontest->totalJoinedTeams;
        }else{
            $json[$i]['totalJoinedContest'] = 0;
            $json[$i]['totalJoinedTeams'] = 0;
        }
        $i++;
            //}
        }
        $variable3 = Carbon::now();
    Log::info('API END Time:- '. $variable3);
        return response()->json($json);
    }
    else                 
    {
        $variable3 = Carbon::now();
    Log::info('API END Time:- '. $variable3);
        $Json[$i]['available_status'] = 0;
        $Json[$i]['Message'] = 'Data Not Found';
        return response()->json($Json);
    }

//}
//}
//} 
}
public function declaredmatches(Request $request)
{
    $variable1 = "declaredmatches";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
$userid = $request->user()->id;
  $storage = Storage::disk('s3');
//  $findmatches = JoinedLeauge::whereHas('listMatchesSeries', function ($query) {
//     $query->where('final_status', 'winnerdeclared');
// })->where('userid', $userid)->groupBy('matchkey')->limit(20)->get();
$findmatches = DB::table('joinedleauges')
            ->join('listmatches as c', 'c.matchkey', '=', 'joinedleauges.matchkey')
            ->join('teams as a', 'a.id', '=', 'c.team1')
            ->join('teams as b', 'b.id', '=', 'c.team2')
            ->join('series', 'series.id', '=', 'c.series')
            ->select('c.matchkey','c.name','c.launch_status','c.final_status','series.name as series_name',
            'c.short_name','a.short_name as team1display','b.short_name as team2display','a.team as team1fullname',
            'b.team as team2fullname', 'a.logo as team1logo', 'b.logo as team2logo', 'c.start_date','c.status','c.final_status','c.launch_status')
            ->where('c.final_status', 'winnerdeclared')
            ->where('c.start_date', '>', now()->subDays(30)->endOfDay())
            ->where('joinedleauges.userid', $userid)
            ->groupBy('joinedleauges.matchkey')->orderBy('c.start_date','desc')->limit(20)->get();
//  $findmatches = $findmatches->map(function ($item)
// {
//     // $item['name'] = $item
//     //     ->listMatchesSeries->name;
//     $item['matchkey'] = $item
//         ->listMatchesSeries->matchkey;
//     $item['launch_status'] = $item
//         ->listMatchesSeries->launch_status;
//     $item['final_status'] = $item
//         ->listMatchesSeries->final_status;
//     $item['series_name'] = $item
//         ->listMatchesSeries
//         ->seriesName->name;
//     // $item['short_name'] = $item
//     //     ->listMatchesSeries->short_name;
//     $item['team1display'] = $item
//         ->listMatchesSeries
//         ->teamA->short_name;
//     $item['team2display'] = $item
//         ->listMatchesSeries
//         ->teamB->short_name;
//         $item['team1fullname'] = $item->listMatchesSeries->teamA->team;
//         $item['team2fullname'] = $item->listMatchesSeries->teamB->team;
//     $item['team1logo'] = $item
//         ->listMatchesSeries
//         ->teamA->logo;
//     $item['team2logo'] = $item
//         ->listMatchesSeries
//         ->teamB->logo;
//      $item['start_date'] = $item
//          ->listMatchesSeries->start_date;
//     $item['status'] = $item
//         ->listMatchesSeries->status;
//     $item['final_status'] = $item
//         ->listMatchesSeries->final_status;
//     // $item['launch_status'] = $item
//     //     ->listMatchesSeries->launch_status;
//     //unset($item->listMatchesSeries);
//     return $item;
// })->sortBy('start_date');
$i = 0;
$json = array();
if (isset($findmatches) && count($findmatches) > 0)
{
    foreach ($findmatches as $match)
    {
        // dd($match);
        // if (isset($match->matchChallenge) && count($match
        //     ->matchChallenge
        //     ->toArray()) > 0)
        // {
            $json[$i]['matchkey'] = $match->matchkey;
            //$json[$i]['name'] = $match->name;
            //$json[$i]['short_name'] = $match->short_name;
            $json[$i]['team1display'] = $match->team1display;
            $json[$i]['team2display'] = $match->team2display;
            $json[$i]['team1fullname'] = $match->team1fullname;
            $json[$i]['team2fullname'] = $match->team2fullname;
            // $json[$i]['start_date'] = $match->start_date;
            $json[$i]['start_date'] = date('Y-m-d H:i:s', strtotime($match->start_date));
            $locktimes = date('Y-m-d H:i:s', strtotime($match->start_date));
            if (date('Y-m-d H:i:s') >= $locktimes)
            {
                $json[$i]['status'] = 'closed';
            }
            else
            {
                $json[$i]['status'] = 'opened';
            }
           // $json[$i]['launch_status'] = $match->launch_status;
            $json[$i]['final_status'] = $match->final_status;
            $json[$i]['series_name'] = $match->series_name;
            if ($match->team1logo != "")
            {
                $json[$i]['team1logo'] = $storage->url($match->team1logo);
            }
            else
            {
                $json[$i]['team1logo'] = url('images/icon_6.png');
            }
            if ($match->team2logo != "")
            {
                $json[$i]['team2logo'] = $storage->url($match->team2logo);
            }
            else
            {             
                $json[$i]['team2logo'] = url('images/icon_6.png');
            }
            $json[$i]['available_status'] = 1;
            $datajoincontest = DB::table('totalJoinedStats')->where('matchkey', $match->matchkey)->where('userid', $userid)->first();
            if(!empty($datajoincontest)){
            $json[$i]['totalJoinedContest'] = $datajoincontest->totalJoinedContest;
            $json[$i]['totalWon'] = $datajoincontest->totalWon;
            $json[$i]['totalJoinedTeams'] = $datajoincontest->totalJoinedTeams;
            }else{
                $json[$i]['totalJoinedContest'] = 0;
                $json[$i]['totalWon'] = 0;
                $json[$i]['totalJoinedTeams'] = 0;
            }
//             $datajoincontest = DB::table('joinedleauges')->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
//             ->where('joinedleauges.matchkey', $match->matchkey)->where('matchchallenges.status', '!=', 'canceled')
//             ->where('joinedleauges.userid', $userid)
//             ->groupBy('joinedleauges.challengeid')
//             ->get();   
//             $json[$i]['totalJoinedContest'] = count($datajoincontest->toarray());
//             $listmatchdetail = DB::table('listmatches')->where('matchkey', $match->matchkey)->select('final_status', 'status')
//         ->first();
//         if ($listmatchdetail->final_status == 'winnerdeclared')
//     {
//         $json[$i]['totalWon'] = DB::table('finalresults')
// ->where('matchkey', $match->matchkey)->where('userid', $userid)
// ->sum('finalresults.amount');
//     }
//     else
//     {   
//         $json[$i]['totalWon'] = 0;
//     }
//     $totalteam = JoinedLeauge::where('userid', $userid)->where('matchkey', $match->matchkey)->groupBy('teamid')->get();
//     $json[$i]['totalJoinedTeams'] = count($totalteam->toarray());
    $i++;
     //$collection = collect($json);
     //$sorted = $collection->sortByDesc('start_date');

     //$x=$sorted->values()->all();

        //}
    }
    $variable3 = Carbon::now();
    Log::info('API END Time:- '. $variable3);
    return response()->json($json);
}
else                 
{
    $variable3 = Carbon::now();
    Log::info('API END Time:- '. $variable3);
    $Json[$i]['available_status'] = 0;
    $Json[$i]['Message'] = 'Data Not Found';
    return response()->json($Json);
}

}

    public function myjoinedleauges(Request $request)
    {
        $variable1 = "myjoinedleauges";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $matchkey = $request->matchkey;
        $userid = auth()->user()->id;
            $findmatchstatus = DB::table('listmatches')->where('matchkey', $matchkey)->select('final_status')
                ->first();
            $findjoinedleauges = DB::table('joinedleauges')->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
                ->where('joinedleauges.matchkey', $matchkey)->where('matchchallenges.status', '!=', 'canceled')
                ->where('marathon', 0)
                ->where('joinedleauges.userid', $userid)->select('joinedleauges.teamid', 'joinedleauges.challengeid', 'joinedleauges.id as joinid', 'joinedleauges.refercode', 'matchchallenges.*')
                ->groupBy('joinedleauges.challengeid')
                ->orderBy('matchchallenges.entryfee', 'DESC')
                ->get();
             //echo'<pre>'; print_r($findjoinedleauges); die;
            if (!empty($findjoinedleauges) && count($findjoinedleauges)>0)
            {
                $i = 0;
                $fffff = 0;
                $Json = array();
                $challarr = $jointeamarr = $pricecardarr = [];
                foreach ($findjoinedleauges as $joined)
                {
                    $challarr[] = $joined->challengeid;
                }
                $respricecard = DB::table('matchpricecards')->whereIn('challenge_id', $challarr)->orderBY('min_position', 'ASC')
                    ->get();
                foreach ($respricecard as $joined)
                {
                    $pricecardarr[$joined->challenge_id][] = $joined;
                }
                $gggg = 0;
                foreach ($findjoinedleauges as $joined)
                {
                    $fffff = 0;
                    $resjoinedteams = DB::table('joinedleauges')->where('joinedleauges.challengeid', $joined->challengeid)
                        ->join('jointeam', 'jointeam.id', '=', 'joinedleauges.teamid')
                        ->orderBy('jointeam.points', 'DESC')
                        ->select('jointeam.teamnumber', 'jointeam.points', 'joinedleauges.userid', 'joinedleauges.teamid')
                        ->get();
                    $kj = 0;
                    $gthgh = 0;
                    $getcurrentrankarray = array();
                    $getcurrentrankarray1 = array();

                    if (!empty($resjoinedteams))
                    {
                        foreach ($resjoinedteams as $pleauges)
                        {
                            $getcurrentrankarray[$kj]['points'] = $pleauges->points;
                            $getcurrentrankarray[$kj]['userid'] = $pleauges->userid;
                            $getcurrentrankarray[$kj]['teamnumber'] = $pleauges->teamnumber;
                            $kj++;
                        }
                        foreach ($resjoinedteams as $pleauges1)
                        {
                            if ($pleauges1->userid == $userid)
                            {
                                $getcurrentrankarray1[$gthgh] = $pleauges1->teamid;
                                $gthgh++;
                            }
                        }
                        array_unique($getcurrentrankarray1);
                        $fffff = count($getcurrentrankarray1);

                    }
                    $gtcurranks = $this->multid_sort($getcurrentrankarray, 'points');
                    if (!empty($gtcurranks))
                    {
                        $getusercurrank = array();
                        $cur = 0;
                        $currsno = 0;
                        $plus = 0;
                        foreach ($gtcurranks as $curnk)
                        {
                            if (!in_array($curnk['points'], array_column($getusercurrank, 'points')))
                            { // search value in the array
                                $currsno++;
                                $currsno = $currsno + $plus;
                                $plus = 0;
                            }
                            else
                            {
                                $plus++;
                            }
                            $getusercurrank[$cur]['rank'] = $currsno;
                            $getusercurrank[$cur]['points'] = $curnk['points'];
                            $getusercurrank[$cur]['userid'] = $curnk['userid'];
                            $getusercurrank[$cur]['teamnumber'] = $curnk['teamnumber'];
                            $cur++;
                        }
                    }
                    $newuserarray = array();
                    if (!empty($getusercurrank))
                    {
                        foreach ($getusercurrank as $gtuser)
                        {
                            if ($gtuser['userid'] == $userid)
                            {
                                $newuserarray[] = $gtuser;
                            }
                        }
                    }
                    $newuserarray = $this->multid_sort($newuserarray, 'points');
                    if (!empty($newuserarray))
                    {
                        $Json[$i]['userrank'] = $newuserarray[0]['rank'];
                        $Json[$i]['userpoints'] = $newuserarray[0]['points'];
                        $Json[$i]['userteamnumber'] = $newuserarray[0]['teamnumber'];
                    }
                    $Json[$i]['name'] = ucwords('Win Rs. ' . $joined->win_amount);
                    $Json[$i]['teamid'] = $joined->teamid;
                    $Json[$i]['teamcount'] = $fffff;
                    $Json[$i]['refercode'] = $joined->refercode;
                    $Json[$i]['winamount'] = $joined->win_amount;
                    $Json[$i]['is_private'] = $joined->is_private;
                    $Json[$i]['is_bonus'] = $joined->is_bonus;
                    if ($joined->is_bonus == 1)
                    {
                        $Json[$i]['bonus_percentage'] = ($joined->bonus_type == 'Amount') ? '₹' . $joined->bonus_percentage : $joined->bonus_percentage . '%';
                    }
                    else
                    {
                        $Json[$i]['bonus_percentage'] = 0;
                    }
                    $Json[$i]['winning_percentage'] = $joined->winning_percentage;
                    $Json[$i]['contest_type'] = $joined->contest_type;
                    $Json[$i]['confirmed'] = $joined->confirmed_challenge;
                    $Json[$i]['multi_entry'] = $joined->multi_entry;
                    $Json[$i]['specialentry'] = $joined->se;
                    $Json[$i]['specialentrybonus'] = $joined->sebonus;
                    $Json[$i]['specialentryteam'] = $joined->seteam;
                    $Json[$i]['joinid'] = $joined->joinid;
                    $Json[$i]['joinedusers'] = $joined->joinedusers;
                    $Json[$i]['matchkey'] = $joined->matchkey;
                    $Json[$i]['challenge_id'] = $joined->challengeid;
                    $Json[$i]['entryfee'] = $joined->entryfee;
                    if ($joined->maximum_user > 0)
                    {
                        $joinper = ($joined->joinedusers / $joined->maximum_user) * 100;
                    }
                    else
                    {
                        $joinper = 100;
                    }
                    $Json[$i]['getjoinedpercentage'] = $joinper . '%';
                    $Json[$i]['maximum_user'] = $joined->maximum_user;
                    $findpricecards = (isset($pricecardarr[$joined->challengeid])) ? $pricecardarr[$joined->challengeid] : [];
                    if (!empty($findpricecards))
                    {
                        $j = 0;
                        $winners = 0;
                        foreach ($findpricecards as $prc)
                        {
                            $Json[$i]['price_card'][$j]['winners'] = $prc->winners;
                            $winners += $prc->winners;
                            if ($prc->type == 'per')
                            {
                                $Json[$i]['price_card'][$j]['price'] = $prc->price;
                            }
                            else
                            {
                                $Json[$i]['price_card'][$j]['price'] = $prc->price;
                            }
                            if ($prc->min_position + 1 != $prc->max_position)
                            {
                                $Json[$i]['price_card'][$j]['start_position'] = $prc->min_position + 1 . '-' . $prc->max_position;
                            }
                            else
                            {
                                $Json[$i]['price_card'][$j]['start_position'] = $prc->max_position;
                            }
                            $j++;
                        }
                        $Json[$i]['totalwinners'] = $winners;
                        $Json[$i]['pricecardstatus'] = 1;
                    }
                    else
                    {
                        $Json[$i]['totalwinners'] = 1;
                        $Json[$i]['pricecardstatus'] = 0;
                    }
                    $Json[$i]['status'] = 1;
                    $Json[$i]['matchstatus'] = $findmatchstatus->final_status;
                    $i++;
                }
            }
            else
            {
                $Json[0]['status'] = 0;
                $Json[0]['msg'] = 'No Data found.';
            }
            $variable3 = Carbon::now();
    Log::info('API END Time:- '. $variable3);
           // echo json_encode($Json);
            //die;
            return response()->json($Json);
    }
    public function createchallenge(Request $request)
    {
        $variable1 = "createchallenge";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
        if ($request->isMethod('post')) {
            $matchkey = $data['matchkey'] = $request->get('matchkey');
            $userid = $data['created_by'] = $request->get('user_id');
            $maximum_user = $data['maximum_user'] = $request->get('maximum_user');
            $win_amount = $data['win_amount'] = $request->get('win_amount');
            $entryfee = $data['entryfee'] = $request->get('entryfee');
            $name = $data['name'] = $request->get('name');
            $data['status'] = 'pending';
            $data['created_at'] = $variable2;
            $data['updated_at'] = $variable2;
            $is_private = $data['is_private'] = 1;
            $is_private = $data['multi_entry'] = $request->get('multi_entry');
            $Json = array();
            if ($maximum_user < 2) {
                $Json[0]['status'] = 0;
                $Json[0]['msg'] = 'Invalid contest details. You cannot create a contest with less then two members.';
                return response()->json($Json);
            }
            if ($entryfee <= 0) {
                $Json[0]['status'] = 0;
                $Json[0]['msg'] = 'Invalid contest details. You cannot create a contest with less then 0 entry fees.';
                return response()->json($Json);
            }                 
            /* insert into the contests*/
            $challengeid = DB::table('matchchallenges')->insertGetId($data);
            /* insert price cards */
            if (isset($_GET['pricecards'])) {   
                if ($_GET['pricecards'] != "") {
                    $explodesetwinners = explode(',', $_GET['pricecards']);
                    $min_position = 0;
                    $max_position = 1;
                    if (!empty($explodesetwinners)) {
                        foreach ($explodesetwinners as $setwinners) {
                            $prcecardata['min_position'] = $min_position;
                            $prcecardata['max_position'] = $max_position;
                            $prcecardata['winners'] = 1;
                            $prcecardata['matchkey'] = $_GET['matchkey'];
                            $prcecardata['price'] = $setwinners;
                            $prcecardata['total'] = $setwinners;
                            $prcecardata['challenge_id'] = $challengeid;
                            Db::table('matchpricecards')->insert($prcecardata);
                            $min_position = $min_position + 1;
                            $max_position = $max_position + 1;
                        }
                    }
                }
            }
            $Json[0]['status'] = 1;
            $Json[0]['message'] = true;
            $Json[0]['challengeid'] = $challengeid;
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);

        }
    }

    public function getallseries(Request $request)
    {
        $variable1 = "getallseries";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
        $currentdate = date('Y-m-d');
        $seriesfind = Series::where('series_status', 'opened')
            ->where('end_date', '>=', $currentdate)
            ->orderBy('end_date', 'DESC')
            ->get();
        $Json = array();
        $i = 0;
        if (!empty($seriesfind)) {
            foreach ($seriesfind as $series) {
                $Json[$i]['id'] = $series->id;
                $Json[$i]['name'] = $series->name;
                $Json[$i]['status'] = 1;
                $Json[$i]['startdate'] = date('d M Y', strtotime($series->start_date));
                $Json[$i]['starttime'] = date('H:i a', strtotime($series->start_date));
                $Json[$i]['enddate'] = date('d M Y', strtotime($series->end_date));
                $Json[$i]['endtime'] = date('H:i a', strtotime($series->end_date));
                $Json[$i]['startdatetime'] = date('Y-m-d H:i:s', strtotime($series->start_date));
                $Json[$i]['enddatetime'] = date('Y-m-d H:i:s', strtotime($series->end_date));
                $i++;
            }
        }
        $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }

    public function getMatchList(Request $request)
    {
        $variable1 = "getMatchList";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'series' => 'sometimes',
            'userId' => 'sometimes',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $id = $request->user()->id;
        $lastdays = Carbon::now()->timezone('Asia/Kolkata')->subDays(15)->format('Y-m-d H:i:s');

        $now = Carbon::now(); 
        
        $findmatches = ListMatch::whereHas(
            'seriesName', function($query){
                $query->where('series_status','opened');
            })
        ->with([
            'teamA','teamB', 'seriesName'
        ]);
        if (isset($id)) {
            $findmatches = $findmatches->with(['joinedTeams' => function($query) use($request){
                $query->where('userid', $request->user()->id);
            }]);
        }
        if (isset($request->series)) {
            $findmatches = $findmatches->where('series', $request->series);
        }
        $findmatches = $findmatches
        ->where('start_date', '>=', $lastdays)
        ->where('final_status', '!=', 'IsCanceled')
        ->where('final_status', '!=', 'IsAbandoned')
        ->where('disapper', '1')
        ->orderBY('order_no', 'ASC')->get();
      //  dd($findmatches);
        $Json = array();
        if (!empty($findmatches)) {
            $i = 0;
            $matchshow = 0; 
            foreach ($findmatches as $match) {
                $Json[$i]['id'] = $match->id;
                $Json[$i]['order_no'] = $match->order_no;// use
                $Json[$i]['name'] = $match->name; // use
                $Json[$i]['format'] = $match->format;
                $Json[$i]['contestmessage'] = $match->matchmessage; // use
                $Json[$i]['series'] = $match->seriesName->id;  // use
                $Json[$i]['seriesname'] = $match->seriesName->name;
                $Json[$i]['team1id'] = $match->teamA->id;
                $Json[$i]['team2id'] = $match->teamB->id;
                $Json[$i]['team1name'] = $match->teamA->short_name;// use
                $Json[$i]['team2name'] = $match->teamB->short_name;// use
                $Json[$i]['matchkey'] = $match->matchkey; // use
                $Json[$i]['winnerstatus'] = $match->final_status;// use
                if($match->second_inning == '0'){
                    $Json[$i]['playingstatus'] = $match->playingstatus;
                    }
                    if($match->second_inning == '1'){
                    $newmatch =   mb_substr($match->matchkey, 0, -2);
                    $plst = ListMatch::where('matchkey',$newmatch)->first();
                    if(!empty($plst)){
                        $Json[$i]['playingstatus'] = $plst->playingstatus;
                    }
                   }
                if ($match->teamA->logo != "") {
                    $Json[$i]['team1logo'] = url('uploads/teams/'. $match->teamA->logo);
                } else {
                    $Json[$i]['team1logo'] = url('images/icon_6.png');
                }
                if ($match->teamB->logo != "") {
                    $Json[$i]['team2logo'] = url('uploads/teams/' . $match->teamB->logo);
                } else {
                    $Json[$i]['team2logo'] = url('images/icon_6.png');
                }
                $Json[$i]['time_start'] =  Carbon::parse($match->start_date)->format('Y-m-d H:i:s');
                
                if ($now->gt(Carbon::parse($match->start_date))) {
                    $Json[$i]['matchopenstatus'] = 'closed';
                } else {
                    $Json[$i]['matchopenstatus'] = 'opened';
                }
                if ($matchshow == 1) {
                    $Json[$i]['matchindexing'] = $match->id;
                } else {
                    $Json[$i]['matchindexing'] = "";
                }
                $Json[$i]['locktime'] = Carbon::parse($match->start_date)->format('Y-m-d H:i:s');
                $Json[$i]['launch_status'] = $match->launch_status; // use
                $Json[$i]['timedifference'] = strtotime($Json[$i]['time_start']) - strtotime($now->format('Y-m-d H:i:s'));
                if (isset($match->joinedTeams) && $match->joinedTeams != null) {
                    $Json[$i]['createteamnumber'] = $match->joinedTeams->count() + 1;
                } else {
                    $Json[$i]['createteamnumber'] = $match->joinedTeams;
                }
                $Json[$i]['status'] = '1';
                $Json[$i]['second_inning'] = isset($match->second_inning)? $match->second_inning :0;
                $i++;
            }
        } else {
            $Json[0]['status'] = '0';
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json(['success'=>true, 'data'=> $Json]);
    }




    public function getOpenMatchList(Request $request)
    {
        $newmtk = '';
        $newmatch = '';
        $plst = '';
        $variable1 = "getOpenMatchList";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'series' => 'sometimes',
            'userId' => 'sometimes',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
       

        $lastdays = Carbon::now()->timezone('Asia/Kolkata')->subDays(15)->format('Y-m-d H:i:s');
         
        $now = Carbon::now();

        $now1 = Carbon::now()->timezone('Asia/Kolkata'); 
        $now = $now1->subSecond(60);
        $findmatches = ListMatch::whereHas(
            'seriesName', function($query){
                $query->where('series_status','opened');
            })
        ->with([
            'teamA','teamB', 'seriesName'
        ]);
        if (isset($id)) {
            $findmatches = $findmatches->with(['joinedTeams' => function($query) use($request){
                $query->where('userid', $request->user()->id);
            }]);
        }
        if (isset($request->series)) {
            $findmatches = $findmatches->where('series', $request->series);
        }
        $findmatches = $findmatches
        ->where('final_status', '!=', 'IsCanceled')
        ->where('final_status', '!=', 'IsAbandoned')
        ->where('start_date', '>=', $now)
        ->where('disapper', '1')
        ->orderBY('order_no', 'ASC')->get();
      
        $Json = array();
        if (!empty($findmatches)) {
            $i = 0;
            $matchshow = 0;
            $storage =  Storage::disk('s3');
            foreach ($findmatches as $match) {
                $Json[$i]['id'] = $match->id;
                $Json[$i]['order_no'] = $match->order_no;// use
                $Json[$i]['name'] = $match->name; // use
                $Json[$i]['format'] = $match->format;
                $Json[$i]['contestmessage'] = $match->matchmessage; // use
                $Json[$i]['series'] = $match->seriesName->id;  // use
                $Json[$i]['seriesname'] = $match->seriesName->name;
                $Json[$i]['team1id'] = $match->teamA->id;
                $Json[$i]['team2id'] = $match->teamB->id;
                $Json[$i]['team1name'] = $match->teamA->short_name;// use
                $Json[$i]['team2name'] = $match->teamB->short_name;// use
                $Json[$i]['team1fullname'] = $match->teamA->team;// use
                $Json[$i]['team2fullname'] = $match->teamB->team;// use
                $Json[$i]['matchkey'] = $match->matchkey; // use
                $Json[$i]['winnerstatus'] = $match->final_status;// use
                if($match->second_inning == '0'){
                $Json[$i]['playingstatus'] = $match->playingstatus;
                }
                if($match->second_inning == '1'){
                $newmatch =   mb_substr($match->matchkey, 0, -2);
                $plst = ListMatch::where('matchkey',$newmatch)->first();
                if(!empty($plst)){
                    $Json[$i]['playingstatus'] = $plst->playingstatus;
                }
               }
                $Json[$i]['matchopenstatus'] =  'opened';
                if ($match->teamA->logo != "") {
                    $Json[$i]['team1logo'] = 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com/'.$match->teamA->logo;
                } else {
                    $Json[$i]['team1logo'] = url('images/icon_6.png');
                }
                if ($match->teamB->logo != "") {
                    $Json[$i]['team2logo'] = 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com/'.$match->teamB->logo;
                } else {
                    $Json[$i]['team2logo'] = url('images/icon_6.png');
                }
                $Json[$i]['time_start'] =  Carbon::parse($match->start_date)->format('Y-m-d H:i:s');
                $now2 = Carbon::now()->timezone('Asia/Kolkata');
                $time1 = strtotime($now2);
                $time2 = strtotime($match->start_date);
                $rmg = $time2 - $time1;
                if($rmg < 0){
                    $rmg =0;
                }
                $Json[$i]['timeRmg'] = $rmg;
                $Json[$i]['currentTime'] = $now2->format('Y-m-d H:i:s');
                if ($matchshow == 1) {
                    $Json[$i]['matchindexing'] = $match->id;
                } else {
                    $Json[$i]['matchindexing'] = "";
                }
                $Json[$i]['locktime'] = Carbon::parse($match->start_date)->format('Y-m-d H:i:s');
                $Json[$i]['launch_status'] = $match->launch_status; // use
                $Json[$i]['timedifference'] = strtotime($Json[$i]['time_start']) - strtotime($now->format('Y-m-d H:i:s'));
                if (isset($match->joinedTeams) && $match->joinedTeams != null) {
                    $Json[$i]['createteamnumber'] = $match->joinedTeams->count() + 1;
                } else {
                    $Json[$i]['createteamnumber'] = $match->joinedTeams;
                }
                $Json[$i]['status'] = '1';
                
                $i++;
            }
        } else {
            $Json[0]['status'] = '0';
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json(['success'=>true, 'data'=> $Json]);
    }
    public function investment(Request $request)
    {
        $newmtk = '';
        $newmatch = '';
        $plst = '';
        $variable1 = "investment";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required',
        ]);
        

        $totalJoinChallenge = JoinedLeauge::
         select('matchchallenges.entryfee as entryfee','matchchallenges.id as id','matchchallenges.challenge_id as match_challengeid')
        ->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
        ->where('matchchallenges.matchkey', $request->matchkey)
        ->where('matchchallenges.status','!=', 'canceled')
        ->where('joinedleauges.userid', $userid)
        ->sum('entryfee');

        if(empty($totalJoinChallenge))
            $totalInvestment = 0;
        else
            $totalInvestment = $totalJoinChallenge; 

        $getMatchStatus = DB::table('listmatches')->select('id')->where('matchkey',$request->matchkey)->where('status','started')->where('final_status','pending')->first();

        if($getMatchStatus){
            $totalWinning = 0;
             $findjoinedleauges = DB::table('joinedleauges')->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
                ->where('joinedleauges.matchkey', $request->matchkey)->where('matchchallenges.status', '!=', 'canceled')
                ->where('marathon', 0)
                ->where('joinedleauges.userid', $userid)->select('joinedleauges.teamid', 'joinedleauges.challengeid', 'joinedleauges.id as joinid', 'joinedleauges.refercode', 'matchchallenges.*')
                // ->groupBy('joinedleauges.challengeid')
                ->orderBy('matchchallenges.entryfee', 'DESC')
                ->get();
                $json2 = [];
                // return $findjoinedleauges;
                foreach ($findjoinedleauges as $key => $value) {
                   $json2[$key]['teamid'] = $value->teamid;
                   $json2[$key]['entryfee'] = $value->entryfee;
                   $json2[$key]['challengeid'] = $value->challengeid;
                }
                $json3 = [];
                foreach ($json2 as $key => $value) {
                   $getPriceCard = MatchPriceCard::select('winners','price')->where('challenge_id',$value['challengeid'])->orderBy('price','desc')->get();
                   $json3[$key]['teamid'] = $value['teamid'];
                   $json3[$key]['entryfee'] = $value['entryfee'];
                   $json3[$key]['challengeid'] = $value['challengeid'];  
                   $json3[$key]['price_card'] = $getPriceCard;  
                   $json3[$key]['userRank'] =  $this->getRank($request->matchkey,$value['teamid'],$userid,$value['challengeid']);
                   if($json3[$key]['userRank'] <= count($getPriceCard) )
                    $json3[$key]['winning'] =  $getPriceCard[$json3[$key]['userRank']-1]->price;
                   else
                    $json3[$key]['winning'] = 0;  
                }
                // return $json3;
                foreach ($json3 as $key => $value) {
                    $totalWinning = $totalWinning + $value['winning'];
                }
        }else
        {
            $totalWinning = DB::table('finalresults')->where('userid',$userid)->where('matchkey', $request->matchkey)->sum('amount');


            if($totalWinning)
                $totalWinning = $totalWinning ;
            else
                $totalWinning = 0;
        }

        

        


      
        $Json['status'] = 1;
        $Json['investment'] = $totalInvestment;
        $Json['winnings'] = $totalWinning;
        $Json['profitlose'] = $totalWinning - $totalInvestment;
        return response()->json(['success'=>true, 'data'=> $Json]);
    }
    public function getRank($matchkey,$temaId,$userId,$challengeId)
    {
        $getJoinLeauge = DB::table('joinedleauges')->select('joinedleauges.userid as userid','jointeam.id as teamId','jointeam.points as points')->join('jointeam', 'joinedleauges.teamid', '=', 'jointeam.id')->where('joinedleauges.matchkey',$matchkey)->where('joinedleauges.challengeid',$challengeId)->orderBy('jointeam.points','desc')->get();
            foreach ($getJoinLeauge as $key => $value) {
                if($userId == $value->userid && $temaId == $value->teamId)
                {
                    $userPostion = $key+1;
                    
                }
            }
        return $userPostion;
    }
    
    public function popupBanner(Request $request)
    {
       
        $date= date('Y-m-d');
        $oldimage = DB::table('banner_notification')->where('where_to_show','home')->where('start_date', '>=', $date)
    ->where('end_date', '<=', $date)->first();
        if($oldimage)
        {
            $Json['status'] = 1;
            $Json['where_to_show'] = $oldimage->where_to_show;
            $Json['url'] = $oldimage->url;
        }else{
            $Json['status'] = 0;
            $Json['where_to_show'] = '';
            $Json['url'] = '';
        }
        return response()->json(['success'=>true, 'data'=> $Json]);
        

    }
    public function affilateEarning(Request $request)
    {
        $newmtk = '';
        $newmatch = '';
        $plst = '';
        $variable1 = "AffilateEarning";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        $Json['status'] = 1;
        $Json['earning'] = 0;
        return response()->json(['success'=>true, 'data'=> $Json]);

    }
//GetCurrentTime
public function currentTime(Request $request)
    {
        $variable1 = "currentTime";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $i = 0;
        $now1 = Carbon::now()->timezone('Asia/Kolkata')->format('Y-m-d H:i:s');
        $Json[$i]['currentTime'] = $now1;
        $Json[$i]['status'] = '1';
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json(['success'=>true, 'data'=> $Json]);
    }
    public function fantasyScorecards(Request $request)
    {
        $variable1 = "fantasyScorecards";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $player_key = '';
        $matchkey = $request->matchkey;
        $storage = Storage::disk('s3');
        $findPlayers = ResultPoint::where('matchkey', $matchkey)
            ->with(['players' => function($query){
                $query->select('*');
            }])
            ->with(['players.teams' => function($query){
                $query->select('id', 'team');
            }])
            ->with(['resultMatch' => function($query){
                $query->where('starting11', 1)->select('id', 'innings', 'batting', 'bowling', 'duck');
            }])
            ->orderBy('total', 'ASC')
            ->distinct('playerid')
            ->get();
            // print_r($findPlayers);
        foreach($findPlayers as $key => $findPlayer){
            if($findPlayer->resultMatch == null){
                $findPlayers->forget($key);
            }
        }
        $findPlayers = collect($findPlayers)->values();
       
        $findPlayers = $findPlayers->map(function($items) use($matchkey){
            $i = 0;
            $listMatches = ListMatch::where('matchkey', $matchkey)->select('title', 'short_name')->first();
            $items['listMatches'] = $listMatches;
            return $items;
        });
        $finduselectthisplayer = JoinTeam::where('matchkey', $matchkey)->select('players')->get();
        if(count($findPlayers) != 0){
            foreach($findPlayers as $key => $findPlayer){
                $countlenght = count($finduselectthisplayer);
                $allplayers = array();
                $countplayer = 0;
                if (!empty($finduselectthisplayer)) {
                    foreach ($finduselectthisplayer as $pp) {
                        $fplayers = array();
                        $fplayers = explode(',', $pp->players);
                        foreach ($fplayers as $fpl) {
                            $allplayers[] = $fpl;
                        }
                    }
                }
                if (!empty($allplayers)) {
                    foreach ($allplayers as $pl) {
                        if ($pl == $findPlayer->playerid) {
                            $countplayer++;
                        }
                    }
                }
                if ($countplayer > 0) {
                    $countper = round(($countplayer / $countlenght) * 100, 2);
                } else {
                    $countper = 0;
                }
                $Json[$key]['selectper'] = $countper . '%';
                $Json[$key]['playername'] = $findPlayer->players->player_name;

                if($findPlayer->players->image != ""){
                    $Json[$key]['playerimage']= url('uploads/players/' . $findPlayer->players->image);
                    }

                $player_key = $findPlayer->players->player_key;
                $playerimage = DB::table('playerdetails')->where('player_key', $player_key)->first();
                if($playerimage->image != ""){
                    $Json[$key]['playerimage']= $storage->url($playerimage->image);
                    } 
                    else{
                        $Json[$key]['playerimage'] = url('images/im.png') ;
                    }
                $Json[$key]['matchname'] = $findPlayer->listMatches->title;
                $Json[$key]['duck'] = $findPlayer->duck;
                $number = $findPlayer->resultMatch->innings;
                        $ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
                        if (($number % 100) >= 11 && ($number % 100) <= 13)
                            $abbreviation = $number . 'th';
                        else
                            $abbreviation = $number . $ends[$number % 10];
                $Json[$key]['innings'] = ucwords($findPlayer->players->teams->team) . ' ' . $abbreviation . ' inning';
                $Json[$key]['startingpoints'] = $findPlayer->startingpoints;
                $Json[$key]['runs'] = $findPlayer->runs;
                $Json[$key]['fours'] = $findPlayer->fours;
                $Json[$key]['sixes'] = $findPlayer->sixs;
                $Json[$key]['strike_rate'] = $findPlayer->strike_rate;
                $Json[$key]['century'] = $findPlayer->century;
                $Json[$key]['wickets'] = $findPlayer->wickets;
                $Json[$key]['maidens'] = $findPlayer->maidens;
                $Json[$key]['economy_rate'] = $findPlayer->economy_rate;
                $Json[$key]['catch'] = $findPlayer->catch;
                $Json[$key]['catchpoints'] = $findPlayer->catch;
                $Json[$key]['stumping'] = $findPlayer->stumping;
                $Json[$key]['bonus'] = $findPlayer->bonus;
                $Json[$key]['negative'] = $findPlayer->negative;
                $Json[$key]['total'] = $findPlayer->total;
                $Json[$key]['matchshortname'] = $findPlayer->listMatches->short_name;
                $Json[$key]['batting'] = $findPlayer->resultMatch->batting;
                $Json[$key]['bowling'] = $findPlayer->resultMatch->bowling;
                $Json[$key]['lbwBowled'] = $findPlayer->lbwBowled;
                $Json[$key]['thirty'] = $findPlayer->thirty;
                $Json[$key]['halfcentury'] = $findPlayer->halfcentury;
                $Json[$key]['thrower'] = $findPlayer->thrower;
                $Json[$key]['hitter'] = $findPlayer->hitter;
                $Json[$key]['status'] = 1;

            }

        }
        else{
            $Json[0]['status'] = '0';
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
        
    }

    public function getAllCategories(Request $request)
    {
        $variable1 = "getAllCategories";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $findallcats = ContestCategory::get();
        $Json = array();
        $i = 0;
        if (!empty($findallcats)) {
            foreach ($findallcats as $cats) {
                $Json[$i]['catname'] = $cats->name;
                $Json[$i]['status'] = 1;
                $Json[$i]['catid'] = $cats->id;
                $Json[$i]['sub_title'] = $cats->sub_title;
                $Json[$i]['order_no'] = $cats->order_no;
                $Json[$i]['order_by'] = $cats->order_by;
                $Json[$i]['image'] = url('public/images_contest_category/' . $cats->image);
                $i++;
            }
        } else {
            $Json[$i]['status'] = 0;
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json(['success'=>true, 'data'=> $Json]);
    }

    public function getAllContests(Request $request)
    {
        $variable1 = "getAllContests";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $matchkey = $request->matchkey;
        $user_id = $request->user()->id;
        $allchallenges = Matchchallenges::
        join('contest_categories','contest_categories.id','=','matchchallenges.contest_cat')->select('matchchallenges.*','contest_categories.id as catid','contest_categories.name as catname','contest_categories.order_no as order_no')
        ->with([
            'joinInfo' => function($query) use($user_id){
                $query->where('userid', $user_id);
            },'matchPriceCard'
        ])->where('grand','!=','1')->where('marathon','!=','1')->where('status','opened')->where('matchkey',$matchkey)->orderBy('contest_categories.order_no','ASC')->get();
        $Json=array();
        $i=0;

        if(isset($allchallenges) && count($allchallenges) > 0){
            foreach($allchallenges as $challenege){
                if($challenege->maximum_user >=0){
                    $Json[$i]['id'] = $challenege->id;
                    $Json[$i]['catid'] = $challenege->catid;
                    $Json[$i]['catname'] = $challenege->catname;
                    $Json[$i]['contest_type'] = $challenege->contest_type;
                    $Json[$i]['entryfee'] = $challenege->entryfee;
                    $Json[$i]['win_amount'] = $challenege->win_amount;
                    $Json[$i]['specialentry'] = $challenege->se;
                    $Json[$i]['specialentrybonus'] = $challenege->sebonus;
                    $Json[$i]['specialentryteam'] = $challenege->seteam;
                    $Json[$i]['winning_percentage'] = $challenege->winning_percentage;
                    if($challenege->contest_type=='Amount'){
                        $Json[$i]['maximum_user'] = $challenege->maximum_user;
                    }else{
                        $Json[$i]['maximum_user'] = 0;
                    }
                    $Json[$i]['matchkey'] = $challenege->matchkey;
                    $Json[$i]['status'] = 1;
                    $Json[$i]['joinedusers'] = $challenege->joinedusers;
                    $getjoinedpercentage= 0;
                    if($challenege->contest_type=='Amount'){
                        if($challenege->maximum_user>0){
                            $getjoinedpercentage = round(($challenege->joinedusers/$challenege->maximum_user)*100,2);
                        }else{
                            $getjoinedpercentage = 0;
                        }
                    }
                    if($challenege->contest_type=='Percentage'){
                        $getjoinedpercentage = 100;
                    }
                    $Json[$i]['getjoinedpercentage'] = $getjoinedpercentage.'%';
                    $Json[$i]['multi_entry'] = $challenege->multi_entry;
                    $Json[$i]['confirmed_challenge'] = $challenege->confirmed_challenge;
                    $Json[$i]['is_running'] = $challenege->is_running;
                    $Json[$i]['is_bonus'] = $challenege->is_bonus;
                    $Json[$i]['rejoin'] = $challenege->rejoin;
                    $Json[$i]['multiEntryTeamCount'] = $challenege->multi_team;
                    // $chlgid = $challenege->challenge_id;
                    //     $contestshow = DB::table('joinedleauges')
                    //     ->where('userid','=', $user_id)
                    //     ->where('gblchlgid','=', $chlgid)
                    //     ->where('matchkey', '=', $matchkey)
                    //     ->count();
                    //     if($contestshow > 0){   
                    //         $Json[$i]['thisjoined']  = 1;
                    //     }else{
                    //         $Json[$i]['thisjoined'] = 0;
                    //     }
                        $nwqchlgid = $challenege->id;
                        $chlgid = $challenege->id - 1;
                        $newchlgblid = $challenege->challenge_id;
                        $contestshow = 0;
                        $newcontestshow = 0;
                        $newcontestshow1 = 0;
                        $contestshow12 = 0;
                        $contestshow12 = DB::table('matchchallenges')->where('matchkey', $matchkey)->where('id', $chlgid)->count();
                        if($contestshow12 > 0){
                            $contestshow = 0;
                        }else{
                        $contestshow = DB::table('joinedleauges')->where('matchkey', $matchkey)->where('challengeid', $chlgid)->where('userid', $user_id)->count();
                        }
                        $newcontestshow = DB::table('joinedleauges')->where('matchkey', $matchkey)->where('challengeid', $nwqchlgid)->where('userid', $user_id)->count();
                        $newcontestshow1 = DB::table('joinedleauges')->where('matchkey', $matchkey)->where('challengeid', $newchlgblid)->where('userid', $user_id)->count();
                            if($contestshow > 0 || $newcontestshow > 0 || $newcontestshow1 > 0){
                            $Json[$i]['thisjoined']  = 1;
                        }else{
                            $Json[$i]['thisjoined'] = 0;
                        }
                    if($challenege->is_bonus == 1){
                        $Json[$i]['bonus_percentage'] = ($challenege->bonus_type == 'Amount') ? '₹'.$challenege->bonus_percentage : $challenege->bonus_percentage.'%';
                    }else{
                        $Json[$i]['bonus_percentage'] = 0;
                    }
                    $Json[$i]['multientry_limit'] = $challenege->multientry_limit;
                    $Json[$i]['isselected'] = false;
                    $Json[$i]['isselectedid'] = "";
                    $joinedleauges=$challenege->joinInfo;
                    if(isset($joinedleauges) && count($joinedleauges) > 0){
                        if($challenege->multi_entry==1 && count($joinedleauges) != $challenege->multi_team){
                            $Json[$i]['isselected'] = false;
                        }else{
                            $Json[$i]['isselected'] = true;
                        }
                    }else{
                        $Json[$i]['isselected'] = false;
                    }
                    // if(isset($joinedleauges)){
                    //     if($challenege->multi_entry==1 && count($joinedleauges) != $challenege->multi_team){
                    //         if($challenege->joinedusers==$challenege->maximum_user){
                    //             $Json[$i]['isselected'] = true;
                    //         }
                    //         else{
                    //             $Json[$i]['isselected'] = false;
                    //         }
                    //         $joinInfo = $challenege->joinInfo;
                    //        // $Json[$i]['refercode'] = $joinInfo->refercode;
                    //     }

                    //     else{
                    //         $Json[$i]['isselected'] = true;
                    //         //$Json[$i]['refercode'] = $joinInfo->refercode;
                    //     }
                    // }else{
                    //     $Json[$i]['isselected'] = false;
                    //     //$Json[$i]['refercode'] = "";
                    // }
                    $allpricecard = $challenege->matchPriceCard;
                    $j=0;
                    if(!empty($allpricecard)){
                        $winners=0;
                        foreach($allpricecard as $prc){
                            $Json[$i]['price_card'][$j]['id'] = $prc->id;
                            $Json[$i]['price_card'][$j]['winners'] = $prc->winners;
                            $winners+=$prc->winners;
                            $Json[$i]['price_card'][$j]['price'] = $prc->price;
                            if($prc->min_position+1!=$prc->max_position){
                                $Json[$i]['price_card'][$j]['start_position'] = $prc->min_position+1 .'-'. $prc->max_position;
                            }else{
                                $Json[$i]['price_card'][$j]['start_position'] = ''.$prc->max_position;
                            }
                            $Json[$i]['price_card'][$j]['total'] = $prc->total;
                            $Json[$i]['price_card'][$j]['description'] = $prc->description;
                            $j++;
                        }
                        $Json[$i]['totalwinners'] = $winners;
                    }else{
                        $Json[$i]['price_card'][$j]['id'] = 0;
                        $Json[$i]['price_card'][$j]['winners'] = $challenege->winning_percentage;
                        $Json[$i]['price_card'][$j]['price'] = $challenege->win_amount;
                        $Json[$i]['price_card'][$j]['start_position'] = $challenege->winning_percentage.'%';
                        $Json[$i]['price_card'][$j]['total'] = $challenege->win_amount;
                        $Json[$i]['totalwinners'] = 1;
                    }
                    $i++;
                }
                else{
                    $Json[$i]['status'] = 0;
                }
            }
        }else{
            $Json[$i]['status'] = 0;
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json(['success'=>true, 'data'=> $Json]);
    }

    public function leaugesdetails(Request $request){
        $variable1 = "leaugesdetails";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $geturl = $this->geturl();
        $challengeid =  $data['challengeid'] =  $request->challengeid;
        $userid = $user_id =  $data['userid'] = $request->user()->id;
        $challenege = DB::table('matchchallenges')->leftjoin('contest_categories','contest_categories.id','=','matchchallenges.contest_cat')->select('matchchallenges.*','contest_categories.id as catid','contest_categories.name as catname')->where('matchchallenges.id',$challengeid)->first();
        $Json = array();
        $i=0;

        if(!empty($challenege)){
            $Json[$i]['id'] = $challenege->id;
            $Json[$i]['catid'] = $challenege->catid;
            $Json[$i]['catname'] = $challenege->catname;
            $Json[$i]['contest_type'] = $challenege->contest_type;
            $Json[$i]['entryfee'] = $challenege->entryfee;
            $Json[$i]['win_amount'] = $challenege->win_amount;
            $Json[$i]['winning_percentage'] = $challenege->winning_percentage;
            $Json[$i]['maximum_user'] = $challenege->maximum_user;
            $Json[$i]['matchkey'] = $challenege->matchkey;
            $Json[$i]['status'] = 1;
            $Json[$i]['specialentry'] = $challenege->se;
            $Json[$i]['specialentrybonus'] = $challenege->sebonus;
            $Json[$i]['specialentryteam'] = $challenege->seteam;
            $Json[$i]['joinedusers'] = $challenege->joinedusers;
            $Json[$i]['multi_entry'] = $challenege->multi_entry;
            $Json[$i]['confirmed_challenge'] = $challenege->confirmed_challenge;
            $Json[$i]['is_running'] = $challenege->is_running;
            $Json[$i]['is_bonus'] = $challenege->is_bonus;
            $Json[$i]['multiEntryTeamCount'] = $challenege->multi_team;
            $getjoinedpercentage=0;
            if($challenege->contest_type=='Amount'){
                if($challenege->maximum_user>0){
                    $getjoinedpercentage = round(($challenege->joinedusers/$challenege->maximum_user)*100,2);
                }
            }else{
                if($challenege->maximum_user>0){
                    $getjoinedpercentage = 100;
                }
            }
            $Json[$i]['getjoinedpercentage'] = $getjoinedpercentage.'%';
            if($challenege->is_bonus == 1){
                $Json[$i]['bonus_percentage'] = ($challenege->bonus_type == 'Amount') ? '₹'.$challenege->bonus_percentage : $challenege->bonus_percentage.'%';
            }else{
                $Json[$i]['bonus_percentage'] = 0;
            }
            $Json[$i]['multientry_limit'] = $challenege->multientry_limit;
            $Json[$i]['isselected'] = false;
            $Json[$i]['isselectedid'] = "";
            $joinedleauges=DB::table('joininfo')->where('challengeid',$challenege->id)->where('joininfo.userid',$user_id)->join('jointeam','jointeam.id','=','joininfo.teamid')->orderBy('jointeam.teamnumber','ASC')->select('joininfo.joinid as jid','jointeam.teamnumber','joininfo.teamid','joininfo.refercode')->get();
            if((count($joinedleauges)>0) && (!empty($joinedleauges))){
                $Json[$i]['isuserjoin'] = 1;
                if($challenege->multi_entry==1 && count($joinedleauges) != $challenege->multi_team){
                    if($challenege->joinedusers==$challenege->maximum_user){
                        $Json[$i]['isselected'] = true;
                    }
                    else{
                        $Json[$i]['isselected'] = false;
                    }
                    $Json[$i]['refercode'] = $joinedleauges[0]->refercode;
                }
                else{
                    $Json[$i]['isselected'] = true;
                    $Json[$i]['refercode'] = $joinedleauges[0]->refercode;
                }
                /* to get the team names and team id with join teams */
                $jt=0;
                foreach($joinedleauges as $jleauge){
                    $Json[$i]['myjointeams'][$jt]['jid'] = $jleauge->jid;
                    $Json[$i]['myjointeams'][$jt]['teamnumber'] = $jleauge->teamnumber;
                    $Json[$i]['myjointeams'][$jt]['teamid'] = $jleauge->teamid;
                    $jt++;
                }
        }
        else{
                $Json[$i]['isselected'] = false;
                $Json[$i]['refercode'] = "";
                $Json[$i]['isuserjoin'] = 0;
                $Json[$i]['myjointeams'] = [];
        }
        // get all the price cards //
        $n =0;
        $m =0;
        $l =0;
        if($challenege->contest_type=='Percentage'){
            $Json[$m]['price_card'][$n]['winners'] = $challenege->winning_percentage;
            $Json[$m]['price_card'][$n]['price'] = $challenege->win_amount;
            $Json[$m]['price_card'][$n]['start_position'] = $challenege->winning_percentage.'%';
           
            }
        $query1 = DB::table('matchpricecards');
        $query1->where('matchkey',$challenege->matchkey)->where('challenge_id',$challenege->id);
        $allpricecard = $query1->orderBY('min_position','ASC')->get();
            $j=0;
            if(!empty($allpricecard)){
                $winners=0;
                foreach($allpricecard as $prc){
                    $Json[$i]['price_card'][$j]['id'] = $prc->id;
                    $Json[$i]['price_card'][$j]['winners'] = $prc->winners;
                    $winners+=$prc->winners;
                    $Json[$i]['price_card'][$j]['price'] = $prc->price;
                    if($prc->min_position+1!=$prc->max_position){
                        $Json[$i]['price_card'][$j]['start_position'] = $prc->min_position+1 .'-'. $prc->max_position;
                    }else{
                        $Json[$i]['price_card'][$j]['start_position'] = ''.$prc->max_position;
                    }
                    $Json[$i]['price_card'][$j]['total'] = $prc->total;
                    $Json[$i]['price_card'][$j]['description'] = $prc->description;
                    $j++;
                }
                $Json[$i]['totalwinners'] = $winners;
            }
            else{
                $Json[$i]['totalwinners'] = 1;
            }
            // get all the joinedteams //
            $j=0;$userno=0;
            $resjoinedteams =  DB::table('joininfo')->where('joininfo.challengeid',$challenege->id)->join('registerusers','registerusers.id','=','joininfo.userid')->join('jointeam','jointeam.id','=','joininfo.teamid')->select('registerusers.team','registerusers.image as image','registerusers.id as regid','jointeam.teamnumber','jointeam.id as teamid','joininfo.userid','joininfo.joinid as jid')->get();
            if(!empty($resjoinedteams)){
                foreach($resjoinedteams as $jointeams){
                    $Json[$i]['jointeams'][$j]['team'] = $jointeams->team;
                    $Json[$i]['jointeams'][$j]['teamnumber'] = $jointeams->teamnumber;
                    $Json[$i]['jointeams'][$j]['teamid'] = $jointeams->teamid;
                    $Json[$i]['jointeams'][$j]['jid'] = $jointeams->jid;
                    $Json[$i]['jointeams'][$j]['userid'] = $jointeams->regid;
                    if($jointeams->userid==$userid){
                        $userno++;
                        $Json[$i]['jointeams'][$j]['usernumber'] = $userno;
                    }else{
                        $Json[$i]['jointeams'][$j]['usernumber'] = 0;
                    }
                    if($jointeams->image=="" || $jointeams->image=='null'){
                        $Json[$i]['jointeams'][$j]['image'] = url('images/playe21.png');
                    }else{
                        $Json[$i]['jointeams'][$j]['image'] = url('uploads/players/'. $jointeams->image);
                    }
                    $j++;
                }
                if(!empty($Json[$i]['jointeams'])){
                    $Json[$i]['jointeams'] = $this->multid_sort($Json[$i]['jointeams'], 'usernumber');
                }
            }
            $i++;


        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }

    // live scores of a match //

    public function livescores(Request $request)
    { 
        $variable1 = "livescores";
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
        $geturl = $this->geturl();
        $userid = $request->user()->id;
        $matchkey = $request->matchkey;
        $totalpoints = 0;
        // Log::info('matchkey'.$request->get('matchkey'));
        $challengeid = $request->challengeid;
        $Json = array();
        $i = 0;
        /* find the match details */
        $listmatchdetail = DB::table('listmatches')->where('matchkey', $matchkey)->select('final_status', 'status')
            ->first();
        $findmatchchallenge = DB::table('matchchallenges')->where('id', $challengeid)
            ->first();
        if ($listmatchdetail->final_status == 'winnerdeclared')
        {
            $key = 'joinedteam_' . $matchkey . '_' . $userid . '_' . $challengeid;
            $resjoinedteams = DB::table('joinedleauges')->where('joinedleauges.challengeid', $challengeid)->join('registerusers', 'registerusers.id', '=', 'joinedleauges.userid')
                ->join('jointeam', 'jointeam.id', '=', 'joinedleauges.teamid')->leftJoin('finalresults', function ($join)
            {
                $join->on('finalresults.joinedid', '=', 'joinedleauges.id');
            })
                ->orderBy('jointeam.points', 'DESC')
                ->select('joinedleauges.challengeid', 'registerusers.team', 'registerusers.email', 'registerusers.image', 'jointeam.teamnumber', 'jointeam.points', 'jointeam.lastpoints', 'joinedleauges.id as jid', 'joinedleauges.userid', 'joinedleauges.teamid', 'joinedleauges.refercode', 'finalresults.amount')
                ->get();
        }
        else
        {
            $resjoinedteams = DB::table('joinedleauges')->where('joinedleauges.challengeid', $challengeid)->join('registerusers', 'registerusers.id', '=', 'joinedleauges.userid')
                ->join('jointeam', 'jointeam.id', '=', 'joinedleauges.teamid')
                ->orderBy('jointeam.points', 'DESC')
                ->select(DB::raw('SQL_CACHE  joinedleauges.challengeid') , 'registerusers.team', 'registerusers.image', 'registerusers.email', 'jointeam.teamnumber', 'jointeam.points', 'jointeam.lastpoints', 'joinedleauges.id as jid', 'joinedleauges.userid', 'joinedleauges.teamid')
                ->get();
        }
        
        $gtlastranks = array();
        $getcurrentrankarray = array();
        $ss = 0;
        if (!empty($resjoinedteams))
        {
            foreach ($resjoinedteams as $pleauges)
            {
                $gtlastranks[$ss]['lastpoints'] = $pleauges->lastpoints;
                $gtlastranks[$ss]['userid'] = $pleauges->userid;
                $gtlastranks[$ss]['userjoinid'] = $pleauges->jid;
                $getcurrentrankarray[$ss]['points'] = $pleauges->points;
                $getcurrentrankarray[$ss]['userid'] = $pleauges->userid;
                $getcurrentrankarray[$ss]['userjoinid'] = $pleauges->jid;
                $ss++;
            }
        }
        $gtlastranks = $this->multid_sort($gtlastranks, 'lastpoints');
        if (!empty($gtlastranks))
        {
            $getuserlastrank = array();
            $lr = 0;
            $lrsno = 0;
            $uplus = 0;
            foreach ($gtlastranks as $lrnk)
            {
                if (in_array($lrnk['lastpoints'], array_column($getuserlastrank, 'points')))
                { // search value in the array
                    $lrsno++;
                    $lrsno = $lrsno + $uplus;
                    $uplus = 0;
                }
                else
                {
                    $lrsno++;
                }
                $getuserlastrank[$lr]['rank'] = $lrsno;
                $getuserlastrank[$lr]['points'] = $lrnk['lastpoints'];
                $getuserlastrank[$lr]['userid'] = $lrnk['userid'];
                $getuserlastrank[$lr]['userjoinid'] = $lrnk['userjoinid'];
                $lr++;

            }
        }
        //get current ranks//
        $gtcurranks = $this->multid_sort($getcurrentrankarray, 'points');
        if (!empty($gtcurranks))
        {
            $getusercurrank = array();
            $cur = 0;
            $currsno = 0;
            $plus = 0;
            foreach ($gtcurranks as $curnk)
            {
                if (!in_array($curnk['points'], array_column($getusercurrank, 'points')))
                { // search value in the array
                    $currsno++;
                    $currsno = $currsno + $plus;
                    $plus = 0;
                }
                else
                {
                    $plus++;
                }
                $getusercurrank[$cur]['rank'] = $currsno;
                $getusercurrank[$cur]['points'] = $curnk['points'];
                $getusercurrank[$cur]['userid'] = $curnk['userid'];
                $getusercurrank[$cur]['userjoinid'] = $curnk['userjoinid'];
                $cur++;
            }
        }
        if (!empty($resjoinedteams))
        {
            $k = 0;
            $userrank = 1;
            $userslistsno = - 1;
            $userrankarray = array();
            $pdfname = "";
            foreach ($resjoinedteams as $jointeam)
            {
                if ($jointeam->team != "")
                {
                    $Json[$i]['jointeams'][$k]['teamname'] = $jointeam->team;
                }
                else
                {
                    $Json[$i]['jointeams'][$k]['teamname'] = $jointeam->email;
                }
                $Json[$i]['jointeams'][$k]['teamid'] = $jointeam->teamid;
                $Json[$i]['jointeams'][$k]['teamnumber'] = $jointeam->teamnumber;
                if ($jointeam->image == "" || $jointeam->image == 'null')
                {
                    $Json[$i]['jointeams'][$k]['image'] = url('images/im.png');
                }
                else
                {
                    $Json[$i]['jointeams'][$k]['image'] = url('uploads/players/' . $jointeam->image);
                }
                if ($jointeam->userid == $userid)
                {
                    $Json[$i]['team_number_get'] = $jointeam->teamnumber;
                }
                $Json[$i]['jointeams'][$k]['points'] = $jointeam->points;
                $getuserindexinglast = $this->searchByValue($getuserlastrank, 'userjoinid', $jointeam->jid);
                $getlastrank = $getuserlastrank[$getuserindexinglast]['rank'];
                $getuserindexingcurent = $this->searchByValue($getusercurrank, 'userjoinid', $jointeam->jid);
                $getcurrentrank = $getusercurrank[$getuserindexingcurent]['rank'];
                $Json[$i]['jointeams'][$k]['getcurrentrank'] = $getcurrentrank;
                if ($getlastrank < $getcurrentrank)
                {
                    $Json[$i]['jointeams'][$k]['arrowname'] = 'down-arrow';
                }
                else if ($getlastrank == $getcurrentrank)
                {
                    $Json[$i]['jointeams'][$k]['arrowname'] = 'equal-arrow';
                }
                else if ($getlastrank > $getcurrentrank)
                {
                    $Json[$i]['jointeams'][$k]['arrowname'] = 'up-arrow';
                }
                $Json[$i]['jointeams'][$k]['userjoinid'] = $jointeam->jid;
                $Json[$i]['jointeams'][$k]['userid'] = $jointeam->userid;
                if ($jointeam->userid == $userid)
                {
                    $Json[$i]['jointeams'][$k]['is_show'] = true;
                    $Json[$i]['jointeams'][$k]['userno'] = $userslistsno;
                    if ($findmatchchallenge->pdf_created == 1)
                    {
                        $pdfname = Config::get('constants.PROJECT_URL') . '/pdffolders/join-challenges-' . $findmatchchallenge->id . '.pdf';
                    }
                    $userrankarray[] = $getcurrentrank;
                }
                else
                {
                    $Json[$i]['jointeams'][$k]['is_show'] = false;
                    $Json[$i]['jointeams'][$k]['userno'] = 0;
                }
                if (isset($jointeam->amount))
                {
                    if ($jointeam->amount != "" && $jointeam->amount != null)
                    {
                        $Json[$i]['jointeams'][$k]['winingamount'] = $jointeam->amount;
                    }
                    else
                    {
                        $Json[$i]['jointeams'][$k]['winingamount'] = "";
                    }
                }
                else
                {
                    $Json[$i]['jointeams'][$k]['winingamount'] = "";
                }
                $k++;
            }
            array_multisort(array_column($Json[$i]['jointeams'], 'userno') , SORT_ASC, array_column($Json[$i]['jointeams'], 'points') , SORT_DESC, $Json[$i]['jointeams']);
        }
        if (!empty($userrankarray))
        {
            $userrank = min($userrankarray);
        }
        $Json[$i]['userrank'] = $userrank;
        $Json[$i]['pdfname'] = $pdfname;
        $Json[$i]['status'] = 1;
        $i++;
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        // echo json_encode($Json);
        // die;
        return  response()->json($Json);
    }


       public function joinleauge(Request $request)
    {
        $variable1 = "joinleauge";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        if ($request->isMethod('post')) {
            $joinbymul = '';
            date_default_timezone_set('Asia/Kolkata');
            $userid = $data['userid'] = $datass['userid'] = $request->get('user_id');

            DB::beginTransaction();
            $matchkey = $data['matchkey'] = $datass['matchkey'] = $request->get('matchkey');


            $listmatchestartdate = DB::table('listmatches')->where('matchkey', $matchkey)->first();
            $getcurrentdate1 = date('Y-m-d H:i:s');
            $getcurrentdate = date('Y-m-d H:i:s', strtotime('-30 second', strtotime($getcurrentdate1)));
            if ($getcurrentdate > date('Y-m-d H:i:s', strtotime($listmatchestartdate->start_date))) {
                $Json[0]['message'] = 'match closed';
                return response()->json($Json);
            }
            $challengeid = $data['challengeid'] = $datass['challengeid'] = $request->get('challengeid');
            $explo = explode(',', $request->get('teamid'));
            //  echo"<pre>"; print_r($explo); die;
            $Json = array();
            foreach ($explo as $tid) {
                $teamid = $data['teamid'] = $datass['teamid'] = $tid;
                $findjoinedleauges = DB::table('joinedleauges')->where('teamid', $teamid)->where('challengeid', $challengeid)->where('matchkey', $matchkey)->where('userid', $userid)->first();

                //Generate random code//
                $refercode = $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                $refercode = '';
                $max = strlen($characters) - 1;
                for ($i = 0; $i < 4; $i++) {
                    $refercode .= $characters[mt_rand(0, $max)];
                }
                $data['refercode'] = 'SI-' . $refercode . '-' . time();
                //Check if match is closed or not//
                //  $findchallenge = DB::table('matchchallenges')->where('id',$challengeid)->where('matchkey',$matchkey)->first();
                $findchallenge = Matchchallenges::where('id', $challengeid)->where('matchkey', $matchkey)->first();
                if (empty($findchallenge)) {
                    $Json[0]['message'] = 'invalid challenge';
                    return response()->json($Json);
                }
                if ($findchallenge->status == 'closed') {
                    $Json[0]['message'] = 'leauge closed';
                    return response()->json($Json);
                }
                //find if user from  Telangana or Orissa or Assam//
                if ($findchallenge->win_amount > 0) {
                    $getuserinfo = DB::table('registerusers')->where('id', $userid)->select('state')->first();
                    if ($getuserinfo->state == 'Telangana' || $getuserinfo->state == 'Orissa' || $getuserinfo->state == 'Assam') {
                        $Json[0]['message'] = 'ineligible';
                        return response()->json($Json);
                    }
                }
                //find leauges already exist or not //
                $findexistornot = DB::table('joinedleauges')->where('userid', $userid)->where('challengeid', $challengeid)->where('matchkey', $matchkey)->select('teamid')->get();
                if ($findexistornot->isNotEmpty()) {
                    if ($findchallenge->multi_entry == 0) {
                        $Json[0]['message'] = 'already joined';
                        return response()->json($Json);
                    } else {
                        foreach ($findexistornot as $ff) {
                            if ($ff->teamid == $teamid) {
                                $Json[0]['message'] = 'team already joined';
                                return response()->json($Json);
                            }
                        }
                        /* check if there is any multi entry limit */
                        if ($findchallenge->multi_entry == 1) {
                            $userteamscount = count($findexistornot);

                            if ($userteamscount >= 10) {
                                $Json[0]['message'] = 'You cannot join with more teams now.';
                                return response()->json($Json);
                            }
                        }

                    }
                }
                try {
                    //check for leauge closed or not //
                    $dataused = array();
                    $dataleft = array();
                    $updatedata['joinedusers'] = $findchallenge->joinedusers + 1;
                    if ($findchallenge->contest_type == 'Amount') {
                        if ($updatedata['joinedusers'] > $findchallenge->maximum_user) {
                            $Json[0]['message'] = 'leauge closed';
                            return response()->json($Json);
                        }
                    }
                    //start deduct money code for join leauge//
                    $finduserbalance = DB::table('userbalances')->where('user_id', $userid)->lockForUpdate()->first();
                    if (!empty($finduserbalance)) {
                        $totalbonus = 0;
                        $findentryfee = $findchallenge->entryfee;
                        /* find the current balance of users*/
                        $dataleft['bonus'] = $findbonusforuser = $finduserbalance->bonus;
                        $dataleft['winning'] = $finduserbalance->winning;
                        $dataleft['balance'] = $finduserbalance->balance;
                        $totalbonus = 0;
                        $finduserbonus = 0;
                        if ($findchallenge->is_bonus == 1) {
                            $totalbonus = $finduserbonus = $finduserbalance->bonus;
                        }
                        $usedbonus = 0;
                        $canusedbonus = 0;
                        $totalwining = $canusedwining = $finduserbalance->winning;
                        $totalbalance = $canusedbalance = $finduserbalance->balance;
                        $totbalan = $finduserbalance->bonus + $finduserbalance->winning + $finduserbalance->balance;
                        $findusablebalance = $finduserbalance->balance + $finduserbalance->winning;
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
                                    if ($findusablebalance < $findentryfee) {
                                        $Json[0]['message'] = 'insufficient balance';
                                        return response()->json($Json);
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
                                            return response()->json($Json);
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
                                    return response()->json($Json);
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
                                return response()->json($Json);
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
                            return response()->json($Json);
                        }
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

                        // find transaction id//
                        $tranid = 'SI-' . $teamid . '-' . time();
                        // to enter in joined leauges table//
                        $data['transaction_id'] = $datass['transaction_id'] = 'JL-' . $tranid . '-' . $userid;
                        //insert leauge entry//
                        $data['series'] = $datass['series'] = $listmatchestartdate->series;
                        $getinsertid = DB::table('joinedleauges')->insertGetId($data);
                        $data['refercode'] = $datass['refercode'] = $refercode . '' . $getinsertid;
                        DB::table('joinedleauges')->where('id', $getinsertid)->update($data);
                        $datass['joinid'] = $getinsertid;
                        DB::table('joininfo')->insert($datass);
                        //entry in leauges transactions//
                        $dataused['matchkey'] = $matchkey;
                        $dataused['user_id'] = $userid;
                        $dataused['challengeid'] = $challengeid;
                        $dataused['joinid'] = $getinsertid;
                        DB::table('leaugestransactions')->insert($dataused);
                        //updatewallet table//
                        DB::table('userbalances')->where('user_id', $userid)->update($dataleft);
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
                        $transactiondata['transaction_id'] = 'JL-' . $tranid . '-' . $userid;
                        DB::table('transactions')->insert($transactiondata);
                    }
                    if ($findchallenge->contest_type == 'Amount') {
                        if ($updatedata['joinedusers'] == $findchallenge->maximum_user) {
                            //close challenge//
                            $updatedata['status'] = 'closed';
                            if ($findchallenge->is_running == 1) {
                                //new duplicate challenge//
                                $newentry = json_decode(json_encode($findchallenge), true);
                                unset($newentry['id']);
                                unset($newentry['joinedusers']);
                                $getcid = DB::table('matchchallenges')->insertGetId($newentry);
                                $findpricecards = DB::table('matchpricecards')->where('challenge_id', $findchallenge->id)->get();
                                if (!empty($findpricecards)) {
                                    foreach ($findpricecards as $pricec) {
                                        $pdata = array();
                                        $pdata = json_decode(json_encode($pricec), true);
                                        unset($pdata['id']);
                                        $pdata['challenge_id'] = $getcid;
                                        DB::table('matchpricecards');
                                        DB::table('matchpricecards')->insert($pdata);
                                    }
                                }
                            }
                        } else {
                            $updatedata['status'] = 'opened';
                            $updatedata['matchkey'] = $findchallenge->matchkey;
                        }
                    } else {
                        $updatedata['status'] = 'opened';
                    }
                    $findchallenge->status = $updatedata['status'];
                    $findchallenge->joinedusers = $updatedata['joinedusers'];
                    if ($findchallenge->save()) {

                        //  DB::table('matchchallenges')->where('id',$challengeid)->update($updatedata);
                        DB::commit();
                        $Json[0]['message'] = 'Contest joined';
                        $Json[0]['status'] = true;
                        $Json[0]['grand'] = $findchallenge->grand;
                        $Json[0]['joinedusers'] = $updatedata['joinedusers'];
                        if ($findchallenge->contest_type == 'Amount') {
                            if ($findchallenge->maximum_user > 0) {
                                $joinper = ($updatedata['joinedusers'] / $findchallenge->maximum_user) * 100;
                            } else {
                                $joinper = 0;
                            }
                        } else {
                            $joinper = 100;
                        }
                        $Json[0]['getjoinedpercentage'] = $joinper . '%';
                        if ($findchallenge->is_private != "" || $findchallenge->is_private != 0) {
                            $Json[0]['is_private'] = true;
                        } else {
                            $Json[0]['is_private'] = false;
                        }
                        if ($findchallenge->multi_entry != "" || $findchallenge->multi_entry != 0) {
                            $Json[0]['multi_entry'] = true;
                        } else {
                            $Json[0]['multi_entry'] = false;
                        }
                        $Json[0]['refercode'] = $data['refercode'];
                    } else {
                        DB::rollBack();
                    }
                } catch (\Exception $e) {
                    DB::rollBack();
                    echo $e->getMessage();
                    die;
                }
            }
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);
        }
    }

    public function joinbycode(Request $request)
    {
        $variable1 = "joinbycode";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
        $this->accessrules();
        if ($request->isMethod('post')) {
            $invitecode = $request->get('getcode');
            $matchkey = $request->get('matchkey');
            $userid = $request->get('user_id');
            $findchallenge = DB::table('joininfo')->join('matchchallenges', 'matchchallenges.id', '=', 'joininfo.challengeid')->where('joininfo.matchkey', $matchkey)->where('joinedleauges.refercode', $invitecode)->select('matchchallenges.status', 'matchchallenges.entryfee', 'matchchallenges.marathon', 'matchchallenges.series_id', 'joininfo.*')->first();
            if (!empty($findchallenge)) {
                if ($findchallenge->marathon == 1) {
                    $joinedchll = DB::table('joininfo')->join('matchchallenges', 'matchchallenges.id', '=', 'joininfo.challengeid')->where('matchchallenges.marathon', 1)->where('matchchallenges.series_id', $findchallenge->series_id)->where('userid', $userid)->select('joininfo.joinid as id')->first();
                    if (!empty($joinedchll)) {
                        $Json[0]['message'] = 'already used';
                        $Json[0]['marathon'] = 1;
                    } else {
                        if ($findchallenge->status == 'closed') {
                            $Json[0]['message'] = 'Challenge closed';
                            $Json[0]['challengeid'] = "";
                            $Json[0]['entryfee'] = "";
                            $Json[0]['marathon'] = 1;
                        } else {
                            $Json[0]['message'] = 'Challenge opened';
                            $Json[0]['challengeid'] = $findchallenge->challengeid;
                            $Json[0]['entryfee'] = $findchallenge->entryfee;
                            $Json[0]['marathon'] = 1;
                        }
                    }
                } else {
                    $joinedchll = DB::table('joininfo')->where('challengeid', $findchallenge->challengeid)->where('userid', $userid)->select('joinid')->first();
                    if (!empty($joinedchll)) {
                        $Json[0]['message'] = 'already used';
                        $Json[0]['marathon'] = 0;
                    } else {
                        if ($findchallenge->status == 'closed') {
                            $Json[0]['message'] = 'Challenge closed';
                            $Json[0]['challengeid'] = 0;
                            $Json[0]['entryfee'] = 0;
                            $Json[0]['marathon'] = 0;
                        } else {
                            $Json[0]['message'] = 'Challenge opened';
                            $Json[0]['challengeid'] = $findchallenge->challengeid;
                            $Json[0]['entryfee'] = $findchallenge->entryfee;
                            $Json[0]['marathon'] = 0;
                        }
                    }
                }
            } else {
                $Json[0]['message'] = 'invalid code';
            }
            $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
            return response()->json($Json);
        }
    }

    public function getlivescores(Request $request)
    {
        $variable1 = "getlivescores";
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
        $user_id = $request->user()->id;
        $matchkey = $request->matchkey;
        
        $matchRuns = MatchRun::where('matchkey', $matchkey)->first();

        
        $matchRuns = MatchRun::where('matchkey', $matchkey)->first();
        // return $matchRuns;

        if (!empty($matchRuns)) {
            $textover1 = 0;
            $textover2 = 0;
            $textrun1 = 0;
            $textrun2 = 0;
            $textwicket1 = 0;
            $textwicket2 = 0;
            $over1 = explode(',', $matchRuns->overs1);
            $over2 = explode(',', $matchRuns->overs2);
            $wicket1 = explode(',', $matchRuns->wickets1);
            $wicket2 = explode(',', $matchRuns->wickets2);
            $runs1 = explode(',', $matchRuns->runs1);
            $runs2 = explode(',', $matchRuns->runs2);

            if (!empty($over1[1])) {
                $textover1 = $over1[1];
            }
            if (!empty($over2[1])) {
                $textover2 = $over2[1];
            }
            if (!empty($runs1[1])) {
                $textrun1 = $runs1[1];
            }
            if (!empty($runs2[1])) {
                $textrun2 = $runs2[1];
            }
            if (!empty($wicket1[1])) {
                $textwicket1 = $wicket1[1];
            }
            if (!empty($wicket2[1])) {
                $textwicket2 = $wicket2[1];
            }

            $Json['Team1'] = $matchRuns->teams1;
            $Json['Team2'] = $matchRuns->teams2;
            $Json['Team1_Totalovers'] = $over1[0];
            $Json['Team1_Totalovers1'] = $textover1;
            $Json['Team1_Totalruns'] = $runs1[0];
            $Json['Team1_Totalruns1'] = $textrun1;
            $Json['Team1_Totalwickets'] = $wicket1[0];
            $Json['Team1_Totalwickets1'] = $textwicket1;
            $Json['Team2_Totalwickets'] = $wicket2[0];
            $Json['Team2_Totalwickets1'] = $textwicket2;
            $Json['Team2_Totalovers'] = $over2[0];
            $Json['Team2_Totalovers1'] = $textover2;
            $Json['Team2_Totalruns'] = $runs2[0];
            $Json['Team2_Totalruns1'] = $textrun2;
            $Json['Winning_Status'] = ($matchRuns->winning_status != "") ? $matchRuns->winning_status : "";

        } 
        else {
            if (!empty($matchRuns->teams1)) {
                $Json['Team1'] = $matchRuns->teams1;
            } else {
                $Json['Team1'] = '';
            }
            if (!empty($data1->teams2)) {
                $Json['Team2'] = $matchRuns->teams2;
            } else {
                $Json['Team2'] = '';
            }
            $Json['Team1_Totalovers1'] = 0;
            $Json['Team1_Totalovers'] = 0;
            $Json['Team1_Totalruns1'] = 0;
            $Json['Team1_Totalruns'] = 0;
            $Json['Team1_Totalwickets1'] = 0;
            $Json['Team1_Totalwickets'] = 0;
            $Json['Team2_Totalwickets1'] = 0;
            $Json['Team2_Totalwickets'] = 0;
            $Json['Team2_Totalovers1'] = 0;
            $Json['Team2_Totalovers'] = 0;
            $Json['Team2_Totalruns1'] = 0;
            $Json['Team2_Totalruns'] = 0;
            $Json['Winning_Status'] = '';
            
        }
        $variable3 = Carbon::now();
            Log::info('API END Time:- '. $variable3);
        return response()->json(array($Json));
    }


    /*
     * Helpers class: also available in ApiController.php
     */
    public function geturl()
    {
        return 'https://myexpert11.com/admin/';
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

    public function searchByValue($products, $field, $value)
    {
        foreach ($products as $key => $product) {
            if ($product[$field] === $value)
                return $key;
        }
        return false;
    }

    public function accessrules()
    {
        date_default_timezone_set('Asia/Kolkata');
    }

    // to get all the contest under the match //
    public function getContests(Request $request)
    {
        $variable1 = "getContests";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
        $validator = Validator::make($request->all(), [
            'matchkey' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()], 400);
        }
        $matchkey = $request->matchkey;
        $user_id = $request->user()->id;
        $contestshow = '';
        $findallcats = ContestCategory::with([
            'matchchallenges_contest' => function($query) use($matchkey){
                $query->where('grand','!=','1')->where('marathon','!=','1')->where('status','opened')->where('matchkey', $matchkey);
            },'matchchallenges_contest.joinInfo' => function($query) use($user_id){
                $query->where('userid', $user_id);
            },'matchchallenges_contest.matchPriceCard'
        ])->orderBy('order_no','ASC')->get();
        $Json=array();
        $i=0;
        $count=0;
        
        if(isset($findallcats) && count($findallcats) > 0){

        
        if(isset($findallcats)){
            
            foreach($findallcats as $cats){
                $k=0;
                if($cats->order_by == 'DESC'){
                    $allchallenges = $cats->matchchallenges_contest->sortByDesc('entryfee');
                }else{
                    $allchallenges = $cats->matchchallenges_contest->sortBy('entryfee');
                }
                // return $allchallenges;
                if(isset($allchallenges) && count($allchallenges) > 0){
                    $Json[$i]['catname'] = $cats->name;
                    $Json[$i]['shortname'] = ($cats->shortname != '') ? $cats->shortname : '';
                    $Json[$i]['shortnamevisiblity'] = $cats->displaystatus;
                    $Json[$i]['catid'] = $cats->id;
                    $Json[$i]['sub_title'] = $cats->sub_title;
                    // $Json[$i]['image'] = $geturl.'public/images_contest_category/'.$cats->image;
                    foreach($allchallenges as $challenege){
                        $count++;
                        $Json[$i]['contest'][$k]['id'] = $challenege->id;
                        $Json[$i]['contest'][$k]['name']  = 'Win Rs.'.$challenege->win_amount;
                        $Json[$i]['contest'][$k]['entryfee'] = $challenege->entryfee;
                        $Json[$i]['contest'][$k]['specialentry'] = $challenege->se;
                        $Json[$i]['contest'][$k]['specialentrybonus'] = $challenege->sebonus;
                        $Json[$i]['contest'][$k]['specialentryteam'] = $challenege->seteam;
                        $Json[$i]['contest'][$k]['contest_type'] = $challenege->contest_type;
                        $Json[$i]['contest'][$k]['winning_percentage'] = $challenege->winning_percentage ;
                        $Json[$i]['contest'][$k]['win_amount'] = $challenege->win_amount;
                        $Json[$i]['contest'][$k]['matchkey'] = $challenege->matchkey;
                        $Json[$i]['contest'][$k]['status'] = 1;
                        $Json[$i]['contest'][$k]['joinedusers'] = $challenege->joinedusers;
                        $Json[$i]['contest'][$k]['rejoin'] = $challenege->rejoin;
                        $Json[$i]['contest'][$k]['multiEntryTeamCount'] = $challenege->multi_team;
                        $getjoinedpercentage = 0;
                        if($challenege->contest_type=='Amount'){
                            if($challenege->maximum_user>0){
                                $getjoinedpercentage = round(($challenege->joinedusers/$challenege->maximum_user)*100,2);
                            }
                            $Json[$i]['contest'][$k]['maximum_user'] = $challenege->maximum_user;
                        }else{
                            $getjoinedpercentage = 100;
                            $Json[$i]['contest'][$k]['maximum_user'] =0;
                        }
                        $Json[$i]['contest'][$k]['getjoinedpercentage'] = $getjoinedpercentage.'%';
                        $Json[$i]['contest'][$k]['multi_entry'] = $challenege->multi_entry;
                        $Json[$i]['contest'][$k]['confirmed_challenge'] = $challenege->confirmed_challenge;
                        $Json[$i]['contest'][$k]['is_running'] = $challenege->is_running;
                        $Json[$i]['contest'][$k]['is_bonus'] = $challenege->is_bonus;
                        $nwqchlgid = $challenege->id;
                        $chlgid = $challenege->id - 1;
                        $newchlgblid = $challenege->challenge_id;
                        $contestshow = 0;
                        $newcontestshow = 0;
                        $newcontestshow1 = 0;
                        $contestshow12 = 0;
                        $contestshow12 = DB::table('matchchallenges')->where('matchkey', $matchkey)->where('id', $chlgid)->count();
                        if($contestshow12 > 0){
                            $contestshow = 0;
                        }else{
                        $contestshow = DB::table('joinedleauges')->where('matchkey', $matchkey)->where('challengeid', $chlgid)->where('userid', $user_id)->count();
                        }
                        $newcontestshow = DB::table('joinedleauges')->where('matchkey', $matchkey)->where('challengeid', $nwqchlgid)->where('userid', $user_id)->count();
                        $newcontestshow1 = DB::table('joinedleauges')->where('matchkey', $matchkey)->where('challengeid', $newchlgblid)->where('userid', $user_id)->count();
                            if($contestshow > 0 || $newcontestshow > 0 || $newcontestshow1 > 0){
                            $Json[$i]['contest'][$k]['thisjoined']  = 1;
                        }else{
                            $Json[$i]['contest'][$k]['thisjoined'] = 0;
                        }
                        if($challenege->is_bonus == 1){
                            $Json[$i]['contest'][$k]['bonus_percentage'] = ($challenege->bonus_type == 'Amount') ? '₹'.$challenege->bonus_percentage : $challenege->bonus_percentage.'%';
                        }else{
                            $Json[$i]['contest'][$k]['bonus_percentage'] = 0;
                        }
                        $Json[$i]['contest'][$k]['multientry_limit'] = $challenege->multientry_limit;
                        $Json[$i]['contest'][$k]['isselected'] = false;
                        $Json[$i]['contest'][$k]['isselectedid'] = "";
                        $joinedleauges = $challenege->joinInfo;
                        if(isset($joinedleauges) && count($joinedleauges) > 0){
                            if($challenege->multi_entry==1 && count($joinedleauges) != $challenege->multi_team){
                                $Json[$i]['contest'][$k]['isselected'] = false;
                               // $Json[$i]['contest'][$k]['refercode'] = $joinedleauges[0]->refercode;
                            }else{
                                $Json[$i]['contest'][$k]['isselected'] = true;
                                //$Json[$i]['contest'][$k]['refercode'] = $joinedleauges[0]->refercode;
                            }
                        }else{
                            $Json[$i]['contest'][$k]['isselected'] = false;
                           // $Json[$i]['contest'][$k]['refercode'] = "";
                        }
                        
                        $j=0;$winners=0;
                        if($challenege->contest_type=='Percentage'){
                            $Json[$i]['contest'][$k]['price_card'][$j]['price'] = $challenege->win_amount;
                            $Json[$i]['contest'][$k]['price_card'][$j]['winners'] = $challenege->winning_percentage;
                            $Json[$i]['contest'][$k]['price_card'][$j]['start_position'] = $challenege->winning_percentage.'%';
                           
                            }
                        $allpricecard = $challenege->matchPriceCard;
                        if(!empty($allpricecard)){
                            foreach($allpricecard as $prc){
                                // dd($prc);
                                if($prc->type=='per'){
                                    $Json[$i]['contest'][$k]['price_card'][$j]['price'] = $prc->price.'%';
                                }else{
                                    $Json[$i]['contest'][$k]['price_card'][$j]['price'] = 'Rs.'.$prc->price;
                                }
                                $Json[$i]['contest'][$k]['price_card'][$j]['winners'] = $prc->winners;
                                $winners+=$prc->winners;
                                if($prc->min_position+1!=$prc->max_position){
                                    $Json[$i]['contest'][$k]['price_card'][$j]['start_position'] = $prc->min_position+1 .'-'. $prc->max_position;
                                }else{
                                    $Json[$i]['contest'][$k]['price_card'][$j]['start_position'] = ''.$prc->max_position;
                                }
                                $Json[$i]['contest'][$k]['totalwinners'] = $winners;
                                $j++;
                            }
                        }else{
                            $Json[$i]['contest'][$k]['totalwinners'] = $challenege->winning_percentage;
                            $Json[$i]['contest'][$k]['price_card'][$j]['start_position'] = $challenege->winning_percentage;
                            $Json[$i]['contest'][$k]['price_card'][$j]['price'] = $challenege->win_amount;
                        }
                        $k++;
                    }
                    $i++;
                }
            }
        }
        else{
            $Json[0]['status'] = '0';
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
        
    }
    }

    public function generateRandCode()
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $refercode = '';
        $max = strlen($characters) - 1;
        for ($i = 0; $i < 4; $i++) {
            $refercode .= $characters[mt_rand(0, $max)];
        }
        return 'SI-' . $refercode . '-' . time();
    }

//New Declared Match
public function newdeclaredmatches()
{
    $variable1 = "declaredmatches";
            $variable2 = Carbon::now();
            $userid = $request->user()->id;
            Log::info('API Name:- '. $variable1);
            Log::info('API Start Time:- '. $variable2);
            Log::info('User ID:- '. $userid);
$userid = $request->user()->id;
  $storage = Storage::disk('s3');
// $findmatches = DB::table('joinedleauges')
//             ->join('listmatches as c', 'c.matchkey', '=', 'joinedleauges.matchkey')
//             ->join('teams as a', 'a.id', '=', 'c.team1')
//             ->join('teams as b', 'b.id', '=', 'c.team2')
//             ->join('series', 'series.id', '=', 'c.series')
//             ->select('c.matchkey','c.name','c.launch_status','c.final_status','series.name as series_name',
//             'c.short_name','a.short_name as team1display','b.short_name as team2display','a.team as team1fullname',
//             'b.team as team2fullname', 'a.logo as team1logo', 'b.logo as team2logo', 'c.start_date','c.status','c.final_status','c.launch_status')
//             ->where('c.final_status', 'winnerdeclared')
//             ->where('c.start_date', '>', now()->subDays(30)->endOfDay())
//             ->where('joinedleauges.userid', $userid)
//             ->groupBy('joinedleauges.matchkey')->orderBy('c.start_date','desc')->limit(20)->get();
$findmatches = JoinedLeauge::where('userid', $userid)->with('winnerdeclared')->get();
echo "<pre>";
print_r($findmatches);
die;
$i = 0;
$json = array();
if (isset($findmatches) && count($findmatches) > 0)
{
    foreach ($findmatches as $match)
    {
            $json[$i]['matchkey'] = $match->matchkey;
            $json[$i]['team1display'] = $match->team1display;
            $json[$i]['team2display'] = $match->team2display;
            $json[$i]['team1fullname'] = $match->team1fullname;
            $json[$i]['team2fullname'] = $match->team2fullname;
            $json[$i]['start_date'] = date('Y-m-d H:i:s', strtotime($match->start_date));
            $locktimes = date('Y-m-d H:i:s', strtotime($match->start_date));
            if (date('Y-m-d H:i:s') >= $locktimes)
            {
                $json[$i]['status'] = 'closed';
            }
            else
            {
                $json[$i]['status'] = 'opened';
            }
            $json[$i]['final_status'] = $match->final_status;
            $json[$i]['series_name'] = $match->series_name;
            if ($match->team1logo != "")
            {
                $json[$i]['team1logo'] = $storage->url($match->team1logo);
            }
            else
            {
                $json[$i]['team1logo'] = url('images/icon_6.png');
            }
            if ($match->team2logo != "")
            {
                $json[$i]['team2logo'] = $storage->url($match->team2logo);
            }
            else
            {             
                $json[$i]['team2logo'] = url('images/icon_6.png');
            }
            $json[$i]['available_status'] = 1;
            $datajoincontest = DB::table('totalJoinedStats')->where('matchkey', $match->matchkey)->where('userid', $userid)->first();
            if(!empty($datajoincontest)){
            $json[$i]['totalJoinedContest'] = $datajoincontest->totalJoinedContest;
            $json[$i]['totalWon'] = $datajoincontest->totalWon;
            $json[$i]['totalJoinedTeams'] = $datajoincontest->totalJoinedTeams;
            }else{
                $json[$i]['totalJoinedContest'] = 0;
                $json[$i]['totalWon'] = 0;
                $json[$i]['totalJoinedTeams'] = 0;
            }
    $i++;
    }
    $variable3 = Carbon::now();
    Log::info('API END Time:- '. $variable3);
    return response()->json($json);
}
else                 
{
    $variable3 = Carbon::now();
    Log::info('API END Time:- '. $variable3);
    $Json[$i]['available_status'] = 0;
    $Json[$i]['Message'] = 'Data Not Found';
    return response()->json($Json);
}

}


}
