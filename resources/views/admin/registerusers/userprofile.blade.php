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
    <style type="text/css">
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
                            <h4 class="m-b-10">Edit User Profile</h4>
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
                                <a href="#!">Edit User Profile</a>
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
                                            <a class="pull-right btn btn-primary" href="{{route('allregisterusers')}}"> View all users </a>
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
                                        <h5>Edit User Profile</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <div style="text-align:center">
                                                @if ($message = Session::get('success'))
                                                    <div class="alert alert-success">
                                                        <p>{{ $message }}</p>
                                                    </div>
                                                @elseif($message = Session::get('warning'))
                                                    <div class="alert alert-warning">
                                                        <p>{{ $message }}</p>
                                                    </div>
                                                @elseif($message = Session::get('danger'))
                                                    <div class="alert alert-danger">
                                                        <p>{{ $message }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="{{route('updateuserprofile')}}" method="post">
                                                {{csrf_field()}}

                                                <input type="hidden" name="id" value="{{ $user->id }}">
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">User Name<span class="required">*</span>
                                                    </label>
                                                    <input required="required" value="<?php echo $user->username; ?>" placeholder="Enter username here" name="username" class="form-control" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Mobile<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" value="<?php echo $user->mobile?>" onkeypress='return isNumberKey(event)' placeholder="Enter mobile here" name="mobile" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>

                                                <div class="form-group">
                                                    <label class="control" for="first-name">Email<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" placeholder="Enter Email" value="<?php echo $user->email; ?>" name="email" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Date Of Birth<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control datepicker" type="text" min="0" placeholder="Enter Date" value="<?php echo $user->dob; ?>" name="date" aria-describedby="inputSuccess2Status2" required="">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-sm-3" style="padding:0px;">Gender</label>
                                                    <div class="col-sm-7">
                                                        <input <?php if($user->gender == "male"){ echo"checked"; } ?> type="radio" name="gender" value="male">Male
                                                        <input <?php if($user->gender == "female"){ echo"checked"; } ?> type="radio" name="gender" value="female">Female
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control" for="first-name">Address<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" placeholder="Enter Address" value="<?php echo $user->address?>" name="address" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>
                                                <div class="form-group" id="max_user">
                                                    <label class="control" for="first-name">Country<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" placeholder="Enter Country" value="<?php echo $user->country; ?>" name="country" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control" for="first-name">City<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" placeholder="Enter City" value="<?php echo $user->city?>" name="city" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control" for="first-name">State<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" placeholder="Enter State" value="<?php echo $user->state; ?>" name="state" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control" for="first-name">Pincode<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" placeholder="Enter Pincode" value="<?php echo $user->pincode; ?>" name="pincode" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control" for="first-name">Team Name<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" placeholder="Enter Team Name" value="<?php echo $user->team; ?>" name="team" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control" for="first-name">Refer code<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" placeholder="Enter Refer Code" value="<?php echo $user->refercode; ?>" name="refercode" aria-describedby="inputSuccess2Status2" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-sm-3" style="padding:0px;">Commission will be recieved</label>
                                                    <div class="col-sm-7">
                                                        <input <?php if($user->IsComm == "1"){ echo"checked"; } ?> type="radio" name="IsComm" value="1">Yes
                                                        <input <?php if($user->IsComm == "0"){ echo"checked"; } ?> type="radio" name="IsComm" value="0">No
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control" for="first-name">Refer URL<span class="required">*</span>
                                                    </label><br/>
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6">
                                                            <input type="text" readonly="true" value="https://myexpert11.com/register?getuserid=<?php echo base64_encode(serialize($user->id)); ?>" id="uval" class="form-control">
                                                        </div>
                                                        <div class="col-md-6 col-sm-6">
                                                            <button type="button" class="btn btn-info" onclick="myFunction();">Copy</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Update Profile</button>
                                                        <a class="btn btn-primary" onclick="window.location.reload()" type="button">Cancel</a>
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
                $("#multientryteam").show();
            }
            if($('input[name=is_bonus]').prop('checked')==false){
                $("input[name=multientry_limit]").prop('disabled', true);
                $("input[name=bonus_percentage]").prop('disabled', true);
                $("#bonuspercentage").hide();
                $("#multientryteam").hide();
            }
        }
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
                $("#multientryteam").show();
            }
            if($('input[name=is_bonus]').prop('checked')==false){
                $("input[name=multientry_limit]").prop('disabled', true);
                $("input[name=bonus_percentage]").prop('disabled', true);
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

        function myFunction() {
            /* Get the text field */
            var copyText = document.getElementById("uval");

            /* Select the text field */
            copyText.select();

            /* Copy the text inside the text field */
            document.execCommand("copy");
        }
    </script>
@endsection
