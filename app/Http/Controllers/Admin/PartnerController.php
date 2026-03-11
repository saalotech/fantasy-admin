<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;

use File;
class PartnerController extends Controller
{
    public function view_partner(){
        
        return view('admin.partner.view');
    }
    public function view_partner_table(){
        $data = DB::table('partners')->leftjoin('registerusers','registerusers.id','=','partners.userid')->where('status','=','0')->select('partners.*','registerusers.mobile')->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $a="";
                $rej="";
                $id=base64_encode(serialize($fmatch->id));
                $b= action('PartnerController@approve_partner',$id);
                $c= action('PartnerController@show_partner',$id);
                $zz= action('PartnerController@reject_partner',$id);

                if($fmatch->status=="0"){
                   $a ='<a href="'.$b.'" class="btn-primary btn">Approve</a>
                   <a href="'.$zz.'" class="btn-danger btn" style="margin-left:5px;">Reject</a>';
                }
                if($fmatch->status=="1")
                {
                       $a ='Approved';
                }
                if($fmatch->status=="2")
                {
                       $a ='Rejected';
                }
                 
                    
                $data=array(
                    $i,
                    ucwords($fmatch->name),
                    $fmatch->email,
                    $fmatch->userid,
                    $fmatch->dob,
                    $fmatch->mobile,
                    $fmatch->partnercode,
                    $a,
                    '<a href="'.$c.'" class="btn-info btn">View</a>',
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function approve_partner($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('partners')->where('id',$getid)->first();
        if(!empty($data)){
            $code=rand(1000,9999);
            $partner['partnercode'] = 'MYEXPERT'.$code;
            $partner['status'] = '1';
            DB::table('partners')->where('id',$getid)->update($partner);
            $registeruser['refercode']='MYEXPERT'.$code;
            $registeruser['is_partner']='1';
            DB::table('registerusers')->where('id',$data->userid)->update($registeruser);
            return redirect()->action('PartnerController@view_partner')->with('success','Approve successfully');
        }
    }

    public function reject_partner($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('partners')->where('id',$getid)->first();
        if(!empty($data)){
            $partner['status'] = '2';
            DB::table('partners')->where('id',$getid)->update($partner);
            $registeruser['is_partner']='0';
            DB::table('registerusers')->where('id',$data->userid)->update($registeruser);
            return redirect()->action('PartnerController@view_partner')->with('success','Reject successfully');
        }
    }

    public function show_partner($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('partners')->where('partners.id',$getid)->leftjoin('registerusers','registerusers.id','=','partners.userid')->where('status','=','0')->select('partners.*','registerusers.mobile as number')->first();
        $i=1;$JsonFinal=array();
        return view('admin.partner.show',compact('data'));
    }

    public function view_approved_partner(){
        
        return view('admin.partner.viewpartner');
    }
    public function view_approved_partner_table(){
        $data = DB::table('partners')->where('status','=','1')->leftjoin('registerusers','registerusers.id','=','partners.userid')->select('partners.*','registerusers.mobile as number')->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $id=base64_encode(serialize($fmatch->id));
                $c= action('PartnerController@show_approved_partner',$id);
                $totalreferals = DB::table('partnersreferrals')->where('user_id',$fmatch->userid)->count();
                $totaladedamount = DB::table('partners_referal_amount')->where('user_id',$fmatch->userid)->select(DB::raw('sum(amount) as totaladdedcash'))->get();
                $totalcommission = DB::table('partners_referal_amount')->where('user_id',$fmatch->userid)->select(DB::raw('sum(comission) as totalcommission'))->get();
                $data=array(
                    $i,
                    ucwords($fmatch->name),
                    $fmatch->email,
                    $fmatch->userid,
                    $fmatch->dob,
                    $fmatch->number,
                    $fmatch->partnercode,
                    $totalreferals,
                    $totaladedamount[0]->totaladdedcash,
                    $totalcommission[0]->totalcommission,
                    '<a href="'.$c.'" class="btn-info btn">View</a>',
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    public function show_approved_partner($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('partners')->where('id',$getid)->where('status','=','1')->first();
        return view('admin.partner.showpartner',compact('data'));
    }
}
