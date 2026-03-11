@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>Edit Testimonials</small></h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			  <a class="pull-right btnsss" href="<?php echo action('TestimonialsController@index')?>"> View all testimonials</a>
			</div>
		</div>
	</div>
	<div class="">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Edit Testimonials</h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br>
					<?php echo App\Helpers\Helpers::errormessage($errors);?>
					<?php echo App\Helpers\Helpers::flashMessage();?>
                    <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('TestimonialsController@edittestimonials',base64_encode(serialize($categories->id)))?>" method="post" enctype="multipart/form-data">
					 {{csrf_field()}}
					 <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Name<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input id="first-name" required="" type="text"  value="<?php echo $categories->name;?>" placeholder="enter name here" name="name" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
					<div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Message<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <textarea id="first-name" required=""   placeholder="enter message here" name="message" class="form-control"><?php echo $categories->message;?> </textarea>
                        </div>
                      </div>
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Upload image<span class="required">*</span>
							</label>
							  <div class="col-md-6 col-sm-6 col-xs-12">
								<input class="form-control" type="file" name="image[]">
							</div>
							<img src="<?php echo URL::asset('uploads/testimonials/'.$categories->image)?>" style="max-width:200px">
						</div>
						<div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <button type="submit" class="btn btn-success">Update Testimonials</button>
                        </div>
                      </div>

                    </form>
                  </div>
                </div>
              </div>
</div>
@include('includes.admin-footer')
