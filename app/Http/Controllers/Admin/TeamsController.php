<?php

namespace App\Http\Controllers\Admin;

use DB;
use Session;
use bcrypt;
use Config;
use Redirect;
use Helpers;
use Hash; 
use File;
use Input;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\CricketapiController;
use Storage;


class TeamsController extends Controller
{
    public function addteam(){
        return view('admin.teams.addteams');
    }
    
    public function storeteam(Request $request){
        if ($request->isMethod('post')){
            $input = Input::all();
            $catname = $input['team'];
            $teamkey = $input['team_key'];
            $findseries = DB::table('teams')->where('team_key',$teamkey)->first();
            if(!empty($findseries)){
                return Redirect::back()
                    ->withErrors('This Team is already exist.');
                    // ->withInput(Input::except('password'));
            }
            $data['team']= $input['team'];
            $data['team_key']= $input['team_key'];
            $data['short_name']= $input['short_name'];
            //$data['color']= $input['color'];
            if($request->file('image'))
            {
               $image = $request->file('image');
               $res['image'] = time().'.'.$image->getClientOriginalExtension();
               $destinationPath = base_path('uploads/teams');
               $image->move($destinationPath , $res['image']);
               $data['logo'] = $res['image'];
          }
            $rowCOllection = DB::table('teams')->insert($data);
            Session::flash('message', 'Team successfully added !');
            Session::flash('alert-class', 'alert-success');
            return Redirect::route('team.viewteams');
        }
    }
    public function editteams($id,Request $request){

        $id = unserialize(base64_decode($id));
        $series = DB::table('teams')->where('id',$id)->first();
        if ($request->isMethod('post')){
            $input = $request->all();
            $catname = $input['team'];
            $teamkey = $input['team_key'];
            $short_name= $input['short_name'];
            $findseries = DB::table('teams')->where('short_name',$short_name)->where('id','!=',$id)->first();
            if(!empty($findseries)){
                return Redirect::back()->withErrors('This Team is already exist.');
            }
            $data['team']= $input['team'];
            $data['team_key']= $input['team_key'];
            $data['short_name']= $input['short_name'];
            //$data['color']= $input['color'];
            if($request->file('image'))
            {
            //    $image = $request->file('image');
            //    $res['image'] = time().'.'.$image->getClientOriginalExtension();
            //    $destinationPath = public_path('uploads/teams'); 
            //    $image->move($destinationPath , $res['image']);
               // delete old image
               $path = $request->file('image')->store('teams', 's3');
               $path = $request->file('image')->store('teams', 'public');
               Storage::disk('s3')->setVisibility($path, 'public');
               $input['image'] = $path;
               $oldimage = DB::table('teams')->where('team_key',$teamkey)->first();
               $filename= $oldimage->logo;
               $storage = Storage::disk('s3');
               //$filenamep = $storage->url($filename);
              // $filenamep = public_path().'/uploads/teams/'.$filename;
               @unlink($filenamep);
               $data['logo'] = $path;
          }
            $rowCOllection = DB::table('teams')->where('id',$id)->update($data);
            Session::flash('message', 'Team successfully updated !');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }
        if(!empty($series)){
            // return Redirect::route('team.viewteams');
            return view('admin.teams.editteams')->with('series', $series);
        }
        else{
            return Redirect::route('team.viewteams');
            // return redirect()->action('TeamsController@viewteams')->withErrors('Invalid Id Provided');
        }
    }
    public function viewteamss(Request $request){
        $query = DB::table('teams');
        if($request->has('name')){
           if(!empty($request->name))
            {
              $name=$request->name;
              $query->where('team', 'LIKE', '%'.$name.'%');
            }
        }
         if($request->has('team_id')){
            if(!empty($request->team_id))
            {

             $team_id=$request->team_id;
             $query->where('team_key',$team_id);
            }
        }
        $getlist = $query->orderBY('id','DESC')->limit(100)->get();
        $i=1;$JsonFinal=array();
        if(!empty($getlist))
        {
            foreach ($getlist as $fmatch)
            {
                if($fmatch->logo!=""){ 
                //$link = asset('uploads/teams/'.$fmatch->logo);
                $storage = Storage::disk('s3');
               $link = $storage->url($fmatch->logo);
                $img = "<img src='".$link."' style='width:100px;height:100px;'>";

            }else{
                $link=asset("images/icon_6.png");
                $img = "<img src='".$link."' style='width:100px;height:100px;''>";
            }
            $ann = route('team.editteams',['id'=>base64_encode(serialize($fmatch->id))]);

                $data=array(
                    $i,
                    ucwords($fmatch->team),
                    ucwords($fmatch->short_name),
                    ucwords($fmatch->team_key),
                    $img,
                    '<a class="btn btn-primary" href="'.$ann.'"> Edit </a>',
                );
                $i++;
                $JsonFinal[]=$data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    public function viewteams(Request $request){
        $query = DB::table('teams');

        if($request->has('name')){
           if(!empty($request->name))
            {
              $name=$request->name;
              $query->where('team', 'LIKE', '%'.$name.'%');
            }
        }
         if($request->has('team_id')){
            if(!empty($request->team_id))
            {

             $team_id=$request->team_id;
             $query->where('team_key',$team_id);
            }
        }
        $getlist = $query->orderBY('id','DESC')->paginate(50);
      
        $this->data['name'] = $request->name;
        $this->data['team_id'] = $request->team_id;
        $this->data['getlist'] = $getlist;

        return view('admin.teams.viewteams')->with('getlist', $this->data);
    }
}
