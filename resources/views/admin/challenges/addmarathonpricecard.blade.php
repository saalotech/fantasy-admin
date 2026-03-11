@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>Add New Marathon Price Card</small></h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			  <a class="pull-right btnsss" href="<?php echo action('ChallengesController@viewallmarathons')?>"> Go back </a>
			</div>
		</div>
	</div>
	<div class="x_title">
                    <h2>Challenge Details</h2>
                    <div class="clearfix"></div>
                  </div>
				  <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                      <thead>
                        <tr role="row">
							<th class="sorting_asc">Marathon Name</th>
							<th class="sorting_asc">Series  Name</th>
							<th class="sorting_asc">Wining amount</th>
							<th class="sorting_asc">Entry fees</th>
							<th class="sorting">Maximum users</th>
							<th class="sorting">Best Matches </th>

						</tr>
                      </thead>

					<tbody>
					<?php foreach($findchallenge as $fmatch){

					?>
					<tr role="row" class="odd">
						<td><?php echo ucwords($fmatch->seriesname);?></td>
						<td><?php echo ucwords($fmatch->name);?></td>
						<td><?php echo ucwords($fmatch->win_amount);?></td>
						<td><?php echo ucwords($fmatch->entryfee);?></td>
						<td><?php echo ucwords($fmatch->maximum_user);?></td>
						<td><?php echo ucwords($fmatch->bestmatches);?></td>

					</tr>
					<?php  } ?>

                       </tbody>
                    </table>
	 <div class="x_panel">

		<div class="">

                  <div class="x_content">
                    <br>
					<?php echo App\Helpers\Helpers::errormessage($errors);?>
					<?php echo App\Helpers\Helpers::flashMessage();?>

					 <div class="x_title">
						<h2>Add New Price Card</h2>
						<div class="clearfix"></div>
					  </div>
                    <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('ChallengesController@addmarathonpricecard',$addcardid)?>" method="post">
					 {{csrf_field()}}
					  <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Start Position<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input id="first-name" required="" type="number" min="0" value="<?php echo $min_position;?>" placeholder="enter entry fees here" readonly="" name="min_position" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
					  <div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Number of winners<span class="required">*</span>
							</label>
							  <div class="col-md-6 col-sm-6 col-xs-12">
								<input class="form-control" type="number" min="1" value="{{Input::old('winners')}}" placeholder="enter number of winnners here" name="winners" aria-describedby="inputSuccess2Status2" required="">
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Price Amount <span class="required">*</span>
							</label>
							  <div class="col-md-6 col-sm-6 col-xs-12">
								<input class="form-control" type="number" min="0" placeholder="Enter wining amount" value="{{Input::old('price')}}" name="price" aria-describedby="inputSuccess2Status2" required="">
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Description <span class="required">*</span>
							</label>
							  <div class="col-md-6 col-sm-6 col-xs-12">
								<input class="form-control" type="text"  placeholder="Enter description" value="{{Input::old('description')}}" name="description" aria-describedby="inputSuccess2Status2" required="">
							</div>
						</div>


                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <button type="submit" class="btn btn-success">Add Price Card for marathon challenge</button>
                        </div>
                      </div>

                    </form>
                  </div>
                </div>
              </div>
			  <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                      <thead>
                        <tr role="row">
							<th class="sorting_asc">S No.</th>
							<th class="sorting_asc">Min Position</th>
							<th class="sorting_asc">Max Position</th>
							<th class="sorting">wining users</th>
							<th class="sorting">Each winner amount </th>
							<th class="sorting">Total amount</th>
							<th class="sorting">Description</th>
							<th class="sorting">Action</th>

						</tr>
                      </thead>
					  <tbody>
			  <?php
				if(!empty($findallpricecards)){
					$snoo=0;
					?>
					<?php
						foreach($findallpricecards as $pricecars){
							$snoo++;
							?>
							<tr role="row" class="odd">
								<td><?php echo $snoo; ?></td>
								<td><?php echo $pricecars->min_position; ?></td>
								<td><?php echo $pricecars->max_position; ?></td>
								<td><?php echo $pricecars->winners; ?></td>
								<td><?php echo $pricecars->price; ?></td>
								<td><?php echo $pricecars->total; ?></td>
								<td><?php echo $pricecars->description; ?></td>
								<td><a class="delbtn" href="<?php echo action('ChallengesController@deletemarathonpricecard',base64_encode(serialize($pricecars->id)))?>" onclick="return confirm('Do you really want to delete?');" > Delete </a></td>
							</tr>
							<?php
						}
					?>
					<?php
				}
			  ?>
			   </tbody>
                    </table>
</div>
@include('includes.admin-footer')
