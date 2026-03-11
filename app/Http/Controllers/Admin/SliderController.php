<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use Session;
use bcrypt;
use Config;
use Redirect;
use App\Helpers\Helpers;
use File;
use Hash;
use URL;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\CricketapiController;
use App\Http\Controllers\ApiController;
use DateTime;
use Storage;

class SliderController extends Controller
{
    public function index(request $request){
         $input=$request->all();
          if(!empty($input)){
               $rules = array(
               'image' => 'required|image|mimes:jpg,jpeg,png,pdf',
           );
           $validator = Validator::make($request->all(), $rules);
           if($validator->fails()){
                   return Redirect::back()
                       ->withErrors($validator)
                       ->withInput();
           }
            else{
              if(!empty($input['image'])){
                // $file = $input['image'];
                    // if(!empty($file)){
                    //   $destinationPath = public_path('slider'); 
                    //   $fileName = 'SI-'.time();
                    //   $imageName = Helpers::imageSingleUpload1($file,$destinationPath,$fileName);
                    //   $input['image'] = $imageName;
                    //    //echo '<pre>';print_r($imageName);die;
                    //    if($input['image']==''){
                    //          return redirect()->back()->with('success','Invalid extension of file you uploaded. You can only upload image or pdf.');
                    //     }
                    // }
                    // $path = $request->file('image')->store('slider', 's3');
                    // $path = $request->file('image')->store('slider', 'public');
                    // $input['image'] = $path;
                }
                    unset($input['_token']);
                    DB::table('slider')->insert($input);
                    return redirect()->route('view-slide')->with('success','Slider save successfully');
            }
          }else{
              return view('admin.slider.add_silder');
          }
    }
    public function edit_slider($id)
    {
        $getid = unserialize(base64_decode($id));
        $slider = DB::table('slider')->where('id',$getid)->first();
        //echo '<pre>';print_r($slider);die;
        return view('admin.slider.edit_slider',compact('slider'));        
    } 
      public function update_slider(request $request,$id){
            $input=$request->all();
            
            $getid = unserialize(base64_decode($id));
             if(!empty($input)){
                  $slider = DB::table('slider')->where('id',$getid)->first();
                        $img=$slider->image;
                  $j=0;
                   if(!empty($request->file('image'))){
                          $path = $request->file('image')->store('slider', 's3');
                          $path = $request->file('image')->store('slider', 'public');
                          
                          $input['image'] = $path;
                      //     $destinationPath = public_path('slider');
                      //      if($img!=""){   
                      //          File::delete($destinationPath.'/'.$img);
                      //      }
                      //     $destinationPath = public_path('slider');
                      //     $fileName = 'SI-'.time();
                      //     $imageName = Helpers::imageSingleUpload2($file,$destinationPath,$fileName);
                      //     $input['image'] = $imageName;
                      //     if($input['image']==''){
                      //         Session::flash('message', 'Invalid extension of file you uploaded. You can only upload image or pdf.');
                      //          Session::flash('alert-class', 'alert-danger');
                      //            return redirect()->back();
                      //       }
                         //}
                    }else{
                        unset($input['image'] );
                    }
                  unset($input['_token']);
                //   echo '<pre>';print_r($input);die;
                  $posts=DB::table('slider')->where('id',$getid)->update($input);
                  Session::flash('message', 'Successfully update slider');
                  Session::flash('alert-class', 'alert-success');
                  return redirect()->route('view-slide');
                
         }
    }
    public function delete_slider($id)
    {
        $getid = unserialize(base64_decode($id));
        $slider = DB::table('slider')->where('id',$getid)->first();
    $filename = $slider->image;         
    $storage = '';
        $filenamep = '';
        File::delete($filenamep);

        DB::table('slider')->where('id',$getid)->delete();
        return redirect()->action('SliderController@view_slider')->with('success','Slider delete successfully');    
        //return view('slider.edit_slider',compact('contest'));     
    }
    public function view_slider(request $request){
        return view('admin.slider.view_slider');
    }
    public function view_slider_table(){
        $storage = Storage::disk('s3');
        $query = DB::table('slider');
        if(request()->has('url')){
             $name=request('url');
             if($name!=""){
             $query->where('url', 'LIKE', '%'.$name.'%');
            }
        }
        $data = $query->orderBy('id','desc')->get();

        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $id=base64_encode(serialize($fmatch->id));
                $page=$fmatch->type_app;

              //  $link =url($fmatch->image);
                
                $link = $storage->url($fmatch->image);
                $img = "<img src='".$link."' style='width:100px;height:100px;'>";
                $edit =route('edit_slider',['id'=>$id]);
                $delete = route('delete_slider',['id'=>$id]); 
                    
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
                    ucwords($fmatch->url),$page,$fmatch->type,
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
    
    public function show_slider()
    {
       $show=DB::table('slider')->select('*')->get();
       $json=array();
       $storage = Storage::disk('s3');
       foreach($show as $vall)
       {
           $img= $storage->url($vall->image);
           $json[$i]['slider_type']=$vall->type;
           $json[$i]['type_app']=$vall->type_app;
           $json[$i]['url']=$vall->url;
           $json[$i]['image']=$img;
           $i++;
           
       }
       $jsonFinal1 = json_encode($json);
        echo $jsonFinal1;
        die;
    }
    
        
}