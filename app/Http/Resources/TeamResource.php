<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\JoinedLeague;
use App\Models\ListMatch;
use App\Models\MatchPlayer;
use DB;
use App\Models\JoinTeam;

class TeamResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
     public function getPlayer($players, $players_arr) {
        foreach ($players_arr as $key => $value) {
            if(!in_array($value->pid, array_filter(explode(',', $players)))) {
                unset($players_arr[$key]);
            }
        }
        // print_r($players_arr); exit;
        $players_arr_new = $players_arr;
        return $players_arr_new ;
    }


    public function toArray($request)
    {

        return [
            "teamnumber"=> $this->teamnumber,
            "teamid"=> $this->id,
            "points"=>@$this->points ? $this->points : 0,
            "matchkey"=> $this->matchkey,
            "is_joined"=> !empty($check_joined = JoinedLeague::where('userid', $request->user()->id)->where('teamid', $this->id)->where('challengeid', $request->challenge_id)->first()) ? 1 : 0,
            "join_id"=> !empty($check_joined) ? $check_joined->id : 0,
            // "players"=> MatchPlayerResource::collection(MatchPlayer::whereIn('matchplayers.playerid',explode(',',$this->players))->where('matchplayers.matchkey',$this->matchkey)
            "players"=> MatchPlayerResource::collection($this->getPlayer($this->players, $players_arrs = MatchPlayer::whereIn('matchplayers.playerid',$this->players_arr)->where('matchplayers.matchkey',$this->matchkey)
                ->join('players','matchplayers.playerid','=','players.id')
                ->join('playerdetails','players.player_key','=','playerdetails.player_key')
                ->join('listmatches','listmatches.matchkey','=','matchplayers.matchkey')
                ->select(DB::raw('
                CASE WHEN players.team = listmatches.team1 THEN "team1" ELSE "team2" END as team,
                 CASE WHEN players.team = listmatches.team1 THEN listmatches.team1display ELSE listmatches.team1display END as teamcode,
                 CASE WHEN players.team = listmatches.team1 THEN "" ELSE "" END as teamcolor,
                  CASE WHEN players.id = '.$this->captain.' THEN 1 ELSE 0 END as captain,
                  CASE WHEN players.id = '.$this->vicecaptain.' THEN 1 ELSE 0 END as vicecaptain,
                  CASE WHEN players.id = '.$this->captain.' THEN matchplayers.points * 2 WHEN players.id = '.$this->vicecaptain.' THEN matchplayers.points * 1.5 ELSE matchplayers.points END as points
                  '),

            'matchplayers.matchkey','matchplayers.role as playerrole','matchplayers.credit as playercredit','matchplayers.role','playerdetails.image','players.player_name as playername','matchplayers.playerid as pid')->groupBy('matchplayers.playerid')->get()))
        ];
    }
}
