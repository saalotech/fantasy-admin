<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\RegisteredUser;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;
use Auth;
use App\UserBalance;
use App\Paymentprocess;
use DB;
use App\FinalResult;
use App\Http\Controllers\ApiController;
use App\Referral;
use App\UserReferral;


// naming conventions yaar EmailJob--yes
class ConProfitjob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public  $fpusk;
    public $matchkey;
    public function __construct()
    {
        
    }
    public function handle(){  
        try{
            // Commission Amount
            $level1contestprofit = 0;
            $level2contestprofit = 0;
            $level3contestprofit = 0;
            $contestProfitPerUser =0;
            $referralcomm = '';
            $thisusercomm1 = '';
            $thisusercomm2 = '';
            $thisusercomm3 = '';
            $teamname = '';
            $teamname1 = '';
            $teamname2 = '';
            $listmatches = DB::table('listmatches')->where('final_status','IsClosed')->orWhere('status','completed')->where('con_prf','==', '0')->select('matchkey')->get();
            if(!empty($listmatches)){
            foreach($listmatches as $listmatchesdata){
                $matchkey = $listmatchesdata->matchkey;
            
                $matchchallenges = DB::table('matchchallenges')->where('matchkey',$matchkey)->where('marathon','!=',1)->where('status','!=','canceled')->groupBy('matchkey')->get(); 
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
                $referralcomm =  Referral::first(); 
                if(!empty($referralcomm)){
                $level1contestprofit = ($contestProfitPerUser * $referralcomm->fstref)/100;
                $level2contestprofit = ($contestProfitPerUser * $referralcomm->scndref)/100;
                $level3contestprofit = ($contestProfitPerUser * $referralcomm->thrdref)/100;
                }
                $registeruserdetails = DB::table('registerusers')->where('id', $value->userid)->first();
                if(!empty($registeruserdetails)){
                $level1rferid = $registeruserdetails->refer_id;
                $teamname = $registeruserdetails->team;
                    $refmoney = Paymentprocess::select(DB::raw("SUM(amount) as amount"))->where('userid', $level1rferid)->where('status','success')->get();
                    
                    if(!empty($refmoney)){
                        foreach($refmoney as $refralmoney){
                            $sumofamount = $refralmoney->amount;
                        }
                        if($sumofamount >= 100){
                            $refral1user = UserBalance::where('user_id', $level1rferid)->first();
                            
                            $newcommission1 =  $refral1user->commission; 
                            $thisusercomm1 =   UserReferral::where('userid',$refralid)->first();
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
                            $datatr['transactiondate'] = date('Y-m-d');
                            $datatr['challengeid'] = $val2->id;
                            $datatr['total_available_amt'] = $refral1user->commission+$refral1user->balance+$refral1user->winning+$refral1user->bonus+$level1contestprofit;
                            $datatr['bal_comm_amt'] = round($level1contestprofit,4);
                            $datatr['bal_bonus_amt'] = $refral1user->bonus;
                            $datatr['matchkey'] = $matchkey;
                            $datatr['team'] = $teamname;
                            DB::table('transactions')->insert($datatr);
                            $dasts['con_prf'] = 1;
                            DB::table('listmatches')->where('matchkey',$matchkey)->update($dasts);
                            //notifications entry//
                            // $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                            // $datanot['userid'] = $level1rferid;
                            // DB::table('notifications')->insert($datanot);
                            $users =  Userstat::where('userid', $level1rferid)->first();
                            if(!empty($users)){
                                 $userafcomfirst = $users->fstlvlcnf;
                                 $userafcomfirstn['fstlvlcnf'] = $userafcomfirst + round($level1contestprofit,2);
                                 Userstat::where('userid', $level1rferid)->update($userafcomfirstn['fstlvlcnf']);
                            }
                            else{
                                $data['userid'] = $level1rferid;
                                $data['fstlvlcnf'] = round($level1contestprofit,2);
                                Userstat::insert($data);
                            }
                            
                        }
                    } 
                } 

                $referal2 = RegisteredUser::where('id',$level1rferid)->first();
                if(!empty($referal2)){
                $referal2id = $referal2->refer_id;
                $teamname1 = $referal2->team;
                    $referal21 = RegisteredUser::where('refer_id',$referal2id)->pluck('id');
                    $activerefral = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
                    ->whereIn('userid', $referal21)
                    ->where('status','success')
                    ->where('amount','>=', 100)
                    ->distinct()
                    ->count('userid');
                   
                    if($activerefral >=5){
                        $refral2user = UserBalance::where('user_id', $referal2id)->first();
                        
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
                        $datatr['transactiondate'] = date('Y-m-d');
                        $datatr['challengeid'] = $val2->id;
                        $datatr['total_available_amt'] = $refral2user->commission+$refral2user->balance+$refral2user->winning+$refral2user->bonus+$level2contestprofit;
                        $datatr['bal_comm_amt'] = round($level2contestprofit,4);
                        $datatr['bal_bonus_amt'] = $refral2user->bonus;
                        $datatr['matchkey'] = $matchkey;
                        $datatr['team'] = $teamname1;
                        DB::table('transactions')->insert($datatr);
                        $dasts['con_prf'] = 1;
                        DB::table('listmatches')->where('matchkey',$matchkey)->update($dasts);
                        //notifications entry//
                        // $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                        // $datanot['userid'] = $referal2id;
                        // DB::table('notifications')->insert($datanot);
                        $users =  Userstat::where('userid', $referal2id)->first();
                            if(!empty($users)){
                                 $userafcomfirst = $users->scndlvlcnf;
                                 $userafcomfirstn['scndlvlcnf'] = $userafcomfirst + round($level2contestprofit,2);
                                 Userstat::where('userid', $referal2id)->update($userafcomfirstn['scndlvlcnf']);
                            }
                            else{
                                $data['userid'] = $referal2id;
                                $data['scndlvlcnf'] = round($level2contestprofit,2);
                                Userstat::insert($data);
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
                        if($activerefral3 >=10){ 
                            $refral3user = UserBalance::where('user_id', $referal23id)->first();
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
                            $datatr['transactiondate'] = date('Y-m-d');
                            $datatr['challengeid'] = $val2->id;
                            $datatr['total_available_amt'] = $refral3user->commission+$refral3user->balance+$refral3user->winning+$refral3user->bonus+$level3contestprofit;
                            $datatr['bal_comm_amt'] = round($level3contestprofit,4);
                            $datatr['bal_bonus_amt'] = $refral3user->bonus;
                            $datatr['matchkey'] = $matchkey;
                            $datatr['team'] = $teamname2;
                            DB::table('transactions')->insert($datatr);
                            $dasts['con_prf'] = 1;
                            DB::table('listmatches')->where('matchkey',$matchkey)->update($dasts);
                            //notifications entry//
                            // $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'];
                            // $datanot['userid'] = $referal23id;
                            // DB::table('notifications')->insert($datanot);
                            $users =  Userstat::where('userid', $referal23id)->first();
                            if(!empty($users)){
                                 $userafcomfirst = $users->thrdlvlcnf;
                                 $userafcomfirstn['thrdlvlcnf'] = $userafcomfirst + round($level3contestprofit,2);
                                 Userstat::where('userid', $referal23id)->update($userafcomfirstn['thrdlvlcnf']);
                            }
                            else{
                                $data['userid'] = $referal23id;
                                $data['thrdlvlcnf'] = round($level3contestprofit,2);
                                Userstat::insert($data);
                            }
                        }
                    }
                        
            }
 //           }   
        }
        }
    
}
    }
}
}

                   }catch (Exception $e){
                Log::error('Exception Commission distribution in  method of CommisionJob --- '.$e);
            }
        }
    }