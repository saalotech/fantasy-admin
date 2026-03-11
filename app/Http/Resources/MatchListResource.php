<?php

namespace App\Http\Resources;
use Response;
use DB;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MatchListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
         $locktime = Carbon::now()->addMinutes(0);
        return [
            'id' => $this->id,
            'name' => (string) $this->seriesname,
            // .strtoupper($this->format),

            'short_name' => (string) $this->short_name,
            'format' => (string) $this->format,
            "series" => (int) $this->seriesid,
            "seriesname" =>(string) $this->seriesname,
            // "toss" =>  $this->sport_type == 1 ? $this->team1display." won the toss and choose to bat." : "",
            "toss" =>  @$this->toss ? $this->toss : '',
            // "team1name" => (string) strtoupper($this->team1key),
            // "team2name" => (string) strtoupper($this->team2key),
            "team1display" => (string) strtoupper(substr($this->team1display, 0, 4)),
            "team2display" => (string) strtoupper(substr($this->team2display, 0, 4)),
            "team1name" => @$this->team1_name,
            "team2name" => @$this->team2_name,
            "matchkey" => (string) $this->matchkey,
            "winnerstatus" => (string) $this->final_status,
            "launch_status" => (string) $this->launch_status,
            "match_status_key" => (int) getMatchStatus($this)['0'],
            "match_status" => (string) getMatchStatus($this)['1'],
            // "sport_key" => DB::table('sport_types')->where('id',$this->sport_type)->first()->sport_key,
            "sport_key" => $this->sport_key ? $this->sport_key : 'CRICKET',
            // "team1_color"=>"#FFFFFF",
            // "team2_color"=>"#FFFFFF",
            "team1_color"=>"#e0e0e3",
            "team2_color"=>"#cfdbf8",
            "giveaway_amount"=>"",
            // "joined_count"=> count(DB::table('joinedleauges')->join('matchchallenges','matchchallenges.id','=','joinedleauges.challengeid')->where('joinedleauges.userid',$request->user_id)->where('matchchallenges.status','!=','canceled')->where('joinedleauges.matchkey', $this->matchkey)->groupBy('joinedleauges.challengeid')->get()),
            "joined_count"=> @$this->total_joined ? $this->total_joined : 0,
            // "team_count" => DB::table('jointeam')->where('matchkey', $this->matchkey)->where('userid', $request->user_id)->count('id'),
            "team_count" => @$this->total_teams ? $this->total_teams : 0,
            // "winning_total" => DB::table('finalresults')->where('matchkey', $this->matchkey)->where('userid', $request->user_id)->sum('amount'),
            "winning_total" => @$this->total_amount ? $this->total_amount : 0,
            "final_status"=> (string) $this->final_status,
            "url"=> config('global.geturl'),
            // "team1logo"=> TEAMS_DIRECTORY_URL.'hurican.png',
            // "team2logo"=> TEAMS_DIRECTORY_URL.'sydney.png',

            "banner_image"=> empty($this->banner_image) ? '' : config('global.BANNER_DIRECTORY_URL').$this->banner_image,
            "team1logo"=> config('global.TEAMS_DIRECTORY_URL').$this->team1logo,
            "team2logo"=> config('global.TEAMS_DIRECTORY_URL').$this->team2logo,
            // "team1logo"=> $this->team1logo,
            // "team2logo"=> $this->team2logo,
            "lineup"=> $this->player_ids ? 1 :  0,
            "matchopenstatus" => $this->start_date<=$locktime ? "closed" : "opened",
            "matchindexing"=> "",
            "start_date" => $this->start_date,
            "time_start"=> date('Y-m-d H:i:s', strtotime($this->start_date)),
            "locktime"=> $locktime,
            "highlights"=> $this->announcement,
          //  "is_leaderboard" => @$this->seriesid == 448 || $this->seriesid == 524   ? 1 : 0,
            "is_leaderboard" => (@$this->is_leaderboard == 1) ? 1:0,
            // "team1_color" => empty($this->team1_color_code) ? '#d14755' : $this->team1_color_code,
            // "team2_color" => empty($this->team2_color_code) ? '#a2d246' : $this->team2_color_code,
            // "is_amount_show" => empty($this->mega_contest_prize) ? 1 : 1,
            "is_amount_show" => empty($this->mega_contest_prize) ? 0 : 1,
            "amount" => empty($this->mega_contest_prize) ? '' : '₹ '.$this->mega_contest_prize,

        ];
    }
}
