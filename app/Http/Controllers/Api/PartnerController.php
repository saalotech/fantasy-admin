<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use Carbon\Carbon;
use Log;

class PartnerController extends Controller
{
    public function becomeapartner(Request $request)
    {
        if ($request->isMethod('post')) {
            $userid = $dtainsert['userid'] = $request->get('userid');
            $dataa = DB::table('partners')->where('userid', $userid)->select('email', 'status')->first();
            $i = 0;
            if (!empty($dataa)) {
                if ($dataa->status == 1) {
                    $Json[$i]['msg'] = 'You are already a partner with the Sports Inning.';
                    $Json[$i]['status'] = 1;
                } else {
                    $Json[$i]['msg'] = 'You have already submitted your request to become a partner.Please wait for our approval.';
                    $Json[$i]['status'] = 0;
                }
                return response()->json($Json);
            } else {
                $dataa = DB::table('registerusers')->where('id', $userid)->first();
                $name = $dtainsert['name'] = $request->get('companyname');
                $email = $dtainsert['email'] = $dataa->email;
                //$mobilenumber =  $dtainsert['number'] = $dataa->mobile;
                $dob = $dtainsert['dob'] = $request->get('dob');
                $description = $dtainsert['description'] = $request->get('description');
                $facebook = $dtainsert['facebook'] = $request->get('facebook');
                $youtube = $dtainsert['youtube'] = $request->get('youtube');
                $twitter = $dtainsert['twitter'] = $request->get('twitter');
                $instagram = $dtainsert['instagram'] = $request->get('instagram');
                $address = $dtainsert['address'] = $request->get('address');
                $city = $dtainsert['city'] = $request->get('city');
                $state = $dtainsert['state'] = $request->get('state');
                $country = $dtainsert['country'] = $request->get('country');
                $pincode = $dtainsert['pincode'] = $request->get('pincode');
                $website = $dtainsert['website'] = $request->get('website');
                $userid = $dtainsert['userid'] = $request->get('userid');
                $i = 0;
                $findinpartner = DB::table('partners')->where('userid', $dtainsert['userid'])->select('status')->first();
                // echo '<pre>';print_r($findinpartner);
                if (empty($findinpartner)) {
                    DB::table('partners')->insert($dtainsert);
                    $Json[$i]['msg'] = 'Your request to become a partner is successfully submitted. we will contact you soon';
                    $Json[$i]['status'] = 1;
                    return response()->json($Json);
                } else {
                    if ($findinpartner->status == 0) {
                        $Json[$i]['msg'] = 'Your request to become a partner is already sent, We will contact you soon.';
                        $Json[$i]['status'] = 0;
                        return response()->json($Json);
                    }
                    if ($findinpartner->status == 1) {
                        $Json[$i]['msg'] = 'Your request to become a partner is accepted successfully.';
                        $Json[$i]['status'] = 2;
                        return response()->json($Json);
                    }
                }
            }
        }
    }

    public function myPartnerStats(Request $request)
    {
        $input['userid'] = $userid = $request->user()->id;
        $findpartnercode = DB::table('registerusers')->where('id', $userid)->select('refercode', 'is_partner')->first();
        $i = 0;
        if ($findpartnercode->is_partner == 1) {
            //  $totalreferals = DB::table('partnersreferrals')->where('user_id',$userid)->get();
            $totalreferals = DB::table('registerusers')->where('refer_id', $userid)->get();
            $totaladedamount = DB::table('partners_referal_amount')->where('user_id', $userid)->select(DB::raw('sum(amount) as totaladdedcash'))->get();
            $totalcommission = DB::table('partners_referal_amount')->where('user_id', $userid)->select(DB::raw('sum(comission) as totalcommission'))->get();
            $Json[$i]['totaladedamount'] = $totaladedamount[0]->totaladdedcash;
            $Json[$i]['totalreferals'] = count($totalreferals);
            $Json[$i]['totalcommission'] = $totalcommission[0]->totalcommission;
            $Json[$i]['partnercode'] = $findpartnercode->refercode;
            $Json[$i]['status'] = 1;
        } else {
            $Json[$i]['status'] = 0;
        }
        return response()->json($Json);
    }

}
