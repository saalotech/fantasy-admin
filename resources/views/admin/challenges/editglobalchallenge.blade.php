{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--  .btn{--}}
{{--    padding: 3px 6px;--}}
{{--  }--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--  @include('includes.admin-header')--}}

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
                                        <h4 class="m-b-10">Edit Global Contest</h4>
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
                                            <a href="#!">Edit Global Contest</a>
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
                                                          <a class="pull-right btn btn-primary" href="{{route('challenges.viewchallenges')}}"> View all global Contest </a>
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
                                                        <h5>Edit Global Contest</h5>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                                          <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="{{route('challenges.editglobalchallenge',['id'=>base64_encode(serialize($challenge->id))])}}" method="post">
                                                            {{csrf_field()}}
                                                            <div class="form-group">
                                                                <label class="control-label col-sm-3" style="padding:0px;">
                                                                 Contest Type</label>
                                                              <div class="col-sm-7">
                                                                 <input disabled="" <?php if($challenge->contest_type == "Amount"){ echo"checked"; } ?> type="radio" name="contest_type" value="Amount">Amount Based Contest
                                                                 <input disabled="" <?php if($challenge->contest_type == "Percentage"){ echo"checked"; } ?> type="radio" name="contest_type" value="Percentage"> Percentage based
                                                              </div>
                                                            </div>
                                                            <div class="form-group">
                                                              <label class="control-label" for="first-name">Contest Category<span class="required">*</span>
                                                              </label>
                                                              <select name="contest_cat" class="form-control" required="">
                                                                <option>Select Contest Category</option>
                                                                <?php $data = DB::table('contest_categories')->get(); ?>
                                                                @foreach($data as $value)
                                                                    <option <?php if($value->id == $challenge->contest_cat){ echo "selected"; } ?>  value="<?php echo $value->id; ?>"><?php echo $value->name; ?></option>
                                                                @endforeach
                                                              </select>
                                                            </div>
                                                            <div class="form-group">
                                                              <label class="control-label" for="first-name">Entry fee<span class="required">*</span>
                                                              </label>
                                                              <input id="first-name" required="required" value="<?php echo $challenge->entryfee?>" placeholder="enter entry fees here" name="entryfee" class="form-control" type="text">
                                                            </div>
                                                            <div class="form-group">
                                                              <label class="control-label" for="first-name">wining amount <span class="required">*</span>
                                                              </label>
                                                                <input class="form-control" value="<?php echo $challenge->win_amount?>" placeholder="enter wining amount here" name="win_amount" aria-describedby="inputSuccess2Status2" type="text">
                                                            </div>
                                                            <div class="form-group" id="max_user">
                                                              <label class="control" for="first-name">Maximum number of users <span class="required">*</span>
                                                              </label>
                                                                <input class="form-control" placeholder="Enter maximum number of users" value="<?php echo $challenge->maximum_user?>" name="maximum_user" aria-describedby="inputSuccess2Status2" type="text">
                                                            </div>
                                                            <div class="form-group" id="pert" style="display: none;">
                                                              <label class="control-label" for="first-name">Percentage of users who will win (In case of percentage)<span class="required">*</span>
                                                              </label>
                                                              <input disabled="" id="ch1" class="form-control" type="number" min="0" placeholder="Enter percentage of users winnig this challenge" value="<?php echo $challenge->winning_percentage?>" name="winning_percentage" aria-describedby="inputSuccess2Status2" required="">
                                                            </div>
                                                            <div class="form-group">
                                                              <label class="control-label" style="padding:0px;">
                                                                 Multi Entry</label>
                                                                 <input type="checkbox" name="multi_entry" value="1" <?php if($challenge->multi_entry==1){ echo 'checked'; }?>>
                                                            </div>
                                                            <div class="form-group" id="multiteam" style="display:none;">
                                                              <label class="control-label"  style="padding:0px;">
                                                                  Number of Multi Entry Team</label>
                                                                  <input type="number" name="multi_team" min="1" max = "11" value="<?php echo $challenge->multi_team;?>">
                                                          </div>
                                                            <div class="form-group">
                                                              <label class="control-label" style="padding:0px;">
                                                                 Confirmed Contest</label>s
                                                                 <input type="checkbox" name="confirmed_challenge" value="1" <?php if($challenge->confirmed_challenge==1){ echo 'checked'; }?>>
                                                            </div>
                                                            <div class="form-group">
                                                              <label class="control-label" style="padding:0px;">
                                                                Is Running</label>
                                                                 <input type="checkbox" name="is_running" value="1" <?php if($challenge->is_running==1){ echo 'checked'; }?>>
                                                            </div>
                                                            <div class="form-group">
                                                              <label class="control-label" style="padding:0px;">
                                                                Is Bonus Allowed</label>
                                                                 <input type="checkbox"  name="is_bonus" value="1" <?php if($challenge->is_bonus==1){ echo 'checked'; }?>>
                                                            </div>
                                                            <div class="form-group" id="bonustype" style="display:none;">
                                                                <label class="control-label col-sm-3" style="padding:0px;">Bonus Type</label>
                                                                <div class="col-sm-7">
                                                                    <input type="radio" <?php if($challenge->bonus_type == 'Amount'){ echo "checked"; } ?> name="bonus_type" checked="" value="Amount">Amount Based Bonus
                                                                    <input type="radio" <?php if($challenge->bonus_type == 'Percentage' || $challenge->bonus_type == ''){ echo "checked"; } ?> name="bonus_type" value="Percentage"> Percentage based Bonus
                                                                </div>
                                                            </div>
                                                            <div class="form-group" id="bonuspercentage" style="display:none;">
                                                              <label class="control-label" style="padding:0px;">
                                                                Bonus Percentage (No need to enter % here. Just enter number here)</label>
                                                                 <input disabled="" id="ch2" type="text" class="form-control"  name="bonus_percentage" value="<?php echo $challenge->bonus_percentage; ?>">
                                                            </div>
															<div class="form-group" id="multientryteam" style="display:none;">
                                                              <label class="control-label" style="padding:0px;">
                                                                Multientry Team Number</label>
                                                                 <input disabled="" id="ch3" type="text" class="form-control"  name="multientry_limit" value="<?php echo $challenge->multientry_limit; ?>">
                                                            </div>
															<div class="form-group">
                                                              <label class="control-label" style="padding:0px;"  >
                                                                Special Entry</label>
                                                                 <input type="checkbox"  name="se" value="1" <?php if($challenge->se==1){ echo 'checked'; }?>>
                                                            </div>
                                                            <div class="form-group">
                                                              <label class="control-label" style="padding:0px;">
                                                                  Is Rejoin</label>
                                                              <input type="checkbox"  name="rejoin" value="1" <?php if($challenge->rejoin==1){ echo 'checked'; }?>>
                                                          </div>
															<div class="form-group" id="se1" style="display:none;">

                                                              <label class="control-label" style="padding:0px;">
                                                                Bonus Allowed</label>
                                                                 <input disabled="" id="sei1" type="text" class="form-control"  name="sebonus" value="<?php echo $challenge->sebonus; ?>">
                                                            </div>
															<div class="form-group" id="se2" style="display:none;">
                                                              <label class="control-label" style="padding:0px;">
                                                                Which Team To Give</label>
                                                                 <input disabled="" id="sei2" type="text" class="form-control"  name="seteam" value="<?php echo $challenge->seteam; ?>">
                                                            </div>
                                                            <div class="ln_solid"></div>
                                                            <div class="form-group">
                                                              <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                                <button type="submit" class="btn btn-success">Update Contest</button>
                                                                <a class="btn btn-primary" href="" type="button">Cancel</a>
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
                    </div>
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
                @endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
<script>
if($('input[name=is_bonus]:checked')){
    if($('input[name=is_bonus]').prop('checked')==true){
    $("input[name=bonus_percentage]").prop('disabled', false);
    $("input[name=multientry_limit]").prop('disabled', false);
    $("#bonuspercentage").show();
    $("#bonustype").show();
  $("#multientryteam").show();
  }
  if($('input[name=is_bonus]').prop('checked')==false){
    $("input[name=multientry_limit]").prop('disabled', true);
    $("input[name=bonus_percentage]").prop('disabled', true);
    $("#bonuspercentage").hide();
    $("#bonustype").hide();
  $("#multientryteam").hide();
  }
}
if($('input[name=se]:checked')){
    if($('input[name=se]').prop('checked')==true){
        $("input[name=sebonus]").prop('disabled', false);
    $("input[name=seteam]").prop('disabled', false);
    $("input[name=sebonus]").prop('required', true);
    $("input[name=seteam]").prop('required', true);
    $("#se1").show();
    $("#se2").show();
	}
  if($('input[name=se]').prop('checked')==false){
    $("input[name=sebonus]").prop('disabled', true);
    $("input[name=seteam]").prop('disabled', true);
    $("input[name=sebonus]").prop('required', true);
    $("input[name=seteam]").prop('required', true);
    $("#se1").hide();
    $("#se2").hide();
  }
}
$('input[name=se]').change(function() {
	if($('input[name=se]').prop('checked')==true){
		$('input[name=sebonus]').val('');
		$('input[name=seteam]').val('');
		$("input[name=sebonus]").prop('disabled', false);
    $("input[name=seteam]").prop('disabled', false);
    $("input[name=sebonus]").prop('required', false);
    $("input[name=seteam]").prop('required', false);
    $("#se1").show();
    $("#se2").show();
	}
  if($('input[name=se]').prop('checked')==false){
    $("input[name=sebonus]").prop('disabled', true);
    $("input[name=seteam]").prop('disabled', true);
    $("input[name=sebonus]").prop('required', true);
    $("input[name=seteam]").prop('required', true);
    $("#se1").hide();
    $("#se2").hide();
  }

});
if ($('input[name=contest_type]:checked').val() == "Amount") {
      $('#pert').hide();
      $('#max_user').show();
      $("#ch1").prop('disabled', true);
  }
  if ($('input[name=contest_type]:checked').val() == "Percentage") {
      $('#pert').show();
      $('#max_user').hide();
      $("#ch1").prop('disabled', false);
  }
$('input[name=is_bonus]').change(function() {
	if($('input[name=is_bonus]').prop('checked')==true){
    $('input[name=multientry_limit]').val('');
    $('input[name=bonus_percentage]').val('');
    $("input[name=bonus_percentage]").prop('disabled', false);
    $("input[name=multientry_limit]").prop('disabled', false);
    $("#bonuspercentage").show();
    $("#bonustype").show();
  $("#multientryteam").show();
  }
  if($('input[name=is_bonus]').prop('checked')==false){
    $("input[name=multientry_limit]").prop('disabled', true);
    $("input[name=bonus_percentage]").prop('disabled', true);
    $("#bonustype").hide();
    $("#bonuspercentage").hide();
  $("#multientryteam").hide();
  }
});
$("input[name=contest_type]").change(function () {
  if ($('input[name=contest_type]:checked').val() == "Amount") {
      $('#pert').hide();
      $('#max_user').show();
      $("#ch1").prop('disabled', true);
  }
  if ($('input[name=contest_type]:checked').val() == "Percentage") {
      $('#pert').show();
      $('#max_user').hide();
      $("#ch1").prop('disabled', false);
  }
});
$('input[name=multi_entry]').change(function() {
    if($('input[name=multi_entry]').prop('checked')==true){
    $("#multiteam").show();
  }
  if($('input[name=multi_entry]').prop('checked')==false){
  $("#multiteam").hide();
  }
});
</script>
@endsection
