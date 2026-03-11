<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

use App\User;

class FaqController extends Controller
{
    public function add_faq(){
        return view('admin.faq.add_faq');
    }

    public function all_faq(){
        return view('admin.faq.all_faq');
    }
    
    public function all_fq(){
        $data =DB::table('faq')->get();
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $value)
            {
                $id= base64_encode(serialize($value->sno));
                $edit = route('/Edit',['id'=>$id]) ;
                $delete = route('/Delete',['id'=>$id]) ;
        $app='<a href='.$delete.'" class="btn-primary btn" data-toggle="modal" data-target="#myModal'.$id.'">Delete</a>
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
                     $value->question,
                     $value->answer,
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

    public function add_page(Request $request){
            $res =  $request->all();
            unset($res['_token']);
            DB::table('faq')->insert($res);

            return redirect()->route('All_FQ')->with('success','FAQ page save successfully');
        }

        public function edit_faq(Request $request,$id){
            $getid = unserialize(base64_decode($id));
            $fa = DB::table('faq')->where('sno',$getid)->first();
            return view('admin.faq.edit_faq',compact('fa'));
        }

        public function delete_faq($id){

        $getid = unserialize(base64_decode($id));
        $referral = DB::table('faq')->where('sno',$getid)->delete();
        return redirect()->route('All_FQ')->with('success','FAQ Detail delete successfully');
    }

        public function edit_page(Request $request,$id){
            $getid = unserialize(base64_decode($id));
        $input = $request->all();
        unset($input['_token']);
        DB::table('faq')->where('sno',$getid)->update($input);

        return redirect()->route('All_FQ')->with('success','FAQ Detail update successfully');
        }
}
