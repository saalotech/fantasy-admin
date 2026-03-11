<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB,Storage;
use Session;
use Redirect;

class PlayersController extends Controller
{
    public function viewplayers()
    {
        $findallteams = Db::table('teams')->select('id', 'team')->orderBy('id', 'desc')->get();
        $query = DB::table('playerdetails')
        ->join('players', 'players.player_key', '=', 'playerdetails.player_key')
        ->join('teams', 'teams.id', '=', 'players.team');
        if (request()->has('playername')) {
            $name = request('playername');
            if ($name != "") {
                $query->where('playerdetails.fullname', 'LIKE', '%' . $name . '%');
            }
        }

        if (request()->has('team')) {
            $team = request('team');
            if ($team != "") {
                $query->where('players.team', '=', $team);
            }
        }
        if (request()->has('role')) {
            $role = request('role');
            if ($role != "") {
                $query->where('players.role', '=', $role);
            }
        }


        $allplayers = $query->select('teams.team as teamname', 'playerdetails.*',
            'playerdetails.player_key as player_key',
            'players.id as id',
            'players.role', 'players.credit')
            ->orderBy('teams.id', 'desc')
            /*
             * error
             */
            //->groupBy('playerdetails.player_key')
            //->groupBy('playerdetails.player_key')
              ->limit(30)
            ->get();

        //return $allplayers;

        return view('admin.players.viewplayers', compact('allplayers', 'findallteams'));
    }

    public function viewplayer()
    {
        $i=0;
        $findallteams = Db::table('teams')->select('id', 'team')->orderBy('team')->get();
        $query = DB::table('playerdetails')->join('players', 'players.player_key', '=', 'playerdetails.player_key')->join('teams', 'teams.id', '=', 'players.team');
        if (request()->has('playername')) {
            $name = request('playername');
            if ($name != "") {
                $i=1;
                $query->where('playerdetails.fullname', 'LIKE', '%' . $name . '%');
            }
        }
        if (request()->has('team')) {
            $team = request('team');
            if ($team != "") {
                $i=1;
                $query->where('players.team', '=', $team);
            }
        }
        if (request()->has('role')) {
            $role = request('role');
            if ($role != "") {
                $i=1;
                $query->where('players.role', '=', $role);
            }
        }
       $query->select('teams.team as teamname', 'playerdetails.*', 'playerdetails.player_key as player_key', 'players.id as id', 'players.role', 'players.credit');
      //  ->orderBy('fullname', 'ASC')
      if($i==0){
        $query->limit(30);
        $query->orderBy('teams.id', 'desc');
      }else{
         $query->orderBy('fullname', 'ASC');
      }

          $allplayers = $query->get();
        //print_r($allplayers); exit;

        $i = 1;
        $JsonFinal = array();
        if (!empty($allplayers)) {
            foreach ($allplayers as $player) {
                $edit = route('players.editplayer',['id'=>base64_encode(serialize($player->id))]);
                $a = url('images/im.png');
               // $b = asset('uploads/players/' . $player->image);
               $edtimg = route('players.editplayer',['id'=>base64_encode(serialize($player->id))]);
                if ($player->image != "") {
                    $storage = Storage::disk('s3');
                    $b = $storage->url($player->image);
                    $img = '<img src="' . $b . '" style="width:100px;height:100px;">';
                } else {
                    $img = '<img src="' . $a . '" style="width:100px;height:100px;">';
                }
                $pid = $player->id;
                $prole = $player->role;
                $cssdd = '<span id="credittd' . $player->id . '">' . $player->credit . '</span>';
                $pcredit = $player->credit;
                $updateplayer = "updateplayer('$pid','$prole','$pcredit')";
                $sp = "saveplayer('$pid')";
                $data = array(
                    $i,
                    $player->fullname,
                    $player->player_key,
                    $player->role,
                    $img,
                    $cssdd,
                    '<a href="' . $edit . '" class="btn btn-primary" style="height: 30px; width:60px; padding: 3px;">Edit</a>
                    <a onclick="' . $updateplayer . '" class="btn btn-info" id="updateplayer' . $pid . '" style="cursor:pointer; height: 30px; width:101px; padding: 3px; color: white;"> Update credit</a>
                    <a onclick="' . $sp . '" class="btn btn-info" id="saveplayer' . $pid . '" style="display:none;cursor:pointer height: 30px; width:101px; padding: 3px; color: white;"> Save credit</a>
                    <br>
                    <a href="' . $edtimg . '" class="btn btn-danger" style="cursor:pointer; height: 30px; width:101px; padding: 3px; color: white;margin:11%">Delete Image</a>',
                );
                $i++;
                $JsonFinal[] = $data;
            }
        }

        $jsonFinal1 = json_encode(array('data' => $JsonFinal));
        echo $jsonFinal1;
        die;
    }

    public function saveplayerroles(Request $request)
    {
        if ($request->isMethod('post')) {
            $input = $request->all();
            $data['credit'] = $input['credit'];
            $findplayerkey = DB::table('players')->where('id', $input['id'])->select('player_key')->first();
            $playerkey = $findplayerkey->player_key;
            $findplayers = DB::table('players')->where('player_key', $playerkey)->get();
            if (!empty($findplayers)) {
                foreach ($findplayers as $pl) {
                    DB::table('players');
                    DB::table('players')->where('id', $pl->id)->update($data);
                }
            }
            echo 1;
            die;
        }
    }

    public function editplayer($id, Request $request)
    {
        $id = unserialize(base64_decode($id));
        $playerskeyget = DB::table('players')->where('id', $id)->select('player_key')->first();
        $player = DB::table('playerdetails')->join('players', 'players.player_key', '=', 'playerdetails.player_key')->join('teams', 'teams.id', '=', 'players.team')->select('teams.team as teamname', 'players.player_key as player_key', 'playerdetails.*', 'players.credit', 'players.role', 'players.id as pid')->where('playerdetails.player_key', $playerskeyget->player_key)->first();
        if (!empty($player)) {
            if ($request->isMethod('post')) {
                $input = $request->all();
                unset($input['_token']);
                $playerdetail['fullname'] = $input['player_name'];
                $playerdetail['country'] = $input['country'];
                $playerdetail['bowling_style'] = $input['bowling_style'];
                $playerdetail['batting_style'] = $input['batting_style'];
                $playerdetail['dob'] = date('Y-m-d', strtotime($input['dob']));
                if ($request->file('image')) {
                          $path = $request->file('image')->store('players', 's3');
                          $path = $request->file('image')->store('players', 'public');
                          Storage::disk('s3')->setVisibility($path, 'public');
                          $res['image'] = $path;
                    // $image = $request->file('image');
                    // $res['image'] = time() . '.' . $image->getClientOriginalExtension();
                    // $destinationPath = public_path('uploads/players');
                    // $image->move($destinationPath, $res['image']);
                    // delete old image
                    $oldimage = DB::table('playerdetails')->where('player_key', $playerskeyget->player_key)->first();
                    $filename = $oldimage->image;
                    $storage = Storage::disk('s3');
                   // $filenamep = $storage->url($filename);
                    @unlink($filenamep);
                    $playerdetail['image'] = $playerd['image'] = $res['image'];
                }
                DB::table('playerdetails')->where('player_key', $playerskeyget->player_key)->update($playerdetail);
                /* to update credits and roles */
                $playerd['credit'] = $input['credit'];
                $playerd['role'] = $input['role'];
                $playerd['player_name'] = $input['player_name'];
                $findallplay = DB::table('players')->where('player_key', $playerskeyget->player_key)->get();
                if (!empty($findallplay)) {
                    foreach ($findallplay as $fplay) {
                        DB::table('players');
                        DB::table('players')->where('id', $fplay->id)->update($playerd);
                    }
                }
                Session::flash('message', 'Player updated!');
                Session::flash('alert-class', 'alert-success');
                return Redirect::back();
            }
            return view('admin.players.editplayer', compact('player'));
        } else {
            return redirect()->action('PlayersController@viewplayers')->withErrors('Invalid Id Provided');
        }
    }
    public function editimage($id, Request $request){
        $id = unserialize(base64_decode($id));
        $playerskeyget = DB::table('players')->where('id', $id)->select('player_key')->first();
        if (!empty($playerskeyget)) {
            $playerdetail['image'] = '';
            DB::table('playerdetails')->where('player_key', $playerskeyget->player_key)->update($playerdetail);
            Session::flash('message', 'Player  Image updated!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }
        
    }

    public function addplayermanually(Request $request)
    {
        if ($request->isMethod('post')) {
            $input = $request->all();
            $matchkikey = $input['matchkey'];
            $findplayerexist = DB::table('players')->where('player_key', $input['player_key'])->where('team', $input['team'])->first();
            $data['player_name'] = $input['player_name'];
            $data['player_key'] = $input['player_key'];
            $data['role'] = $input['role'];
            if (empty($findplayerexist)) {
                $data['team'] = $input['team'];
                $playerid = DB::table('players')->insertGetId($data);
                $credit = 6;
            } else {
                $playerid = $findplayerexist->id;
                $credit = $findplayerexist->credit;
            }
            /* insert in player details */
            $findplayerdetails = DB::table('playerdetails')->where('player_key', $input['player_key'])->first();
            if (empty($findplayerdetails)) {
                $fdata['fullname'] = $input['player_name'];
                $fdata['player_key'] = $input['player_key'];
                DB::table('playerdetails')->insert($fdata);
            }
            // insert players for a match//
            $findplayer1entry = DB::table('matchplayers')->where('matchkey', $matchkikey)->where('playerid', $playerid)->first();
            if (empty($findplayer1entry)) {
                $matchplayerdata['matchkey'] = $matchkikey;
                $matchplayerdata['playerid'] = $playerid;
                $matchplayerdata['role'] = $data['role'];
                $matchplayerdata['name'] = $data['player_name'];
                $matchplayerdata['credit'] = $credit;
                DB::table('matchplayers')->insert($matchplayerdata);
            }
            Session::flash('message', 'Successfully added the player!');
            Session::flash('alert-class', 'alert-success');
            return Redirect::back();
        }
    }
}
