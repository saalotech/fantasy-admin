<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
   
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\AndroidapiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BankController;
use App\Http\Controllers\Api\BonusController;
use App\Http\Controllers\Api\ContactusController;
use App\Http\Controllers\Api\joinleauge;
use App\Http\Controllers\Api\joinleaugeController;
use App\Http\Controllers\Api\MatchApiController;
use App\Http\Controllers\Api\MatchesController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\PlayerController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\RegisterApiController;
use App\Http\Controllers\Api\LoginApiController;
use App\Http\Controllers\Api\UserApiController;
  

/* 
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/ 
//Register Using Mobile

Route::post('/v1/registerNew',  [RegisterController::class,'registerNew']); // done Register => Phase 1

Route::post('/v1/registerVerify',  [RegisterController::class,'registerVerify']);

Route::post('register_mobile', [RegisterApiController::class, 'register_mobile']);
Route::post('register_mobile_otp', [RegisterApiController::class, 'registerMobileOtp']);

//end
Route::post('login_with_otp', [LoginApiController::class, 'loginOtp']);

Route::post('login_verify_otp', [LoginApiController::class, 'verifyOtp']);
//end

//login

Route::post('login', [ApiController::class, 'login']);

Route::post('/v1/users/socialAuth',  [ApiController::class,'authWithSocialAccount']);

Route::post('social-login', [ApiController::class, 'socialLogin']);
 
//end login

//Register Routes
Route::post('register', [ApiController::class, 'register']);
Route::post('verify-otp-register', [ApiController::class, 'verifyOtpOnRegister']);
Route::post('send_new_otp_new', [ApiController::class, 'sendNewOtp_new']);
Route::post('verify_otp_new', [ApiController::class, 'verifyOtp_new']);
//end

//forgot Routes
Route::post('/v1/forgotPassword', [RegisterController::class, 'forgotPassword']);
Route::post('verify-otp-forget-password', [ApiController::class, 'forgetPasswordOtpVerify']);
Route::post('send_new_otp', [ApiController::class, 'sendNewOtp']);
Route::post('verify_otp', [ApiController::class, 'verifyOtp']);
//end

Route::post('auth/get-banners',[ApiController::class, 'getOffersAndroid']);
Route::group(['middleware'=>'auth:api','prefix' => 'auth'], function (){
    //profile
    // Route::post('user-full-details',[ApiController::class, 'userFullDetails']);
    Route::post('me',[ApiController::class, 'userDetails']);
    //end
});










//All APi Copy !



Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


/****************************************
 * Test Routes
 */
//Route::any('/v2/getContests', 'Tests\TestController@getContests');// done
//Route::get('/v1/getMyTeams', [TeamController::class,'getMyTeamsTest'); // done

/****************************************
 *
 * Api Routes - Respective Controllers

 *
 ****************************************/

/**
 * User Registration Routes Register controller
 */
Route::post('/v1/sendotp', [RegisterController::class,'sendotptonumber']); // done Register => Phase 1
Route::post('/v1/register',  [RegisterController::class,'register'])->middleware(['device.status', 'referral.code']); // done Register => Phase 1
Route::post('/v1/registeruser',  [RegisterController::class,'registeruser']);
Route::post('/v1/registerUserNew',  [RegisterController::class,'registerUserNew']);
Route::post('/v1/userVerify',  [RegisterController::class,'userVerify']);
Route::post('/v1/resendOtp',  [RegisterController::class,'resendOtp']);

// Refre Code Start
Route::post('/v1/get-refer-code', [RegisterController::class,'getReferCode']);
// Refre Code end
// done Register => Phase 2
//Route::any('/v1/verify', 'Api\RegisterController@verify')->middleware(['device.status', 'referral.code']); // done Register => Phase 2


/*
 * user authentication routes - AuthController.php
 */

Route::post('/v1/users/login', [RegisterController::class,'loginUser']); // done // done
//login with otp
Route::post('/v1/otpLogin',  [AuthController::class,'otpLogin']); // done
 // test route

Route::any('/v1/matchCodeForReset',  [AuthController::class,'matchCodeForReset']); // done
Route::any('/v1/changepassword_android',  [AuthController::class,'@changepassword_android']); // done
Route::any('/v1/resetpassword',  [AuthController::class,'resetpassword']); // done
// done
// Route::post('/v1/socialauthentication', 'Api\AuthController@socialauthentication'); // done
//Route::any('/v1/matchCodeForReset', 'Api\AuthController@matchCodeForReset'); // done

Route::get('/v1/popupBanner', [MatchesController::class,'popupBanner']);
Route::group(['middleware' => 'auth:api'], function () {
    //dashboard Api
    Route::get('/v1/statelist', [MatchesController::class,'statelist']); // done
    Route::get('/v1/getOpenMatchList', [MatchesController::class,'getOpenMatchList']); // done
    Route::any('/v1/appSlider', [ApiController::class,'appSlider']);// done\
    Route::any('/v1/notificationdata', [ApiController::class,'notificationdata']); 
    //end

    //start
    Route::get('/v1/investment', [MatchesController::class,'investment']); // done
    Route::get('/v1/affilateEarning', [MatchesController::class,'affilateEarning']);
    //end
   
    Route::post('/v1/loginResendOtp', [RegisterController::class,'loginResendOtp']);
    Route::any('/v1/verifyCode', [AuthController::class,'verifyCode']); // done
    Route::any('/v1/verifyEmail', [AuthController::class,'verifyEmail']); // done
    Route::any('/v1/verifyMobileNumber', [AuthController::class,'verifyMobileNumber']);
    //Route::post('/v1/getVerifyOTP', [BankController::class,'getVerifyOTP')->middleware('throttle:3,10');
    Route::post('/v1/getVerifyOTP', [BankController::class,'getVerifyOTP']);
    Route::post('/v1/verifyOTP',  [BankController::class,'verifyOTP']);
    //Route::post('/v1/verifyOTP', [BankController::class,'verifyOTP')->middleware('throttle:3,10');

    Route::any('v1/allVerify', [AuthController::class,'allVerify']); // done Register => Phase 2;// done
    Route::post('/v1/userFullDetails', [AuthController::class,'userFullDetails']); // done
    Route::any('/v1/logoutappuser', [AuthController::class,'logoutuser']); // done
    Route::any('/v1/mystatusreview', [AuthController::class,'mystatusreview']); // done
    Route::post('/v1/refreshToken', [RegisterController::class,'refreshToken']); // done
    Route::post('/v1/refresh', [AuthController::class,'refresh']); // done
    Route::post('/v1/loginOTPMatch', [AuthController::class,'loginOTPMatch']);
    /*
     * Bank and Cash related Routes - BankController.php
     */
    Route::post('/v1/requestWithdraw', [BankController::class,'requestWithdraw']); // done
    Route::get('/v1/myTransactions', [BankController::class,'myTransactions']); // done
    Route::post('/v1/requestAddCash', [BankController::class,'requestAddCash']); // done
    Route::post('/v1/successPayment', [BankController::class,'successPayment']); // done
    Route::post('/v1/panRequest', [BankController::class,'panRequest']); // done
    Route::post('/v1/bankRequest', [BankController::class,'bankRequest']); // done
    Route::post('/v1/netellerRequest', [BankController::class,'netellerRequest']); // done
    Route::get('/v1/getUsableFund', [BankController::class,'getUsableFund']); // done
    Route::get('/v1/seePanDetails', [BankController::class,'seePanDetails']); // done
    Route::get('/v1/seeBankDetails', [BankController::class,'seeBankDetails']); // done
    Route::get('/v1/getCashBack', [BankController::class,'getCashBack']); // done
    Route::post('/v1/commission', [BankController::class,'commission']);
    Route::get('/v1/allTransaction', [BankController::class,'allTransaction']);
    Route::get('/v1/totalCommission', [BankController::class,'totalCommission']);
    Route::get('/v1/directReferral', [BankController::class,'directReferral']);
    Route::get('/v1/ConProfitjob', [MatchesController::class,'ConProfitjob']);
    /*
    *Paytm controller
    */


    Route::post('/v1/initiate',[BankController::class,'initiate']);
    Route::get('/v1/paymentCallback',[BankController::class,'paymentCallback']);

    /*
     * team related routes - TeamController.php
     */

    Route::get('/v1/getJoinedTeamPlayers', [TeamController::class,'getJoinedTeamPlayers']);
    Route::get('/v1/viewJoinedTeam', [TeamController::class,'viewJoinedTeam']); // done
    Route::post('/v1/createMyTeam', [TeamController::class,'createMyTeam']); // done
    Route::post('/v1/myTeam', [TeamController::class,'myTeam']); // done
    Route::any('/v1/switchteams', [TeamController::class,'switchteams']); // done
    Route::get('/v1/getMyTeams', [TeamController::class,'getMyTeams']);// done
    Route::any('v1/viewTeam', [TeamController::class,'viewTeam']); // done

    /*
     * Offers and Rewards - BonusController
     */

    Route::any('/v1/getAllRewards', [BonusController::class,'getAllRewards']); // done// done
    Route::any('/v1/getalluseroffers', [BonusController::class,'getalluseroffers']); // done
    Route::any('/v1/getNumberOfReferUser', [BonusController::class,'getNumberOfReferUser']); // done
    Route::any('/v1/getallmyrewards', [BonusController::class,'getallmyrewards']); // done
    Route::any('/v1/alloffers', [BonusController::class,'alloffers']); // done
    Route::get('/v1/offer_promo', [BonusController::class,'get_offer_promo']);
    Route::any('/v1/claimNow', [BonusController::class,'claimNow']);
    Route::any('/v1/updatestatus', [BonusController::class,'updatestatus']); // done

    // Setting 
    Route::any('/v1/paymentmode', [BonusController::class,'paymentmode']); // done
    Route::any('/v1/forcelogout', [BonusController::class,'forcelogout']); // done
    Route::any('/v1/paymentmodeb2', [BonusController::class,'paymentmodeb2']); // done
    /*
     * Matches, Challenges, series, contests, leagues - Api\MatchesController
     */
    Route::get('/v1/declaredmatches', [MatchesController::class,'declaredmatches']); // done
    //declared Match
    Route::get('/v1/newdeclaredmatches', [MatchesController::class,'newdeclaredmatches']); // done

    Route::get('/v1/joinedmatches', [MatchesController::class,'joinedmatches']); // done
    //State list
    //By Pramod
    // State list End
    Route::post('/v1/myjoinedleauges', [MatchesController::class,'myjoinedleauges']); //done
    Route::any('/v1/createchallenge', [MatchesController::class,'createchallenge']); // done
    Route::get('/v1/getMatchList', [MatchesController::class,'getMatchList']); // done
    Route::any('/v1/fantasyScorecards', [MatchesController::class,'fantasyScorecards']); // done
    Route::any('/v1/getAllContests', [MatchesController::class,'getAllContests']); // done
    Route::any('/v1/getContests', [MatchesController::class,'getContests']); // done
    //Route::any('/v1/getContests', [MatchesController::class,'getContestsTest');// done
    Route::any('/v1/leaugesdetails', [MatchesController::class,'leaugesdetails']); //done
    Route::any('/v1/livescores', [MatchesController::class,'livescores']); // done
    Route::any('v1/joinleauge', [joinleaugeController::class,'joinleauge']); // testing route for joinleague()
    Route::any('/v1/joinbycode', [MatchesController::class,'joinbycode']); // done
    Route::any('/v1/getlivescores', [MatchesController::class,'getlivescores']); // done
    Route::get('/v1/getAllCategories', [MatchesController::class,'getAllCategories']); // done
    Route::get('/v1/getallseries', [MatchesController::class,'getallseries']); // done

    Route::get('/v1/currentTime', [MatchesController::class,'currentTime']); // done
    
    Route::get('/v1/add_cash', [RegisterController::class,'add_cash']); // done

    /*
     * PlayerController
     */
    
    Route::post('/v1/getAllPlayers', [PlayerController::class,'getallplayers']); // done
    Route::any('/v1/playerfullinfo', [PlayerController::class,'playerfullinfo']); // done

    /*
     * User Profile - ProfileController.php
     */

    Route::post('/v1/editProfile', [ProfileController::class,'editProfile']); // done
    Route::post('/v1/imageUploadUser', [ProfileController::class,'imageUploadUser']); //  done pending
    Route::get('/v1/userStat', [ProfileController::class,'userStat']); //done
    Route::get('/v1/getFollower',[ProfileController::class,'getFollower']); // done

    /*
     * WalletController
     */

    Route::get('/v1/myWalletDetails', [WalletController::class,'myWalletDetails']); // done

    /*
     * ReviewController
     */

    Route::any('/v1/allreviews', [ReviewController::class,'allreviews']); // done
    Route::any('/v1/addreviewsandroid', [ReviewController::class,'addreviewsandroid']); // done
    Route::any('/v1/site_review', [ReviewController::class,'site_review']); // done

    /*
     * PartnerController
     */

    Route::any('/v1/becomeapartner', [PartnerController::class,'becomeapartner']); // done
    Route::any('/v1/mypartnerstats',  [PartnerController::class,'myPartnerStats']); // done

    /**
     * ContactUsController
     */
 
    Route::post('v1/contact', [ContactUsController::class,'contact']); //done
    Route::post('v1/contactUs', [ContactUsController::class,'contactUs']); //done
  


    Route::any('v1/getJoinedChallenge', [joinleaugeController::class,'getJoinedChallenge']); // testing route for joinleague()
     
    //CashFree Start
    Route::post('v1/cashFreeInitiate', [BankController::class,'cashFreeInitiate']); 
    Route::post('v1/cashFreeSuccess', [BankController::class,'cashFreeSuccess']); 
    //done
    //CashFree End
}); // middleware group close
/*
 * ************************************bulk entry************no apiAuthToken Required**********************
 */
Route::post('v1/contactWeb', [ContactWebController::class,'contactWeb']); //done
Route::post('v1/career', [ContactWebController::class,'career']); //done
// done
Route::any('/v1/getversion', [AndroidapiController::class,'version']); //done
Route::any('/v1/hashmake', [RegisterController::class,'hashmake']); //done
Route::any('/v1/razorpaywebhook', [BankController::class,'razorpaywebhook']);// done
Route::any('/v1/paytmwebhook', [BankController::class,'paytmwebhook']);// done
Route::any('/v1/updateallpending', [BankController::class,'updateallpending']);// done
Route::any('/v1/updateusercount', [BankController::class,'updateusercount']); // done
Route::any('/v1/deletedata', [BankController::class,'deletedata']); // done
Route::any('/v1/checkresponse', [BankController::class,'checkresponse']); // done


//Football Start
//By Pramod
Route::get('/v1/getFootballMatchList', 'Api\Football\MatchesController@getFootballMatchList'); // done
//Football End

