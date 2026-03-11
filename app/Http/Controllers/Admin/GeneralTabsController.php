<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Validator;
use Session;

class GeneralTabsController extends Controller
{
    public function index(Request $request){
        $input = $request->all();
        if($request->isMethod('post')){
            $rules = array(
                'type' => 'required',
                'amount' => 'required',
            );
            $validator = Validator::make($input,$rules);
            if($validator->fails()) {
            return redirect()->back()->withErrors($validator);
                }
            $type = $input['type'];
            $data = DB::table('general_tabs')->where('type',$type)->first();
            unset($input['_token']);
            if(!empty($data)){
                DB::table('general_tabs')->where('type',$type)->update($input);
                Session::flash('message', 'Updated Successfully!');
                Session::flash('alert-class', 'alert-success');
                return redirect()->back();
            }else{
        DB::table('general_tabs')->insert($input);
        Session::flash('message', 'Added Successfully!');
        Session::flash('alert-class', 'alert-success');
        return redirect()->back();
        }
    }
    $dataa = DB::table('general_tabs')->get();
    return view('admin.general_tabs.view',compact('dataa'));
    }

    public function delete($id){
        DB::table('general_tabs')->where('id',$id)->delete();
        Session::flash('message', 'Deleted Successfully!');
        Session::flash('alert-class', 'alert-success');
        return redirect()->back();
    }

    public function paymentmode(Request $request){
        $dataa = DB::table('paymentmodes')->get();
        return view('admin.general_tabs.paymentMode',compact('dataa'));
    }
    public function updatePaymentmode(Request $request){
        DB::table('paymentmodes')->delete();
        if(!empty($request)){
        $paymentmodes = $request->paymentmode;
        for($i=0;$i<count($paymentmodes);$i++){
        $input['paymentmode'] = $paymentmodes[$i];
        DB::table('paymentmodes')->insert($input);
        }
        }
        Session::flash('message', 'Updated Successfully!');
        Session::flash('alert-class', 'alert-success');
        $dataa = DB::table('paymentmodes')->get();
        return view('admin.general_tabs.paymentMode',compact('dataa'));
    }

    public function forcelogout(Request $request){
        $input['toLogout'] = $request->forcelogout;
        unset($input['_token']);
        DB::table('logout')->update($input);
        Session::flash('message', 'Updated Successfully!');
        Session::flash('alert-class', 'alert-success');
        $dataa = DB::table('logout')->first();
        return view('admin.general_tabs.forcelogout',compact('dataa'));
    }
    
        }
