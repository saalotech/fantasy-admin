<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use Session;
use bcrypt;
use Config;
use Redirect;
use Helpers;
use Hash;
use Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;

class DepositController extends Controller
 {
    
    public function geturl(){
        return 'https://demoimg.com/batball/';
    }
    
    public function accessrules(){
        header('Access-Control-Allow-Origin: *'); 
        header("Access-Control-Allow-Credentials: true");
        header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
        header('Access-Control-Max-Age: 1000');
        header('Access-Control-Allow-Headers: Authorization');
        header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token');
        date_default_timezone_set('Asia/Kolkata'); 
    }
    
    public function getOffersandroid(){
        $this->accessrules();
        $findoffers = DB::table('offers')->where('popular','1')->orderBY('id','Asc')->get();
        $Json=array();
        if(!empty($findoffers)){
            $i=0;
            foreach($findoffers as $post){
                $url = $this->geturl();
                $Json[$i]['id'] = $post->id;
                $Json[$i]['title'] = '';
                $Json[$i]['image'] = $url.'uploads/offers/'.$post->image;
                $i++;
            }
        }
        echo json_encode($Json);
        die;
    }
    
    public function getdeposit(){
        $this->accessrules();
        $findoffers = DB::table('deposit')->orderBY('id','DESC')->get();
        return view('admin.deposit.view',compact('findoffers'));
    }
    public function view_table(){
        $data = DB::table('deposit')->orderBy('id','desc')->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $id=base64_encode(serialize($fmatch->id));
                $edit =route('editdeposit',['id'=>$id]);
            $delete =route('deletedeposit',['id'=>$id]);
                    
                $app='<a href='.$delete.'" class="btn-danger btn" data-toggle="modal" data-target="#myModal'.$i.'">Delete</a>
                    <div id="myModal'.$i.'" class="modal fade" role="dialog">
                          <div class="modal-dialog modal-sm">

                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Delete Request</h4>    
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                
                              </div>
                              <div class="modal-body">
                                <p>Are You Sure To Delete This Record .</p>
                              </div>
                              <div class="modal-footer">
                                <a href="'.$delete.'" class="btn-primary btn-sm">Delete</a>
                              </div>
                            </div>

                          </div>
                        </div>';
                    
                $data=array(
                    $i,
                    $fmatch->deposit,
                    $fmatch->cashback,
                    $fmatch->month,
                    date('d M Y',strtotime($fmatch->start_date)),
                    date('d M Y',strtotime($fmatch->expire_date)),
                    '<a class="btn btn-primary" href="'.$edit.'"> Edit </a>
                    '.$app.'',
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    
    public function adddeposit(Request $request){
        if ($request->isMethod('post')){
            $input = $request->all();
            unset($input['_token']);
            $findcode = DB::table('deposit')->where('deposit',$input['deposit'])->first();
            if(!empty($findcode)){
                return redirect()->back()->with('danger','This offer is already exist');
            }else{
                $input['expire_date'] = date('Y-m-d H:i:s',strtotime($input['expire_date']));
                $input['start_date'] = date('Y-m-d H:i:s',strtotime($input['start_date']));
                DB::table('deposit')->insert($input);
                return redirect()->back()->with('success','offers added successfully');
            }
        }
        return view('admin.deposit.add');
    }
    
    
    public function popular($id){
        $data = DB::table('offers')->where('id',unserialize(base64_decode($id)))->first();
        $pop = $data->popular;
        if($pop == '1')
            $popular = '0';
        else
            $popular = '1';
        $input['popular'] = $popular;
        DB::table('offers')->where('id',unserialize(base64_decode($id)))->update($input);
        return redirect()->action('OffersController@getOffers');
    }
    
    public function editdeposit(Request $request,$ddid){
        $ofers = DB::table('deposit')->where('id',unserialize(base64_decode($ddid)))->first();
        if ($request->isMethod('post')){
            $input = $request->all();
            $getid = unserialize(base64_decode($ddid));
            $id = unserialize(base64_decode($ddid));
                $ofers = DB::table('deposit')->where('id',$id)->first();
            if(!empty($ofers)){
                 if ($request->isMethod('post')){
                    $input = $request->all();
                    unset($input['_token']);
                    $findcode = DB::table('deposit')->where('deposit',$input['deposit'])->where('id','<>',$id)->first();
                
                    if(!empty($findcode)){
                        return redirect()->back()->with('danger','This offer is already exist.');
                    }else{
                        $input['expire_date'] = date('Y-m-d H:i:s',strtotime($input['expire_date']));
                        $input['start_date'] = date('Y-m-d H:i:s',strtotime($input['start_date']));
                        DB::table('deposit')->where('id',$id)->update($input);
                        return redirect()->route('getdeposit')->with('success','offers update successfully.');
                    }
                 }
            }else{
                    return redirect()->back()->with('danger','Invalid id.');
            }
        }
        return view('admin.deposit.edit',compact('ofers'));
    }
    
    public function deletedeposit($id){
        $getid = unserialize(base64_decode($id));
        DB::table('deposit')->where('id',$getid)->delete();
        return redirect()->action('DepositController@getdeposit')->with('success','Offer delete successfully');
    }
    
    public function offerhistory(){
        $findoffers = DB::table('offers')->orderBY('id','DESC')->get();
        return view('offers.historyoffer',compact('findoffers'));
    }
    
    public function getalluseroffers(Request $request){
        $userid = $request->get('userid');
        date_default_timezone_set('Asia/Kolkata');
        $currentdate = date('Y-m-d');
        $json = array();
        $totaloffer = DB::table('offers')->whereDate('start_date','<=',$currentdate)->whereDate('expire_date','>=',$currentdate)->get();
        if(!empty($totaloffer)){
            $sno=0;
            foreach($totaloffer as $offer){
                $countdaata = explode(',',$offer->minamount); 
                $countdaata1 = explode(',',$offer->bonus);
                $limitget = $offer->limited;
                $countusersget = DB::table('usedoffers')->where('user_id',$userid)->where('offer_id',$offer->id)->count();
                if($countusersget<$limitget){
                if(!empty($countdaata)){
                    $i=0;
                    foreach($countdaata as $count){
                        if(isset($countdaata1[$i])){
                            $json[$sno]['offerid'] = $offer->id;
                            $json[$sno]['amount'] = $count;
                            $json[$sno]['bonus'] = $countdaata1[$i];
                            $json[$sno]['promocode'] = $offer->code;
                            $json[$sno]['expire'] = $offer->expire_date;
                            $sno++;
                        }
                        $i++;
                    }
                }
                }
            }
        }
        return response()->json($json);
    }
    
    
    public function offerget(Request $request){
        $userid = $request->get('userid');
        $code = $request->get('code');
        date_default_timezone_set('Asia/Kolkata');
        $currentdate = date('Y-m-d');
        $checkuser = DB::table('registerusers')->where('id',$userid)->first();
        if(!empty($checkuser)){
            $totaloffer = DB::table('offers')->where('start_date','>=',$currentdate)->where('code',$code)->get();
           
            foreach($totaloffer as $val){
               // $usedoffers = DB::table('useroffers')->where('user_id',$userid)->count();
                $countdaata = explode(',',$val->minamount); $countdaata1 = explode(',',$val->bonus);
                
                    foreach($countdaata as $fff){
                        if($val->bonus_type == 'limited'){
                            if($usedoffers ==  $val->limited){
                                $JSON['message'] = 'This code will not used more than'.$val->limited.'number of time';
                                $JSON['status'] = 1;
                                echo json_encode($JSON);die;
                            }else{
                                $offerdata[$i]['amount_type']=$val->amount_type;
                                $offerdata[$i]['minamount']=$fff;
                                $offerdata[$i]['bonus']=$countdaata1[$i];
                                $offerdata[$i]['bonus_type']=$val->bonus_type;
                                $offerdata[$i]['limited']=$val->limited;
                                $offerdata[$i]['code']=$val->code;
                                $offerdata[$i]['start_date']=$val->start_date;
                                $offerdata[$i]['expire_date']=$val->expire_date;
                            }
                        }
                        if($val->bonus_type == 'one'){
                            if(!empty($usedoffers)){
                                $JSON['message'] = 'This code will not used more than one number of time';
                                $JSON['status'] = 1;
                                echo json_encode($JSON);die;
                            }else{
                                $offerdata[$i]['amount_type']=$val->amount_type;
                                $offerdata[$i]['minamount']=$fff;
                                $offerdata[$i]['bonus']=$countdaata1[$i];
                                $offerdata[$i]['bonus_type']=$val->bonus_type;
                                $offerdata[$i]['limited']=$val->limited;
                                $offerdata[$i]['code']=$val->code;
                                $offerdata[$i]['start_date']=$val->start_date;
                                $offerdata[$i]['expire_date']=$val->expire_date;
                            }
                        }else{
                            $offerdata[$i]['amount_type']=$val->amount_type;
                            $offerdata[$i]['minamount']=$fff;
                            $offerdata[$i]['bonus']=$countdaata1[$i];
                            $offerdata[$i]['bonus_type']=$val->bonus_type;
                            $offerdata[$i]['limited']=$val->limited;
                            $offerdata[$i]['code']=$val->code;
                            $offerdata[$i]['start_date']=$val->start_date;
                            $offerdata[$i]['expire_date']=$val->expire_date;
                        }
                        $i++;
                    }
            } echo"<pre>"; print_r($offerdata); die;
        }
    }
    
    public function depositreport(){
        $this->accessrules();
        $findoffers = DB::table('useddepositoffers')->orderBY('id','DESC')->get();
        return view('admin.deposit.depositreport',compact('findoffers'));
    }
    
    public function view_deposite_table(){
        $data = DB::table('useddepositoffers')->join('registerusers','registerusers.id','=','useddepositoffers.user_id')->select('registerusers.id as userid','registerusers.username as username','registerusers.email as email','registerusers.mobile as mobile','useddepositoffers.cashback as cashback','useddepositoffers.month as month','useddepositoffers.created_at as created_at','useddepositoffers.start_date as start_date','useddepositoffers.offer_id as offerid','useddepositoffers.amount','useddepositoffers.deposittransactionid','useddepositoffers.emi as emi','useddepositoffers.transaction_id as transaction_id')->orderBy('useddepositoffers.offer_id','desc')->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $start_date = DB::table('deposit')->where('id',$fmatch->offerid)->first();
                $totalcb = $fmatch->cashback * $fmatch->month;
                $paidcb = $fmatch->cashback * $fmatch->emi;
                $balcb = $totalcb - $paidcb;
                $data=array(
                    $i,
                    $fmatch->userid,
                    $fmatch->username,
                    $fmatch->mobile,
                    $fmatch->email,
                    $fmatch->amount,
                    $fmatch->month,
                    date('d M Y',strtotime($fmatch->start_date)),
                    date('d M Y',strtotime($fmatch->created_at)),
                    $fmatch->emi,
                    $fmatch->transaction_id,
                    $fmatch->deposittransactionid,
                    $totalcb,
                    $paidcb,
                    $balcb,
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    
}
?>