<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class ApiCricketController extends Controller
{ 
    
    public static function getMatches() {
        $token = config('apikeys.entityToken');
        $url = config('global.CRICKET_API_URL')."v2/matches/?token=".$token."&status=1&per_page=50&=&paged=1";
        $array_encode = false;
        $method = 'GET';
        $result  = new ApiCricketController;
        $result = $result->ApiRequestFunction($url, $method, $array_encode);
        if($result->status=="ok") {
            $response = $result->response;
            $data = $response->items;
            return $data;
        }else{
            return 'Error';
        
        }
        
    }
    public function ApiRequestFunction($url, $method, $array_encode = false)
    {
        $client = new Client();
        $options_data = [
                'headers' => [
                     'Cache-Control'=> 'no-cache'
                ],
        ];
     
        try {
            $resp_coverage = $client->request($method, $url, $options_data);
            $data = json_decode($resp_coverage->getBody()->getContents(),$array_encode);
        } catch (RequestException $e) {
               if ($e->getResponse()->getStatusCode() == '400') {
                    $data =  $e->getResponse()->getBody()->getContents();
                    return $data;
                }
            
        } catch (\Exception $e) {
            return $e; 
        }


        return $data;
    }

    
    public static function get_match_squad($match_id, $comp_id) {
        $token = config('apikeys.entityToken');
        $url = config('global.CRICKET_API_URL')."v2/competitions/".$comp_id."/squads/".$match_id."?token=".$token."&status=1&per_page=50&=&paged=1";
        $array_encode = false;
        $method = 'GET';
        $result  = new ApiCricketController;
        $result = $result->ApiRequestFunction($url, $method, $array_encode);
        if($result->status=="ok") {
            $response = $result->response;
            $data = $response->squads;
            return $data;
        }else{
            return 'Error';
        
        }
     }

    public static function get_match_playing_players($api_unique_id) {
        $token = config('apikeys.entityToken');
        $url = config('global.CRICKET_API_URL')."/v2/matches/".$api_unique_id."/squads?token=".$token."";
        $array_encode = false;
        $method = 'GET';
        $result  = new ApiCricketController;
        $data = $result->ApiRequestFunction($url, $method, $array_encode);
        
        return $data;


        // $result = json_decode($response);
        // if($result->status=="ok") {
        //     $response = $result->response;
        //     $teama_players = $response->teama->squads;
        //     $teamb_players = $response->teamb->squads;
        //     $players = array_merge($teama_players, $teamb_players);
        //     $playing_players = array();
        //     foreach ($players as $player) {
        //       if($player->playing11=="true") {
        //         $playing_players[] = $player->player_id; 
        //       }
        //     }
        //     return $playing_players;
        // }
        
    }

    public static function get_match_details($api_unique_id) {

     $token = config('apikeys.entityToken');
     $url = config('global.CRICKET_API_URL')."v2/matches/".$api_unique_id."/scorecard?token=".$token."";
     $array_encode = false;
     $method = 'GET';
     $data  = ApiCricketController::ApiRequestFunction($url, $method, $array_encode);
     return $data;
          
        $result = json_decode($data);
        if($result->result=='ok') {
          $data = $result->response;
          return $data;
        }
    } 
        // public static function genrateToken() {
    //   return 'c3661fc43df134b2f7adabc08f8fd802';
    //   exit;
    //     $ch = curl_init();

    //     curl_setopt($ch, CURLOPT_URL, CRICKET_API_URL."v2/auth");
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, "access_key=".CRICKET_ACCESS_KEY."&secret_key=".CRICKET_SECRET_KEY."");
    //     curl_setopt($ch, CURLOPT_POST, 1);

    //     $headers = array();
    //     $headers[] = "Content-Type: application/x-www-form-urlencoded";
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    //     $result = curl_exec($ch);
    //     if (curl_errno($ch)) {
    //         echo 'Error:' . curl_error($ch);
    //     }
    //     curl_close ($ch);
    //     $result = json_decode($result);
    //     if($result->status=='ok') {
    //         $response = $result->response;
    //         $token = $response->token;
    //         return $token;
    //     }
    // }

}
