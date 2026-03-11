<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Session;
use bcrypt;
use Config;
use Redirect;
use Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\CricketapiController;
use Carbon\Carbon;

class ChallengesController extends Controller
{
   public function addglobalchallenge(Request $request){
        if($request->isMethod('post')){
            $rules = array(
                'entryfee' => 'required',
                'win_amount' => 'required',
                'contest_type'=>'required',
            );
            $validator = Validator::make($request->all(), $rules);
            if($validator->fails()){
                    return Redirect::back()
                        ->withErrors($validator)
                        ->withInput($request->except('password'));
            }
            else{
               $input = $request->input();
               $findchallenge = DB::table('challenges')->where('entryfee',$input['entryfee'])->where('win_amount',$input['win_amount'])->where('maximum_user',$input['maximum_user'])->first();
               if(!empty($findchallenge)){
                   return Redirect::back()->withErrors('This contest is already exits with the same wining amount, entry fees and maximum number of users.')->withInput($request->except('password'));

               }
               if(isset($input['contest_type'])){
                    if($input['contest_type']=="Amount"){
                        $input['status']="0";
                        $input['global']="0";
                    }
                    if($input['contest_type']=="Percentage"){
                        $input['status']="1";
                        $input['global']="1";
                    }
                }
                if(!isset($input['is_bonus'])){
                    $input['bonus_type'] = '';
                   }
                   if(isset($input['rejoin'])){
                    $input['rejoin'] = '1';
                }
                else{
                    $input['rejoin'] = '0';
                }

                if(isset($input['multi_team'])){
                    $input['multi_team'];
                }
                else{
                    $input['multi_team'] = '11';
                }  
               if(isset($input['maximum_user'])){
                    if(!empty($input['maximum_user'])){
                        if($input['maximum_user'] < 2){
                            Session::flash('message', 'Value of maximum user not less than 2...');
                            Session::flash('alert-class', 'alert-danger');
                            return redirect()->back();
                        }
                    }
               }
               if(isset($input['winning_percentage'])){
                    if($input['winning_percentage'] == 0){
                        Session::flash('message', 'Value of winning percentage not equal to 0...');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
               }

               if(isset($input['bonus_percentage'])){
                    if($input['bonus_percentage'] == 0){
                        Session::flash('message', 'Value of bonus percentage not equal to 0...');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
               }
             //  if(isset($input['multientry_limit'])){
    //              if($input['multientry_limit'] == 0){
    //                  Session::flash('message', 'Value of multientry limit not equal to 0...');
    //                  Session::flash('alert-class', 'alert-danger');
    //                  return redirect()->back();
    //              }else{
                     //   if($input['multientry_limit'] == 1){
                     //       $input['multi_entry'] = 0;
                     //   }else{
                            //$input['multi_entry'] = 1;
                     //   }
    //              }
             //  }
                unset($input['_token']);
                $curttitme = Carbon::now();
                $input['updated_at'] =  $curttitme;
                $input['created_at'] = $curttitme;
               if(isset($input['contest_type'])){
               if($input['contest_type']=="Amount")
               {
                   $getid = DB::table('challenges')->insertGetId($input);
               $id1 = base64_encode(serialize($getid));
               return redirect()->route('challenges.addpricecard',['id'=>$id1]);
               }else{
                    $getid =   DB::table('challenges')->insertGetId($input);
                        Session::flash('message', 'Successfully created contest!');
                                Session::flash('alert-class', 'alert-success');
               }
            }
            }
        }
        return view('admin.challenges.addglobalchallenge');
    }
    public function editglobalchallenge($id,Request $request){
        $id = unserialize(base64_decode($id));
        $challenge = DB::table('challenges')->where('id',$id)->first();
        if ($request->isMethod('post')){
            $input = $request->all();
            $findseries = DB::table('challenges')->where('entryfee',$input['entryfee'])->where('win_amount',$input['win_amount'])->where('maximum_user',$input['maximum_user'])->where('id','!=',$id)->first();
            if(!empty($findseries)){
                return Redirect::back()
                    ->withErrors('This contest is already exist.')
                    ->withInput($request->except('password'));
            }
            unset($input['_token']);
            if(isset($input['multi_entry'])){
                $input['multi_entry'] = 1;
            }else{
                $input['multi_entry'] = 0;
            }
            if(isset($input['confirmed_challenge'])){
                $input['confirmed_challenge'] = 1;
            }else{
                $input['confirmed_challenge'] = 0;
            }
            if(isset($input['is_running'])){
                $input['is_running'] = 1;
            }else{
                $input['is_running'] = 0;
            }
            if(isset($input['rejoin'])){
                $input['rejoin'] = 1;
            }else{
                $input['rejoin'] = 0;
            }
            
            if(isset($input['multi_team'])){
                $input['multi_team'];
            }
            else{
                $input['multi_team'] = '11';
            }
            if(isset($input['is_bonus'])){
                $input['is_bonus'] = 1;
            }else{
                $input['is_bonus'] = 0;
                $input['bonus_type'] = '';
            }
            if(isset($input['maximum_user'])){
                if(!empty($input['maximum_user'])){
                    if($input['maximum_user'] < 2){
                        Session::flash('message', 'Value of maximum user not less than 2...');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                }
           }
           if(isset($input['winning_percentage'])){
                if($input['winning_percentage'] == 0){
                    Session::flash('message', 'Value of winning percentage not equal to 0...');
                    Session::flash('alert-class', 'alert-danger');
                    return redirect()->back();
                }
           }

           if(isset($input['bonus_percentage'])){
                if($input['bonus_percentage'] == 0){
                    Session::flash('message', 'Value of bonus percentage not equal to 0...');
                    Session::flash('alert-class', 'alert-danger');
                    return redirect()->back();
                }
           }
           if(!isset($input['se'])){
               $input['se'] = 0;
               $input['sebonus'] = 0;
               $input['seteam'] = 0;
               
           }
          // if(isset($input['multientry_limit'])){
          //        if($input['multientry_limit'] == 0){
          //            Session::flash('message', 'Value of multientry limit not equal to 0...');
          //            Session::flash('alert-class', 'alert-danger');
          //            return redirect()->back();
            //  }else{
                    // if($input['multientry_limit'] == 1){
                 //       $input['multi_entry'] = 0;
                 //   }else{
            //          $input['multi_entry'] = 1;
                 //   }
            //  }
           //}
            // $findjoinedleauges = DB::table('joinedleauges')->where('challengeid',$id)->get();
                // if(!empty($findjoinedleauges)){
                    // Session::flash('message', 'You cannot edit this challenge now!');
                    // Session::flash('alert-class', 'alert-danger');
                    // return redirect()->back();
                // }
                $curttitme = Carbon::now();
                $input['updated_at'] =  $curttitme;
            $rowCOllection = DB::table('challenges')->where('id',$id)->update($input);
            Session::flash('message', 'Successfully updated contest!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }
        if(!empty($challenge)){
            return view('admin.challenges.editglobalchallenge')->with('challenge', $challenge);
        }
        else{
            return redirect()->action('ChallengesController@viewchallenges')->withErrors('Invalid Id Provided');
        }
    }
    public function viewchallenges(){
        return view('admin.challenges.viewchallenges');
    }
    public function viewchallengestable(Request $request){
        $query = DB::table('challenges');
        if(request()->has('win_amount')){
            $win_amount=request('win_amount');
            if($win_amount!=""){
                $query->where('win_amount',$win_amount);
            }
        }
        if(request()->has('entryfee')){
            $entryfee = request('entryfee');
            if($entryfee!=""){
                $query->where('entryfee',$entryfee);
            }
        }
        if(request()->has('maximum_user')){
            $maximum_user = request('maximum_user');
            if($maximum_user!=""){
                $query->where('maximum_user',$maximum_user);
            }
        }
        $getlist = $query->orderBY('id','DESC')->get();


        $i=1;$JsonFinal=array();
       if(!empty($getlist))
       {
           foreach ($getlist as $value)
           {
            $concat= DB::table('contest_categories')->where('id',$value->contest_cat)->first();
            if(!empty($concat)){
                $cattt = $concat->name;
            }else{
                $cattt = '';
            }
            $contest_type ="";
            $id= base64_encode(serialize($value->id));

           $a = route('challenges.addpricecard',['id'=>$id]);

           $b = route('challenges.editglobalchallenge',['id'=>$id]);

           $c = route('challenges.deleteglobalchallenge',['id'=>$id]);
$delete='<a href='.$c.' data-toggle="modal" data-target="#myModal'.$id.'"><i class="fa fa-trash-o" style="color:red; font-size: 22px;"></i></a>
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
                               <a href="'.$c.'" class="btn-primary btn">Delete</a>
                             </div>
                           </div>

                         </div>
                       </div>';

           $e = route('challenges.vieweye',['id'=>$id]);

            if($value->multi_entry==1){
                $multi_entry="Yes";
            }else{
                $multi_entry="No";
                };

            if($value->is_running==1){
                $is_running="Yes";
            }else{
                $is_running="No";
                };

            if($value->confirmed_challenge==1){
                $confirmed_challenge="Yes";
            }else{
                $confirmed_challenge="No";
                };

            if($value->is_bonus==1){
                $is_bonus=($value->bonus_type == 'Amount') ? '₹'.$value->bonus_percentage : $value->bonus_percentage.'%';
            }else{
                $is_bonus="No";
                };

            if($value->contest_type == "Amount" )
                {
                    $contest_type = "<a class='btn btn-primary' href='".$a."'> Add/Edit </a>";
                }

            $edit="<a href='".$b."'><i class='fa fa-pencil-square-o' style='color:blue; font-size: 22px;'></i></a>";

            $eye ="<a href='".$e."'><i class='fa fa-eye' style='color:blue; font-size: 22px;'></i></a>";
            if($value->status == 0){
                $status = 'Pending';
            }
            if($value->status ==1){
                $status = 'Complete';
            }
        $data=array(
                    $i,
                    $cattt,
                    $value->win_amount,
                    $value->entryfee,
                    $value->maximum_user,
                    $multi_entry,
                    $is_running,
                    $confirmed_challenge,
                    $is_bonus,
                    $value->contest_type,
                    $status,
                    $contest_type,
                    $edit.'  '.$delete.'  '.$eye,


               );
               $i++;
               $JsonFinal[]=$data;
           }
      }

       $jsonFinal1 = json_encode(array('data' => $JsonFinal));
       echo $jsonFinal1;
       die;
    }
    public function deleteglobalchallenge($id){
        $id = unserialize(base64_decode($id));
        $challenge = DB::table('challenges')->where('id',$id)->first();
        if(!empty($challenge)){
            DB::table('challenges')->where('id',$id)->delete();
            Session::flash('message', 'Successfully deleted contest!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('challenges.viewchallenges');
        }
        else{
            return redirect()->route('challenges.viewchallenges')->withErrors('Invalid Id Provided');
        }
    }


    public function addtogrand(Request $request){
        if ($request->isMethod('post')){
            $input = $request->all();
             // $input['id'] = '17';
             // $input['matchkey'] = 'bblt20_2017_g20';

            $matchid = $input['matchkey'];
            $query = DB::table('matchchallenges');
            $query->where('matchkey',$matchid);
            $allchallenges = $query->get();
            $findallchallenge = DB::table('matchchallenges')->where('matchkey',$matchid)->where('grand',1)->first();
            // if(!empty($findallchallenge)){
                // $findjoinedleauges = DB::table('joinedleauges')->where('challengeid',$findallchallenge->id)->get();
                // if(!empty($findjoinedleauges)){
                    // echo 2;die;
                // }
            // }
            if(!empty($allchallenges)){
                foreach($allchallenges as $challenge){

                    if($input['id']==$challenge->id){
                        $data['grand'] = 1;
                    }else{
                        $data['grand'] = 0;
                    }
                    Session::flash('message', 'Successfully created grand challenge!');
                    Session::flash('alert-class', 'alert-success');
                    DB::table('matchchallenges')->where('id',$challenge->id)->update($data);
                }
            }

            echo 1;die;
        }
    }

    public function createchallenge(){
        $allchallenges = array();
        if(request()->has('matchid')){
            $query = DB::table('matchchallenges');
            $matchid=request('matchid');
            if($matchid!=""){
                $query->where('matchkey',$matchid);
            }
            $allchallenges = $query->orderBy('marathon')->orderBy('grand')->get();
        }

        $currentdate = date('Y-m-d h:i:s');
        $findalllistmatches = DB::table('listmatches')
            ->select('listmatches.name as matchname','listmatches.matchkey as matchkey','start_date')
            ->Where('status','notstarted')
            ->Where('launch_status','launched')
            ->where('start_date','>=',$currentdate)
            ->orderBY('start_date','ASC')->get();
        return view('admin.challenges.createchallenge',compact('findalllistmatches','allchallenges'));
    }
    public function addmatchchallenge(Request $request){
        $currentdate = date('Y-m-d h:i:s');
        $findalllistmatches = DB::table('listmatches')
            ->select('listmatches.name as matchname','listmatches.matchkey as matchkey')
            ->Where('launch_status','launched')
            ->where('start_date','>=',$currentdate)
            ->orderBY('start_date','ASC')->get();
        if ($request->isMethod('post')){
                $input = $request->all();
                if(isset($input['maximum_user'])){
                    if(!empty($input['maximum_user'])){
                        if($input['maximum_user'] < 2){
                            Session::flash('message', 'Value of maximum user not less than 2...');
                            Session::flash('alert-class', 'alert-danger');
                            return redirect()->back();
                        }
                    }
               }
               if(isset($input['winning_percentage'])){
                    if($input['winning_percentage'] == 0){
                        Session::flash('message', 'Value of winning percentage not equal to 0...');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
               }

               if(isset($input['bonus_percentage'])){
                    if($input['bonus_percentage'] == 0){
                        Session::flash('message', 'Value of bonus percentage not equal to 0...');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
               }
               if(!isset($input['is_bonus'])){
                    $input['bonus_type'] = '';
                   }
                   if(isset($input['rejoin'])){
                    $input['rejoin'] = 1;
                }else{
                    $input['rejoin'] = 0;
                }
             //  if(isset($input['multientry_limit'])){
    //              if($input['multientry_limit'] == 0){
    //                  Session::flash('message', 'Value of multientry limit not equal to 0...');
    //                  Session::flash('alert-class', 'alert-danger');
    //                  return redirect()->back();
    //              }else{
                     //   if($input['multientry_limit'] == 1){
                     //       $input['multi_entry'] = 0;
                     //   }else{
                            //$input['multi_entry'] = 1;
                     //   }
    //              }
             //  }
                unset($input['_token']);
                DB::table('matchchallenges')->insert($input);
                Session::flash('message', 'Successfully added challenges!');
                Session::flash('alert-class', 'alert-success');
                return Redirect::route('challenges.createchallenge');
        }
        return view('admin.challenges.addmatchchallenge',compact('findalllistmatches'));
    }
    public function editmatchchallenge($id,Request $request){
        $id = unserialize(base64_decode($id));
        $challenge = DB::table('matchchallenges')->where('id',$id)->first();
        if(!empty($challenge)){
            $findmatchnames = DB::table('listmatches')->where('matchkey',$challenge->matchkey)->select('listmatches.name','listmatches.start_date')->first();
            if ($request->isMethod('post')){
                $input = $request->all();

                unset($input['_token']);
                if(isset($input['multi_entry'])){
                    $input['multi_entry'] = 1;
                }else{
                    $input['multi_entry'] = 0;
                }
                if(isset($input['confirmed_challenge'])){
                    $input['confirmed_challenge'] = 1;
                }else{
                    $input['confirmed_challenge'] = 0;
                }
                if(isset($input['is_running'])){
                    $input['is_running'] = 1;
                }else{
                    $input['is_running'] = 0;
                }
                if(isset($input['is_bonus'])){
                    $input['is_bonus'] = 1;
                }else{
                    $input['is_bonus'] = 0;
                    $input['bonus_type'] = '';
                }
                if(isset($input['rejoin'])){
                    $input['rejoin'] = 1;
                }else{
                    $input['rejoin'] = 0;
                }
                if(isset($input['maximum_user'])){
                    if(!empty($input['maximum_user'])){
                        if($input['maximum_user'] < 2){
                            Session::flash('message', 'Value of maximum user not less than 2...');
                            Session::flash('alert-class', 'alert-danger');
                            return redirect()->back();
                        }
                    }
               }
               if(isset($input['winning_percentage'])){
                    if($input['winning_percentage'] == 0){
                        Session::flash('message', 'Value of winning percentage not equal to 0...');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
               }
               if(!isset($input['se'])){
                   $input['se'] = 0;
                   $input['sebonus'] = 0;
                   $input['seteam'] = 0;
               }

               if(isset($input['bonus_percentage'])){
                    if($input['bonus_percentage'] == 0){
                        Session::flash('message', 'Value of bonus percentage not equal to 0...');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
               }
             //  if(isset($input['multientry_limit'])){
    //              if($input['multientry_limit'] == 0){
    //                  Session::flash('message', 'Value of multientry limit not equal to 0...');
    //                  Session::flash('alert-class', 'alert-danger');
    //                  return redirect()->back();
    //              }else{
                     //   if($input['multientry_limit'] == 1){
                     //       $input['multi_entry'] = 0;
                     //   }else{
                         //   $input['multi_entry'] = 1;
                     //   }
    //              }
             //  }
                // $findjoinedleauges = DB::table('joinedleauges')->where('challengeid',$id)->get();
                // if(!empty($findjoinedleauges)){
                //  Session::flash('message', 'You cannot edit this challenge now!');
                //  Session::flash('alert-class', 'alert-danger');
                //  return redirect()->back();
                // }
                $rowCOllection = DB::table('matchchallenges')->where('id',$id)->update($input);
                Session::flash('message', 'Successfully updated challenges!');
                Session::flash('alert-class', 'alert-success');
                return Redirect::route('challenges.createchallenge', array('matchid'=>$challenge->matchkey));
            }
            return view('admin.challenges.editmatchchallenge',compact('challenge','findmatchnames'));

        }else{
            return redirect()->route('challenges.createchallenge')->withErrors('Invalid match Provided');
        }
    }
    public function delmatchchallenge($id){
        $id = unserialize(base64_decode($id));
//      $challenge = DB::table('matchchallenges')->where('joinedusers','!=',0)->where('id',$id)->first();
        $challenge = DB::table('matchchallenges')->where('id',$id)->first();
        if(!empty($challenge)){
            $findpricecards = DB::table('matchpricecards')->where('challenge_id',$id)->get();
            if(!empty($findpricecards)){
                foreach($findpricecards as $pp){
                    DB::table('matchpricecards')->where('id',$pp->id)->delete();
                }
            }
            DB::table('matchchallenges')->where('id',$id)->delete();
            Session::flash('message', 'Successfully deleted contest!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('challenges.createchallenge',['matchkey'=>$challenge->matchkey]);
        }else{
            return redirect()->route('challenges.createchallenge')->withErrors('Already Joined');
        }
    }

    public function importdata($id){
        $findmatch = DB::table('listmatches')->where('matchkey',$id)->first();

        if(!empty($findmatch)){
                $findleauges = DB::table('challenges')->where('global',1)->where('contest_cat','<>',0)->get();
                $charray = array();
                if(!empty($findleauges)){
                    foreach($findleauges as $leauge){
                        $findchallengeexist = DB::table('matchchallenges')->where('matchkey',$id)->where('challenge_id',$leauge->id)->first();
                        if(empty($findchallengeexist)){
                            $data['challenge_id'] = $leauge->id;
                            $data['contest_cat'] = $leauge->contest_cat;
                                $data['contest_type'] = $leauge->contest_type;
                                $data['winning_percentage'] = $leauge->winning_percentage;
                                $data['is_bonus'] = $leauge->is_bonus;
                                $data['bonus_type'] = $leauge->bonus_type;
                                $data['bonus_percentage'] = $leauge->bonus_percentage;
                                $data['multientry_limit'] = $leauge->multientry_limit;

                            $data['entryfee'] = $leauge->entryfee;
                            $data['win_amount'] = $leauge->win_amount;
                            $data['maximum_user'] = $leauge->maximum_user;
                            $data['multi_entry'] = $leauge->multi_entry;
                            $data['confirmed_challenge'] = $leauge->confirmed_challenge;
                            $data['is_running'] = $leauge->is_running;
                            $data['se'] = $leauge->se;
                            $data['seteam'] = $leauge->seteam;
                            $data['sebonus'] = $leauge->sebonus;
                            $data['rejoin'] = $leauge->rejoin;
                            $data['multi_team'] = $leauge->multi_team;
                            $data['matchkey'] = $id;
                            DB::table('matchchallenges');
                            $getcid = DB::table('matchchallenges')->insertGetId($data);
                            $findpricecrads = DB::table('pricecards')->where('challenge_id',$leauge->id)->get();
                            if(!empty($findpricecrads)){
                                foreach($findpricecrads as $pricec){
                                    $pdata['challenge_id'] = $getcid;
                                    $pdata['matchkey'] = $id;
                                    $pdata['winners'] = $pricec->winners;
                                    $pdata['price'] = $pricec->price;
                                    $pdata['min_position'] = $pricec->min_position;
                                    $pdata['max_position'] = $pricec->max_position;
                                    $pdata['description'] = $pricec->description;
                                    $pdata['total'] = $pricec->total;
                                    DB::table('matchpricecards');
                                    DB::table('matchpricecards')->insert($pdata);
                                }
                            }
                        }
                    }
                }
                Session::flash('message', 'Challenges inported successfully');
                Session::flash('alert-class', 'alert-success');
                return redirect()->back();


            }
            else{
                 return redirect()->route('challenges.createchallenge')->withErrors('Invalid match Provided');
            }
    }
    


    public function addpricecard($id,Request $request){
        $addcardid = $id;
        $id = unserialize(base64_decode($id));
        $totalpriceamounts = DB::table('pricecards')->where('challenge_id',$id)->select(DB::raw('sum(pricecards.total) as totalpriceamount'))->get();
        $findallpricecards = DB::table('pricecards')->where('challenge_id',$id)->select('pricecards.*')->get();
        $findchallenge = DB::table('challenges')->where('id',$id)->get();
        $findchallenge1 = DB::table('challenges')->where('id',$id)->first();
        $d = $findchallenge1->contest_cat;
        $cat = DB::table('contest_categories')->where('id',$d)->select('name')->first();
        if(!empty($findchallenge)){
            $min_position=0;
            $totalpriceamount=0;
            if($findallpricecards->count()>0){
                $findminposition = DB::table('pricecards')->where('challenge_id',$id)->orderBY('id','DESC')->select('max_position')->first();
                $min_position = $findminposition->max_position;
                $totalpriceamount = $totalpriceamounts[0]->totalpriceamount;
            }
            if($request->isMethod('post')){
                $input = $request->all();
                if(isset($input['status'])){
                    unset($input['status']);
                    $status['status']=$input['status'];
                    DB::table('challenges')->where('id',$id)->update($status);
                }
                if($input['winners'] == 0){
                    Session::flash('message', 'Number of winner not equal to zero.');
                    Session::flash('alert-class', 'alert-danger');
                    return redirect()->back();
                }

                $input['max_position'] = $input['min_position']+$input['winners'];
                $input['total'] = $input['price']*$input['winners'];
                $input['challenge_id'] = $id;
                unset($input['_token']);
                $countamount = $totalpriceamount+$input['total'];
                if($countamount == $findchallenge[0]->win_amount){
                    $sats['status'] = '1';
                    $sats['global'] = '1';
                    DB::table('challenges')->where('id',$id)->update($sats);
                }
                if($countamount > $findchallenge[0]->win_amount){

                     return Redirect::route('challenges.addpricecard',['id'=>$addcardid])->withErrors('Your price cards amount is greater than the total wining amount');
                }
                if($input['max_position'] > $findchallenge[0]->maximum_user){
                     return Redirect::route('challenges.addmatchpricecard',['id'=>$addcardid])->withErrors('You cannot add more winners.');
                }
                DB::table('pricecards')->insert($input);
                Session::flash('message', 'Price Card Successfully add');
                Session::flash('alert-class', 'alert-success');
                return Redirect::route('challenges.addpricecard',['id'=>$addcardid]);
            }
        }else{
            return redirect()->action('ChallengesController@viewchallenges')->withErrors('Invalid match Provided');
        }
        return view('admin.challenges.addpricecard',compact('findallpricecards','addcardid','min_position','findchallenge','cat'));
    }



    public function addmatchpricecard($id,Request $request){
        $addcardid = $id;
        $id = unserialize(base64_decode($id));
        $totalpriceamounts = DB::table('matchpricecards')->where('challenge_id',$id)->select(DB::raw('sum(matchpricecards.total) as totalpriceamount'))->get();
        $findallpricecards = DB::table('matchpricecards')->where('challenge_id',$id)->select('matchpricecards.*')->get();
        $findchallenge = DB::table('matchchallenges')->where('id',$id)->get();
        if(!empty($findchallenge)){
            $min_position=0;
            $totalpriceamount=0;
            if(!empty($findallpricecards)){
                $findminposition = DB::table('matchpricecards')->where('challenge_id',$id)->orderBY('id','DESC')->select('max_position')->first();
                $min_position = $findminposition->max_position;
                $totalpriceamount = $totalpriceamounts[0]->totalpriceamount;
            }
            if($request->isMethod('post')){
                $input = $request->all();
                $findallpricecard = DB::table('matchpricecards')->where('challenge_id',$id)->select('matchpricecards.*')->first();
                if(!empty($findallpricecard)){
                    if($findallpricecard->type == "rs"){
                        if($input['type'] == 'per'){
                            Session::flash('message', 'You cannot add price card now in percentage');
                            Session::flash('alert-class', 'alert-danger');
                            return redirect()->back();
                        }
                    }
                    if($findallpricecard->type == "per"){
                        if($input['type'] == 'rs'){
                            Session::flash('message', 'You cannot add price card now in rupees');
                            Session::flash('alert-class', 'alert-danger');
                            return redirect()->back();
                        }
                    }
                }
                if($input['winners'] == 0){
                    Session::flash('message', 'Number of winner not equal to zero.');
                    Session::flash('alert-class', 'alert-danger');
                    return redirect()->back();
                }
                if($input['type'] == "rs" ){
                    $check=DB::table('challenges')->where('id',$id)->first();
                    if($input['price'] > $check->win_amount ){
                        Session::flash('message', 'Price amount not greater than wining amount');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                    if($input['price'] < 0){
                        Session::flash('message', 'Price amount not less than 0rs');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                }
                if($input['type'] == "per" ){
                    if($input['price'] > 100){
                        Session::flash('message', 'Price amount percentage not greater than 100%');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                    if($input['price'] < 0){
                        Session::flash('message', 'Price amount percentage not less than 0%');
                        Session::flash('alert-class', 'alert-danger');
                        return redirect()->back();
                    }
                }
                $input['max_position'] = $input['min_position']+$input['winners'];
                $input['total'] = $input['price']*$input['winners'];
                $input['challenge_id'] = $id;
                $input['matchkey'] = $findchallenge[0]->matchkey;
                unset($input['_token']);
                $countamount = $totalpriceamount+$input['total'];
                if($countamount > $findchallenge[0]->win_amount){
                    return redirect()->action('ChallengesController@addmatchpricecard',$addcardid)->withErrors('Your price cards amount is greater than the total wining amount');
                }

                if($input['max_position'] > $findchallenge[0]->maximum_user){
                    return redirect()->action('ChallengesController@addmatchpricecard',$addcardid)->withErrors('You cannot add more winners.');
                }
                DB::table('matchpricecards')->insert($input);
                Session::flash('message', 'Price Card Successfully add');
                Session::flash('alert-class', 'alert-success');
                return redirect()->action('ChallengesController@addmatchpricecard',$addcardid);
            }
        }
        else{
            return redirect()->route('challenges.createchallenge')->withErrors('Invalid match Provided');
        }
        return view('admin.challenges.addmatchpricecard',compact('findallpricecards','addcardid','min_position','findchallenge'));
    }






    public function deletepricecard($id){
        $id = unserialize(base64_decode($id));
        $findallpricecards = DB::table('pricecards')->where('id',$id)->first();
        if(!empty($findallpricecards)){
            DB::table('pricecards')->where('id',$id)->delete();
            Session::flash('message', 'Price Card Successfully deleted');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }else{
            return redirect()->action('ChallengesController@viewchallenges')->withErrors('Invalid match Provided');
        }
    }
    public function deletematchpricecard($id){
        $id = unserialize(base64_decode($id));
        $findallpricecards = DB::table('matchpricecards')->where('id',$id)->first();
        if(!empty($findallpricecards)){
            DB::table('matchpricecards')->where('id',$id)->delete();
            Session::flash('message', 'Price Card Successfully deleted');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }else{
            return redirect()->action('ChallengesController@viewchallenges')->withErrors('Invalid match Provided');
        }
    }
    public function deletemarathonpricecard($id){
        $id = unserialize(base64_decode($id));
        $findallpricecards = DB::table('marathonpricecards')->where('id',$id)->first();
        if(!empty($findallpricecards)){
            DB::table('marathonpricecards')->where('id',$id)->delete();
            Session::flash('message', 'Marathon price Cards Successfully deleted');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }else{
            return redirect()->action('ChallengesController@viewallmarathons')->withErrors('Invalid match Provided');
        }
    }

    public function addmarathonchallenge(Request $request){
        $currentdate = date('Y-m-d h:i:s');
        $findalllistmatches = DB::table('series')->select('series.name as seriesname','series.id as seriesid')->whereDate('end_date','>',$currentdate)->orderBY('end_date','ASC')->get();
        if ($request->isMethod('post')){
                $input = $request->all();
                $findexistchallenge = DB::table('marathon')->where('series',$input['series_id'])->first();
                if(!empty($findexistchallenge)){
                    Session::flash('message', 'Marathon challenge is already present in this series');
                    Session::flash('alert-class', 'alert-danger');
                    return Redirect::back();
                }
                $input['series']=$input['series_id'];
                // $input['maximum_user']='-99';
                unset($input['_token']);
                unset($input['series_id']);
                $marathon_id = DB::table('marathon')->insertGetId($input);
                Session::flash('message', 'Successfully added marathon challenges!');
                Session::flash('alert-class', 'alert-success');
                return Redirect::action('ChallengesController@createmarathonchallenge');
        }
        return view('admin.challenges.addmarathonchallenge',compact('findalllistmatches'));
    }
    public function viewallmarathons(){
        $getlist = DB::table('marathon')->join('series','series.id','=','marathon.series')->select('series.name as seriesname','marathon.*')->get();
        return view('admin.challenges.viewallmarathons',compact('getlist'));
    }
    public function createmarathonchallenge(){
        $allchallenges = array();
        if(request()->has('matchid')){
            $query = DB::table('matchchallenges');
            $matchid=request('matchid');
            if($matchid!=""){
                $query->where('series_id',$matchid)->where('marathon',1);
            }
            $allchallenges = $query->get();
        }

        $currentdate = date('Y-m-d h:i:s');
        $findalllistmatches = DB::table('series')->orderBY('start_date','ASC')->get();
        return view('admin.challenges.createmarathonchallenge',compact('findalllistmatches','findallchallenges','allchallenges'));
    }
    public function addmarathonpricecard($id,Request $request){
        $addcardid = $id;
        $id = unserialize(base64_decode($id));
        $totalpriceamounts = DB::table('marathonpricecards')->where('challenge_id',$id)->select(DB::raw('sum(marathonpricecards.total) as totalpriceamount'))->get();
        $findallpricecards = DB::table('marathonpricecards')->where('challenge_id',$id)->select('marathonpricecards.*')->get();
        $findchallenge = DB::table('marathon')->where('marathon.id',$id)->join('series','series.id','=','marathon.series')->select('series.name as seriesname','marathon.*')->get();
        if(!empty($findchallenge)){
            $min_position=0;
            $totalpriceamount=0;
            if(!empty($findallpricecards)){
                $findminposition = DB::table('marathonpricecards')->where('challenge_id',$id)->orderBY('id','DESC')->select('max_position')->first();
                $min_position = $findminposition->max_position;
                $totalpriceamount = $totalpriceamounts[0]->totalpriceamount;
            }
            if($request->isMethod('post')){
                $input = $request->all();
                $input['max_position'] = $input['min_position']+$input['winners'];
                $input['total'] = $input['price']*$input['winners'];
                $input['challenge_id'] = $id;
                unset($input['_token']);
                $countamount = $totalpriceamount+$input['total'];
                if($countamount > $findchallenge[0]->win_amount){
                    return redirect()->action('ChallengesController@addmarathonpricecard',$addcardid)->withErrors('Your price cards amount is greater than the total wining amount');
                }

                if($input['max_position'] > $findchallenge[0]->maximum_user){
                    return redirect()->action('ChallengesController@addmarathonpricecard',$addcardid)->withErrors('You cannot add more winners.');
                }
                DB::table('marathonpricecards')->insert($input);
                Session::flash('message', 'Price Card Successfully add');
                Session::flash('alert-class', 'alert-success');
                return redirect()->action('ChallengesController@addmarathonpricecard',$addcardid);
            }
        }
        else{
            return redirect()->action('ChallengesController@addmarathonchallenge')->withErrors('Invalid match Provided');
        }
        return view('admin.challenges.addmarathonpricecard',compact('findallpricecards','addcardid','min_position','findchallenge'));
    }

    public function vieweye($id)
    {
        $getid = unserialize(base64_decode($id));
        $data = DB::table('challenges')->where('id',$getid)->first();
        return view('admin.challenges.view_full_detail',compact('data'));
    }

    public function contestcancel($challengeid){
        date_default_timezone_set('Asia/Kolkata');
        $deductcon = '';
        $allcon = array();
        $id = unserialize(base64_decode($challengeid));
        $val2 = DB::table('matchchallenges')->where('id',$id)->where('status','!=','canceled')->first();
        $dasts['status']='canceled';
        DB::table('matchchallenges')->where('id',$val2->id)->update($dasts);
        if(!empty($val2->joinedusers)){
            $leaugestransactions = DB::table('leaugestransactions')->where('matchkey',$val2->matchkey)->where('challengeid',$val2->id)->get();
            foreach($leaugestransactions as $val3){
                $entryfee=$val2->entryfee;
                $findlastow = DB::table('userbalances')->where('user_id',$val3->user_id)->first();
                if(!empty($findlastow)){
                    $dataq['balance'] =  $findlastow->balance+$val3->balance;
                    $dataq['winning'] =  $findlastow->winning+$val3->winning;
                    $dataq['bonus'] =  $findlastow->bonus+$val3->bonus;
                    $dataq['commission'] =  $findlastow->commission+$val3->commission;
                    DB::table('userbalances')->where('id',$findlastow->id)->update($dataq);

                    // entry in refund //
                    $refunddata['userid']=$val3->user_id;
                    $refunddata['amount']=$entryfee;
                    $refunddata['joinid']=$val3->joinid;
                    $refunddata['challengeid']=$val3->challengeid ;
                    $refunddata['reason']='Challenge canceled';
                    $refunddata['matchkey']=$val3->matchkey;
                    DB::table('refunds')->insert($refunddata);
                    // end entry in refund data//
                    //transactions//
                    //totaljoined table start
                    
                    $deductcon = DB::table('totalJoinedStats')->where('matchkey',$val3->matchkey)->where('userid',$val3->user_id)->pluck('totalJoinedContest')->first();
                    if(!empty($deductcon)){
                        $allcon['totalJoinedContest'] = $deductcon - 1;
                        DB::table('totalJoinedStats')->where('matchkey',$val3->matchkey)->where('userid',$val3->user_id)->update($allcon);
                    }
                    //totaljoined table end
                    $registeruserdetails = DB::table('registerusers')->where('id',$val3->user_id)->first();
                    $datatr['transaction_id'] = 'REFUND-'.rand(100,999).time().$val3->user_id;
                    $datatr['type'] = 'Contest Cancelled';
                    $datatr['transaction_by'] = 'SI';
                    $datatr['amount'] = $entryfee;
                    $datatr['paymentstatus'] = 'confirmed';
                    $datatr['challengeid'] = $val3->challengeid;
                    $datatr['bonus_amt'] = $val3->bonus;
                    $datatr['win_amt'] = $val3->winning;
                    $datatr['addfund_amt'] = $val3->balance;
                    $datatr['bal_bonus_amt'] = $dataq['bonus'];
                    $datatr['bal_win_amt'] = $dataq['winning'];
                    $datatr['bal_fund_amt'] = $dataq['balance'];
                    $datatr['bal_comm_amt'] = $val3->commission;
                    $datatr['created_at'] = date('Y-m-d H:i:s');
                    $datatr['userid'] = $val3->user_id;
                    $datatr['total_available_amt'] = $dataq['balance']+$dataq['winning']+$dataq['bonus']+$dataq['commission'];
                    DB::table('transactions')->insert($datatr);
                    //mail//
                    $challengename = "";
                    if($val2->name!=""){
                        $challengename = $val2->name;
                    }else{
                        $challengename = 'Win-'.$val2->win_amount;
                    }

                    //notifications//
                    $datan['title'] = 'Refund Amount of Rs.'.$val2->entryfee.' for challenge cancellation';
                    $datan['userid'] = $val3->user_id;
                    DB::table('notifications')->insert($datan);
                }
            }
        }
        Session::flash('message', 'Contest Successfully Canceled');
        Session::flash('alert-class', 'alert-success');
        return redirect::back()->with('success','Custom Contest Successfully Canceled');
    }
}
