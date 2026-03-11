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
use App\AmountOffer;
use App\Userstat;
use App\Affcomm;       
use App\Sngldpstusrcomm;


// naming conventions yaar EmailJob--yes
class Commissionjob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public  $userid;
    
    public function __construct($userid)
    {
     $this->userid = $userid;
    }
    public function handle()
    {  
        try{
            date_default_timezone_set('Asia/Kolkata');
            $refralid = '';
            $referal2id = '';
            $referal3id = '';
            $referal1 = '';
            $referal2 = '';
            $referal3 = '';
            $referralcomm = '';
            $fstref = 0;
            $scndref = 0;
            $thrdref = 0;
            $thisusercomm1 = '';
            $thisusercomm2 = '';
            $thisusercomm3 = '';
            $teamname = '';
            $teamname1 = '';
            $teamname2 = '';
            $comision1 = 0;
            $comision2 = 0;
            $comision3 = 0;
            $userId = $this->userid;
            $refer = RegisteredUser::where('id',$userId)->first();
            $refralid = $refer->refer_id;
            $teamname =     $refer->team;
            $payment = Paymentprocess::select('amount')->where('userid',$userId)
            ->where('status','success')->first();
            $allpayment = Paymentprocess::select('amount')->where('userid',$userId)
            ->where('status','success')->get();
            if(!empty($payment) && (count($allpayment)<2)){
                $money = $payment->amount;
                //offer
                $findofferamount = DB::table('amount_offers')->where(function ($query) use ($money) {
                    $query->where('min_amt', '<=', $money);
                    $query->where('max_amt', '>=', $money);
                })->first();

                if(!empty($findofferamount)){
                    $bonusamount = $findofferamount->bonus;
                }else{
                    $bonusamount = 0;
                }
                if($bonusamount > 0){
                $userdata = DB::table('userbalances')->where('user_id',$userId)->first();
                $newbonus = $userdata->bonus+$bonusamount;
                DB::table('userbalances')->where('user_id',$userId)->update(['bonus' => $newbonus]);
                /* entry in transactions table */
                $trdata=array();
                $trdata['type'] = '1st Deposit Bonus';
                $txnid = 'Bonus-'.time();
                $trdata['transaction_id'] = $txnid;
                $trdata['userid'] = $userId;
                $trdata['amount'] = $bonusamount;
                $trdata['bonus_amt'] = $bonusamount;
                $trdata['created_at'] = date('Y-m-d H:i:s');
                $transactiondata['bal_bonus_amt'] = $newbonus;
                $datatr['total_available_amt'] = $userdata->bonus+$userdata->winning+$userdata->balance+$userdata->commission+$bonusamount;
                DB::table('transactions')->insert($trdata);
                }
                 // level1
                 $referralcomm =  Affcomm::first(); 
                if(!empty($referralcomm)){
                    $fstref = $referralcomm->fstref;
                    $scndref = $referralcomm->scndref;
                    $thrdref = $referralcomm->thrdref;
                }
                if($money <= 100){
                     $comision = ($money*$fstref)/100;
                 }else{
                     $comision = 30;
                }
                
                $referal1 = RegisteredUser::where('id', $userId)->where('devicestatus', 'Activate')->first();
                $refmoney = Paymentprocess::select(DB::raw("SUM(amount) as amount"))
                 ->where('userid', $refralid)->where('status','success')->get();
                if((!empty($refmoney) || isset($refmoney)) && (!empty($referal1))){
                    foreach($refmoney as $refralmoney){
                        $sumofamount = $refralmoney->amount;
                    }
                    if($sumofamount >=100){
                        $refraluser = UserBalance::where('user_id', $refralid)->first();
                        if(!empty($refraluser)){
                          $thisusercomm1 =   Sngldpstusrcomm::where('userid',$refralid)->first();
                            if(!empty($thisusercomm1)){
                                $comision1 =  $thisusercomm1->fstref;
                                $comision =  ($money*$comision1)/100;
                            }
                            $newcommission =  $refraluser->commission + $comision;
                            UserBalance::where('user_id', $refralid)->update(['commission' => $newcommission]);
                            $transactionidsave = 'AC-'.rand(1000,99999).$refralid;
                                //transactions entry//
                            $datatr['transaction_id'] = $transactionidsave;
                            $datatr['type'] = 'Affiliate Commission From  First level';
                            $datatr['transaction_by'] = 'SI';
                            $datatr['amount'] = $comision;
                            $datatr['paymentstatus'] = 'confirmed';
                            $datatr['challengeid'] = $transactionidsave;
                            $datatr['get_commission'] = $comision;
                            $datatr['userid'] = $refralid;
                            $datatr['total_available_amt'] = $refraluser->commission+$refraluser->balance+$refraluser->winning+$refraluser->bonus+$comision;
                            $datatr['created_at'] = date('Y-m-d H:i:s');
                            $datatr['bal_bonus_amt'] = $refraluser->bonus;
                            $datatr['team'] = $teamname;
                            DB::table('transactions')->insert($datatr);
                            //notifications entry//
                            // $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'].'as commission';
                            // $datanot['userid'] = $refralid;
                            // DB::table('notifications')->insert($datanot);
                           $users =  Userstat::where('userid', $refralid)->first();
                           if(!empty($users)){
                                $userafcomfirst = $users->fstlvlcomm;
                                $userafcomfirstndrtrefac = $users->drtrefac + 1;
                                $userafcomfirstnfstlvlcomm = $userafcomfirst + $comision;
                                Userstat::where('userid', $refralid)->update(['drtrefac' =>$userafcomfirstndrtrefac, 'fstlvlcomm'=>$userafcomfirstnfstlvlcomm]);
                           }
                        }
                    }
                
                
                 //level2
                $referal2 = RegisteredUser::where('id',$refralid)->where('devicestatus', 'Activate')->first();
                if(!empty($referal2)){
                    $referal2id = $referal2->refer_id;
                    $teamname1 =  $referal2->team;
                    $referal21 = RegisteredUser::where('refer_id',$referal2id)->pluck('id');
                    if($money <= 100){
                        $comision = ($money*$scndref)/100;
                    }
                    else{
                        $comision = 10;
                    }
                
                        $activerefral1 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
                            ->whereIn('userid', $referal21)
                            ->where('status','success')
                            ->where('amount','>=', 100)
                            ->distinct()
                            ->count('userid');
                            if($activerefral1 >=5){
                            $refraluser = UserBalance::where('user_id', $referal2id)->first();
                            $thisusercomm2 =   Sngldpstusrcomm::where('userid',$referal2id)->first();
                            if(!empty($thisusercomm2)){
                                $comision2 =  $thisusercomm2->scndref;
                                $comision =  ($money*$comision2)/100;
                            }
                            $newcommission =  $refraluser->commission + $comision;
                            UserBalance::where('user_id', $referal2id)->update(['commission' => $newcommission]);
                            $transactionidsave = 'AC-'.rand(1000,99999).$referal2id;
                                //transactions entry//
                            $datatr['transaction_id'] = $transactionidsave;
                            $datatr['type'] = 'Affiliate Commission From  Second level';
                            $datatr['transaction_by'] = 'SI';
                            $datatr['amount'] = $comision;
                            $datatr['paymentstatus'] = 'confirmed';
                            $datatr['challengeid'] = $transactionidsave;
                            $datatr['get_commission'] = $comision;
                            $datatr['userid'] = $referal2id;
                            $datatr['created_at'] = date('Y-m-d H:i:s');
                            $datatr['total_available_amt'] = $refraluser->commission+$refraluser->balance+$refraluser->winning+$refraluser->bonus+$comision;
                            $datatr['bal_bonus_amt'] = $refraluser->bonus;
                            $datatr['team'] = $teamname1;
                            DB::table('transactions')->insert($datatr);
                            //notifications entry//
                            // $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'].'as commission';
                            // $datanot['userid'] = $referal2id;
                            // DB::table('notifications')->insert($datanot);
                            
                            $users =  Userstat::where('userid', $referal2id)->first();
                           if(!empty($users)){
                                $userafcomfirst = $users->scndlvlcomm;
                                $userafcomfirstndrtrefac = $users->scndlvlacref + 1;
                                $userafcomfirstnscndlvlcomm = $userafcomfirst + $comision;
                                Userstat::where('userid', $referal2id)->update(['scndlvlacref' => $userafcomfirstndrtrefac, 'scndlvlcomm' =>$userafcomfirstnscndlvlcomm]);
                           }
                        }
                    }
                //level 3
                    $referal3 = RegisteredUser::where('id',$referal2id)->where('devicestatus', 'Activate')->first();
                    if(!empty($referal3)){
                        $referal3id = $referal3->refer_id;
                        $teamname2 = $referal3->team;
                        //Log::info(print_r($referal3, true));
                        if($money <= 100){
                            $comision = ($money*$thrdref)/100;
                        }
                        else{
                            $comision = 5;
                        }
                        $referal31 = RegisteredUser::where('refer_id',$referal3id)->pluck('id');
                        $activerefral3 = Paymentprocess::select(DB::raw("SUM(amount) as amount"),'userid')
                        ->whereIn('userid', $referal31)
                        ->where('status','success')
                        ->where('amount','>=', 100)
                        ->distinct()
                        ->count('userid');
                         if($activerefral3 >=10){
                             //if($activerefral3 >=0){
                                $refraluser = UserBalance::where('user_id', $referal3id)->first();
                                $thisusercomm3 =   Sngldpstusrcomm::where('userid',$referal2id)->first();
                            if(!empty($thisusercomm3)){
                                $comision3 =  $thisusercomm3->thrdref;
                                $comision =  ($money*$comision3)/100;
                            }
                                $newcommission =  $refraluser->commission + $comision;
                                UserBalance::where('user_id', $referal3id)->update(['commission' => $newcommission]);
                                $transactionidsave = 'AC-'.rand(1000,99999).$referal3id;
                                //transactions entry//
                            $datatr['transaction_id'] = $transactionidsave;
                            $datatr['type'] = 'Affiliate Commission From  Third level';
                            $datatr['transaction_by'] = 'SI';
                            $datatr['amount'] = $comision;
                            $datatr['paymentstatus'] = 'confirmed';
                            $datatr['challengeid'] = $transactionidsave;
                            $datatr['get_commission'] = $comision;
                            $datatr['userid'] = $referal3id;
                            $datatr['created_at'] = date('Y-m-d H:i:s');
                            $datatr['total_available_amt'] = $refraluser->commission+$refraluser->balance+$refraluser->winning+$refraluser->bonus+$comision;
                            $datatr['bal_bonus_amt'] = $refraluser->bonus;
                            $datatr['team'] = $teamname2;
                            DB::table('transactions')->insert($datatr);
                            //notifications entry//
                            // $datanot['title'] = 'You get amount Rs.'.$datatr['get_commission'].'as commission';
                            // $datanot['userid'] = $referal3id;
                            // DB::table('notifications')->insert($datanot);
                            
                            $users =  Userstat::where('userid', $referal3id)->first();
                            if(!empty($users)){
                                 $userafcomfirst = $users->thrdlvlcomm;
                                 $userafcomfirstnthrdlvlcomm = $userafcomfirst + $comision;
                                 $userafcomfirstndrtrefac = $users->thrdlvlacref + 1;
                                 Userstat::where('userid', $referal3id)->update(['thrdlvlcomm' => $userafcomfirstnthrdlvlcomm, 'thrdlvlacref' =>$userafcomfirstndrtrefac]);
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
  