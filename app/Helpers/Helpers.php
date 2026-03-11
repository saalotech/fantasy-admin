<?php
namespace App\Helpers;

Use Config;
use Log;
Use Session;
use App\Helpers\PHPMailer;
Use URL;
Use DB;
Use Firebase;
Use Push;

class Helpers
{
    public static function demoMailSend()
    {
        $mail = new PHPMailer(); // create a new object
        $mail->IsSMTP(); // enable SMTP
        $mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
        $mail->SMTPAuth = true; // authentication enabled
        //$mail->SMTPSecure = 'tls'; // secure transfer enabled REQUIRED for Gmail
        $mail->Host = "smtp.elasticemail.com";
        $mail->Port = 2525; // PORT
        $mail->IsHTML(true);

        $mail->Username = "info@myexpert11.com";
        $mail->Password = "cd1f68d2-4b39-417c-a3b8-195d3b9afac5";
        $mail->SetFrom("mailer@myexpert11.com");
        $mail->Subject = "Get OTP alert";
        $mail->Body = "your opt is 45667";
        $mail->AddAddress("preetiyadav.img@gmail.com");
        $mail->AddAddress("aanchal.img@gmail.com");
        $mail->Send();
    }

    public static function mailSmtpSend($datamessage)
    {
        $mail = new PHPMailer(); // create a new object
        $mail->IsSMTP(); // enable SMTP
        $mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
        $mail->SMTPAuth = true; // authentication enabled
        //$mail->SMTPSecure = 'tls'; // secure transfer enabled REQUIRED for Gmail
        $mail->Host = "smtp.elasticemail.com";
        $mail->Port = 2525; // PORT
        $mail->IsHTML(true);

        $mail->Username = "info@myexpert11.com";
        $mail->Password = "cd1f68d2-4b39-417c-a3b8-195d3b9afac5";
        $mail->SetFrom("info@myexpert11.com", "MyExpert11");
        $mail->Subject = $datamessage['subject'];
        $mail->Body = $datamessage['content'];
        $mail->AddAddress($datamessage['email']);
        $mail->Send();

    }

    public static function projectName()
    {

    }

    public static function getmainmail()
    {
        return 'rohit19.img@gmail.com';
    }


    public static function getnewmail($email){
        if (strpos($email, '@gmail.com') !== false){
            $wordbreak = explode('@gmail.com',$email);
            $word1 = str_replace('.', '', $wordbreak[0]);
            $email = $word1.'@gmail.com';
        }
        return $email;
    }
    public static function geturl()
    {
    }

    public static function getUserNameShow($name, $email)
    {
        if ($name != "") {
            return ucwords($name);
        } else {
            return $email;
        }
    }

    public static function controllerName()
    {
        $routeArray = app('request')->route()->getAction();
        $controllerAction = class_basename($routeArray['controller']);
        list($controller, $action) = explode('@', $controllerAction);
        return $controller;
    }

    public static function actionName()
    {
        $routeArray = app('request')->route()->getAction();
        $controllerAction = class_basename($routeArray['controller']);
        list($controller, $action) = explode('@', $controllerAction);
        return $action;
    }

    public static function errormessage($errors)
    {
        $content = "";
        if ($errors->any()) {
            $content = implode('', $errors->all('<div class="error-message">:message</div>'));
        }
        return $content;
    }

    public static function getSessionMessage()
    {
        $content = "";
        if (Session::has('message')) {
            $content .= '<div class="alert alert-info">' . Session::get('message') . '</div>';
        }
        return $content;
    }

    public static function flashMessage()
    {
        if (Session::has('message')) {
            $class = "";
            $class = Session::get('alert-class');
            $message = Session::get('message');
            $content = '<div class="alert ' . $class . '">' . $message . '</div>';
            return $content;
        } else {
            $content = "";
            return $content;
        }
    }

    public static function sendTextSmsNew($txtmsg, $mobile)
    {
        Log::info("sending message");
        $AUTH_KEY = "93573afe4b72fe0246a7b77d0219fea";
        $txtmsg = rawurlencode($txtmsg);
        $ROUTE_ID = "11";
        $url = "http://t.treemultisoft.in/rest/services/sendSMS/sendGroupSms?AUTH_KEY=$AUTH_KEY&message=" . $txtmsg . "&senderId=INNING&routeId=1&mobileNos=" . $mobile . "&smsContentType=english";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_exec($ch);
        curl_close($ch);
    }

    // $url="http://sms.imgglobalinfotech.com/api/send_http.php?authkey=894730e24fb78d6713d68e5795b878e3&mobiles=".$mobile."&message=".$txtmsg."&sender=PINSMS&route=B";

    public static function sendTextSMS($txtmsg, $mobile)
    {
        // $mobile=str_replace('$$',',',$mobile);
        // $txtmsg=rawurlencode($txtmsg);
        // $url="http://sms.imgglobalinfotech.com/api/send_http.php?authkey=706b7ffed8ac4d47b4bbd9b0306735e2&mobiles=".$mobile."&message=".$txtmsg."&sender=MIMESY&route=B";
        // $ch = curl_init();
        // curl_setopt($ch, CURLOPT_URL, $url);
        // curl_setopt($ch, CURLOPT_HEADER, 0);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // curl_exec($ch);
        // curl_close($ch);
        require_once "vendor/twilio-php-master/Twilio/autoload.php";
        $sid = 'AC4d8b4a0a15f38fa3b300170f1c2d815c';
        $token = '00c7579b97c9c37e03b2eb5f3f54ce8c';
        // $clientvar = new Client($sid, $token);
        // $clientvar->messages->create(
        // $mobile,
        // array(
        // 'from' => '+1 716-221-8525',
        // 'body' => $txtmsg
        // )
        // );

    }
    public static function imageExtension($file)
    {
        $filename = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $ext = array('jpg', 'JPG', 'jpeg', 'gif', 'png');
        if (!in_array($extension, $ext)) {
            return false;
        }
        return true;
    }

    public static function imageUpload($file, $destinationPath, $fileName)
    {
        $array = array();
        foreach ($file as $fileimage) {
            $filename = $fileimage->getClientOriginalName();
            $extension = $fileimage->getClientOriginalExtension();
            $ext = array('jpg', 'JPG', 'jpeg', 'gif', 'png');
            if (!in_array($extension, $ext)) {
                return false;
            }
            $newfilename = $fileName . '.' . $extension;
            if (file_exists($destinationPath . '/' . $newfilename)) {
                $info = pathinfo($newfilename);
                $imageNamee = $info['filename'] . '-' . rand(100, 999);
                $newfilename = $imageNamee . "." . $info['extension'];
            }
            $array[] = $newfilename;
            $upload_success = $fileimage->move($destinationPath, $newfilename);
            $resi = $destinationPath . '/' . $newfilename;
            /*$resizeimage=Helpers::resize_image($resi);
            $resizeimage=Helpers::compress_image($resi,100);*/
        }
        $imageNames = implode('{$}', $array);
        return $imageNames;
    }

    public static function imageSingleUpload1($file, $destinationPath, $fileName)
    {
        $filename = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $ext = array("jpg", "jpeg", "png", "gif", "zip", "bmp", "JPG", "pdf");
        if (!in_array($extension, $ext)) {
            return false;
        }
        $newfilename = $fileName . '.' . $extension;
        if (file_exists($destinationPath . '/' . $newfilename)) {
            $info = pathinfo($newfilename);
            $imageNamee = $info['filename'] . '-' . rand(100, 999);
            $newfilename = $imageNamee . "." . $info['extension'];
        }
        $resi = $destinationPath . '/' . $newfilename;
        $upload_success = $file->move($destinationPath, $newfilename);
        $wid = 700;
// 			$resizeimage=Helpers::resize_image1($resi,$wid);
// 			$resizeimage=Helpers::compress_image1($resi,100);

        return $newfilename;
    }

    public static function imageSingleUpload2($file, $destinationPath, $fileName)
    {
        $filename = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $ext = array("jpg", "jpeg", "png", "gif", "zip", "bmp", "JPG", "pdf");
        if (!in_array($extension, $ext)) {
            return false;
        }
        $newfilename = $fileName . '.' . $extension;
        if (file_exists($destinationPath . '/' . $newfilename)) {
            $info = pathinfo($newfilename);
            $imageNamee = $info['filename'] . '-' . rand(100, 999);
            $newfilename = $imageNamee . "." . $info['extension'];
        }
        $resi = $destinationPath . '/' . $newfilename;
        $upload_success = $file->move($destinationPath, $newfilename);
// 			$resizeimage=Helpers::compress_image1($resi,100);

        return $newfilename;
    }

    public static function compress_image1($destination_url, $quality)
    {
        $sizeee = filesize($destination_url);
        if ($sizeee > 1000) {
            $info = getimagesize($destination_url);
            if ($info['mime'] == 'image/jpeg') $image = imagecreatefromjpeg($destination_url);
            elseif ($info['mime'] == 'image/gif') $image = imagecreatefromgif($destination_url);
            elseif ($info['mime'] == 'image/png') $image = imagecreatefrompng($destination_url);
            imagejpeg($image, $destination_url, $quality);
        }
        return $destination_url;
    }

    public static function resize_image1($destination_url, $wid)
    {
        $info = getimagesize($destination_url);
        if ($info['mime'] == 'image/jpeg' || $info['mime'] == 'image/jpg') {
            $src = imagecreatefromjpeg($destination_url);
        } else if ($info['mime'] == 'image/png') {
            $src = imagecreatefrompng($destination_url);
        } else {
            $src = imagecreatefromgif($destination_url);
        }
        list($width, $height) = getimagesize($destination_url);
        if ($width > $wid) {
            $newwidth = $wid;
            $newheight = ($height / $width) * $newwidth;
            $newheight = 325;
            $tmp = imagecreatetruecolor($newwidth, $newheight);
            imagecopyresampled($tmp, $src, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
            imagejpeg($tmp, $destination_url, 100);
            imagedestroy($src);
            imagedestroy($tmp);
        }
        return $destination_url;
    }

    public static function compress_image($destination_url, $quality)
    {
        $sizeee = filesize($destination_url);
        if ($sizeee > 100000) {
            $info = getimagesize($destination_url);
            if ($info['mime'] == 'image/jpeg') $image = imagecreatefromjpeg($destination_url);
            elseif ($info['mime'] == 'image/gif') $image = imagecreatefromgif($destination_url);
            elseif ($info['mime'] == 'image/png') $image = imagecreatefrompng($destination_url);
            imagejpeg($image, $destination_url, $quality);
        }
        return $destination_url;
    }

    public static function resize_image($destination_url)
    {
        $info = getimagesize($destination_url);
        if ($info['mime'] == 'image/jpeg' || $info['mime'] == 'image/jpg') {
            $src = imagecreatefromjpeg($destination_url);
        } else if ($info['mime'] == 'image/png') {
            $src = imagecreatefrompng($destination_url);
        } else {
            $src = imagecreatefromgif($destination_url);
        }
        list($width, $height) = getimagesize($destination_url);
        if ($width > 1500) {
            $newwidth = 1500;
            $newheight = ($height / $width) * $newwidth;
            $tmp = imagecreatetruecolor($newwidth, $newheight);
            imagecopyresampled($tmp, $src, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
            imagejpeg($tmp, $destination_url, 100);
            imagedestroy($src);
            imagedestroy($tmp);
        }
        return $destination_url;
    }

    public static function imageSingleUpload($file, $destinationPath, $fileName)
    {
        $filename = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $ext = array("jpg", "jpeg", "png", "gif", "zip", "bmp", "JPG", "pdf");
        if (!in_array($extension, $ext)) {
            return false;
        }
        $newfilename = time() . '.' . $extension;
        if (file_exists($destinationPath . '/' . $newfilename)) {
            $info = pathinfo($newfilename);
            $imageNamee = $info['filename'] . '.' . $fileName;
            $newfilename = $imageNamee . '.' . $extension;
        }
// 		$newfilename = preg_replace(" ","_",$newfilename);
        $resi = $destinationPath . '/' . $newfilename;

        $upload_success = $file->move($destinationPath, $newfilename);
        $wid = 150;
        $max_file_size = 4000000;
        if (@filesize($file) > $max_file_size) {
            $resizeimage = Helpers::resize_image($resi, $wid);
            $resizeimage = Helpers::compress_image($resi, 100);
        }

        return $newfilename;
    }

    public static function allmatchformats()
    {
        $formats = array();
        $format['t10'] = 't10';
        $format['t20'] = 't20';
        $format['test'] = 'test';
        $format['one-day'] = 'one-day';
        $format['100-ball'] = '100-ball';
        return $format;
    }

    public static function mailheader()
    {
        $geturl = Helpers::geturl();
        $mail = '
		';
        return $mail;
    }

    public static function mailbody($content)
    {
        $mail = '<div style="margin:0;padding:0;min-width:100%;background-color:#e5e5e5;font-family:Arial,Helvetica;font-size:16px">
					<div style="display:none;font-size:1px;color:#333333;line-height:1px;max-height:0px;max-width:0px;opacity:0;overflow:hidden"> Top the leaderboard! </div>
					<div style="padding:0px 0 0px 0">
					<div style="width:100%;background-color:#ff5722;padding:0px;border-bottom:1px solid #ddd">
						<div style="margin:0 auto;max-width:580px;padding:0px">
						<table width="100%" style="border-spacing:0">
							<tbody>
							<tr>
								<td style="padding:15px 0px 15px 20px" align="center">
								<div>
									<a href="" style="color:#ffffff;text-decoration:none" target="_blank" data-saferedirecturl="">MYEXPERT11</a>
								</div>
								</td>

							</tr>
							</tbody>
						</table>
						</div>
					</div>
			  <div style="padding:20px 5px 0 5px">
				<div style="margin:0 auto;max-width:600px;padding:0px;border-radius:4px">
				  <table width="100%" style="border-spacing:0;background-color:#fff">
					<tbody>
					  <tr>
						<td style="padding:0px;font-family:KohinoorBangla-Semibold,Droid Sans,Lucida Sans Unicode,Lucida Grande,Arial Black,Arial,Helvetica;color:#262626;font-weight:bold;line-height:1.4;font-size:30px" align="center"><a href="" target="_blank" data-saferedirecturl=""><img src="' . URL::asset('images/logo-me11.png') . '" style="width:auto;display:block;border:0;outline:0" class="CToWUd"></a>
						</td>
					  </tr>
					  ' . $content . '

  					</tbody>
				  </table>
				  <table width="100%" style="border-spacing:0;background:#f0f0f0">
					<tbody>
					  <tr>
						<td style="padding:0px 20px 20px 20px;font-family:Arial,Helvetica;font-size:15px;color:#262626;font-weight:normal;line-height:1.4" align="center">
						  <table style="border-spacing:0" width="100%">
							<tbody>
							  <tr>
								<td style="font-family:Arial,Helvetica;font-size:15px;color:#262626;font-weight:normal;line-height:1.4;padding:40px 0 10px 0" align="center">
								</td>
							  </tr>
							  <tr>
								<td style="font-family:Montserrat,Droid Sans,Lucida Sans Unicode,Lucida Grande,Helvetica,Georgia,Arial;font-size:14px;color:#2c2c2c;font-weight:normal;line-height:22px;padding:0px" align="center">Invite your friends &amp; earn as they play!</td>
							  </tr>

							</tbody>
						  </table>
						</td>
					  </tr>
					  <tr>
						<td style="padding:0px 0px 20px 0px" align="left">
						  <table style="border-spacing:0" width="100%">
							<tbody>
							 <tr>
								<td style="padding:0px 0px 20px 0px;font-family:Montserrat,Arial,Helvetica;font-size:12px;color:#888888;font-weight:normal;line-height:1" align="center"><a style="padding:5px 10px;color:#888888" href="" target="_blank" data-saferedirecturl="">Contact Us</a>| <a style="padding:5px 10px;color:#888888" href="" target="_blank" data-saferedirecturl="">FairPlay</a>| <a style="padding:5px 10px;color:#888888" href="" target="_blank" data-saferedirecturl="">Email Preferences</a></td>
							  </tr>
							  <tr>

							  </tr>
							  <tr>
								<td style="padding:20px 20px 0px 20px;font-family:Montserrat,Arial,Helvetica;font-size:11px;color:#999999;font-weight:normal;line-height:16px" align="center"><span class="il">My Expert11</span> Fantasy Pvt. Ltd. </td>
							  </tr>
							 </tbody>
						  </table>
						</td>
					  </tr>
					</tbody>
				  </table>
				</div>
			  </div>
			</div>
		</div>';
        return $mail;
    }

    public static function mailfooter()
    {
        $mail = '<div>
		<img src="https://ci3.googleusercontent.com/proxy/umBdvXUjq17C7Ah8QC92nPc_Zc2l9j1ldK8SxuqWO8iBHdjinWUyvS5lIZIVtJtu9797cgcP-xevQ-Z7o-qKz6ROjzjVJ7onPFpnVA4LLeMX3w-CayzC1YMDt4zCnEOlN85o8EWnpz3RSbje-NzlAloR1FAcypvp7ED9qdUJJ-IyRg_nUtGGKpYIFA32oAl8c6kOEnui6vYf6Uui1qo1Pr23uUWVCfTtaC43rwMkmL2ew-yXdbeXHdPLPjQH9l8b8NiKfAYS7MFnszxzzbXXill8l7RKu-s-X7DS_9Dk9ZdbbDiGK03CwxHRgq559Iu55Ttbo47765RqQIJ-kQMn16MYeEm-A5XIGTGmE0MXmGTyobPQL8nYoWZjDfbc5413aq0xcSY1U_wG8PXcbtQDX4ntGLglC9_nQrZn4g63PRmnZtkCi9IEjwPpsYLva9Od9SK7SkKsbpppeij4AjRbM69TyigCLSFaMI_moQn_GMQC7wdk2fS-jZ9uq65Eo1RJ4fKjuDI5MQ2c-XEbpszgG8MgFX_fCPJY1lCdMER2QxUy4P1dmUdAepys4iJ_b-8102YxVPJpz1Uz-_8X9cyBb7hxjfDfiWvPky_i401XczFTxoiwQ5I3uYSkwQ1LYNLir0eVuPf_2B8EwW78xE9oRDtl=s0-d-e1-ft#http://email.Dream11.com/wf/open?upn=5F-2BQJKy1fxWNQUL1awoE5RAuXCnn-2B3E7raKXhSDsJrAO4eo23-2FGuE9jjMJckMGOY9c01PKIUoian0V5pXFwlLfv3MfGt2-2BQ0zIU2gs8BmtBPDqZ1N1im7iQyn69dQtBemMifSCJamjygvwezy3xdXaPeSRXLRLImQ1xrRaA8wg1ZMoijvAgdfBNXJ4e9-2BuKFUHLT7b6dEfDB6ziVSAFppnm-2B155TW-2FpiiPG-2B3LwJEvlcKnkFt8ZeRZTNNwLh5q0O9RkQFBPfOsSVfdouFLVfmkCLfAvr1l6pxmZtqGrC7R7Ye-2BHaBxGdYLPRV4ded770glAyOtvpL1kzo7YR9-2Fl7MRPsqWDPUz1EKdK-2BVMdROdlh1WcicUwXj-2BoSfbFgajg-2FvhcAPCJRzn43lNOItynlQA-3D-3D" alt="" width="1" height="1" border="0" style="height:1px!important;width:1px!important;border-width:0!important;margin-top:0!important;margin-bottom:0!important;margin-right:0!important;margin-left:0!important;padding-top:0!important;padding-bottom:0!important;padding-right:0!important;padding-left:0!important" class="CToWUd"><div class="yj6qo"></div><div class="adL">
		</div></div><div class="adL">
		</div></div>';
        return $mail;
    }

    public static function mailsentFormat($email, $subject, $mailmessage)
    {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= 'From:  Myexpert11 <info@myexpert11.com>' . " \r\n";
        mail($email, $subject, $mailmessage, $headers, "-f info@myexpert11.com");
    }

    public static function sendmultiplenotification($title, $message, $include_image, $users)
    {
        Log::info('Andriod');
        require_once(__DIR__.'/sendnotification/firebase.php');
        require_once(__DIR__.'/sendnotification/push.php');
        if (!empty($users)) {
            $regarray = array();
            $findappids = DB::table('registerusers')->whereIn('id', $users)->get();
            if (!empty($findappids)) {
                foreach ($findappids as $app) {
                    $regarray[] = $app->device_id;
                }
            }
            $firebase = new Firebase();
            $push = new Push();
            $payload = array();
            $payload['team'] = 'India';
            $payload['score'] = '5.6';
            $push->setTitle($title);
            $push->setMessage($message);
            $push->setIsBackground(FALSE);
            $push->setNotificationType('');
            $json = $push->getPush();
            $response = $firebase->sendMultiple($regarray, $json);

        }
    }

    public static function sendnotification($title, $message, $include_image, $regId)
    {
        require_once(__DIR__.'/sendnotification/firebase.php');
        require_once(__DIR__.'/sendnotification/push.php');
        if ($regId != "") {
            $findappids = DB::table('registerusers')->where('id', $regId)->get();
            if (!empty($findappids)) {
                foreach ($findappids as $app) {
                    $firebase = new Firebase();
                    $push = new Push();
                    $payload = array();
                    $payload['team'] = 'India';
                    $payload['score'] = '5.6';
                    $push->setTitle($title);
                    $push->setMessage($message);
                    $push->setNotificationType('');
                    $push_type = 'individual';
                    if ($include_image != "") {
                        $push->setImage('http://api.androidhive.info/images/minion.jpg');
                    } else {
                        $push->setImage('');
                    }
                    $push->setIsBackground(FALSE);
                    $push->setPayload($payload);
                    $json = '';
                    $response = '';

                    if ($push_type == 'topic') {
                        $json = $push->getPush();
                        $response = $firebase->sendToTopic('global', $json);
                    } else if ($push_type == 'individual') {
                        $json = $push->getPush();
                        $response = $firebase->send($app->device_id, $json);
                    }

                }
            }
        }

    }

    public static function sendnotification1($title, $message, $include_image, $regId)
    {
        require_once('./sendnotification/firebase.php');
        require_once('./sendnotification/push.php');
        if ($regId != "") {
            $findappids = DB::table('androidappid')->where('userid', $regId)->get();
            if (!empty($findappids)) {
                foreach ($findappids as $app) {
                    $firebase = new Firebase();
                    $push = new Push();
                    $payload = array();
                    $payload['team'] = 'India';
                    $payload['score'] = '5.6';
                    $push->setTitle($title);
                    $push->setMessage($message);
                    $push->setNotificationType('');
                    $push_type = 'topic';
                    if ($include_image != "") {
                        $push->setImage('http://api.androidhive.info/images/minion.jpg');
                    } else {
                        $push->setImage('');
                    }
                    $push->setIsBackground(FALSE);
                    $push->setPayload($payload);
                    $json = '';
                    $response = '';

                    if ($push_type == 'topic') {
                        $json = $push->getPush();
                        $response = $firebase->sendToTopic('global', $json);
                    } else if ($push_type == 'individual') {
                        $json = $push->getPush();
                        $response = $firebase->send($app->appkey, $json);
                    }

                }
            }
        }

    }

    public static function checkEmail($email)
    {
        if (strpos($email, '@') !== false) {
            $split = explode('@', $email);
            return (strpos($split['1'], '.') !== false ? true : false);
        } else {
            return false;
        }
    }

}
