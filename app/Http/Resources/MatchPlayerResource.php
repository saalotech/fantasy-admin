<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MatchPlayerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    
    public function toArray($request)
    {
      $display_role = '';
      $short_role = '';
      if(isset($this->playerrole)){
      if(strtolower($this->playerrole) == 'goalkeeper'){
        $display_role = "Goal Keeper";
        $short_role = 'GK';

      }
      if(strtolower($this->playerrole) == 'catcher'){
        $display_role = "Catcher";
        $short_role = 'C';
      }
      if(strtolower($this->playerrole) == 'raider'){
        $display_role = "Raider";
        $short_role = 'GK';
      }
      if(strtolower($this->playerrole) == 'defender'){
          $display_role = "Defender";
          $short_role = 'DEF';
      }
      if(strtolower($this->playerrole) == 'allrounder'){
        $display_role = "All Rounder";
        $short_role = 'AR';
      }

      if(strtolower($this->playerrole) == 'infielder'){
        $display_role = "Infielder";
        $short_role = 'IF';
      }

      if(strtolower($this->playerrole) == 'centre'){
        $display_role = "Centre";
        $short_role = 'C';
      }
      if(strtolower($this->playerrole) == 'center'){
          $display_role = "Center";
          $short_role = 'C';
        }
      if(strtolower($this->playerrole) == 'point guard'){
        $display_role = "Point Guard";
        $short_role = 'PG';
      }
      if(strtolower($this->playerrole) == 'shooting guard'){
        $display_role = "Shooting Guard";
        $short_role = 'SG';
      }
      if(strtolower($this->playerrole) == 'small forward'){
        $display_role = "Small Forward";
        $short_role = 'SF';
      }
      if(strtolower($this->playerrole) == 'power forward'){
        $display_role = "Power Forward";
        $short_role = 'PF';
      }
      if(strtolower($this->playerrole) == 'fullbacks'){
        $display_role = "Fullbacks";
        $short_role = 'GK';
      }

      if(strtolower($this->playerrole) == 'striker'){
        $display_role = "Striker";
        $short_role = 'ST';
      }
      if(strtolower($this->playerrole) == 'wingers'){
        $display_role = "Wingers";
        $short_role = 'GK';
      }
      if(strtolower($this->playerrole) == 'outfielder'){
        $display_role = "Outfielder";
        $short_role = 'OF';
      }
      if(strtolower($this->playerrole) == 'pitcher'){
        $display_role = "Pitcher";
        $short_role = 'P';
      }
      if(strtolower($this->playerrole) == 'forward'){
        $display_role = "State Forward";
        $short_role = 'SF';
      }

      if(strtolower($this->playerrole) == 'keeper'){
        $display_role = "Wicket Keeper";
        $short_role = 'WK';
      }
      if(strtolower($this->playerrole) == 'midfielder'){
        $display_role = "MidFielder";
        $short_role = 'MID';
      }
      if(strtolower($this->playerrole) == 'midfield'){
        $display_role = "MidFielder";
        $short_role = 'MID';
      }
      if(strtolower($this->playerrole) == 'bowler'){
        $display_role = "Bowler";
        $short_role = 'BOW';
      }
      if(strtolower($this->playerrole) == 'batsman'){
        $display_role = "Batsman";
        $short_role = 'BAT';
      }
    }

        return [
            "id"=>$this->pid,
            "matchkey"=>$this->matchkey,
            "name"=>$this->playername,
            "role"=>$this->playerrole,
            "short_role"=>$short_role,
        "display_role"=>  $display_role,
            "credit"=>$this->playercredit,
            "last_match" => (count(explode(',', $this->playing)) < 7) ? ($this->last_match_played=='true' ? 1 :0) : 0,
            // "last_match_text" => (count(explode(',', $this->playing)) < 7) ? ($this->last_match_played=='true' ? "Played last match" :'') : '' ,
            "last_match_text" => "Played last match",
            // "team"=>($this->team1 == $this->team) ? 'team1' : ($this->team2 == $this->team ? 'team2' : ''),
            "team"=>is_string($this->team) ?  $this->team : (($this->team1 == $this->team) ? 'team1' : ($this->team2 == $this->team ? 'team2' : '')),
            "teamcode" =>    !is_null($this->teamcode) ? $this->teamcode : (($this->team1 == $this->team) ? strtoupper($this->team1display) : ($this->team2 == $this->team ? strtoupper($this->team2display) : '')),

            "teamcolor" => ($this->team1 == $this->team) ? $this->team1color : ($this->team2 == $this->team ? $this->team2color : ''),

            "teamcolor"=>!is_null($this->teamcolor) ? $this->teamcolor : (($this->team1 == $this->team) ? $this->team1color : ($this->team2 == $this->team ? $this->team2color : '')),
            "image"=> config('global.PLAYERS_DIRECTORY_URL').$this->image,
            "vicecaptain"=> is_null($this->vicecaptain) ? 0 : $this->vicecaptain,
            "captain"=> is_null($this->captain) ? 0 : $this->captain,
            // "points"=> (is_null($this->points) || !isset($this->points)) ? 0 : $this->points,
            "points"=> $this->points,
            "is_playing" =>  in_array($this->pid,(explode(',', $this->playing))) ? 1 : 0,
            "is_playing_show" => (count(explode(',', $this->playing)) > 7) ? 1 : 0,
            "series_points"=> number_format((isset($this->series_points[$this->pid]) ? $this->series_points[$this->pid] : 0), 2, '.', ''),
             "selected_by" => "".@$this->selected_percent,
            "vice_captain_selected_by" => "".@$this->selected_vicecaptain_percent,
            "captain_selected_by" => "".@$this->selected_captain_percent,
        ];
    }
}
