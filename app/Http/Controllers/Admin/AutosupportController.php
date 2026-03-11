<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use DB;

use App\User;

class AutosupportController extends Controller
{
    public function add(){
        return view('admin.auto_support.add');
    }

    public function save(Request $request){
        $input =  $request->all();
        unset($input['_token']);
        DB::table('auto_support')->insert($input);
        return redirect()->route('view_autosupport')->with('success','Auto support save successfully');
    }

    public function view(){
        return view('admin.auto_support.view');
    }
    
    public function view_table(){
        $data =DB::table('auto_support')->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $value)
            {
                $id= base64_encode(serialize($value->id));
                $edit =  route('edit_autosupport',['id'=>$id]);
                $delete =  route('deleted_autosupport',['id'=>$id]);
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
                                <a href="'.$delete.'" class="btn-primary btn">Delete</a>
                              </div>
                            </div>

                          </div>
                        </div>';
                $data=array(
                     $i,
                     $value->title,
                     $value->description,
                     "<a href='".$edit."' class='btn-primary btn'>Edit</a>
            $app",
                ); 
                $i++;
                $JsonFinal[]=$data;
            }
        }
        
        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function edit(Request $request,$id){
        $getid = unserialize(base64_decode($id));
        $fa = DB::table('auto_support')->where('id',$getid)->first();
        return view('admin.auto_support.edit',compact('fa'));
    }

    public function update(Request $request,$id){
        $getid = unserialize(base64_decode($id));
        $input = $request->all();
        unset($input['_token']);
        DB::table('auto_support')->where('id',$getid)->update($input);

        return redirect()->route('view_autosupport')->with('success','Auto support update successfully');
    }

    public function deleted($id){
        $getid = unserialize(base64_decode($id));
        DB::table('auto_support')->where('id',$getid)->delete();
        return redirect()->route('view_autosupport')->with('success','Auto support delete successfully');
    }
    
    public function get_autosupport(Request $request){
        if($request->isMethod('get')){
            $auto_support = DB::table('auto_support')->get();
            $json[0]['auto_support'] = $auto_support;
            return response()->json($json);
            die;
        }
    }
}
