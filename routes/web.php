<?php

use Illuminate\Support\Facades\Route;
   
 

use App\Http\Controllers\RedisController;
use App\Http\Controllers\ApiCricketController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SeriesController;
use App\Http\Controllers\Admin\StatesController;
use App\Http\Controllers\Admin\MatchController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AllmatchesController;
use App\Http\Controllers\Admin\TeamsController;
use App\Http\Controllers\Admin\MatchesController;
use App\Http\Controllers\Admin\FundController;
use App\Http\Controllers\Admin\PlayersController; 
use App\Http\Controllers\Admin\RegisterusersController;
use App\Http\Controllers\Admin\ContestController;
use App\Http\Controllers\Admin\DatamigrateController;
use App\Http\Controllers\Admin\DeductionController;
use App\Http\Controllers\Admin\OffersController;
use App\Http\Controllers\Admin\DepositController;
use App\Http\Controllers\Admin\AmtofferController;
use App\Http\Controllers\Admin\ReferredController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AutosupportController;
use App\Http\Controllers\Admin\Offer_promoController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\MasterpasswordController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\AddpointController;
use App\Http\Controllers\Admin\ReferralController;
use App\Http\Controllers\Admin\GeneralTabsController;
use App\Http\Controllers\Admin\PlayingController;
use App\Http\Controllers\Admin\ChallengesController;
use App\Http\Controllers\Admin\QrController;


/*   
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//admin block  
Route::get('/', [AdminLoginController::class, 'login']); 
Route::get('/login', [AdminLoginController::class, 'login'])->name('login');
Route::post('/getversion',[AdminLoginController::class, 'version'])->name('getversion'); 
Route::get('/import-playing11',[MatchesController::class, 'importPlaying11'])->name('import.playing'); 
Route::any('update_results_of_matches_new',[MatchesController::class, 'update_results_of_matches_new'])->name('update_results_of_matches_new');

// Route::any('showplayingdata',[MatchesController::class, 'showplayingdata'])->name('showplayingdata'); 
Route::any('mydatashowplaying',[MatchesController::class, 'showplayingdata'])->name('mydatashowplaying'); 

Route::any('updatereportdata', [AnalyticsController::class,'updatereportdata'])->name('updatereportdata');
        

Route::post('/adminAuthenticate', [AdminLoginController::class, 'adminAuthenticate'])->name('adminAuthenticate');
Route::group(['middleware' => 'admin'], function(){
    Route::any('viewchallengestable', [ChallengesController::class, 'viewchallengestable'])->name('challenges.viewchallengestable');
    
	Route::group(['prefix' => 'main-admin'], function(){
        
        Route::any('ajax/updatepoints',  [MatchesController::class, 'updatepoints'])->name('matches.updatepoints');   
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
		Route::get('/crckt', [DashboardController::class, 'crckt'])->name('crckt');
		Route::any('/football', [DashboardController::class, 'football'])->name('football');
		Route::any('/refdash', [DashboardController::class, 'refdash'])->name('refdash');
		Route::any('/allabout', [DashboardController::class, 'allabout'])->name('allabout');
	    //cricket Team controller
        Route::any('add-new-team', [TeamsController::class, 'addteam'])->name('team.addteams');
        Route::any('add-storeteamm', [TeamsController::class, 'storeteam'])->name('team.storeteam');
        Route::any('update-team/{id}', [TeamsController::class, 'editteams'])->name('team.editteams');
        Route::any('deleteseries-team/{id}',[TeamsController::class, 'deleteteams'])->name('team.deleteteams'); 
        Route::any('view-all-team', [TeamsController::class, 'viewteams'])->name('team.viewteams');
        Route::any('view-all-teamss',[TeamsController::class, 'viewteamss'])->name('team.viewteamss'); 
        //end
        //playerController
        Route::any('addplayermanually', [PlayersController::class, 'addplayermanually'])->name('players.addplayermanually'); 
        Route::any('allplayers', [PlayersController::class, 'viewplayer'])->name('players.addplayviewplayersermanually'); 
        Route::any('editimage/{id}',[PlayersController::class, 'editimage'])->name('players.editimage'); 
        Route::any('ajax/saveplayerroles', [PlayersController::class, 'saveplayerroles'])->name('players.saveplayerroles');
        Route::any('allplayer',[PlayersController::class, 'viewplayers'])->name('players.viewplayers');  
        Route::any('editplayer/{id}',[PlayersController::class, 'editplayer'])->name('players.editplayer');
        //end
        //Match Controller
        Route::any('playerroles/{id}', [MatchesController::class, 'playerroles'])->name('matches.playerroles');
        Route::any('getmatcheslist',[MatchesController::class, 'recentmatches'])->name('matches.recentmatches');
        Route::any('viewmatchdetails/{id}',[MatchesController::class, 'viewmatchdetails'])->name('matches.viewmatchdetails');
        Route::any('editmatch/{id}',[MatchesController::class, 'editmatch'])->name('matches.editmatch'); 
        Route::any('teammapping/{id}', [MatchesController::class, 'teammapping'])->name('matches.teammapping');
        
        Route::any('launchmatch/{id}',[MatchesController::class, 'launchmatch'])->name('matches.launchmatch'); 
        Route::any('updatelogo/{id}',[MatchesController::class, 'updatelogo'])->name('matches.updatelogo');
        Route::any('importsquad/{id}',[MatchesController::class, 'importsquad'])->name('matches.importsquad'); 
        Route::any('importdatafromapi', [MatchesController::class, 'importdatafromapi'])->name('matches.importdatafromapi');
        Route::any('importscheduledatafromapi',[MatchesController::class, 'importscheduledatafromapi'])->name('matches.importscheduledatafromapi'); 
        Route::any('addplayermanually',[MatchesController::class, 'addplayermanually'])->name('matches.addplayermanually');
        Route::any('updatemanually', [MatchesController::class, 'updatemanually'])->name('matches.updatemanually');
        Route::any('updatematchfinalstatus/{id}/{status}', [MatchesController::class, 'updatematchfinalstatus'])->name('matches.updatematchfinalstatus');
        Route::any('updatesquadstatus',[MatchesController::class, 'updatesquadstatus'])->name('matches.updatesquadstatus');
        Route::any('launch/{matchkey}',[MatchesController::class, 'launch'])->name('matches.launch'); 
        Route::any('getnewimport/{matchkey}', [MatchesController::class, 'getnewimport'])->name('matches.getnewimport');
        Route::any('deletenewimport/{matchkey}', [MatchesController::class, 'deletenewimport'])->name('matches.deletenewimport');
        Route::any('deletethismatch/{matchkey}', [MatchesController::class, 'deletethismatch'])->name('matches.deletethismatch');
        Route::any('activatematch/{matchkey}', [MatchesController::class, 'activatematch'])->name('matches.activatematch');
        Route::any('playerinfos/{id}', [MatchesController::class, 'playerinfos'])->name('matches.playerinfos');
 
        Route::any('/launch_player1/{mkey}/{team1}', [MatchesController::class, 'launch_player1'])->name('matches.launch_player1');
        Route::any('/launch_player2/{mkey}/{team2}', [MatchesController::class, 'launch_player2'])->name('matches.launch_player2');
        Route::any('/delete_player/{id}/{matchkey}', [MatchesController::class, 'deleteplayer'])->name('matches.deleteplayer');
        Route::any('getscoresupdates/{id}',  [MatchesController::class, 'getscoresupdates'])->name('matches.getscoresupdates');
        Route::any('getscore/{id}', [MatchesController::class, 'getscore'])->name('matches.getscore');
        Route::any('refreshplayingdataold', [MatchesController::class, 'refreshplayingdataold'])->name('matches.refreshplayingdataold'); 
        Route::any('refreshplayingdata',  [MatchesController::class, 'refreshplayingdata'])->name('matches.refreshplayingdata');
        Route::any('refreshPlaying/{matchkey}',  [PlayingController::class, 'refreshPlaying'])->name('matches.refreshPlaying');
        Route::any('GetLocalseason', [MatchesController::class, 'GetLocalseason'])->name('matches.GetLocalseason');
        Route::any('refund_amount/{id}', [MatchesController::class, 'refund_amount'])->name('matches.refund_amount');
        Route::any('updatescores/{id}',[MatchesController::class, 'updatescores'])->name('matches.updatescores');

        Route::any('viewwinners/{id}',[MatchesController::class, 'viewwinners'])->name('matches.viewwinners');
        Route::any('viewwinnwers_databasetable', [MatchesController::class, 'viewwinnwers_databasetable'])->name('matches.viewwinnwers_databasetable');
        Route::any('match_result', [MatchesController::class, 'match_result'])->name('matches.match_result');
        Route::any('match_result_datatable',[MatchesController::class, 'match_result_datatable'])->name('matches.match_result_datatable');
        Route::any('marathon_result', [MatchesController::class, 'marathon_result'])->name('matches.marathon_result');
        Route::any('marathon_winner_declared/{id}',  [MatchesController::class, 'marathon_winner_declared'])->name('matches.marathon_winner_declared');
        Route::any('match_detail/{id}',  [MatchesController::class, 'match_detail'])->name('matches.match_detail');
        Route::any('match_underReview',  [MatchesController::class, 'match_underReview'])->name('matches.match_underReview');
        Route::any('match_underreview_datatable', [MatchesController::class, 'match_underreview_datatable'])->name('matches.match_underreview_datatable'); 
        Route::any('match_points/{id}',  [MatchesController::class, 'match_points'])->name('matches.match_points');
        Route::any('player_points/{id}/{pid}',  [MatchesController::class, 'player_points'])->name('matches.player_points');
        Route::get('/insertManual/{matchkey}', [MatchesController::class, 'insertManually'])->name('insert.manual');
        Route::any('player_point/{id}/{pid}',  [MatchesController::class, 'player_point'])->name('matches.player_point');
        Route::any('update_result_points', [MatchesController::class, 'update_result_points'])->name('matches.update_result_points');
        Route::any('join_users/{id}',  [MatchesController::class, 'join_users'])->name('matches.join_users');
        Route::any('match_reviewed', [MatchesController::class, 'match_reviewed'])->name('matches.match_reviewed'); 
        Route::any('logout',[AdminLoginController::class, 'logout'])->name('logout');

        //end

        //challenges
        Route::any('add-new-master-contest', [ChallengesController::class, 'addglobalchallenge'])->name('challenges.addglobalchallenge');

        Route::any('viewcontests', [ChallengesController::class, 'viewchallenges'])->name('challenges.viewchallenges');
        Route::any('createchallenge', [ChallengesController::class, 'createchallenge'])->name('challenges.createchallenge');
        Route::any('addmatchcontest', [ChallengesController::class, 'addmatchchallenge'])->name('challenges.addmatchchallenge');
        Route::any('editmatchcontest/{challengeid}', [ChallengesController::class, 'editmatchchallenge'])->name('challenges.editmatchchallenge');
        Route::any('delmatchcontest/{challengeid}', [ChallengesController::class, 'delmatchchallenge'])->name('challenges.delmatchchallenge');
        Route::any('addpricecard/{id}', [ChallengesController::class, 'addpricecard'])->name('challenges.addpricecard');
        Route::any('addmarathonpricecard/{id}', [ChallengesController::class, 'addmarathonpricecard'])->name('challenges.addmarathonpricecard');
        Route::any('addmatchpricecard/{id}', [ChallengesController::class, 'addmatchpricecard'])->name('challenges.addmatchpricecard');
        Route::any('deletemarathonpricecard/{id}', [ChallengesController::class, 'deletemarathonpricecard'])->name('challenges.deletemarathonpricecard');
        Route::any('contestcancel/{id}', [ChallengesController::class, 'contestcancel'])->name('challenges.contestcancel');
    
        Route::any('deletematchpricecard/{id}', [ChallengesController::class, 'deletematchpricecard'])->name('challenges.deletematchpricecard');
        Route::any('deletepricecard/{id}', [ChallengesController::class, 'deletepricecard'])->name('challenges.deletepricecard');
        Route::any('importdata/{id}', [ChallengesController::class, 'importdata'])->name('challenges.importdata');
        Route::any('editgloballeauge/{id}', [ChallengesController::class, 'editglobalchallenge'])->name('challenges.editglobalchallenge');
        Route::any('view_full_detail/{id}', [ChallengesController::class, 'vieweye'])->name('challenges.vieweye');
        Route::any('deletegloballeauge/{id}', [ChallengesController::class, 'deleteglobalchallenge'])->name('challenges.deleteglobalchallenge');
        Route::any('viewallmarathons', [ChallengesController::class, 'viewallmarathons'])->name('challenges.viewallmarathons');
        Route::any('createmarathonchallenge', [ChallengesController::class, 'createmarathonchallenge'])->name('challenges.createmarathonchallenge');
        Route::any('addmarathonchallenge',[ChallengesController::class, 'addmarathonchallenge'])->name('challenges.addmarathonchallenge'); 
        //end

        //Register User
        Route::any('downloadWithdrawAmount',[RegisterusersController::class, 'downloadWithdrawAmount'])->name('downloadWithdrawAmount');  
        Route::any('allregisterusers', [RegisterusersController::class, 'viewregisterusers'])->name('allregisterusers');  
        Route::any('viewreferalsummary',[RegisterusersController::class, 'viewreferalsummary'])->name('viewreferalsummary'); 
        Route::any('viewreferalsummarytable',[RegisterusersController::class, 'viewreferalsummarytable'])->name('viewreferalsummarytable'); 
        Route::any('userswallet',[RegisterusersController::class, 'userswallet'])->name('userswallet'); 
        Route::any('verifybankaccount', [RegisterusersController::class, 'verifybankaccount'])->name('verifybankaccount');
        Route::any('verifynetelleraccount', [RegisterusersController::class, 'verifynetelleraccount'])->name('verifynetelleraccount');
        Route::any('verifypan', [RegisterusersController::class, 'verifypan'])->name('verifypan');
        Route::any('withdraw_amount', [RegisterusersController::class, 'withdraw_amount'])->name('withdraw_amount'); 
        Route::any('approve', [RegisterusersController::class, 'approve'])->name('approve');
        Route::any('downloadusers',  [RegisterusersController::class, 'downloadusers'])->name('downloadusers');
        Route::any('downloadmyreferusers', [RegisterusersController::class,'downloadreferusers'])->name('downloadreferusers');
        Route::any('downloadwithdrawl', [RegisterusersController::class,'downloadwithdrawl'])->name('downloadwithdrawl');
        Route::any('uploadwithdrawlexcel', [RegisterusersController::class,'uploadwithdrawlexcel'])->name('uploadwithdrawlexcel');
        Route::any('details/{id}', [RegisterusersController::class,'details'])->name('details');
        Route::any('updateuserstatus/{id}/{status}',  [RegisterusersController::class,'updateuserstatus'])->name('updateuserstatus');
        Route::any('viewpandetails/{id}',  [RegisterusersController::class,'viewpandetails'])->name('viewpandetails');
        Route::any('viewbankdetails/{id}', [RegisterusersController::class,'viewbankdetails'])->name('viewbankdetails');
        Route::any('viewnetellerdetails/{id}',  [RegisterusersController::class,'viewnetellerdetails'])->name('viewnetellerdetails');
        Route::any('updatepantatus',  [RegisterusersController::class,'updatepantatus'])->name('updatepantatus');
        Route::any('updatebanktatus',  [RegisterusersController::class,'updatebanktatus'])->name('updatebanktatus');
        Route::any('updatenettatus',  [RegisterusersController::class,'updatenettatus'])->name('updatenettatus');
        Route::any('refreshAllDetail',  [RegisterusersController::class,'refreshAllDetail'])->name('refreshAllDetail');
        Route::any('viewtransactions/{id}',  [RegisterusersController::class,'viewtransactions'])->name('viewtransactions');
        Route::any('deletetransactions/{id}',  [RegisterusersController::class,'deletetransactions'])->name('deletetransactions');
        Route::any('editpandetails/{id}',  [RegisterusersController::class,'editpandetails'])->name('editpandetails');
        Route::any('editbankdetails/{id}',  [RegisterusersController::class,'editbankdetails'])->name('editbankdetails');
        // for admin wallets//
        Route::any('adminwalletinfo',  [RegisterusersController::class,'adminwalletinfo'])->name('adminwalletinfo');
        Route::any('adminwalletaction', [RegisterusersController::class,'adminwalletaction'])->name('adminwalletaction');
        Route::any('addmoneyinwallet', [RegisterusersController::class,'addmoneyinwallet'])->name('addmoneyinwallet');
        //update urls //
        Route::any('updatepanurls', [RegisterusersController::class,'updatepanurls'])->name('');
        Route::any('/mainadmin/viewreferals/{id}', [RegisterusersController::class,'viewreferals'])->name('viewreferals');
        Route::any('/viewreferals_table', [RegisterusersController::class,'viewreferals_table'])->name('viewreferals_table');
        Route::post('updatests',[RegisterusersController::class,'updatests'])->name('');
        //end
        //offers//
        Route::any('addoffers', [OffersController::class,'addOffer'])->name('addoffers');
        Route::any('getOffers',[OffersController::class,'getOffers'])->name('getOffers');
        Route::any('popularoffers', [OffersController::class,'popular'])->name('popularoffers');
        Route::any('editoffers/{id}', [OffersController::class,'editoffer'])->name('editoffers');
        Route::any('vt_offerpromot', [OffersController::class,'view_table'])->name('vt_offerpromot');
        Route::any('deleteoffers/{id}', [OffersController::class,'deleteoffer'])->name('deleteoffers');
        Route::any('offerhistory', [OffersController::class,'offerhistory'])->name('offerhistory');
         //Deposit offers//
        Route::any('adddeposit', [DepositController::class,'adddeposit'])->name('adddeposit');
        Route::any('getdeposit', [DepositController::class,'getdeposit'])->name('getdeposit');
        Route::any('editdeposit/{id}', [DepositController::class,'editdeposit'])->name('editdeposit');
        Route::any('view_deposit', [DepositController::class,'view_table'])->name('view_deposit');
        Route::any('view_deposite_table', [DepositController::class,'@view_deposite_table'])->name('view_deposite_table');
        Route::any('depositreport', [DepositController::class,'depositreport'])->name('depositreport');
        Route::any('deletedeposit/{id}', [DepositController::class,'deletedeposit'])->name('deletedeposit');
        //end
        //QR Code
        Route::any('view-qr', [QrController::class,'view_qr'])->name('view-qr');
        Route::any('add-qr', [QrController::class,'add_qr'])->name('add-qr');
        Route::any('view-qr-edit/{id}', [QrController::class,'view_qr_edit'])->name('view-qr-edit');
        Route::any('update-qr/{id}', [QrController::class,'save_qr'])->name('update-qr');
        //end Qr Code

        // profit loss report start
        Route::any('gstreport', [AnalyticsController::class,'gstreport'])->name('gstreport');
        Route::any('paymnetInOut', [AnalyticsController::class,'paymnetInOut'])->name('paymnetInOut');
        Route::any('profitloss', [AnalyticsController::class,'profitloss'])->name('profitloss');
        Route::any('viewreferreport', [AnalyticsController::class,'viewreferreport'])->name('viewreferreport');
        Route::any('viewreferreporttable', [AnalyticsController::class,'viewreferreporttable'])->name('viewreferreporttable');
        Route::any('rmvfrmprftlos', [AnalyticsController::class,'rmvfrmprftloss'])->name('rmvfrmprftlos');
        Route::any('downloadgstreport', [AnalyticsController::class,'downloadgstreport'])->name('downloadgstreport');
        Route::any('rmvfrmgst', [AnalyticsController::class,'rmvfrmgst'])->name('rmvfrmgst');

         //extrafunding end
        Route::any('transaction_report', [AnalyticsController::class,'transaction_report'])->name('transaction_report');
        Route::any('viewprofit', [AnalyticsController::class,'viewprofite'])->name('viewprofit');
        Route::any('viewprofitetable', [AnalyticsController::class,'viewprofitetable'])->name('viewprofitetable');
        Route::any('viewcontestreport', [AnalyticsController::class,'viewcontestreport'])->name('viewcontestreport');
        Route::any('viewcontestreporttable', [AnalyticsController::class,'viewcontestreporttable'])->name('viewcontestreporttable');
        Route::any('viewreferreport', [AnalyticsController::class,'viewreferreport'])->name('viewreferreport');
        Route::any('viewreferreporttable', [AnalyticsController::class,'viewreferreporttable'])->name('viewreferreporttable');

        Route::any('downloadWinner/{id}', [MatchesController::class,'downloadWinner'])->name('matches.downloadWinner');
        Route::any('downloadWithdrawAmount', 'RegisterusersController@downloadWithdrawAmount')->middleware('auth');

        //Datamigrate
        Route::any('updatestates', [DatamigrateController::class, 'updatestates'])->name('updatestates');
        Route::any('importusers', [DatamigrateController::class, 'importusers'])->name('importusers');
        Route::any('importuserbalances', [DatamigrateController::class, 'importuserbalances'])->name('importuserbalances');
        Route::any('importpancard', [DatamigrateController::class, 'importpancard'])->name('importpancard');
        Route::any('importbank', [DatamigrateController::class, 'importbank'])->name('importbank');
        Route::any('importwithdraw', [DatamigrateController::class, 'importwithdraw'])->name('importwithdraw');
        Route::any('downloadwalletcsv', [DatamigrateController::class, 'downloadwalletcsv'])->name('downloadwalletcsv');

       //deduction controller
        Route::any('/deduction-findusers', [DeductionController::class,'findallusers'])->name('/deduction-findusers');
        Route::any('/deduction-deductmoney', [DeductionController::class,'deductmoney'])->name('/deduction-deductmoney');
        Route::any('/deduction-winningadjust', [DeductionController::class,'winningadjust'])->name('/deduction-winningadjust');
        Route::any('/deduction-deductnewmoney', [DeductionController::class,'deductnewmoney'])->name('/deduction-deductnewmoney');
 Route::any('/deduction-uploadmoneydeductcsv', [DeductionController::class,'uploadmoneydeductcsv'])->name('/deduction-uploadmoneydeductcsv');
        Route::any('/deduction-showusers', [DeductionController::class,'showusers'])->name('/deduction-showusers');
        Route::any('/deduction-downloadusers', [DeductionController::class,'downloadusers'])->name('/deduction-downloadusers');
        Route::any('/deduction-deductAllMoney', [DeductionController::class,'deductAllMoney'])->name('/deduction-deductAllMoney');
        Route::any('/amount-offer-table', [AmtofferController::class,'view_amtoffer_table'])->name('/amount-offer-table');
    //end

        // for push notifications//
        Route::any('pushnotifications', [NotificationController::class,'pushnotifications'])->name('pushnotifications');
        Route::any('smsnotification', [NotificationController::class,'smsnotifications'])->name('smsnotification');
        Route::any('emailnotifications', [NotificationController::class,'emailnotifications'])->name('emailnotifications');
        Route::any('/gnrtCstprft', [AnalyticsController::class,'gnrtCstprft'])->name('gnrtCstprft');
    });
    //general tabs
    Route::any('/general_tabs', [GeneralTabsController::class,'index'])->name('general-tabs');
    Route::any('/general_tabs_delete/{id}',  [GeneralTabsController::class,'delete'])->name('general-tabs-delete');
    //Payment Mode
    Route::any('/paymentmode',  [GeneralTabsController::class,'paymentmode'])->name('aupaymentmodeth');
    Route::any('/updatePaymentmode',  [GeneralTabsController::class,'updatePaymentmode'])->name('updatePaymentmode');
    Route::any('/forcelogout',  [GeneralTabsController::class,'forcelogout'])->name('forcelogout');
    //Referral System
    Route::any('/viewreferal', [ReferralController::class,'index'])->name('viewreferal');
    Route::any('/referalcreate', [ReferralController::class,'referalcreate'])->name('referalcreate');
    Route::delete('/referal/{referal}', [ReferralController::class,'destroy'])->name('referal.delete');
    Route::get('/referal/create', [ReferralController::class,'create'])->name('referal-create');
    Route::post('/referal/store', [ReferralController::class,'store'])->name('referal-store');
    // Referral System for Single User
    Route::any('/usersviewreferal',  [ReferralController::class,'users'])->name('usersviewreferal');
    Route::delete('/usersviewreferal/{referal}',  [ReferralController::class,'userdestroy'])->name('usersviewreferal-delete');
    Route::get('/referal/userrefcreate',  [ReferralController::class,'userrefcreate'])->name('referal-userrefcreate');
    Route::post('/referal/refstore',  [ReferralController::class,'refstore'])->name('referal-refstore');
    //Deposit Commission 
    Route::any('/forallusers',  [ReferralController::class,'forallusers'])->name('forallusers');
    Route::delete('/forallusers/{referal}',  [ReferralController::class,'affcommdestroy']);
    Route::any('/depositrefcreate',  [ReferralController::class,'depositrefcreate'])->name('depositrefcreate');
    Route::any('/affcommsave',  [ReferralController::class,'affcommsave'])->name('affcommsave');
      //Deposit Commission for single user
    Route::any('/foroneuser',  [ReferralController::class,'foroneuser'])->name('foroneuser');
    Route::any('/foroneuserdpstcomm',  [ReferralController::class,'foroneuserdpstcomm'])->name('foroneuserdpstcomm');
    Route::any('/foroneuserdpstcommdestroy/{id}',  [ReferralController::class,'foroneuserdpstcommdestroy'])->name('foroneuserdpstcommdestroy');
    Route::any('/foroneuserdpstcommsave',  [ReferralController::class,'foroneuserdpstcommsave'])->name('foroneuserdpstcommsave');

    //-------------Add Point Controller ---------------------//
    Route::any('/points', [AddpointController::class,'pointt'])->name('points');
    Route::any('/add_points',  [AddpointController::class,'add_pointt'])->name('add_points');
    // Slider list //
    Route::any('/silder/add-slider', [SliderController::class,'index'])->name('add-slider');
    Route::any('/silder/view-slider',  [SliderController::class,'view_slider'])->name('view-slide');
    Route::any('/silder/view_slider_table',  [SliderController::class,'view_slider_table'])->name('iew_slider_table');
    Route::any('/silder/update_slider/{id}/',  [SliderController::class,'update_slider'])->name('update_slider');
    Route::any('/silder/edit_slider/{id}/',  [SliderController::class,'edit_slider'])->name('edit_slider');
    Route::any('/silder/delete_slider/{id}/',  [SliderController::class,'delete_slider'])->name('delete_slider');
    Route::any('myexpert11/api/show_slider',  [SliderController::class,'show_slider']);

    //masterpassword
    Route::any('/action_fun', [MasterpasswordController::class,'action_fun'])->name('action_fun');
    Route::any('/view_page', [MasterpasswordController::class,'view_page'])->name('view_page');

    // for push notifications//
    Route::any('bannernotifications', [NotificationController::class,'bannernotifications'])->name('bannernotifications');
    Route::any('deletebanner/{id}',[NotificationController::class,'deletebanner'])->name('deletebanner');
    Route::any('/import', [NotificationController::class,'import'])->name('import');
    Route::any('bannernotificationsforfootball', 'Football\NotificationController@bannernotifications')->middleware('auth');
    //extrafunding end
    Route::any('extrafunding', [AnalyticsController::class,'extrafunding'])->name('extrafunding');
    Route::any('/exttrafundingreport_table', [AnalyticsController::class,'exttrafundingreport_table'])->name('exttrafundingreport_table');
    Route::any('/newexttrafundingreport_table', [AnalyticsController::class,'newexttrafundingreport_table'])->name('newexttrafundingreport_table');
    Route::any('/extrafundingreportdownload', [AnalyticsController::class,'extrafundingreportdownload'])->name('extrafundingreportdownload');
    //Register User
    Route::any('ajax/addtogrand', [ChallengesController::class,'addtogrand'])->name('addtogrand');
    Route::any('ajax/getusers',  [RegisterusersController::class,'getajaxusers'])->name('getusers');
    Route::any('/viewregisterusers_table',  [RegisterusersController::class,'viewregisteruserstable'])->name('viewregisterusers_table');
    Route::any('/silent_user',  [RegisterusersController::class,'silent_user'])->name('silent_user');
    Route::any('/viewsilentuserstable',  [RegisterusersController::class,'viewsilentuserstable'])->name('viewsilentuserstable');
    Route::any('/adminwalletinfotable',  [RegisterusersController::class,'adminwalletinfotable'])->name('adminwalletinfotable');
    Route::any('/verifybankaccount_table',  [RegisterusersController::class,'verifybankaccount_table'])->name('verifybankaccount-table');
    Route::any('/verifyneteller_table',  [RegisterusersController::class,'verifyneteller_table'])->name('verifyneteller-table');
    Route::any('/verifypan_table',  [RegisterusersController::class,'verifypan_table'])->name('verifypan-table');
    Route::any('/userswallet_table',  [RegisterusersController::class,'userswallet_table'])->name('userswallet-table');
    Route::any('/withdrawl_amount_table',  [RegisterusersController::class,'withdrawl_amount_table'])->name('withdrawl-amount-table');
    Route::any('/viewtransactions_table/{uid}', [RegisterusersController::class,'viewtransactions_table'])->name('viewtransactions-table');
    
    Route::any('/edituserprofile/{id}',  [RegisterusersController::class,'edituserprofile'])->name('edituserprofile');
    Route::any('/deleteUserTransaction/{id}',  [RegisterusersController::class,'deleteUserTransaction'])->name('deleteUserTransaction');
    Route::any('/updateuserprofile', [RegisterusersController::class,'updateuserprofile'])->name('updateuserprofile');
    //end
    //offer
    Route::any('/add_offerpromo', [Offer_promoController::class,'add'])->name('add_offerpromo');
    Route::any('/save_offerpromo', [Offer_promoController::class,'save'])->name('save_offerpromo');
    Route::any('/edit_offerpromo/{id}', [Offer_promoController::class,'edit'])->name('edit_offerpromo');
    Route::any('/update_offerpromo/{id}', [Offer_promoController::class,'update'])->name('update_offerpromo');
    Route::any('/view_offerpromo', [Offer_promoController::class,'view'])->name('view_offerpromo');
    Route::get('/vt_offerpromo', [Offer_promoController::class,'view_table'])->name('vt_offerpromo');
    Route::any('/deleted_offerpromo/{id}', [Offer_promoController::class,'deleted'])->name('deleted_offerpromo');

    Route::get('/myexpert11/api/offer_promo', [Offer_promoController::class,'get_offer_promo'])->name('myexpert11/api/offer_promo');
    //end
    //Autosupport
    Route::any('/add_autosupport', [AutosupportController::class,'add'])->name('add_autosupport');
    Route::any('/save_autosupport', [AutosupportController::class,'save'])->name('save_autosupport');
    Route::any('/edit_autosupport/{id}', [AutosupportController::class,'edit'])->name('edit_autosupport');
    Route::any('/update_autosupport/{id}', [AutosupportController::class,'update'])->name('update_autosupport');
    Route::any('/view_autosupport', [AutosupportController::class,'view'])->name('view_autosupport');
    Route::any('/vt_autosupport', [AutosupportController::class,'view_table'])->name('vt_autosupport');
    Route::any('/deleted_autosupport/{id}', [AutosupportController::class,'deleted'])->name('deleted_autosupport');
    Route::get('/myexpert11/api/auto_support', [AutosupportController::class,'get_autosupport'])->name('myexpert11/api/auto_support');
    //end
    //reffred
    Route::any('/reward_achievers_table', [ReferredController::class,'reward_achievers_table'])->name('reward_achievers_table');
    Route::any('/add_module', [ReferredController::class,'add_module'])->name('add_module');
    Route::any('/add_details', [ReferredController::class,'add_details'])->name('add_details');
    Route::any('/all_modules', [ReferredController::class,'all_referred_module'])->name('all_modules');
    Route::any('/edit_referral/{id}', [ReferredController::class,'edit_referral'])->name('edit_referral');
    Route::any('/delete_referral/{id}', [ReferredController::class,'delete_referral'])->name('delete_referral');
    Route::any('/delete_referral/{id}', [ReferredController::class,'update_details'])->name('delete_referral');
    Route::any('/changestatus/{id}/{status}', [ReferredController::class,'changestatus'])->name('changestatus');
    Route::any('/update_referral', [ReferredController::class,'reward_achievers'])->name('update_referral');
    Route::any('/all_referred_moduletable', [ReferredController::class,'all_referred_moduletable'])->name('all_referred_moduletable');
    //FAQ Module
    Route::any('/FAQ', [FaqController::class,'add_faq'])->name('FAQ');
    Route::any('/All_FQ', [FaqController::class,'all_faq'])->name('All_FQ');
    Route::any('/All_FAQ', [FaqController::class,'all_fq'])->name('All_FAQ');
    Route::any('/Add_page', [FaqController::class,'add_page'])->name('/Add_page');
    Route::any('/Edit/{id}', [FaqController::class,'edit_faq'])->name('/Edit');
    Route::any('/Delete/{id}', [FaqController::class,'delete_faq'])->name('/Delete');
    Route::any('/Edit_p/{id}', [FaqController::class,'edit_page'])->name('/Edit_p');
     //Review
    Route::any('/All_review', [ReviewController::class,'all_review'])->name('All_review');
    Route::any('/Approve_review/{id}', [ReviewController::class,'approve_review'])->name('Approve_review');
    Route::any('/show_review/{id}', [ReviewController::class,'show_review'])->name('show_review');
    Route::any('/reviews',[ReviewController::class,'all_review_table'])->name('all_review_table'); 
    // partner work//
    Route::any('/all_partner_request', [PartnerController::class,'view_partner_table'])->name('view_partner_table');
    Route::any('/all_partners', [PartnerController::class,'view_partner'])->name('/all_partners');
    Route::any('/all_partner', [PartnerController::class,'view_approved_partner_table'])->name('view_approved_partner_table');
    Route::any('/approve_partner/{id}', [PartnerController::class,'approve_partner'])->name('/approve_partner');
    Route::any('/show_partner/{id}',[PartnerController::class,'show_partner'])->name('/show_partner');
    Route::any('/all_my_partners', [PartnerController::class,'view_approved_partner'])->name('/all_my_partners');
    Route::any('/show_my_partner/{id}',[PartnerController::class,'show_approved_partner'])->name('/show_my_partner');
    Route::any('/reject_partner/{id}', [PartnerController::class,'reject_partner'])->name('/reject_partner');
    
    //Analytic
    Route::any('newgstreport', [AnalyticsController::class,'newgstreport'])->name('newgstreport');
    Route::any('/gstreport_table', [AnalyticsController::class,'gstreport_table'])->name('gstreport_table');
    Route::any('/profitloss_table', [AnalyticsController::class,'profitloss_table'])->name('profitloss_table');
    Route::any('/gst/uploadgstcsv', [AnalyticsController::class,'uploadgstcsv'])->name('gst/uploadgstcsv');
    Route::any('/gst/deleteGstCSV', [AnalyticsController::class,'deleteGstCSV'])->name('gst/deleteGstCSV');
    
    //end
    //amonut offer
    Route::any('amount_offer', [AmtofferController::class,'amtoffer'])->name('amount-offer');
    Route::any('amount_offer_table', [AmtofferController::class,'view_amtoffer_table'])->name('view_amtoffer_table');
    Route::any('add_amount_offer', [AmtofferController::class,'add_amtoffer'])->name('add-amount-offer');
    Route::any('edit_amount_offer/{id}', [AmtofferController::class,'edit_amtoffer'])->name('edit-amount-offer');
    Route::any('update_amount_offer/{id}', [AmtofferController::class,'update_amtoffer'])->name('update-amount-offer');
    Route::any('view_amount_offer', [AmtofferController::class,'view_amtoffer'])->name('view-amount-offer');
    Route::any('delete_amount_offer/{id}', [AmtofferController::class,'delete_amtoffer'])->name('delete-amount-offer');
    //Fund
    Route::any('/Via_Paytm',[FundController::class, 'paytm'])->name('Via-Paytm');  
    Route::any('/Via_Netbanking',[FundController::class, 'netbanking'])->name('Via-Netbanking');   
    Route::any('/Via_Card',[FundController::class, 'card'])->name('Via-Card');   
    Route::any('/Via_Upi',[FundController::class, 'upi'])->name('Via-Upi');    
    Route::any('/report',[FundController::class, 'report'])->name('report');   
    Route::any('/reporttable',[FundController::class, 'reporttable'])->name('reporttable'); 
    //end
    //offer
    //Route::any('offerhistory', [OffersController::class,'offerhistory'])->name('offerhistory');
    Route::any('myexpert11/api/offerget', [OffersController::class,'offerget'])->name('offerget');
   // Route::any('myexpert11/api/offerget', [OffersController::class,'offerget'])->name('offerget')
    //end 
    //Deposit offers//
    Route::any('myexpert11/api/offerget', [OffersController::class,'offerget'])->name('offerget');
    //Matches Controller
    Route::any('/orderupcomingmatch', [MatchesController::class,'orderupcomingmatch'])->name('all-orderupcomingmatch'); 
    Route::any('/orderdelete/{id}', [MatchesController::class,'orderdelete'])->name('orderdelete');
    //end
    //All matches routes
    Route::any('challenges/{matchkey}', [AllmatchesController::class, 'contests_table'])->name('challenges.key');
    Route::any('/alljoined/{id}', [AllmatchesController::class, 'joinedleaugestable'])->name('challenges.alljoined');
    Route::any('/deleteallpending', [AllmatchesController::class, 'deleteallpending'])->name('all.matches.deleteallpending');
    Route::any('/matchmapping', [AllmatchesController::class, 'matchmapping'])->name('all.matches.matchmapping');
    Route::any('/all_matches', [AllmatchesController::class, 'all_matches'])->name('all.matches.all_matches'); 
    Route::any('/all_matches_table', [AllmatchesController::class, 'all_matches_table'])->name('all.matches.all_matches_table');
    Route::any('/Joined_leauges/{matchkey}', [AllmatchesController::class, 'joinedleauges'])->name('all.matches.joinedleauges');

    //end
    //import matches
    Route::any('/seasonmatchimport', [CricketapiController::class, 'seasonmatchimport'])->name('matches.seasonmatchimport'); 
    Route::any('/thisseasonmatchimport', [CricketapiController::class, 'thisseasonmatchimport'])->name('matches.thisseasonmatchimport');
    //end
    //Playing controller
    Route::any('/updateplaying', [PlayingController::class, 'updateplaying11'])->name('playing.updateplaying11');  
    Route::any('/match_player1/{ii}/{key}',  [PlayingController::class, 'match_player1'])->name('playing.match_player1'); 
    Route::any('/match_player2/{ii}/{key}',  [PlayingController::class, 'match_player2'])->name('playing.match_player2'); 
    Route::any('/update_player1/{ii}/{key}', [PlayingController::class, 'upp1'])->name('playing.upp1');  
    Route::any('/update_player2/{ii}/{key}',  [PlayingController::class, 'upp2'])->name('playing.upp2');  
    Route::any('/launchplaying/{key}',  [PlayingController::class, 'launchplaying'])->name('playing.launchplaying'); 
    Route::any('/unlaunchplaying/{key}',  [PlayingController::class, 'unlaunchplaying'])->name('playing.unlaunchplaying'); 
    Route::any('/changeStartDate', [MatchesController::class, 'changeStartDate'])->name('matches.changeStartDate'); 
    Route::any('/PointStats_table/{matchkey}',[MatchesController::class, 'PointStats_table'])->name('matches.PointStats_table'); 
    Route::any('/batting_table/{matchkey}',[MatchesController::class, 'batting_table'])->name('matches.batting_table'); 
    Route::any('/bowler_table/{matchkey}', [MatchesController::class, 'bowler_table'])->name('matches.bowler_table');
    Route::any('/fielding_table/{matchkey}',[MatchesController::class, 'fielding_table'])->name('matches.fielding_table'); 
    Route::any('/team_table/{matchkey}', [MatchesController::class, 'team_table'])->name('matches.team_table');
    //end
    // contest catgeories //
    Route::any('contest', [ContestController::class, 'contest'])->name('contest.contest');  
    Route::any('add_contest_category', [ContestController::class, 'add_contest_category'])->name('contest.add_contest_category'); 
    Route::any('/contest_table/{id}',[ContestController::class, 'view_contest_category_table'])->name('contest.view_contest_category_table');
    Route::any('edit_contest_category/{id}',  [ContestController::class, 'edit_contest_category'])->name('contest.edit_contest_category'); 
    Route::any('update_contest_category/{id}', [ContestController::class, 'update_contest_category'])->name('contest.update_contest_category'); 
    Route::any('view_contest_category',  [ContestController::class, 'view_contest_category'])->name('contest.view_contest_category');
    Route::any('show_contest_category/{id}', [ContestController::class, 'show_contest_category'])->name('contest.show_contest_category'); 
    Route::any('delete_contest_category/{id}',  [ContestController::class, 'delete_contest_category'])->name('contest.delete_contest_category'); 
    //end
	Route::group(['prefix' => 'dashboard'], function(){
	//end	
        //Football Banner start
        Route::any('bannernotificationsforfootball', 'Football\NotificationController@bannernotifications');
        //Football Banner End
        
        Route::get('/series', [SeriesController::class, 'index'])->name('series.index');
        Route::get('/viewseries', [SeriesController::class, 'viewseries'])->name('series.viewseries');
        Route::get('/series/create',[SeriesController::class, 'create'])->name('series.create');
        Route::post('/series/store',[SeriesController::class, 'store'])->name('series.store'); 
        Route::get('/series/{series}/edit',[SeriesController::class, 'edit'])->name('series.edit'); 
        Route::post('/series/{series}',[SeriesController::class, 'update'])->name('series.update'); 
        Route::delete('/series/{series}',[SeriesController::class, 'destroy'])->name('series.destroy');
        Route::any('/updateseries-status/{series}/{status}',[SeriesController::class, 'updateseriesstatus'])->name('updateseries-status');
    
        //
        // State Url
        Route::get('/states',[StatesController::class, 'index'])->name('states.index');
        Route::get('/states/create',[StatesController::class, 'create'])->name('states.create'); 
        Route::post('/states/store',[StatesController::class, 'store'])->name('states.store'); 
        Route::get('/states/{states}/edit',[StatesController::class, 'edit'])->name('states.edit'); 
        Route::post('/states/{states}',[StatesController::class, 'update'])->name('states.update'); 
        Route::delete('/states/{states}', [StatesController::class, 'destroy'])->name('states.destroy');
    
    });
	Route::get('/Profile', [ProfileController::class, 'viewprofile'])->name('viewprofile');
	Route::any('/Update/{id}',[ProfileController::class, 'updateprofile'])->name('updateprofile');
	//change password
    Route::any('change_password', [ChangepasswordController::class, 'admin_changepassword'])->name('admin_changepassword');
    Route::any('change_password_action',[ChangepasswordController::class, 'changepassword_action'])->name('changepassword_action');
    Route::any('recovery_password', [ChangepasswordController::class, 'recovery_password'])->name('recovery_password');
    Route::any('recovery_password_act', [ChangepasswordController::class, 'recovery_password_action'])->name('recovery_password_action');
    //end
});
Route::get('/forgotPassword', [AdminLoginController::class, 'forgotPassword'])->name('forgotPassword');
Route::get('set-redis', [RedisController::class, 'set_redis']);
//testing Routes
Route::get('set-redis', [RedisController::class, 'set_redis']);


Route::get('check-api', [ApiCricketController::class, 'getMatches']);
//end

