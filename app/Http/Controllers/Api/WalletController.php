<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use App\UserBalance;
use App\FinalResult;
use App\JoinedLeauge;
use App\ListMatch;
use Auth;
use Carbon\Carbon;
use Log;
use App\Userprofilestat;


class WalletController extends Controller
{
    public function myWalletDetails(Request $request)
    {
        $variable1 = "myWalletDetails";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $getuserid = $request->user()->id;
        $findlastow = UserBalance::whereuser_id($getuserid)->first();
        if (!empty($findlastow)) {
            $Json[0]['balance'] = round($findlastow->balance, 2);
            $Json[0]['winning'] = round($findlastow->winning, 2);
            $Json[0]['bonus'] = round($findlastow->bonus, 2);
            $Json[0]['commission'] = round($findlastow->commission, 2);
            $totalamount = $Json[0]['balance'] + $Json[0]['winning'] + $Json[0]['bonus'];
            $Json[0]['totalamount'] = round($totalamount, 2);
            // to get the total joined contest//
           // $alltotal = JoinedLeauge::with('listMatchesFullDetails')->whereuserid($getuserid)->get();
            $totalcon = Userprofilestat::where('userid',$getuserid)->first();
            if(!empty($totalcon)){
                $Json[0]['totaljoinedcontest'] = $totalcon->totalcontest;
                $Json[0]['totaljoinedseries'] = $totalcon->totalsereis;
                $Json[0]['totaljoinedmatches'] = $totalcon->totalmatches;
                }
            else{
                $Json[0]['totaljoinedcontest'] = 0;
                $Json[0]['totaljoinedseries'] = 0;
                $Json[0]['totaljoinedmatches'] = 0;
            }
            // $Json[0]['totaljoinedcontest'] = $alltotal->groupBy('challengeid')->count('id');
            
            // // to get the list of total matches //
            // $Json[0]['totaljoinedmatches']  = $alltotal->groupBy('matchkey')->count('matchkey');

            // // to get the list of total series //
            // $Json[0]['totaljoinedseries'] = $alltotal->pluck('listMatchesFullDetails')->groupBy('series')->count();
            // // get total amount won //
            $findwinchallenge = FinalResult::whereuserid($getuserid)->select('amount')->get();
            if (!empty($findwinchallenge)) {
                $totalwon = $findwinchallenge->where('amount','!=','0')->sum('amount');
                $Json[0]['totalamountwon'] = $totalwon;
                $Json[0]['totalwoncontest'] = FinalResult::where('userid', $getuserid)->distinct('challengeid')->count();
            } else {
                $Json[0]['totatotalamountwonlwon'] = 0;
            }
            
        } else {
            $Json[0]['balance'] = 0;
            $Json[0]['winning'] = 0;
            $Json[0]['bonus'] = 0;
            $Json[0]['totalamount'] = 0; 
            $Json[0]['commission'] = 0;
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }

}
