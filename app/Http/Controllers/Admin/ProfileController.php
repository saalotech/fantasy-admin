<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Auth;
use DB;
use App\RegisteredUser;
use Session;

class ProfileController extends Controller
{
    public function viewprofile(){
        //$id = Auth::user()->id;
        $id = Auth::id();
        //$data = DB::table('users')->where('id',$id)->first();
        //$data = RegisteredUserfind($id)->first();
        $data = RegisteredUser::whereid($id)->first();
        return view('admin.profile.profile',compact('data'));
    }

    public function updateprofile(Request $request,$id){
        $getid = unserialize(base64_decode($id));
        $this->validate($request,
            [ 'email' => 'required|email',
            'mobile' => 'min:10| required',
            'name' => 'required'
        ],[
            'email.required' => 'Email is required',
            'name.required' => 'Name is required',
            'email.email' => 'Please enter a correct format of email',
            'mobile.min' => 'Please enter a correct format of mobile number'
        ]
        );
        if ($request->isMethod('post')){
            $input = $request->all();
            unset($input['_token']);
            DB::table('users')->where('id',$getid)->update($input);
                Session::flash('message', 'Update Successfully!');
           Session::flash('alert-class', 'alert-success');
                return redirect()->action('ProfileController@viewprofile');

        }
        else{
        return redirect()->action('ProfileController@viewprofile')->withError('Invalid ID');
    }

    }
}
