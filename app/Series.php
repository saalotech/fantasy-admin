<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    protected $table = 'series';
    protected $fillable = ['name','start_date','end_date','slug','format','series_status','num_of_matches','rem_winning_match'];
}
