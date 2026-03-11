@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <!--<h3>Users Detail</small></h3>-->
              </div>
		
            </div>
            <div class="clearfix"></div>
			<?php
				if(isset($allplayers)){
					if(!empty($allplayers)){
					foreach($allplayers as $value){}
			?>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
					
                    <h2>Users Detail</h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div>
					<div class="row">
						<div class="col-sm-12">
							<div class="col-sm-4">
							    <?php if($value->image != ""){ ?>
								    <img src="<?php echo URL::asset('images/'.$value->image)?>" style="width:auto;max-height:100px;">
								<?php }else{ ?>
								    <img src="<?php echo URL::asset('images/logo.png')?>" style="width:auto;max-height:100px;">
								<?php }?>
							</div>
							<div class="col-sm-8">
								<table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
									<tr role="row">
										<th>User ID</th>
										<td ><?php echo $value->id; ?></td>
									</tr>
									<tr role="row">
										<th>Team</th>
										<td ><?php echo $value->team; ?></td>
									</tr>
									<tr role="row">
										<th>User Name</th>
										<td ><?php echo $value->username; ?></td>
									</tr>
									<tr role="row">
										<th>Email</th>
										<td ><?php echo $value->email; ?></td>
									</tr>
									
									<tr role="row">
										<th>Address</th>
										<td ><?php echo $value->address; ?></td>
									</tr>
									<tr role="row">
										<th>Pincode</th>
										<td ><?php echo $value->pincode; ?></td>
									</tr>
									<tr role="row">
										<th>State</th>
										<td ><?php echo $value->state; ?></td>
									</tr>
									<tr role="row">
										<th>City</th>
										<td ><?php echo $value->city; ?></td>
									</tr>
									<tr role="row">
										<th>Country</th>
										<td ><?php echo $value->country; ?></td>
									</tr>
									<tr role="row">
										<th>Pan Crd</th>
										<?php
											$findpancardid = DB::table('pancard')->where('userid',$value->id)->select('id')->first();
										?>
										<?php
											if($value->pan_verify == -1 ){
												echo '<td class="sorting_1" style="color:red;"><i class="fa fa-times-circle-o"></i> Not Send</td>';
											}elseif($value->pan_verify == 0 ){
												echo '<td class="sorting_1" style="color:red;"><a href="'.route('viewpandetails',['id'=>$findpancardid->id]).'" style="text-decoration:underline;"><i class="fa fa-times-circle-o"></i> Pending </a></td>';
											}elseif($value->pan_verify == 1 ){
												echo '<td class="sorting_1" style="color:green;font-weight:bold;"><a href="'.route('viewpandetails',['id'=>$findpancardid->id]).'" style="text-decoration:underline;"><i class="fa fa-check-circle-o"></i> Verified </a></td>';
											}elseif($value->pan_verify == 2 ){
												echo '<td class="sorting_1" style</a>="color:red;"><a href="'.route('viewpandetails',['id'=>$findpancardid->id]).'" style="text-decoration:underline;"><i class="fa fa-times-circle-o"></i> Canceled </td>';
											}
										?>
									</tr>
									<tr role="row">
										<th>Bank Account</th>
										<?php
											$findbankcardid = DB::table('bank')->where('userid',$value->id)->select('id')->first();
										?>
										<?php
											if($value->bank_verify == -1 ){
												echo '<td class="sorting_1" style="color:red;"><i class="fa fa-times-circle-o"></i> Not Send</td>';
											}elseif($value->bank_verify == 0 ){
												echo '<td class="sorting_1" style="color:red;"><a href="'.route('viewbankdetails',['id'=>$findbankcardid->id]).'" style="text-decoration:underline;"><i class="fa fa-times-circle-o"></i> Pending </a></td>';
											}elseif($value->bank_verify == 1 ){
												echo '<td class="sorting_1" style="color:green;font-weight:bold;"><a href="'.route('viewbankdetails',['id'=>$findbankcardid->id]).'" style="text-decoration:underline;"><i class="fa fa-check-circle-o"></i> Verified </a></td>';
											}elseif($value->bank_verify == 2 ){
												echo '<td class="sorting_1" style</a>="color:red;"><a href="'.route('viewbankdetails',['id'=>$findbankcardid->id]).'" style="text-decoration:underline;"><i class="fa fa-times-circle-o"></i> Canceled </td>';
											}
										?>
									</tr>
								</table>
							</div>
						</div>
					</div>
			
					<?php } } ?>
					
					<?php
						if(isset($bank)){
						if(!empty($bank)){
						foreach($bank as $value){}
					?>
						<br/>
						<hr/>
						<div class="row">
							<div class="col-sm-12">
								<h2 style="text-align:center;">Bank Account Verification</h2>
							</div>
							<div class="col-sm-12">
								<table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
									<div class="col-sm-12">
								<table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
									<tr role="row">
										<th>Account No.</th>
										<td >@if(isset($value->accno)) {{$value->accno}} @endif</td>
									</tr>
									<tr role="row">
										<th>IFSC</th>
										<td >@if(isset($value->ifsc)) {{$value->ifsc}} @endif</td>
									</tr>
									<tr role="row">
										<th>Bank Name</th>
										<td >@if(isset($value->bankname)) {{$value->bankname}} @endif</td>
									</tr>
									<tr role="row">
										<th>Branch</th>
										<td >@if(isset($value->bankbranch)) {{$value->bankbranch}} @endif</td>
									</tr>
									<tr role="row">
										<th>State</th>
										<td >@if(isset($value->state)) {{$value->state}} @endif</td>
									</tr>
									<tr role="row">
										<th">Bank Proof</th>
										<td ><img src="<?php echo $value->image; ?>" style="max-height:300px;"></td>
									</tr>
									<tr role="row">
										<th>Action</th>
										<td>
											<form class="form-horizontal form-label-left" action="{{route('updatebanktatus')}}" method="post">
												{{csrf_field()}}
												<input type="text" class="form-control" name="comment" placeholder="Comment" id="commentbank" style="width:30%;float:left;margin-right:15px;">
												<select name="status" class="form-control" style="width:30%;float:left;"  onchange="checkupfatenabnk(this.value);" required="">
													<option value="">Select Request Action</option>
													<option value="1">Verify Bank Account </option>
													<option value="2">Cancel Request</option>
												</select>
												<input type="hidden" name="id" value="<?php echo $value->id; ?>">
												<input type="submit" value="UPDATE" class="btn tbn-info" style="color:#000;margin-top:3px;">
											</form>
										</td>
									</tr>
								</table>
							</div>
								</table>
							</div>
						</div>
					<?php } } ?>
					<?php
						if(isset($pancard)){
						if(!empty($pancard)){
						foreach($pancard as $value){}
					?>
						<br/>
						<hr/>
						<div class="row">
							<div class="col-sm-12">
								<h2 style="text-align:center;">Pan Card Verification</h2>
							</div>
							<div class="col-sm-12">
								<table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
									<div class="col-sm-12">
								<table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
									<tr role="row">
										<th>Pan Name</th>
										<td >@if(isset($value->pan_name)) {{$value->pan_name}} @endif</td>
									</tr>
									<tr role="row">
										<th>Pan Dob</th>
										<td >@if(isset($value->pan_dob)) {{date('d M Y',strtotime($value->pan_dob))}} @endif</td>
									</tr>
									<tr role="row">
										<th>Pan Card Number</th>
										<td >@if(isset($value->pan_name)) {{$value->pan_number}} @endif </td>
									</tr>
									<tr role="row">
										<th>Pan Proof</th>
										<td ><img src="<?php echo $value->image; ?>" style="max-height:300px;"></td>
									</tr>
									<tr role="row">
										<th>Action</th>
										<td>
											<form class="form-horizontal form-label-left" action="{{route('updatepantatus')}}" method="post">
												{{csrf_field()}}
												<input type="text" class="form-control" name="comment" placeholder="Comment" id="commentpan" style="width:30%;float:left;margin-right:15px;">
												<select name="status" class="form-control" style="width:30%;float:left;"  onchange="checkupfatepan(this.value);" required="">
													<option value="">Select Request Action</option>
													<option value="1">Verify Pan Card Request</option>
													<option value="2">Cancel Request</option>
												</select>
												<input type="hidden" name="id" value="<?php echo $value->id; ?>">
												<input type="submit" value="UPDATE" class="btn tbn-info" style="color:#000;margin-top:3px;">
											</form>
										</td>
									</tr>
								</table>
							</div>
								</table>
							</div>
						</div>
					<?php } } ?>
                  </div>
                </div>
              </div>
			</div>
          </div>
        </div>
<script>
function checkupfatepan(val){
	if(val==1){
		$('#commentpan').attr('required','required');
	}else{
		$('#commentpan').attr('required',false);
	}
}
function checkupfatenabnk(val){
	if(val==1){
		$('#commentbank').attr('required','required');
	}else{
		$('#commentbank').attr('required',false);
	}
}
</script>
@include('includes.admin-footer')