<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

Use DB;

class MasterpasswordController extends Controller
{
    public function view_page(){
        return view('admin.change_masterpassword.masterpassword');
    }

    public function action_fun(Request $request){
        $input = $request->all();
        $email = Auth::user()->email;
        $checkdata = DB::table('users')->where('email', $email)->first();
        if(!empty($checkdata)){
            if($input['old'] != $checkdata->masterpassword){
                return redirect()->action('MasterpasswordController@view_page')->with('danger','Old password does not match');
            }
            if($input['new'] != $input['cnew']){
                return redirect()->action('MasterpasswordController@view_page')->with('danger','New password and Confirm password does not match');
            }
            unset($input['_token']);
            $updaedata['masterpassword'] = $input['new'];
            DB::table('users')->where('email', $email)->update($updaedata);
            return redirect()->action('MasterpasswordController@view_page')->with('success','Masterpassword change successfully');
        }else{
            return redirect()->action('MasterpasswordController@view_page')->with('success','Not exists');
        }       
    }
}