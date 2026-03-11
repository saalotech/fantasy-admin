<?php 
    
	use GuzzleHttp\Client;
	use GuzzleHttp\Exception\RequestException;
    use App\Models\Websetting;
    use Carbon\Carbon;
    use App\Models\Team;

	function sendTextSmsNew($txtmsg,$mobile){
		$txtmsg=urlencode($txtmsg);
		$url = "http://api.msg91.com/api/sendhttp.php?sender=RYLELV&route=4&mobiles=".$mobile."&authkey=341624AkyiYxqew5f5f3a69P1&DLT_TE_ID=1207161606274541179&country=91&message=".$txtmsg."";
		$checkStatus = GuzzleApiRequest($url,'','','','GET','');

		return $checkStatus;

	}
	function GuzzleApiRequest($url,$token,$id,$data,$method,$array_encode = false){
        $client = new Client(); // GuzzleHttp\Client;
        $body = [];
        if(!empty($data))
            $options_data = [
                'headers' => [
                    'Content-Type' =>'application/json',
                    'Authorization' => 'Bearer '.$token 
                ],
                'body' => json_encode($data),
            ];
        else
            $options_data = [
                'headers' => [
                    'Content-Type' =>'application/json',
                ],
            ];  

        if(!empty($id))
            $request_end_point = $url.'/'.$id;
        else
            $request_end_point = $url;
        // dd($request_end_point);
        
        
        try {
            $resp_coverage = $client->request($method, $request_end_point, $options_data);
            $data = json_decode($resp_coverage->getBody()->getContents(),$array_encode);
            $data = $data->result;
        } catch (RequestException $e) {
               if ($e->getResponse()->getStatusCode() == '400') {
                    $data =  json_decode($e->getResponse()->getBody()->getContents());
                }
            // You can check for whatever error status code you need 
            
        } catch (\Exception $e) {

            // There was another exception.

        }
        // dd( $data);
        return $data;
    }
    function getWebSettings()
    {
        return Websetting::where('id',1)->first();
    }
    function getTeamName($id)
    {
       return Team::select('team','short_name')->where('id',$id)->first();
    }
    function getMatchStatus($match){
        // $match = DB::table('listmatches')->where('matchkey',$match)->first();
        date_default_timezone_set("Asia/Kolkata");
        $locktime = Carbon::now()->addMinutes(0);
        $match_status_key = 0;
        $match_status = "match_status";
        if ($match->start_date >= $locktime) {
            $match_status_key = config('global.MATCH_UPCOMING_KEY');
            $match_status = "upcoming";
          } elseif ($match->start_date < $locktime && $match->launch_status == config('global.LAUNCHED') && ($match->final_status == config('global.PENDING') || $match->final_status == config('global.IS_REVIEWED'))) {
            $match_status_key = config('global.MATCH_LIVE_KEY');
            $match_status = config('global.IN_PROGRESS_API');
            if ($match->final_status == config('global.IS_REVIEWED')) {
                $match_status = config('global.UNDER_REVIEW_API
                    ');
            }
          }
          elseif ($match->start_date < $locktime && $match->launch_status == "launched" && ($match->final_status !=  config('global.PENDING') || ($match->status == 'completed' &&  $match->final_status !=  config('global.IS_REVIEWED')))) {
            if ($match->final_status ==  config('global.IS_CANCELLED')) {
              $match_status = "Cancelled";
            }
            elseif ($match->final_status ==  config('global.WINNER_DECLARED')) {
              $match_status = "Winner Declared";
            }
            elseif ($match->status ==  config('global.COMPLETED')) {
              $match_status = "Under Review";
            }
            $match_status_key =  config('global.MATCH_FINISHED_KEY');
          }
          return array($match_status_key, $match_status);
    }
?>
