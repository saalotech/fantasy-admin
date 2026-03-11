<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;

use App\User;


class ReferredController extends Controller
{

    public function add_module(){
        return view('admin.referred_module.add_module');
    }

    public function add_details(Request $request){
        $this->validate($request,
            [ 'no_of_referral' => 'required | numeric',
            'price' => 'required | numeric'
        ]
        );
        $res = $request->all();
         unset($res['_token']);

          DB::table('referred')->insert($res);
          return redirect()->route('all_modules')->with('success','Referred Detail save successfully');
    }

    public function all_referred_module(){
        return view('admin.referred_module.all_referred_module');
    }
    public function all_referred_moduletable(){
    $data = DB::table('referred')->get();
    $i=1;$JsonFinal=array();
          if(!empty($data))
          {
              foreach ($data as $value)
              {
              $id= base64_encode(serialize($value->sno));
                  $edit =  route('edit_referral',['id'=>$id]);
                   $del =  route('delete_referral',['id'=>$id]);


               $delete='<a href="'.$del.'" class="btn-danger btn" data-toggle="modal" data-target="#myModal'.$id.'">Delete</a>
               <div id="myModal'.$id.'" class="modal fade" role="dialog">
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
                               <a href="'.$del.'" class="btn-danger btn">Delete</a>
                             </div>
                           </div>

                         </div>
                       </div>';
                     if($value->type == 'limited'){
                        $ttt = $value->time;
                     }else{
                        $ttt = ucwords($value->type);
                     }
                 $data=array(
                      $i,
                      $value->no_of_referral,
                      $ttt,
                      $value->price,
                      "<a href='".$edit."' class='btn-primary btn'>Edit</a>
                       ".$delete."",
                 );
                 $i++;
                 $JsonFinal[]=$data;
              }
          }

          $jsonFinal1 = json_encode(array('data' => $JsonFinal));
          echo $jsonFinal1;
          die;
    }

    public function edit_referral(Request $request,$id){
        $getid = unserialize(base64_decode($id));
        $referral = DB::table('referred')->where('sno',$getid)->first();
        return view('admin.referred_module.edit_referral',compact('referral'));
    }

    public function delete_referral($id){
        $getid = unserialize(base64_decode($id));
        $referral = DB::table('referred')->where('sno',$getid)->delete();
        return redirect()->action('ReferredController@all_referred_module')->with('success','Referred Detail delete successfully');
    }

    public function update_details(Request $request,$id){
        $this->validate($request,
            [ 'no_of_referral' => 'required | numeric',
            'price' => 'required | numeric'
        ]
        );
        $getid = unserialize(base64_decode($id));
        $input = $request->all();
        unset($input['_token']);
        DB::table('referred')->where('sno',$getid)->update($input);

        return redirect()->action('ReferredController@all_referred_module')->with('success','Referred Detail update successfully');
    }

    public function reward_achievers(){
        return view('admin.referred_module.reward_achievers');
     }

    public function reward_achievers_table(){
    $query = DB::table('registerusers');
       if(request()->has('name')){
           $name=request('name');
           if($name!=""){
               $query->where('username', 'LIKE', '%'.$name.'%');
           }
       }
       if(request()->has('email')){
           $email=request('email');
           if($email!=""){
               $query->where('email', 'LIKE', '%'.$email.'%');
           }
       }
       if(request()->has('mobile')){
           $mobile=request('mobile');
           if($mobile!=""){
               $query->where('mobile', 'LIKE', '%'.$mobile.'%');
           }
       }
       $data = $query->join('rewards_bonus','rewards_bonus.user_id','=','registerusers.id')->join('referred','rewards_bonus.reward_id','=','referred.sno')->orderBY('id','DESC')->select('registerusers.id','rewards_bonus.id as ggg','rewards_bonus.status as status','registerusers.created_at as logindate','registerusers.username','registerusers.mobile','registerusers.email','registerusers.refercode','rewards_bonus.created_at','referred.no_of_referral','rewards_bonus.reward_id','rewards_bonus.amount','referred.time')->get();
      $i=1;$JsonFinal=array();
       if(!empty($data))
       {
            foreach ($data as $fmatch)
            {
                $uu = asset('changestatus/'.$fmatch->ggg.'/1');
                $uu1 = asset('changestatus/'.$fmatch->ggg.'/0');
                if($fmatch->status == 0){
                    $aapp = '<a href="'.$uu.'" class="btn btn-info">Approve</a> <a href="'.$uu1.'" class="btn btn-danger">Reject</a>';
                }else if($fmatch->status == 1){
                    $aapp = 'Approved';
                }else{
                    $aapp = 'Cancel';
                }
                $data=array(
                   $i,
                   $fmatch->id,
                   $fmatch->username,
                   $fmatch->mobile,
                   $fmatch->email,
                   $fmatch->logindate,
                   $fmatch->refercode,
                   $fmatch->no_of_referral,
                   $fmatch->amount,
                   $fmatch->time,
                   $aapp,
                );
                $i++;
                $JsonFinal[]=$data;
            }
       }

       $jsonFinal1 = json_encode(array('data' => $JsonFinal));
       echo $jsonFinal1;
       die;
    }

    public function changestatus($getid,$status){
        // $id = unserialize(base64_decode($getid));
        if($status == 1){
            $dat['status'] = 1;
            DB::table('rewards_bonus')->where('id',$getid)->update($dat);
            $vvvv = DB::table('rewards_bonus')->where('id',$getid)->first();
            $dfgg['userid'] = $vvvv->user_id;
            $dfgg['rewardid'] = $vvvv->reward_id;
            $dfgg['rewid'] = $getid;
            ApiController::claimNow1($dfgg);
            return redirect()->back()->with('success','Request approve successfully');
        }else{
            $dat['status'] = 2;
            DB::table('rewards_bonus')->where('id',$getid)->update($dat);
            return redirect()->back()->with('success','Request reject successfully');
        }

    }

    public function updatestatus(Request $request) // Copied to BonusController
    {
        if ($request->isMethod('post')){
            $data['userid'] = $userid = $request->get('userid');
            $data['rewardid'] = $rewardid = $request->get('rewardid');
            $reward = DB::table('referred')->where('sno',$rewardid)->first();
            $datareward['reward_id'] = $rewardid;
            $datareward['user_id'] = $data['userid'];
            $datareward['amount'] = $reward->price;
            DB::table('rewards_bonus')->insert($datareward);
            $Json['msg']  = 'Success';
            $Json['status']  = 1;
            return response()->json(array($Json));
        }
    }
}

