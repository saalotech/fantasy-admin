<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Qrcode;

class QrController extends Controller
{
    public function view_qr()
    {
        return view('admin.qr.view_qr');
    }
    public function add_qr()
    {
        $data = Qrcode::where('id',1)->get();
        // return $data;
        $i=1;
        $JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                $id=base64_encode(serialize($fmatch->id));
                $link =asset('uploads/qrcode/'.$fmatch->image);
                $img = "<img src='".$link."' style='width:100px;height:100px;'>";
                $edit =route('view-qr-edit',['id'=>$id]);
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
                    ucwords($fmatch->name),
                    ucwords($fmatch->upi_id),
                    $img,
                    '<a class="btn btn-primary" href="'.$edit.'"> Edit </a>
                    ',
                );
                $i++;
                $JsonFinal[]=$data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }
    public function view_qr_edit(Request $request)
    {
        $getid = unserialize(base64_decode($request->id));
        $fa = Qrcode::where('id',$getid)->first();
        return view('admin.qr.edit',compact('fa'));
    }
    public function save_qr(Request $request,$id)
    {
        $getid = unserialize(base64_decode($id));
        $input = $request->all();
        if($request->file('image'))
        {
            $image = $request->file('image');
            $input['image'] = time().'.'.$image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/qrcode/');
            $image->move($destinationPath , $input['image']);
            // delete old image
            $oldimage = Qrcode::where('id', $getid)->first();
            $filename= $oldimage->image;
            $filenamep = $filename;
            @unlink($filenamep);
            $data['image'] = $input['image'];
        }
        $data['name'] = $input['name'];
        $data['upi_id'] = $input['upi_id'];
        Qrcode::where('id',$getid)->update($data);

        return redirect()->route('view-qr')->with('success','QR Code Updated successfully');
    }
}
