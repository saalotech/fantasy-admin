<?php
//error_reporting(-1);
require("PHPMailer.php");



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
$mail->Subject = "opt alert";
$mail->Body = "your opt is 45667";
$mail->AddAddress("preetiyadav.img@gmail.com");
$mail->AddAddress("aanchal.img@gmail.com");

 if(!$mail->Send()) {
    echo "Mailer Error: " . $mail->ErrorInfo;
 } else {
    echo "Message has been sent".$mail->ErrorInfo;
 }