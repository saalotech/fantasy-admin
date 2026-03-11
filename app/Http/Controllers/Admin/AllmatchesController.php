<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests;
use DB;
use File;
use Carbon\Carbon;
use Session;
use Storage;
use URL;
 


class AllmatchesController extends Controller
{
    public function contests($matchkey){
        return view('admin.all_matches.challenges',compact('matchkey')); 
    }

    public function contests_table($matchkey){
        $query = DB::table('matchchallenges');
        if(request()->has('name')){
            $name=request('name');
            if($name!=""){
                $query->where('name', 'LIKE', '%'.$name.'%');
            }
        }
        if(request()->has('start_date')){
            $start_date = request('start_date');
            $start_date = date('Y-m-d H:i:s', strtotime('-1 hours', strtotime(request('start_date'))));
            if($start_date!=""){
                $query->whereDate('start_date', '>=',date('Y-m-d h:i:s',strtotime($start_date)));
            }
        }
        if(request()->has('end_date')){
            $end_date = request('end_date');
            if($end_date!=""){
                $query->whereDate('end_date', '<=',date('Y-m-d h:i:s',strtotime($end_date)));
            }
        }


        $data= $query->where('matchkey',$matchkey)->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            $a = "";
            foreach ($data as $value)
            {
                $id= base64_encode(serialize($value->id));
                $action=$this->joinedleauges($matchkey);

                $catt = DB::table('contest_categories')->where('id',$value->contest_cat)->first();

                if(!empty($catt)){ 
                    $catt='"'.$catt->name.'"'; 
                }else{
                    $catt='"'.''.'"'; }

                $join = DB::table('joinedleauges')->where('matchkey',$matchkey)->first(); 

                if(!empty($join)){
                    $a ='"'.$join->userid.'"';
                }

                if($value->multi_entry==1){
                 $b='<i class="fa fa-check-circle-o" style="color:green"></i>';
                  }else{
                 $b='<i class="fa fa-times-circle-o" style="color:red"></i>'; 
                    }

                if($value->confirmed_challenge==1){
                 $c= '<i class="fa fa-check-circle-o" style="color:green"></i>'; 
                } else{
                 $c='<i class="fa fa-times-circle-o" style="color:red"></i>'; 
                }

                if($value->is_running==1){
                 $d= '<i class="fa fa-check-circle-o" style="color:green"></i>'; 
                }else{
                 $d= '<i class="fa fa-times-circle-o" style="color:red"></i>'; 
                }

                $e='<a href="'.$action.'"><button class="btn btn-primary">Joined Contest</button></a>';

                
                $data=array(
                     $i,
                     $catt,
                     $value->contest_type,
                     $value->winning_percentage,
                     $value->entryfee,
                     ucwords($value->maximum_user),
                     $a,
                     $b,
                     $c,
                     $d,
                     $e,
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    public function deleteallpending(Request $request){
        $currentdate = date('Y-m-d H:i:s');
        DB::table('listmatches')->where('launch_status','pending')->where('start_date','>',$currentdate)->delete();
        Session::flash('message', 'Pending Matches Deleted Successfully');
        Session::flash('alert-class', 'alert-danger');
        return redirect()->route('all.matches.matchmapping');
    }
    public function matchmapping(){
        $locktime = Carbon::now()->addMinutes(30);
        $currentdate = date('Y-m-d H:i:s');
        $getcurrentdate = date('Y-m-d H:i:s', strtotime('-30 second',strtotime($currentdate)));
        $findalllistmatches = DB::table('listmatches')->where('listmatches.start_date','>',$currentdate)->leftjoin('series','listmatches.series','=','series.id')->join('teams as t1','t1.id','=','listmatches.team1')->join('teams as t2','t2.id','=','listmatches.team2')->select('t1.id as team1id','t2.id as team2id','t1.short_name as team1name','t2.short_name as team2name','t1.team_key as team1key','t2.team_key as team2key','t1.logo as team1logo','t2.logo as team2logo','t2.team_key as team2key','listmatches.id as listmatchid','series.name as seriesname','listmatches.*')->where('status','!=','completed')->orderBY('start_date','ASC')->get();
        return view('admin.matches.matchmapping',compact('findalllistmatches'));
    }
    public function all_matches(){
        return view('admin.all_matches.all_matches');
    }
    public function all_matches_table(){
        $locktime = Carbon::now()->addMinutes(30);
        $currentdate = date('Y-m-d H:i:s');
        $query = DB::table('listmatches')
            ->join('teams as t1','t1.id','=','listmatches.team1')
            ->join('teams as t2','t2.id','=','listmatches.team2')
            ->select('listmatches.name','listmatches.start_date','t1.short_name as team1name','t2.short_name as team2name','t1.team','t2.team','t1.logo as team1logo','t2.logo as team2logo','listmatches.team1','listmatches.team2','listmatches.status','listmatches.matchkey as lmatchkey')
            ->where('listmatches.launch_status','=','launched');
            $i=0;
            if (request()->has('start')) {
                $start = request('start');
                if ($start != "") {
                    $i=1;
                    $query->whereDate('listmatches.start_date', '>=',date('Y-m-d h:i:s',strtotime($start)));
                }
            }

            if(request()->has('end')){
            $end = request('end');
            if($end!=""){
                $i=1;
                $query->whereDate('listmatches.start_date', '<=',date('Y-m-d h:i:s',strtotime($end)));
            }
            }
            if($i==0){
            $findalllistmatches = $query->limit(50)->get();
            }else{
            $findalllistmatches = $query->limit(50)->get();
            }
                //$findalllistmatches=$query->get();

                $i=1; $JsonFinal=array();


        if(!empty($findalllistmatches)){
            foreach ($findalllistmatches as $value) {
                $storage = Storage::disk('s3');
                $b = '';
                $c = '';
                $d = URL::asset('images/icon_6.png');
                $e = ''; 
                $f = route('all.matches.joinedleauges',['matchkey'=>$value->lmatchkey]);
                $a = "<div style= 'display:flex; align-items:center;'>
                                                             <div style='float:left; width:45%'>"; 
                                                            $a .= $value->team1name; 
                                                            $a .="<br>";
                                                                if($value->team1logo != ''){
                                                                    $a .="<img src='".$b."'";
                                                                    $a .="style='width:50px;height:50px;'>";
                                                                }else{
                                                                    $a .="<img src='".$d."' style='width:50px;'>";
                                                                }     
                                                            $a .="</div>
                                                            <div style='float:left; width:10%'> v/s </div>
                                                            <div style='float:left; width:45%'>";
                                                               $a .= $value->team2name;
                                                               $a .="<br>";
                                                                if($value->team2logo != '') {
                                                                   $a .="<img src='".$c."'";
                                                                    $a .="style='width:50px;height:50px;'>";
                                                                }else{
                                                                   $a .="<img src='".$d."' style='width:50px;'>";
                                                                }  
                                                            $a .="</div>";

                $data = array(
                    $i,
                    $value->name.'<br>'.$value->start_date,
                    $a,
                    $value->status,
                    // "<a class='btn btn-primary' href='".$e."'> All Contest</a>
                    "<a class='btn btn-primary' href='".$f."'> Joined Contest </a>
                    ",

                    );
            $i++;
           $JsonFinal[]=$data;
           }
       }
       
       $jsonFinal1 = json_encode(array('data' => $JsonFinal));
       echo $jsonFinal1;
       die;
    }
    // public function all_matches_table(){
    //  $locktime = Carbon::now()->addMinutes(30);
    //  $currentdate = date('Y-m-d H:i:s');
    //  $findalllistmatches = DB::table('listmatches')->join('teams as t1','t1.id','=','listmatches.team1')->join('teams as t2','t2.id','=','listmatches.team2')->select('listmatches.name','listmatches.start_date','t1.short_name as team1name','t2.short_name as team2name','t1.team','t2.team','t1.logo as team1logo','t2.logo as team2logo','listmatches.team1','listmatches.team2','listmatches.status','listmatches.matchkey as lmatchkey')->where('listmatches.launch_status','=','launched')->get();

    //  $i=1; $JsonFinal=array();


    //  if(!empty($findalllistmatches)){
    //      foreach ($findalllistmatches as $value) {
    //          $b = asset('uploads/teams/'.$value->team1logo.'');
    //          $c = asset('uploads/teams/'.$value->team2logo.'');
    //          $d = asset('images/logo.png');
    //          $e = action('AllmatchesController@contests',$value->lmatchkey);
    //          $f = action('AllmatchesController@joinedleauges',$value->lmatchkey);
    //          $a = "<div style= 'display:flex; align-items:center;'>
    //                                                          <div style='float:left; width:45%'>"; 
    //                                                         $a .= $value->team1name; 
    //                                                         $a .="<br>";
    //                                                             if($value->team1logo != ''){
    //                                                                 $a .="<img src='".$b."'";
    //                                                                 $a .="style='width:50px;height:50px;'>";
    //                                                             }else{
    //                                                                 $a .="<img src='".$d."' style='width:50px;'>";
    //                                                             }     
    //                                                         $a .="</div>
    //                                                         <div style='float:left; width:10%'> v/s </div>
    //                                                         <div style='float:left; width:45%'>";
    //                                                            $a .= $value->team2name;
    //                                                            $a .="<br>";
    //                                                             if($value->team2logo != '') {
    //                                                                $a .="<img src='".$c."'";
    //                                                                 $a .="style='width:50px;height:50px;'>";
    //                                                             }else{
    //                                                                $a .="<img src='".$d."' style='width:50px;'>";
    //                                                             }  
    //                                                         $a .="</div>";

    //          $data = array(
    //              $i,
    //              $value->name.'<br>'.$value->start_date,
    //              $a,
    //              $value->status,
    //              "<a class='btn btn-primary' href='".$e."'> All Contest</a>
    //              <a class='btn btn-primary' href='".$f."'> Joined Contest </a>
    //              ",

    //              );
    //      $i++;
    //        $JsonFinal[]=$data;
    //        }
    //    }
       
    //    $jsonFinal1 = json_encode(array('data' => $JsonFinal));
    //    echo $jsonFinal1;
    //    die;
    // }
    
    public function joinedleauges($id){
        
        return view('admin.all_matches.joined',compact('id'));
    }

    public function joinedleaugestable($id){
        $data = DB::table('joinedleauges')->join('registerusers','registerusers.id','=','joinedleauges.userid')->join('jointeam','jointeam.id','=','joinedleauges.teamid')->select('registerusers.username as name','registerusers.email as email','jointeam.teamnumber as number')->where('joinedleauges.matchkey','=',$id)->get();

        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $value)
            {
                $data=array(
                     $i,
                     $value->name,
                     $value->email,
                     $value->number,
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
}
