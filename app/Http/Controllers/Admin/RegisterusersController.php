<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use Session;
use bcrypt;
use Config;
use Redirect;
use Hash;


class RegisterusersController extends Controller
{
    public function getajaxusers(Request $request)
    {
        $gettypevalue = "";
        if (isset($_POST['gettypevalue'])) {
            $gettypevalue = $_POST['gettypevalue'];
            $getusers = explode(',', $_POST['userspresent']);
        }
        $qy = DB::table('registerusers');
        $findusers = $qy->whereNOTIn('id', $getusers)->where(function ($query) use ($gettypevalue) {
            $query->where('username', 'LIKE', '%' . $gettypevalue . '%')->orwhere('team', 'LIKE', '%' . $gettypevalue . '%')->orwhere('email', 'LIKE', '%' . $gettypevalue . '%');
        })->get();
        $option = "";
        $Json = array();
        $i = 0;
        if (!empty($findusers)) {
            foreach ($findusers as $user) {
                $showname = $user->username . '(' . $user->team . ')' . ' | ' . $user->email;
                $option .= '<li style="cursor:pointer;" onclick="set_item(' . $user->id . ')" id="userid' . $user->id . '">' . $showname . '</li>';
                $Json[$i]['text'] = $user->username;
                $Json[$i]['value'] = $user->id;
                $i++;
            }
        }
        echo $option;
        die;
    }

    public function updatepanurls()
    {
        $findallpandetails = DB::table('pancard')->select('image', 'id')->get();
        if (!empty($findallpandetails)) {
            foreach ($findallpandetails as $pandeta) {
                $dataupdate = array();
                if ($pandeta->image != "") {
                    $dataupdate['image'] = str_replace('http://', 'https://', $pandeta->image);
                    DB::table('pancard')->where('id', $pandeta->id)->update($dataupdate);
                }
            }
        }
        $findallbankdetails = DB::table('bank')->select('image', 'id')->get();
        if (!empty($findallbankdetails)) {
            foreach ($findallbankdetails as $bankdata) {
                $datanak = array();
                if ($bankdata->image != "") {
                    $datanak['image'] = str_replace('http://', 'https://', $bankdata->image);
                    DB::table('bank')->where('id', $bankdata->id)->update($datanak);
                }
            }
        }
        $findalluserdetails = DB::table('registerusers')->select('image', 'id')->get();
        if (!empty($findalluserdetails)) {
            foreach ($findalluserdetails as $userdata) {
                $userdataupdate = array();
                if ($userdata->image != "") {
                    $userdataupdate['image'] = str_replace('http://', 'https://', $userdata->image);
                    DB::table('registerusers')->where('id', $userdata->id)->update($userdataupdate);
                }
            }
        }
    }

    public function viewregisterusers()
    {
        return view('admin.registerusers.viewregisterusers');
    }

    public function viewregisteruserstable(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        $columns = array(
            0 => 'id',
            1 => 'team',
            2 => 'email',
            3 => 'mobile',
            4 => 'status',
            5 => 'refercode',
            6 => 'mobile_verify',
            7 => 'email_verify',
            8 => 'pan_verify',
            9 => 'bank_verify',
            10 => 'created_at',
            11 => 'updated_at'
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $query = DB::table('registerusers');
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
                $query->where('team', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $query->where('email', 'LIKE', '%' . $email . '%');
            }
        }
        if (request()->has('refercode')) {
            $refercode = request('refercode');
            if ($refercode != "") {
                $query->where('refercode', 'LIKE', '%' . $refercode . '%');
            }
        }
        if (request()->has('start_da')) {
            $start_da = request('start_da');
            if ($start_da != "") {
                $query->whereDate('created_at', '>=', date('Y-m-d H:i:s', strtotime($start_da)));
            }
        }
        if (request()->has('end_da')) {
            $end_da = request('end_da');
            if ($end_da != "") {
                $query->whereDate('created_at', '<=', date('Y-m-d H:i:s', strtotime($end_da)));
            }
        }
        if (request()->has('status')) {
            $status = request('status');
            if ($status != "") {
                $query->where('activation_status', $status);
            }
        }
        if (request()->has('userid')) {
            $userid = request('userid');
            if ($userid != "") {
                $query->where('id', $userid);
            }
        }
        if (request()->has('mobile')) {
            $mobile = request('mobile');
            if ($mobile != "") {
                $query->where('mobile', $mobile);
            }
        }
        $data = array();
        $totalTitles = $query->count();
        $totalFiltered = $totalTitles;
        $titles = $query->select('registerusers.id as rid', 'registerusers.*')->offset($start)->limit($limit)->orderBy($order, $dir)->get();


        if (!empty($titles)) {
            $data = array();
            $count = 1;
            $mobile_verify = 0;
            $email_verify = 0;
            $pan_verify = -1;
            $bank_verify = -1;
            foreach ($titles as $value) {

                $id = base64_encode(serialize($value->rid));

                if ($value->mobile_verify == 0) {
                    $mobile_v = "<div class='col-md-6' style='color:red;background-color: transparent;'>Mobile : <i class='fa fa-times-circle-o'></i> Not Verified</div>";
                } elseif ($value->mobile_verify == 1) {
                    $mobile_v = "<div class='col-md-6' style='color:green;font-weight:bold;background-color: transparent;'>Mobile : <i class='fa fa-check-circle-o'></i> Verified</td></div>";
                }

                if ($value->email_verify == 0) {
                    $email_v = "<div class='col-md-6' style='color:red;background: transparent;'>Email : <i class='fa fa-times-circle-o'></i> Not Verified</div>";
                } elseif ($value->email_verify == 1) {
                    $email_v = "<div class='col-md-6  ' style='color:green;font-weight:bold;background: transparent;'>Email : <i class='fa fa-check-circle-o'></i> Verified</td></div>";
                }

                if ($value->pan_verify == -1) {
                    $pan_v = "<div class='col-md-5' style='color:red;background: transparent;''>Pancard : <i class='fa fa-times-circle-o'></i> Not Send</div>";
                } elseif ($value->pan_verify == 0) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;''>Pancard : <i class='fa fa-check-circle-o'></i> Pending</td></div>";
                } elseif ($value->pan_verify == 1) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Pancard : <i class='fa fa-check-circle-o'></i> Verified</td></div>";
                } elseif ($value->pan_verify == 2) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Pancard : <i class='fa fa-check-circle-o'></i> Not Verified</td></div>";
                }


                if ($value->bank_verify == -1) {
                    $bank_v = "<div class='col-md-5' style='color:red;background: transparent;'>Bank : <i class='fa fa-times-circle-o'></i> Not Send</div>";
                } elseif ($value->bank_verify == 0) {
                    $bank_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Bank : <i class='fa fa-check-circle-o'></i> Pending</td></div>";
                } elseif ($value->bank_verify == 1) {
                    $bank_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Bank : <i class='fa fa-check-circle-o'></i> Verified</td></div>";
                } elseif ($value->bank_verify == 2) {
                    $bank_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Bank : <i class='fa fa-check-circle-o'></i> Canceled</td></div>";
                }

                $userBalance = DB::table('userbalances')->where('user_id', $value->id)->first();
                if (!empty($userBalance)) {
                    $totalbalance = $userBalance->balance + $userBalance->winning + $userBalance->bonus;

                } else {
                    $totalbalance = 0;
                }

                $androidapp1 = DB::table('androidappid')->where('userid', $value->rid)->first();
                if (!empty($androidapp1)) {
                    $and1 = DB::table('androidappid')->where('appkey', $androidapp1->appkey)->count();
                } else {
                    $and1 = 0;
                }
                if ($and1 == 1) {
                    $uniqueid = 'Yes';
                } else {
                    $uniqueid = 'No';
                }

                $a = "";
                $b = "";
                $c = "";

                $a = route('viewtransactions',['id'=>$value->id]);
                $sss = route('edituserprofile',['id'=>$value->id]);
                $hu = route('deleteUserTransaction',['id'=>$value->id]);

                if (strtolower($value->activation_status) != 'activated') {
                    $b = route('updateuserstatus',['id'=>$id,'status'=>'activated']);
                } else {
                    $c = route('updateuserstatus',['id'=>$id,'status'=>'deactivated']);
                }
                $d = route('viewreferals',['id'=>$value->id]);

                $button = "<div class='btn-group'>
                <button data-toggle='dropdown' class='btn btn-default dropdown-toggle' type='button' aria-expanded='true'>Action <span class='caret'></span>
                </button>
                <ul role='menu' class='dropdown-menu'>
                    <li style='padding-left: 10px;'><a href='" . $a . "' >User Transactions</a></li>
                    <li style='padding-left: 10px;'>
                        <a href='" . $b . "'>Activate</a></li>
                       <li style='padding-left: 10px;'>
                        <a href='" . $c . "'>Block</a>
                      </li>
                      <li style='padding-left: 10px;'>
                        <a href='" . $d . "'>View Referals</a>
                      </li>
                      <li style='padding-left: 10px;'>
                        <a href='" . $sss . "'>Edit User Profile</a>
                      </li>
                      <li style='padding-left: 10px;'>
                            <a href='" . $hu . "' >Delete Transactions</a>
                        </li>
                   
                </ul>
              </div>";
                $countrefers = 0;
                $rewarddays = "";
                $findreferals = array();
                $todaydate = strtotime(date('Y-m-d H:i:s'));
                $getdate = strtotime($value->created_at);
                $diff = $todaydate - $getdate;
                $rewarddays = round($diff / 86400);

                $findreferals = DB::table('registerusers')->where('refer_id', $value->rid)->get();
                /* to check the refered code */
                $referedby = "";
                if ($value->refer_id != 0) {
                    $findrefer_registeruser = DB::table('registerusers')->where('id', $value->refer_id)->select('refercode')->first();
                    $referedby = $findrefer_registeruser->refercode;
                }

                $nestedData['id'] = $value->rid;
                $nestedData['team'] = $value->team;
                $nestedData['email'] = $value->email;
                $nestedData['mobile'] = $value->mobile;
                $nestedData['verification'] = $mobile_v . $email_v . $pan_v . $bank_v;
                $nestedData['uniqueid'] = $uniqueid;
                $nestedData['totalbalance'] = '₹ ' . $totalbalance;
                $nestedData['refercode'] = $value->refercode;
                $nestedData['findreferals'] = count($findreferals);
                $nestedData['rewarddays'] = $rewarddays;
                $nestedData['referedby'] = $referedby;
                $nestedData['action'] = $button;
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
    public function deleteUserTransaction(Request $request)
    {

        $this->data['uid'] = $request->id;
        $this->data['user'] = DB::table('registerusers')->where('id', $request->id)->first();
        return view('admin.registerusers.userprofileDelete',$this->data);
        
    }
    public function deletetransactions(Request $request)
    {
        $query = DB::table('transactions')->where('transactions.userid', $request->id);
        if (request()->has('start_date')) {
            $start_date = request('start_date');
            if ($start_date != "") {
                $query->whereDate('transactions.created_at', '>=', date('Y-m-d', strtotime($start_date)));
            }
        }

        if (request()->has('end_date')) {
            $end_date = request('end_date');
            if ($end_date != "") {
                $query->whereDate('transactions.created_at', '<=', date('Y-m-d', strtotime($end_date)));
            }
        }
        $data = $query->delete();

        if($data){
            Session::flash('message', 'Delete Transactions Done');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }else{
            Session::flash('message', 'Issue in deletion');
            Session::flash('alert-class', 'alert-danger');
            return Redirect::back();
        }
    }
    public function viewreferalsummary()
    {
        return view('admin.registerusers.refferal_summary');
    }

    public function viewreferalsummarytable(Request $request)
    {
        $ddd = 0;
        $ddd1 = 0;
        $query = DB::table('referalSummery as a');
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
                $query->where('a.team', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $query->where('a.email', 'LIKE', '%' . $email . '%');
            }
        }
        if (request()->has('status')) {
            $status = request('status');
            if ($status != "") {
                $query->where('a.activation_status', $status);
            }
        }
        if (request()->has('userid')) {
            $userid = request('userid');
            if ($userid != "") {
                $query->where('a.userid', $userid);
            }
        }
        if (request()->has('mobile')) {
            $mobile = request('mobile');
            if ($mobile != "") {
                $query->where('a.mobile', $mobile);
            }
        }
        if (request()->has('refercode')) {
            $refercode = request('refercode');
            if ($refercode != "") {
                $query->where('a.refercode', 'LIKE', '%' . $refercode . '%');
            }
        }
        if (request()->has('start_da')) {
            $start_da = request('start_da');
            if ($start_da != "") {
                $query->whereDate('a.created_at', '>=', date('Y-m-d H:i:s', strtotime($start_da)));
            }
        }
        if (request()->has('end_da')) {
            $end_da = request('end_da');
            if ($end_da != "") {
                $query->whereDate('a.created_at', '<=', date('Y-m-d H:i:s', strtotime($end_da)));
            }
        }
        $titles = $query->select('a.*')->get();
        $JsonFinal = array();
        $i =1;
        if (!empty($titles)) {
            foreach ($titles as $value) {
                $data = array(
                $value->userid,
                $value->team,
                $value->email,
                $value->mobile,
                $value->refercode,
                $value->referalcount,
                $value->panverifycount,
                $value->bankverifycount,
                $value->fstDepositCount,
                $value->totalFstDeposit,
                $value->totalDeposit,
                $value->fstlvlCommission,
                $value->scndlvlCommission,
                $value->thrdlvlCommission,
                $value->totlFstDepositCommission,
                $value->fstLvlConstProfit,
                $value->scndLvlConstProfit,
                $value->thrdLvlConstProfit,
                $value->totalConstProfit,
                $value->totalCommission
            );
            $i++;
                $JsonFinal[] = $data;
               
            }
        }
         $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function viewreferals($id)
    {
        // $findreferals = DB::table('referedusers')->where('registerusers.refer_id',$id)->where('claim_status',0)->join('registerusers','registerusers.id','=','referedusers.userid')->select('referedusers.*','registerusers.username','registerusers.email','registerusers.mobile')->get();

        return view('admin.registerusers.viewreferals', compact('id'));
    }

    public function viewreferals_table()
    {
        $id = request('id');
        $ddd = 0;
        $ddd1 = 0;
        $flavafcfomm ='';
        $flavafcfomm1 =0;
        $slavafcfomm ='';
        $slavafcfomm2=0;
        $tlavafcfomm = '';
        $tlavafcfomm3=0;
        $totaffcomm =0;
        $flavconpro='';
        $flavconpro1 =0;
        $slavconpro ='';
        $slavconpro2=0;
        $tlavconpro='';
        $tlavconpro3=0;
        $totconpro=0;
        $flavafcfomm1 = 0;
        $slavafcfomm2 = 0;
        $tlavafcfomm3 = 0;
        $query = DB::table('registerusers')->where('registerusers.refer_id', $id);
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
                $query->where('team', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $query->where('email', 'LIKE', '%' . $email . '%');
            }
        }
        if (request()->has('userid')) {
            $userid = request('userid');
            if ($userid != "") {
                $query->where('id', $userid);
            }
        }
        if (request()->has('mobile')) {
            $mobile = request('mobile');
            if ($mobile != "") {
                $query->where('mobile', $mobile);
            }
        }
        $data = $query->get();
        
        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            $totalfund = 0;
            $totalfund1 = 0;
            foreach ($data as $fmatch) {
                $id = base64_encode(serialize($fmatch->id));
                $appdown = DB::table('androidappid')->where('userid', $fmatch->id)->count();
                $users = DB::table('registerusers')->where('id', $fmatch->id);
                $totalreferverified = $users->where('mobile_verify', 1)->where('email_verify', 1)->where('pan_verify', 1)->where('bank_verify', 1)->count();
                $datatotalrefer = $users->where('refer_id', $fmatch->refer_id)->count();
                $androidapp1 =  $users->where('devicestatus', 'Activate')->first();
                if (!empty($androidapp1)) {
                        $uniqueid = 'Yes';
                    }
                else {
                    $uniqueid = 'No';
                }

                if ($totalreferverified > 0) {
                    $hhhh = 1;
                } else {
                    $hhhh = 0;
                }
                if ($datatotalrefer > 0) {
                    $aaa = 1;
                } else {
                    $aaa = 0;
                }
                if ($appdown > 0) {
                    $dfg = 1;
                } else {
                    $dfg = 0;
                }

                $datatotalrefer1 = $users->get();
                if (!empty($datatotalrefer1)) {
                    foreach ($datatotalrefer1 as $vvvv) {
                       $totamt =  DB::table('paymentprocess')->where('userid', $vvvv->id)->where('status', 'success')->where('amount', '<>', 0);
                        $ttttt = $totamt->select('amount')->first();
                        $ttttt1 = $totamt->select(DB::raw('sum(amount) as toamt'))->first();
                        if (!empty($ttttt)) {
                            $ddd = $ttttt->amount;;
                            //   $ddd = $vvvv->userid;
                        } else {
                            $ddd = 0;
                        }
                        if (!empty($ttttt1)) {
                            //$totalfund1=$totalfund1+
                            //$ddd1 = $totalfund1;
                            $ddd1 = $ttttt1->toamt;;
                        } else {
                            $ddd1 = 0;
                        }
                    }
                } else {
                    $ddd = 0;
                    $ddd1 = 0;
                }
                
                $flavafcfomm =   DB::table('userStats')->where('userid',$fmatch->id)->first();
                if(!empty($flavafcfomm)){
                    $flavafcfomm1 = $flavafcfomm->fstlvlcomm;
                    $slavafcfomm2 = $flavafcfomm->scndlvlcomm;
                    $tlavafcfomm3 = $flavafcfomm->thrdlvlcomm;

                    $flavconpro1 = $flavafcfomm->fstlvlcnf;
                    $slavconpro2 = $flavafcfomm->scndlvlcnf;
                    $tlavconpro3 = $flavafcfomm->thrdlvlcnf;
                }
        
        $totaffcomm = $flavafcfomm1 +  $slavafcfomm2 + $tlavafcfomm3;
        
        $totconpro = $flavconpro1 + $slavconpro2 +  $tlavconpro3;
                $data = array(
                    $i,
                    $fmatch->id,
                    $fmatch->created_at,
                    ucwords($fmatch->username),
                    $fmatch->email,
                    $fmatch->mobile,
                    $hhhh,
                    $aaa,
                    $dfg,
                    $uniqueid,
                    $ddd,
                    $ddd1,
                    $flavafcfomm1,
                    $slavafcfomm2,
                    $tlavafcfomm3,
                    $totaffcomm,
                    $flavconpro1,
                    $slavconpro2,
                    $tlavconpro3,
                    $totconpro,
                    $totconpro + $totaffcomm, 
                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function userswallet(Request $request)
    {
        $i=0;
        $query = DB::table('registerusers');
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
              $i=1;
                $query->where('username', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $i=1;
                $query->where('email', 'LIKE', '%' . $email . '%');
            }
        }
        if (request()->has('userid')) {
            $id = request('userid');
            if ($id != "") {
                $i=1;
                $query->where('registerusers.id', $id);
            }
        }
        if (request()->has('mobile')) {
            $mobile = request('mobile');
            if ($mobile != "") {
                $i=1;
                $query->where('mobile', $mobile);
            }
        }
        
        $query->join('userbalances', 'userbalances.user_id', '=', 'registerusers.id')->select('registerusers.username', 'registerusers.email', 'registerusers.mobile', 'registerusers.team', 'userbalances.*');       

        if (request()->has('wallet')) {
            $wallet = request('wallet');
            if ($wallet != "") {
                $i=1;
                if(request('wallet') == 1)
                  $query->orderBY('userbalances.winning','desc');
                else
                  $query->orderBY('userbalances.balance','desc');
                
            }
        }else{
            $query->orderBY('id', 'DESC');
        }    
        
        $data =   $query->paginate(25); 

        $data->appends(array(
            'id' =>(isset($request->id) ? $request->id : ''),
            'name' => (isset($request->name) ? $request->name : ''),
            'email' =>(isset($request->email) ? $request->email : ''),
            'mobile' => (isset($request->mobile) ? $request->mobile : ''),
            'wallet' => (isset($request->wallet) ? $request->wallet : ''),
        ));
            // dd($data->links()->elements);
        $i = 1;
        $JsonFinal = array();
        // if (!empty($data)) {
        //     foreach ($data as $fmatch) {
        //         $id = base64_encode(serialize($fmatch->id));
        //         $b = route('details',['id'=>$fmatch->id]);
        //         $totalwinnings = 0;
        //         $total = 0;
        //         $totalbalance = 0;
        //         $totalbonus = 0;
        //         $totalcommission = 0;

        //         $totalbalance += $fmatch->balance;
        //         $totalwinnings += $fmatch->winning;
        //         $totalbonus += $fmatch->bonus;
        //         $totalcommission += $fmatch->commission;
        //         $total += $fmatch->bonus + $fmatch->winning + $fmatch->balance + $fmatch->commission;

        //         $a = '<a href="' . $b . '" style="text-decoration:underline;">' . $fmatch->user_id . '';
        //         $c = $fmatch->bonus + $fmatch->winning + $fmatch->balance + $fmatch->commission;
        //         $data = array(
        //             $fmatch->user_id,
        //             ucwords($fmatch->username),
        //             $fmatch->email,
        //             $fmatch->mobile,
        //             date('Y-m-d'),
        //             // 'Rs.' . round($fmatch->balance,2),
        //             // 'Rs.' . round($fmatch->winning,2),
        //             // 'Rs.' . round($fmatch->commission,2),
        //             // 'Rs.' . round($fmatch->bonus,2),
        //             // 'Rs.' . $c,
        //             round($fmatch->balance,2),
        //             round($fmatch->winning,2),
        //             round($fmatch->commission,2),
        //             round($fmatch->bonus,2),
        //             $c,
                    
        //         );
        //         $i++;
        //         $JsonFinal[] = $data;
        //     }
        // }

        $this->data['jsonFinal1'] = $data;
        // dd($this->data['jsonFinal1']);

        return view('admin.registerusers.userswallet',$this->data);
    }

    // public function userswallet_table()
    // {
    //     $query = DB::table('registerusers');
    //     if (request()->has('name')) {
    //         $name = request('name');
    //         if ($name != "") {
    //             $query->where('username', 'LIKE', '%' . $name . '%');
    //         }
    //     }
    //     if (request()->has('email')) {
    //         $email = request('email');
    //         if ($email != "") {
    //             $query->where('email', 'LIKE', '%' . $email . '%');
    //         }
    //     }
    //     if (request()->has('userid')) {
    //         $id = request('userid');
    //         if ($id != "") {
    //             $query->where('registerusers.id', $id);
    //         }
    //     }
    //     if (request()->has('mobile')) {
    //         $mobile = request('mobile');
    //         if ($mobile != "") {
    //             $query->where('mobile', $mobile);
    //         }
    //     }
    //     $data = $query->join('userbalances', 'userbalances.user_id', '=', 'registerusers.id')->orderBY('id', 'DESC')->select('registerusers.username', 'registerusers.email', 'registerusers.mobile', 'registerusers.team', 'userbalances.*')->get();
    //     $i = 1;
    //     $JsonFinal = array();
    //     if (!empty($data)) {
    //         foreach ($data as $fmatch) {
    //             $id = base64_encode(serialize($fmatch->id));
    //             $b = action('RegisterusersController@details', $fmatch->id);
    //             $totalwinnings = 0;
    //             $total = 0;
    //             $totalbalance = 0;
    //             $totalbonus = 0;
    //             $totalcommission = 0;

    //             $totalbalance += $fmatch->balance;
    //             $totalwinnings += $fmatch->winning;
    //             $totalbonus += $fmatch->bonus;
    //             $totalcommission += $fmatch->commission;
    //             $total += $fmatch->bonus + $fmatch->winning + $fmatch->balance + $fmatch->commission;

    //             $a = '<a href="' . $b . '" style="text-decoration:underline;">' . $fmatch->user_id . '';
    //             $c = $fmatch->bonus + $fmatch->winning + $fmatch->balance + $fmatch->commission;
    //             $data = array(
    //                 $fmatch->user_id,
    //                 ucwords($fmatch->username),
    //                 $fmatch->email,
    //                 $fmatch->mobile,
    //                 date('Y-m-d'),
    //                 // 'Rs.' . round($fmatch->balance,2),
    //                 // 'Rs.' . round($fmatch->winning,2),
    //                 // 'Rs.' . round($fmatch->commission,2),
    //                 // 'Rs.' . round($fmatch->bonus,2),
    //                 // 'Rs.' . $c,
    //                 round($fmatch->balance,2),
    //                 round($fmatch->winning,2),
    //                 round($fmatch->commission,2),
    //                 round($fmatch->bonus,2),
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
    
    public function userswallet_table()
    {   

        $i=0;
        $query = DB::table('registerusers');
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
              $i=1;
                $query->where('username', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $i=1;
                $query->where('email', 'LIKE', '%' . $email . '%');
            }
        }
        if (request()->has('userid')) {
            $id = request('userid');
            if ($id != "") {
                $i=1;
                $query->where('registerusers.id', $id);
            }
        }
        if (request()->has('mobile')) {
            $mobile = request('mobile');
            if ($mobile != "") {
                $i=1;
                $query->where('mobile', $mobile);
            }
        }

        $data = $query->join('userbalances', 'userbalances.user_id', '=', 'registerusers.id')->orderBY('id', 'DESC')->select('registerusers.username', 'registerusers.email', 'registerusers.mobile', 'registerusers.team', 'userbalances.*')->paginate(10);

        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                $id = base64_encode(serialize($fmatch->id));
                $b = route('details',['id'=>$fmatch->id]);
                $totalwinnings = 0;
                $total = 0;
                $totalbalance = 0;
                $totalbonus = 0;
                $totalcommission = 0;

                $totalbalance += $fmatch->balance;
                $totalwinnings += $fmatch->winning;
                $totalbonus += $fmatch->bonus;
                $totalcommission += $fmatch->commission;
                $total += $fmatch->bonus + $fmatch->winning + $fmatch->balance + $fmatch->commission;

                $a = '<a href="' . $b . '" style="text-decoration:underline;">' . $fmatch->user_id . '';
                $c = $fmatch->bonus + $fmatch->winning + $fmatch->balance + $fmatch->commission;
                $data = array(
                    $fmatch->user_id,
                    ucwords($fmatch->username),
                    $fmatch->email,
                    $fmatch->mobile,
                    date('Y-m-d'),
                    // 'Rs.' . round($fmatch->balance,2),
                    // 'Rs.' . round($fmatch->winning,2),
                    // 'Rs.' . round($fmatch->commission,2),
                    // 'Rs.' . round($fmatch->bonus,2),
                    // 'Rs.' . $c,
                    round($fmatch->balance,2),
                    round($fmatch->winning,2),
                    round($fmatch->commission,2),
                    round($fmatch->bonus,2),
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

    public function downloadusers()
    {
        if (request()->has('start') && request()->has('end')) {
            $start = request('start');
            $end = request('end');
            if ($start != "" && $end != "") {
                $stat = date('Y-m-d', strtotime($start));
                $send = date('Y-m-d', strtotime($end));
                $diff = strtotime($send) - strtotime($stat);
                $years = floor($diff / (365 * 60 * 60 * 24));
                $months = floor(($diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
                $days = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24) / (60 * 60 * 24));
                // echo"<pre>"; print_r($stat); echo"<pre>"; print_r($send);echo"<pre>"; print_r($days); die;
                if ($days > 31) {
                    Session::flash('message', 'Please select only one month duration');
                    Session::flash('alert-class', 'alert-danger');
                    return Redirect::back();
                }
            }
        }
        $output1 = "";
        $output1 .= '"User Id",';
        $output1 .= '"Team name",';
        $output1 .= '"Email Id",';
        $output1 .= '"User Name",';
        $output1 .= '"DOB",';
        $output1 .= '"Mobile num",';
        $output1 .= '"Gender",';
        $output1 .= '"State",';
        $output1 .= '"Referal Code",';
        $output1 .= '"PAN Uploaded",';
        $output1 .= '"Bank Uploaded",';
        $output1 .= '"PAN Number",';
        $output1 .= '"Bank A/C Num",';
        $output1 .= '"Bank Name",';
        $output1 .= '"Bank Branch",';
        $output1 .= '"Refered By",';
        $output1 .= '"Total Number of referals",';
        $output1 .= '"Days",';
        $output1 .= '"Signup Date",';
        $output1 .= '"Wallet Balance",';
        $output1 .= '"Bonus Wallet",';
        $output1 .= '"Bonus ExpiryDate",';
        $output1 .= '"Isverified",';
        $output1 .= '"IsDesposit",';
        $output1 .= '"IsAppDownload",';
        $output1 .= '"IsUniqueApp",';
        $output1 .= '"AppId",';
        $output1 .= "\n";
        $query = DB::table('registerusers');
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
                $query->where('username', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $query->where('email', 'LIKE', '%' . $email . '%');
            }
        }
        if (request()->has('start')) {
            $start = request('start');
            if ($start != "") {
                $query->whereDate('created_at', '>=', date('Y-m-d H:i:s', strtotime($start)));
            }
        }
        if (request()->has('end')) {
            $end = request('end');
            if ($end != "") {
                $query->whereDate('created_at', '<=', date('Y-m-d H:i:s', strtotime($end)));
            }
        }
        $getlist = $query->orderBY('username', 'ASC')->select('id', 'team', 'email', 'username', 'dob', 'mobile', 'gender', 'state', 'refercode', 'pan_verify', 'email_verify', 'mobile_verify', 'bank_verify', 'created_at', 'refer_id')->get();
        if (!empty($getlist)) {
            foreach ($getlist as $get) {
                $output1 .= '"' . $get->id . '",';
                $output1 .= '"' . $get->team . '",';
                $output1 .= '"' . $get->email . '",';
                $output1 .= '"' . $get->username . '",';
                $output1 .= '"' . $get->dob . '",';
                $output1 .= '"' . $get->mobile . '",';
                $output1 .= '"' . $get->gender . '",';
                $output1 .= '"' . $get->state . '",';
                $output1 .= '"' . $get->refercode . '",';
                if ($get->pan_verify == 1) {
                    $output1 .= '"Yes",';
                } else {
                    $output1 .= '"No",';
                }
                if ($get->bank_verify == 1) {
                    $output1 .= '"Yes",';
                } else {
                    $output1 .= '"No",';
                }
                if ($get->pan_verify == 1) {
                    $findpandetails = DB::table('pancard')->where('userid', $get->id)->select('pan_number')->first();
                    if (!empty($findpandetails)) {
                        $output1 .= '"' . $findpandetails->pan_number . '",';
                    } else {
                        $output1 .= '"",';
                    }
                } else {
                    $output1 .= '"",';
                }
                if ($get->bank_verify == 1) {
                    $findbankdetails = DB::table('bank')->where('userid', $get->id)->select('accno', 'bankname', 'bankbranch')->first();
                    if (!empty($findbankdetails)) {
                        $output1 .= '"' . $findbankdetails->accno . '",';
                        $output1 .= '"' . $findbankdetails->bankname . '",';
                        $output1 .= '"' . $findbankdetails->bankbranch . '",';
                    } else {
                        $output1 .= '"",';
                        $output1 .= '"",';
                        $output1 .= '"",';
                    }
                } else {
                    $output1 .= '"",';
                    $output1 .= '"",';
                    $output1 .= '"",';
                }
                $countrefers = 0;
                $rewarddays = "";
                $cggg = DB::table('registerusers')->where('refer_id', $get->id)->select('id')->get();
                if (!empty($cggg)) {
                    $countrefers = count($cggg);
                }
                $getdate = $get->created_at;
                $findreferals = DB::table('referedusers')->where('referid', $get->id)->where('claim_status', 0)->select('created_at')->get();
                if (!empty($findreferals)) {

                    if (isset($findreferals[$countrefers - 1]->created_at)) {
                        $rewarddate = strtotime(date('Y-m-d', strtotime($findreferals[$countrefers - 1]->created_at)));
                        $rewarddayss = $rewarddate - $getdate;
                        $rewarddays = round($rewarddayss / (60 * 60 * 24));

                    }
                }
                $bonusexpire = date('Y-m-d H:i:s', strtotime('+45 days', strtotime($get->created_at)));
                /* to check the refered code */
                $referedby = "";
                if ($get->refer_id != 0) {
                    $findrefer_registeruser = DB::table('registerusers')->where('id', $get->refer_id)->select('refercode')->first();
                    $referedby = $findrefer_registeruser->refercode;
                }
                $userbalance = DB::table('userbalances')->where('id', $get->id)->first();
                if ($get->email_verify == 1 && $get->mobile_verify == 1 && $get->pan_verify == 1 && $get->bank_verify == 1) {
                    $isver = 1;
                } else {
                    $isver = 0;
                }
                $androidapp1 = DB::table('androidappid')->where('userid', $get->id)->first();
                if (!empty($androidapp1)) {
                    $and1 = DB::table('androidappid')->where('appkey', $androidapp1->appkey)->count();
                    $aaaappiiiidd = $androidapp1->appkey;
                } else {
                    $and1 = 0;
                    $aaaappiiiidd = '';
                }
                if ($and1 == 1) {
                    $countapp = 1;
                } else {
                    $countapp = 0;
                }
                if (!empty($androidapp1)) {
                    $u = 1;
                } else {
                    $u = 0;
                }
                $isdeposit = DB::table('referedusers')->where('userid', $get->id)->where('referid', $get->refer_id)->count();
                if (!empty($isdeposit)) {
                    $iiii = 1;
                } else {
                    $iiii = 0;
                }
                $output1 .= '"' . $referedby . '",';
                $output1 .= '"' . $countrefers . '",';
                $output1 .= '"' . $rewarddays . '",';
                $output1 .= '"' . $get->created_at . '",';
                if (!empty($userbalance)) {
                    $uam = $userbalance->balance + $userbalance->bonus + $userbalance->winning;
                    $output1 .= '"' . $uam . '",';
                    $output1 .= '"' . $userbalance->bonus . '",';
                } else {
                    $output1 .= '"",';
                    $output1 .= '"",';
                }
                $output1 .= '"' . $bonusexpire . '",';
                $output1 .= '"' . $isver . '",';
                $output1 .= '"' . $iiii . '",';
                $output1 .= '"' . $u . '",';
                $output1 .= '"' . $countapp . '",';
                $output1 .= '"' . $aaaappiiiidd . '",';
                $output1 .= "\n";
            }
        }

        $filename = "Details-userwallet.csv";
        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename=' . $filename);
        echo $output1;
        exit;
    }

    public function downloadreferusers()
    {
        $output1 = "";
        $output1 .= '"User Id",';
        $output1 .= '"Team name",';
        $output1 .= '"Email Id",';
        $output1 .= '"Mobile num",';
    //    $output1 .= '"Unique App",';
        $output1 .= '"Referal Code",';
        $output1 .= '"Referal Count",';
        $output1 .= '"PanVerified Count",';
        $output1 .= '"BankVerified Count",';
        $output1 .= '"FirstDeposit Count",';
        $output1 .= '"Total 1st Deposit",';
        $output1 .= '"Total Added Fund",';
        $output1 .= '"FirstLevelCommission",';
        $output1 .= '"SecondLevelCommission",';
        $output1 .= '"ThirdLevelCommission",';
        $output1 .= '"TotalFirstDepostCommission",';
        $output1 .= '"FirstLevelContestProfit",';
        $output1 .= '"SecondLevelContestProfit",';
        $output1 .= '"ThirdLevelContestProfit",';
        $output1 .= '"TotalContestProfit",';
        $output1 .= '"TotalCommission",';
        $output1 .= "\n";
        $id = request('id');
        $ddd = 0;
        $ddd1 = 0;
        $flavafcfomm ='';
        $flavafcfomm1 =0;
        $slavafcfomm ='';
        $slavafcfomm2=0;
        $tlavafcfomm = '';
        $tlavafcfomm3=0;
        $totaffcomm =0;
        $flavconpro='';
        $flavconpro1 =0;
        $slavconpro ='';
        $slavconpro2=0;
        $tlavconpro='';
        $tlavconpro3=0;
        $totconpro=0;
        $countapp = 0;
        $data = DB::table('referalSummery')->get();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                   $output1 .= '"' . $fmatch->userid . '",';
                   $output1 .= '"' . $fmatch->team . '",';
                   $output1 .= '"' . $fmatch->email . '",';
                   $output1 .= '"' . $fmatch->mobile . '",';
                   $output1 .= '"' . $fmatch->refercode . '",';
                   $output1 .= '"' . $fmatch->referalcount . '",';
                   $output1 .= '"' . $fmatch->panverifycount . '",';
                   $output1 .= '"' . $fmatch->bankverifycount . '",';
                   $output1 .= '"' . $fmatch->fstDepositCount . '",';
                   $output1 .= '"' . $fmatch->totalFstDeposit . '",';
                   $output1 .= '"' . $fmatch->totalDeposit . '",';
                   $output1 .= '"' . $fmatch->fstlvlCommission . '",';
                   $output1 .= '"' . $fmatch->scndlvlCommission . '",';
                   $output1 .= '"' . $fmatch->thrdlvlCommission . '",';
                   $output1 .= '"' . $fmatch->totlFstDepositCommission . '",';
                   $output1 .= '"' . $fmatch->fstLvlConstProfit . '",';
                   $output1 .= '"' . $fmatch->scndLvlConstProfit . '",';
                   $output1 .= '"' . $fmatch->thrdLvlConstProfit . '",';
                   $output1 .= '"' .  $fmatch->totalConstProfit . '",';
                   $output1 .= '"' .  $fmatch->totalCommission . '",';
                   $output1 .= "\n";
               
            }
        }
        $filename = "Details-referalsummary.csv";
        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename=' . $filename);
        echo $output1;
        exit;   
    }

    public function verifybankaccount()
    {
        return view('admin.registerusers.verifybankaccount');
    }

    public function verifynetelleraccount()
    {
        return view('admin.registerusers.verifynetelleraccount');
    }

    public function verifyneteller_table()
    {
        $query = DB::table('netellers')->join('registerusers', 'registerusers.id', '=', 'netellers.userid')->select('registerusers.id as uid', 'registerusers.email', 'registerusers.username', 'registerusers.mobile', 'registerusers.neteller_verify', 'netellers.*')->where('netellers.status','0');
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
                $query->where('username', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $query->where('email', 'LIKE', '%' . $email . '%');
            }
        }
        if (request()->has('txn_amount')) {
            $txn_amount = request('txn_amount');
            if ($txn_amount != "") {
                $query->where('txn_amount', $txn_amount);
            }
        }
        if (request()->has('currency')) {
            $currency = request('currency');
            if ($currency != "") {
                $query->where('currency', $currency);
            }
        }
        if (request()->has('mobile')) {
            $mobile = request('mobile');
            if ($mobile != "") {
                $query->where('mobile', $mobile);
            }
        }
        if (request()->has('net_email')) {
            $net_email = request('net_email');
            if ($net_email != "") {
                $query->where('net_email', 'LIKE', '%' . $net_email . '%');
            }
        }
        if (request()->has('created_at')) {
            $created_at = request('created_at');
            if ($created_at != "") {
                $query->where('created_at', $created_at);
            }
        }
        $data = $query->orderBY('txn_date', 'ASC')->get();
        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                $id = $fmatch->id;
                $b = action('RegisterusersController@viewnetellerdetails', $id);
                $ext = pathinfo($fmatch->slip, PATHINFO_EXTENSION);
                $ggg = 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com/' . $fmatch->slip;
                if ($ext == 'pdf') {
                    $ex = '<a href="' . $ggg . '" target="_blank"><i class="fa fa-file-pdf-o" style="color:red;font-size:30px;"></i></a>';
                } else {
                    $ex = '<a href="' . $ggg . '" target="_blank"><img src="' . $ggg . '" style="max-width:100px;"></a>';
                }
                if ($fmatch->status == '1') {
                    $sta = 'Verified';
                } elseif ($fmatch->status == '0') {
                    $sta = 'Pending';
                } elseif ($fmatch->status == '2') {
                    $sta = 'Rejected';
                }
                $data = array(
                    $fmatch->uid,
                    ucwords($fmatch->username),
                    $fmatch->email,
                    $fmatch->net_email,
                    $fmatch->mobile,
                    $fmatch->txn_amount,
                    $fmatch->currency,
                    $fmatch->txn_id,
                    $ex,
                    $sta,
                    $fmatch->txn_date,
                    $fmatch->created_at,
                    '<a href="' . $b . '" class="btn-info btn">View Details</a>',
                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }


    public function verifybankaccount_table(Request $request)
    {
        $query = DB::table('bank')->join('registerusers', 'registerusers.id', '=', 'bank.userid')->select('registerusers.id as uid', 'registerusers.email', 'registerusers.username', 'registerusers.mobile', 'registerusers.mobile_verify', 'registerusers.email_verify', 'registerusers.pan_verify', 'bank.*');
        
        if ($request->has('name')) {
            $name = $request->name;
            if ($name != "") {
                $query->where('username', 'LIKE', '%' . $name . '%');
            }
        }
        if ($request->has('email')) {
            $email = $request->email;
            if ($email != "") {
                $query->where('email', 'LIKE', '%' . $email . '%');
            }
        }
        if ($request->has('status')) {
            $status = $request->status;
            if ($status != "") {
                $query->where('status', $status);
            }
        }
        if ($request->has('accnumber')) {
            $accnumber = $request->accnumber;
            if ($accnumber != "") {
                $query->where('accno', $accnumber);
            }
        }
        if ($request->has('ifcnumber')) {
            $ifcnumber = $request->ifcnumber;
            if ($ifcnumber != "") {
                $query->where('ifsc', $ifcnumber);
            }
        }
        if ($request->has('mobile')) {
            $mobile = $request->mobile;
            if ($mobile != "") {
                $query->where('mobile', $mobile);
            }
        }
        $data = $query->orderBY('created', 'ASC')->get();
        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                $id = $fmatch->id;
                $b = route('viewbankdetails', ['id'=>$id]);
                $ext = pathinfo($fmatch->image, PATHINFO_EXTENSION);
                $ggg = 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com/' . $fmatch->image;
                if ($ext == 'pdf') {
                    $ex = '<a href="' . $ggg . '" target="_blank"><i class="fa fa-file-pdf-o" style="color:red;font-size:30px;"></i></a>';
                } else {
                    $ex = '<a href="' . $ggg . '" target="_blank"><img src="' . $ggg . '" style="max-width:100px;"></a>';
                }
                if ($fmatch->status == '1') {
                    $sta = 'Verified';
                } elseif ($fmatch->status == '0') {
                    $sta = 'Pending';
                } elseif ($fmatch->status == '2') {
                    $sta = 'Cancel';
                }
                $data = array(
                    $fmatch->uid,
                    ucwords($fmatch->username),
                    ucwords($fmatch->accountholder),
                    $fmatch->email,
                    $fmatch->mobile,
                    $fmatch->accno,
                    $fmatch->ifsc,
                    $fmatch->bankname,
                    $fmatch->bankbranch,
                    $fmatch->state,
                    $ex,
                    $sta,
                    $fmatch->created,
                    '<a href="' . $b . '" class="btn-info btn">View Details</a>',
                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    
    public function viewnetellerdetails($id)
    {
        $netellersdetail = DB::table('netellers')->where('netellers.id', $id)->join('registerusers', 'registerusers.id', '=', 'netellers.userid')->select('netellers.*', 'registerusers.email')->first();
        if (!empty($netellersdetail)) {
            return view('registerusers.viewnetellersdetail', compact('netellersdetail'));
        } else {
            return Redirect::back();
        }
    }

    public function viewpandetails($id)
    {
        $pancarddetails = DB::table('pancard')->where('pancard.id', $id)->join('registerusers', 'registerusers.id', '=', 'pancard.userid')->select('pancard.*', 'registerusers.email')->first();
        if (!empty($pancarddetails)) {
            return view('admin.registerusers.viewpandetails', compact('pancarddetails'));
        } else {
            return Redirect::back();
        }
    }

    public function viewbankdetails($id)
    {

        $pancarddetails = DB::table('bank')->where('bank.id', $id)->join('registerusers', 'registerusers.id', '=', 'bank.userid')->select('bank.*', 'registerusers.pan_verify', 'registerusers.email', 'registerusers.mobile', 'registerusers.username')->first();
        if (!empty($pancarddetails)) {
            return view('admin.registerusers.viewbankdetails', compact('pancarddetails'));
        } else {
            return Redirect::back();
        }
    }

    public function verifypan()
    {
        return view('admin.registerusers.verifypan');
    }

    public function verifypan_table()
    {
        $query = DB::table('pancard')->join('registerusers', 'registerusers.id', '=', 'pancard.userid')->select('registerusers.email', 'registerusers.mobile', 'registerusers.username', 'registerusers.mobile_verify', 'registerusers.email_verify', 'pancard.*');
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
                $query->where('username', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $query->where('email', 'LIKE', '%' . $email . '%');
            }
        }
        if (request()->has('status')) {
            $status = request('status');
            if ($status != "") {
                $query->where('pancard.status', $status);
            }
        }
        if (request()->has('pannumber')) {
            $pannumber = request('pannumber');
            if ($pannumber != "") {
                $query->where('pan_number', $pannumber);
            }
        }
        if (request()->has('mobile')) {
            $mobile = request('mobile');
            if ($mobile != "") {
                $query->where('mobile', $mobile);
            }
        }
        $data = $query->orderBY('created', 'ASC')->get();
        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                $b = route('viewpandetails',['id'=>$fmatch->id]);
                $ext = pathinfo($fmatch->image, PATHINFO_EXTENSION);
                if ($ext == 'pdf') {
                    $ex = '<a href="' . 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com'. '/' . $fmatch->image . '" target="_blank" download><i class="fa fa-file-pdf-o" style="color:red;font-size:30px;"></i></a>';
                } else {
                    $ex = '<a href="' . 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com' . '/' . $fmatch->image . '" target="_blank" download><img src="' . 'https://sports-inning-bucket.s3.ap-south-1.amazonaws.com' . '/' . $fmatch->image . '" style="max-width:100px;"></a>';
                }
                if ($fmatch->status == '1') {
                    $sta = 'Verified';
                } elseif ($fmatch->status == '0') {
                    $sta = 'Pending';
                } elseif ($fmatch->status == '2') {
                    $sta = 'Cancel';
                }
                $data = array(
                    $fmatch->userid,
                    ucwords($fmatch->username),
                    $fmatch->email,
                    $fmatch->mobile,
                    $fmatch->pan_dob,
                    $fmatch->pan_number,
                    $ex,
                    $sta,
                    $fmatch->created,
                    '<a href="' . $b . '" class="btn-info btn">View Details</a>',
                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;

    }

    public function withdraw_amount()
    {
        return view('admin.registerusers.withdraw_amount');
    }

    // public function withdrawl_amount_table()
    // {
    //     date_default_timezone_set('Asia/Kolkata');
    //     $query = DB::table('withdraw')->join('registerusers', 'registerusers.id', '=', 'withdraw.user_id')->select('registerusers.*', 'withdraw.*', 'registerusers.id as reg_id', 'withdraw.id as withdraw_id', 'registerusers.activation_status as reg_status', 'withdraw.status as withdraw_status', 'withdraw.amount as withdraw_amount', 'withdraw.created_at as withdraw_request');
    //     if (request()->has('status')) {
    //         $status = request('status');
    //         if ($status == 1) {
    //             if (request()->has('start_date')) {
    //                 $start_date = request('start_date');
    //                 //           $start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime(request('start_date'))));
    //                 if ($start_date != "") {
    //                     $query->whereDate('withdraw.approved_date', '>=', date('Y-m-d', strtotime($start_date)));
    //                 }
    //             }
    //             if (request()->has('end_date')) {
    //                 $end_date = request('end_date');
    //                 if ($end_date != "") {
    //                     $query->whereDate('withdraw.approved_date', '<=', date('Y-m-d', strtotime($end_date)));
    //                 }
    //             }
    //         }
    //     } else {
    //         if (request()->has('start_date')) {
    //             $start_date = request('start_date');
    //             //           $start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime(request('start_date'))));
    //             if ($start_date != "") {
    //                 $query->whereDate('withdraw.created_at', '>=', date('Y-m-d', strtotime($start_date)));
    //             }
    //         }
    //         if (request()->has('end_date')) {
    //             $end_date = request('end_date');
    //             if ($end_date != "") {
    //                 $query->whereDate('withdraw.created_at', '<=', date('Y-m-d', strtotime($end_date)));
    //             }
    //         }
    //     }
    //     if (request()->has('email')) {
    //         $email = request('email');
    //         if ($email != "") {
    //             $query->where('registerusers.email', $email);
    //         }
    //     }
    //     if (request()->has('mobile')) {
    //         $mobile = request('mobile');
    //         if ($mobile != "") {
    //             $query->where('mobile', $mobile);
    //         }
    //     }
    //     if (request()->has('type')) {
    //         $type = request('type');
    //         if ($type != "") {
    //             $query->where('withdraw.type', $type);
    //         }
    //         else{
    //             $query->where('withdraw.type', 'Bank');
    //         }
    //     }
    //     if (request()->has('paytm_mobile')) {
    //         $paytm_mobile = request('paytm_mobile');
    //         if ($paytm_mobile != "") {
    //             $query->where('registerusers.paytm_number', $paytm_mobile);
    //         }
    //     }
    //     if (request()->has('status')) {
    //         $status = request('status');
    //         if ($status != "") {
    //             $query->where('withdraw.status', $status);
    //         }
    //     }
    //     $data = $query->orderBY('withdraw.created_at', 'DESC')->get();

    //     $i = 1;
    //     $JsonFinal = array();
    //     if (!empty($data)) {
    //         foreach ($data as $fmatch) {
    //             $bankstatus = DB::table('bank')->where('userid', $fmatch->reg_id)->first();
    //             $b = action('RegisterusersController@details', $fmatch->reg_id);
    //             $a = '<a href="' . $b . '">' . $fmatch->reg_id . '';
    //             $e = action('RegisterusersController@approve');
    //             if ($fmatch->approved_date != '0000-00-00 00:00:00') {
    //                 if ($fmatch->approved_date != NULL || $fmatch->approved_date != '') {
    //                     $c = date('d M Y H:i:s', strtotime($fmatch->approved_date));
    //                 } else {
    //                     $c = '';
    //                 }
    //             } else {
    //                 $c = '';
    //             }
    //             $usrid = $fmatch->withdraw_id;

    //             if ($fmatch->withdraw_status == 0 || $fmatch->withdraw_status == 3 ) {
    //                  $d = '<form class="form-horizontal form-label-left" action="' . $e . '" method="post">
    //               <input type="hidden" name="_token"  value="' . csrf_token() . '">
    //                  <input type="text" class="form-control" placeholder="Enter comment" name="comment" required>
    //                  <input type="text" class="form-control" placeholder="Enter UTR/Ref_no" name="ref_no">
    //                  <input type="hidden" name="id" value="' . $fmatch->withdraw_id . '">
    //                  <input type="hidden" name="type" value="' . $fmatch->type . '">
    //                  <input type="hidden" name="uid" value="' . $fmatch->reg_id . '">
    //                  <input type="hidden" name="amount" value="' . $fmatch->withdraw_amount . '">
    //                  <input type="hidden" name="type" value="' . $fmatch->type . '">
    //                  <input type="submit" value="Approve" name="approve" maxlength="20" class="btn tbn-info approve" style="color:#000;margin-top:3px;">
    //                  <input type="submit" value="Cancel" name="cancel" maxlength="20" class="btn tbn-info approve" style="color:#000;margin-top:3px;">
    //              </form>';
    //             } else {
    //                 $d = $fmatch->comment;
    //             }
    //             $accno = "";
    //             $ifsc = "";
    //             $bankname = "";
    //             $bankbranch = "";
    //             $accountholder = '';
    //             if (!empty($bankstatus)) {
    //                 $accno = $bankstatus->accno;
    //                 $ifsc = $bankstatus->ifsc;
    //                 $bankname = $bankstatus->bankname;
    //                 $bankbranch = $bankstatus->bankbranch;
    //                 $accountholder = $bankstatus->accountholder;
    //             }
    //             $data = array(
    //                 '<input type="checkbox" id="accept" name = "accept" value = "'.$usrid.'">',
    //                 $a,
    //                 ' ' . $accno . ' ',
    //                 $fmatch->paytm_number,
    //                 $fmatch->type,
    //                 $fmatch->amount,
    //                 $fmatch->netamount,
    //                 strtoupper($accountholder),
    //                 $fmatch->withdraw_request_id,
    //                 $ifsc,
    //                 $bankname,
    //                 $bankbranch,
    //                 $fmatch->email,
    //                 $fmatch->mobile,

    //                 date('d-M-Y H:i:s', strtotime($fmatch->withdraw_request)),
    //                 $c,
    //                 $fmatch->ref_no,
    //                 $fmatch->NetellerEmail,
    //                 $fmatch->SkrillEmail,
    //                 $d,
    //             );
    //             $i++;
    //             $JsonFinal[] = $data;
    //         }
    //     }

    //     $jsonFinal1 = json_encode(array('data' => $JsonFinal));
    //     echo $jsonFinal1;
    //     die;
    // }
    public function withdrawl_amount_table()
    {
        date_default_timezone_set('Asia/Kolkata');
        $query = DB::table('withdraw')->join('registerusers', 'registerusers.id', '=', 'withdraw.user_id')->select('registerusers.*', 'withdraw.*', 'registerusers.id as reg_id', 'withdraw.id as withdraw_id', 'registerusers.activation_status as reg_status', 'withdraw.status as withdraw_status', 'withdraw.amount as withdraw_amount', 'withdraw.created_at as withdraw_request');

        if (request()->has('status')) {
            $status = request('status');
            if ($status == 1) {
                if (request()->has('start_date')) {
                    $start_date = request('start_date');
                    //          $start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime(request('start_date'))));
                    if ($start_date != "") {
                        $query->whereDate('withdraw.approved_date', '>=', date('Y-m-d', strtotime($start_date)));
                        $j=1;
                    }
                }
                if (request()->has('end_date')) {
                    $end_date = request('end_date');
                    if ($end_date != "") {
                        $query->whereDate('withdraw.approved_date', '<=', date('Y-m-d', strtotime($end_date)));
                        $j=1;
                    }
                }
            }
        } else {
            if (request()->has('start_date')) {
                $start_date = request('start_date');
                //          $start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime(request('start_date'))));
                if ($start_date != "") {
                    $query->whereDate('withdraw.created_at', '>=', date('Y-m-d', strtotime($start_date)));
                    $j=1;
                }
            }
            if (request()->has('end_date')) {
                $end_date = request('end_date');
                if ($end_date != "") {
                    $query->whereDate('withdraw.created_at', '<=', date('Y-m-d', strtotime($end_date)));
                    $j=1;
                }
            }
        }
        if (request()->has('email')) {
            $email = request('email');
            if ($email != "") {
                $query->where('registerusers.email', $email);
                $j=1;
            }
        }
        if (request()->has('mobile')) {
            $mobile = request('mobile');
            if ($mobile != "") {
                $query->where('mobile', $mobile);
                $j=1;
            }
        }
        // if (request()->has('type')) {
        //     $type = request('type');
        //     if ($type != "") {
        //         $query->where('withdraw.type', $type);
        //         $j=1;
        //     }
        //     else{
        //         $query->where('withdraw.type', 'Bank');
        //     }
        // }
        if (request()->has('paytm_mobile')) {
            $paytm_mobile = request('paytm_mobile');
            if ($paytm_mobile != "") {
                $query->where('registerusers.paytm_number', $paytm_mobile);
                $j=1;
            }
        }
        if (request()->has('status')) {
            $status = request('status');
            if ($status != "") {
                $query->where('withdraw.status', $status);
                $j=1;
            }
        }
        $data = $query->orderBY('withdraw.created_at', 'DESC')->get();

        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                $bankstatus = DB::table('bank')->where('userid', $fmatch->reg_id)->first();
                $b = route('details', ['id'=>$fmatch->reg_id]);
                $a = '<a href="' . $b . '">' . $fmatch->reg_id . '';
                $e = route('approve');
                if ($fmatch->approved_date != '0000-00-00 00:00:00') {
                    if ($fmatch->approved_date != NULL || $fmatch->approved_date != '') {
                        $c = date('d M Y H:i:s', strtotime($fmatch->approved_date));
                    } else {
                        $c = '';
                    }
                } else {
                    $c = '';
                }
                $usrid = $fmatch->withdraw_id;

                if ($fmatch->withdraw_status == 0 || $fmatch->withdraw_status == 3 ) {
                     $d = '<form class="form-horizontal form-label-left" action="' . $e . '" method="post">
                     <input type="hidden" name="_token"  value="' . csrf_token() . '">
                        <input type="text" class="form-control" placeholder="Enter comment" name="comment" required>
                        <input type="text" class="form-control" placeholder="Enter UTR/Ref_no" name="ref_no">
                        <input type="hidden" name="id" value="' . $fmatch->withdraw_id . '">
                        <input type="hidden" name="type" value="' . $fmatch->type . '">
                        <input type="hidden" name="uid" value="' . $fmatch->reg_id . '">
                        <input type="hidden" name="amount" value="' . $fmatch->withdraw_amount . '">
                        <input type="hidden" name="type" value="' . $fmatch->type . '">
                        <input type="submit" value="Approve" name="approve" maxlength="20" class="btn tbn-info approve" style="color:#000;margin-top:3px;">
                        <input type="submit" value="Cancel" name="cancel" maxlength="20" class="btn tbn-info approve" style="color:#000;margin-top:3px;">
                    </form>';
                } else {
                    $d = $fmatch->comment;
                }
                $accno = "";
                $ifsc = "";
                $bankname = "";
                $bankbranch = "";
                $accountholder = '';
                if (!empty($bankstatus)) {
                    $accno = $bankstatus->accno;
                    $ifsc = $bankstatus->ifsc;
                    $bankname = $bankstatus->bankname;
                    $bankbranch = $bankstatus->bankbranch;
                    $accountholder = $bankstatus->accountholder;
                }
                $data = array(
                    '<input type="checkbox" id="accept" name = "accept" value = "'.$usrid.'">',
                    $a,
                    ' ' . $accno . ' ',
                    $fmatch->paytm_number,
                    $fmatch->type,
                    $fmatch->amount,
                    $fmatch->netamount,
                    strtoupper($accountholder),
                    $fmatch->withdraw_request_id,
                    $ifsc,
                    $bankname,
                    $bankbranch,
                    $fmatch->email,
                    $fmatch->mobile,

                    date('d-M-Y H:i:s', strtotime($fmatch->withdraw_request)),
                    $c,
                    $fmatch->ref_no,
                    $fmatch->NetellerEmail,
                    $fmatch->SkrillEmail,
                    $d,
                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;

    }

    public function downloadwithdrawl()
    {
        $output1 = "";
        $output1 .= '"User Id",';
        $output1 .= '"Account Number",';
        $output1 .= '"Withdrawl Amount",';
        $output1 .= '"User Name",';
        $output1 .= '"Withdraw RequestId",';
        $output1 .= '"Bank IFSC Code",';
        $output1 .= '"Bank Name",';
        $output1 .= '"Bank Branch",';
        $output1 .= '"User Email",';
        $output1 .= '"Requested Date",';
        $output1 .= '"Approved Date",';
        $output1 .= '"Admin comment",';
        $output1 .= "\n";
        $query = DB::table('withdraw')->join('registerusers', 'registerusers.id', '=', 'withdraw.user_id')->join('bank', 'bank.userid', '=', 'registerusers.id')->join('pancard', 'pancard.userid', '=', 'registerusers.id')->where('withdraw.status', '0')->select('registerusers.*', 'bank.*', 'pancard.*', 'withdraw.*', 'registerusers.id as reg_id', 'bank.id as bank_id', 'pancard.id as pan_id', 'withdraw.id as withdraw_id', 'registerusers.activation_status as reg_status', 'bank.status as bank_status', 'pancard.status as pan_status', 'withdraw.status as withdraw_status', 'withdraw.amount as withdraw_amount', 'withdraw.created as withdraw_request');
        if (request()->has('start_date')) {
            $start_date = request('start_date');
            $start_date = date('Y-m-d H:i:s', strtotime('-30 minutes', strtotime(request('start_date'))));
            if ($start_date != "") {
                $query->whereDate('withdraw.created', '>=', date('Y-m-d', strtotime($start_date)));
            }
        }
        if (request()->has('end_date')) {
            $end_date = request('end_date');
            if ($end_date != "") {
                $query->whereDate('withdraw.created', '<=', date('Y-m-d', strtotime($end_date)));
            }
        }
        $getlist = $query->orderBY('withdraw.created', 'DESC')->get();
        if (!empty($getlist)) {
            foreach ($getlist as $get) {
                $output1 .= '"' . $get->reg_id . '",';
                $output1 .= "'" . $get->accno . ",";
                $output1 .= '"' . $get->withdraw_amount . '",';
                $output1 .= '"' . strtoupper($get->username) . '",';
                $output1 .= '"' . $get->withdraw_request_id . '",';
                $output1 .= '"' . strtoupper($get->ifsc) . '",';
                $output1 .= '"' . strtoupper($get->bankname) . '",';
                $output1 .= '"' . strtoupper($get->bankbranch) . '",';
                $output1 .= '"' . $get->email . '",';
                $output1 .= '"' . date('d-M-Y', strtotime($get->withdraw_request)) . '",';
                $output1 .= '"",';
                $output1 .= '"",';
                $output1 .= "\n";
            }
        }
        $filename = "Details-userwithdrawl.csv";
        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename=' . $filename);
        echo $output1;
        exit;
    }

    public function uploadwithdrawlexcel(Request $request)
    {
        $input = $request->all();
        if (isset($input['file'])) {
            $image = $request->file('file');
            $filename = $image->getClientOriginalName();;
            $realpath = $image->getRealPath();
            $file = fopen($realpath, "r");
            $header = fgetcsv($file);

            $escapedHeader = [];
            //validate
            foreach ($header as $key => $value) {
                $lheader = strtolower($value);
                $escapedItem = preg_replace('/[^a-z]/', '', $lheader);
                array_push($escapedHeader, $escapedItem);
            }
            //looping through othe columns
            while ($columns = fgetcsv($file)) {
                if ($columns[0] == "") {
                    continue;
                }
                //trim data
                // foreach ($columns as $key => &$value) {
                // $value=preg_replace('/\D/','',$value);
                // }
                $data = array_combine($escapedHeader, $columns);
                // setting type
                if ($data['admincomment'] != "") {
                    if ($data['approveddate'] != "") {
                        $findapproveddate = $dataupdate['approved_date'] = date('Y-m-d', strtotime($data['approveddate']));
                    } else {
                        $findapproveddate = $dataupdate['approved_date'] = date('Y-m-d H:i:s');
                    }
                    $uid = $data['userid'];
                    $amount = $data['withdrawlamount'];
                    $data['admincomment'] = $dataupdate['comment'] = $data['admincomment'];
                    $dataupdate['status'] = 1;
                    $dataupdate['ref_no'] = $data['utrrefno'];
                    $finduserdetails = DB::table('withdraw')->where('withdraw.withdraw_request_id', $data['withdrawrequestid'])->join('registerusers', 'registerusers.id', '=', 'withdraw.user_id')->select('user_id', 'registerusers.email', 'registerusers.team', 'withdraw_request_id')->first();
                    $rowCOllection = DB::table('withdraw')->where('withdraw.withdraw_request_id', $data['withdrawrequestid'])->update($dataupdate);
                    $findtransactiondate = DB::table('transactions')->where('transaction_id', $finduserdetails->withdraw_request_id)->first();
                    if (!empty($findtransactiondate)) {
                        $tdata['paymentstatus'] = 'Confirmed';
                        $tdata['created_at'] = $findtransactiondate->created_at;
                        $findtransactiondetails = DB::table('transactions')->where('transaction_id', $finduserdetails->withdraw_request_id)->update($tdata);
                    }
                    //mail//
                    $email = $finduserdetails->email;
                    $emailsubject = 'Withdraw Request approved';
                    $content = '<p><strong>Hello ' . ucwords($finduserdetails->team) . ' </strong></p>';
                    $content .= '<p>Your withdrawl request of Rs.' . $data['withdrawlamount'] . ' has been approved successfully.</p>';
                    //$content.='<p><strong>'.$input['comment'].'</strong></p>';
                    $content .= '<p></p>';
                    $msg = Helpers::mailheader();
                    $msg .= Helpers::mailbody($content);
                    $msg .= Helpers::mailfooter();
                    Helpers::mailsentFormat($email, $emailsubject, $msg);
                    //notifications//
                    $notificationdata['userid'] = $finduserdetails->user_id;
                    $notificationdata['title'] = 'Withdraw Request Approved successfully of amount Rs.' . $data['withdrawlamount'];
                    DB::table('notifications')->insert($notificationdata);
                    //push notifications//
                    $titleget = 'Withdrawl Request !';
                    Helpers::sendnotification($titleget, $notificationdata['title'], '', $finduserdetails->user_id);
                    //end push notifications//
                }
            }
            //message show//
            Session::flash('message', 'Withdraw Request Approved successfully!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }
        die;
    }

    public function downloadwithdrawl1()
    {
        require_once("./phpexcel/PHPExcel.php");
        $objPHPExcel = new PHPExcel;
        // set default font
        $objPHPExcel->getDefaultStyle()->getFont()->setName('Calibri');
        // set default font size
        $objPHPExcel->getDefaultStyle()->getFont()->setSize(10);
        // create the writer
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, "Excel2007");
        // currency format, € with < 0 being in red color
        $currencyFormat = '#,#0.## \€;[Red]-#,#0.## \€';
        // number format, with thousands separator and two decimal points.
        $numberFormat = '#,#0.##;[Red]-#,#0.##';
        // writer already created the first sheet for us, let's get it
        $objSheet = $objPHPExcel->getActiveSheet();
        // rename the sheet
        $objSheet->setTitle('My sales report');
        // let's bold and size the header font and write the header
        // as you can see, we can specify a range of cells, like here: cells from A1 to A4
        $objSheet->getStyle('A1:L1')->getFont()->setBold(true)->setSize(12);

        // write header
        $objSheet->getCell('A1')->setValue('Sno');
        $objSheet->getCell('B1')->setValue('User id');
        $objSheet->getCell('C1')->setValue('User Name');
        $objSheet->getCell('D1')->setValue('Total Amount');
        $objSheet->getCell('E1')->setValue('Due Amount');
        $objSheet->getCell('F1')->setValue('Complete Amount');
        $objSheet->getCell('G1')->setValue('Account No.');
        $objSheet->getCell('H1')->setValue('IFSC Code');
        // we could get this data from database, but here we are writing for simplicity
    }

    public function viewtransactions($uid)
    {

        return view('admin.registerusers.viewtransactions', compact('uid'));
    }

    public function viewtransactions_table($uid)
    {
        date_default_timezone_set("Asia/Kolkata");
        $query = DB::table('transactions')->where('transactions.userid', $uid);
        if (request()->has('start_date')) {
            $start_date = request('start_date');
            if ($start_date != "") {
                $query->whereDate('transactions.created_at', '>=', date('Y-m-d', strtotime($start_date)));
            }
        }

        if (request()->has('end_date')) {
            $end_date = request('end_date');
            if ($end_date != "") {
                $query->whereDate('transactions.created_at', '<=', date('Y-m-d', strtotime($end_date)));
            }
        }
        /*if(request()->has('start_date') || request()->has('end_date')){
            $allplayers = $query->orderBY('transactions.created','DESC')->join('registerusers','registerusers.id','=','transactions.userid')->select('registerusers.email','transactions.*')->get();
        }*/
        $d = array('uid' => $uid);
        $data = $query->paginate(5000);
        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $fmatch) {
                $userrs = DB::table('registerusers')->where('id', $fmatch->userid)->first();
                if (!empty($userrs)) {
                    $email = $userrs->email;
                }
                $matchkeyy = '';
                if (!empty($fmatch->challengeid)) {
                    $mykeeey = DB::table('matchchallenges')->where('id', $fmatch->challengeid)->select('matchkey')->first();
                    if (!empty($mykeeey)) {
                        $matchkeyy = $mykeeey->matchkey;
                    }
                }

                $data = array(
                    $fmatch->userid,
                    $email,
                    date('Y-m-d', strtotime($fmatch->created_at)),
                    date('h:i:s a', strtotime($fmatch->created_at)),
                    $matchkeyy,
                    $fmatch->challengeid,
                    $fmatch->bonus_amt,
                    $fmatch->addfund_amt,
                    $fmatch->win_amt,
                    $fmatch->win_amt + $fmatch->addfund_amt + $fmatch->bonus_amt,
                    $fmatch->cons_bonus,
                    $fmatch->cons_amount,
                    $fmatch->cons_win,
                    $fmatch->cons_win + $fmatch->cons_amount + $fmatch->cons_bonus,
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

        // return view('registerusers.viewtransactions',compact('allplayers','uid'));
        // return view('registerusers.viewtransactions',compact('allplayers','data'));
    }

    // Payout for Bank and Paytm
    public function approve(Request $request){
        // dd($request->all());
            $id = $request->id;
            $uid = $request->uid;
            $amount = $request->amount;
            $comment = $request->comment;
            $ref_no = $request->ref_no;
            date_default_timezone_set('Asia/Kolkata');
            $finduserdetails = DB::table('withdraw')->where('withdraw.id',$id)->join('registerusers','registerusers.id','=','withdraw.user_id')->select('withdraw.user_id','withdraw.status','registerusers.email as email','registerusers.team','withdraw.withdraw_request_id as wd_id','registerusers.paytm_number')->first();
            $withdrawid = $finduserdetails->wd_id;
            if(!empty($request->approve)){
                if($finduserdetails->status == 0 || $finduserdetails->status == 3){
                if($request->approve=='Approve'){
                        $flag=0;
                        if($request->type =='Bank'){
                            $flag = 1;
                        }
                        elseif($request->type =='upi'){
                            $flag = 1;
                        }
                        else{
                            // paytm code //
                            require_once('config_paytm.php');
                            require_once('encdec_paytm.php');
                            $famount = (2 / 100) * $amount;
                            $samount = (18 / 100) * $famount;
                            $paytmamount = $amount - ($famount + $samount);
                            $todate = date('Y-m-d H:i:s');
                            $settings = DB::table('registerusers')->where('id',$uid)->first();
                            $txnid= $finduserdetails->wd_id;
                            $getvalues['txnid'] = $txnid;
                            $todaysdate = date('Y-m-d');
                            $todate = date('Y-m-d H:i:s');
                            $paytmParams = array();
                            $paytmParams["orderId"] = $txnid;
                            $paytmParams["subwalletGuid"]      = PAYTM_SALES_WALLET_GUID;
                            $paytmParams["beneficiaryPhoneNo"] = $settings->paytm_number;
                            $paytmParams["amount"]             = $paytmamount;
                            $paytmParams["merchantGuid"]             = PAYTM_MERCHANT_GUID;
                            $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);
                            $checksum = PaytmChecksum::generateSignature($post_data, PAYTM_MERCHANT_KEY);
                            $x_mid      = PAYTM_MERCHANT_MID;
                            $x_checksum = $checksum;
                            $ch = curl_init(PAYTM_GRATIFICATION);
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
                            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", "x-mid: " . $x_mid, "x-checksum: " . $x_checksum)); 
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
                            $response = curl_exec($ch);
                            $getfinalresult = json_decode($response, true);
                            if(!empty($getfinalresult)){
                              $statusget = $getfinalresult['status'];
                               //$referid = $getfinalresult->response->walletSysTransactionId;
                               if($statusget=='ACCEPTED'){
                                   $flag=1;
                            $data['comment'] = $comment;
                            $data['approved_date']=date('Y-m-d H:i:s');
                            $data['status']=1;
                            //$data['ref_no']= $referid;
                            $data['requestType'] ='paytm';
                            $rowCOllection = DB::table('withdraw')->where('id',$id)->update(['comment' => $comment,
                             'approved_date' => date('Y-m-d H:i:s'),'status' =>1, //'ref_no' => $referid, 
                             'paytmamount' => $paytmamount]);
                            Session::flash('message', $getfinalresult['statusMessage']);
                                    Session::flash('alert-class', 'alert-success');
                                    return Redirect::back();
                               }else{
                                   Session::flash('message', $getfinalresult['statusMessage']);
                                    Session::flash('alert-class', 'alert-danger');
                                    return Redirect::back();
                               }
                           }
                        }
                        if($flag==1){
                            $data['comment']=$comment;
                            $data['approved_date']=date('Y-m-d H:i:s');
                            $data['status']=1;
                            $data['ref_no']=$ref_no;
                            $rowCOllection = DB::table('withdraw')->where('id',$id)->update($data);
                            // $currentwinning = DB::table('userbalances')->where('user_id',$uid)->first();
                            // $userrbal['winning'] = $currentwinning->winning + $paytmamount;
                            // DB::table('userbalances')->where('user_id',$uid)->update($userrbal);
                            $findtransactiondate = DB::table('transactions')->where('transaction_id',$withdrawid)->first();
                            $tdata['paymentstatus'] = 'Confirmed';
                            $tdata['created_at'] = $findtransactiondate->created_at;
                            $findtransactiondetails  = DB::table('transactions')->where('transaction_id',$finduserdetails->wd_id)->update($tdata);
                            //mail//
                            $email = $finduserdetails->email;
                            $emailsubject = 'Withdraw Request approved';
                            $content='<p><strong>Hello '.ucwords($finduserdetails->team).' </strong></p>';
                            $content.='<p>Your withdrawl request of Rs.'.$amount.' has been approved successfully.</p>';
                            //$content.='<p><strong>'.$input['comment'].'</strong></p>';
                            $content.='<p></p>';
                //          $msg = Helpers::mailheader();
                            // $msg= Helpers::mailbody($content);
                //          $msg.= Helpers::mailfooter();
                //          Helpers::mailsentFormat($email,$emailsubject,$msg);
                            // $datamessage['email'] = $email;
                            // $datamessage['subject'] = $emailsubject;
                            // $datamessage['content'] = $msg;
                            // Helpers::mailSmtpSend($datamessage);
                            //notifications//
                            $notificationdata['userid'] = $finduserdetails->user_id;
                            $notificationdata['title'] = 'Withdraw Request Approved successfully of amount Rs.'.$amount;
                            DB::table('notifications')->insert($notificationdata);
                            //push notifications//
                            $titleget = 'Withdrawl Request Approved!';
                            // Helpers::sendnotification($titleget,$notificationdata['title'],'',$finduserdetails->user_id);
                            Session::flash('message', 'Withdraw Request Approved successfully!');
                            Session::flash('alert-class', 'alert-success');
                            return Redirect::back();
                        }else{
                            Session::flash('message', 'Oops something went wrong!');
                            Session::flash('alert-class', 'alert-danger');
                            return Redirect::back();
                        }
                    //end push notifications//
                    //message show//
                }
            }
        }
            if($request->cancel =='Cancel'){
              $withdrawstatus =  DB::table('withdraw')->where('id',$id)->first();
              if(!empty($withdrawstatus)){
                  if($withdrawstatus->status != 2){
              $datas['comment']=$comment;
              $datas['approved_date']=date('Y-m-d H:i:s');
              $datas['status']=2;
              $datas['ref_no']=$ref_no;
              $rowCOllection = DB::table('withdraw')->where('id',$id)->update($datas);
              $getdata = DB::table('withdraw')->where('id',$uid)->first();
              $findtransactiondate = DB::table('transactions')
              ->where('userid',$uid)
              ->where('type','Withdrew Cash')->where('amount',$amount)->where('paymentstatus', 'pending')->orderBy('id','desc')
              ->first();
              if(!empty($findtransactiondate)){
                $tdataa['bal_comm_amt'] = $findtransactiondate->cons_comm;
                $tdataa['win_amt'] = $findtransactiondate->cons_win;
              }
              else{
                $tdataa['bal_comm_amt'] = 0;
                $tdataa['win_amt'] = 0;
              }
              $userrbal['commission'] = 0;
               date_default_timezone_set('Asia/Kolkata');
              $currentwinning = DB::table('userbalances')->where('user_id',$uid)->first();
              $userrbal['winning'] = $currentwinning->winning;
              $userrbal['commission'] = $currentwinning->commission;
              if($tdataa['bal_comm_amt'] > 0){
                $userrbal['commission'] = $currentwinning->commission + $amount;
              }else{
              $userrbal['winning'] = $currentwinning->winning + $amount;
              }
              DB::table('userbalances')->where('user_id',$uid)->update($userrbal);
              $tdataa['paymentstatus'] = 'Cancel';
              $tdataa['created_at'] = date('Y-m-d H:i:s');
              $tdataa['transaction_id'] = 'SI-Cancel-'.time();
              $tdataa['transaction_by'] = 'SI';
              $tdataa['amount'] = $request->amount;
              $tdataa['win_amt'] = $tdataa['win_amt'];
              $tdataa['bal_fund_amt'] = $currentwinning->balance;
              $tdataa['bal_bonus_amt'] = $currentwinning->bonus;
              $tdataa['bal_comm_amt'] = $tdataa['bal_comm_amt'];
              $tdataa['bal_win_amt'] = $tdataa['win_amt'];
              $tdataa['total_available_amt'] =$userrbal['commission'] + $userrbal['winning'] +$currentwinning->balance + $currentwinning->bonus;
              $tdataa['userid'] = $uid;
              $tdataa['type'] = 'Withdrawal Cancelled';
              $findtransactiondetails  = DB::table('transactions')->insert($tdataa);
              //mail//
              $datamessage['email']= $finduserdetails->email;
              $datamessage['subject'] = 'Withdraw Request Canceled';
              $datamessage['content']='<p><strong>Hello '.ucwords($finduserdetails->team).'</strong></p>';
              $datamessage['content'].='<p>Your withdrawl request of Rs.'.$amount.' has been Canceled.</p>';
              $datamessage['content'].='<p>'.$comment.'</p>';
              $datamessage['content'].='<p></p>';
              // Helpers::mailSmtpSend($datamessage);
              $data21['userid']=$finduserdetails->user_id;
              $data21['seen']=0;
              $titleget="Withdrawl Request Canceled!";
              $type="individual";
              $msg  =  $data21['title']="Your withdrawl request of ?".$amount." has been Canceled";
              DB::table('notifications')->insert($data21);
              // $result=Helpers::sendnotification($titleget,$msg,'',$finduserdetails->user_id , $type);
              Session::flash('message', 'Withdraw Request Canceled!');
              Session::flash('alert-class', 'alert-danger');
              return Redirect::back();
            }
        }
    }
    }
    public function updateuserstatus($id, $status)
    {
        $id = unserialize(base64_decode($id));
        $input['id'] = $id;
        $input['activation_status'] = $status;
        DB::table('registerusers')->where('id', $id)->update($input);
        Session::flash('message', 'User ' . $status . ' successfully!');
        Session::flash('alert-class', 'alert-success');
        return Redirect::back();
    }

    public function updatebanktatus(Request $request)
    {         
        // dd($request->all());
            if(($request->file('image') != '')){
                $file = $request->file('image');
               $image_info = number_format(filesize($file) / 1048576 , 2); 
                if($image_info > 2.00){
                    return "Image Size should not be greater than 2MB";
                } 
            }
            $bank = '';
            $id = $input['id'] = $request->id;
            $status = $input['status'] = $request->status;
            $input['accno'] = $request->accno;
            $input['ifsc'] = $request->ifsc;
            $input['bankname'] = $request->bankname;
            $input['bankbranch'] = $request->bankbranch;
            $input['state'] = $request->state;
            $input['comment'] = $request->comment;
            unset($input['_token']);

            $req['bank_verify'] = $input['status'];
            if (isset($input['accno'])) {
                $input['accno'] = strtoupper($input['accno']);
            }
            if (isset($input['ifsc'])) {
                $input['ifsc'] = strtoupper($input['ifsc']);
            }
            if (isset($input['bankname'])) {
                $input['bankname'] = strtoupper($input['bankname']);
            }
            if (isset($input['bankbranch'])) {
                $input['bankbranch'] = strtoupper($input['bankbranch']);
            }
            if (isset($input['state'])) {
                $input['state'] = $input['state'];
            
            }
            $bank = $request->file('image');
            if(isset($bank)) {
            $path = $request->file('image')->store('banks', 's3');
            $path = $request->file('image')->store('banks', 'public');
            Storage::disk('s3')->setVisibility($path, 'public');
            $input['image'] = $path;
            }
            DB::table('bank')->where('id', $id)->update($input);
            $findlastow = DB::table('bank')->where('id', $id)->first();
            if (!empty($findlastow)) {
                $userid = $findlastow->userid;
            }
            $finduserbonus = DB::table('registerusers')->where('id', $userid)->first();
            $transactionnn = DB::table('transactions')->where('userid', $userid)->where('addfund_amt', '<>', 0)->select('addfund_amt')->get();
            $ifpaidbonus = DB::table('transactions')->where('userid', $userid)->where(function ($q) {
                $q->where('type', 'Bank verification bonus')->orWhere('type', 'Pan verification bonus')->orWhere('type', 'Signup bonus')->orWhere('type', 'Application download bonus');
            })->select(DB::raw('sum(amount) as totalamount'))->first();
            if ($status == 1) {
                $st = 'Verified';
//          if(!empty($transactionnn)){
//                      if($finduserbonus->panbonus == 0){
//                          if($ifpaidbonus->totalamount < 111){
//                              $req['panbonus']=1;
//                              $ifbonusget = 0;
//                              $data=array();
//                              $data['bonus'] = $amount =  60;
//                              $type="bankss";
//                              $ifbonusget=1;
//                              ApiController::givebonusToUser($ifbonusget,$userid,'',$type,$data,1);
//                          }
//                      }
//          }
            }
            if ($status == 2) {
                $st = 'rejected';
                $email = $finduserbonus->email;
                $emailsubject = 'Sorry, your Bank Documents were not Approved';
                $content = '<p><strong>Hello ' . ucwords($finduserbonus->team) . ' </strong></p>';
                $content .= '<p>Bank Card Documents uploaded by you have not been approved</p>';
                $content .= '<p>Reason: <strong>' . $input['comment'] . '</strong></p>';
                $content .= '<p></p>';
                $content .= '<p>You need not worry. You can edit and re-submit your documents for verification again.</p>';
                $content .= '<p><a href="' . Config::get('constants.FRONT_PROJECT_URL') . 'varifyaccount" style="padding: 10px 20px;background: rgb(198,29,35);display: inline-block;text-transform: uppercase;font-size: 13px;font-weight: 700;border: 2px solid rgb(182,20,26);color: rgb(255,255,255);">Edit Now</a></p>';
                $content .= '<p>Do it right this time & enjoy 1-click withdrawals forever!!</p>';
                // $msg = Helpers::mailheader();
                // $msg = Helpers::mailbody($content);
                // // $msg.= Helpers::mailfooter();
                // // Helpers::mailsentFormat($email,$emailsubject,$msg);
                // $datamessage['email'] = $email;
                // $datamessage['subject'] = $emailsubject;
                // $datamessage['content'] = $msg;
                // Helpers::mailSmtpSend($datamessage);
            }
            if ($st == 'Verified') {
                $req['bankbonus'] = 1;
                $req['state'] = $findlastow->state;
                // if($finduserbonus->bankbonus==0){
                //  ApiController::getbonus($userid,'ban');
                // }

                // if($finduserbonus->referbonus==0){
                //              /* bonus for the refered user */
                //              if($finduserbonus->refer_id!=0){
                //                  if($and1 == 1){
                //                      $referid = $finduserbonus->refer_id;
                //                      $ifbonusget = 0;
                //                      $req['referbonus'] = 1;
                //                      $data=array();
                //                      $data['bonus'] = $amount =  51;
                //                      $type="refers";
                //                      $ifbonusget=1;
                //                      ApiController::givebonusToUser($ifbonusget,$referid,$finduserbonus,$type,$data,1);
                //                  }
                //              }
                //          }
                $req['bank_verify'] = 1;
                DB::table('registerusers')->where('id', $userid)->update($req);
            } else if ($st == 'rejected') {
                $reqsss['state'] = $findlastow->state;
                $reqsss['bank_verify'] = -1;
                // DB::table('bank')->where('userid', $userid)->delete();
                DB::table('registerusers')->where('id', $userid)->update($reqsss);
            }


            $notificationdata['userid'] = $userid;
            $notificationdata['title'] = 'Your Bank verification request has been ' . $st;
            DB::table('notifications')->insert($notificationdata);
            //push notifications//
            $titleget = 'Bank Details ' . $st;
            // Helpers::sendnotification($titleget, $notificationdata['title'], '', $userid);
            //end push notifications//

            Session::flash('message', 'Bank Account Request is ' . $st . '!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::route('verifybankaccount');
    }

    public function updatepantatus(Request $request)
    {
        if(($request->file('image') != '')){
            $file = $request->file('image');
           $image_info = number_format(filesize($file) / 1048576 , 2); 
            if($image_info > 2.00){
                return "Image Size should not be greater than 2MB";
            } 
        }
        $status = "";
        $file = '';
            $id = $input['id'] = $request->id;
            $status = $input['status'] = $request->status;
            $input['pan_name'] = $request->pan_name;
            $input['pan_number'] = $request->pan_number;
            $status = $request->status;
            $input['comment'] = $request->comment;
            $input['pan_dob'] = date('Y-m-d', strtotime($request->pan_dob));
            if (isset($input['pan_name'])) {
                $input['pan_name'] = strtoupper($input['pan_name']);
            }
            if (isset($input['pan_number'])) {
                $hhh = DB::table('pancard')->where('pan_number', $input['pan_number'])->where('status', '!=', 1)->where('id', '<>', $id)->first();
                if (!empty($hhh)) {
                    Session::flash('message', 'Pan number is already exist');
                    Session::flash('alert-class', 'alert-danger');
                    return Redirect::back();
                }
                $request->pan_number = strtoupper($request->pan_number);
            }
            $file = $request->file('image');
            if (isset($file)) {
            $path = $request->file('image')->store('pans', 's3');
            $path = $request->file('image')->store('pans', 'public');
            Storage::disk('s3')->setVisibility($path, 'public');
            $input['image'] = $path;
                }
        if ($status != "") {
            if ($status == 1) {
                $st = 'Verified';
            }
        }
        $req['pan_verify'] = $status;
        DB::table('pancard')->where('id', $id)->update($input);
        $findlastow = DB::table('pancard')->where('id', $id)->first();
        if (!empty($findlastow)) {
            $userid = $findlastow->userid;
        }
        $finduserbonus = DB::table('registerusers')->where('id', $userid)->select('email', 'team', 'referbonus', 'id', 'refer_id', 'androidbonus')->first();
        $transactionnn = DB::table('transactions')->where('userid', $userid)->where('addfund_amt', '<>', 0)->select('addfund_amt')->get();
        $androidapp = DB::table('androidappid')->get();
        // if($status==1){
        //  $st='Verified';
        //  if(!empty($transactionnn)){
        //              $req['panbonus']=1;
        //              $ifbonusget = 0;
        //              $data=array();
        //              $data['bonus'] = $amount =  51;
        //              $type="pan";
        //              $ifbonusget=1;
        //              ApiController::givebonusToUser($ifbonusget,$userid,'',$type,$data,1);
        //  }
        // }
        if ($status == 2) {
            $st = 'rejected';
            $email = $finduserbonus->email;
            $emailsubject = 'Sorry, your PAN Card Documents were not Approved';
            $content = '<p><strong>Hello ' . ucwords($finduserbonus->team) . ' </strong></p>';
            $content .= '<p>PAN Card Documents uploaded by you have not been approved</p>';
            $content .= '<p>Reason: <strong>' . $input['comment'] . '</strong></p>';
            $content .= '<p></p>';
            $content .= '<p>You need not worry. You can edit and re-submit your documents for verification again.</p>';
            $content .= '<p><a href="' . Config::get('constants.FRONT_PROJECT_URL') . 'varifyaccount" style="padding: 10px 20px;background: rgb(198,29,35);display: inline-block;text-transform: uppercase;font-size: 13px;font-weight: 700;border: 2px solid rgb(182,20,26);color: rgb(255,255,255);">Edit Now</a></p>';
            $content .= '<p>Do it right this time & enjoy 1-click withdrawals forever!!</p>';
            $msg ='';
//          $msg = Helpers::mailheader();

            // $msg = Helpers::mailbody($content);
//          $msg.= Helpers::mailfooter();
//          Helpers::mailsentFormat($email,$emailsubject,$msg);
            $datamessage['email'] = $email;
            $datamessage['subject'] = $emailsubject;
            $datamessage['content'] = $msg;
            // Helpers::mailSmtpSend($datamessage);
        }
        if ($st == 'Verified') {
            $req['username'] = $findlastow->pan_name;
            $req['dob'] = date('Y-m-d', strtotime($findlastow->pan_dob));
            // if($finduserbonus->referbonus==0){
            //  /* bonus for the refered user */
            //  if($finduserbonus->refer_id!=0){
            //      if($and1 == 1){
            //          $referid = $finduserbonus->refer_id;
            //          $ifbonusget = 0;
            //          $data=array();
            //          $data['bonus'] = $amount =  51;
            //          $type="referbonus";
            //          $ifbonusget=1;
            //          ApiController::givebonusToUser($ifbonusget,$referid,$finduserbonus,$type,$data,1);
            //      }
            //  }
            // }
        }
        DB::table('registerusers')->where('id', $userid)->update($req);
        $notificationdata['userid'] = $userid;
        $notificationdata['title'] = 'Your PAN verification request has been ' . $st;
        DB::table('notifications')->insert($notificationdata);
        //push notifications//
        $titleget = 'Pan Details ' . $st;
        // Helpers::sendnotification($titleget, $notificationdata['title'], '', $userid);
        //end push notifications//
        Session::flash('message', 'PAN Card Request is ' . $st . '!');
        Session::flash('alert-class', 'alert-success');
        return Redirect::back();

    }

    public function editpandetails(Request $request, $id)
    {
        $editpandetails = DB::table('pancard')->where('id', $id)->first();
        return view('admin.registerusers.editpandetails', compact('editpandetails'));
    }


    public function updatenettatus(Request $request)
    {  
        $input = array();
        $status = "";
            $id = $request->id;
            $status = $request->status;
            $amount = $request->amount;
            $comment = $request->comment;
        if ($status != "") {
            if ($status == 1) {
                $st = 'Verified';
            }
        }
        unset($input['_token']);  
        $req['neteller_verify'] = $status;
        $input['status'] = $status; 
        $findlastow = DB::table('netellers')->where('id', $id)->first();
        if (!empty($findlastow)) {
            $userid = $findlastow->userid;  
        }
        if ($status == 1) {  
            if($amount>200000){
                return "Amount Should not be greater than 200000";
            }
        DB::table('netellers')->where('id', $id)->update(['status' => $status]);
        $finduserbonus = DB::table('userbalances')->where('user_id', $userid)->select('balance')->first();
        $bal = $finduserbonus->balance;
        $new['balance'] = $amount + $bal;
        DB::table('userbalances')->where('user_id', $userid)->update($new);
        $transactionidsave = 'DM-'.rand(1000,99999).$userid;
        //transactions entry//
        $datatr['transaction_id'] = $transactionidsave;
        $datatr['type'] = 'Deposited Cash';
        $datatr['transaction_by'] = 'SI';
        $datatr['paymentstatus'] = 'confirmed';
        $datatr['amount'] = $amount;
        $datatr['addfund_amt'] = $amount;
        $datatr['userid'] = $userid;
        $datatr['created_at'] = date('Y-m-d H:i:s');
        DB::table('transactions')->insert($datatr);
    }
        if (($status == 2) || ($amount>200000)) {
            DB::table('netellers')->where('id', $id)->update(['status' => $status]);
            $st = 'rejected';
            $email = $findlastow->useremail;
            $emailsubject = 'Sorry, Your Tele were not Approved';
            $content = '<p>Your Transaction Documents uploaded by you have not been approved</p>';
            $content .= '<p>Reason: <strong>' . $comment . '</strong></p>';
            $content .= '<p></p>';
            $content .= '<p>You need not worry. You can edit and re-submit your documents for verification again.</p>';
            $content .= '<p><a href="' . Config::get('constants.FRONT_PROJECT_URL') . 'varifyaccount" style="padding: 10px 20px;background: rgb(198,29,35);display: inline-block;text-transform: uppercase;font-size: 13px;font-weight: 700;border: 2px solid rgb(182,20,26);color: rgb(255,255,255);">Edit Now</a></p>';
            $content .= '<p>Do it right this time & enjoy 1-click withdrawals forever!!</p>';
//          $msg = Helpers::mailheader();
            $msg = Helpers::mailbody($content);
//          $msg.= Helpers::mailfooter();
//          Helpers::mailsentFormat($email,$emailsubject,$msg);
            $datamessage['email'] = $email;
            $datamessage['subject'] = $emailsubject;
            $datamessage['content'] = $msg;
            Helpers::mailSmtpSend($datamessage);
        }
        if ($st == 'Verified') {
            $req['neteller_verify'] = $status;
        }
        DB::table('registerusers')->where('id', $userid)->update($req);
        $notificationdata['userid'] = $userid;
        $notificationdata['title'] = 'Your Transaction request has been ' . $st;
        DB::table('notifications')->insert($notificationdata);
        //push notifications//
        $titleget = 'Neteller  Account Details ' . $st;
        Helpers::sendnotification($titleget, $notificationdata['title'], '', $userid);
        //end push notifications//
        Session::flash('message', 'Neteller Account Request is ' . $st . '!');
        Session::flash('alert-class', 'alert-success');
        return Redirect::back();

    }


    public function editbankdetails(Request $request, $id)
    {
        $editpandetails = DB::table('bank')->where('id', $id)->first();
        return view('admin.registerusers.editbankdetails', compact('editpandetails'));
    }

    public function details($id)
    {
        $allplayers = DB::table('registerusers')->where('registerusers.id', $id)->get();

        $bank = DB::table('bank')->join('registerusers', 'registerusers.id', '=', 'bank.userid')->where('registerusers.id', $id)->where('bank.status', '0')->where('registerusers.pan_verify', '1')->where('registerusers.mobile_verify', '1')->where('registerusers.email_verify', '1')->select('registerusers.email', 'registerusers.username', 'registerusers.mobile_verify', 'registerusers.email_verify', 'registerusers.pan_verify', 'bank.*')->get();

        $pancard = DB::table('pancard')->join('registerusers', 'registerusers.id', '=', 'pancard.userid')->where('registerusers.id', $id)->where('pancard.status', '0')->where('registerusers.pan_verify', '0')->where('registerusers.mobile_verify', '1')->where('registerusers.email_verify', '1')->select('registerusers.email', 'registerusers.username', 'registerusers.mobile_verify', 'registerusers.email_verify', 'pancard.*')->get();
        // echo '<pre>';
        // print_r($allplayers);
        // print_r($bank);
        // print_r($pancard);die;
        // return view('registerusers.details')->with(['allplayers',$getlist]);
        return view('admin.registerusers.details', compact('allplayers', 'bank', 'pancard'));
    }

    public function adminwalletaction()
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
                    $query->where('id', '=', $id);
                }
            }
            $allplayers = $query->orderBY('id', 'DESC')->paginate(20);
        }
        return view('admin.registerusers.adminwalletaction', compact('allplayers'));
    }

    public function adminwalletinfo()
    {
        return view('admin.registerusers.adminwalletinfo');
    }

    public function adminwalletinfotable()
    {
        $data = DB::table('adminwallets')->orderBy('id', 'DESC')->join('registerusers', 'registerusers.id', '=', 'adminwallets.userid')->select('adminwallets.*', 'registerusers.username', 'registerusers.email',
            'adminwallets.userid', 'registerusers.mobile', 'registerusers.email')->get();

        $i = 1;
        $JsonFinal = array();
        if (!empty($data)) {
            foreach ($data as $value) {
                $id = base64_encode(serialize($value->userid));
                if ($value->username != "") {
                    $a = $value->username;
                } else {
                    $a = $value->email;
                }

                $data = array(
                    $i,
                    $value->userid,
                    $a,
                    $value->mobile,
                    $value->email,
                    $value->amount,
                    $value->bonustype,
                    $value->created_at,
                    $value->description,
                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function addmoneyinwallet(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        if ($request->isMethod('post')) {
            $bonusbal =0;
            $balancebal =0;
            $winningbal = 0;
            $commissionbal = 0;
            $this->validate($request, [
                'amount' => 'required',
                'master' => 'required',
            ]);
            $input = $request->all();
            $getuserid = $input['userid'];
            $masterpassword = $input['master'];
            // $pass = DB::table('users')->where('masterpassword', '=', $masterpassword)->first();
            $pass = '123';
            if ($pass != "") {
                $finduserbalanace = DB::table('userbalances')->where('user_id', $getuserid)->first();
                if(!empty($finduserbalanace)){
                    if($finduserbalanace->bonus == ''){
                        $bonusbal=0;
                    }
                    else{
                        $bonusbal = $finduserbalanace->bonus;
                    }
                    if($finduserbalanace->balance == ''){
                        $balancebal =0;
                    }
                    else{
                    $balancebal = $finduserbalanace->balance;
                    }
                    if($finduserbalanace->winning == '')
                    {
                        $winningbal = 0;
                    }
                    else{
                        $winningbal = $finduserbalanace->winning;
                    }
                    if($finduserbalanace->commission == '')
                    {
                        $commissionbal = 0;
                    }
                    else{
                        $commissionbal = $finduserbalanace->commission;
                    }
                }
               
                unset($input['_token']);

                unset($input['master']);
                if (($input['bonustype'] == 'addfund') || ($input['bonustype'] == 'Unutilized') || ($input['bonustype'] == 'promotional')) {
                    $balancebal += $input['amount'];
                    $transactiondata['addfund_amt'] = $input['amount'];
                } else if (($input['bonustype'] == 'specialbonus')) {
                    $bonusbal += $input['amount'];
                    $transactiondata['bonus_amt'] = $input['amount'];
                }
                else if (($input['bonustype'] == 'commission')) {
                    $commissionbal += $input['amount'];
                    $transactiondata['get_commission'] = $input['amount'];
                }
                else {
                    $winningbal += $input['amount'];
                    $transactiondata['win_amt'] = $input['amount'];
                }
                $update['bonus'] = $bonusbal;
                $update['balance'] = $balancebal;
                $update['winning'] = $winningbal;
                $update['commission'] = $commissionbal;
                $nowtotalbal = $bonusbal + $balancebal + $winningbal + $commissionbal;
                $crnttime = Carbon::now();
                $update['updated_at'] = $crnttime;
                $input['created_at']  = $crnttime;
                $input['updated_at']  = $crnttime;
                DB::table('userbalances')->where('user_id', $getuserid)->update($update);
                DB::table('adminwallets')->insert($input);
                //entry in transactions//
                $getlasttransactionid = DB::table('transactions')->select('id')->orderBy('id', 'DESC')->first();
                if (!empty($getlasttransactionid)) {
                    $tid = $getlasttransactionid->id + 1;
                } else {
                    $tid = 1;
                }
                if (($input['bonustype'] == 'addfund') || ($input['bonustype'] == 'Unutilized')) {
                    $transactiondata['type'] = 'Add Fund Adjustments';
                } else if ($input['bonustype'] == 'specialbonus') {
                    $transactiondata['type'] = 'Special Bonus';
                } else if ($input['bonustype'] == 'promotional') {
                    $transactiondata['type'] = 'Promotional Offering';
                } 
                else if ($input['bonustype'] == 'commission') {
                    $transactiondata['type'] = 'Commission Adjustment';
                }
                else {
                    $transactiondata['type'] = 'Winning Adjustment';
                }
                $transactiondata['amount'] = $input['amount'];
                $transactiondata['total_available_amt'] = $nowtotalbal;
                $transactiondata['transaction_id'] = 'SI-' . $tid;
                $transactiondata['transaction_by'] = 'admin';
                $transactiondata['challengeid'] = "";
                $transactiondata['userid'] = $getuserid;
                $transactiondata['paymentstatus'] = 'confirmed';
                $transactiondata['bal_bonus_amt'] = $bonusbal;
                $transactiondata['bal_win_amt'] = $winningbal;
                $transactiondata['bal_fund_amt'] = $balancebal;
                //$transactiondata['get_commission'] = $commissionbal;
                $transactiondata['created_at'] = date('Y-m-d H:i:s');
                DB::table('transactions')->insert($transactiondata);
                Session::flash('message', 'Money has been successfully transferred to user wallet');
                Session::flash('alert-class', 'alert-success');
                return Redirect::back();
            } else {
                Session::flash('message', 'You Entered The Wrong Password');
                Session::flash('alert-class', 'alert-danger');
                return Redirect::back();
            }
        }
    }

    public function silent_user()
    {
        return view('silent_user.silent_user');
    }

    public function viewsilentuserstable()
    {
        $date = new DateTime();
        $date = $date->format('Y-m-d');
        $dtt = date('Y-m-d', strtotime($date . ' - 10 days'));

        $transaction = DB::table('transactions')->where('created', '<', $dtt)->get();
        echo "<pre>";
        print_r($transaction);
        die;
        $getlist = DB::table('registerusers')->where('')->orderBY('id', 'DESC')->get();
        $i = 1;
        $JsonFinal = array();
        if (!empty($getlist)) {
            foreach ($getlist as $value) {
                $id = base64_encode(serialize($value->id));

                if ($value->mobile_verify == 0) {
                    $mobile_v = "<div class='col-md-6' style='color:red;background-color: transparent;'>Mobile : <i class='fa fa-times-circle-o'></i> Not Verified</div>";
                } elseif ($value->mobile_verify == 1) {
                    $mobile_v = "<div class='col-md-6' style='color:green;font-weight:bold;background-color: transparent;'>Mobile : <i class='fa fa-check-circle-o'></i> Verified</td></div>";
                }

                if ($value->email_verify == 0) {
                    $email_v = "<div class='col-md-6' style='color:red;background: transparent;'>Email : <i class='fa fa-times-circle-o'></i> Not Verified</div>";
                } elseif ($value->email_verify == 1) {
                    $email_v = "<div class='col-md-6    ' style='color:green;font-weight:bold;background: transparent;'>Email : <i class='fa fa-check-circle-o'></i> Verified</td></div>";
                }

                if ($value->pan_verify == -1) {
                    $pan_v = "<div class='col-md-5' style='color:red;background: transparent;''>Pancard : <i class='fa fa-times-circle-o'></i> Not Send</div>";
                } elseif ($value->email_verify == 1) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;''>Pancard : <i class='fa fa-check-circle-o'></i> Pending</td></div>";
                } elseif ($value->pan_verify == 1) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Pancard : <i class='fa fa-check-circle-o'></i> Verified</td></div>";
                } elseif ($value->pan_verify == 2) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Pancard : <i class='fa fa-check-circle-o'></i> Not Verified</td></div>";
                }


                if ($value->bank_verify == -1) {
                    $bank_v = "<div class='col-md-5' style='color:red;background: transparent;'>Bank : <i class='fa fa-times-circle-o'></i> Not Send</div>";
                } elseif ($value->bank_verify == 0) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Bank : <i class='fa fa-check-circle-o'></i> Pending</td></div>";
                } elseif ($value->pan_verify == 1) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Bank : <i class='fa fa-check-circle-o'></i> Verified</td></div>";
                } elseif ($value->pan_verify == 2) {
                    $pan_v = "<div class='col-md-5' style='color:green;font-weight:bold;background: transparent;'>Bank : <i class='fa fa-check-circle-o'></i> Canceled</td></div>";
                }

                $userBalance = DB::table('userbalances')->where('user_id', $value->id)->first();
                if (!empty($userBalance)) {
                    $totalbalance = $userBalance->balance + $userBalance->winning + $userBalance->bonus;

                } else {
                    $totalbalance = 0;
                }

                $a = "";
                $b = "";
                $c = "";

                $a = route('viewtransactions',['id'=>$value->id]);

                if (strtolower($value->activation_status) != 'activated') {
                    $b = route('updateuserstatus',['id'=>$id,'status'=>'activated']);
                } else {
                    $c = route('updateuserstatus',['id'=>$id,'status'=>'deactivated']);
                }
                $button = "<div class='btn-group'>
                                <button data-toggle='dropdown' class='btn btn-default dropdown-toggle' type='button' aria-expanded='true'>Action <span class='caret'></span>
                                </button>
                                <ul role='menu' class='dropdown-menu'>
                                  <li style='padding-left: 10px;'><a href='" . $a . "' >User Transactions</a></li>
                                    <li style='padding-left: 10px;'>
                                        <a href='" . $b . "'>Activate</a></li>
                                     <li style='padding-left: 10px;'>
                                        <a href='" . $c . "'>Block</a>
                                    </li>
                                </ul>
                            </div>";

                $data = array(
                    $value->id,
                    $value->team,
                    $value->email,
                    $value->mobile,
                    $mobile_v . $email_v . $pan_v . $bank_v,
                    '₹ ' . $totalbalance,
                    $value->refercode,
                    $button,

                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function edituserprofile($id)
    {
        $this->data['user'] = DB::table('registerusers')->where('id', $id)->first();
        return view('admin.registerusers.userprofile',$this->data);
    }

    public function updateuserprofile(Request $request)
    {
        $refercode ='';
        $team ='';
        $username ='';
        $email ='';
        $mobile ='';
        $input = $request->all();
        $input['dob'] = date('Y-m-d', strtotime($input['date']));
        $checkre = DB::table('registerusers')->where('id', '=', $input['id'])->first();
        $refercode = $checkre->refercode;
        $team = $checkre->team;
        $username = $checkre->username;
        $email = $checkre->email;
        $mobile = $checkre->mobile;
        if($refercode != $input['refercode']){
        if (!empty($input['refercode'])) {
            $checkre = DB::table('registerusers')->where('refercode', $input['refercode'])->get();
            if ($checkre->count()>0) {
                return redirect()->back()->with('danger', 'Refer code is already exist');
            }
        }
    }
    if($team != $input['team']){
        if (!empty($input['team'])) {
            $checkre1 = DB::table('registerusers')->where('team', $input['team'])->get();
            if ($checkre1->count()>0) {
                return redirect()->back()->with('danger', 'Team is already exist');
            }
        }
    }
    if($username != $input['username']){
            if(!empty($input['username'])){
                $checkre2 = DB::table('registerusers')->where('username',$input['username'])->get();
                if($checkre2->count()>0){
                    return redirect()->back()->with('danger','User name is already exist');
                }
            }
    }
    if($email != $input['email']){
        if (!empty($input['email'])) {
            $checkre3 = DB::table('registerusers')->where('email', $input['email'])->get();
            if ($checkre3->count()>0) {
                return redirect()->back()->with('danger', 'Email is already exist');
            }
        }
    }
    if($mobile != $input['mobile']){
        if (!empty($input['mobile'])) {
            $checkre4 = DB::table('registerusers')->where('mobile', $input['mobile'])->get();
            if($checkre4->count()>0){
                return redirect()->back()->with('danger', 'Mobile No is already exist');
            }
        }
    }

        $id = $input['id'];
        unset($input['id']);
        unset($input['date']);
        unset($input['_token']);
        DB::table('registerusers')->where('id', $id)->update($input);
        return Redirect()->route('edituserprofile', ['id'=>$id])->with('success', 'Profile update successfully');
    }
    
    public function downloadWithdrawAmount(){
        $output1 = "";
        $output1 .='"RazorpayX Account Number",';
        $output1 .='"Payout Amount",';
        $output1 .='"Payout Currency",';
        $output1 .='"Payout Mode",';
        $output1 .='"Payout Purpose",';
        $output1 .='"Payout Narration",';
        $output1 .='"Payout Reference Id",';
        $output1 .='"Fund Account Id",';
        $output1 .='"Fund Account Type",';
        $output1 .='"Fund Account Name",';
        $output1 .='"Fund Account Ifsc",';
        $output1 .='"Fund Account Number",';
        $output1 .='"Fund Account Vpa",';
        $output1 .='"Contact Type",';
        $output1 .='"Contact Name",';
        $output1 .='"Contact Email",';
        $output1 .='"Contact Mobile",';
        $output1 .='"Contact Reference Id",';
        $output1 .='"notes[place]",';
        $output1 .='"notes[code]",';
        $output1 .="\n";
        date_default_timezone_set('Asia/Kolkata');
        $query = DB::table('withdraw')->join('registerusers', 'registerusers.id', '=', 'withdraw.user_id')->where('withdraw.type', 'Bank')->where('withdraw.status', 3)->select('registerusers.*', 'withdraw.*', 'registerusers.id as reg_id', 'withdraw.id as withdraw_id', 'registerusers.activation_status as reg_status', 'withdraw.status as withdraw_status', 'withdraw.amount as withdraw_amount', 'withdraw.created_at as withdraw_request')->orderBY('withdraw.created_at', 'DESC')->get();
        $i = 1;
        // $collect = collect($query->toArray());
        // Excel::save('Endorsement', function ($excel) use ($collect) {
        //     $excel->sheet('Endorsement', function ($sheet) use ($collect) {
        //         $sheet->setColumnFormat(array(
        //             'H' => \PHPExcel_Style_NumberFormat::FORMAT_TEXT,
        //             'AS' => \PHPExcel_Style_NumberFormat::FORMAT_TEXT,
        //         ));
        //         $this->template($sheet);
        if (!empty($query)) {
            foreach ($query as $fmatch) {
                $bankstatus = DB::table('bank')->where('userid', $fmatch->reg_id)->first();
                $b = route('details', ['id'=>$fmatch->reg_id]);
                $a = '<a href="' . $b . '">' . $fmatch->reg_id . '';
                $e = action('RegisterusersController@approve');
                if ($fmatch->approved_date != '0000-00-00 00:00:00') {
                    if ($fmatch->approved_date != NULL || $fmatch->approved_date != '') {
                        $c = date('d M Y H:i:s', strtotime($fmatch->approved_date));
                    } else {
                        $c = '';
                    }
                } else {
                    $c = '';
                }
                $accno = "";
                $ifsc = "";
                $bankname = "";
                $bankbranch = "";
                $accountholder = '';
                if (!empty($bankstatus)) {
                    $accno = $bankstatus->accno;
                    $ifsc = $bankstatus->ifsc;
                    $bankname = $bankstatus->bankname;
                    $bankbranch = $bankstatus->bankbranch;
                    $accountholder = $bankstatus->accountholder;
                }
                
                $raccnum = '4564563786964432';
                $racccur = 'INR';
                $IMPS = 'IMPS';
                $payout =  'payout';
                $sipay ='Sports Inning Payout';
                $bac = 'bank_account';
                $customer = 'customer';
                $fundactid ='';
                $fundatype = '';
                $ContactReferenceId = '';
                $notes = '';
                $code = '';
                $netamt = $fmatch->netamount;
                $netamt1 = $netamt*100;
                $output1 .='"'.$raccnum."\t".'",';
                $output1 .='"'.$netamt1.'",';
                $output1 .='"'.$racccur.'",';
                $output1 .='"'.$IMPS.'",';
                $output1 .='"'.$payout.'",';
                $output1 .='"'.$sipay.'",';
                $output1 .='"'.$fmatch->withdraw_request_id.'",';
                $output1 .='"'.$fundactid.'",';
                $output1 .='"'.$bac.'",';
                $output1 .='"'.strtoupper($accountholder).'",';
                $output1 .='"'.$ifsc.'",';
                $output1 .='"'.$accno."\t".'",';
                $output1 .='"'.$fundatype.'",';
                $output1 .='"'.$customer.'",';
                $output1 .='"'.$accountholder.'",';
                $output1 .='"'.$fmatch->email.'",';
                $output1 .='"'.$fmatch->mobile."\t".'",';
                $output1 .='"'.$ContactReferenceId.'",';
                $output1 .='"'.$notes.'",';
                $output1 .='"'.$code.'",';  
                $output1 .="\n";
            }
        }
        $filename =  "Razorpay format.csv";
        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename='.$filename);
        echo $output1;
        exit;

    }

    public function updatests(Request $request){
        $withdrwstatus = $request['withdrwstatus'];
        $comnt = $request['comment'];
        $utr = $request['ref_no'];
        
        if($withdrwstatus == '3'){
            $withdrwstatus = 3;
            $status = 0;
        }
        if($withdrwstatus == '1'){
            $withdrwstatus = 1;
            $status = 3;
        }
        if($withdrwstatus == '2'){
            $withdrwstatus = 2;
            $status = 3;
        }
        $apdate = date('Y-m-d H:i:s');
        $selected = $request['selected'];
            foreach ($selected as $tid) {
                $affected = DB::table('withdraw')
              ->where('id', $tid)->where('status', $status)
              ->update(['status' => $withdrwstatus, 'comment' => $comnt, 'ref_no' =>$utr, 'approved_date' => $apdate]);
            }
            return $affected;
    }

    public function refreshAllDetail(){
        $data = DB::table('registerusers as a')->join('registerusers as b', 'a.id', '=', 'b.refer_id')->select('a.*')->groupBy('a.id')->get();
        if (!empty($data)) {
            $totalfund = 0;
            $totalfund1 = 0;
            $totalpanverify = 0;
            $totalbankverify = 0;
            $flavafcfomm1 = 0;
            $slavafcfomm2 = 0;
            $tlavafcfomm3 = 0;
            $totaffcomm = 0;
            $flavconpro1 = 0;
            $slavconpro2 = 0;
            $tlavconpro3 = 0;
            $totconpro = 0;
            foreach ($data as $fmatch) {
                $insda['userid'] = $fmatch->id;
                $insda['team'] = $fmatch->team;
                $insda['email'] = $fmatch->email;
                $insda['mobile'] = $fmatch->mobile;
                $insda['refercode'] = $fmatch->refercode;
                $insda['activation_status'] = $fmatch->activation_status;
                $insda['created_at'] = $fmatch->created_at;
                $datatotalrefer = 0;
                $totalpanverify = 0;
                $totalbankverify = 0;
                $totalreferal =  DB::table('registerusers')->where('refer_id', $fmatch->id)->get();
                $totalreferverified = $totalreferal->where('mobile_verify', 1)->where('email_verify', 1)->where('pan_verify', 1)->where('bank_verify', 1)->count();
                $insda['referalcount']  = $datatotalrefer = $totalreferal->count();
                $insda['panverifycount'] = $totalpanverify = $totalreferal->where('pan_verify', 1)->count();
                $insda['bankverifycount'] = $totalbankverify = $totalreferal->where('bank_verify', 1)->count();
                $countapp = $totalreferal->where('devicestatus','Activate')->where('device_id', '!=', 0)->count();
                $datatotalrefer1 = DB::table('registerusers')->where('id', $fmatch->id)->get();
                $contt = 0;
                if (!empty($datatotalrefer1)) {
                    foreach ($datatotalrefer1 as $vvvv) {
                        $contt = DB::table('paymentprocess')->where('userid', $vvvv->id)->where('status', 'success')->count();
                        $contt =  $contt+ $contt;
                        $ttttt = DB::table('paymentprocess')->where('userid', $vvvv->id)->select('amount')->where('status', 'success')->first();
                        $ttttt1 = DB::table('paymentprocess')->where('userid', $vvvv->id)->select('amount')->where('status', 'success')->select(DB::raw('sum(amount) as toamt'))->first();
                        if (!empty($ttttt)) {
                            $totalfund = $totalfund + $ttttt->amount;
                            $ddd = $totalfund;
                        } else {
                            $ddd = 0;
                        }
                        if (!empty($ttttt1)) {
                            $ddd1 = $ttttt1->toamt;
                        } else {
                            $ddd1 = 0;
                        }
                    }
                }
                $insda['fstDepositCount'] = $contt;
                $insda['totalFstDeposit'] = $ddd;
                $insda['totalDeposit'] = $ddd1;
        $totalcom =   DB::table('userStats')->where('userid', $fmatch->id)->first(); 
        if(!empty($totalcom )){ 
        $flavafcfomm1 = $totalcom->fstlvlcomm;
        $insda['fstlvlCommission'] = $flavafcfomm1;
        $slavafcfomm2 = $totalcom->scndlvlcomm;
        $insda['scndlvlCommission'] = $slavafcfomm2;
        $tlavafcfomm3 = $totalcom->thrdlvlcomm;
        $insda['thrdlvlCommission'] = $tlavafcfomm3;
        $totaffcomm = $flavafcfomm1 +  $slavafcfomm2 + $tlavafcfomm3;
        $insda['totlFstDepositCommission'] = $totaffcomm;
        $flavconpro1 = $totalcom->fstlvlcnf;
        $insda['fstLvlConstProfit'] = $flavconpro1;
        $slavconpro2 = $totalcom->scndlvlcnf;
        $insda['scndLvlConstProfit'] = $slavconpro2;
        $tlavconpro3 = $totalcom->thrdlvlcnf;
        $insda['thrdLvlConstProfit'] = $slavconpro2;
        $totconpro = $flavconpro1 + $slavconpro2 +  $tlavconpro3;
        $insda['totalConstProfit'] = $totconpro;
        $insda['totalCommission'] = $totconpro + $totaffcomm;
        }
        DB::table('referalSummery')->where('userid', $fmatch->id)->delete();
        DB::table('referalSummery')->insert($insda);
        }
         Session::flash('message', 'All Record Updated successfully!');
         Session::flash('alert-class', 'alert-success');
         return Redirect::back();
        }
    }
}
