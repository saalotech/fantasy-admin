<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;



use DB;

use File;


class Offer_promoController extends Controller
{
    public function add(){
        return view('admin.offer_promo.add');
    }

    public function save(Request $request){
        $input = $request->all();
        if($request->file('image')){
            $image = $request->file('image');
            $input['image'] = time().'.'.$image->getClientOriginalExtension();
            $destination = public_path('images_offer_promo');
            $image->move($destination ,$input['image']);
        }

        unset($input['_token']);
        DB::table('offer_promo')->insert($input);
        return redirect()->route('add_offerpromo')->with('success','Offer & Promo Tool Save Successfully');
    }

    public function edit($id)
    {
        $getid = unserialize(base64_decode($id));
        $fa = DB::table('offer_promo')->where('id',$getid)->first();
        return view('admin.offer_promo.edit',compact('fa'));
    }

    public function update(Request $request,$id)
    {
        $getid = unserialize(base64_decode($id));
        $input = $request->all();
        if($request->file('image'))
        {
            $image = $request->file('image');
            $input['image'] = time().'.'.$image->getClientOriginalExtension();
            $destinationPath = public_path('/images_offer_promo');
            $image->move($destinationPath , $input['image']);
            // delete old image
            $oldimage = DB::table('offer_promo')->where('id', $getid)->first();
            $filename= $oldimage->image;
            $filenamep = public_path().'/images_offer_promo/'.$filename;
            @unlink($filenamep);
            $data['image'] = $input['image'];
        }
        $data['title'] = $input['title'];
        $data['description'] = $input['description'];
        $data['youtube'] = $input['youtube'];
        DB::table('offer_promo')->where('id',$getid)->update($data);

        return redirect()->route('view_offerpromo')->with('success','Offer & Promo Tool Update Successfully');
    }

    public function view(){
        return view('admin.offer_promo.view');
    }
    public function view_table(Request $request){
        $data = DB::table('offer_promo')->orderBy('id','desc')->get();
        // return $data;
        $i=1;
        $JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $id=base64_encode(serialize($fmatch->id));
                $link =asset('images_offer_promo/'.$fmatch->image);
                $img = "<img src='".$link."' style='width:100px;height:100px;'>";
                $edit =route('edit_offerpromo',['id'=>$id]);
            $delete =route('deleted_offerpromo',['id'=>$id]);

                $app='<a href='.$delete.'" class="btn-danger btn" data-toggle="modal" data-target="#myModal'.$i.'">Delete</a>
                    <div id="myModal'.$i.'" class="modal fade" role="dialog">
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
                        $ylink = asset('images/not-available.png');
                       $yfg = asset('images/not-available.png');
                  $link_array = explode("/watch?v=",$fmatch->youtube);
                              $page = end($link_array);
                        if(empty($fmatch->youtube)){

                    $youtube = '<a href="'.$ylink.'" target="blank"><img width="100px" height="100px" src="'.$yfg.'"></a>';
                                }
                     if(!empty($fmatch->youtube)){
                    $youtube = '<a href="'. $fmatch->youtube .'" target="blank"><iframe width="150" height="100" src="https://www.youtube.com/embed/'. $page .'"  frameborder="0"></iframe></a>';
                         }

                $data=array(
                    $i,
                    ucwords($fmatch->title),
                    ucwords($fmatch->description),
                    $youtube,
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


    // public function show_contest_category($id){
    //  $getid = unserialize(base64_decode($id));
    //  $data = DB::table('contest_categories')->where('id',$getid)->first();
    //  return view('contest_category.show',compact('data'));
    // }

    public function deleted($id){
        $getid = unserialize(base64_decode($id));
        $oldimage = DB::table('offer_promo')->where('id',$getid)->first();
        if(isset($oldimage->image))
        {
            $filename= $oldimage->image;
            $filenamep = public_path().'/images_offer_promo/'.$filename;
            File::delete($filenamep);
        }
        DB::table('offer_promo')->where('id',$getid)->delete();
        return redirect()->route('view_offerpromo')->with('success','Offer & Promo Tool Delete Successfully');
    }

    public function get_offer_promo(Request $request) // copied to BounsController.php
    {
        if($request->isMethod('get')){
            $offer_promo = DB::table('offer_promo')->get();
            $i=0;
            $data = array();
            foreach ($offer_promo as $value){
                $data[$i]['title'] = $value->title;
                $data[$i]['description'] = $value->description;
                if($value->youtube!=""){
                $link_array = explode("/watch?v=",$value->youtube);
                              $page = end($link_array);
                $data[$i]['youtube'] = $page;
                }else{
                    $data[$i]['youtube']="";
                }
                if($value->image!=""){
                    $link =asset('public/images_offer_promo/'.$value->image);
                }else{
                    $link="";
                }
                $data[$i]['image'] = $link;
                $i++;
            }
            return response()->json($data);
            die;
        }
    }
}