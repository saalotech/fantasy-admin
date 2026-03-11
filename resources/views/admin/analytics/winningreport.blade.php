@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>Winning Report</h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			 <form action="<?php echo action('AnalyticsController@winningreport')?>" method="get">
			 				<?php
								$team="";$start_date="";$end_date="";
								if(isset($_GET['start_date'])){
									$start_date = $_GET['start_date'];
								}
								if(isset($_GET['end_date'])){
									$end_date = $_GET['end_date'];
								}
								if(isset($_GET['team'])){
									$team = $_GET['team'];
								}
						?>
				<div class="col-md-3 col-sm-3">
					<input name="start_date" value="<?php echo $start_date;?>" required="" class="form-control select2in-datepicker" placeholder="Search By Start Date" type="text">
				</div>
				<div class="col-md-3 col-sm-3">
					<input name="end_date" value="<?php echo $end_date;?>" required="" class="form-control select2in-datepicker" placeholder="Search By End date" type="text">
				</div>
				<div class="col-md-3 col-sm-3">
					<input name="team" value="<?php echo $team;?>" class="form-control" placeholder="Search By Team" type="text">
				</div>
				<div class="col-md-3 col-sm-3">
					<input class="btn btn-info" value="Winning Report" type="submit">
				</div>
			 </form>
			</div>
		</div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			<?php if(!empty($getdata)){ ?>

				<table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info" id="example">
                      <thead>
                        <tr role="row">
							<th class="sorting_asc">User ID</th>
							<th class="sorting_asc">Team Name</th>
							<th class="sorting_asc">Winning Amount</th>
						</tr>
                      </thead>
					<tbody>
					<?php if(!empty($getdata)){
					$total= 0;
					?>
					<?php foreach($getdata as $wamount){
								$amount = $wamount->win_amt;
								$total = $total+$amount;
					?>
					<tr role="row" class="odd">
						<td><?php echo ucwords($wamount->userid);?></td>
						<td><?php echo ucwords($wamount->team);?></td>
						<td><?php echo ucwords($wamount->win_amt);?></td>
					</tr>
					<?php }
					?>
					<tr role="row" class="odd">
						<td></td>
						<td>Total Amount</td>
						<td>{{ $total }}</td>
					</tr>
					<?php
					}	else{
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
