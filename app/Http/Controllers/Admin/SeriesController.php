<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Series;
use Validator;
use DB;
use Session;
use bcrypt;
use Config;
use Redirect;
use Hash;

class SeriesController extends Controller
{
    public function index()
    {
        $query = DB::table('series');
        $start_date = "";
        $end_date = "";
        if (request()->has('name')) {
            $name = request('name');
            if ($name != "") {
                $query->where('name', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('start_date')) {
            $start_date = request('start_date');
            //  $start_date = date('Y-m-d H:i:s', strtotime('-1 hours', strtotime(request('start_date'))));
            if ($start_date != "") {
                $query->whereDate('start_date', '>=', date('Y-m-d H:i:s', strtotime($start_date)));
            }
        }
        if (request()->has('end_date')) {
            $end_date = request('end_date');
            if ($end_date != "") {
                $query->whereDate('end_date', '<=', date('Y-m-d H:i:s', strtotime($end_date)));
            }
        }

        if ($start_date > $end_date) {
            Session::flash('message', 'Start_date should be less than End_Date');
            Session::flash('alert-class', 'alert-danger');
            $getlist = $query->orderBY('end_date', 'DESC')->paginate(50);
            return view('admin.series.viewseries')->with('getlist', $getlist);
        } else {
            $getlist = $query->orderBY('end_date', 'DESC')->paginate(50);
            return view('admin.series.viewseries')->with('getlist', $getlist);
        }


    }

    public function create()
    {
        return view('admin.series.addseries');
    }

    public function store(Request $request)
    {
        $this->validate($request,
            ['name' => 'required',
                'start_date' => 'required|date|after:yesterday',
                'end_date' => 'required|date|after:start_date',
                'format' => 'required'
            ], [
                'name.required' => 'Name Is Required',
                'format.required' => 'Please select one of the series'
            ]
        );
        $input = $request->input();
        unset($input['_token']);
        if (isset($input['format'])) {
            $input['format'] = implode(',', $input['format']);
        }
        $input['start_date'] = date('Y-m-d H:i:s', strtotime($input['start_date']));
        $input['end_date'] = date('Y-m-d H:i:s', strtotime($input['end_date']));
        DB::table('series')->insert($input);
        Session::flash('message', 'Successfully added series!');
        Session::flash('alert-class', 'alert-success');
        return Redirect::back();
    }

    public function edit($id)
    {
        $id = unserialize(base64_decode($id));
        $series = DB::table('series')->where('id', $id)->first();

        if (!empty($series)) {
            return view('admin.series.editseries')->with('series', $series);
        } else {
            return redirect()->action('SeriesController@index')->withErrors('Invalid Id Provided');
        }
    }

    public function update($id, Request $request)
    {
        $id = unserialize(base64_decode($id));
        $series = DB::table('series')->where('id', $id)->first();

        $input = $request->all();
        unset($input['_method']);

        $catname = $input['name'];
        $findseries = DB::table('series')->where('name', $catname)->where('id', '!=', $id)->first();
        if (!empty($findseries)) {
            return Redirect::back()
                ->withErrors('This series is already exist.')
                ->withInput($request->except('password'));
        }
        unset($input['_token']);
        if (isset($input['format'])) {
            $input['format'] = implode(',', $input['format']);
        }
        $input['start_date'] = date('Y-m-d H:i:s', strtotime($input['start_date']));
        $input['end_date'] = date('Y-m-d H:i:s', strtotime($input['end_date']));
        $rowCOllection = DB::table('series')->where('id', $id)->update($input);
        Session::flash('message', 'Successfully updated series!');
        Session::flash('alert-class', 'alert-success');
        return Redirect::back();


    }

    public function updateseriesstatus($id, $status)
    {

        $id = unserialize(base64_decode($id));
        $series = DB::table('series')->where('id', $id)->first();
        if (!empty($series)) {
            $data['series_status'] = $status;
            DB::table('series')->where('id', $id)->update($data);
            Session::flash('message', 'Successfully updated series status!');
            Session::flash('alert-class', 'alert-success');
        }
        return redirect()->route('series.index');
    }


    public function destroy($id)
    {
        $id = unserialize(base64_decode($id));
        $series = DB::table('series')->where('id', $id)->first();
        $findmatchexist = DB::table('listmatches')->where('series', $series->id)->get();
        if(count($findmatchexist) > 0)
        {
            

            foreach ($findmatchexist as $key => $value) 
            {
                $getMatchchallenge = DB::table('matchchallenges')->select('id')->where('matchkey', $value->matchkey)->get();
                if($getMatchchallenge)
                {
                    foreach($getMatchchallenge as $key2 => $getMatchchallengeValue) {
                        $this->deleteTransaction($getMatchchallengeValue->id);
                    }
                } 

                $this->deleteMatches($value->matchkey);
            }
        }
       
        DB::table('series')->where('id', $id)->delete();
        
        Session::flash('message', 'Successfully deleted series!');
        Session::flash('alert-class', 'alert-success');
        return redirect()->back();

        // if (!empty($series)) {
        //     $findmatchexist = DB::table('listmatches')->where('series', $series->id)->get();
            
        //     if ($findmatchexist->count()>0) {
        //         return Redirect::back()
        //             ->withErrors('You cannot delete this series as match is added into this series');
        //     } else {
        //         DB::table('series')->where('id', $id)->delete();
        //         DB::table('listmatches')->where('series', $series->id)->delete();
        //         Session::flash('message', 'Successfully deleted series!');
        //         Session::flash('alert-class', 'alert-success');
        //         return redirect()->route('series.index');

        //     }
        // } else {
        //     return redirect()->route('series.index')->withErrors('Invalid Id Provided');
        // }
    }
    public function deleteTransaction($challengeid)
    {
        DB::table('transactions')->where('challengeid', $challengeid)->delete();
    }
    public function deleteMatches($mtchkey)
    {
        DB::table('gstreport')->where('matchkey', $mtchkey)->delete();
        DB::table('profitloss')->where('matchkey', $mtchkey)->delete();
        DB::table('contest_profit_report')->where('matchkey', $mtchkey)->delete();
        DB::table('joinedleauges')->where('matchkey', $mtchkey)->delete();
        DB::table('joininfo')->where('matchkey', $mtchkey)->delete();
        DB::table('jointeam')->where('matchkey', $mtchkey)->delete();
        DB::table('listmatches')->where('matchkey', $mtchkey)->delete();
        DB::table('matchchallenges')->where('matchkey', $mtchkey)->delete();
        DB::table('matchplayers')->where('matchkey', $mtchkey)->delete();
        DB::table('leaugestransactions')->where('matchkey', $mtchkey)->delete();
        DB::table('matchpricecards')->where('matchkey', $mtchkey)->delete();
        DB::table('result_points')->where('matchkey', $mtchkey)->delete();
        try{
            DB::table('result_matches')->where('matchkey', $mtchkey)->delete();
        }catch (\Exception $e) {
            return 2;
        }
        return 1;
        
    }
}
