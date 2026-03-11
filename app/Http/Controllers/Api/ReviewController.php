<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;



use App\Helpers\Helpers;
use DB;
use Carbon\Carbon;
use Log;

class ReviewController extends Controller
{
    public function site_review(Request $request)
    {
        $variable1 = "site_review";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $total = DB::table('reviews')->where('status','approved')->sum('rate');
        $total_review =DB::table('reviews')->where('status','approved')->count();
        if($total_review>0){
            $number=$total/$total_review;
        }else{
            $number = 0;
        }
        $final_rating=number_format((float)$number, 1, '.', '');
        $avg=0;
        if(0.5 > $final_rating){
            $avg=0;
        }else if(0.5 <= $final_rating && 1.0 > $final_rating){
            $avg=0.5;
        }else if(1.0 <= $final_rating && 1.5 > $final_rating){
            $avg=1;
        }elseif(1.5 <= $final_rating && 2.0 > $final_rating){
            $avg=1.5;
        }elseif(2.0 <= $final_rating && 2.5 > $final_rating){
            $avg=2;
        }elseif(2.5 <= $final_rating && 3.0 > $final_rating){
            $avg=2.5;
        }elseif(3.0 <= $final_rating && 3.5 > $final_rating){
            $avg=3;
        }elseif(3.5 <= $final_rating && 4.0 > $final_rating){
            $avg=3.5;
        }elseif(4.0 <= $final_rating && 4.5 > $final_rating){
            $avg=4;
        }elseif(4.5 <= $final_rating && 5.0 > $final_rating){
            $avg=4.5;
        }elseif(5.0 == $final_rating ){
            $avg=5;
        }

        $json[0]['avr_rate'] = $avg;
        $json[0]['total_review'] = $total_review;
        $json[0]['photo_review'] = DB::table('reviews')->where('status','approved')->where('image','!=','')->count();
        $json[0]['video_review'] = DB::table('reviews')->where('status','approved')->where('youtube','!=','')->count();
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($json);
        die;
    }

    public function allreviews(Request $request)
    {
        $variable1 = "allreviews";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        $data['userid'] = $userid = $request->user()->id;
        $geturl = $this->geturl();

        $findallreviews = DB::table('reviews')
            ->join('registerusers', 'registerusers.id', '=', 'reviews.userid')
            ->where('status', 'approved')
            ->orderBy('created_at', 'DESC')
            ->select('registerusers.team', 'registerusers.image as userimage', 'reviews.*')
            ->get();

        $Json = array();
        $i = 0;
        $userno = 0;
        if (!empty($findallreviews)) {
            foreach ($findallreviews as $review) {
                $Json[$i]['team'] = $review->team;
                $Json[$i]['rate'] = $review->rate;
                $Json[$i]['userid'] = $review->userid;
                if ($review->userid == $userid) {
                    $userno++;
                    $Json[$i]['userno'] = $userno;
                } else {
                    $Json[$i]['userno'] = 0;
                }
                $Json[$i]['review'] = $review->review;
                $Json[$i]['created_at'] = date('D M Y H:i', strtotime($review->created_at));
                if ($review->image != "") {
                    $Json[$i]['image'] = $geturl . 'uploads/reviews/' . $review->image;
                } else {
                    $Json[$i]['image'] = "";
                }
                if ($review->userimage != "") {
                    $Json[$i]['userimage'] = $review->userimage;
                } else {
                    $Json[$i]['userimage'] = $geturl . 'images/user.jpg';
                }
                if ($review->youtube != "") {
                    $video_id = explode("?v=", $review->youtube);
                    if (isset($video_id[1])) {
                        $video_id = $video_id[1];
                    } else {
                        $video_id = explode("/", $review->youtube);
                        $countarray = count($video_id);
                        $video_id = $video_id[$countarray - 1];
                    }
                    $Json[$i]['youtube'] = $video_id;
                } else {
                    $Json[$i]['youtube'] = "";
                }
                $i++;
            }
            $Json = $this->multid_sort($Json, 'userno');
        }
        $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
        return response()->json($Json);
    }

    public function addreviewsandroid(Request $request)
    {
        $variable1 = "addreviewsandroid";
        $variable2 = Carbon::now();
        $userid = $request->user()->id;
        Log::info('API Name:- '. $variable1);
        Log::info('API Start Time:- '. $variable2);
        Log::info('User ID:- '. $userid);
        if ($request->isMethod('post')) {
            $data['userid'] = $userid = $request->get('user_id');
            $data['rate'] = $rate = $request->get('rate');
            $data['review'] = $review = $request->get('review');
            $data['youtube'] = $youtubelink = $request->get('youtubelink');
            if (isset($_FILES['file'])) {
                $file[] = $_FILES['file'];
                $destinationPath = 'uploads/reviews';
                $dir = '/uploads/reviews/';
                $valid_formats = array("jpg", "jpeg", "png", "gif", "zip", "bmp", "JPG");
                if (!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION), $valid_formats)) {
                    $msgg['status'] = 0;
                    $msgg['msg'] = 'Invalid image';
                    return response()->json($msgg);
                }
                foreach ($file as $image) {
                    $imageName = 'reviewimage-' . time() . '.' . pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                    $tmpName = $image['tmp_name'];
                    $array[] = $imageName;
                    move_uploaded_file($image['tmp_name'], dirname(dirname(dirname(dirname(__FILE__)))) . $dir . $imageName);
                    $resi = 'uploads/reviews/' . $imageName;
                    $file_ext = pathinfo($imageName, PATHINFO_EXTENSION);
                    Helpers::resize_image($resi);
                    Helpers::compress_image($resi, 80);
                    $data['image'] = $imageName;
                }
            }
            if ($request->get('imagefile')) {
                $imageName = 'reviews-' . time() . '.jpg';
                $imsrc = base64_decode($request->get('imagefile'));
                file_put_contents('./uploads/reviews/' . $imageName, $imsrc);
                $data['image'] = $imageName;
            }
            $findifalreadyexist = DB::table('reviews')->where('userid', $userid)->first();
            if (empty($findifalreadyexist)) {
                DB::table('reviews')->insert($data);
            } else {
                DB::table('reviews')->where('id', $findifalreadyexist->id)->update($data);
            }
            $msgg['status'] = 1;
            $msgg['msg'] = 'Your Review has been submitted successfully';
            $variable3 = Carbon::now();
        Log::info('API END Time:- '. $variable3);
            return response()->json(array($msgg));
        }
    }

    /*
     * Helper function: also available in ApiController.php
     */

    public function geturl()
    {
        return 'https://myexpert11.com/admin/';
    }

    public function multid_sort($arr, $index)
    {
        $b = array();
        $c = array();

        foreach ($arr as $key => $value) {
            $b[$key] = $value[$index];
        }
        arsort($b);
        foreach ($b as $key => $value) {
            $c[] = $arr[$key];
        }
        return $c;
    }

}
