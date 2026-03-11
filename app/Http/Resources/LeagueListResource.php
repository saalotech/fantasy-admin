<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

use App\Models\JoinedLeague;
use App\Models\MatchPriceCard;
use DB;

class LeagueListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $challenge_text = '';
      $chStatus = '';
      if(isset($this->challenge_status)){
        $chStatus = $this->challenge_status;
      }
        if(@$this->maximum_user == @$this->joinedusers) {
          $challenge_text = 'Canceled due to clash';
        } elseif (@$this->maximum_user > @$this->joinedusers) {
          $challenge_text = 'Canceled due to not fill';
        }

        if(@$this->matchstatus=='IsCanceled' || @$this->matchstatus=='IsAbandoned') {
          $challenge_text = 'Match Canceled';
        }
        // if($this->user_id == 8012){
        //
        // $chStatus = 'canceled';
        //         $challenge_text = 'Canceled due to clash';
        // }
        $entryfees = (string) (int) (isset($this->entryfee) ? $this->entryfee : 0);
        if(isset($request->is_new_app)){
          $entryfees = (string)(isset($this->entryfee) ? $this->entryfee : 0);
        }


         return [
                "id"=> isset($this->id) ? $this->id : 0,
                "challenge_id"=> isset($this->challenge_id) ? $this->challenge_id : 0,
                "name"=> isset($this->name) ? $this->name : '',
                "challenge_type"=> isset($this->challenge_type) ? $this->challenge_type : "",
                "winning_percentage"=> isset($this->winning_percentage) ? $this->winning_percentage : 0,
                "challenge_status" => $chStatus,
                "challenge_text" => $challenge_text,
                // "entryfee"=> (int) (isset($this->entryfee) ? $this->entryfee : 0),
                //@nirmal@rg
                "entryfee"=> $entryfees,
                "winning_amount" => isset($this->winningamount) ? ($this->winningamount!="" ? number_format((float)$this->winningamount, 2, '.', '') : 0) : "0",
                "win_amount"=>(int) (isset($this->win_amount) ? $this->win_amount : 0),
                "maximum_user"=>(int) (isset($this->maximum_user) ? $this->maximum_user : 0),
                "getjoinedpercentage"=>(int) (round( isset($this->maximum_user) ? $this->maximum_user : 0) == 0 ? 0 :round(((isset($this->joinedusers) ? $this->joinedusers : 0)/$this->maximum_user)*100,0)),
                "winners"=> isset($this->winners) ? $this->winners : 0,
                "userid"=> isset($this->user_id) ? $this->user_id : 0,
                "userrank"=> isset($this->userrank) ? $this->userrank : 0,
                "team_id"=> isset($this->team_id) ? $this->team_id : 0,
                "join_id" => isset($this->join_id) ? $this->join_id : 0,
                "matchkey"=>(string) (isset($this->matchkey) ? $this->matchkey : ''),
                "joinedusers"=>(int) isset($this->joinedusers) ? $this->joinedusers : 0,
                "team1display" => (string) strtoupper(isset($this->team1display) ? $this->team1display : ''),
                "team2display" => (string) strtoupper(isset($this->team1display) ? $this->team1display : ''),
                "multi_entry"=>(int) isset($this->multi_entry) ? $this->multi_entry : '',
                "confirmed_challenge"=>(int) (isset($this->confirmed_challenge) ? $this->confirmed_challenge : 0),
                "is_running"=>(int) (isset($this->is_running) ? $this->confirmed_challenge : 0),
                "is_free"=>(int) (isset($this->is_free) ? $this->is_free : 0),
                "is_gadget"=>@$this->is_gadgets,
                "gadget_image"=>@$this->gadgets_image,
                // "gadget_image"=>"https://imageio.forbes.com/specials-images/imageserve/5d35eacaf1176b0008974b54/2020-Chevrolet-Corvette-Stingray/0x0.jpg?fit=crop&format=jpg&crop=4560,2565,x790,y784,safe",
                "dis_price"=>(string) (isset($this->dis_price) ? $this->dis_price : 0),
                "is_bonus"=> (int) (isset($this->is_bonus) ? $this->is_bonus : (isset($this->bonus) ? $this->bonus : 0)),
                "bonus_percent" => (int) (isset($this->bonus_precent) ? $this->bonus_precent : 0)."%",
                "isselected"=>false,
                "isselectedid"=>"",
                // "totalwinners" => 4,
                "joinedleagueskey" => @$this->is_leaderboard != 1 ? count($joinedleagues = JoinedLeague::where('challengeid',isset($this->challenge_id) ? $this->challenge_id : 0)->where('userid',$request->user_id)->get()) : 0,
                "points" => isset($this->points) ? $this->points : 0,
                "isjoined"=> isset($this->team_id) && (@$this->is_league_detail2 == 1) ? (count(JoinedLeague::where('challengeid',$this->challenge_id)->where('userid',$request->user_id)->where('teamid',$this->team_id)->get()) !=0 ? true : false) : false,
                "join_with" => isset($this->join_with) ? $this->join_with : 0,
                // "isselected"=> count ($joinedleagues) !=0 ?  (($this->multi_entry ==1 && count($joinedleagues)<6) ? false : true) : false,
                 "refercode"=> isset($this->refercode) ? $this->refercode : "",
                "totalwinners" => @$this->is_leaderboard != 1 ? ($winners =  MatchPriceCard::where('matchkey',$request->matchkey)->where('challenge_id',$this->id)->sum('winners')) : 0,
                //"first_rank_prize" => (string) @$this->is_leaderboard != 1 ? (is_null($winners =  MatchPriceCard::where('matchkey',$request->matchkey)->where('challenge_id',$this->id)->max('price')) ? 0 : $winners) : 0,

                "first_rank_prize" => (string) @$this->is_leaderboard != 1 ? (is_null($winners =  @MatchPriceCard::where('matchkey',$request->matchkey)->where('challenge_id',$this->id)->select(DB::raw("MAX(CAST(price as UNSIGNED)) as firstp"))->first()->firstp) ? 0 : $winners) : 0,
                // "totalwinners"=>(int) ($winners = MatchPriceCard::where('matchkey',isset($this->matchkey) ? $this->matchkey : '')->where('challenge_id',isset($this->challenge_id) ? $this->challenge_id : 0)->winners) ? $winners : 0,
                "pdf" => isset($this->pdf) ? $this->pdf : "",

                "user_joined_count"=> @$this->id > 0 ? ($c = DB :: table('joinedleauges')->where('challengeid',$this->id)->where('userid',@$this->user_id)->count() ) : 0,
                //"user_joined_count" => @$this->user_joined_count ? $this->user_joined_count : 0,
                "max_team_limit" => @$this->max_team_limit,
                "max_multi_entry_user" => @$this->max_team_limit,
                  "winners_zone" => isset($this->winners_zone) ? $this->winners_zone : array(),
                // "pdf" => BASE_URL.'pdffolders/join-leauges-12574.pdf',
                // "pdf" => "",
                "announcement" => "Dummy Text",
                "user_image" => isset($this->image) ? $this->image : ""
                // "user_image" => ""

            ];
    }
}
