<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

use File;

class AmtofferController extends Controller
{
    public function amtoffer(){
        return view('admin.amount_offer.add');
    }

    public function add_amtoffer(Request $request){
        $input = $request->all();
        unset($input['_token']);    
        DB::table('amount_offers')->insert($input);
        return redirect()->route('amount-offer')->with('success','Amount Offer save successfully');
    }

    public function edit_amtoffer($id)
    {
        $getid = unserialize(base64_decode($id));
        $offer = DB::table('amount_offers')->where('id',$getid)->first();
        return view('admin.amount_offer.edit',compact('offer'));      
    }

    public function update_amtoffer(Request $request,$id)
    {       
        $getid = unserialize(base64_decode($id));
        $input = $request->all();
        unset($input['_token']);
        DB::table('amount_offers')->where('id',$getid)->update($input);

        return redirect()->route('edit-amount-offer',['id'=>$id])->with('success','Amount offer update successfully');
    }

    public function view_amtoffer(){
        return view('admin.amount_offer.view');
    }

    public function view_amtoffer_table(){
        $data = DB::table('amount_offers')->orderBy('id','desc')->paginate(10);
        $i=1;$JsonFinal=array();
        if(!empty($data))
        {
            foreach ($data as $fmatch)
            {
                 $id = base64_encode(serialize($fmatch->id));
                 $edit= route('edit-amount-offer',['id'=>$id]);
                 $delete= route('delete-amount-offer',['id'=>$id]);
                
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
                                <p>Are You Confirm To Delete This Record .</p>
                              </div>
                              <div class="modal-footer">
                                <a href="'.$delete.'" class="btn-primary btn">Delete</a>
                              </div>
                            </div>

                          </div>
                        </div>';
                $data=array(
                    $i,
                    ucwords($fmatch->bonus),
                    ucwords($fmatch->min_amt),
                    ucwords($fmatch->max_amt),
                    '<a href="'.$edit.'" class="btn-primary btn">Edit</a>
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
    public function delete_amtoffer($id){
        $getid = unserialize(base64_decode($id));
        DB::table('amount_offers')->where('id',$getid)->delete();
        return redirect()->action('AmtofferController@view_amtoffer')->with('success','Amount offer delete successfully');  
    }
}

