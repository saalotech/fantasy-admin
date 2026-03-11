<?php echo App\Helpers\Helpers::mailheader();?>
<?php echo App\Helpers\Helpers::mailbody('<p><strong>Dear Challenger </strong></p><p>Please <strong>use OTP  '.$rand.'. </strong>  to verify your email address.</p>');
?>
<?php echo App\Helpers\Helpers::mailfooter();?>
