<?php
namespace App\Model; 
use Eloquent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * EmailLog Model
 */
class Registerusers extends Model  {

 /**
 * The database table used by the model.
 *
 */ 
 //protected $table = 'teams';


protected $table = 'registerusers';

 protected $fillable = [];
 public $timestamps = false;
 
		
}// end EmailLog class
