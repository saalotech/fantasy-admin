<?php

namespace App\Models;

use Carbon\Carbon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'registerusers';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id','refer_id','username','mobile','email','dob','gender','password','image','activation_status','code','playing_status','provider','address','city','state','country','pincode','team','mobile_verify','email_verify','pan_verify','bank_verify','refercode','paytm_number','androidbonus','mobilebonus','panbonus','bankbonus','token','created_at','updated_at','is_partner','signupbonus','referbonus','userverify','device_id','devicestatus','uniqueMobEmail'] ;
    
    protected $appends = ['userVerified', 'totalRefer','datatotalrefer', 'totalreferverified', 'checktrans', 'todayWithdrawal', 'panVerified'];
    
    public function getTodayWithdrawalAttribute()
    {
        return $this->hasMany(Withdraw::class,'user_id','id')->whereDate('created_at',Carbon::today())->count();
    }
    
    public function getUserVerifiedAttribute()
    {
        if($this->mobile_verify == 1 && $this->email_verify == 1 && $this->pan_verify == 1 && $this->bank_verify == 1){
            return true;
        }else{
            return false;
        }
        
    }
    public function getPanVerifiedAttribute()
    {
        if($this->mobile_verify == 1 && $this->email_verify == 1 && $this->pan_verify == 1){
            return true;
        }else
        {
            return false;
        }
    }
    
    public function getTotalReferAttribute()
    {
        return $this->where('refer_id', $this->id)->count();
    }
    
    public function getCheckTransAttribute()
    {
        return $this->hasMany(Transaction::class, 'userid','id')->where('addfund_amt','<>',0)->where(function($query){
            $query->where('type','Cash added')->orWhere('type','Add Fund Adjustments');
        })->exists();
    }
    
    public function getTotalReferVerifiedAttribute()
    {
        return $this->where('refer_id', $this->id)->where('mobile_verify',1)->where('email_verify',1)->where('pan_verify',1)->where('bank_verify',1)->count();
    }
    
    public function getDataTotalReferAttribute()
    {
        return $this->hasMany(ReferedUser::class, 'referid', 'id')->count();
    }
    
    public function findForPassport($identifier) {
        return $this->orWhere('email', $identifier)->orWhere('mobile', $identifier)->first();
    }
    
    public function referredUsers()
    {
        return $this->hasMany(ReferedUser::class, 'referid', 'id');
    }

    public function userBalance()
    {
        return $this->hasOne(UserBalance::class, 'user_id', 'id');
    }
    
    public function joinedLeagues(){
        return $this->hasMany(JoinedLeauge::class, 'userid', 'id');
    }
    
    public function finalResult(){
        return $this->hasMany(FinalResult::class, 'userid', 'id');
    }

    public function joinTeam(){
        return $this->belongsTo(JoinTeam::class, 'userid', 'id');
    }

    public function rewardCountings(){
        return $this->hasMany(RewardCounting::class, 'userid', 'id');
    }
    public function linkedSocialAccounts()
    {
        return $this->hasMany(LinkedSocialAccount::class);
    }

    public function usertransaction()
    {
        return $this->hasMany(Transaction::class, 'userid','id');
    }

    public function paymentProcess(){
        return $this->belongsTo(Paymentprocess::class, 'userid', 'id')->groupBy('userid');
    }
}
