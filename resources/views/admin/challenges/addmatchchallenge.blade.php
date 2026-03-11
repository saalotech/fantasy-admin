{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--  .btn{--}}
{{--    padding: 3px 6px;--}}
{{--  }--}}
{{--  .card .card-header span{--}}
{{--    display: inline-block;--}}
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
        .card .card-header span{
            display: inline-block;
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
                            <h4 class="m-b-10">Add Match League</h4>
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
                                <a href="#!">Add Match League</a>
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
                                            <a class="pull-right btn btn-primary" href="<?php echo action('ChallengesController@createchallenge')?>"> Go Back </a>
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
                                        <h5>Add Match League</h5>
                                        <div class="card-block">
                                            <div class="dt-responsive table-responsive">
                                                <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                                <?php echo App\Helpers\Helpers::flashMessage();?>
                                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('ChallengesController@addmatchchallenge'); ?>" method="post">
                                                    {{csrf_field()}}
                                                    <div class="form-group">
                                                        <label class="control-label" for="first-name">Select Match<span class="required">*</span>
                                                        </label>
                                                        <select class="form-control" name="matchkey">
                                                            <option value=""> Select Match </option>
                                                            <?php
                                                            if(!empty($findalllistmatches)){
                                                            foreach($findalllistmatches as $match){
                                                            ?>
                                                            <option value="<?php echo $match->matchkey;?>"> <?php echo $match->matchname;?> </option>
                                                            <?php
                                                            }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" style="padding:0px;">
                                                            Contest Type</label>
                                                        <div class="col-sm-7">
                                                            <input type="radio" name="contest_type" checked="" value="Amount">Amount Based Contest
                                                            <input type="radio" name="contest_type" value="Percentage"> Percentage based
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" for="first-name">Contest Category<span class="required">*</span>
                                                        </label>
                                                        <select name="contest_cat" class="form-control" required="">
                                                            <option>Select Contest Category</option>
                                                            <?php $data = DB::table('contest_categories')->get(); ?>
                                                            @foreach($data as $value)
                                                                <option value="<?php echo $value->id; ?>"><?php echo $value->name; ?></option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" for="first-name">Entry fee<span class="required">*</span>
                                                        </label>
                                                        <input id="first-name" required="" type="number" min="0" value="{{Input::old('entryfee')}}" placeholder="enter entry fees here" name="entryfee" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" for="first-name">wining amount <span class="required">*</span>
                                                        </label>
                                                        <input class="form-control" type="number" min="0" value="{{Input::old('win_amount')}}" placeholder="enter wining amount here" name="win_amount" aria-describedby="inputSuccess2Status2" required="">
                                                    </div>
                                                    <div class="form-group" id="max_user">
                                                        <label class="control-label" for="first-name">Maximum number of users <span class="required">*</span>
                                                        </label>
                                                        <input class="form-control" type="number" min="0" placeholder="Enter maximum number of users" value="{{Input::old('maximum_user')}}" name="maximum_user" aria-describedby="inputSuccess2Status2">
                                                    </div>
                                                    <div class="form-group" id="pert" style="display: none;">
                                                        <label class="control-label" for="first-name">Percentage of users who will win (In case of percentage)<span class="required">*</span>
                                                        </label>
                                                        <input disabled="" id="ch1" class="form-control" type="number" min="0" placeholder="Enter percentage of users winnig this challenge" value="{{Input::old('winning_percentage')}}" name="winning_percentage" aria-describedby="inputSuccess2Status2" required="">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" style="padding:0px;">
                                                            Multi Entry</label>
                                                        <input type="checkbox" name="multi_entry" value="1">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" style="padding:0px;">
                                                            Confirmed Contest</label>
                                                        <input type="checkbox" name="confirmed_challenge" value="1">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" style="padding:0px;">
                                                            Is Running</label>
                                                        <input type="checkbox" name="is_running" value="1">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" style="padding:0px;">
                                                            Is Bonus Allowed</label>
                                                        <input type="checkbox"  name="is_bonus" value="1">
                                                    </div>
                                                    <div class="form-group" id="bonustype" style="display:none;">
                                                        <label class="control-label col-sm-3" style="padding:0px;">Bonus Type</label>
                                                        <div class="col-sm-7">
                                                            <input type="radio" name="bonus_type" checked="" value="Amount">Amount Based Bonus
                                                            <input type="radio" name="bonus_type" value="Percentage"> Percentage based Bonus
                                                        </div>
                                                    </div>
                                                    <div class="form-group" id="bonuspercentage" style="display:none;">
                                                        <label class="control-label" style="padding:0px;">
                                                            Bonus Percentage (No need to enter % here. Just enter number here)</label>
                                                        <input disabled="" id="ch2" type="text" class="form-control"  name="bonus_percentage" value="100">
                                                    </div>
                                                    <div class="form-group" id="multientryteam" style="display:none;">
                                                        <label class="control-label" style="padding:0px;">
                                                            Multientry Team Number</label>
                                                        <input disabled="" id="ch3" type="text" class="form-control"  name="multientry_limit" value="">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" style="padding:0px;">
                                                            Special Entry</label>
                                                        <input type="checkbox"  name="se" value="1">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" style="padding:0px;">
                                                            Is Rejoin</label>
                                                        <input type="checkbox"  name="rejoin" value="1">
                                                    </div>
                                                    <div class="form-group" id="se1" style="display:none;">

                                                        <label class="control-label" style="padding:0px;">
                                                            Bonus Allowed</label>
                                                        <input disabled="" id="sei1" type="text" class="form-control"  name="sebonus" value="">
                                                    </div>
                                                    <div class="form-group" id="se2" style="display:none;">
                                                        <label class="control-label" style="padding:0px;">
                                                            Which Team To Give</label>
                                                        <input disabled="" id="sei2" type="text" class="form-control"  name="seteam" value="">
                                                    </div>
                                                    <div class="ln_solid"></div>
                                                    <div class="form-group">
                                                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                            <button type="submit" class="btn btn-success">Add Challenge</button>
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
    </div>
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
    <script>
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
    </script>
@endsection
