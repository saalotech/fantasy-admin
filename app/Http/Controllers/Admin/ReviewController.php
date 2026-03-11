<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use File;

use DB;

use App\User;

class ReviewController extends Controller
{

    public function all_review(){

        return view('admin.review.all_review');
    }

    public function site_review()// copied to Api\ReviewController
     {
        $total = DB::table('reviews')->where('status','approved')->sum('rate');
        $total_review =DB::table('reviews')->where('status','approved')->count();
        if($total_review>0){
        $number=$total/$total_review;
        }else{
            $number = 0;
        }
        $final_rating=number_format((float)$number, 1, '.', '');
        $avg=0;
        if(0.5 > $final_rating){
            $avg=0;
        }else if(0.5 <= $final_rating && 1.0 > $final_rating){
            $avg=0.5;
        }else if(1.0 <= $final_rating && 1.5 > $final_rating){
            $avg=1;
        }elseif(1.5 <= $final_rating && 2.0 > $final_rating){
            $avg=1.5;
        }elseif(2.0 <= $final_rating && 2.5 > $final_rating){
            $avg=2;
        }elseif(2.5 <= $final_rating && 3.0 > $final_rating){
            $avg=2.5;
        }elseif(3.0 <= $final_rating && 3.5 > $final_rating){
            $avg=3;
        }elseif(3.5 <= $final_rating && 4.0 > $final_rating){
            $avg=3.5;
        }elseif(4.0 <= $final_rating && 4.5 > $final_rating){
            $avg=4;
        }elseif(4.5 <= $final_rating && 5.0 > $final_rating){
            $avg=4.5;
        }elseif(5.0 == $final_rating ){
            $avg=5;
        }

        $json[0]['avr_rate'] = $avg;
        $json[0]['total_review'] = $total_review;
        $json[0]['photo_review'] = DB::table('reviews')->where('status','approved')->where('image','!=','')->count();
        $json[0]['video_review'] = DB::table('reviews')->where('status','approved')->where('youtube','!=','')->count();
        return response()->json($json);
        die;
    }


    public function all_review_table(){
        $query = DB::table('reviews');
        if(request()->has('userid')){
        $name=request('userid');
            if($name!=""){
                $query->where('userid','=', $name);
            }
        }
        $data1 = $query->orderBy('id','desc')->get();

        $i=1;$JsonFinal=array();
        if(!empty($data1))
        {
            foreach ($data1 as $fmatch)
            {
                $teammname = '';
                $userrdatta = DB::table('registerusers')->where('id',$fmatch->userid)->first();
                if(!empty($userrdatta)){
                    $teammname = $userrdatta->team;
                }
                $id = base64_encode(serialize($fmatch->id));
                $userid = base64_encode(serialize($fmatch->userid));

                $a=action('ReviewController@approve_review',$id);
                $b=action('ReviewController@show_review',$id);
                $bdfgh=action('ReviewController@delete_review',$id);
                $reject=action('ReviewController@reject_review',$id);
                $app="";

                if($fmatch->status=="pending")
                {
                    $app='<a href="'.$a.'" class="btn-primary btn" data-toggle="modal" data-target="#myModal'.$id.'">Approve</a>
                    <div id="myModal'.$id.'" class="modal fade" role="dialog">
                          <div class="modal-dialog modal-sm">

                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Approve Request</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>

                              </div>
                              <div class="modal-body">
                                <p>Are You Sure To Approve This Review Request.</p>
                              </div>
                              <div class="modal-footer">
                                <a href="'.$a.'" class="btn-primary btn">Approve</a>
                              </div>
                            </div>

                          </div>
                        </div>';
                }else{
            $app='<a href="'.$reject.'" class="btn btn-danger">Reject</a>';
                }
                $data=array(
                    $i,
                    $fmatch->userid,
                    $teammname,
                    $fmatch->rate,
                    ucwords($fmatch->review),
                    ucwords($fmatch->status),
                    $fmatch->created_at,
                    $app,
                    '<a class="btn btn-primary" href="'.$b.'"> View </a>
                    <a class="btn btn-danger" href="'.$bdfgh.'"> Delete </a>',
                );
                $i++;
                $JsonFinal[]=$data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    public function reject_review($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('reviews')->where('id',$getid)->first();
        if(!empty($data)){
            if($data->status == "approved")
            {
                DB::table('reviews')->where('id',$getid)->update(['status' => "pending"]);
                return Redirect()->action('ReviewController@all_review')->with('success','Request Reject successfully!');
            }
            else
            {
                return Redirect()->action('ReviewController@all_review')->with('danger','Already Rejected!');
            }
        }else{
            return Redirect()->action('ReviewController@all_review')->with('danger','Not Exist');
        }

    }

    public function approve_review($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('reviews')->where('id',$getid)->first();
        if(!empty($data)){
            if($data->status == "pending")
            {
                DB::table('reviews')->where('id',$getid)->update(['status' => "approved"]);
                return Redirect()->action('ReviewController@all_review')->with('success','Request Approved successfully!');

            }
            else
            {
                    return Redirect()->action('ReviewController@all_review')->with('danger','Already Approved!');
            }
        }else{
            return Redirect()->action('ReviewController@all_review')->with('danger','Not Exist');
        }

    }

    public function show_review($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('reviews')->where('id',$getid)->first();
        return view('admin.review.show',compact('data'));
    }

    public function delete_review($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('reviews')->where('id',$getid)->first();
        if(!empty($data)){
            if(!empty($data->image)){
                $filename= $data->image;
                $filenamep = asset('/uploads/reviews/'.$filename);
                File::delete($filenamep);
            }
            DB::table('reviews')->where('id',$getid)->delete();
            return redirect()->action('ReviewController@all_review')->with('success','Delete successfully');
        }else{
            return redirect()->action('ReviewController@all_review')->with('danger','Not Exist');
        }

    }
 }

