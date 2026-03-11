{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding: 3px 6px;--}}
{{--	}--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--	@include('includes.admin-header')--}}

{{--        <!-- [ chat message ] end -->--}}
{{--        <div class="pcoded-main-container">--}}
{{--            <div class="pcoded-wrapper">--}}
{{--                @include('includes.admin-sidebar')--}}
@extends('layouts.master')
@section('style')
    <style type="text/css">--}}
        .btn{
            padding: 3px 6px;
        }
    </style>
@endsection
@section('content')
                <!-- [ navigation menu ] end -->
                <div class="pcoded-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="page-header-title">
                                        <h4 class="m-b-10">Contest Manager - Contest List</h4>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item">
                                            <a href="index-2.html">
                                                <i class="feather icon-home"></i>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="#!">Home</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="#!">Contest Manager - Contest List</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <!-- Zero config.table start -->
                                                <div class="card">
                                                    <div class="card-block">
                                                        <div class="dt-responsive">
                                                           <a class="pull-right btn btn-primary" href="{{route('challenges.addmatchchallenge')}}"><i class="fa fa-plus-circle"></i> Add New </a>
														  <?php
															if(isset($_GET['matchid'])){
														  ?>
														  <a class="pull-right btn btn-info" href="{{route('challenges.importdata',['id'=>$_GET['matchid']])}}"><i class="fa fa-download"></i> Import Default Contests </a>
														  <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Page-body end -->
                                </div>
                            </div>
                        </div>
                    <!-- [ breadcrumb ] end -->
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <!-- Zero config.table start -->
                                                <div class="card">
                                                    <div class="card-block">
                                                        <div class="dt-responsive">
                                                           <?php echo App\Helpers\Helpers::errormessage($errors);?>
															<?php echo App\Helpers\Helpers::flashMessage();?>
													 <form action="{{route('challenges.createchallenge')}}" method="get">
													 <?php
														$matches="";

													 ?>
													 <?php
														$getmatchid="";
														if(isset($_GET['matchid'])){
															$getmatchid = $_GET['matchid'];
														}
													 ?>
														<div class="col-md-3 col-sm-3" style="float: left;">
															<select class="form-control" name="matchid" onchange="this.form.submit()">
																<option value=""> Select Match </option>
																<?php
																	if(!empty($findalllistmatches)){
																		foreach($findalllistmatches as $matches){
																			?>
																			<option value="<?php echo $matches->matchkey; ?>" <?php if($matches->matchkey==$getmatchid){ echo 'selected'; }?>> <?php echo ucwords($matches->matchname);?> ({{Carbon\Carbon::parse($matches->start_date)->diffForHumans()}})</option>
																			<?php
																		}
																	}
																?>
															</select>
														</div>
														<div class="col-md-3 col-sm-3" style="float: left;">
															<input type="submit" class="btn btn-info" value="Search Leagues">
															<a href="{{route('challenges.createchallenge')}}" class="btn btn-info">Reset</a>
														</div>
													 </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Page-body end -->
                                </div>
                            </div>
                        </div>
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <!-- Zero config.table start -->
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>Contest Manager - Contest List</h5>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <?php
																$matchkey="";
																	if(!empty($allchallenges)){
																		foreach($allchallenges as $challenge){
																			$matchkey=$challenge->matchkey;
																			?>
																			<?php if($challenge->grand==1){ ?>
																				<div class="x_panel tile" style="padding:0px;background:#e7edff">
																			<?php }
																				else if($challenge->marathon==1){
																					?>
																				<div class="x_panel tile" style="padding:0px;background:#dbffdb">
																					<?php
																				}
																				else{
																					?>
																					<div class="x_panel tile" style="padding:0px;">
																					<?php
																				}
																			?>
																			<table class="countries_list" style="border-bottom: 1px solid #b4b4b4;">
													                            <tbody>
																				<?php if($challenge->marathon!=1){ ?>

																				<?php } else{
																					?>
																					<tr>
													                                <td>Marathon Challenge</td>
													                                <td class="fs15 fw700 text-right">

																					</td>
													                              </tr>
																					<?php
																				}?>
													                              <tr>
													                                <td>Win Amount</td>
													                                <td class="fs15 fw700 text-right"><?php echo $challenge->win_amount;?></td>
													                              </tr>
													                              <tr>
													                                <td>Leauge Size</td>
													                                <td class="fs15 fw700 text-right"><?php echo $challenge->maximum_user;?></td>
													                              </tr>
													                              <tr>
													                                <td>Entry Fee</td>
													                                <td class="fs15 fw700 text-right"><?php echo $challenge->entryfee;?></td>
													                              </tr>
													                              <tr>
													                                <td>Leauge Type</td>
													                                <td class="fs15 fw700 text-right"><?php if($challenge->confirmed_challenge==1){ echo 'Confirmed Leauge'; }else{ echo ''; }?></td>
													                              </tr>
																				  <tr>
													                                <td>Multi Entry</td>
													                                <td class="fs15 fw700 text-right"><?php if($challenge->multi_entry==1){ echo 'Yes'; }else{ echo ''; }?></td>
													                              </tr>
																				   <tr>
													                                <td>Auto Repeat</td>
													                                <td class="fs15 fw700 text-right"><?php if($challenge->is_running==1){ echo 'Yes'; }else{ echo 'No'; }?></td>
													                              </tr>
																				   <tr>
													                                <td>Joined Users</td>
													                                <!--<td>{{ $challenge->id }}</td>-->
													                                <td class="fs15 fw700 text-right"><?php if($challenge->joinedusers!=0){ echo $challenge->joinedusers; }else{ echo 'No'; }?></td>
													                              </tr>
																				  <?php if($challenge->marathon!=1){ ?>
																				   <tr>
																						<td>Price Card</td>
																						<td class="fs15 fw700 text-right"><a href="{{route('challenges.addmatchpricecard',['id'=>base64_encode(serialize($challenge->id))])}}" style="text-decoration:underline;">Add/Edit</a></td>
													                              </tr>
																				  <?php } else{
																					  ?>
																					  <tr>
																						<td>Price Card</td>
																						<td class="fs15 fw700 text-right"><a href="{{route('challenges.addmatchpricecard',['id'=>base64_encode(serialize($challenge->id))])}}" style="text-decoration:underline;">Add/Edit</a></td>
													                              </tr>
																					  <?php
																				  }?>
																				   <tr>
													                                <td>Created Date</td>
													                                <td class="fs15 fw700 text-right"><?php echo date('d-M-y h;i:s',strtotime($challenge->created_at))?></td>
													                              </tr>
																				   <tr>
													                                <td>Created By</td>
																					<?php
																						$findteam = "";
																						if($challenge->created_by!=0){
																							$findteamaname = DB::table('registerusers')->where('id',$challenge->created_by)->select('team')->first();
																							$findteam = $findteamaname->team;
																						}
																					?>
													                                <td class="fs15 fw700 text-right"><?php echo $findteam; ?></td>
													                              </tr>
													                              <tr>
													                                  <td>Contest Category</td>
													                                  <td class="fs15 fw700 text-right">
    													                                  <?php $contest_cat = DB::table('contest_categories')->where('id',$challenge->contest_cat)->first();
    													                                  if(!empty($contest_cat)){
    													                                        echo $contest_cat->name;
    													                                   } ?>
													                                  </td>
													                              </tr>
													                            </tbody>
													                          </table>
													                        </div>
																			<?php
																				$findjoinedleauges = DB::table('joinedleauges')->where('challengeid',$challenge->id)->get();
																			?>
																			<div class="x_content" style="border-bottom: 1px solid #b4b4b4;padding: 2px;margin-bottom: 30px;">
																			    <?php if($challenge->status != 'canceled'){ ?>
																					<center style="text-align: left;margin-top: 10px;margin-bottom: 10px;">
																			<a href="{{route('challenges.editmatchchallenge',['challengeid'=>base64_encode(serialize($challenge->id))])}}" class="btn btn-primary btn-flat" style="cursor: pointer">
																					Edit
																		</a>
																								<a href="{{route('challenges.contestcancel',['id'=>base64_encode(serialize($challenge->id))])}}" class="btn btn-primary btn-flat" style="cursor: pointer">
																									Cancel Contest
																								</a>
    																				<?php if($challenge->joinedusers==0){ ?>
    																								<a href="{{route('challenges.delmatchchallenge',['challengeid'=>base64_encode(serialize($challenge->id))])}}" class="btn btn-primary btn-flat" style="cursor: pointer">
    																									Delete
    																								</a>                           </center>

    																				<?php }else{
    																					?>
    																					</center>
    																					<center style="text-align: left;margin-top: 10px;margin-bottom: 10px;">
    																						<a class="btn btn-success btn-flat" style="cursor: pointer">
    																							Contest Joined
    																						</a>
    																					</center>
    																				<?php }
    																				}else{
																					?>
																					<center style="text-align: left;margin-top: 10px;margin-bottom: 10px;">
																							<a class="btn btn-danger btn-flat" style="cursor: pointer">
																							Contest Cancel
																						</a>
																					</center>
																					<?php
																				} ?>
																				</div>
																	<?php } } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Page-body end -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
{{--        </div>--}}
{{--    </div>--}}
                @endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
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
@endsection
