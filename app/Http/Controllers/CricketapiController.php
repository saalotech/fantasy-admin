<?php

namespace App\Http\Controllers;

use DB;
use Session;
use bcrypt;
use Config;
use Redirect;
use Hash;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use DateTime;
use App\Http\Controllers\MatchesController;

class CricketapiController extends Controller
{
    public function accessrules()
    {
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Credentials: true");
        header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
        header('Access-Control-Max-Age: 1000');
        header('Access-Control-Allow-Headers: Authorization');
        header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token');
    }
    public static function getaccesstoken()
    {


        date_default_timezone_set("Asia/Kolkata");
        // $fields = array(
        //   'access_key' => '17632431a1a85c52f457ff6407e1704e',
        // 'secret_key' => '8b9507bdf5163876d61244cda9bc91cd',
        //'app_id' => 'myexpert11',
        //'device_id' => '153772171320447'
        //);

        $fields = array(
            'access_key' => 'a3b40b4deb7b1f7554d460d98a1082c2',
            'secret_key' => 'f10aa074c699e38059dca163193257c3',
            'app_id' => 'Sprt',
            'device_id' => 'developer'
        );
        $url = 'https://rest.cricketapi.com/rest/v2/auth/';
        $fields_string = "";
        $todate = Carbon::now();
        $findtoken = DB::table('apitoken')->whereDate('date', '=', date('Y-m-d', strtotime($todate)))->first();
        if (!empty($findtoken)) {
            $match_fields = array(
                'access_token' => $findtoken->token,
            );
        } else {

            foreach ($fields as $key => $value) {
                $fields_string .= $key . '=' . $value . '&';
            }
            $fields_string = rtrim($fields_string, '&');
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);
            $result_arrs = json_decode($result, true);
            /////// NEW CODE Update
            if (empty($result_arrs)) {
                $url = 'https://rest.cricketapi.com/rest/v4/auth/';
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $result = curl_exec($ch);
                $result_arrs = json_decode($result, true);
            }
            $access_token = $result_arrs['auth']['access_token'];
            $match_fields = array(
                'access_token' => $access_token,
            );
            $matchtoken['token'] = $access_token;
            DB::table('apitoken')->where('id', 1)->update($matchtoken);
        }

        return $match_fields;
        die;
    }
    public static function recentmatches()
    {

        $date = new DateTime();
        $date->modify('+ 1 month');
        $nxtmonth = $date->format("Y-m");
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $rmatch_url = "https://rest.cricketapi.com/rest/v2/schedule/?access_token=$access_token";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Execute Match request
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        $rmatch_arrs = gzinflate(substr($rmatch_result, 10));
        $rmatch_arrs = json_decode($rmatch_arrs, true);
        $matcharray = $rmatch_arrs['data']['months'][0]['days'];
        $rmatch_url = "https://rest.cricketapi.com/rest/v2/schedule/?access_token=$access_token&date=" . $nxtmonth;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        $rmatch_arrs = gzinflate(substr($rmatch_result, 10));
        $rmatch_arrs = json_decode($rmatch_arrs, true);
        array_push($matcharray, $rmatch_arrs['data']['months'][0]['days']);
        return $matcharray;
    }
    public static function responseget()
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $rmatch_url = "https://rest.cricketapi.com/rest/v2/schedule/?access_token=$access_token";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Execute Match request
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        $rmatch_arrs = gzinflate(substr($rmatch_result, 10));
        $rmatch_arrs = json_decode($rmatch_arrs, true);
        // echo "<pre>";
        // print_r($rmatch_arrs);die;
        return $rmatch_arrs['data']['cards'];
    }
    public static function getscedulematches()
    {
        $date = new DateTime();
        //$date->modify('+ 1 month');
        //$date->modify("+1 days");
        $date->modify("+10 hours");
        $nxtmonth = $date->format("Y-m");
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        // $rmatch_url="https://rest.cricketapi.com/rest/v2/schedule/?access_token=$access_token";
        $rmatch_url = "https://rest.cricketapi.com/rest/v2/schedule/?access_token=$access_token";
        // dd($rmatch_url);
        // $rmatch_url="http://rest.cricketapi.com/rest/v4/board/c.board.vanuatu_cricket_association.36c70/schedule/?access_token=$access_token";
        // $rmatch_url="https://rest.cricketapi.com/rest/v4/season/c.season.hwc.56651/schedule/?access_token=$access_token";
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $rmatch_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $rmatch_result = curl_exec($curl);

        curl_close($curl);
        // echo $rmatch_result;

        $rmatch_arrs = json_decode($rmatch_result, true);
        // echo "<pre>"; print_r($rmatch_arrs); die;
        $matcharray = $rmatch_arrs['data']['months'][0]['days'];
        // return $rmatch_arrs;
        // next month //
        $rmatch_url = "https://rest.cricketapi.com/rest/v2/schedule/?access_token=$access_token&date=" . $nxtmonth;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        $rmatch_arrs = json_decode($rmatch_result, true);
        array_push($matcharray, $rmatch_arrs['data']['months'][0]['days']);

        return $matcharray;
    }
    public static function getseasonmatches()
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];

        $rmatch_url = "https://rest.cricketapi.com/rest/v2/season/icc_wc_warmup_2019/?access_token=$access_token";
        // $rmatch_url="https://rest.cricketapi.com/rest/v2/schedule/?access_token=$access_token";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, "gzip");
        // Execute Match request
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        // $rmatch_arrs = gz
        $rmatch_arrs = json_decode($rmatch_result, true);
        return $rmatch_arrs;
    }
    public static function getmatchdetails($match_key)
    {
        $match_fields = CricketapiController::getaccesstoken();
        $match_url = 'https://rest.cricketapi.com/rest/v2/match/' . $match_key . '/?' . http_build_query($match_fields) . '&card_type=full_card';
        //      $match_url = 'https://rest.cricketapi.com/rest/v4/match/'.$match_key .'/?' . http_build_query($match_fields).'&card_type=metric_101';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $match_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, "gzip");
        // Execute Match request
        $match_result = curl_exec($ch);
        $match_arrs = json_decode($match_result, true);
        /// NEW CODE for second url
        if (isset($match_arrs['status_msg'])) {
            if ($match_arrs['status_msg'] == 'UrlNotFound') {
                // $match_url = 'https://rest.cricketapi.com/rest/v2/match/'.$match_key .'/?' . http_build_query($match_fields).'&card_type=full_card';
                $match_url = 'https://rest.cricketapi.com/rest/v4/match/' . $match_key . '/?' . http_build_query($match_fields) . '&card_type=metric_101';

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $match_url);
                curl_setopt($ch, CURLOPT_POST, false);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_ENCODING, "gzip");
                // Execute Match request
                $match_result = curl_exec($ch);
                $match_arrs = json_decode($match_result, true);
            }
        }
        //echo"<pre>"; print_r($match_result); die;
        // $match_arrs = gzinflate(substr($match_result, 10));

        return $match_arrs;
        curl_close($ch);
    }
    public static function forfull_data($match_key)
    {
        $match_fields = CricketapiController::getaccesstoken();
        $match_url = 'https://rest.cricketapi.com/rest/v2/match/' . $match_key . '/?' . http_build_query($match_fields) . '&card_type=full_card';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $match_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Execute Match request
        $match_result = curl_exec($ch);
        // $match_arrs = gzinflate(substr($match_result, 10));
        $match_arrs = json_decode($match_result, true);
        if (!empty($match_arrs)) {
            if (isset($match_arrs['data']['card']['players'])) {
                return $match_arrs['data']['card']['players'];
            }
        }
    }
    public static function getplayerinfo($playerkey)
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $match_url = 'https://rest.cricketapi.com/rest/v2/player/' . $playerkey . '/league/icc/stats/?access_token=' . $access_token;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $match_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute Match request
        $match_result = curl_exec($ch);
        // $match_arrs = gzinflate(substr($match_result, 10));
        $match_arrs = json_decode($match_result, true);
        return $match_arrs['data']['player'];
    }
    public static function recentseasons()
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $match_url = 'https://rest.cricketapi.com/rest/v2/recent_seasons/?access_token=' . $access_token;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $match_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute Match request
        $match_result = curl_exec($ch);
        // $match_arrs = gzinflate(substr($match_result, 10));
        $match_arrs = json_decode($match_result, true);
        return $match_arrs;
    }
    public static function seasonmatches($sesaonkey)
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $match_url = 'https://rest.cricketapi.com/rest/v2/season/' . $sesaonkey . '/?access_token=' . $access_token;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $match_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute Match request
        $match_result = curl_exec($ch);
        // $match_arrs = gzinflate(substr($match_result, 10));
        $match_arrs = json_decode($match_result, true);
        return $match_arrs;
    }


    public static function localaccesstoken()
    {
        //  $fields = array(
        //     'access_key' => '17632431a1a85c52f457ff6407e1704e',
        //    'secret_key' => '8b9507bdf5163876d61244cda9bc91cd',
        //  'app_id' => 'myexpert11',
        //'device_id' => '153772171320447'
        //);

        $fields = array(
            'access_key' => '82634c7a32c1016ec9fb490d3d12bd61',
            'secret_key' => '2cd1a116a37ba436f55bee9b9d391e0c',
            'app_id' => 'si',
            'device_id' => '1306452190931587073'
        );
        ///// NEW CoDE  Change api url
        //      $url = 'http://beta-rest.cricketapi.com/rest/v4/auth/';
        $url = 'https://rest.cricketapi.com/rest/v4/auth/';
        $fields_string = "";
        $d = DB::table('apilocaltoken')->first();
        $todate = date('Y-m-d h:i:s');
        $findtoken =  DB::table('apilocaltoken')->whereDate('date', '=', date('Y-m-d', strtotime($todate)))->first();
        if (!empty($findtoken->token)) {
            $match_fields = array(
                'access_token' => $findtoken->token,
            );
        } else {
            foreach ($fields as $key => $value) {
                $fields_string .= $key . '=' . $value . '&';
            }
            $fields_string = rtrim($fields_string, '&');
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);
            $result_arrs = json_decode($result, true);
            $access_token = $result_arrs['auth']['access_token'];
            $match_fields = array(
                'access_token' => $access_token,
            );
            $matchtoken['token'] = $access_token;
            DB::table('apilocaltoken')->where('id', 1)->update($matchtoken);
        }

        return $match_fields;
        die;
    }
    public static function coverageApi()
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $rmatch_url = "https://rest.cricketapi.com/rest/v4/coverage/?access_token=$access_token";
        // echo $rmatch_url;die;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Execute Match request
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        // $rmatch_arrs = gzinflate(substr($rmatch_result,10));
        $rmatch_arrs = json_decode($rmatch_result, true);
        if (!empty($rmatch_arrs['data']['boards'])) {
            foreach ($rmatch_arrs['data']['boards'] as $bkey) {
                $coveragedata = DB::table('cricket_board')->where('board_key', $bkey['key'])->where('name', $bkey['name'])->first();
                if (empty($coveragedata)) {
                    $data['board_key'] = $bkey['key'];
                    $data['name'] = $bkey['name'];
                    DB::table('cricket_board')->insert($data);
                }
            }
        }
        return true;
    }
    public static function GetLocalScheduleMatch($board_key)
    {
        $matchh = CricketapiController::coverageApi();
        $date = new DateTime();
        $date->modify('+0 month');
        $nxtmonth = $date->format("Y-m");
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $rmatch_url = "https://rest.cricketapi.com/rest/v4/board/$board_key/schedule/?access_token=$access_token&month=" . $nxtmonth;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        // $rmatch_arrs = gzinflate(substr($rmatch_result,10));

        $rmatch_arrs = json_decode($rmatch_result, true);
        return $rmatch_arrs;
    }
    public static function GetLocalRecentMatch($season_key)
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $rmatch_url = "http://rest.cricketapi.com/rest/v4/season/$season_key/recent_matches/?access_token=$access_token";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        // $rmatch_arrs = gzinflate(substr($rmatch_result,10));
        $rmatch_arrs = json_decode($rmatch_result, true);
        return $rmatch_arrs;
    }
    public static function GetLocalMatchdetails($match_key)
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $rmatch_url = "http://rest.cricketapi.com/rest/v4/match/$match_key/?access_token=$access_token&card_type=metric_101";
        // dd($rmatch_url);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        // dd($rmatch_result);
        // echo"<pre>"; print_r($rmatch_result); die;
        // $rmatch_arrs = gzinflate(substr($rmatch_result,10));
        $rmatch_arrs = json_decode($rmatch_result, true);
        return $rmatch_arrs;
    }

    public static function GetLocalRecentSchedule($season_key)
    {
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        // $rmatch_url="http://rest.cricketapi.com/rest/v4/season/$season_key/recent_matches/?access_token=$access_token";
        $rmatch_url = "http://rest.cricketapi.com/rest/v4/season/$season_key/schedule/?access_token=$access_token";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        // $rmatch_arrs = gzinflate(substr($rmatch_result,10));
        $rmatch_arrs = json_decode($rmatch_result, true);
        return $rmatch_arrs;
    }

    public static function seasonmatchimport(Request $request)
    {
        $masterpassword = $request->master;
        if ($masterpassword != '') {
            $authuser = DB::table('users')->where('masterpassword', $masterpassword)->first();
            if (!empty($authuser)) {
                $season = $request->season;
                $match_fields = CricketapiController::getaccesstoken();
                $access_token = $match_fields['access_token'];
                //$rmatch_url="https://rest.cricketapi.com/rest/v4/season/c.season.hmc.56651/schedule/?access_token=$access_token";
                $rmatch_url = "https://rest.cricketapi.com/rest/v4/season/$season/schedule/?access_token=$access_token";
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $rmatch_url);
                curl_setopt($ch, CURLOPT_POST, false);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $rmatch_result = curl_exec($ch);
                curl_close($ch);
                // $rmatch_arrs = gzinflate(substr($rmatch_result,10));
                $rmatch_arrs = json_decode($rmatch_result, true);
                //echo "<pre>"; print_r($rmatch_arrs); die;
                //$matcharray = $rmatch_arrs['data']['months'][0]['days'];
                MatchesController::thisseasonmatchimport($rmatch_arrs);
                Session::flash('message', 'Match Imported Successfully');
                Session::flash('alert-class', 'alert-success');
                return redirect()->action('MatchesController@matchmapping');
            } else {
                Session::flash('message', 'Master password is incorrect!');
                Session::flash('alert-class', 'alert-danger');
                return redirect()->back();
            }
        } else {
            Session::flash('message', 'Please enter Master password!');
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }



    // for football
    public static function getscedulematchesforfootball()
    {
        $date = new DateTime();
        $date->modify('+ 1 month');
        $nxtmonth = $date->format("Y-m");
        $match_fields = CricketapiController::getaccesstoken();
        $access_token = $match_fields['access_token'];
        $rmatch_url = "https://api.footballapi.com/v1/recent_tournaments/?access_token=$access_token";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $rmatch_url);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $rmatch_result = curl_exec($ch);
        curl_close($ch);
        //$rmatch_arrs = gzinflate(substr($rmatch_result,10));
        //$rmatch_arrs = json_decode($rmatch_arrs, true);
        // echo "<pre>"; print_r($rmatch_result); die;
        //$matcharray = $rmatch_arrs['data']['months'][0]['days'];
        $rmatch_arrs = json_decode($rmatch_result, true);
        return $rmatch_arrs;

        //return $matcharray;
    }
}
