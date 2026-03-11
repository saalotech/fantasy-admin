<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class Matchchallenges extends Model{
    protected $table = 'matchchallenges';

    protected $fillable = ['id','contest_cat','contest_type','winning_percentage','is_bonus','bonus_percentage','multientry_limit','name','matchkey','challenge_id','entryfee','win_amount','maximum_user','joinedusers','multi_entry','confirmed_challenge','is_running','is_private','created_by','status','pdf_created'];

    public function matchchallenges_contest_cat(){
        return $this->hasOne(Contest_Categories::class,'id','contest_cat');
    }
    
    public function contestCategory(){
        return $this->belongsTo(ContestCategory::class,'contest_cat','id');
    }
    
    public function matchPriceCard(){
    	return $this->hasMany(MatchPriceCard::class,'challenge_id','id')->orderBY('min_position','ASC');
    }
    
    public function joinInfo(){
    	return $this->hasMany(JoinInfo::class,'challengeid', 'id');
    }
}
