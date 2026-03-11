<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use DB;
use File;
use Helpers;

class AddpointController extends Controller
{
    public function pointt(){
        $version= DB::table('androidversion')->select('updation_points')->first();
        return view('admin.pointt.pointt',compact('version'));
    }

    public function add_pointt(Request $request){
        $input = $request->all();
        
        unset($input['_token']);    
        DB::table('androidversion')->update($input);
        return redirect()->action('AddpointController@pointt')->with('success','Point save successfully');
    }
}