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
use PHPExcel_IOFactory;
use PHPExcel_Cell_DataType;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;

class DeductionController extends Controller
{
    public function findallusers()
    {
        $allplayers = array();
        if (isset($_GET['searchuser'])) {
            $query = DB::table('registerusers');
            if (isset($_GET['email'])) {
                $email = $_GET['email'];
                if ($email != "") {
                    $query->where('email', 'LIKE', '%' . $email . '%');
                }
            }
            if (isset($_GET['name'])) {
                $name = $_GET['name'];
                if ($name != "") {
                    $query->where('team', 'LIKE', '%' . $name . '%');
                }
            }
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                if ($id != "") {
                    $query->where('registerusers.id', '=', $id);
                }
            }
            $allplayers = $query->orderBY('registerusers.id', 'DESC')->join('userbalances', 'userbalances.user_id', '=', 'registerusers.id')->select('registerusers.*', 'userbalances.balance', 'userbalances.winning', 'userbalances.bonus', 'userbalances.commission')->paginate(20);
        }
        // dd($allplayers);
        return view('admin.deductions.findallusers', compact('allplayers'));
    }

    public function deductmoney(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        if ($request->isMethod('post')) {
            $input = $request->all();
            $getuserid = $input['userid'];
            $masterpassword = $input['master'];
            $pass = DB::table('users')->where('masterpassword', '=', $masterpassword)->first();
            if (!empty($pass)) {

                $finduserbalanace = DB::table('userbalances')->where('user_id', $getuserid)->first();
                $bonusbal = $finduserbalanace->bonus;
                $balancebal = $finduserbalanace->balance;
                $winningbal = $finduserbalanace->winning;
                $commissionbal = $finduserbalanace->commission;
                unset($input['_token']);

                unset($input['master']);
                $input['bonustype'] = $input['type'];
                if (($input['type'] == 'addfund')) {
                    if ($balancebal >= $input['amount']) {
                        $balancebal -= $input['amount'];
                        $transactiondata['cons_amount'] = $input['amount'];
                    } else {
                        Session::flash('message', 'Users have insufficient amount in add fund!');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                } else if (($input['type'] == 'bonus')) {
                    if ($bonusbal >= $input['amount']) {
                        $bonusbal -= $input['amount'];
                        $transactiondata['cons_bonus'] = $input['amount'];
                    } else {
                        Session::flash('message', 'Users have insufficient amount in bonus bucket!');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                    
                }
                
                else if (($input['type'] == 'commission')) {
                    if ($commissionbal >= $input['amount']) {
                        $commissionbal -= $input['amount'];
                        $transactiondata['cons_comm'] = $input['amount'];
                    } else {
                        Session::flash('message', 'Users have insufficient amount in bonus bucket!');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                }
                else {
                    if ($winningbal >= $input['amount']) {
                        $winningbal -= $input['amount'];
                        $transactiondata['cons_win'] = $input['amount'];
                    } else {
                        Session::flash('message', 'Users have insufficient amount in winning bucket!');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                }
                $input['type'] = 'Deduct amount';
                $update['bonus'] = $bonusbal;
                $update['balance'] = $balancebal;
                $update['winning'] = $winningbal;
                $update['commission'] = $commissionbal;
                $nowtotalbal = $bonusbal + $balancebal + $winningbal + $commissionbal;
                DB::table('userbalances')->where('user_id', $getuserid)->update($update);
                DB::table('adminwallets')->insert($input);
                //entry in transactions//
                $getlasttransactionid = DB::table('transactions')->select('id')->orderBy('id', 'DESC')->first();
                if (!empty($getlasttransactionid)) {
                    $tid = $getlasttransactionid->id + 1;
                } else {
                    $tid = 1;
                }
                $transactiondata['type'] = $input['description'];
                $transactiondata['amount'] = $input['amount'];
                $transactiondata['total_available_amt'] = $nowtotalbal;
                $transactiondata['transaction_id'] = 'SI-deduct-' . $tid;
                $transactiondata['transaction_by'] = 'admin';
                $transactiondata['challengeid'] = "";
                $transactiondata['userid'] = $getuserid;
                $transactiondata['paymentstatus'] = 'confirmed';
                $transactiondata['bal_bonus_amt'] = $bonusbal;
                $transactiondata['bal_win_amt'] = $winningbal;
                $transactiondata['bal_fund_amt'] = $balancebal;
                $transactiondata['created_at'] = date('Y-m-d H:i:s');
                DB::table('transactions')->insert($transactiondata);
                Session::flash('message', 'Money has been successfully Deducted From user wallet');
                Session::flash('alert-class', 'alert-success');
                return Redirect::back();
            } else {
                Session::flash('message', 'You Entered The Wrong Password');
                Session::flash('alert-class', 'alert-danger');
                return Redirect::back();
            }
        }
    }
    public function winningadjust(Request $request){
        $matches = array();
        if (isset($_GET['searchmatchkey'])) {
            $query = DB::table('listmatches as a')->join('totalJoinedStats as b','a.matchkey','=','b.matchkey')->join('refunds as c','a.matchkey','=','c.matchkey')->select('a.*', DB::raw("SUM(b.totalJoinedTeams) as totalJoinedTeams"),DB::raw("SUM(c.amount) as totalrefundamt"))->where('a.status','completed')
            ->where('a.launch_status','launched')->where('a.final_status','winnerdeclared')->where('c.reason','Challenge canceled');
            if (isset($_GET['matchkey'])) {
                $matchkey = $_GET['matchkey'];
                if ($matchkey != "") {
                    $query->where('a.matchkey', 'LIKE', '%' . $matchkey . '%');
                }
            }
            
            $matches = $query->orderBY('a.id', 'DESC')->paginate(20);
        }

        return view('admin.deductions.winningadjust', compact('matches'));

    }



    public function deductnewmoney(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        if ($request->isMethod('post')) {
            $input = $request->all();
            $matchkey = $input['matchkey'];
            $masterpassword = $input['master'];
            $pass = DB::table('users')->where('masterpassword', '=', $masterpassword)->first();
            if (!empty($pass)) {
                $findwinners = array();
                $JsonFinal = array();
                $conperuser = 0;
                $finduserjoinedleauges = DB::table('joinedleauges')->where('joinedleauges.matchkey',$matchkey)
                ->join('jointeam','jointeam.id','=','joinedleauges.teamid')
                ->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')
                ->join('registerusers','registerusers.id','=','joinedleauges.userid')
                ->join('listmatches','listmatches.matchkey','=','joinedleauges.matchkey')
                ->orderBy('joinedleauges.challengeid','ASC')
                ->select('matchchallenges.win_amount','matchchallenges.entryfee','matchchallenges.joinedusers',
                'matchchallenges.name','matchchallenges.is_private','matchchallenges.confirmed_challenge',
                'matchchallenges.maximum_user','matchchallenges.is_bonus','matchchallenges.grand',
                'matchchallenges.bonus_type','matchchallenges.bonus_percentage','joinedleauges.*',
                'registerusers.username as username','registerusers.email','registerusers.team',
                'jointeam.points','jointeam.teamnumber','listmatches.title','listmatches.matchkey')->get();
                 // echo"<pre>"; print_r($finduserjoinedleauges); die;
                $sno = 0; 
                $chngeid=false;
                if(!empty($finduserjoinedleauges)){
                    foreach($finduserjoinedleauges as $joindetail){
                        $cons_bonus = 0;
                        $register = DB::table('registerusers')->where('id',$joindetail->userid)->select('team','mobile')->first();
                        $sno++;
                        $findfinalresults = array();
                        $findfinalresults = DB::table('finalresults')->select(DB::raw('SUM(amount) AS amount'))->where('userid',$joindetail->userid)->where('challengeid',$joindetail->challengeid)->where('joinedid',$joindetail->id)->first();
                        if(!empty($findfinalresults)){
                            $winamount = $findfinalresults->amount;
                            $balance_private  = DB::table('userbalances')->where('user_id',$joindetail->userid)->first(); 
                            $dataUpdate1['winning'] = $balance_private->winning - $winamount;
                            DB::table('userbalances')->where('user_id',$joindetail->userid)->update($dataUpdate1);
                            $transactionData_private['userid'] = $joindetail->userid;
                            $transactionData_private['type'] = 'Wrong Winning Adjustment for '.$joindetail->matchkey;
                           $transactionData_private['transaction_id'] = 'SI-'.rand(1000,9999).$joindetail->userid;
                            $transactionData_private['transaction_by'] = 'SI';
                            $transactionData_private['amount'] = $winamount;
                            $transactionData_private['bal_win_amt'] = $winamount;
                            $transactionData_private['total_available_amt'] = $balance_private->bonus - $winamount + $balance_private->winning + $balance_private->balance;
                            $transactionData_private['created_at'] = date('Y-m-d H:i:s');
                            DB::table('transactions')->insert($transactionData_private);
                        }
                       
                        Session::flash('message', 'Money Adjusted Successfully!');
                        Session::flash('alert-class', 'alert-success');
                        return Redirect::back();
                    }
                }
            }
        }
    }
    public function  uploadmoneydeductcsv(Request $request){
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
                     "userid"=>$importData[0],
                     "duductamount"=>$importData[1],
                     "deductwallet"=>$importData[2],
                     "reason"=>$importData[3]);
                     
                 $thisuser = DB::table('deductMoney')->where('userid', $uid)->first();
                  if (!empty($thisuser)) {
                      DB::table('deductMoney')->where('userid', $uid)->update($insertData);
                      } else{
                          DB::table('deductMoney')->insert($insertData);
                   }
                 } 
                 //message show//
            Session::flash('message', 'Withdraw Request Approved successfully!');
            Session::flash('alert-class', 'alert-success');
            return redirect('/deduction/showusers');   
                }                
                        
          }

    public function showusers (Request $request){
        $users = DB::table('deductMoney')->paginate(20);
        return view('admin.deductions.showusers', compact('users'));
    }


    public function downloadusers()
    {
        $output1 = "";
        $output1 .= '"UserId",';
        $output1 .= '"Deduction Amount",';
        $output1 .= '"Wallet Name",';
        $output1 .= '"Reason",';
        $output1 .= "\n";
        
        $users = DB::table('deductMoney')->get();
        if (!empty($users)) {
            foreach ($users as $user) {
                $output1 .= '"' . $user->userid . '",';
                $output1 .= '"' . $user->duductamount. '",';
                $output1 .= '"' . $user->deductwallet . '",';
                $output1 .= '"' . $user->reason . '",';
                $output1 .= "\n";
            }
        }
        $filename = "Details-Deduction.csv";
        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename=' . $filename);
        echo $output1;
        exit;
    }

    public function deductAllMoney(Request $request){
        $deductMoneyall = '';
        $input = $request->all();
        $masterpassword = $input['master'];
        if ($masterpassword != '') {
            $pass = DB::table('users')->where('masterpassword', '=', $masterpassword)->first();
           if (!empty($pass)) {
            $deductMoneyall = DB::table('deductMoney')->get();
            foreach($deductMoneyall as $deductMoneyalldata){
                $userid = $deductMoneyalldata->userid;
                $deductamt = $deductMoneyalldata->duductamount;
                $deductwallet = $deductMoneyalldata->deductwallet;
                            $balance_private  = DB::table('userbalances')->where('user_id',$userid)->first();
                          if($deductwallet == 'winning' || $deductwallet == 'commission' || $deductwallet == 'bonus' || $deductwallet == 'add fund'){
                            if($deductwallet == 'winning') {
                                $dataUpdate1['winning'] = $balance_private->winning - $deductamt;
                                DB::table('userbalances')->where('user_id',$userid)->update($dataUpdate1);
                            }
                            if($deductwallet == 'commission') {
                                $dataUpdate1['commission'] = $balance_private->commission - $deductamt;
                                DB::table('userbalances')->where('user_id',$userid)->update($dataUpdate1);
                            }
                            if($deductwallet == 'bonus') {
                                $dataUpdate1['bonus'] = $balance_private->bonus - $deductamt;
                                DB::table('userbalances')->where('user_id',$userid)->update($dataUpdate1);
                            }
                            if($deductwallet == 'add fund') {
                                $dataUpdate1['balance'] = $balance_private->balance - $deductamt;
                                DB::table('userbalances')->where('user_id',$userid)->update($dataUpdate1);
                            }
                            $transactionData_private['userid'] = $userid;
                            $transactionData_private['type'] = $deductMoneyalldata->reason;
                           $transactionData_private['transaction_id'] = 'SI-'.rand(1000,9999).$userid;
                            $transactionData_private['transaction_by'] = 'SI';
                            $transactionData_private['amount'] = $deductamt;
                            $transactionData_private['cons_amount'] = $deductamt;
                            $transactionData_private['total_available_amt'] = $balance_private->bonus - $deductamt + $balance_private->winning + $balance_private->balance;
                            $transactionData_private['created_at'] = date('Y-m-d H:i:s');
                            DB::table('transactions')->insert($transactionData_private);
                            DB::table('deductMoney')->where('userid', $userid)->delete();
                            Session::flash('message', 'Amount Adjust successfully!');
                            Session::flash('alert-class', 'alert-success');
                            return redirect('/deduction/showusers');
                        }

            }
            }
        }
    }
}

?>