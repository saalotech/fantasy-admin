@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Testimonials List</small></h3>
              </div>
		
            </div>

            <div class="clearfix"></div>
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
				  <a class="pull-right btnsss" href="<?php echo action('TestimonialsController@addtestimonial')?>"> Add new testimonials</a>
				</div>
			</div>
			<?php
				if(isset($categories)){
			?>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
					
                    <h2>All Players list</h2>
                    
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div>
					<div class="row">
					<div class="col-sm-12">
					<table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                      <thead>
                        <tr role="row">
							<th class="sorting_asc">S No.</th>
							<th class="sorting_asc"> Name</th>
							<th class="sorting_asc">Message</th>
							<th class="sorting_asc">Image</th>
							<th class="sorting">Action</th>
							
						</tr>
                      </thead>

					<tbody>
					<?php if(!empty($categories)){ $sno=1;?>
					<?php foreach($categories as $player){ 
						
					?>
					<tr role="row" class="odd">
						  <td class="sorting_1"><?php echo $sno;?></td>
                          <td class="sorting_1"><?php echo $player->name;?></td>
                          <td class="sorting_1"><?php echo $player->message;?></td>
                          <td class="sorting_1"><img src="<?php echo URL::asset('uploads/testimonials/'.$player->image)?>" style="max-width:100px"></td>
                          
                         <td>
						    <a href="<?php echo action('TestimonialsController@edittestimonials',base64_encode(serialize($player->id)))?>" class="editbtn">Edit</a>
						    <a href="<?php echo action('TestimonialsController@deletetestimonials',base64_encode(serialize($player->id)))?>" class="delbtn">Delete</a>
						   
						 </td>
					</tr>
					<?php $sno++; } ?>
					<?php } else{
						?>
						<tr role="row" class="odd">
						<td colspan="7" style="text-align:center">No Results Available</td>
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
			</div>
          </div>
		<?php } ?>
        </div>
		
@include('includes.admin-footer')