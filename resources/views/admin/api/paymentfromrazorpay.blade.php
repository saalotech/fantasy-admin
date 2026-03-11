<?php
$root=Config::get('constants.PROJECT_URL');
$txnid = $getvalues['txnid'];
$amount = $getvalues['amount'];
$userid = $getvalues['userid'];
$firstname = $getvalues['firstname'];
$email = $getvalues['email'];
$phone = $getvalues['phone'];
?>
<div class="container">
<div class="row">
<div class="col-sm-12">
<div class="col-sm-4 col-lg-4 col-md-4">
<div class="thumbnail">
<form id="checkout-selection" action="<?php echo $root;?>generateorder" name="postForm" method="POST">
<input type="hidden" name="item_name" value="Payment through razorpay">
<input type="hidden" name="item_description" value="">
<input type="hidden" name="item_number" value="">
<input type="hidden" name="user_id" value="<?php echo $userid; ?>">
<input type="hidden" name="order_id" value="<?php echo $txnid; ?>">
<input type="hidden" name="amount" value="<?php echo $amount; ?>">
<input type="hidden" name="address" value="">
<input type="hidden" name="currency" value="INR">
<input type="hidden" name="cust_name" value="<?php echo $firstname; ?>">
<input type="hidden" name="email" value="<?php echo $email; ?>">
<input type="hidden" name="contact" value="<?php echo $phone; ?>">

</form>
<script>
var postForm=document.forms.postForm;
	postForm.submit();
</script>
</div>
</div>
</div>
</div>
</div>