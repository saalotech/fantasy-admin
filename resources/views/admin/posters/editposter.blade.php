@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>Edit Poster</small></h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			  <a class="pull-right btnsss" href="<?php echo action('PosterController@viewposters')?>"> View all posters </a>
			</div>
		</div>
	</div>
	<div class="">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Edit Poster</h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br>
					<?php echo App\Helpers\Helpers::errormessage($errors);?>
					<?php echo App\Helpers\Helpers::flashMessage();?>
                    <form id="demo-form2" data-parsley-validate="" enctype="multipart/form-data" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('PosterController@editposter',$findimages->id)?>" method="post">
					{{csrf_field()}}
						  <div class="form-group">
							<label> Upload Image </label>
							<input type="file" name="image[]">
						  </div>
						  <img src="<?php echo URL::asset('uploads/posters/'.$findimages->image)?>" style="width:100px;">
						  <div class="ln_solid"></div>
						  <div class="form-group">
							<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
							  <button type="submit" class="btn btn-success">Update Poster</button>
							</div>
						  </div>
                    </form>
                  </div>
                </div>
              </div>
</div>
@include('includes.admin-footer')
