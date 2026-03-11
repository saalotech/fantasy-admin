<?php


namespace App;


use Carbon\Carbon;
use Eloquent;

class ContestCategory extends Eloquent
{
    protected $table = 'contest_categories';
    protected $fillable = ['id', 'name', 'shortname', 'displaystatus', 'sub_title', 'order_by', 'order_no', 'image' ] ;

    public function matchchallenges_contest(){
    	return $this->hasMany(Matchchallenges::class, 'contest_cat', 'id');
    }
    // Ashish Chauhan code ends here
    
    public function matchChallenges (){
       return $this->hasMany(MatchChallenge::class, 'contest_cat');
    }

    /**
     * Retrieves challenges upto 1 week
     */
    public function challenges(){
        return $this->matchChallenges()
            ->where('created_at', '>', Carbon::now()
                ->subMonth(2)
                ->format('Y-m-d H:i:s')
            );
    }
    
    
}
