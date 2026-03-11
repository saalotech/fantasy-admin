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
                                        <h4 class="m-b-10">Contest Details</h4>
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
                                            <a href="#!">Contest Details</a>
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
                                                           <a class="pull-right btn btn-primary" href="{{route('challenges.viewchallenges')}}"> View all Contest </a>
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
                                                        	<?php foreach($findchallenge as $fmatch){

															?>
                                                           <div class="col-xs-12 col-sm-12 col-md-12">
                                                           		<div class="row">
	                                                           <div class="col-xs-6 col-sm-12 col-md-6">
		                                                           <div class="col-xs-12 col-sm-12 col-md-12">
										                              <div class="form-group">
										                                  <strong>Wining amount:</strong>
										                                  <td><?php echo ucwords($fmatch->win_amount);?></td>
										                              </div>
										                          </div>
										                          <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Entry fees:</strong>
								                                          <td><?php echo ucwords($fmatch->entryfee);?></td>
								                                      </div>
								                                  </div>
								                                  <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Maximum users:</strong>
								                                          <td><?php echo ucwords($fmatch->maximum_user);?></td>
								                                      </div>
								                                  </div>
								                                  <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Multiple Entry:</strong>
								                                          <?php if($fmatch->multi_entry==1){ echo 'Yes'; }else{ echo 'No'; };?>
								                                      </div>
								                                  </div>
								                                  <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Is running:</strong>
								                                          <?php if($fmatch->confirmed_challenge==1){ echo 'Yes'; }else{ echo 'No'; };?>
								                                      </div>
								                                  </div>
								                               </div>
							                                  <div class="col-xs-6 col-sm-12 col-md-6">
								                                  <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Confirm Contest:</strong>
								                                          <?php if($fmatch->is_running==1){ echo 'Yes'; }else{ echo 'No'; };?>
								                                      </div>
								                                  </div>
								                                  <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Is Bonus Allowed:</strong>
								                                          <?php if($fmatch->is_bonus==1){ echo 'Yes'; }else{ echo 'No'; };?>
								                                      </div>
								                                  </div>
								                                  <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Contest Category:</strong>
								                                          <?php
								                                          if(!empty($cat)){ echo  $cat->name;} ?>
								                                      </div>
								                                  </div>
								                                  @if($fmatch->is_bonus == 1)
								                                  <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Bonus Percentage:</strong>
								                                          <?php echo ($fmatch->bonus_type == 'Amount') ? '₹'.$fmatch->bonus_percentage : $fmatch->bonus_percentage.'%' ?>
								                                      </div>
								                                  </div>
								                                  <div class="col-xs-12 col-sm-12 col-md-12">
								                                      <div class="form-group">
								                                          <strong>Bonus Multi Entry Limit:</strong>
								                                          {{ $fmatch->multientry_limit }}
								                                      </div>
								                                  </div>
								                                  @endif
								                               </div>
							                              </div>
							                              </div>
														<?php  } ?>
										                    <div class="card-header">
		                                                        <h5>Add Price Card</h5>
		                                                    </div>
		                                                    <?php echo App\Helpers\Helpers::errormessage($errors);?>
															<?php echo App\Helpers\Helpers::flashMessage();?>
										                    <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="{{route('challenges.addpricecard',['id'=>$addcardid])}}" method="post" style="margin-top: 15px;">
																{{csrf_field()}}
																<div class="form-group">
											                        <label class="control-label" for="first-name">Start Position<span class="required">*</span>
											                        </label>
											                          <input id="first-name" required="" type="number" min="0" value="<?php echo $min_position;?>" placeholder="Enter entry fees here" readonly="" name="min_position" class="form-control">
											                    </div>
																<div class="form-group">
																	<label class="control-label" for="first-name">Number of winners<span class="required">*</span>
																	</label>
																	<input class="form-control" type="number" min="1" value="{{Request::old('winners')}}" placeholder="Enter number of winnners here" name="winners" aria-describedby="inputSuccess2Status2" required="">
																</div>
																<div class="form-group">
																	<label class="control-label" for="first-name">Price Amount In Rupees<span class="required">*</span>
																	</label>
																	<input type="number" name="price" class="form-control" id="rsss" onkeyup="rss();" placeholder="Enter Price Amount In Rupees" required="" min="0">
																</div>
																<div class="form-group">
																	<label class="control-label" for="first-name">Price Amount In Percentage<span class="required">*</span>
																	</label>
																	<input class="form-control" type="number" min="0" max="100" id="perrer" onkeyup="perrre();" placeholder="Enter Price Amount In Percentage" name="price_per" required="">
																</div>
											                    <div class="ln_solid"></div>
											                      <div class="form-group">
											                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
											                          <button type="submit" class="btn btn-success">Add Price Card</button>
											                        </div>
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
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">

														    <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
										                      <thead>
										                        <tr role="row">
																	<th class="sorting_asc">S No.</th>
																	<th class="sorting_asc">Min Position</th>
																	<th class="sorting_asc">Max Position</th>
																	<th class="sorting">wining users</th>
																	<th class="sorting">Each winner amount </th>
																	<th class="sorting">Each winner %</th>
																	<th class="sorting">Total amount</th>
																	<th class="sorting">Total % Amt</th>
																	<th class="sorting">Action</th>

																</tr>
										                      </thead>
															  <tbody>
													  <?php $per = 0;
													  $tper = 0;
													  $tamt = 0;
													  $twin = 0;
													  $totalper=0;
														if(!empty($findallpricecards)){
															$snoo=0;
															$countpricecards = count($findallpricecards);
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
																		<td><?php echo number_format($pricecars->price_per,2); ?></td>
																		<td><?php echo $pricecars->total; ?></td>
																		<?php $wamt = $fmatch->win_amount; $ttt = $pricecars->total;
																		if($wamt != 0){
																		    $totalper = ($ttt/$wamt)*100;
																		}
																		    $tper = $tper+$totalper;
																		    $tamt = $tamt+$ttt;
																		    $twin = $twin+$pricecars->winners;
																		?>
																		<td><?php echo number_format($totalper,2); ?></td>
																	<!--	<td><php echo $pricecars->description; ?></td>-->
																		<?php if($snoo==$countpricecards){ ?>
																			<td><a class="delbtn" href="{{route('challenges.deletepricecard',['id'=>base64_encode(serialize($pricecars->id))])}}" onclick="return confirm('Do you really want to delete?');" > Delete </a></td>
																		<?php } ?>
																	</tr>

																	<?php
																}
															?>
																	<tr>
																		<td></td>
																		<td></td>
																		<td>Total</td>
																		<?php ?>
																		<td><?php echo $twin; ?></td>
																		<td></td>
																		<td></td>
																		<td><?php echo $tamt; ?></td>
																		<td><?php echo $tper; ?></td>
																		<td></td>
																	</tr>
															<?php
														}
													  ?>
													   </tbody>
										                    </table>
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
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
                @endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
<script type="text/javascript">
	var winning_amount = '<?php echo $fmatch->win_amount;?>';
	function perrre(){
		var perr = $('#perrer').val();
		if(perr > 100 ){
			alert('You cannot enter more than 100%');
		}
		var result = (perr/100)*winning_amount;
		// alert(result);
		document.getElementById('rsss').value = result;
	}
	function rss(){
		var rss = $('#rsss').val();
		var result = (rss/winning_amount)*100;
		document.getElementById('perrer').value = result;
	}

</script>
@endsection
