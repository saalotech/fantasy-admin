<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use Session;
use bcrypt;
use Config;
use Redirect;
use Hash;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\MatchesController;
use App\UserReferral;
use App\Referral;
use App\UserBalance;
use App\RegisteredUser;
use App\Paymentprocess;
use App\Jobs\ConProfitjob;

class AnalyticsController extends Controller
{

    public function profitloss()
    {
        return view('admin.analytics.profitloss');
    }

    // public function profitloss_table()
    // {
    //     $query = DB::table('joinedleauges');
    //     $getlist = array();
    //     if (isset($_GET['start_date'])) {
    //         $start_date = $_GET['start_date'];
    //         $start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime($_GET['start_date'])));
    //         if ($start_date != "") {
    //             $query->whereDate('joinedleauges.created_at', '>=', date('Y-m-d h:i:s', strtotime($start_date)));
    //         }
    //     }
    //     if (isset($_GET['end_date'])) {
    //         $end_date = $_GET['end_date'];
    //         if ($end_date != "") {
    //             $query->whereDate('joinedleauges.created_at', '<=', date('Y-m-d h:i:s', strtotime($end_date)));
    //         }
    //     }
    //     if (isset($_GET['matchkey'])) {
    //         $matchkey = $_GET['matchkey'];
    //         if ($matchkey != "") {
    //             $query->where('joinedleauges.matchkey', $matchkey);
    //         }
    //     }
    //     if ((isset($_GET['start_date'])) || (isset($_GET['end_date']))) {
    //         $data = $query->where('listmatches.final_status', 'winnerdeclared')->where(function ($query) {
    //             $query->where('matchchallenges.maximum_user', '=', DB::raw('matchchallenges.joinedusers'))->orWhere('matchchallenges.confirmed_challenge', 1);
    //         })->where('matchchallenges.win_amount', '!=', 0)->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')->join('listmatches', 'listmatches.matchkey', '=', 'joinedleauges.matchkey')->orderBY('joinedleauges.id', 'DESC')->select('joinedleauges.matchkey', 'joinedleauges.challengeid', 'matchchallenges.joinedusers', 'matchchallenges.win_amount')->groupBy('joinedleauges.challengeid')->get();
    //     }
    //     $i = 1;
    //     $JsonFinal = array();
    //     if (!empty($data)) {
    //         foreach ($data as $fmatch) {
    //             $totalbonusget = 0;
    //             $totalbalanceget = 0;
    //             $totalwiningget = 0;
    //             $totalpaid = 0;
    //             $findtransactions = DB::table('leaugestransactions')->where('challengeid', $fmatch->challengeid)->selectRaw('sum(leaugestransactions.bonus) as totalbonus')->selectRaw('sum(leaugestransactions.winning) as totalwining')->selectRaw('sum(leaugestransactions.balance) as totalbalance')->get();
    //             $totalbonusget += $findtransactions[0]->totalbonus;
    //             $totalbalanceget += $findtransactions[0]->totalbalance;
    //             $totalwiningget += $findtransactions[0]->totalwining;
    //             $totbal = $findtransactions[0]->totalbalance + $findtransactions[0]->totalwining + $findtransactions[0]->totalbonus;
    //             if ($totbal - $fmatch->win_amount > 0) {
    //                 $a = round((($totbal - $fmatch->win_amount) / $totbal) * 100, 2);
    //             } else {
    //                 $a = 0;
    //             }
    //             if ($findtransactions[0]->totalbonus > 0) {
    //                 $b = round(($findtransactions[0]->totalbonus / $totbal) * 100, 2);
    //             } else {
    //                 $b = 0;
    //             }
    //             $c = round((($b - $a) * $totbal) / 100, 2);
    //             $totalpaid += $c;
    //             $data = array(
    //                 $fmatch->matchkey,
    //                 ucwords($fmatch->challengeid),
    //                 ucwords($fmatch->joinedusers),
    //                 ucwords($findtransactions[0]->totalbonus),
    //                 ucwords($findtransactions[0]->totalwining),
    //                 ucwords($findtransactions[0]->totalbalance),
    //                 $totbal,
    //                 $a . '%',
    //                 $b . '%',
    //                 $c,

    //             );
    //             $i++;
    //             $JsonFinal[] = $data;
    //         }
    //     }

    //     $jsonFinal1 = json_encode(array('data' => $JsonFinal));
    //     echo $jsonFinal1;
    //     die;
    // }

    public function profitloss_table()
    {

        $query = DB::table('joinedleauges');
        $getlist = array();
        $i=0;
        if (isset($_GET['start_date'])) {
            $start_date = $_GET['start_date'];
            if ($start_date != "") {
                //$start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime($_GET['start_date'])));
              $i=1;
                $query->whereDate('joinedleauges.created_at', '>=', date('Y-m-d h:i:s', strtotime($start_date)));
            }
        }
        if (isset($_GET['end_date'])) {
            $end_date = $_GET['end_date'];
            if ($end_date != "") {
              $i=1;

                $query->whereDate('joinedleauges.created_at', '<=', date('Y-m-d h:i:s', strtotime($end_date)));
            }
        }
        if (isset($_GET['matchkey'])) {
            $matchkey = $_GET['matchkey'];
            if ($matchkey != "") {
              $i=1;

                $query->where('joinedleauges.matchkey', $matchkey);
            }
        }

        if ((isset($_GET['start_date'])) || (isset($_GET['end_date']))) {
            $data = $query->where('listmatches.final_status', 'winnerdeclared')->where(function ($query) {
                $query->where('matchchallenges.maximum_user', '=', DB::raw('matchchallenges.joinedusers'))->orWhere('matchchallenges.confirmed_challenge', 1);
            })->where('matchchallenges.win_amount', '!=', 0)->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')->join('listmatches', 'listmatches.matchkey', '=', 'joinedleauges.matchkey')->orderBY('joinedleauges.id', 'DESC')->select('joinedleauges.matchkey', 'joinedleauges.challengeid', 'matchchallenges.joinedusers', 'matchchallenges.win_amount')->groupBy('joinedleauges.challengeid')->limit(100)->get();
        }
        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                $totalbonusget = 0;
                $totalbalanceget = 0;
                $totalwiningget = 0;
                $totalpaid = 0;
                $findtransactions = DB::table('leaugestransactions')->where('challengeid', $fmatch->challengeid)->selectRaw('sum(leaugestransactions.bonus) as totalbonus')->selectRaw('sum(leaugestransactions.winning) as totalwining')->selectRaw('sum(leaugestransactions.balance) as totalbalance')->get();
                $totalbonusget += $findtransactions[0]->totalbonus;
                $totalbalanceget += $findtransactions[0]->totalbalance;
                $totalwiningget += $findtransactions[0]->totalwining;
                $totbal = $findtransactions[0]->totalbalance + $findtransactions[0]->totalwining + $findtransactions[0]->totalbonus;
                if ($totbal - $fmatch->win_amount > 0) {
                    $a = round((($totbal - $fmatch->win_amount) / $totbal) * 100, 2);
                } else {
                    $a = 0;
                }
                if ($findtransactions[0]->totalbonus > 0) {
                    $b = round(($findtransactions[0]->totalbonus / $totbal) * 100, 2);
                } else {
                    $b = 0;
                }
                $c = round((($b - $a) * $totbal) / 100, 2);
                $totalpaid += $c;
                $data = array(
                    $fmatch->matchkey,
                    ucwords($fmatch->challengeid),
                    ucwords($fmatch->joinedusers),
                    ucwords($findtransactions[0]->totalbonus),
                    ucwords($findtransactions[0]->totalwining),
                    ucwords($findtransactions[0]->totalbalance),
                    $totbal,
                    $a . '%',
                    $b . '%',
                    $c,

                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function paymnetInOut()
    {
        $query = DB::table('transactions');
        $query1 = DB::table('transactions');
        $getlist = array();
        if (isset($_GET['start_date'])) {
            $start_date = $_GET['start_date'];
            $start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime($_GET['start_date'])));
            if ($start_date != "") {
                $query->whereDate('created', '>=', date('Y-m-d h:i:s', strtotime($start_date)));
                $query1->whereDate('created', '>=', date('Y-m-d h:i:s', strtotime($start_date)));
            }
        }
        if (isset($_GET['end_date'])) {
            $end_date = $_GET['end_date'];
            if ($end_date != "") {
                $query->whereDate('created', '<=', date('Y-m-d h:i:s', strtotime($end_date)));
                $query1->whereDate('created', '<=', date('Y-m-d h:i:s', strtotime($end_date)));
            }
        }
        if (isset($_GET['user_id'])) {
            $user_id = $_GET['user_id'];
            if ($user_id != "") {
                $query->where('userid', $user_id);
                $query1->where('userid', $user_id);
            }
        }
        $details = $query->orderBy('created', 'desc')->paginate(15);
        $countDetails = $query1->select(DB::raw('SUM(amount) amount'), DB::raw('SUM(withdraw_amt) withdrawal'))->first();
        return view('analytics.payment', compact('details', 'countDetails'));
    }

    public function gstreport()
    {
        return view('admin.analytics.gstreport');
    }

    public function gstreport_table(Request $request)
    {
        $columns = array(
            0 => 'id',
            1 => 'invoiceno',
            2 => 'invoicedate',
            3 => 'username',
            4 => 'matchkey',
            5 => 'seriesname',
            6 => 'challengeid',
            7 => 'matchstatus',
            8 => 'entry_fees',
            9 => 'joinedusers',
            10 => 'maximumusers',
            11 => 'win_amount',
            12 => 'pool_prize',
            13 => 'bonus',
            14 => 'ratio',
            15 => 'mrg_ratio',
            16 => 'Total_CPC',
            16 => 'gstrate',
            17 => 'gstamt',
            18 => 'igst',
            19 => 'cgst',
            20 => 'sgst',
            21 => 'userid',
            22 => 'state',
            23 => 'transation_id',
        );

        $totalTitles = DB::table('gstreport')->count();
        $totalFiltered = $totalTitles;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if (empty($request->input('search.value'))) {
            //   $query = DB::table('gstreport');
            $titles = $query = DB::table('gstreport')->offset($start)->limit($limit)->orderBy($order, $dir)->get();
        } else {
            $search = $request->input('search.value');
            $titles = $query = DB::table('gstreport')->orWhere('userid', $search)
                ->orWhere('matchkey', 'LIKE', "%{$search}%")->orWhere('seriesname', 'LIKE', "%{$search}%")->orWhere('transation_id', 'LIKE', "%{$search}%")->orWhere('state', 'LIKE', "%{$search}%")->orWhere('invoiceno', $search)->orWhere('challengeid', $search)->offset($start)->limit($limit)->orderBy($order, $dir)->get();

            $totalFiltered = DB::table('gstreport')->where('userid', $search)
                ->orWhere('matchkey', 'LIKE', "%{$search}%")->orWhere('seriesname', 'LIKE', "%{$search}%")->orWhere('transation_id', 'LIKE', "%{$search}%")->orWhere('state', 'LIKE', "%{$search}%")->orWhere('invoiceno', $search)->orWhere('challengeid', $search)
                ->count();
        }
        $data = array();
        if (!empty($titles)) {
            $data = array();
            $count = 1;
            foreach ($titles as $title) {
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
                    ->where('challengeid', $title->challengeid)
                    ->first();
                    if(!empty($firstlevelrefer)){
                    $fstlvlconprft = round($firstlevelrefer->amount,2);
                    }
            // Second Level
                $secondlevelrefer = DB::table('transactions')->select(DB::raw("SUM(amount) as amount"))
                ->where('type', 'CP Commission From  Second level')
                ->where('challengeid', $title->challengeid)
                ->first();
                if(!empty($secondlevelrefer)){
                $secndlvlconprft = round($secondlevelrefer->amount,2);
                }
                //Third Level
                $thrdlevelrefer = DB::table('transactions')->select(DB::raw("SUM(amount) as amount"))
                    ->where('type', 'CP Commission From  Third level')
                    ->where('challengeid', $title->challengeid)
                    ->first();
                    if(!empty($thrdlevelrefer)){
                    $thrdlvlconprft = round($thrdlevelrefer->amount,2);
                }
             $totalcontestprofit = $fstlvlconprft + $secndlvlconprft + $thrdlvlconprft;
                $nestedData['id'] = $count;
                $nestedData['invoiceno'] = $title->invoiceno;
                $nestedData['invoicedate'] = $title->invoicedate;
                $nestedData['username'] = $title->username;
                $nestedData['matchkey'] = $title->matchkey;
                $nestedData['seriesname'] = $title->seriesname;
                $nestedData['transation_id'] = $title->transation_id;
                $nestedData['challengeid'] = $title->challengeid;
                $nestedData['matchstatus'] = $title->matchstatus;
                $nestedData['entry_fees'] = $title->entry_fees;
                $nestedData['joinedusers'] = $title->joinedusers;
                $nestedData['maximumusers'] = $title->maximumusers;
                $nestedData['win_amount'] = $title->win_amount;
                $nestedData['pool_prize'] = $title->pool_prize;
                $nestedData['bonus'] = $title->bonus;
                $nestedData['ratio'] = $title->ratio;
                $nestedData['mrg_ratio'] = $title->mrg_ratio;
                $nestedData['Total_CPC'] = $totalcontestprofit;
                $nestedData['gstrate'] = $title->gstrate;
                $nestedData['gstamt'] = $title->gstamt;
                $nestedData['igst'] = $title->igst;
                $nestedData['cgst'] = $title->cgst;
                $nestedData['sgst'] = $title->sgst;
                $nestedData['userid'] = $title->userid;
                $nestedData['state'] = $title->state;
                $data[] = $nestedData;
                $count++;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalTitles),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);

    }

    // public function newgstreport()
    // {
    //     $findwinmatch = DB::table('listmatches')
    //         ->join('series', 'series.id', '=', 'listmatches.series')
    //         ->select('listmatches.*', 'series.name as series_name')
    //         ->get();
    //     $i = 1;
    //     $JsonFinal = array();
    //     $invoice = 101;
    //     $totaligst = 0;
    //     $totalcgst = 0;
    //     $totalsgst = 0;
    //     $igst = 0;
    //     $cgst = 0;
    //     $sgst = 0;
    //     if (!empty($findwinmatch)) {
    //         foreach ($findwinmatch as $fmatch) {
    //             if($fmatch->matchkey == 'iplt20_2021_g033' || 'c.match.pgl_vs_net_xi.1b832' || 'c.match.hun_vs_aust.bfcdc' || 'c.match.pgl_vs_rom.7d0fa' || 'c.match.hun_vs_net_xi.28761' || 'iplt20_2021_g034' || 'iplt20_2021_g035' || 'c.match.eliminator_match.020f1' || 'c.match.final_match.eb29b' || 'iplt20_2021_g036' || 'iplt20_2021_g037' || 'iplt20_2021_g038' || 'c.match.ita_vs_ger.4a33b' || 'c.match.fld_vs_czr.14477' || 'c.match.ger_vs_eng_xi.a0e8e' || 'iplt20_2021_g040' || 'iplt20_2021_g041' || 'iplt20_2021_g042' || 'c.match.czr_vs_fld.24543' || 'c.match.eng_xi_vs_ita.2a922' || 'c.match.ger_vs_czr.06346' || 'c.match.ita_vs_eng_xi.4e954' || 'c.match.czr_vs_ger.e4f51' || 'iplt20_2021_g043' || 'c.match.czr_vs_ita.25f01' || 'iplt20_2021_g044'){

    //             }else{
    //             $finduserjoinedleauges = DB::table('joinedleauges')
    //                 ->where('joinedleauges.matchkey', $fmatch->matchkey)
    //                 ->join('jointeam', 'jointeam.id', '=', 'joinedleauges.teamid')
    //                 ->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
    //                 ->join('registerusers', 'registerusers.id', '=', 'joinedleauges.userid')
    //                 ->orderBy('joinedleauges.challengeid', 'ASC')
    //                 ->select('matchchallenges.win_amount', 'matchchallenges.entryfee', 'matchchallenges.joinedusers', 'matchchallenges.name', 'matchchallenges.is_private',
    //                     'matchchallenges.confirmed_challenge', 'matchchallenges.maximum_user', 'matchchallenges.is_bonus', 'matchchallenges.grand', 'matchchallenges.bonus_type',
    //                     'matchchallenges.bonus_percentage', 'joinedleauges.*', 'registerusers.username as username', 'registerusers.email', 'registerusers.team', 'jointeam.points',
    //                     'jointeam.teamnumber', 'registerusers.state')
    //                 ->get();
    //             if (!empty($finduserjoinedleauges)) {
    //                 $hhs = DB::table('gstreport')->select('invoiceno')->orderBy('id', 'desc')->first();
    //                 if (!empty($hhs)) {
    //                     $invoice = $hhs->invoiceno + 1;
    //                 }
    //                 foreach ($finduserjoinedleauges as $joinedleagues) {
    //                     $findfinalresults = DB::table('finalresults')->where('finalresults.amount', '!=', 0)->where('userid', $joinedleagues->userid)->where('challengeid', $joinedleagues->challengeid)->where('joinedid', $joinedleagues->id)->select('amount', 'transaction_id', 'created')->first();
    //                     if (!empty($findfinalresults)) {
    //                         $contestreport = DB::table('contest_profit_report')->where('matchkey', $fmatch->matchkey)->first();
    //                         if (empty($contestreport)) {
    //                             $findsquaddetials = MatchesController::amount_based_table1($fmatch->matchkey);
    //                         }
    //                         $winamount = $findfinalresults->amount;
    //                         $getpoolprize = $joinedleagues->win_amount;
    //                         $ch = DB::table('leaugestransactions')->where('matchkey', $fmatch->matchkey)->where('user_id', $joinedleagues->userid)->where('challengeid', $joinedleagues->challengeid)->where('joinid', $joinedleagues->id)->first();
    //                         if (!empty($ch)) {
    //                             $cons_bonus = ($ch->bonus == 0) ? 0 : $ch->bonus;
    //                         } else {
    //                             $cons_bonus = 0;
    //                         }
    //                         $contestreport = DB::table('contest_profit_report')->where('matchkey', $joinedleagues->matchkey)->where('challengeid', $joinedleagues->challengeid)->first();
    //                         $bonus_used = 0;
    //                         $Ratio = 0;
    //                         if (!empty($contestreport)) {
    //                             $bonus_used = $contestreport->bonus_used;
    //                             $Ratio = $contestreport->margin_ratio;
    //                         }
    //                         $cgst = 0;
    //                         $sgst = 0;
    //                         $igst = 0;
    //                         $gstamt = 0;
    //                         $marginamt = 0;
    //                         if (!empty($winamount)) {
    //                             $marginamt = $winamount * $Ratio;
    //                             if ($marginamt > 0) {
    //                                 $gstamt = $marginamt * 0.18;
    //                             }
    //                         }

    //                         $cgst = 0;
    //                         $sgst = 0;
    //                         $igst = 0;
    //                         if (($joinedleagues->state == 'Uttaranchal') || ($joinedleagues->state == 'Uttarakhand')) {
    //                             $cgst = $gstamt / 2;
    //                             $sgst = $gstamt / 2;
    //                             $igst = 0;
    //                         } else {
    //                             $cgst = 0;
    //                             $sgst = 0;
    //                             $igst = $gstamt;
    //                         }
    //                         $gstrate = '18%';
    //                         $data = array(
    //                             'invoiceno' => $invoice,
    //                             'invoicedate' => date('Y-m-d', strtotime($findfinalresults->created)),
    //                             'username' => $joinedleagues->username,
    //                             'matchkey' => $fmatch->matchkey,
    //                             'seriesname' => $fmatch->series_name,
    //                             'challengeid' => $joinedleagues->challengeid,
    //                             'matchstatus' => $fmatch->final_status,
    //                             'entry_fees' => $joinedleagues->entryfee,
    //                             'joinedusers' => $joinedleagues->joinedusers,
    //                             'maximumusers' => $joinedleagues->maximum_user,
    //                             'transation_id' => $findfinalresults->transaction_id,
    //                             'win_amount' => $winamount,
    //                             'pool_prize' => $getpoolprize,
    //                             'bonus' => $bonus_used,
    //                             'ratio' => $Ratio,
    //                             'mrg_ratio' => $marginamt,
    //                             'gstrate' => $gstrate,
    //                             'gstamt' => $gstamt,
    //                             'igst' => $igst,
    //                             'cgst' => $cgst,
    //                             'sgst' => $sgst,
    //                             'userid' => $joinedleagues->userid,
    //                             'state' => $joinedleagues->state,
    //                             'created_at' => $fmatch->updated_at,
    //                         );
    //                         //
    //                         $resutlt = DB::table('gstreport')->where('userid', $joinedleagues->userid)->where('transation_id', $findfinalresults->transaction_id)->select('id')->first();
    //                         //echo '<pre>';print_r($resutlt);die;
    //                         if (empty($resutlt)) {
    //                             DB::table('gstreport')->insert($data);
    //                         }
    //                         $invoice++;
    //                     }
    //                 }
    //             }
    //         }
    //     }
    //     }
    //     $this->updatenomatches();
    // }
    public function generateGstByCron_new() {
    //   $getMatches = DB::table('listmatches')->where('is_gst_generated',0)
    //           ->join('series', 'series.id', '=', 'listmatches.series')
    //                  ->select('listmatches.matchkey')
    //                  ->where('final_status','winnerdeclared')
    //           ->where('listmatches.start_date', '>=', date("Y-m-d H:i:s", strtotime("2022-01-01")))
    //                  ->orderBy('listmatches.start_date','ASC')->limit(20)->get();
    $getMatches = DB::table('gstMatchky')->select('matchKey as matchkey')->get();
        //echo "<pre>"; print_r($getMatches); exit;
        if(!empty($getMatches)){
            foreach ($getMatches as $key => $value) {
                $this->newgstreport($value->matchkey);
                DB::table('listmatches')->where('matchkey', $value->matchkey)->update(['is_gst_generated'=> 1]);

            }
        }
        
    }
    public function newgstreport($matchkey=null){
      if(!empty($matchkey)){
        $findwinmatch = DB::table('listmatches')
            ->join('series', 'series.id', '=', 'listmatches.series')
            ->select('listmatches.matchkey','listmatches.final_status','listmatches.updated_at','series.name as series_name')
            ->where('listmatches.matchkey',$matchkey)
            ->get();
      }

        $i = 1;
        $JsonFinal = array();
        $invoice = 101;
        $totaligst = 0;
        $totalcgst = 0;
        $totalsgst = 0;
        $igst = 0;
        $cgst = 0;
        $sgst = 0;

        if (!empty($findwinmatch)) {

            foreach ($findwinmatch as $fmatch) {

                $finduserjoinedleauges = DB::table('joinedleauges')
                    ->where('joinedleauges.matchkey', $fmatch->matchkey)
                    ->join('jointeam', 'jointeam.id', '=', 'joinedleauges.teamid')
                    ->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')
                    ->join('registerusers', 'registerusers.id', '=', 'joinedleauges.userid')
                    ->orderBy('joinedleauges.challengeid', 'ASC')
                    ->select('matchchallenges.win_amount', 'matchchallenges.entryfee', 'matchchallenges.joinedusers', 'matchchallenges.name', 'matchchallenges.is_private',
                        'matchchallenges.confirmed_challenge', 'matchchallenges.maximum_user', 'matchchallenges.is_bonus', 'matchchallenges.grand', 'matchchallenges.bonus_type',
                        'matchchallenges.bonus_percentage', 'joinedleauges.*', 'registerusers.username as username', 'registerusers.email', 'registerusers.team', 'jointeam.points',
                        'jointeam.teamnumber', 'registerusers.state')
                    ->get();

                if (!empty($finduserjoinedleauges)) {
                    $hhs = DB::table('gstreport')->select('invoiceno')->orderBy('id', 'desc')->first();
                    // echo "<pre>"; print_r($hhs); exit;
                    if (!empty($hhs)) {
                        $invoice = $hhs->invoiceno + 1;
                    }
                    foreach ($finduserjoinedleauges as $joinedleagues) {
                        $findfinalresults = DB::table('finalresults')->where('finalresults.amount', '!=', 0)->where('userid', $joinedleagues->userid)->where('challengeid', $joinedleagues->challengeid)->where('joinedid', $joinedleagues->id)->select('amount', 'transaction_id', 'created')->first();

                        if (!empty($findfinalresults)) {
                            $contestreport = DB::table('contest_profit_report')->where('matchkey', $fmatch->matchkey)->first();

                            if (empty($contestreport)) {
                                $findsquaddetials = MatchesController::amount_based_table1($fmatch->matchkey);

                            }
                            $winamount = $findfinalresults->amount;
                            $getpoolprize = $joinedleagues->win_amount;
                            $ch = DB::table('leaugestransactions')->where('matchkey', $fmatch->matchkey)->where('user_id', $joinedleagues->userid)->where('challengeid', $joinedleagues->challengeid)->where('joinid', $joinedleagues->id)->first();

                            if (!empty($ch)) {
                                 $cons_bonus = ($ch->bonus == 0) ? 0 : $ch->bonus;

                            } else {
                                $cons_bonus = 0;
                            }
                            $contestreport = DB::table('contest_profit_report')->where('matchkey', $joinedleagues->matchkey)->where('challengeid', $joinedleagues->challengeid)->first();

                            $bonus_used = 0;
                            $Ratio = 0;
                            if (!empty($contestreport)) {
                                $bonus_used = $contestreport->bonus_used;
                                $Ratio = $contestreport->margin_ratio;
                            }
                            $cgst = 0;
                            $sgst = 0;
                            $igst = 0;
                            $gstamt = 0;
                            $marginamt = 0;
                            if (!empty($winamount)) {
                                $marginamt = $winamount * $Ratio;
                                if ($marginamt > 0) {
                                    $gstamt = $marginamt * 0.18;
                                }
                            }

                            $cgst = 0;
                            $sgst = 0;
                            $igst = 0;
                            if (($joinedleagues->state == 'Uttaranchal') || ($joinedleagues->state == 'Uttarakhand')) {
                                $cgst = $gstamt / 2;
                                $sgst = $gstamt / 2;
                                $igst = 0;
                            } else {
                                $cgst = 0;
                                $sgst = 0;
                                $igst = $gstamt;
                            }
                            $gstrate = '18%';
                            $data = array(
                                'invoiceno' => $invoice,
                                'invoicedate' => date('Y-m-d', strtotime($findfinalresults->created)),
                                'username' => $joinedleagues->username,
                                'matchkey' => $fmatch->matchkey,
                                'seriesname' => $fmatch->series_name,
                                'challengeid' => $joinedleagues->challengeid,
                                'matchstatus' => $fmatch->final_status,
                                'entry_fees' => $joinedleagues->entryfee,
                                'joinedusers' => $joinedleagues->joinedusers,
                                'maximumusers' => $joinedleagues->maximum_user,
                                'transation_id' => $findfinalresults->transaction_id,
                                'win_amount' => $winamount,
                                'pool_prize' => $getpoolprize,
                                'bonus' => $bonus_used,
                                'ratio' => $Ratio,
                                'mrg_ratio' => $marginamt,
                                'gstrate' => $gstrate,
                                'gstamt' => $gstamt,
                                'igst' => $igst,
                                'cgst' => $cgst,
                                'sgst' => $sgst,
                                'userid' => $joinedleagues->userid,
                                'state' => $joinedleagues->state,
                                'joinid' =>$findfinalresults->transaction_id.$joinedleagues->userid,
                            );

                            //
                            $resutlt = DB::table('gstreport')->where('userid', $joinedleagues->userid)->where('transation_id', $findfinalresults->transaction_id)->select('id')->first();
                            if (empty($resutlt)) {
                                DB::table('gstreport')->insert($data);

                            }
                            $invoice++;
                        }
                    }
                }

        }
        }
        $this->updatenomatches();

    }

    public function updatenomatches()
    {
        $posts = DB::table('series')->where('series_status', 'opened')->select('series.id as series_id')->groupBY('series.id')->orderBy('series.end_date', 'desc')->get();
        if (!empty($posts)) {
            foreach ($posts as $fmatch) {
                $totalmatch = DB::table('listmatches')->where('series', $fmatch->series_id)->count();
                //echo $totalmatch; die;
                $totalmatch = DB::table('listmatches')->where('series', $fmatch->series_id)->join('matchchallenges', 'matchchallenges.matchkey', '=', 'listmatches.matchkey')->groupBy('matchchallenges.matchkey')->get();
                $findalllistmatches = DB::table('listmatches')->Where('listmatches.final_status', '!=', 'IsCanceled')->Where('listmatches.final_status', '!=', 'IsAbandoned')
                    ->join('matchchallenges', 'matchchallenges.matchkey', '=', 'listmatches.matchkey')->where('listmatches.series', $fmatch->series_id)
                    ->where('listmatches.final_status', '!=', 'winnerdeclared')->select('listmatches.id as listmatches_id')->groupBy('matchchallenges.matchkey')->get();
                $ttlmatch['rem_winning_match'] = count($findalllistmatches);
                $ttlmatch['num_of_matches'] = count($totalmatch);
                DB::table('series')->where('id', $fmatch->series_id)->update($ttlmatch);
            }
        }
    }

    public function winningreport()
    {
        $query = DB::table('finalresults');
        $getdata = array();
        if (isset($_GET['start_date'])) {
            $start_date = $_GET['start_date'];
            $start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime($_GET['start_date'])));
            if ($start_date != "") {
                $query->whereDate('finalresults.created', '>=', date('Y-m-d h:i:s', strtotime($start_date)));
            }
        }
        if (isset($_GET['end_date'])) {
            $end_date = $_GET['end_date'];
            if ($end_date != "") {
                $query->whereDate('finalresults.created', '<=', date('Y-m-d h:i:s', strtotime($end_date)));
            }
        }
        if (isset($_GET['team'])) {
            $team = $_GET['team'];
            if ($team != "") {
                $query->where('registerusers.team', 'like', '%' . $team . '%');
            }
        }
        if (isset($_GET['start_date']) || isset($_GET['end_date']) || isset($_GET['team'])) {
            $getdata = $query->join('registerusers', 'registerusers.id', '=', 'finalresults.userid')->select('finalresults.userid', 'finalresults.amount as win_amt', 'registerusers.team', 'registerusers.id')->where('finalresults.amount', '>', 0)->get();

        }
        return view('admin.analytics.winningreport', compact('getdata'));
    }

    public function downloadgstreport()
    {

        $output1 = "";
        $output1 .= '"Invoice No",';
        $output1 .= '"Invoice Date",';
        $output1 .= '"User Name",';
        $output1 .= '"Series Name",';
        $output1 .= '"Match Key",';
        $output1 .= '"Transaction Id",';
        $output1 .= '"Challenge Id",';
        $output1 .= '"Match Status",';
        $output1 .= '"Entry Fee",';
        $output1 .= '"Joined Users",';
        $output1 .= '"Max Users",';
        $output1 .= '"Win Amount",';
        $output1 .= '"Pool Prize",';
        $output1 .= '"Bonus",';
        $output1 .= '"Ratio",';
        $output1 .= '"Commission Amt",';
        $output1 .= '"GST Rate",';
        $output1 .= '"GST Amt",';
        $output1 .= '"iGST",';
        $output1 .= '"CGST",';
        $output1 .= '"SGST",';
        $output1 .= '"User Id",';
        $output1 .= '"User State",';
        $output1 .= "\n";
        $query = DB::table('gstreport');
        $getlist = array();
        if (isset($_GET['start_date'])) {
            $start_date = $_GET['start_date'];
            $start_date = date('Y-m-d', strtotime('-1 day', strtotime($_GET['start_date'])));
            if ($start_date != "") {
                $query->whereDate('gstreport.invoicedate', '>=', date('Y-m-d', strtotime($start_date)));
            }
        }
        if (isset($_GET['end_date'])) {
            $end_date = $_GET['end_date'];
            if ($end_date != "") {
                $query->whereDate('gstreport.invoicedate', '<=', date('Y-m-d', strtotime($end_date)));
            }
        }
        if (isset($_GET['start_date']) || isset($_GET['end_date'])) {
            $getlist = $query->get();
        }
        if (!empty($getlist)) {
            $totalbonusget = 0;
            $totalbalanceget = 0;
            $totalwiningget = 0;
            $totaligst = 0;
            $totalcgst = 0;
            $totalsgst = 0;
            foreach ($getlist as $fmatch) {
                $output1 .= '"' . ($fmatch->invoiceno) . '",';
                $output1 .= '"' . date('Y-m-d', strtotime($fmatch->invoicedate)) . '",';
                $output1 .= '"' . ucwords($fmatch->username) . '",';
                $output1 .= '"' . ucwords($fmatch->seriesname) . '",';
                $output1 .= '"' . ($fmatch->matchkey) . '",';
                $output1 .= '"' . ($fmatch->transation_id) . '",';
                $output1 .= '"' . ($fmatch->challengeid) . '",';
                $output1 .= '"' . ucwords($fmatch->matchstatus) . '",';
                $output1 .= '"' . ($fmatch->entry_fees) . '",';
                $output1 .= '"' . ($fmatch->joinedusers) . '",';
                $output1 .= '"' . $fmatch->maximumusers . '",';
                $output1 .= '"' . $fmatch->win_amount . '",';
                $output1 .= '"' . $fmatch->pool_prize . '",';
                $output1 .= '"' . $fmatch->bonus . '",';
                $output1 .= '"' . $fmatch->ratio . '",';
                $output1 .= '"' . $fmatch->mrg_ratio . '",';
                $output1 .= '"' . $fmatch->gstrate . '",';
                $output1 .= '"' . $fmatch->gstamt . '",';
                $output1 .= '"' . $fmatch->igst . '",';
                $output1 .= '"' . $fmatch->cgst . '",';
                $output1 .= '"' . $fmatch->sgst . '",';
                $output1 .= '"' . $fmatch->userid . '",';
                $output1 .= '"' . $fmatch->state . '",';
                $output1 .= "\n";
            }
        }
        $filename = "gst-report.csv";
        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename=' . $filename);
        echo $output1;
        exit;
    }

    public function transaction_report(Request $request)
    {

        date_default_timezone_set("Asia/Kolkata");
        $input = $request->all();

        if (!empty($input)) {
            $query = DB::table('transactions')->join('registerusers', 'registerusers.id', '=', 'transactions.userid');

            if (request()->has('userid')) {
                $userid = request('userid');
                if ($userid != "") {
                    $query->where('transactions.userid', $userid);
                }
            }

            if (request()->has('created')) {
                $created = request('created');
                if ($created != "") {
                    $query = $query->whereDate('transactions.created_at', '>=', date('Y-m-d H:i:s', strtotime($created)));
                }
            }
            // search for the end date //
            if (request()->has('end_date')) {
                $end_date = request('end_date');
                if ($end_date != "") {
                    $query = $query->whereDate('transactions.created_at', '<=', date('Y-m-d H:i:s', strtotime($end_date)));
                }
            }

            if (request()->has('emailid')) {

                $emailid = request('emailid');
                if ($emailid != "") {
                    $query->where('registerusers.email', $emailid);
                }
            }
            if (request()->has('mobile')) {
                $mobile = request('mobile');
                if ($mobile != "") {
                    $query->where('registerusers.mobile', $mobile);
                }
            }
            if (request()->has('transaction_id')) {
                $transaction_id = request('transaction_id');
                if ($transaction_id != "") {
                    $query->where('transactions.transaction_id', $transaction_id);
                }
            }
            if (request()->has('type')) {
                $type = request('type');
                if ($type != "") {
                    if ($type == 'Deposited Cash') {
                        $query->where('transactions.type', $type);
                    } elseif ($type == 'Bonus Expired') {
                        $query->where('transactions.type', $type);
                    }
                    elseif ($type == 'Add Fund Adjustments') {
                        $query->where('transactions.type', $type);
                    }
                    elseif ($type == 'Special Bonus') {
                        $query->where('transactions.type', $type);
                    }
                    elseif ($type == 'Withdrawal Cancelled') {
                        $query->where('transactions.type', $type);
                    }
                    elseif ($type == 'Joined A Contest') {
                        $query->where('transactions.type', $type);
                    }
                    elseif ($type == 'Contest Cancelled') {
                        $query->where('transactions.type', $type);
                    }
                    elseif ($type == 'Won A Contest') {
                        $query->where('transactions.type', $type);
                    } else {
                        $query->where('transactions.type', 'LIKE', '%' . $type . '%');
                    }
                }
            }

            $data = $query->select('transactions.*', 'registerusers.email')->orderBy('id','desc')->get();
            // dd($data);
            $i = 1;
            $JsonFinal = array();
            if (!empty($data)) {
                foreach ($data as $fmatch) {
                    $matchkey = '';
                    if (!empty($fmatch->challengeid != 0)) {
                       // $keeey = DB::table('matchchallenges')->where('id', $fmatch->challengeid)->first();
                       $keeey = DB::table('joinedleauges')->where('challengeid', $fmatch->challengeid)->first(); 
                       if (!empty($keeey)) {
                            $matchkey = $keeey->matchkey;
                        }
                    }

                    $data = array(
                        $fmatch->userid,
                        $fmatch->email,
                        $fmatch->created_at,
                        //date('Y-m-d h:i:s a', strtotime($fmatch->created_at)),
                        //date('h:i:s a', strtotime($fmatch->created_at)),
                        $matchkey,
                        $fmatch->challengeid,
                        $fmatch->bonus_amt,
                        $fmatch->addfund_amt,
                        $fmatch->win_amt,
                        $fmatch->bal_comm_amt+$fmatch->get_commission,
                        $fmatch->win_amt + $fmatch->addfund_amt + $fmatch->bonus_amt + $fmatch->bal_comm_amt+$fmatch->get_commission,
                        $fmatch->cons_bonus,
                        $fmatch->cons_amount,
                        $fmatch->cons_win,
                        $fmatch->cons_comm,
                        $fmatch->cons_win + $fmatch->cons_amount + $fmatch->cons_bonus + $fmatch->cons_comm,
                        $fmatch->total_available_amt,
                        $fmatch->bal_bonus_amt,
                        $fmatch->transaction_id,

                        $fmatch->type,
                    );
                    $i++;
                    $JsonFinal[] = $data;
                }
            }
            $jsonFinal1 = json_encode(array('data' => $JsonFinal));
            echo $jsonFinal1;
            die;
        }
        return view('admin.analytics.transaction_report');
        // return view('registerusers.viewtransactions',compact('allplayers','data'));
    }

    public function viewprofite()
    {
        return view('admin.analytics.profite');
    }

    public function viewprofitetable(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        $columns = array(
            0 => 'id',
            1 => 'matchkey',
            2 => 'matchname',
            3 => 'startdate',
            4 => 'series',
            5 => 'totaljoined',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $query = DB::table('profitloss');
        $data = array();
        if (empty($request->input('search.value'))) {
            $totalTitles = $query->count();
            $totalFiltered = $totalTitles;
            $titles = $query->offset($start)->limit($limit)->orderBy($order, $dir)->get();
        } else {
            $search = $request->input('search.value');
            $totalTitles = $query->where('matchkey', 'LIKE', "%{$search}%")->orWhere('matchname', 'LIKE', "%{$search}%")->orWhere('totaljoined', 'LIKE', "%{$search}%")->count();
            $totalFiltered = $totalTitles;
            $titles = $query->where('matchkey', 'LIKE', "%{$search}%")->orWhere('matchname', 'LIKE', "%{$search}%")->orWhere('totaljoined', 'LIKE', "%{$search}%")->offset($start)->limit($limit)->orderBy($order, $dir)->get();
        }

        if (!empty($titles)) {
            $data = array();
            $count = 1;
            foreach ($titles as $value) {
                $nestedData['id'] = $count;
                $nestedData['matchkey'] = $value->matchkey;
                $nestedData['matchname'] = $value->matchname;
                $nestedData['startdate'] = $value->startdate;
                $nestedData['series'] = $value->series;
                $nestedData['totalunique'] = $value->uniqueusers;
                $nestedData['totaljoined'] = $value->totaljoined;
                $nestedData['totalrefund'] = $value->totalrefund;
                $nestedData['totalrefundamt'] = $value->totalrefundamt;
                $nestedData['totalentryfee'] = $value->totalentryfee;
                $nestedData['totalwin'] = $value->totalwin;
                $nestedData['actualentry'] = $value->actualentry;
                $nestedData['bonusenrtycount'] = $value->bonusenrtycount;
                $nestedData['bonusenrtyamt'] = $value->bonusenrtyamt;
                $nestedData['bonusused'] = $value->bonusused;
                $nestedData['moneyreceived'] = $value->moneyreceived;
                $nestedData['totalcp'] = $value->totalcp;
                $nestedData['proffitb'] = $value->proffitb - $value->totalcp;
                $nestedData['proffit'] = $value->proffit - $value->totalcp;
                $nestedData['margin'] = $value->margin;
                $nestedData['gst'] = $value->gst;
                $nestedData['netpay'] = $value->netpay;
                $nestedData['netpayper'] = $value->netpayper;
                $data[] = $nestedData;
                $count++;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalTitles),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    //public function updatereportdata(Request $request)
    //            if(!empty($ploss)){
    //             $proffit = $ploss->proffit - $newtotalcpdis;
    //             $gst = round($proffit * 18 / 100, 2);
    //             $netpay = round($proffit - $gst, 2);
    //             ///
    //             $netpay1 = $proffit - $gst;
    //             $totalrefundamt = DB::table('refunds')->where('matchkey', $resultid->matchkey)->select(DB::raw('sum(amount) as refamt'))->first();
    //             $totalentryfee = DB::table('matchchallenges')->where('matchchallenges.matchkey', $resultid->matchkey)->join('joinedleauges', 'joinedleauges.challengeid', '=', 'matchchallenges.id')->select(DB::raw('sum(entryfee) as entryamt'))->first();
    //             $actualentry = $totalentryfee->entryamt - $totalrefundamt->refamt;
    //             if ($netpay != 0 && $actualentry != 0) {
    //                 $netpayper = number_format($netpay1 / $actualentry * 100, 2);
    //             } else {
    //                 $netpayper = 0;
    //             }
    //            }
    //             DB::table('profitloss')->where('matchkey',$resultid->matchkey)->update(['totalcp' => $newtotalcpdis, 'gst' =>$gst, 'netpay' =>$netpay, 'netpayper' => $netpayper]);    
    //         }
    //     }
    //     return redirect()->back();
    // }
    public function updatereportdata(Request $request)
    {
        $ploss = '';
        $alldata = DB::table('listmatches')->join('series', 'series.id', '=', 'listmatches.series')->where('final_status', 'winnerdeclared')->select('series.name', 'listmatches.id', 'listmatches.short_name', 'listmatches.matchkey', 'listmatches.start_date')->get();
        foreach ($alldata as $value) {
            $check = DB::table('profitloss')->where('matchkey', $value->matchkey)->first();
            if (empty($check)) {
                $totaljoined = DB::table('joinedleauges')->where('matchkey', $value->matchkey)->select('id')->count();
                $totalrefund = DB::table('refunds')->where('matchkey', $value->matchkey)->select('id')->count();
                $totalrefundamt = DB::table('refunds')->where('matchkey', $value->matchkey)->select(DB::raw('sum(amount) as refamt'))->first();
                $totalentryfee = DB::table('matchchallenges')->where('matchchallenges.matchkey', $value->matchkey)->join('joinedleauges', 'joinedleauges.challengeid', '=', 'matchchallenges.id')->select(DB::raw('sum(entryfee) as entryamt'))->first();
                $totalwin = DB::table('finalresults')->where('matchkey', $value->matchkey)->select(DB::raw('sum(amount) as winamt'))->first();
                $actualentry = $totalentryfee->entryamt - $totalrefundamt->refamt;
                $matchkey = $value->matchkey;
                $finduserjoinedleauges = DB::table('joinedleauges')->where('joinedleauges.matchkey', $matchkey)->join('jointeam', 'jointeam.id', '=', 'joinedleauges.teamid')->join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')->join('registerusers', 'registerusers.id', '=', 'joinedleauges.userid')->orderBy('joinedleauges.challengeid', 'ASC')->where('matchchallenges.status', '!=', 'canceled')->select('joinedleauges.id', 'joinedleauges.userid', 'joinedleauges.challengeid')->get();
                $myval = 0;
                $count1 = 0;
                foreach ($finduserjoinedleauges as $val) {
                    $ch = DB::table('leaugestransactions')->where('matchkey', $matchkey)->where('user_id', $val->userid)->where('joinid', $val->id)->where('challengeid', $val->challengeid)->select('bonus')->first();
                    if (!empty($ch)) {
                        $myval = $myval + $ch->bonus;
                        if ($ch->bonus != 0) {
                            $count1++;
                        }
                    }
                }
                $finduserjoinedleauges11 = DB::table('joinedleauges')->where('joinedleauges.matchkey', $matchkey)->groupBy('userid')->get();
                $uniquecount = count($finduserjoinedleauges11);
                // echo"<pre>"; print_r($matchkey);
                // echo"<pre>"; print_r($uniquecount);
                $bonusenrtycount = $count1;
                $bonusenrtyamt = $myval;
                if ($actualentry != 0 && $bonusenrtyamt) {
                    $usedbonusper = round($bonusenrtyamt / $actualentry * 100, 2);
                } else {
                    $usedbonusper = 0;
                }
                $moneyreceived = $actualentry - $bonusenrtyamt;
                $proffitb = $actualentry - $totalwin->winamt;
                $proffit = $moneyreceived - $totalwin->winamt;
                if ($proffit != 0 && $actualentry != 0) {
                    $margin = number_format($proffit / $actualentry * 100, 2);
                } else {
                    $margin = 0;
                }
                // $gst = round($proffitb * 18 / 100, 2);
                // $netpay = round($proffit - $gst, 2);
                // $netpay1 = $proffit - $gst;
                // if ($netpay != 0 && $actualentry != 0) {
                //     $netpayper = number_format($netpay1 / $actualentry * 100, 2);
                // } else {
                //     $netpayper = 0;
                // }
                $nestedData['matchkey'] = $value->matchkey;
                $nestedData['matchname'] = $value->short_name;
                $nestedData['startdate'] = $value->start_date;
                $nestedData['series'] = $value->name;
                $nestedData['totaljoined'] = $totaljoined;
                $nestedData['totalrefund'] = $totalrefund;
                $nestedData['totalrefundamt'] = ($totalrefundamt->refamt != null || $totalrefundamt->refamt != '') ? $totalrefundamt->refamt : '0';
                $nestedData['totalentryfee'] = ($totalentryfee->entryamt != null || $totalentryfee->entryamt != '') ? $totalentryfee->entryamt : '0';
                $nestedData['totalwin'] = ($totalwin->winamt != null || $totalwin->winamt != '') ? $totalwin->winamt : '0';
                $nestedData['actualentry'] = $actualentry;
                $nestedData['bonusenrtycount'] = $bonusenrtycount;
                $nestedData['bonusenrtyamt'] = $bonusenrtyamt;
                $nestedData['bonusused'] = $usedbonusper;
                $nestedData['uniqueusers'] = $uniquecount;
                $nestedData['moneyreceived'] = $moneyreceived;
                $nestedData['proffitb'] = $proffitb;
                $nestedData['proffit'] = $proffit;
                $nestedData['margin'] = $margin;
                //$nestedData['gst'] = $gst;
                //$nestedData['netpay'] = $netpay;
                //$nestedData['netpayper'] = $netpayper;
                DB::table('profitloss')->insert($nestedData);
                
                DB::commit();
            }

        }
        $result = DB::table('profitloss')->get();
        if(!empty($result)){
            foreach($result as $resultid){
                $totalcp= DB::table('matchchallenges')->where('matchkey', $resultid->matchkey)->join('transactions', 'transactions.challengeid', '=', 'matchchallenges.id')->where('type', 'like', 'CP Commission%')->select(DB::raw('sum(amount) as totalcp'))->first();
                $totalcpdis = $totalcp->totalcp;
                $newtotalcpdis = round($totalcpdis,2);

                $ploss = DB::table('profitloss')->where('matchkey',$resultid->matchkey)->first();
               if(!empty($ploss)){
                $proffit = $ploss->proffit - $newtotalcpdis;
                $gst = round($proffit * 18 / 100, 2);
                $netpay = round($proffit - $gst, 2);
                ///
                $netpay1 = $proffit - $gst;
                $totalrefundamt = DB::table('refunds')->where('matchkey', $resultid->matchkey)->select(DB::raw('sum(amount) as refamt'))->first();
                $totalentryfee = DB::table('matchchallenges')->where('matchchallenges.matchkey', $resultid->matchkey)->join('joinedleauges', 'joinedleauges.challengeid', '=', 'matchchallenges.id')->select(DB::raw('sum(entryfee) as entryamt'))->first();
                $actualentry = $totalentryfee->entryamt - $totalrefundamt->refamt;
                if ($netpay != 0 && $actualentry != 0) {
                    $netpayper = number_format($netpay1 / $actualentry * 100, 2);
                } else {
                    $netpayper = 0;
                }
               }
                DB::table('profitloss')->where('matchkey',$resultid->matchkey)->update(['totalcp' => $newtotalcpdis, 'gst' =>$gst, 'netpay' =>$netpay, 'netpayper' => $netpayper]);    
            }
        }
        return redirect()->back();
    }
    public function viewcontestreport()
    {
        return view('admin.analytics.contestreport');
    }

    public function viewcontestreporttable(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        $columns = array(
            0 => 'id',
        );
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $query = DB::table('matchchallenges')->where('status', '!=', 'canceled')->groupBy('challenge_id')->where('joinedusers', '!=', '0');

        $data = array();
        if ($request->get('matchkey')) {
             $matchkey = $request->get('matchkey');
            if (!empty($matchkey)) {
                $query->where('matchkey', $matchkey);
            }

            $totalTitles = $query->count();
            $totalFiltered = $totalTitles;
            $titles = $query->offset($start)->limit($limit)->orderBy($order, $dir)->get();


            if (!empty($titles)) {
                $data = array();
                $count = 1;
                $countdata = 1;
                $usedfund = 0;
                $allowed = 0;
                $allowed1 = 0;
                $allowed2 = 0;

                foreach ($titles as $value) {
                    $usedfund = 0;
                    if ($value->is_running == 1) {
                        $countdata = DB::table('matchchallenges')->where('status', '!=', 'canceled')->where('joinedusers', '!=', '0')->where('matchkey', $matchkey)->where('challenge_id', $value->challenge_id)->count();
                    }
                    if ($value->entryfee == 0) {
                        $totalenrtyfee = $countdata * $value->joinedusers;
                    } else {
                        $totalenrtyfee = $countdata * $value->entryfee * $value->joinedusers;
                    }

                    if ($value->is_bonus == 1) {
                        if ($value->bonus_type == 'Amount') {
                            $allowed1 = $allowed1 + $value->bonus_percentage;
                        } else {
                            $myb = $value->bonus_percentage / $value->entryfee * 100;
                            $allowed2 = $allowed2 + $myb;
                        }
                        $allowed = $allowed1 + $allowed2;
                    }
                    $ch = DB::table('leaugestransactions')->join('joinedleauges', 'joinedleauges.id', '=', 'leaugestransactions.joinid')->where('leaugestransactions.matchkey', $matchkey)->where('leaugestransactions.challengeid', $value->challenge_id)->get();

                    if (!empty($ch)) {
                        foreach ($ch as $val) {
                            $usedfund = $usedfund + $val->bonus;
                        }
                    }


                    $myusedfund = $totalenrtyfee - $usedfund;
                    $totalwinning = $countdata * $value->win_amount;
                    $profitloss = $totalenrtyfee - $totalwinning;
                    if (!empty($profitloss) && !empty($totalenrtyfee)) {
                        $plmargin = number_format($profitloss / $totalenrtyfee * 100, 2);
                    } else {
                        $plmargin = 0;
                    }
                    $netprofit = $myusedfund - $totalwinning;
                    if (!empty($profitloss) && !empty($myusedfund)) {
                        $netplmargin = number_format($profitloss / $myusedfund * 100, 2);
                    } else {
                        $netplmargin = 0;
                    }
                    $gst = $profitloss * 18 / 100;
                    $purepl = $netprofit - $gst;
                    if (!empty($purepl) && !empty($totalenrtyfee)) {
                        $netmargin = number_format($purepl / $totalenrtyfee * 100, 2);
                    } else {
                        $netmargin = 0;
                    }


                    $nestedData['id'] = $count;
                    $nestedData['matchkey'] = $value->matchkey;
                    $nestedData['contest_name'] = 'WIN' . $value->win_amount;
                    $nestedData['repetation'] = $countdata;
                    $nestedData['entry_fee'] = $value->entryfee;
                    $nestedData['win_amt'] = $value->win_amount;
                    $nestedData['joined_users'] = $value->joinedusers;
                    $nestedData['max_users'] = $value->maximum_user;
                    $nestedData['isbonus'] = $value->is_bonus;
                    $nestedData['isconfirm'] = $value->confirmed_challenge;
                    $nestedData['totalentryfee'] = $totalenrtyfee;
                    $nestedData['allowedbonus'] = $allowed;
                    $nestedData['usedbonusamt'] = $usedfund;
                    $nestedData['usedfund'] = $myusedfund;
                    $nestedData['totalwinamt'] = $totalwinning;
                    $nestedData['profitlose'] = $profitloss;
                    $nestedData['plmargin'] = $plmargin;
                    $nestedData['netprofit'] = $netprofit;
                    $nestedData['netplmargin'] = $netplmargin;
                    $nestedData['gst'] = $gst;
                    $nestedData['netmargin'] = $netmargin;
                    $data[] = $nestedData;
                    $count++;
                }
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalTitles),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    public function viewreferreport()
    {
        return view('admin.analytics.referreport');
    }

    public function viewreferreporttable(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        $columns = array(
            0 => 'afflink.id',
            1 => 'email',
            2 => 'mobile',
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $query = DB::table('registerusers')->join('afflink', 'afflink.userid', '=', 'registerusers.id')->select('afflink.*', 'registerusers.mobile', 'registerusers.email', 'registerusers.refercode');

        $data = array();

        $totalTitles = $query->count();
        $totalFiltered = $totalTitles;
        $titles = $query->offset($start)->limit($limit)->orderBy($order, $dir)->get();


        if (!empty($titles)) {
            $data = array();
            $count = 1;
            $countdata = 1;
            $usedfund = 0;
            $allowed = 0;
            $allowed1 = 0;
            $allowed2 = 0;

            foreach ($titles as $value) {

                $trefer = DB::table('registerusers')->where('refer_id', $value->userid)->select('id')->count();
                $lll = base64_encode(serialize($value->userid));
                $nestedData['id'] = $count;
                $nestedData['userid'] = $value->userid;
                $nestedData['emailid'] = $value->email;
                $nestedData['mobile'] = $value->mobile;
                $nestedData['refer'] = $value->refercode;
                $nestedData['trefer'] = $trefer;
                $nestedData['jdate'] = $value->created_at;
                $nestedData['userclick'] = $value->userclick;
                $nestedData['registerclick'] = $value->registerclick;
                $nestedData['appclick'] = $value->appclick;
                $nestedData['invitelink'] = 'https://sportsinning.com/register?getuserid=' . $lll;
                $data[] = $nestedData;
                $count++;
            }
        }


        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalTitles),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    public static function generatereferralCode($username)
    {
        $refercode = $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $refercode = '';
        $max = strlen($characters) - 1;
        for ($i = 0; $i < 4; $i++) {
            $refercode .= $characters[mt_rand(0, $max)];
        }
        $charcode = strtoupper(substr($username, 0, 3));
        $refer_code = $charcode . $refercode;
        $findifExist = DB::table('registerusers')->where('refercode', $refer_code)->count();
        if ($findifExist == 0) {
            return $refer_code;
        } else {
            return $refer_code . rand(00, 99);
        }
    }
    // public function duplicateentry(){
    //     $duplicates = DB::table('registerusers')
    //     ->select('refercode', DB::raw('COUNT(*) as `count`'))
    //     ->groupBy('refercode')
    //     ->having('count', '>', 1)
    //     ->get();
    //     // echo '<pre>';print_r($duplicates);die;
    //     foreach($duplicates as $val){
    //         $duplsicates= DB::table('registerusers')->where('refercode',$val->refercode)->select('refercode','id','team')->get();
    //         if(!empty($duplsicates)){
    //              foreach($duplsicates as $vals){
    //                 $update['refercode'] =  'MY11'.$this->generatereferralCode($vals->team);
    //                 DB::table('registerusers')->where('id',$vals->id)->update($update);
    //              }
    //         }
    //     }
    //     echo '<pre>';print_r($duplicates);die;
    // }
    public function extrafunding()
    {
        return view('admin.analytics.extrafunding');
    }
        
    public function exttrafundingreport_table()
    {
        $query = DB::table('transactions')->join('paymentprocess','transactions.transaction_id','=','paymentprocess.orderid')->select('transactions.userid','transactions.type','transactions.transaction_id','transactions.transaction_by','paymentprocess.amount as amount','transactions.paymentstatus','transactions.addfund_amt','transactions.created_at')->where('transactions.type','Deposited Cash');
        $data = $query->orderBy('transactions.id','desc')->limit(10)->get();
        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                $data = array(
                    $fmatch->userid,
                    $fmatch->type,
                    $fmatch->transaction_id,
                    $fmatch->transaction_by,
                    $fmatch->amount,
                    $fmatch->paymentstatus,
                    $fmatch->addfund_amt,
                    $fmatch->created_at,
                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }


    public function newexttrafundingreport_table()
    {
        
        $query = DB::table('transactions')->join('paymentprocess','transactions.transaction_id','=','paymentprocess.orderid')->select('transactions.userid','transactions.type','transactions.transaction_id','transactions.transaction_by','paymentprocess.amount as amount','transactions.paymentstatus','transactions.addfund_amt','transactions.created_at')->where('transactions.type','Deposited Cash');
        if (request()->has('start') && request()->has('end')) {
            $start = request('start');
            $end = request('end');
            $sdate =  date('Y-m-d h:i:s', strtotime($start));
            $edate =  date('Y-m-d h:i:s', strtotime($end));
            if ($sdate != "" && $edate != "") {
                $query->whereBetween('transactions.created_at', [$sdate, $edate]);
            }
        }
        $data = $query->get();
        return view('admin.analytics.newexttrafundingreport', compact('data'));
    }
    public function extrafundingreportdownload(Request $request){
        
        $output1 = "";
        $output1 .= '"User ID",';
        $output1 .= '"Type",';
        $output1 .= '"Transaction Id",';
        $output1 .= '"Gateway Amount",';
        $output1 .= '"Payment Status",';
        $output1 .= '"Addfund Amount",';
        $output1 .= '"Date",';
        $output1 .= "\n";
        
        $query = DB::table('transactions')->join('paymentprocess','transactions.transaction_id','=','paymentprocess.orderid')->select('transactions.userid','transactions.type','transactions.transaction_id','transactions.transaction_by','paymentprocess.amount as amount','transactions.paymentstatus','transactions.addfund_amt','transactions.created_at')->where('transactions.type','Deposited Cash');
        $getlist = array();
        if (request()->has('start')) {
            $start = request('start');
            $sdate =  date('Y-m-d h:i:s', strtotime($start));
            if ($sdate != "") {
                $query->where('transactions.created_at', 'like', $sdate.'%');
            }
        }
        $getlist = $query->get();
        if (!empty($getlist)) {
            $totalbonusget = 0;
            $totalbalanceget = 0;
            $totalwiningget = 0;
            $totaligst = 0;
            $totalcgst = 0;
            $totalsgst = 0;
            foreach ($getlist as $fmatch) {
                $output1 .= '"' . $fmatch->userid. '",';
                $output1 .= '"' . $fmatch->type . '",';
                $output1 .= '"' . $fmatch->transaction_id . '",';
                $output1 .= '"' . $fmatch->amount . '",';
                $output1 .= '"' . $fmatch->paymentstatus . '",';
                $output1 .= '"' . $fmatch->addfund_amt . '",';
                $output1 .= '"' . $fmatch->created_at . '",';
                $output1 .= "\n";
            }
        }
        $filename = "extrafunding.csv";
        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename=' . $filename);
        echo $output1;
        exit;
    }
    public function rmvfrmgst(Request $request){
        $mtchkey = $request->matchkey;
        if(!empty($mtchkey)){
            DB::table('gstreport')->where('matchkey', $mtchkey)->delete();
            DB::table('profitloss')->where('matchkey', $mtchkey)->delete();
            DB::table('contest_profit_report')->where('matchkey', $mtchkey)->delete();
            DB::table('joinedleauges')->where('matchkey', $mtchkey)->delete();
            DB::table('joininfo')->where('matchkey', $mtchkey)->delete();
            DB::table('jointeam')->where('matchkey', $mtchkey)->delete();
            DB::table('listmatches')->where('matchkey', $mtchkey)->delete();
            DB::table('matchchallenges')->where('matchkey', $mtchkey)->delete();
            DB::table('matchplayers')->where('matchkey', $mtchkey)->delete();
            DB::table('leaugestransactions')->where('matchkey', $mtchkey)->delete();
            DB::table('matchpricecards')->where('matchkey', $mtchkey)->delete();
            DB::table('result_points')->where('matchkey', $mtchkey)->delete();
            DB::table('result_matches')->where('matchkey', $mtchkey)->delete();
            Session::flash('message', 'Deleted Successfully.!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('gstreport');
        }else{
            Session::flash('message', 'Please enter matchkey.!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('gstreport');
        }
    }
    public function rmvfrmprftloss(Request $request){
        $mtchkey = $request->matchkey;
        if(!empty($mtchkey)){
            DB::table('gstreport')->where('matchkey', $mtchkey)->delete();
            DB::table('profitloss')->where('matchkey', $mtchkey)->delete();
            DB::table('joinedleauges')->where('matchkey', $mtchkey)->delete();
            DB::table('joininfo')->where('matchkey', $mtchkey)->delete();
            DB::table('jointeam')->where('matchkey', $mtchkey)->delete();
            DB::table('listmatches')->where('matchkey', $mtchkey)->delete();
            DB::table('matchchallenges')->where('matchkey', $mtchkey)->delete();
            DB::table('matchplayers')->where('matchkey', $mtchkey)->delete();
            DB::table('contest_profit_report')->where('matchkey', $mtchkey)->delete();
            Session::flash('message', 'Deleted Successfully.!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->action('AnalyticsController@profitloss');
        }else{
            Session::flash('message', 'Please enter matchkey.!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->redirect('AnalyticsController@profitloss');
        }
    }
    // Generate Contest Profit
    public function gnrtCstprft(Request $request){
        $mtchkey = $request->matchkey;
        $level1contestprofit = 0;
        $level2contestprofit = 0;
        $level3contestprofit = 0;               
        $contestProfitPerUser =0;
        $teamname = '';
        $teamname1 = '';
        $teamname2 = '';
        $matchshrtname = '';
        $thisusercomm1 = '';
        $thisusercomm2 = '';
        $thisusercomm3 = '';
        if(!empty($mtchkey)){
            $listmatches = DB::table('listmatches')->where('con_prf', '0')
            ->where('status', 'completed')->where('launch_status', 'launched')->where('second_inning','0')
            ->where('final_status', 'winnerdeclared')->where('matchkey', $mtchkey)->select('matchkey','short_name')->first();
            if(!empty($listmatches)){
                    $matchkey = $listmatches->matchkey;
                    $matchshrtname = $listmatches->short_name;
                    $dasts['con_prf'] = 1;
                    DB::table('listmatches')->where('matchkey',$matchkey)->update($dasts);
                    $matchchallenges = DB::table('matchchallenges')->where('matchkey',$matchkey)->where('status','!=','canceled')->get(); 
                    if(!empty($matchchallenges)){
                        foreach($matchchallenges as $val2){
                    $joinedleauges = DB::table('joinedleauges')->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')->where('joinedleauges.matchkey',$matchkey)->where('joinedleauges.challengeid',$val2->id)
                    ->select('joinedleauges.userid','matchchallenges.win_amount','matchchallenges.joinedusers','matchchallenges.entryfee')->join('jointeam','jointeam.id','=','joinedleauges.teamid')->get();
                    if(!empty($joinedleauges)){
                        foreach ($joinedleauges as $value)
                        {         
                        $a=0;   
                        $used_bonus_amt = DB::table('transactions')->where('challengeid',$val2->id)->select(DB::raw("SUM(cons_bonus) as cons_bonus"))->first();
                        $a = $a + $used_bonus_amt->cons_bonus;
                        $challangeid = $val2->id;
                        $total_amt_received=$value->entryfee*$value->joinedusers;
                        $amountrecevie = $total_amt_received - $a;
                        $marginamt = $amountrecevie - $value->win_amount;
                        $contesttotaljoineduser = $value->joinedusers;
                        $contestProfitPerUser = $marginamt/$contesttotaljoineduser;
                    if($contestProfitPerUser > 0){  
                    // $level1contestprofit = ($contestProfitPerUser * 30)/100;
                    // $level2contestprofit = ($contestProfitPerUser * 10)/100;
                    // $level3contestprofit = ($contestProfitPerUser * 5)/100;
                    $referralcomm =  Referral::first(); 
                    if(!empty($referralcomm)){
                    $level1contestprofit = ($contestProfitPerUser * $referralcomm->fstref)/100;
                    $level2contestprofit = ($contestProfitPerUser * $referralcomm->scndref)/100;
                    $level3contestprofit = ($contestProfitPerUser * $referralcomm->thrdref)/100;
                    }
    
                    $registeruserdetails = DB::table('registerusers')->where('id', $value->userid)->first();
                    if(!empty($registeruserdetails)){
                    $level1rferid = $registeruserdetails->refer_id;
                    $teamname =     $registeruserdetails->team;
                        $refmoney = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')->where('userid', $level1rferid)->where('status','success')->get();
                        $registeruserdetails12 = DB::table('registerusers')->where('id', $level1rferid)->first();  
                        $referal11 = RegisteredUser::where('refer_id',$level1rferid)->pluck('id');
                        $activerefral1 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
                        ->whereIn('userid', $referal11)
                        ->where('status','success')
                        ->where('amount','>=', 100)
                        ->distinct()
                        ->count('userid');
                        if((!empty($refmoney)) && (!empty($registeruserdetails12)) && ($activerefral1 >= 5)){
                            foreach($refmoney as $refralmoney){
                                $sumofamount = $refralmoney->amount;
                            }
                            if($sumofamount >= 100 && $registeruserdetails12->IsComm == 1){
                                $refral1user = UserBalance::where('user_id', $level1rferid)->first();
                                $newcommission1 =  $refral1user->commission; 
                                $thisusercomm1 =   UserReferral::where('userid',$level1rferid)->first();
                                if(!empty($thisusercomm1)){
                                    $level1contestprofit = ($contestProfitPerUser*$thisusercomm1->fstref)/100;
                                }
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
                                $datatr['created_at'] = date('Y-m-d H:i:s');
                                $datatr['challengeid'] = $val2->id;
                                $datatr['matchkey'] = $matchshrtname;
                                $datatr['team'] = $teamname;
                                DB::table('transactions')->insert($datatr);
                                //notifications entry//
                                $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                                $datanot['userid'] = $level1rferid;
                                DB::table('notifications')->insert($datanot);
                            }
                        } 
                    $referal2 = RegisteredUser::where('id',$level1rferid)->first();
                    if(!empty($referal2)){
                    $referal2id = $referal2->refer_id;
                    $teamname1 =  $referal2->team;
                        $referal21 = RegisteredUser::where('refer_id',$referal2id)->pluck('id');
                        $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
                        ->whereIn('userid', $referal21)
                        ->where('status','success')
                        ->where('amount','>=', 100)
                        ->distinct()
                        ->count('userid');
                        $registeruserdetails122 = DB::table('registerusers')->where('id', $referal2id)->first();
                            if(!empty($registeruserdetails122)){
                                if($activerefral >=10 && $registeruserdetails122->IsComm == 1){
                                    $refral2user = UserBalance::where('user_id', $referal2id)->first();
                                    if(!empty($refral2user)){
                                    $newcommission2 =  $refral2user->commission; 
                                    $thisusercomm2 =   UserReferral::where('userid',$referal2id)->first();
                                    if(!empty($thisusercomm2)){
                                        $level2contestprofit = ($contestProfitPerUser*$thisusercomm2->scndref)/100;
                                    }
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
                                    $datatr['created_at'] = date('Y-m-d H:i:s');
                                    $datatr['challengeid'] = $val2->id;
                                    $datatr['matchkey'] = $matchshrtname;
                                    $datatr['team'] = $teamname1;
                                    DB::table('transactions')->insert($datatr);
                                    //notifications entry//
                                    $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                                    $datanot['userid'] = $referal2id;
                                    DB::table('notifications')->insert($datanot);
                                }
                            }
                        }
                
                        $referal3 = RegisteredUser::where('id',$referal2id)->first();
                        if(!empty($referal3)){
                            $referal23id = $referal3->refer_id;
                            $teamname2 = $referal3->team;
                            $referal31 = RegisteredUser::where('refer_id',$referal23id)->pluck('id');
                            $activerefral3 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
                            ->whereIn('userid', $referal31)
                            ->where('status','success')
                            ->where('amount','>=', 100)
                            ->distinct()
                            ->count('userid');
                            $registeruserdetails123 = DB::table('registerusers')->where('id', $referal23id)->first();
                            if(!empty($registeruserdetails123)){
                            if($activerefral3 >=20 && $registeruserdetails123->IsComm == 1){ 
                                $refral3user = UserBalance::where('user_id', $referal23id)->first();
                                if(!empty($refral3user)){
                                $newcommission3 =  $refral3user->commission;
                                $thisusercomm3 =   UserReferral::where('userid',$referal23id)->first();
                                if(!empty($thisusercomm3)){
                                    $level3contestprofit = ($contestProfitPerUser*$thisusercomm3->thrdref)/100;
                                }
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
                                $datatr['created_at'] = date('Y-m-d H:i:s');
                                $datatr['challengeid'] = $val2->id;
                                $datatr['matchkey'] = $matchshrtname;
                                $datatr['team'] = $teamname2;
                                DB::table('transactions')->insert($datatr);
                               
                                //notifications entry//
                                $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                                $datanot['userid'] = $referal23id;
                                DB::table('notifications')->insert($datanot);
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
        }
       return redirect()->back()->with("Contest Profit Distributed");
    }
    //
    public function uploadgstcsv(Request $request){
        $thisuser = '';
        $tdata = array();
            $file = $request->file('file');
            if ($file != null ){
            // File Details 
            $filename = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $tempPath = $file->getRealPath();
            $fileSize = $file->getSize();
            $mimeType = $file->getMimeType();
                // File upload location
                $location = 'public';
      
                // Upload file
                $file->move($location,$filename);
      
                // Import CSV to Database
                $filepath = public_path($location."/".$filename);
      
                // Reading file
                $file = fopen($filepath,"r");
      
                $importData_arr = array();
                $i = 0;
      
                while (($filedata = fgetcsv($file, 1000, ",")) !== FALSE) {
                   $num = count($filedata );
                   
                   // Skip first row (Remove below comment if you want to skip the first row)
                   if($i == 0){
                      $i++;
                      continue; 
                   }
                   for ($c=0; $c < $num; $c++) {
                      $importData_arr[$i][] = $filedata [$c];
                   }
                   $i++;
                }
                fclose($file);
                // Insert to MySQL database
                foreach($importData_arr as $importData){
                  $uid =    $importData[0];
                  $insertData = array(
                     "matchKey" => $uid);
                     
                 //$thisuser = DB::table('gstMatchky')->first();
                  //if (!empty($thisuser)) {
                      //DB::table('gstMatchky')->update($insertData);
                     // } else{
                          DB::table('gstMatchky')->insert($insertData);
                   //}
                 }    
                }
                //message show//
           Session::flash('message', 'GST report uploaded successfully!');
           Session::flash('alert-class', 'alert-success');
           return redirect('/main-admin/gstreport');
    }

    public function deleteGstCSV(){
        DB::table('gstreport')->delete();
        DB::table('gstMatchky')->delete();
        //message show//
        Session::flash('message', 'GST report uploaded successfully!');
        Session::flash('alert-class', 'alert-success');
        return redirect('/main-admin/gstreport');  
    }

}

?>
