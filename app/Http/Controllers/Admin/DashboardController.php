<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class DashboardController extends Controller
{
    public function index(){
        return view('admin.dashboards.main');
    }
    public function crckt(){
        $alldata = DB::table('dashboardstable')->first();
        return view('admin.dashboards.index',compact('alldata'));
    }
    public function football(){
        $alldata = DB::table('dashboardstable')->first();
        return view('dashboards.football',compact('alldata'));
    }
    public function refdash(){
        $users = DB::table('registerusers')->select('id')->count();
        $pan = DB::table('pancard')->where('status','=',0)->select('id')->count();
        $vpan = DB::table('pancard')->where('status','=',1)->select('id')->count();
        $bank = DB::table('bank')->join('registerusers','registerusers.id','=','bank.userid')->where('registerusers.pan_verify',1)->where('bank.status','=',0)->select('bank.id')->count();
        $vbank = DB::table('bank')->join('registerusers','registerusers.id','=','bank.userid')->where('registerusers.pan_verify',1)->where('bank.status','=',1)->select('bank.id')->count();
        $withdraw = DB::table('withdraw')->where('status','=',0)->select('id')->count();
        $datawithdrawamt = DB::table('withdraw')->where('status','=',0)->select(DB::raw('sum(amount) as toamt'))->first();
        $matches = DB::table('listmatches')->select('id')->count();
        $teams = DB::table('teams')->select('id')->count();
        $players = DB::table('players')->select('id')->count();
        $leauges = DB::table('challenges')->select('id')->count();
        $amt_recevied = DB::table('transactions')->where('type','Deposited Cash')->select(DB::raw('sum(addfund_amt) as totamt'))->first();
        $amt_bonus = DB::table('transactions')->select(DB::raw('sum(cons_bonus) as totbonus'))->first();
        $affiliate_recevied = DB::table('transactions')->where('type','LIKE','%affiliate%')->select(DB::raw('sum(amount) as totamt'))->first();
        $mytbonus = DB::table('transactions')->where('type','LIKE','%bonus%')->where('type','!=','Bonus Expired')->select(DB::raw('sum(amount) as mytotamt'))->first();
        $amt_withdraw = DB::table('withdraw')->where('status','=','1')->select(DB::raw('sum(amount) as mywinamt'))->first();
        $rew_bonus = DB::table('rewards_bonus')->select('id')->count();
        //$app_download = DB::table('androidappid')->select('id')->count();
        $app_download = DB::table('registerusers')->whereNotNull('device_id')->count();
        $fdepComm= DB::table('transactions')->where('type','1st Deposit Bonus')->select(DB::raw('sum(amount) as totamt'))->first();
        $afcomffl= DB::table('transactions')->where('type','Affiliate Commission From  First level')->select(DB::raw('sum(amount) as totamt'))->first();
        $afcomffl2= DB::table('transactions')->where('type','Affiliate Commission From  Second level')->select(DB::raw('sum(amount) as totamt'))->first();
        $afcomffl3= DB::table('transactions')->where('type','Affiliate Commission From  Third level')->select(DB::raw('sum(amount) as totamt'))->first();
        $tafcomm = round($afcomffl->totamt + $afcomffl2->totamt + $afcomffl3->totamt,2);
        $totwin = DB::table('userbalances')->select(DB::raw('sum(winning) as winning'))->first();
        $totcomm = DB::table('userbalances')->select(DB::raw('sum(commission) as commission'))->first();
        $totunutilise = DB::table('userbalances')->select(DB::raw('sum(balance) as balance'))->first();

        $totcp1= DB::table('transactions')->where('type','CP Commission From  First level')->select(DB::raw('sum(amount) as totamt'))->first();
        $totcp2= DB::table('transactions')->where('type','CP Commission From  Second level')->select(DB::raw('sum(amount) as totamt'))->first();
        $totcp3= DB::table('transactions')->where('type','CP Commission From  Third level')->select(DB::raw('sum(amount) as totamt'))->first();
        $totcp = round($totcp1->totamt + $totcp2->totamt + $totcp3->totamt,2);
        $insda['users'] = $users;
        $insda['panreq'] = $pan;
        $insda['panver'] = $vpan;
        $insda['bankreq'] = $bank;
        $insda['bankver'] = $vbank;
        $insda['withreq'] = $withdraw;
        $insda['withamt'] = $datawithdrawamt->toamt;
        $insda['tmatches'] = $matches;
        $insda['teams'] = $teams;
        $insda['players'] = $players;
        $insda['leauges'] = $leauges;
        $insda['amt_recevied'] = round($amt_recevied->totamt,2);
        $insda['mywinamt'] = $amt_withdraw->mywinamt;
        $insda['amt_bonus'] = round($amt_bonus->totbonus,2);
        $insda['rew_bonus'] = $rew_bonus;
        $insda['app_download'] = $app_download;
        $insda['affiliate_recevied'] = round($affiliate_recevied->totamt,2);
        $insda['totalbonus'] = round($mytbonus->mytotamt,2);
        $insda['afcomffl'] = round($fdepComm->totamt,2);
        $insda['tafcomm'] = $tafcomm;
        $insda['totwin'] = round($totwin->winning,2);
        $insda['totcomm'] = round($totcomm->commission,2);
        $insda['totunutilise'] = round($totunutilise->balance,2);
        $insda['totcp'] = $totcp;
    //  echo "<pre/>"; print_r($insda); exit;
        $checkdash = DB::table('dashboardstable')->first();
        if(!empty($checkdash)){
            DB::table('dashboardstable')->update($insda);
        }else{
            DB::table('dashboardstable')->insert($insda);
        }
        //  echo "hi Done"; exit;
        return redirect()->back();
    }

    public function allabout(){
        $query = DB::table('transactions')->where('type','Deposited Cash');
        if (request()->has('start_date')) {
            $start_date = request('start_date');
            if ($start_date != "") {
                $start_date = date('Y-m-d H:i:s', strtotime($start_date));
            }
        }else{
        $dayAgo = 1; 
        $start_date = Carbon::now()->subDays($dayAgo);
        }
        if (request()->has('end_date')) {
            $end_date = request('end_date');
            if ($end_date != "") {
                $end_date = date('Y-m-d H:i:s', strtotime($end_date));
            }
        }
        else{
        $end_date = Carbon::now()->toDateString();
        }

        if ($start_date > $end_date) {
            Session::flash('message', 'Start_date should be less than End_Date');
            Session::flash('alert-class', 'alert-danger');
            $getlist = $query->orderBY('end_date', 'DESC')->paginate(50);
            return view('series.viewseries')->with('getlist', $getlist);
        }
        dd($end_date);
        $totaldeposit = $query->whereBetween('created_at', [$start_date, $end_date])->select(DB::raw('SUM(amount) AS totldpst'))->toSql();
        return view('allabout.allabout')->with('totaldeposit', $totaldeposit);
    }
}
