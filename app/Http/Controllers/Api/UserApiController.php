<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

use App\Http\Controllers\CricketapiController;

use Hash;
use Auth,Validator,Response,DB;
use Carbon\Carbon;

//Resources
use App\Http\Resources\LoginResource;
//end

//Models
use App\Models\State;
use App\Models\RegisterUserTemp;
use App\Models\User;
use App\Models\TempUser;
use App\Models\Bank;
use App\Models\PanCard;
use App\Models\UserBalance;
use App\Models\Transaction;
use App\Models\BonusAmount;
use App\Models\Notification;
use App\Models\InterestEarn;
use App\Models\JoinedLeague;
use App\Models\FinalResult;
use App\Models\MatchChallenge;
use App\Models\JoinTeam;
use App\Models\Withdraw;
//end

class UserApiController extends Controller
{
    public function editProfile(Request $request)
    {
        $data = array();

        $id = $request->user()->id;

        $data['id'] = $id;

        $pan_data = $request->user();

        $user = $request->user();

        if (isset($request->team)) {
            if ($request->team !== $user->team) {

                $checkteam = User::where('team', 'like', $request->team)->select('id')->first();

                if (!empty($checkteam)) {

                    return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Team name already exist"]);

                    die;
                } else {

                    if ($user->is_team_updated === 1) {
                        return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "You cannot change team name twice"]);
                        die;
                    } else {
                        $data['is_team_updated'] = 1;
                        $data['team'] = $teamname = str_replace(" ", "", $request->team);
                    }
                }
            }
        }


        if (isset($request->email)) {


            if ($request->email !== $user->email) {

                $checkEmailUpdated = User::where('id', $id)->first();
                if ($checkEmailUpdated->is_email_updated == 1) {


                    return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Email can update only once"]);

                    die;
                }


                $checkEmail = User::where('email', '=', $request->email)
                    ->select('id')->first();


                if (!empty($checkEmail)) {

                    return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Email already exists"]);

                    die;
                } else {

                    $otp = rand(100000, 999999);
                    $data['email_verify'] = 0;
                    $data['email'] = $request->email;
                    $data['email_code'] = $otp;
                    $data['is_email_updated'] = 1;

                    MailController::sendVerificationMailOnRegister($request->email, $otp);
                }
            }
        }

        $data['dob'] = $request->dob;

        $data['gender'] = $request->gender;

        $data['address'] = $request->address;

        $data['city'] = $request->city;

        if (isset($request->mobile)) {

            $data['mobile'] = $request->mobile;
        }

        $data['state'] = $request->state;

        $data['country'] = $request->country;

        $data['pincode'] = $request->pincode;

        $data['username'] = str_replace(' ', '', $request->username);

        $restrictarray = ['madar', 'bhosadi', 'bhosd', 'aand', 'jhaant', 'jhant', 'fuck', 'chut', 'chod', 'gand', 'gaand', 'choot', 'faad', 'loda', 'Lauda', 'maar', '*fuck*', '*chut*', '*chod*', '*gand*', '*gaand*', '*choot*', '*faad*', '*loda*', '*Lauda*', '*maar*'];

        if (in_array($data['username'], $restrictarray)) {

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "You cannot use offensive/abusive words."]);

            die;
        }

        foreach ($restrictarray as $raray) {

            if (strpos(strtolower($data['username']), $raray) !== false) {

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "You cannot use offensive/abusive words."]);

                die;
            }
        }

        if (!is_null($pan_data)) {

            if ($pan_data->pan_verify != 1) {

                $data['username'] = $request->username;
            }
        } else {

            $data['username'] = $request->username;
        }



        if (!is_null($user)) {

            User::where('id', $id)->update($data);

            return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Updated successfully."]);
        }

        return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Could not Update."]);

        die;
    }
    //update profile Image
    public function updateProfileImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }

    }
    public function allVerify(Request $request)
    {
        $id = $request->user()->id;

        $userdata = $request->user();

        $msgg['mobile_verify'] = $userdata->mobile_verify;

        $msgg['email_verify'] = $userdata->email_verify;

        $msgg['bank_verify'] = $userdata->bank_verify;

        $msgg['pan_verify'] = $userdata->pan_verify;



        if ($msgg['pan_verify'] == config('global.PAN_SUBMITTED_BUT_NOT_VERIFIED')) {

            $pan_data = PanCard::where('userid', $id)->first();

            if (!empty($pan_data)) {

                $msgg['pan_data']['pan_holder_name'] = $pan_data->pan_name;

                $msgg['pan_data']['pan_number'] = $pan_data->pan_number;

                $msgg['pan_data']['pan_dob'] = $pan_data->pan_dob;

                $msgg['pan_data']['pan_image'] = $pan_data->image;
            }
        }



        if ($msgg['bank_verify'] == config('global.BANK_SUBMITTED_BUT_NOT_VERIFIED')) {

            $bank_data = Bank::where('userid', $id)->first();

            if (!empty($bank_data)) {

                $msgg['bank_data']['account_number'] = $bank_data->accno;

                $msgg['bank_data']['name'] = $bank_data->ac_holder_name;

                $msgg['bank_data']['ifsc'] = $bank_data->ifsc;

                $msgg['bank_data']['bankname'] = $bank_data->bankname;

                $msgg['bank_data']['bank_branch'] = $bank_data->bankbranch;

                $msgg['bank_data']['state'] = $bank_data->state;

                $msgg['bank_data']['bank_image'] = $bank_data->image;
            }
        }

        if ($msgg['pan_verify'] == config('global.PAN_REJECTED')) {

            $findreason = PanCard::where('userid', $request->id)->select('comment')->first();

            if (!is_null($findreason)) {

                $msgg['pan_comment'] = $findreason->comment;
            }
            $msgg['pan_number'] = '';
        }

        if ($msgg['bank_verify'] == config('global.BANK_REJECTED')) {

            $findreason = Bank::where('userid', $request->id)->select('comment')->first();

            if (!is_null($findreason)) {

                $msgg['bank_comment'] = $findreason->comment;
            }
            $msgg['bank_number'] = '';
        }

        $user_email = "";
        $user_mobile = "";
        $user_pan = "";
        $user_bank = "";


        $user_email = $userdata->email;
        $user_mobile = $userdata->mobile;

        $db_pan = PanCard::where('userid', $id)->whereIn('status', array(1, 0))->first();
        $db_bank = Bank::where('userid', $id)->whereIn('status', array(1, 0))->first();

        if (!empty($db_pan)) {
            $user_pan = $db_pan->pan_number;
        }

        if (!empty($db_bank)) {
            $user_bank = $db_bank->accno;
        }

        $msgg['email'] = $user_email;
        $msgg['mobile'] = $user_mobile;
        $msgg['pan_number'] = $user_pan;
        $msgg['bank_number'] = $user_bank;



        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $msgg]);

        die;
    }
    public function seebankdetails(Request $request)
    {
        $id = $request->user()->id;

        $JSON = array();

        $pancarddetails = Bank::where('userid', $id)->whereIn('status', array(1, 0))->first();

        if (!empty($pancarddetails)) {

            $JSON[0]['accno'] = $pancarddetails->accno;

            $JSON[0]['ifsc'] = strtoupper($pancarddetails->ifsc);

            $JSON[0]['bankname'] = strtoupper($pancarddetails->bankname);
            $JSON[0]['ac_holder_name'] = '';

            $JSON[0]['bankbranch'] = strtoupper($pancarddetails->bankbranch);

            $JSON[0]['state'] = strtoupper($pancarddetails->state);

            $JSON[0]['image'] = $pancarddetails->image;

            $ext = pathinfo($JSON[0]['image'], PATHINFO_EXTENSION);

            if ($ext == 'pdf') {

                $JSON[0]['imagetype'] = 'pdf';
            } else {

                $JSON[0]['imagetype'] = 'image';
            }

            $JSON[0]['imagetype'] = $ext;

            $userdata = $request->user();

            $JSON[0]['status'] = $userdata->bank_verify;
        } else {

            $userdata = $request->user();

            $JSON[0]['status'] = $userdata->bank_verify;
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $JSON]);

        die;
    }
    public function seePanDetails(Request $request)
    {
        $id = $request->user()->id;

        $JSON = array();

        $pancarddetails = PanCard::where('userid', $id)->first();

        if (!empty($pancarddetails)) {

            $JSON['panname'] = strtoupper($pancarddetails->pan_name);

            $JSON['pannumber'] = strtoupper($pancarddetails->pan_number);

            $JSON['pandob'] = date('d M ,Y', strtotime($pancarddetails->pan_dob));

            $JSON['image'] = $pancarddetails->image;

            $ext = pathinfo($JSON['image'], PATHINFO_EXTENSION);

            if ($ext == 'pdf') {

                $JSON['imagetype'] = 'pdf';
            } else {

                $JSON['imagetype'] = 'image';
            }

            $JSON['imagetype'] = $ext;

            $userdata = $request->user();



            $JSON['status'] = $userdata->pan_verify;
        } else {

            $userdata = $request->user();

            $JSON['panname'] = "";

            $JSON['pannumber'] = "";

            $JSON['pandob'] = "";

            $JSON['image'] = "";

            $ext = "";


            if ($ext == 'pdf') {

                $JSON['imagetype'] = "";
            } else {

                $JSON['imagetype'] = "";
            }

            $JSON['imagetype'] = "";

            $userdata = $request->user();

            $JSON['status'] = $userdata->pan_verify;
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $JSON]);

        die;
    }
    public function updateteamname(Request $request)
    {
        $userid = $request->user()->id;

        $user_refer_code = $request->user_refer_code;

        $udate['team'] = $teamname = str_replace(" ", "", $request->teamname);

        $restrictarray = array();

        $restrictarray = ['madar', 'bhosadi', 'bhosd', 'aand', 'jhaant', 'jhant', 'fuck', 'chut', 'chod', 'gand', 'gaand', 'choot', 'faad', 'loda', 'Lauda', 'maar', '*fuck*', '*chut*', '*chod*', '*gand*', '*gaand*', '*choot*', '*faad*', '*loda*', '*Lauda*', '*maar*'];

        if (in_array($udate['team'], $restrictarray)) {

            $Json[0]['status'] = "You cannot use offensive/abusive words";

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['status'], "result" => ""]);

            die;
        }

        foreach ($restrictarray as $raray) {

            if (strpos(strtolower($udate['team']), $raray) !== false) {

                $Json[0]['status'] = "You cannot use offensive/abusive words";

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['status'], "result" => ""]);

                die;
            }
        }

        if (!isset($udate['team']) || empty($udate['team']) || is_null($udate['team'])) {

            $Json[0]['status'] = "Please fill team name.";

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['status'], "result" => ""]);

            die;
        }

        if (isset($request->state)) {

            $udate['state'] = $state = $request->state;
        }

        $checkteam = User::where('team', 'like', $teamname)->select('id')->first();

        if (!empty($checkteam)) {

            $Json[0]['status'] = "Team name already exist";

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['status'], "result" => ""]);

            die;
        } else {

            if ($userid == "") {

                $Json[0]['status'] = "Could not update";

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['status'], "result" => ""]);

                die;
            } else {

                if ($user_refer_code != "") {

                    $is_code_exist = RegisterUser::where('refercode', $user_refer_code)->first();

                    if (!empty($is_code_exist)) {

                        $find_user = $request->user();
                        if ($find_user->refer_id == 0) {

                            $data['refer_id'] = $is_code_exist->id;
                            RegisterUser::where('id', $userid)->update($data);
                            $find_user = $request->user();

                            if ($find_user->email_verify == 1) {
                                $referId = $is_code_exist->id;

                                if ($is_code_exist->refer_to_join != 1) {
                                    $refer_bal = UserBalance::where('user_id', $referId)->first();
                                    // $bns_amt['bonus']=$refer_bal->bonus + 50;
                                    $bns_amt['bonus'] = $refer_bal->bonus + 500;
                                    UserBalance::where('user_id', $referId)->update($bns_amt);
                                    $trans = new Transaction();
                                    $ins_tran['userid'] = $referId;
                                    $ins_tran['refer_id'] = $userid;
                                    $ins_tran['transaction_id'] = 'Royal11-Refer-' . time();

                                    $ins_tran['type'] = 'Refer Bonus';

                                    $ins_tran['transaction_by'] = 'Royal11';

                                    $ins_tran['paymentstatus'] = config('global.CONFIRMED');

                                    $ins_tran['total_available_amt'] = $refer_bal->winning + $refer_bal->balance + $refer_bal->bonus;

                                    $ins_tran['bal_bonus_amt'] = $refer_bal->bonus;

                                    //$ins_tran['bonus_amt'] = 50;
                                    $ins_tran['bonus_amt'] = 500;

                                    $ins_tran['amount'] = 500;
                                    //$ins_tran['amount'] = 50;

                                    $trans->insert($ins_tran);
                                }
                            }


                            //$scratch = new ScratchCard();
                            // $scratch->refercode = $is_code_exist->refercode;
                            // $scratch->user_id = $is_code_exist->id;
                            // $scratch->active = 1;
                            // $scratch->refer_id = $is_code_exist->id;
                            // $scratch->is_scratched = 0;
                            // $scratch->save();
                        }
                    } else {
                        return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Refer code invalid.", "result" => ""]);
                    }
                }
                $udate['is_new_user']  = 1;
                User::where('id', $userid)->update($udate);
                $find_user = User::where('id', $userid)->first();
                // $count_signup_bonu=0;
                $count_signup_bonu = Transaction::where('userid', $userid)->where('type', 'Signup Bonus')->count();

                if ($find_user->email_verify == 1 && $count_signup_bonu < 1 && $find_user->signup_bonus_received == 0) {
                    $findExists = UserBalance::where('user_id', $userid)->first();
                    if (empty($findExists)) {

                        $usbData['user_id'] = $userid;
                        UserBalance::insert($usbData);
                    }
                    $userbalanse = UserBalance::where('user_id', $userid)->first();
                    $user_bns_amt['bonus'] = $userbalanse->bonus + 250;
                    // $user_bns_amt['bonus']=$userbalanse->bonus + 25;
                    UserBalance::where('user_id', $userid)->update($user_bns_amt);


                    $trans_bonus = new Transaction();
                    $ins_tran_bonus['userid'] = $userid;
                    $ins_tran_bonus['refer_id'] = 0;
                    $ins_tran_bonus['transaction_id'] = 'Royal11-SIGNUP-' . time();
                    $ins_tran_bonus['type'] = 'Signup Bonus';
                    //$ins_tran_bonus['type'] = 'Verfiy Email & Mobile No Bonus';
                    $ins_tran_bonus['transaction_by'] = 'Royal11';
                    $ins_tran_bonus['paymentstatus'] = config('global.CONFIRMED');
                    $ins_tran_bonus['total_available_amt'] = $userbalanse->winning + $userbalanse->balance + $userbalanse->bonus;
                    $ins_tran_bonus['bal_bonus_amt'] = $userbalanse->bonus;
                    // $ins_tran_bonus['bonus_amt'] = 25;
                    $ins_tran_bonus['bonus_amt'] = 250;
                    // $ins_tran_bonus['amount'] = 25;
                    $ins_tran_bonus['amount'] = 250;
                    $trans_bonus->insert($ins_tran_bonus);

                    $count_bonus = 0;
                    $count_bonus = Transaction::where('userid', $find_user->id)
                        ->where('type', 'Signup Bonus')->count();
                    if ($count_bonus > 1) {
                        $upJOINBonus['signupbonus'] = 1;
                        $upJOINBonus['signup_bonus_received'] = 1;
                        User::where('id', $userid)->update($upJOINBonus);
                    }
                }




                //added maz for signup bonus
                $userbalance = UserBalance::where('user_id', $userid)->first();
                $bonus = 0;
                if (empty($userbalance)) {
                    $user_bal =  UserBalance::create([

                        'user_id' => $userid,

                        'refer_id' => @$is_code_exist->id ? $is_code_exist->id : 0,

                        'balance' => config('global.INITIAL_BALANCE_ZERO'),

                        'winning' => config('global.INITIAL_BALANCE_ZERO'),

                        'bonus' => $bonus

                    ]);
                }
                $userbalance = UserBalance::where('user_id', $userid)->first();

                $bonus_amount_db = BonusAmount::where('type', 'SIGN_UP_BONUS_AMOUNT')->first();
                $SIGN_UP_BONUS_AMOUNT = @$bonus_amount_db->price;


                if (!is_null($userbalance)) {

                    // $userbalance->bonus = $userbalance->bonus + $SIGN_UP_BONUS_AMOUNT;
                    //bonus will be given when user will go through from all verification
                    $userbalance->save();
                }

                $get_user_bal = UserBalance::where('user_id', $userid)->first();

                $random = rand(1000000, 999999999);

                //Entry for bonus to the new user account

                $trans = new Transaction();

                $ins_tran['userid'] = $get_user_bal->user_id;

                $ins_tran['transaction_id'] = 'Royal11-SIGNUP-' . $random;

                $ins_tran['type'] = config('global.SIGN_UP_BONUS_STMT');

                $ins_tran['transaction_by'] = 'Royal11';

                $ins_tran['paymentstatus'] = config('global.CONFIRMED');

                $ins_tran['total_available_amt'] = $get_user_bal->winning + $get_user_bal->balance + $get_user_bal->bonus;

                $ins_tran['bal_bonus_amt'] = $get_user_bal->bonus;

                $ins_tran['bonus_amt'] = $SIGN_UP_BONUS_AMOUNT;

                $ins_tran['amount'] = $SIGN_UP_BONUS_AMOUNT;
                //it will give when user verify all verification
                // $trans->insert($ins_tran);

                User::where('id', $userid)->update($udate);
                //end added for signup bonus

                $Json[0]['status'] = "Team Name Updated Successfully";
            }
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => $Json[0]['status'], "result" => ""]);

        die;
    }
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'oldpassword' => 'required',
            'newpassword' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $user = $request->user();

        if ($user->password == "") {
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "You are logged in from social account, So please reset your password.", "result" => ""]);
        }

        if (Hash::check($request->oldpassword, $user->password)) {

            $user->fill([

                'password' => Hash::make($request->newpassword)

            ])->save();

            return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Password changed.", "result" => ""]);
        } else {

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Old password not correct.", "result" => ""]);
        }

    }
    public function usernotifications(Request $request)
    {
        $userid = $request->user()->id;

        $currentdate = $this->getDateCommon();
        $todaynotifications = Notification::select(DB::raw('CONCAT(UCASE(LEFT(title, 1)),LCASE(SUBSTRING(title, 2))) as title'))
            // ->whereDate('notifications.created_at','=',$currentdate)

            ->where('userid', $userid)->orderBy('id', 'DESC')->select('title', 'created_at')->get();


        Notification::where('userid', $userid)->where('seen', 0)->update(['seen' => 1]);
        $countnotifications = Notification::where('seen', 0)->where('userid', $userid)->count();



        if (is_null($todaynotifications)) {

            Notification::where('userid', $userid)->first()->fill([

                'seen' => 1

            ])->save();
        }



        $Json = array();

        if (!empty($todaynotifications)) {

            $Json = $todaynotifications;
        } else {

            $Json = array();
        }

        $previousnotifications = Notification::

            // whereDate('notifications.created_at','<',$currentdate)->

            orderBy('id', 'DESC')->where('userid', $userid)->limit(100)->select('title', 'created_at')->get();

        // print_r($previousnotifications);die;

        if (!is_null($previousnotifications)) {

            $Json = $previousnotifications;
        } else {

            $Json = array();
        }

        if (empty($Json)) {

            $return = array();
        } else {

            $return = json_decode(json_encode($Json), true);
        }



        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $return]);

        die;
    }
    public function getDateCommon()
    {
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');

        return $date;
    }
    public function getTotalInterestEarned(Request $request)
    {
        $totalData = InterestEarn::get();
        $totalData = DB::table("extra_wallet_transaction_average")->where("user_id", $request->user()->id)->select("amount as total_available", "interest_amount as amount", DB::raw("DATE_FORMAT(avg_date, '%d-%m-%Y') as created_at"))->orderBY('id', 'DESC')
            ->get();
        $totalEarned = DB::table("extra_wallet_transaction_average")->where("user_id", $request->user()->id)->sum('interest_amount');
        // $totalData = array();
        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $totalData, "total_earned" => $totalEarned]);
    }
    public function myPlayHistory(Request $request)
    {
        $userId = $request->user()->id;
        $Json['total_match_play'] = $this->total_match_play($userId);
        $Json['total_league_play'] = $this->total_league_play($userId);
        $Json['total_contest_win'] = $this->total_contest_win($userId);
        $Json['total_winning'] = number_format((float)$this->total_winning($userId), 2, '.', '');
        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $Json]);

        die;
    }
    public function joinByCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'getcode' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $invitecode = $request->getcode;
        $user_id = $request->user()->id;
        $get_match_key = JoinedLeague::where('refercode', $invitecode)->first();



        if (isset($get_match_key)) {

            $matchkey = $get_match_key->matchkey;
        } else {

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Invalid code."]);

            die;
        }

        $findchallenge = JoinedLeague::join('matchchallenges', 'matchchallenges.id', '=', 'joinedleauges.challengeid')->where('joinedleauges.matchkey', $matchkey)->where('joinedleauges.refercode', $invitecode)->select('matchchallenges.status', 'matchchallenges.entryfee', 'matchchallenges.marathon', 'matchchallenges.series_id', 'joinedleauges.*')->first();

        if (!empty($findchallenge)) {

            $joinedchll = JoinedLeague::where('challengeid', $findchallenge->challengeid)->where('userid', $user_id)->select('id')->first();

            if (!empty($joinedchll)) {

                $Json[0]['message'] = 'Already used';

                $Json[0]['marathon'] = 0;

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "result" => $Json]);
            } else {

                if ($findchallenge->status == 'closed') {

                    $Json[0]['message'] = 'Contest closed';

                    // $Json[0]['challengeid'] = 938521;

                    // $Json[0]['entryfee'] = 0;

                    $Json[0]['marathon'] = 0;

                    return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "result" => $Json]);
                } else {

                    $Json[0]['message'] = 'Challenge opened';

                    $Json[0]['challengeid'] = $findchallenge->challengeid;

                    $Json[0]['entryfee'] = $findchallenge->entryfee;

                    $Json[0]['marathon'] = 0;

                    return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => $Json[0]['message'], "result" => $Json]);
                }
            }
        } else {

            $Json[0]['message'] = 'Invalid code';

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => $Json[0]['message'], "result" => $Json]);
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => $Json[0]['message'], "result" => $Json]);

        die;
    }

    public function findJoinTeam(Request $request)
    {
        $matchkey = $request->matchkey;

        $userid = $request->user()->id;

        if (isset($request->challenge_id)) {

            $challenge_id = $request->challenge_id;

            $matchkey_row = MatchChallenge::where('id', $challenge_id)->first();

            $matchkey = $matchkey_row->matchkey;
        }

        $findjointeam = JoinTeam::where('matchkey', $request->matchkey)->where('userid', $request->user_id)->orderBy('teamnumber', 'ASC')->select('id', 'teamnumber')->get();

        $Json = array();

        if (!empty($findjointeam)) {

            $i = 0;

            foreach ($findjointeam as $jointeam) {

                $Json[$i]['teamnumber'] = $jointeam->teamnumber;

                $Json[$i]['teamid'] = $jointeam->id;

                $i++;
            }
        }

        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $Json]);

        die;
    }
    public function myusablebalance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'challengeid' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $challengeid = $request->challengeid;

        $userid = $request->user()->id;



        $userbalances = UserBalance::where('user_id', $userid)->first();

        $findchallengedetails = MatchChallenge::where('id', $challengeid)->select('matchchallenges.entryfee', 'matchchallenges.maximum_user', 'matchchallenges.matchkey', 'matchchallenges.bonus', 'matchchallenges.bonus_precent', 'matchchallenges.marathon', 'matchchallenges.is_private', 'matchchallenges.grand')->first();

        if($findchallengedetails)
        {
            $is_bonus = @$findchallengedetails->bonus;
        
            $findusablebalance = ($findchallengedetails->entryfee * $findchallengedetails->bonus_precent) / 100;
        
            if ($findchallengedetails->bonus == 1) {
    
                if ($findusablebalance > $userbalances->bonus) {
    
                    $findusablebonus = $userbalances->bonus;
                } else {
    
                    $findusablebonus = $findusablebalance;
                }
            } else {
    
                $findusablebonus = 0;
            }
            $marathon = $findchallengedetails->marathon;
        }else{
            $findusablebonus = 0;
            $is_bonus = 0;
            $marathon = 0;
        }



        $findtotalbalance =  $userbalances->winning + $userbalances->balance + $userbalances->royal_cash;



        $Json[0]['usertotalbalance'] = number_format((float)$findtotalbalance, 2, '.', '');

        $Json[0]['usablebalance'] = number_format((float)$findusablebonus, 2, '.', '');

        $Json[0]['marathon'] = intval($marathon);

        $Json[0]['is_bonus'] = intval($is_bonus);



        return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => $Json]);

        die;
    }
    public function editEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $data = array();

        $id = $request->user()->id;

        $data['id'] = $request->user()->id;

        $user = User::where('id', '=', $id)->first();
        if (isset($request->email)) {
            // if($request->email !== $user->email){

            $checkEmail = User::where('email', '=', $request->email)
                ->where('email_verify', '=', 1)
                ->select('id')->first();

            if (!empty($checkEmail)) {

                return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Email already exist"]);

                die;
            } else {

                $otp = rand(100000, 999999);
                $data['email_verify'] = 0;
                $data['email'] = $request->email;
                $data['email_code'] = $otp;



                // MailController::sendVerificationMailOnRegister($request->email);
                if (isset($request->versionCode) && $request->versionCode <= 11) {
                } else {
                    // MailController::sendVerificationMailOnRegisterOTP($request->email,$email_code);
                    // MailController::sendVerificationMailOnRegisterOTP($request->email,$otp);

                }

                $user = User::where('id', $id)->first();
                if (!is_null($user)) {

                    if ($user->is_email_updated === 0) {
                        $data['is_email_updated'] = 1;
                        User::where('id', $id)->update($data);

                        return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Please Check your mail for otp"]);
                    } else {
                        return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Email can change only once."]);
                    }
                } else {
                    return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Could not Update."]);
                }
            }
           
        } else {
            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Please Enter Email!"]);
        }
    }

    public function verifyEmailOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|digits_between:6,6',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $user = $request->user();
        if ($user->email_code == $request->otp) {
            $user->email_code = "";
            $user->email_verify = 1;
            $user->save();

            return Response::json(["status" => config('global.STATUS_SUCCESS'), "message" => "Email Verified.", "result" => new LoginResource($user)]);
            die;
        } else {

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "Otp mismatch."]);
            die;
        }

    }

    public function referBonusList(Request $request)
    {
        if (isset($request->page)) {
            $request->page = $request->page + 1;
        }
       
        $user_id = $request->user()->id;
        $total_amount = 0;
        $userdata = array();
     

        if (isset($request->search_text) && !empty($request->search_text)) {
            $json = User::where('refer_id', $user_id)
                ->where('team', 'LIKE', '%' . $request->search_text . '%')
                ->select('id', 'team as email', 'team as username')->orderBy('id', 'DESC')->paginate(20, ['*'], 'page', $request->page)->toArray();
        } else {
            $json = User::where('refer_id', $user_id)

                ->select('id', 'team as email', 'team as username')->orderBy('id', 'DESC')->paginate(20, ['*'], 'page', $request->page)->toArray();
        }

        $total_pages = $json['last_page'] - 1;
        $ids = array();

        if (count($json['data'])) {

            foreach ($json['data'] as $j) {

                $ids[] = $j['id'];
            }
        }

        if (!empty($ids)) {
            $userdata = Transaction::whereIn('refer_id', $ids)->select(DB::raw('SUM(amount) as amount'), 'userid', 'refer_id')->groupBy('refer_id')->get();
            // exit();
            $users = array();

            if (count($userdata)) {

                foreach ($userdata as $key => $value) {

                    $users[$value->refer_id] = $value->amount;
                }
            }
        }
        $refer_ids = array();
        foreach ($userdata as $u) {

            $refer_ids[] = $u->refer_id;
        }

        $i = 0;
        $referbonuTotal = DB::table('league_refer_bonus')->where('refer_id', $user_id)->select(DB::raw('SUM(amount) as amount'))->first();
        // $total_amount =  ;

        $json_total = User::where('refer_id', $user_id)->select('id', 'team as email', 'team as username')->orderBy('id', 'DESC')->get();
        $ids_total = array();

        foreach ($json_total as $j_t) {

            $ids_total[] = $j_t->id;
        }
        // var_dump($ids_total);exit;
        $userdata_total = Transaction::whereIn('refer_id', $ids_total)->select(DB::raw('SUM(amount) as amount'), 'userid', 'refer_id')->first();

        // var_dump($referbonuTotal->amount);
        // var_dump($userdata_total->amount);exit;
        // foreach($json_total as $usesr){
        $total_amount =  $referbonuTotal->amount + $userdata_total->amount;
        // }
        foreach ($json['data'] as $user) {

            $referbonu = array();
            $referbonu = DB::table('league_refer_bonus')->where('refer_id', $user_id)->where('user_id', @$json['data'][$i]['id'])->select(DB::raw('SUM(amount) as amount'))->first();

            // echo "<pre>"; print_r($referbonu); exit;
            // $userdata = Transaction::where('refer_id',$user->id)->sum('amount');
            if (!empty($refer_ids)) {

                if (in_array(@$json['data'][$i]['id'], $refer_ids)) {
                    $json['data'][$i]['name'] = $user['username'];

                    // $json[$i]['email'] = $userdata->email;

                    $amount = 0;

                    if (isset($users) && isset($users[$user['id']])) {

                        $amount = $users[$user['id']];
                    }

                    $json['data'][$i]['Amount'] = (int)(number_format((float)@$amount, 2, '.', '') ? (int)number_format((float)@$amount, 2, '.', '')  : "0");
                    // $json['data'][$i]['Amount'] = $json['data'][$i]['Amount'];
                    $json['data'][$i]['Amount'] = (int)round($json['data'][$i]['Amount'] + $referbonu->amount, 2);
                    // $total_amount += (int)round($json['data'][$i]['Amount'],2);
                    $json['data'][$i]['Amount'] = number_format((float)@$json['data'][$i]['Amount'], 2);
                } else {

                    $json['data'][$i]['name'] = $user['username'];
                    $json['data'][$i]['Amount'] = 0;
                }
            } else {
                $json['data'][$i]['name'] = $user['username'];
                $json['data'][$i]['Amount'] = 0 + $referbonu->amount;
                $json['data'][$i]['Amount'] = number_format((float)@$json['data'][$i]['Amount'], 2);
            }

            // $json[$i]['userid'] = $userdata->id;

            $i++;
        }



        $total_user = User::where('refer_id', $user_id)->count();


        //"total_user"=>1, "total_amount" => 1,

        // $items = $items instanceof Collection ? $items : Collection::make($items);
        $total_amount = number_format((float)@$total_amount, 2, '.', '');
        return Response::json(["status" => config('global.STATUS_SUCCESS'), "total_user" => $total_user, "total_amount" => $total_amount, "total_pages" => $total_pages, "result" => $json['data']]);

        die;
    }
    public function mytransaction(Request $request)
    {
        $page = isset($request->page) ? $request->page : 1;

        $user_id = $request->user()->id;

        $page_limit = 5000;

        $finduserdetails = $request->user();

        $findlastow = Transaction::orderBy('transactions.id', 'desc')->leftjoin('matchchallenges', 'matchchallenges.id', '=', 'transactions.challengeid')->leftjoin('listmatches', 'listmatches.matchkey', '=', 'matchchallenges.matchkey')->leftjoin('series', 'listmatches.series', '=', 'series.id')->leftjoin('teams as t1', 't1.id', '=', 'listmatches.team1')->leftjoin('teams as t2', 't2.id', '=', 'listmatches.team2')->select('transactions.id', 'transactions.transaction_by', 'listmatches.start_date', 'transactions.type', 'transactions.challengeid', 'transactions.amount', 'transactions.created', 'transactions.created_at', 'transactions.paymentstatus', 'transactions.total_available_amt', 'transactions.transaction_id', 'matchchallenges.win_amount', 'listmatches.name', 't1.team_key as team1key', 'series.name as seriesname', 't2.team_key as team2key')->where('userid', $user_id)->where('paymentstatus', '!=', config('global.PENDING'))->skip(($page - 1) * $page_limit)->paginate($page_limit);

        // print_r($findlastow); exit;

        $trans = json_decode(json_encode($findlastow), true);

        $current_page = $trans['current_page'];

        $per_page = $trans['per_page'];

        $total_page = floor($trans['total'] / $page_limit);



        if (count($findlastow)) {

            $i = 0;

            foreach ($findlastow as $val) {

                $Json[$i]['id'] = $val->id;

                $Json[$i]['transaction_by'] = $val->transaction_by;

                if ($val->transaction_by == config('global.WALLET')) {

                    $Json[$i]['deduct_amount'] =  number_format((float)$val->amount, 2, '.', '');

                    $Json[$i]['add_amount'] = '0';
                } else {

                    $Json[$i]['add_amount'] =  number_format((float)$val->amount, 2, '.', '');

                    $Json[$i]['deduct_amount'] = '0';
                }

                $Json[$i]['amount'] =  number_format((float)$val->amount, 2, '.', '');

                $Json[$i]['paymentstatus'] = $val->paymentstatus;

                $Json[$i]['available'] = number_format((float)$val->total_available_amt, 2, '.', '');

                $Json[$i]['transaction_id'] = $val->transaction_id;

                // $val->challengeid;die;

                if ($val->challengeid != 0 && $val->seriesid == 0) {

                    // $matchchallenge = MatchChallenge::where('id',$val->challengeid)->select('id','matchkey','name','win_amount')->first();

                    // if(!empty($val)) {

                    // $thismatch = ListMatch::where('matchkey',$matchchallenge->matchkey)->select('id','matchkey','short_name','title','start_date','team1','team2')->select('t1.short_name as team1key','t2.short_name as team2key','series.name as seriesname','listmatches.name','listmatches.start_date','listmatches.format')->first();

                    ///   star   ///

                    //print_r($thismatch);die;

                    if (!empty($val)) {

                        $Json[$i]['tour'] = $val->team1key . ' VS ' . $val->team2key;

                        $Json[$i]['matchname'] = $val->team1key . ' VS ' . $val->team2key . ' (' . $val->seriesname . ')';

                        $Json[$i]['date'] = $val->start_date;

                        if ($val->name != "") {

                            $Json[$i]['challengename'] = $val->name;
                        } else {

                            $Json[$i]['challengename'] = 'Win-' . $val->win_amount;
                        }
                    }

                    // }

                }



                if ($val->type == config('global.ADD_FUND')) {

                    $typevalue = 'Cash Added';
                } else if ($val->type == 'challenge joining fee' || $val->type == 'contest joining fee') {

                    $typevalue = 'Contest Joining Fee';

                    if (!empty($Json[$i]['matchname'])) {

                        $typevalue .= ' For ' . $Json[$i]['matchname'];
                    }

                    if (!empty($Json[$i]['challengename'])) {

                        $typevalue .= ' ' . $Json[$i]['challengename'];
                    }

                    echo $typevalue;
                } else if ($val->type == 'Refund amount') {

                    $typevalue = 'Contest Joining Fee Refund';
                } else if ($val->type == 'Refund amount') {

                    $typevalue = 'Contest Joining Fee Refund';
                } else if ($val->type == 'Challenge Winning Amount' || $val->type == 'Contest Winning Amount') {

                    $typevalue = 'Contest Winning Amount';

                    if (!empty($Json[$i]['matchname'])) {

                        $typevalue .= ' For ' . $Json[$i]['matchname'];
                    }

                    if (!empty($Json[$i]['challengename'])) {

                        $typevalue .= ' ' . $Json[$i]['challengename'];
                    }
                } else {

                    $typevalue = $val->type;
                }

                $Json[$i]['transaction_type'] = ucwords($typevalue);



                if ($val->seriesid != 0) {

                    $findseries = Series::where('id', $val->seriesid)->select('*')->first();

                    $findmarathonchallenge = Marathon::where('series', $val->seriesid)->where('id', $val->challengeid)->select('name', 'win_amount')->first();

                    if (!empty($findseries)) {

                        $Json[$i]['tour'] = ucwords($findseries->name);

                        $Json[$i]['matchname'] = ucwords($findseries->name);

                        $Json[$i]['date'] = "";

                        if (!empty($findmarathonchallenge)) {

                            if ($findmarathonchallenge->name != "") {

                                $Json[$i]['challengename'] = $findmarathonchallenge->name;
                            } else {

                                $Json[$i]['challengename'] = 'Win-' . $findmarathonchallenge->win_amount;
                            }
                        }
                    }
                }

                if ($finduserdetails->team != "") {

                    $Json[$i]['teamname'] = $finduserdetails->team;
                } else {

                    $Json[$i]['teamname'] = $finduserdetails->email;
                }

                if ($finduserdetails->username != "") {

                    $Json[$i]['username'] = $finduserdetails->username;
                }

                // $Json[$i]['created'] = date('d-m-Y H:i:s', strtotime('+0 minutes', strtotime($val->created_at)));
                $Json[$i]['created'] = date('Y-m-d H:i:s', strtotime('+0 minutes', strtotime($val->created_at)));

                $JsonFinal[] = $Json[$i];

                $i++;
            }



            return Response::json(["status" => config('global.STATUS_SUCCESS'), "result" => ["data" => $JsonFinal, "current_page" => $current_page, "per_page" => $per_page, "total" => $total_page]]);
            die;
        } else {

            $JsonFinal = array();

            return Response::json(["status" => config('global.STATUS_FAILURE'), "message" => "No transactions found.", "result" => ["data" => $JsonFinal, "current_page" => $current_page, "per_page" => $per_page, "total" => $total_page]]);
            die;

            die;
        }
    }
    public function requestWithdraw(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_type' => 'required',
            'amount' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all()[0];
            return response([
                    'status' => config('global.STATUS_FAILURE'),
                    'message' => $error
            ], 401);
        }
        $user_id = $userid = $request->user()->id;

        $amount = $request->amount;

        $data['user_id'] = $user_id;

        $data['amount'] = $amount;

        $type = $request->payment_type;

        if ($type == 'bank') {
            $msgg['msg'] = "Please first complete your verification process.";
            $msgg['status'] = 3;
            $msgg['amount'] = 0;
            $msgg['wining'] = 0;
            $this->bank_withdraw($user_id, $amount);
        } else if ($type == 'bank_instant') {
            $chgs = 10;
            $deducted_amount = $amount - $chgs;
            $this->bank_instant_withdraw($user_id, $deducted_amount, $chgs);
        } else if ($type == 'paytm_instant') {

            $amount = $request->amount;
            $chgs = round($amount * 1.99 / 100, 2);
            $chgs = round($chgs * 118 / 100, 2);
            $deducted_amount = $amount - $chgs;

            $msgg['msg'] = "Paytm Withdrawl is disabled.";

            $msgg['status'] = 0;

            $msgg['amount'] = 0;

            $msgg['wining'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
            // $this->paytm_instant_withdraw($user_id, $deducted_amount , $chgs);

        } else if ($type == 'paytm') {

            // $amount = $request->amount;
            // $chgs = round($amount * 1.99 / 100, 2);
            // $chgs = round($chgs * 118 / 100 , 2);
            // $deducted_amount = $amount - $chgs;

            $msgg['msg'] = "Paytm Withdrawl is disabled.";

            $msgg['status'] = 0;

            $msgg['amount'] = 0;

            $msgg['wining'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;

            // $this->paytm_withdraw($user_id,$amount);

        } else {
            $this->bank_withdraw($user_id, $amount);
        }

    }

    //common function
    public static function bank_instant_withdraw($user_id = 0, $amount = 0, $chgs)
    {

        $data['user_id'] = $userid = $user_id;

        $data['amount'] = $amount;

        $data['type'] = 'bank';

        $wordlist = DB::table('withdraw')->get();

        $wordCount = count($wordlist) + 1;

        $data['withdraw_request_id'] = 'WD-' . $user_id . '-' . $wordCount;

        $data['created'] = date('Y-m-d H:i:s');

        $findverification = DB::table('registerusers')->where('activation_status', '!=', 'deactivated')->where('id', $user_id)->first();

        if (empty($findverification)) {

            $msgg['msg'] = "There is some error please login again.";

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
        }

        if (!empty($findverification)) {

            if ($findverification->mobile_verify != 1 || $findverification->email_verify != 1) {

                $msgg['msg'] = "Please first complete your verification process.";

                $msgg['status'] = 3;

                $msgg['amount'] = 0;

                $msgg['wining'] = 0;

                echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
                die;
            }



            if (($findverification->pan_verify != 1 || $findverification->bank_verify != 1) && $data['type'] == 'bank') {

                $msgg['msg'] = "Please first complete your verification process.";

                $msgg['status'] = 3;

                $msgg['amount'] = 0;

                $msgg['wining'] = 0;

                echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
                die;
            }
        }

        if ($amount < 100) {

            $msgg['msg'] = "Withdrawl amount should be greater than 100";

            $msgg['status'] = 0;

            $msgg['amount'] = 0;

            $msgg['wining'] = 0;


            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
        }



        // if($user_id!=3682) {

        if ($amount > 10000) {

            $msgg['msg'] = "Withdrawl amount should be less than 2000";

            $msgg['status'] = 0;

            $msgg['amount'] = 0;

            $msgg['wining'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
        }

        // }



        // if($amount > 10000) {

        //  $amount = $amount * 68 / 100;

        // }


        $today_date = date('Y-m-d');
        // $check_multi_request = DB::table('withdraw')->whereIn('status',array(0,3,4))->where('type','bank')->where('user_id', $user_id)->where('created','LIKE',$today_date)->first();
        $check_multi_request = DB::table('withdraw')->where('status', '!=', '-1')->where('user_id', $user_id)->where('created', 'like', '%' . $today_date . '%')->first();



        if (!empty($check_multi_request)) {

            $msgg['msg'] = "Multiple withdraw request cannot be done on same day.";

            $msgg['status'] = 0;

            $msgg['amount'] = 0;

            $msgg['wining'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;

            // echo json_encode(array('status' => 0, 'msg' => 'Multiple withdraw request cannot be done.','amount' => 0, "winning" => 0)); exit;

        }



        $today_date = date('Y-m-d H:i:s');

        $today_date = date('Y-m-d H:i:s', strtotime('-24 hours', strtotime($today_date)));

        /*$check_time_request = DB::table('withdraw')->where('created','>',$today_date)->where('user_id', $user_id)->where('type','bank')->where('status','!=',-1)->first();

                if(!empty($check_time_request)&& $user_id !=717142) {

                  $msgg['msg'] = "Multiple withdrawal cannot proceed on same day try after 24 hrs.";

              $msgg['status'] = 0;

              $msgg['amount'] = 0;

              $msgg['wining'] = 0;



              // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

              echo json_encode(array("status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg));die;

                  // echo json_encode(array('status' => 'error', 'message' => 'Multiple withdrawal cannot proceed on same day try after 24 hrs.'));

                 //    exit;

                }*/



        $bal_bonus_amt = 0;
        $bal_win_amt = 0;
        $bal_fund_amt = 0;
        $total_available_amt = 0;

        $findlastow = DB::table('userbalances')->where('user_id', $user_id)->first();

        if (!empty($findlastow)) {

            // $balance = $findlastow->balance+$findlastow->winning;

            $balance = $findlastow->winning;

            if ($balance >= $amount) {

                $bal_fund_amt = $findlastow->balance;

                $bal_win_amt = $findlastow->winning;

                $bal_bonus_amt = $findlastow->bonus;

                $dataq['winning'] = $balance - $amount;

                DB::table('userbalances')->where('id', $findlastow->id)->update($dataq);

                $data['type'] = 'bank';
                $data['is_instant'] = 1;
                $data['status'] = 9;

                $withdraw_insert_id = DB::table('withdraw')->insertGetId($data);

                $total_available_amt = $findlastow->balance + $dataq['winning'] + $findlastow->bonus;

                $notificationdata['userid'] = $userid;

                $notificationdata['title'] = 'Request For Withdraw amount rs. ' . $amount;

                DB::table('notifications')->insert($notificationdata);

                //push notifications//

                $titleget = 'Withdraw Request!';

                //Helpers::sendnotification($titleget,$notificationdata['title'],'',$userid);

                //end push notifications//

                $transactionsdata['userid'] = $userid;

                $transactionsdata['type'] = 'Amount Withdrawn';

                $transactionsdata['transaction_id'] = $data['withdraw_request_id'];

                $transactionsdata['transaction_by'] = 'wallet';

                $transactionsdata['amount'] = $amount;

                $transactionsdata['paymentstatus'] = 'confirmed';

                $transactionsdata['withdraw_amt'] = $amount;

                $transactionsdata['bal_fund_amt'] = $bal_fund_amt;

                $transactionsdata['bal_win_amt'] = $dataq['winning'];

                $transactionsdata['bal_bonus_amt'] = $bal_bonus_amt;

                $transactionsdata['cons_win'] = $amount;

                $transactionsdata['total_available_amt'] = $total_available_amt;

                DB::table('transactions')->insert($transactionsdata);

                $tranid = time();

                $chgs_transactionsdata['userid'] = $userid;

                $chgs_transactionsdata['type'] = 'Instant Withdraw Charges';

                $chgs_transactionsdata['transaction_id'] =  'ROYAL11-WDIC-' . $tranid . '-' . $userid;

                $chgs_transactionsdata['transaction_by'] = 'wallet';

                $chgs_transactionsdata['amount'] = $chgs;

                $chgs_transactionsdata['paymentstatus'] = 'confirmed';

                $chgs_transactionsdata['withdraw_amt'] = $chgs;

                $chgs_transactionsdata['bal_fund_amt'] = $bal_fund_amt;

                $chgs_transactionsdata['bal_win_amt'] = $dataq['winning'] - $chgs;

                $chgs_transactionsdata['bal_bonus_amt'] = $bal_bonus_amt;

                $chgs_transactionsdata['cons_win'] = $chgs;

                $total_available_amt = $chgs_transactionsdata['bal_fund_amt'] + $chgs_transactionsdata['bal_win_amt'] + $chgs_transactionsdata['bal_bonus_amt'];

                $chgs_transactionsdata['total_available_amt'] = $total_available_amt;

                DB::table('transactions')->insert($chgs_transactionsdata);
                //echo 1; exit;

                if (0) {



                    $withdraw_update_data['approved_date'] = date('Y-m-d');

                    $withdraw_update_data['status'] = 9;
                    $withdraw_update_data['is_instant'] = 1;

                    DB::table('withdraw')->where('id', $withdraw_insert_id)->update($withdraw_update_data);



                    $tdata['paymentstatus'] = 'confirmed';

                    //$tdata['created'] = $findtransactiondate->created;

                    $findtransactiondetails  = DB::table('transactions')->where('transaction_id', $data['withdraw_request_id'])->update($tdata);



                    $notificationdata['userid'] = $user_id;

                    $notificationdata['title'] = 'Request For Withdraw amount rs. ' . $amount . ' successfully approved';

                    DB::table('notifications')->insert($notificationdata);

                    //push notifications//

                    $titleget = 'Withdraw successfull!';

                    Helpers::sendnotification($titleget, $notificationdata['title'], '', $user_id);



                    $msgg['msg'] = "Your request for  withdrawl amount of Rs " . $amount . " is successful. Please check your account.";

                    $msgg['status'] = 1;

                    $msgg['amount'] = $total_available_amt - $amount;

                    $msgg['wining'] = $bal_win_amt - $amount;

                    // return Response::json(["status"=> STATUS_SUCCESS,"message"=>$msgg['msg'],"result"=>$msgg]);die;

                    echo json_encode(array("status" => config('global.STATUS_SUCCESS'), "message" => $msgg['msg'], "result" => $msgg));
                    die;

                    //end push notifications//

                } else {

                    if (1) {

                        $notificationdata['userid'] = $user_id;

                        $notificationdata['title'] = 'Request For Withdraw amount rs. ' . $amount;

                        DB::table('notifications')->insert($notificationdata);

                        //push notifications//

                        $titleget = 'Withdraw Request!';

                        //Helpers::sendnotification($titleget,$notificationdata['title'],'',$user_id);



                        $msgg['msg'] = "Your request for  withdrawl amount of Rs " . $amount . " is sent successfully. You will  get  it in 24 hours";

                        $msgg['status'] = 1;

                        $msgg['amount'] = $total_available_amt - $amount;

                        $msgg['wining'] = $bal_win_amt - $amount;

                        // return Response::json(["status"=> STATUS_SUCCESS,"message"=>$msgg['msg'],"result"=>$msgg]);die;

                        echo json_encode(array("status" => config('global.STATUS_SUCCESS'), "message" => $msgg['msg'], "result" => $msgg));
                        die;
                    }
                }
            } else {

                $msgg['msg'] = "You can withdraw only " . $balance . " rupees.";

                $msgg['status'] = 0;

                $msgg['amount'] = 0;

                $msgg['wining'] = 0;

                // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

                echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
                die;
            }
        } else {

            $msgg['msg'] = "Invalid user id.";

            $msgg['status'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
        }
    }
    public static function bank_withdraw($user_id = 0, $amount = 0)
    {

        $data['user_id'] = $userid = $user_id;
        $data['amount'] = $amount;
        $data['type'] = 'bank';
        $wordlist = Withdraw::count();
        $wordCount = $wordlist + 1;
        $data['withdraw_request_id'] = 'WD-' . $user_id . '-' . $wordCount;
        $data['created'] = date('Y-m-d H:i:s');
        $findverification = User::where('activation_status', '!=', 'deactivated')->where('id', $user_id)->first();

        if (empty($findverification)) {

            $msgg['msg'] = "There is some error please login again.";

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
        }

        if (!empty($findverification)) {

            if ($findverification->mobile_verify != 1 || $findverification->email_verify != 1) {

                $msgg['msg'] = "Please first complete your verification process.";

                $msgg['status'] = 3;

                $msgg['amount'] = 0;

                $msgg['wining'] = 0;

                // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

                echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
                die;
            }



            if (($findverification->pan_verify != 1 || $findverification->bank_verify != 1) && $data['type'] == 'bank') {

                $msgg['msg'] = "Please first complete your verification process.";

                $msgg['status'] = 3;

                $msgg['amount'] = 0;

                $msgg['wining'] = 0;

                // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

                echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
                die;
            }
        }

        if ($amount < 100) {

            $msgg['msg'] = "Withdrawl amount should be greater than 100";

            $msgg['status'] = 0;

            $msgg['amount'] = 0;

            $msgg['wining'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
        }



        // if($user_id!=3682) {

        if ($amount > 200000) {

            $msgg['msg'] = "Withdrawl amount should be less than 200000";

            $msgg['status'] = 0;

            $msgg['amount'] = 0;

            $msgg['wining'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
        }

        // }



        // if($amount > 10000) {

        //  $amount = $amount * 68 / 100;

        // }


        $today_date = date('Y-m-d');
        // $check_multi_request = DB::table('withdraw')->whereIn('status',array(0,3,4))->where('type','bank')->where('user_id', $user_id)->where('created','LIKE',$today_date)->first();
        $check_multi_request = DB::table('withdraw')->where('status', '!=', '-1')->where('user_id', $user_id)->where('created', 'like', '%' . $today_date . '%')->first();



        if (!empty($check_multi_request)) {

            $msgg['msg'] = "Multiple withdraw request cannot be done on same day.";

            $msgg['status'] = 0;

            $msgg['amount'] = 0;

            $msgg['wining'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;

            // echo json_encode(array('status' => 0, 'msg' => 'Multiple withdraw request cannot be done.','amount' => 0, "winning" => 0)); exit;

        }



        $today_date = date('Y-m-d H:i:s');

        $today_date = date('Y-m-d H:i:s', strtotime('-24 hours', strtotime($today_date)));

        /*$check_time_request = DB::table('withdraw')->where('created','>',$today_date)->where('user_id', $user_id)->where('type','bank')->where('status','!=',-1)->first();

            if(!empty($check_time_request)&& $user_id !=717142) {

              $msgg['msg'] = "Multiple withdrawal cannot proceed on same day try after 24 hrs.";

          $msgg['status'] = 0;

          $msgg['amount'] = 0;

          $msgg['wining'] = 0;



          // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

          echo json_encode(array("status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg));die;

              // echo json_encode(array('status' => 'error', 'message' => 'Multiple withdrawal cannot proceed on same day try after 24 hrs.'));

             //    exit;

            }*/



        $bal_bonus_amt = 0;
        $bal_win_amt = 0;
        $bal_fund_amt = 0;
        $total_available_amt = 0;

        $findlastow = DB::table('userbalances')->where('user_id', $user_id)->first();

        if (!empty($findlastow)) {

            // $balance = $findlastow->balance+$findlastow->winning;

            $balance = $findlastow->winning;

            if ($balance >= $amount) {

                $bal_fund_amt = $findlastow->balance;

                $bal_win_amt = $findlastow->winning;

                $bal_bonus_amt = $findlastow->bonus;

                $dataq['winning'] = $balance - $amount;

                DB::table('userbalances')->where('id', $findlastow->id)->update($dataq);

                $data['type'] = 'bank';

                $data['status'] = 0;

                $withdraw_insert_id = DB::table('withdraw')->insertGetId($data);

                $total_available_amt = $findlastow->balance + $dataq['winning'] + $findlastow->bonus;

                $notificationdata['userid'] = $userid;

                $notificationdata['title'] = 'Request For Withdraw amount rs. ' . $amount;

                DB::table('notifications')->insert($notificationdata);

                //push notifications//

                $titleget = 'Withdraw Request!';

                //Helpers::sendnotification($titleget,$notificationdata['title'],'',$userid);

                //end push notifications//

                $transactionsdata['userid'] = $userid;

                $transactionsdata['type'] = 'Amount Withdrawn';

                $transactionsdata['transaction_id'] = $data['withdraw_request_id'];

                $transactionsdata['transaction_by'] = 'wallet';

                $transactionsdata['amount'] = $amount;

                $transactionsdata['paymentstatus'] = 'confirmed';

                $transactionsdata['withdraw_amt'] = $amount;



                $transactionsdata['bal_fund_amt'] = $bal_fund_amt;

                $transactionsdata['bal_win_amt'] = $dataq['winning'];

                $transactionsdata['bal_bonus_amt'] = $bal_bonus_amt;

                $transactionsdata['cons_win'] = $amount;

                $transactionsdata['total_available_amt'] = $total_available_amt;

                DB::table('transactions')->insert($transactionsdata);

                //echo 1; exit;

                if (0) {



                    $withdraw_update_data['approved_date'] = date('Y-m-d');

                    $withdraw_update_data['status'] = 1;

                    DB::table('withdraw')->where('id', $withdraw_insert_id)->update($withdraw_update_data);



                    $tdata['paymentstatus'] = 'confirmed';

                    //$tdata['created'] = $findtransactiondate->created;

                    $findtransactiondetails  = DB::table('transactions')->where('transaction_id', $data['withdraw_request_id'])->update($tdata);



                    $notificationdata['userid'] = $user_id;

                    $notificationdata['title'] = 'Request For Withdraw amount rs. ' . $amount . ' successfully approved';

                    DB::table('notifications')->insert($notificationdata);

                    //push notifications//

                    $titleget = 'Withdraw successfull!';

                    Helpers::sendnotification($titleget, $notificationdata['title'], '', $user_id);



                    $msgg['msg'] = "Your request for  withdrawl amount of Rs " . $amount . " is successful. Please check your account.";

                    $msgg['status'] = 1;

                    $msgg['amount'] = $total_available_amt - $amount;

                    $msgg['wining'] = $bal_win_amt - $amount;

                    // return Response::json(["status"=> STATUS_SUCCESS,"message"=>$msgg['msg'],"result"=>$msgg]);die;

                    echo json_encode(array("status" => config('global.STATUS_SUCCESS'), "message" => $msgg['msg'], "result" => $msgg));
                    die;

                    //end push notifications//

                } else {

                    if (1) {

                        $notificationdata['userid'] = $user_id;

                        $notificationdata['title'] = 'Request For Withdraw amount rs. ' . $amount;

                        DB::table('notifications')->insert($notificationdata);

                        //push notifications//

                        $titleget = 'Withdraw Request!';

                        //Helpers::sendnotification($titleget,$notificationdata['title'],'',$user_id);



                        $msgg['msg'] = "Your request for  withdrawl amount of Rs " . $amount . " is sent successfully. You will  get  it in 24 hours";

                        $msgg['status'] = 1;

                        $msgg['amount'] = $total_available_amt - $amount;

                        $msgg['wining'] = $bal_win_amt - $amount;

                        // return Response::json(["status"=> STATUS_SUCCESS,"message"=>$msgg['msg'],"result"=>$msgg]);die;

                        echo json_encode(array("status" => config('global.STATUS_SUCCESS'), "message" => $msgg['msg'], "result" => $msgg));
                        die;
                    }
                }
            } else {

                $msgg['msg'] = "You can withdraw only " . $balance . " rupees.";

                $msgg['status'] = 0;

                $msgg['amount'] = 0;

                $msgg['wining'] = 0;

                // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

                echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
                die;
            }
        } else {

            $msgg['msg'] = "Invalid user id.";

            $msgg['status'] = 0;

            // return Response::json(["status"=> STATUS_FAILURE,"message"=>$msgg['msg'],"result"=>$msgg]);die;

            echo json_encode(array("status" => config('global.STATUS_FAILURE'), "message" => $msgg['msg'], "result" => $msgg));
            die;
        }
    }

    public function total_match_play($user_id)
    {

        $total = JoinedLeague::join('listmatches', 'joinedleauges.matchkey', '=', 'listmatches.matchkey')->join('matchchallenges', 'joinedleauges.challengeid', '=', 'matchchallenges.id')->where('matchchallenges.status', '!=', 'canceled')->where('userid', $user_id)->groupBy('joinedleauges.matchkey')->get();

        return count($total);
    }

    public function total_league_play($user_id)
    {

        $total = JoinedLeague::join('matchchallenges', 'joinedleauges.challengeid', '=', 'matchchallenges.id')->where('matchchallenges.status', '!=', 'canceled')->where('userid', $user_id)->groupBy('challengeid')->get();

        return count($total);
    }

    public function total_contest_win($user_id)
    {

        $total = FinalResult::where('userid', $user_id)->groupBy('challengeid')->get();

        return count($total);
    }

    public function total_winning($user_id)
    {

        $total = FinalResult::where('userid', $user_id)->sum('amount');

        return $total;
    }
}
