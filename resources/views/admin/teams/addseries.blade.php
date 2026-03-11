@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>Add New Series</small></h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			  <a class="pull-right btnsss" href="<?php echo action('SeriesController@viewseries')?>"> View all series </a>
			</div>
		</div>
	</div>
	<div class="">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Add New Series</h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br>
					<?php echo App\Helpers\Helpers::errormessage($errors);?>
					<?php echo App\Helpers\Helpers::flashMessage();?>
                    <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('SeriesController@addseries')?>" method="post">
					 {{csrf_field()}}
					  <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Series Name <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input id="first-name" required="required" value="{{Input::old('name')}}" name="name" class="form-control col-md-7 col-xs-12" type="text">
                        </div>
                      </div>
					  <div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Start Date <span class="required">*</span>
							</label>
							  <div class="col-md-6 col-sm-6 col-xs-12 xdisplay_inputx form-group has-feedback">
								<input class="form-control has-feedback-left datetimepickerget" value="{{Input::old('start_date')}}" placeholder="Start date" name="start_date" aria-describedby="inputSuccess2Status2" type="text">
								<span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
								<span id="inputSuccess2Status2" class="sr-only">(success)</span>
							  </div>
						</div>
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">End Date <span class="required">*</span>
							</label>
							  <div class="col-md-6 col-sm-6 col-xs-12 xdisplay_inputx form-group has-feedback">
								<input class="form-control has-feedback-left datetimepickerget" placeholder="End date" value="{{Input::old('end_date')}}" name="end_date" aria-describedby="inputSuccess2Status2" type="text">
								<span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
								<span id="inputSuccess2Status2" class="sr-only">(success)</span>
							  </div>
						</div>

                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <button class="btn btn-primary" type="button">Cancel</button>
						  <button class="btn btn-primary" type="reset">Reset</button>
                          <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                      </div>

                    </form>
                  </div>
                </div>
              </div>
</div>
@include('includes.admin-footer')
