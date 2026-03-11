<?php
namespace App;
use Illuminate\Database\Eloquent\Model;

class MatchPriceCard extends Model{
    protected $table = 'matchpricecards';
    protected $fillable = ['id','matchkey','challenge_id','winners','price','min_position','max_position','total','description','type'] ;
}
