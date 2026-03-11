<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests;
use DB;
use File;

class ContestController extends Controller
{
    public function contest(){
        return view('admin.contest_category.add');
    }

    public function add_contest_category(Request $request){
        $input = $request->all();
        if(!empty($input['order_no'])){
            $checkorder = DB::table('contest_categories')->where('order_no',$input['order_no'])->first();
            if(empty($checkorder)){
                if($request->file('image')){
                    $image = $request->file('image');
                    $input['image'] = time().'.'.$image->getClientOriginalExtension();
                    $destination = public_path('images_contest_category');
                    $image->move($destination ,$input['image']);
                }

                unset($input['_token']);
                DB::table('contest_categories')->insert($input);
                return redirect()->route('contest.contest')->with('success','Contest Category save successfully');
            }else{
                return redirect()->route('contest.contest')->with('danger','Order No already exists');
            }
        }else{
            return redirect()->route('contest.contest')->with('Danger','Please Enter Order No');
        }
    }

    public function edit_contest_category($id)
    {
        $getid = unserialize(base64_decode($id));
        $contest = DB::table('contest_categories')->where('id',$getid)->first();
        $orders = DB::table('contest_categories')->select('order_no')->get();
        return view('admin.contest_category.edit',compact('contest','orders'));
    }

    public function update_contest_category(Request $request,$id)
    {
        $getid = unserialize(base64_decode($id));
        $input = $request->all();
        if(!empty($input['order_no'])){
            $checkorder = DB::table('contest_categories')->where('order_no',$input['order_no'])->where('id',$getid)->first();
            if(empty($checkorder)){
                $checkordernew = DB::table('contest_categories')->where('order_no',$input['order_no'])->first();
                $newid = $checkordernew->id;
                $neworder['order_no'] = $input['old_order'];
                DB::table('contest_categories')->where('id',$newid)->update($neworder);
            }
            if($request->file('image'))
            {
                $image = $request->file('image');
                $input['image'] = time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/images_contest_category');
                $image->move($destinationPath , $input['image']);
                // delete old image
                $oldimage = DB::table('contest_categories')->where('id', $getid)->first();
                $filename= $oldimage->image;
                $filenamep = public_path().'/images_contest_category/'.$filename;
                @unlink($filenamep);
                $data['image'] = $input['image'];
            }
            $data['name'] = $input['name'];
            $data['sub_title'] = $input['sub_title'];
            $data['shortname'] = $input['shortname'];
            $data['displaystatus'] = $input['displaystatus'];
            $data['order_by'] = $input['order_by'];
            $data['order_no'] = $input['order_no'];
            DB::table('contest_categories')->where('id',$getid)->update($data);

            return redirect()->route("contest.edit_contest_category",['id'=>$id])->with('success','Contest Category update successfully');
        }else{
            return redirect()->route("contest.edit_contest_category",['id'=>$id])->with('Danger','Please Enter Order No');
        }
    }

    public function view_contest_category(){
        return view('admin.contest_category.view');
    }

    public function view_contest_category_table(){
        $query = DB::table('contest_categories');
        if(request()->has('name')){
             $name=request('name');
             if($name!=""){
             $query->where('name', 'LIKE', '%'.$name.'%');
            }
        }
        $data = $query->orderBy('id','desc')->get();

        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $id=base64_encode(serialize($fmatch->id));
                $link =asset('/images_contest_category/'.$fmatch->image);
                $img = "<img src='".$link."' style='width:100px;height:100px;'>";
                $edit =route("contest.edit_contest_category",['id'=>$id]);
            $delete =route("contest.delete_contest_category",['id'=>$id]);

                $app='<a href='.$delete.'" class="btn-danger btn" data-toggle="modal" data-target="#myModal'.$id.'">Delete</a>
                    <div id="myModal'.$id.'" class="modal fade" role="dialog">
                          <div class="modal-dialog modal-sm">

                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Delete Request</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>

                              </div>
                              <div class="modal-body">
                                <p>Are You Sure To Delete This Record .</p>
                              </div>
                              <div class="modal-footer">
                                <a href="'.$delete.'" class="btn-danger btn">Delete</a>
                              </div>
                            </div>

                          </div>
                        </div>';

                $data=array(
                    $i,
                    ucwords($fmatch->name),
                    ucwords($fmatch->sub_title),
                    ucwords($fmatch->displaystatus),
                    ucwords($fmatch->shortname),
                    ucwords($fmatch->order_by),
                    ucwords($fmatch->order_no),
                    $img,
                    '<a class="btn btn-primary" href="'.$edit.'"> Edit </a>
                    '.$app.'',
                );
                $i++;
                $JsonFinal[]=$data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }


    public function show_contest_category($id){
        $getid = unserialize(base64_decode($id));
        $data = DB::table('contest_categories')->where('id',$getid)->first();
        return view('contest_category.show',compact('data'));
    }

    public function delete_contest_category($id){
        $getid = unserialize(base64_decode($id));
        $contestid = DB::table('challenges')->where('contest_cat',$getid)->first();
        if(!empty($contestid)){
            return redirect()->back()->with('danger','This Category is used in match contest.');
        }

        $oldimage = DB::table('contest_categories')->where('id',$getid)->first();
        $filename= $oldimage->image;
        $filenamep = public_path().'/images_contest_category/'.$filename;
        File::delete($filenamep);

        DB::table('contest_categories')->where('id',$getid)->delete();
        return redirect()->action('ContestController@view_contest_category')->with('success','Contest Category delete successfully');
    }
}
