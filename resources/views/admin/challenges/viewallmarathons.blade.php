@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>View All Challenges</h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			  <a class="pull-right btnsss" href="<?php echo action('ChallengesController@addmarathonchallenge')?>"> Add New </a>
			</div>
		</div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">

		</div>
	</div>
	<div class="">
                <div class="x_panel">
					<div class="row">
              <div class="">
			  <?php if(isset($getlist)){ ?>

                <div class="x_panel">
                  <div class="x_title">
                    <h2>All challenges list</h2>

                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div>
					<div class="row">
					<div class="col-sm-12" style="padding:0px;">
					<?php echo App\Helpers\Helpers::errormessage($errors);?>
					<?php echo App\Helpers\Helpers::flashMessage();?>
					<table id="datatable" class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                      <thead>
                        <tr role="row">
							<th class="sorting_asc">S No.</th>
							<th class="sorting_asc">Series name</th>
							<th class="sorting_asc">Marathon name</th>
							<th class="sorting_asc">Wining amount</th>
							<th class="sorting_asc">Entry fees</th>
							<th class="sorting">Maximum users</th>
							<th class="sorting">Best Matches</th>
							<th class="sorting">Price Card</th>
							<th class="sorting">Action</th>

						</tr>
                      </thead>

					<tbody>
					<?php if(!empty($getlist)){
						$sno=0;
					?>
					<?php foreach($getlist as $fmatch){
						$sno++;
					?>
					<tr role="row" class="odd">
						<td><?php echo $sno; ?></td>
						<td><?php echo ucwords($fmatch->seriesname);?></td>
						<td><?php echo ucwords($fmatch->name);?></td>
						<td><?php echo ucwords($fmatch->win_amount);?></td>
						<td><?php echo ucwords($fmatch->entryfee);?></td>
						<td><?php echo ucwords($fmatch->maximum_user);?></td>
						<td><?php echo ucwords($fmatch->bestmatches);?></td>

						<td><a class="editbtn" href="<?php echo action('ChallengesController@addmarathonpricecard',base64_encode(serialize($fmatch->id)));?>"> Add/Edit </a></td>
						<td>

							<a class="editbtn" href="<?php echo action('ChallengesController@editglobalchallenge',base64_encode(serialize($fmatch->id)));?>"> Edit </a>
							<a class="delbtn" href="<?php echo action('ChallengesController@deleteglobalchallenge',base64_encode(serialize($fmatch->id)))?>" onclick="return confirm('Do you really want to delete?');" > Delete </a>
						</td>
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
					</div>
					</div>
                  </div>
                </div>
              </div>
			  <?php } ?>
			</div>

          </div>
                </div>
              </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $('[data-toggle=confirmation]').confirmation({
            rootSelector: '[data-toggle=confirmation]',
            onConfirm: function (event, element) {
                element.closest('form').submit();
            }
        });
    });
</script>
@include('includes.admin-footer')
