<?php
$MERCHANT_KEY=$getvalues['key'];
$SALT=$getvalues['salt'];
$txnid = $getvalues['txnid'];
$amount = $getvalues['amount'];
$email = $getvalues['email'];
$firstname = $getvalues['firstname'];
$productinfo = $getvalues['productinfo'];
$phone = $getvalues['phone'];
$surl = $getvalues['surl'];
$furl = $getvalues['furl'];
$pan_no="";	
$state="";	
$city="";	
$pinCode="";	
$address="";	
$pan_no='';
$address='';
$state='';
$city='';
$pinCode='';
$pan_no='';
$Onlinepaymentssessionnew=array(
'txnid'=>$getvalues['txnid'],
'insert_id'=>'20',
'amount'=>$getvalues['amount'],
'email'=>$getvalues['email'],
'firstname'=>$getvalues['firstname'],
'phone'=>$getvalues['phone'],
'pan_no'=>'',
);
//$this->session->set_userdata('Onlinepaymentssession',$Onlinepaymentssessionnew);
$hashseq=$MERCHANT_KEY.'|'.$txnid.'|'.$amount.'|'.$productinfo.'|'.$firstname.'|'.$email.'|||||||||||'.$SALT;
 $hash=strtolower(hash("sha512",$hashseq));
?>
<script>
function submitform(){
	var postForm=document.forms.postForm;
	postForm.submit();
}
</script>
<body onload="submitform();">

<h3 style="text-align: center;
    line-height: 29px;
    margin-top: 13%;">
redirecting...
<br>
<span style="color: #9E9E9E;">Do not go back or close</span>
</h3>
<form name="postForm" action="<?php echo Config::get('constants.PAYUMONEY_URL');?>" method="post">

 <input type="hidden" name="txnid" value="<?php echo $getvalues['txnid']; ?>"><br>
 <input type="hidden" name="key" value="<?php echo $MERCHANT_KEY; ?>"><br>
 <input type="hidden" name="hash" value="<?php echo $hash; ?>"><br>
 <input type="hidden" name="amount" value="<?php echo $amount; ?>"><br>
   <input type="hidden" name="firstname" value="<?php echo $getvalues['firstname']; ?>"><br>
 <input type="hidden" name="email" value="<?php echo $getvalues['email']; ?>"><br>
 <input type="hidden" name="phone" value="9874555555"><br>
   <input type="hidden" name="productinfo" value="<?php echo $productinfo; ?>"><br>
   <input type="hidden" name="surl" value="<?php echo $surl; ?>"><br>
   <input type="hidden" name="furl" value="<?php echo $furl; ?>"><br>
<input type="hidden" name="service_provider" value="payu_paisa"><br>

</form>
</body>
