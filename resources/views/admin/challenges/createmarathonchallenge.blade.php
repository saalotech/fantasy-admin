@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
  <div class="">
	<div class="page-title">
	  <div class="title_left">
		<h3>Marathon Challenge Manager - Marathon Challenge List</small></h3>
	  </div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			  <a class="pull-right btnsss" href="<?php echo action('ChallengesController@addmarathonchallenge')?>"><i class="fa fa-plus-circle"></i> Add New </a>
			  <?php
				if(isset($_GET['matchid'])){
			  ?>
			  <!--<a class="pull-right btnsss" href="<?php // echo action('ChallengesController@importmarathondata',$_GET['matchid'])?>"><i class="fa fa-download"></i> Import From Passport </a>-->
			  <?php } ?>
			</div>
		</div>
	</div>
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			<?php echo App\Helpers\Helpers::errormessage($errors);?>
					<?php echo App\Helpers\Helpers::flashMessage();?>
			 <form action="<?php echo action('ChallengesController@createmarathonchallenge');?>" method="get">
			 <?php
				$matches="";

			 ?>
			 <?php
				$getmatchid="";
				if(isset($_GET['matchid'])){
					$getmatchid = $_GET['matchid'];
				}
			 ?>
				<div class="col-md-3 col-sm-3">
					<select class="form-control" name="matchid">
						<option value=""> Select Series </option>
						<?php
							if(!empty($findalllistmatches)){
								foreach($findalllistmatches as $matches){
									?>
									<option value="<?php  echo $matches->id; ?>" <?php  if($matches->id==$getmatchid){ echo 'selected'; }?>> <?php  echo ucwords($matches->name);?> </option>
									<?php
								}
							}
						?>
					</select>
				</div>
				<div class="col-md-3 col-sm-3">
					<input type="submit" class="btn btn-info" value="Search challenges">
					<a href="<?php echo action('ChallengesController@createmarathonchallenge');?>" class="btn btn-info">Reset</a>
				</div>
			 </form>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12" style="padding:0px;">
			<?php
			$matchkey="";
				if(!empty($allchallenges)){
					foreach($allchallenges as $challenge){
						$matchkey=$challenge->matchkey;
						?>
						<div class="col-md-3 col-sm-3 col-xs-12">
              <div class="x_panel tile" style="padding:0px;">
                <div class="x_title" style="padding-bottom:0px;padding:0px 10px;margin-bottom:0px;">
                  <h2 style="margin-top:10px;">Win - <?php echo $challenge->win_amount?></h2>
                  <ul class="nav navbar-right panel_toolbox">
                   <li class="pull-right" style="margin-top:2px;"><a class="close-link pull-right"><i class="fa fa-close"></i></a>
                    </li>
                  </ul>
                  <div class="clearfix"></div>
                </div>
                <div class="x_content  fixed_height_270" style="padding:0px;margin-top:0px;">
                  <table class="countries_list">
                            <tbody>
                              <tr>
                                <td>Is Grand Challenge</td>
                                <td class="fs15 fw700 text-right">
									<input type="radio" name="grand_challenge" value="<?php echo $challenge->id; ?>" <?php if($challenge->grand==1){ echo 'checked'; }  ?> onchange="add_to_grand(this.value);" >
								</td>
                              </tr>
                              <tr>
                                <td>Win Amount</td>
                                <td class="fs15 fw700 text-right"><?php echo $challenge->win_amount;?></td>
                              </tr>
                              <tr>
                                <td>Challenge Size</td>
                                <td class="fs15 fw700 text-right"><?php echo $challenge->maximum_user;?></td>
                              </tr>
                              <tr>
                                <td>Entry Fee</td>
                                <td class="fs15 fw700 text-right"><?php echo $challenge->entryfee;?></td>
                              </tr>
							  <tr>
                                <td>Best matches</td>
                                <td class="fs15 fw700 text-right"><?php echo $challenge->bestmatches;?></td>
                              </tr>
                              <tr>
                                <td>Challenge Type</td>
                                <td class="fs15 fw700 text-right"><?php if($challenge->confirmed_challenge==1){ echo 'Confirmed challenge'; }else{ echo ''; }?></td>
                              </tr>
							   <tr>
                                <td>Auto Repeat</td>
                                <td class="fs15 fw700 text-right"><?php if($challenge->is_running==1){ echo 'Yes'; }else{ echo 'No'; }?></td>
                              </tr>
							  <tr>
                                <td>Price Card</td>
								<td class="fs15 fw700 text-right"><a href="<?php echo action('ChallengesController@addmatchpricecard',base64_encode(serialize($challenge->id)))?>" style="text-decoration:underline;">Add/Edit</a></td>
                              </tr>
							   <tr>
                                <td>Created Date</td>
                                <td class="fs15 fw700 text-right"><?php echo date('d-M-y h;i:s',strtotime($challenge->created_at))?></td>
                              </tr>
							   <tr>
                                <td>Created By</td>
                                <td class="fs15 fw700 text-right"></td>
                              </tr>
                            </tbody>
                          </table>
                </div>
				<div class="x_content" style="border-top: 1px solid #b4b4b4;padding: 2px;background-color: #fff;">
					<center>
                                <a href="<?php echo action('ChallengesController@editmatchchallenge',base64_encode(serialize($challenge->id)))?>" class="btn btn-primary btn-flat" style="cursor: pointer">
                                    Edit
                                </a>
                                <a href="<?php echo action('ChallengesController@delmatchchallenge',base64_encode(serialize($challenge->id)))?>" class="btn btn-primary btn-flat" style="cursor: pointer">
                                    Delete
                                </a>                           </center>
				</div>
              </div>
            </div>
						<?php
					}
				}
			?>
		</div>
	</div>
</div>
<script>
	function add_to_grand(id){
		var matchkey='<?php echo $matchkey; ?>';
		if(id!=""){
			$("#loadingshow").show();
				$.ajax({
				   type:'POST',
				   url:'<?php echo Config::get('constants.PROJECT_URL');?>ajax/addtogrand',
				   // url:'http://localhost/select2win/ajax/addtogrand',
				   data:'_token =<?php echo csrf_token();?>&id='+id+'&matchkey='+matchkey,
				   success:function(data){
					   $("#loadingshow").hide();
					  location.reload();
					}
				});
		}
	}
</script>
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
