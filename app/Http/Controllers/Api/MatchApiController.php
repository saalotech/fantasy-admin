<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

use App\Http\Controllers\CricketapiController;

use Hash;
use Auth,Validator,Response,DB;
use Carbon\Carbon;

//Resources
use App\Http\Resources\LoginResource;
//end

//Models
use App\Models\State;
use App\Models\RegisterUserTemp;
use App\Models\User;
use App\Models\TempUser;
use App\Models\Bank;
use App\Models\PanCard;
use App\Models\UserBalance;
use App\Models\Transaction;
use App\Models\BonusAmount;
use App\Models\Notification;
use App\Models\InterestEarn;
use App\Models\JoinedLeague;
use App\Models\FinalResult;
use App\Models\MatchChallenge;
use App\Models\JoinTeam;
use App\Models\Withdraw;
//end

class MatchApiController extends Controller
{
    public function addMatchAlerts(Request $request)
    {

         $validator = Validator::make($request->all(), [
            'matchkey' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
       
        $userid = $request->user()->id;

        if (isset($request->fcmToken)) {
            $fcmToken = $request->fcmToken;
        } else {

            $reg_db = $request->user();
            $fcmToken = $reg_db->fcmToken;
        }

        $match_key = $request->matchkey;

        $insert_data = array(

            "user_id" => $userid,

            "match_key" => $match_key,

            "fcmToken" => $fcmToken,

        );

        DB::table('matchalerts')->insert($insert_data);


        return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => 'Alert Added']);

        die;
    }
    public function playerfullinfo(Request $request)
    {

        $geturl = BASE_URL;

        $playerid = $request->playerid;

        $matchkey = $request->matchkey;
        $sport_type = (isset($request->sport_key) ? $request->sport_key : CRICKET);
        $sportType = DB::table('sport_types')->where('sport_key', $sport_type)->first();

        $findseries = ListMatch::where('matchkey', $matchkey)->select('series')->first();

        $findplayerdetails = MatchPlayer::join('players', 'players.id', '=', 'matchplayers.playerid')->join('playerdetails', 'playerdetails.player_key', '=', 'players.player_key')->where('playerdetails.sport_type', $sportType->id)->where('matchplayers.matchkey', $matchkey)->where('matchplayers.playerid', $playerid)->select('playerdetails.fullname as playername', 'matchplayers.credit as playercredit', 'matchplayers.role as playerrole', 'players.points as playerpoints', 'playerdetails.image as playerimage', 'players.player_key as playerkey', 'playerdetails.batting_style', 'playerdetails.bowling_style', 'playerdetails.country', 'playerdetails.id', 'playerdetails.dob')->first();

        $Json = array();

        $findjoinedleauges = JoinTeam::where('jointeam.matchkey', $matchkey)->select('jointeam.players')->get();

        $joinedlength = count($findjoinedleauges);

        $joinplayers = array();

        $joinplayerslist = array();

        if (!empty($findjoinedleauges)) {

            foreach ($findjoinedleauges as $joinleauges) {

                $joinplayers[] = $joinleauges->players;
            }
        }

        if (!empty($joinplayers)) {

            foreach ($joinplayers as $jp => $jpkey) {

                $joinplayerslist[] = explode(',', $jpkey);
            }
        }

        if (!empty($findplayerdetails)) {

            $totalpoints = 0;

            $Json['id'] = $findplayerdetails->id;

            $Json['playername'] = $findplayerdetails->playername;

            // $Json['totalpoints'] = "354";

            $Json['playerkey'] = $findplayerdetails->playerkey;

            $Json['playercredit'] = $findplayerdetails->playercredit;

            if ($findplayerdetails->playerimage == "") {

                $Json['playerimage'] = PLAYERS_DIRECTORY_URL . 'images/defaultimage.png';
            } else {

                $Json['playerimage'] =  PLAYERS_DIRECTORY_URL . $findplayerdetails->playerimage;
            }

            $Json['playerpoints'] =  $findplayerdetails->playerpoints ? $findplayerdetails->playerpoints : 0;

            $Json['battingstyle'] = $findplayerdetails->batting_style;

            $Json['bowlingstyle'] = $findplayerdetails->bowling_style;

            $Json['country'] = is_null($findplayerdetails->country) ? "" : $findplayerdetails->country;

            // echo $findplayerdetails->dob;die;

            if ($findplayerdetails->dob != '0000-00-00') {

                $Json['dob'] = ($findplayerdetails->dob == '1970-01-01') ? "" : $findplayerdetails->dob;
            } else {

                $Json['dob'] = "";
            }



            if ($findplayerdetails->playerrole == 'allrounder') {

                $Json['playerrole'] = 'All Rounder';
            } else if ($findplayerdetails->playerrole == 'keeper') {

                $Json['playerrole'] = 'Wicket Keeper';
            } else {

                $Json['playerrole'] = ucwords($findplayerdetails->playerrole);
            }

            $getteam = "";

            $findallteams = Player::where('player_key', $findplayerdetails->playerkey)->where('players.sport_type', $sportType->id)->join('teams', 'teams.id', '=', 'players.team')->select('teams.team')->get();

            if (!empty($findallteams)) {

                foreach ($findallteams as $teams) {

                    $getteam .= $teams->team . ', ';
                }
            }

            $Json['teams'] =  rtrim($getteam, ', ');

            $cnt = 0;

            if (!empty($joinplayerslist)) {

                foreach ($joinplayerslist as $jn) {

                    if (in_array($playerid, $jn)) {

                        $cnt++;
                    }
                }

                $Json['per'] = (float) number_format((float)$this->total_winning((($cnt * 100) / $joinedlength)), 2, '.', '');
            } else {

                $Json['per'] = 0;
            }



            $findallmatches = ListMatch::join('matchplayers', 'matchplayers.matchkey', '=', 'listmatches.matchkey')->join('players', 'players.id', '=', 'matchplayers.playerid')->leftjoin('result_points', 'result_points.matchkey', '=', 'listmatches.matchkey')->where('result_points.playerid', $playerid)->where('listmatches.series', $findseries->series)->select('listmatches.title', 'listmatches.matchkey', 'listmatches.start_date', 'listmatches.short_name', 'result_points.total as totalpoints', 'result_points.id as rid', 'players.player_name as playername', 'players.id as player_id', 'result_points.*')->groupBy('listmatches.matchkey')->orderBy('start_date', 'DESC')->get();

            // $findallmatches = DB::table('resultmatches')->join('listmatches','listmatches.matchkey','=','resultmatches.match_key')->where('resultmatches.player_id',$playerid)->where('listmatches.series',$findseries->series)->select('resultmatches.*','listmatches.start_date','listmatches.title','listmatches.short_name')->orderBy('listmatches.start_date','DESC')->get();

            if (!empty($findallmatches)) {

                $i = 0;

                foreach ($findallmatches as $player) {

                    $Json['matches'][$i]['playername'] = $findplayerdetails->playername;

                    $Json['matches'][$i]['matchname'] = $player->title;

                    $Json['matches'][$i]['short_name'] = $player->short_name;

                    $Json['matches'][$i]['total_points'] =   $player->totalpoints;

                    $totalpoints += $player->totalpoints;

                    $finduselectthisplayer = JoinTeam::where('matchkey', $player->matchkey)->select('players')->get();

                    $countlenght = count($finduselectthisplayer);

                    $allplayers = array();
                    $countplayer = 0;

                    if (!empty($finduselectthisplayer)) {

                        foreach ($finduselectthisplayer as $pp) {

                            $fplayers = array();

                            $fplayers = explode(',', $pp->players);

                            foreach ($fplayers as $fpl) {

                                $allplayers[] = $fpl;
                            }
                        }
                    }

                    if (!empty($allplayers)) {

                        foreach ($allplayers as $pl) {

                            if ($pl == $player->playerid) {

                                $countplayer++;
                            }
                        }
                    }

                    if ($countplayer > 0) {

                        $countper = round(($countplayer / $countlenght) * 100, 2);
                    } else {

                        $countper = 0;
                    }

                    $Json['matches'][$i]['selectper'] = $countper . '%';

                    $Json['matches'][$i]['matchdate'] = date('d M, Y', strtotime($player->start_date));

                    $i++;
                }
            }

            $Json['total_points'] = (string)$totalpoints;
            $Json['playerpoints'] = (int)$totalpoints;
        }

        // echo json_encode(array($Json));

        return Response::json(["status" => STATUS_SUCCESS, "result" => $Json]);

        die;
    }
}
