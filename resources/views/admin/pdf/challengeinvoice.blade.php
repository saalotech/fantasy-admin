@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>Create Invoice of challenges</small></h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			 <form action="<?php echo action('PdfController@challengeinvoice')?>" method="get">
			 				
				<div class="col-md-3 col-sm-3">
					<input name="start_date" value="" class="form-control select2in-datepicker" placeholder="Search By Start Date" type="text">
				</div>
				<div class="col-md-3 col-sm-3">
					<input name="end_date" value="" class="form-control select2in-datepicker" placeholder="Search By End date" type="text">
				</div>
				<div class="col-md-3 col-sm-3">
					<input name="userid" value="" class="form-control" placeholder="Search By userid" type="text">
				</div>
				<div class="col-md-3 col-sm-3">
					<input class="btn btn-info" value="Get Invoice of users" type="submit">
				</div>
			 </form>
			</div>
		</div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			<?php if(!empty($getlist)){ ?>
			 <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                      <thead>
                        <tr role="row">
							<th class="sorting_asc">User Id.</th>
							<th class="sorting_asc">Match Key</th>
							<th class="sorting_asc">Challenge Name</th>
							<th class="sorting_asc">Username</th>
							<th class="sorting_asc">Email address</th>
							<th class="sorting_asc">Entry Fees</th>
							<th class="sorting_asc">Date and time</th>
							<th class="sorting_asc">Action</th>
						</tr>
                      </thead>

					<tbody>
					<?php if(!empty($getlist)) { $sno=1;?>
					<?php
					
					?>
					<?php foreach($getlist as $fmatch){ ?>
					<tr role="row" class="odd">
						<td><?php echo $fmatch->userid; ?></td>
						<td><?php echo ucwords($fmatch->matchkey);?></td>
						<?php
							if($fmatch->name==""){
								if($fmatch->win_amount>0){
									$cname = 'win-'.$fmatch->win_amount;
								}else{
									$cname = 'Net practice';
								}
							}else{
								$cname = $fmatch->name;
							}
						?>
						<td><?php echo ucwords($cname);?></td>
						<td><?php echo ucwords($fmatch->username);?></td>
						<td><?php echo ucwords($fmatch->useremail);?></td>
						<td>Rs. <?php echo ucwords($fmatch->entryfee);?></td>
						<td> <?php echo ucwords($fmatch->createddate);?></td>
						<td> <a href="<?php echo action('PdfController@downloadinvoice',$fmatch->jid)?>" class="btn btn-info"><i class="fa fa-file-pdf"></i> Download invoice</a></td>
						
						
					</tr>
					<?php $sno++; } ?>
					<?php } else{
						?>
						<tr role="row" class="odd">
						<td colspan="9" style="text-align:center">No Results Available</td>
						</tr>
						<?php
					}?>
					
                       </tbody>
                    </table>
					
			<?php } ?>
			</div>
		</div>
	</div>
</div>
@include('includes.admin-footer')