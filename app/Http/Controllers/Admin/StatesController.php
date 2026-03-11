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

class StatesController extends Controller
{
    public function index()
    {
        $query = DB::table('state_list');
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
                $query->where('name', 'LIKE', '%' . $name . '%');
            }
        }
        $getlist = $query->paginate(70);
        return view('admin.states.viewstates')->with('getlist', $getlist);


    }

    public function create()
    {
        return view('admin.states.addstates');
    }

    public function store(Request $request)
    {
        $this->validate($request,
            ['name' => 'required',
            ], [
                'name.required' => 'Name Is Required',
            ]
        );
        $input = $request->input();
        unset($input['_token']);
        if (isset($input['format'])) {
            $input['format'] = implode(',', $input['format']);
        }
        DB::table('state_list')->insert($input);
        Session::flash('message', 'Successfully added State!');
        Session::flash('alert-class', 'alert-success');
        return Redirect::back();
    }

    public function destroy($id)
    {
        $id = unserialize(base64_decode($id));
        $series = DB::table('state_list')->where('id', $id)->first();
        if (!empty($series)) {
                DB::table('state_list')->delete($id);
                Session::flash('message', 'Successfully deleted State!');
                Session::flash('alert-class', 'alert-success');
                return redirect()->route('states.index');

            }
        else {
            return redirect()->route('states.index')->withErrors('Invalid Id Provided');
        }
    }

}
