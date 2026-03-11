@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>View All Posters</small></h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<!--<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			  <a class="pull-right btnsss" href="<?php // echo action('TeamsController@addteams')?>"> Add New Teams </a>
			</div>
		</div>
	</div>-->
	<div class="clearfix"></div>
	
	<div class="">
                <div class="x_panel">
					<div class="row">
              <div class="">
			  <?php if(isset($findallposters)){ ?>
					
                <div class="x_panel">
                  <div class="x_title">
                    <h2>All Posters list</h2>
                  
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div>
					<div class="row">
					<div class="col-sm-12" style="padding:0px;">
					
					<table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                      <thead>
                        <tr role="row">
							<th class="sorting_asc">S No.</th>
							<th class="sorting_asc">Image</th>
							<th class="sorting_asc">Action</th>
							
						</tr>
                      </thead>

					<tbody>
					<?php if(!empty($findallposters)){ ?>
					<?php $sno=1;?>
					<?php foreach($findallposters as $fmatch){ 
						
					?>
					<tr role="row" class="odd">
						<td><?php echo $sno; ?></td>
						<td><img src="<?php echo URL::asset('uploads/posters/'.$fmatch->image)?>" style="width:100px;"></td>
						<td>
							<a class="btn btn-primary" href="<?php echo action('PosterController@editposter',$fmatch->id)?>">Edit </a>
							<a class="btn btn-danger" href="<?php echo action('PosterController@deleteposter',$fmatch->id)?>">Delete </a>
						</td>
					</tr>
					<?php $sno++; } ?>
					<?php } else{
						?>
						<tr role="row" class="odd">
						<td colspan="2" style="text-align:center">No Results Available</td>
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