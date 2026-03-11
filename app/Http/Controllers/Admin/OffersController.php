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

class OffersController extends Controller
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

    public function getOffers(){
        $this->accessrules();
        $findoffers = DB::table('offers')->orderBY('id','DESC')->get();
        return view('admin.offers.viewoffers',compact('findoffers'));
    }

    public function view_table(){
        $data = DB::table('offers')->orderBy('id','desc')->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $id=base64_encode(serialize($fmatch->id));
                $edit =action('OffersController@editoffer',$id);
            $delete =action('OffersController@deleteoffer',$id);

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
                        $ylink = asset('images/not-available.png');
                        $yfg = asset('images/not-available.png');

                $data=array(
                    $i,
                    $fmatch->code,
                    $fmatch->amount_type,
                    $fmatch->minamount,
                    $fmatch->bonus,
                    $fmatch->bonus_type,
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

    public function addOffer(Request $request){
        if ($request->isMethod('post')){
            $input = $request->all();
            unset($input['_token']);
            $findcode = DB::table('offers')->where('code',$input['code'])->first();
            if(!empty($findcode)){
                return redirect()->back()->with('danger','This code is already exist');
            }else{
                if(isset($input['minamount'])){
                    $input['minamount'] = implode(',',$input['minamount']);
                }
                if(isset($input['bonus'])){
                    $input['bonus'] = implode(',',$input['bonus']);
                }
                $input['expire_date'] = date('Y-m-d H:i:s',strtotime($input['expire_date']));
                $input['start_date'] = date('Y-m-d H:i:s',strtotime($input['start_date']));
                DB::table('offers')->insert($input);
                return redirect()->back()->with('success','offers added successfully');
            }
        }
        return view('admin.offers.addoffer');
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

    public function editoffer(Request $request,$ddid){
        $ofers = DB::table('offers')->where('id',unserialize(base64_decode($ddid)))->first();
        if ($request->isMethod('post')){
            $input = $request->all();
            $getid = unserialize(base64_decode($ddid));
            $id = unserialize(base64_decode($ddid));
                $ofers = DB::table('offers')->where('id',$id)->first();
            if(!empty($ofers)){
                 if ($request->isMethod('post')){
                    $input = $request->all();
                    unset($input['_token']);
                    $findcode = DB::table('offers')->where('code',$input['code'])->where('id','<>',$id)->first();

                    if(!empty($findcode)){
                        return redirect()->back()->with('danger','This code is already exist.');
                    }else{
                        if(isset($input['minamount'])){
                            $input['minamount'] = implode(',',$input['minamount']);
                        }
                        if(isset($input['bonus'])){
                            $input['bonus'] = implode(',',$input['bonus']);
                        }
                        $input['expire_date'] = date('Y-m-d H:i:s',strtotime($input['expire_date']));
                        $input['start_date'] = date('Y-m-d H:i:s',strtotime($input['start_date']));
                        if(isset($input['limited'])){
                            if($input['limited'] == 0){
                                $input['limited'] = 1;
                            }
                        }else{
                            $input['limited'] = 1;
                        }
                        DB::table('offers')->where('id',$id)->update($input);
                        return redirect()->back()->with('success','offers update successfully.');
                    }
                 }
            }else{
                    return redirect()->back()->with('danger','Invalid id.');
            }
        }
        return view('admin.offers.editoffer',compact('ofers'));
    }

    public function deleteoffer($id){
        $getid = unserialize(base64_decode($id));
        DB::table('offers')->where('id',$getid)->delete();
        return redirect()->action('OffersController@getOffers')->with('success','Offer delete successfully');
    }

    public function offerhistory(){
        $findoffers = DB::table('offers')->orderBY('id','DESC')->get();
        return view('admin.offers.historyoffer',compact('findoffers'));
    }

    public function getalluseroffers(Request $request) // copied to BonusController.php
    {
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
                $countusersget = DB::table('usedoffers')->where('user_id',$userid)->where('offer_id',$offer->id)->get();
                $amarray = array();
                $mmy=0;
                if(!empty($countusersget)){
                    foreach($countusersget as $val){
                        $amarray[$mmy] = $val->amount;
                        $mmy++;
                    }
                }
                if(!empty($countdaata)){
                    $i=0;
                    foreach($countdaata as $count){
                        if(!in_array($count,$amarray)){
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
}
?>

