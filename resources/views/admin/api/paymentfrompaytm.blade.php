<?php
$root=Config::get('constants.PROJECT_URL');
$txnid = $getvalues['txnid'];
$amount = $getvalues['amount'];
$userid = $getvalues['userid'];
$firstname = $getvalues['firstname'];
$email = $getvalues['email'];
$phone = $getvalues['phone'];
// $phone = '77777777777';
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
<form method="post" name="postForm" action="<?php echo $root;?>PaytmKit/pgRedirect.php">
<input id="ORDER_ID"  type="hidden" tabindex="1" maxlength="20" size="20" name="ORDER_ID" autocomplete="off" value="<?php echo $txnid; ?>">
<input id="CUST_ID" type="hidden" tabindex="2" maxlength="12" size="12" name="CUST_ID" autocomplete="off" value="<?php echo $userid; ?>">
<input id="INDUSTRY_TYPE_ID" type="hidden" tabindex="4" maxlength="12" size="12" name="INDUSTRY_TYPE_ID" autocomplete="off" value="Retail109">
<input id="CHANNEL_ID" type="hidden" tabindex="4" maxlength="12" size="12" name="CHANNEL_ID" autocomplete="off" value="WAP">
<input title="TXN_AMOUNT" type="hidden" tabindex="10" type="hidden" name="TXN_AMOUNT" value="<?php echo $amount; ?>"> 
<input name="FIRSTNAME" type="hidden" class="form-control input-height" id="FIRSTNAME" value="<?php echo $firstname; ?>"/>
<input name="EMAIL" type="hidden" type="hidden" value="<?php echo $email; ?>" id="EMAIL" class="form-control input-height" />
<input name="MOBILE" type="hidden" class="form-control input-height" value="<?php echo $phone; ?>"/>
<input name="CALLBACK_URL" type="hidden" class="form-control input-height" value="<?php echo  $root."paytmstatus"; ?>" />
<input value="CheckOut" type="hidden" type="submit">
</form>
</body>