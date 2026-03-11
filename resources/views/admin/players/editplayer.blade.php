{{--@include('includes.mainheader')--}}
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
    <style type="text/css">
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
                            <h4 class="m-b-10">Edit Players</h4>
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
                                <a href="#!">Edit Players</a>
                            </li>
                        </ul>
                    </div>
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
                                            <a class="pull-right btn btn-primary" style="height: 35px;padding: 5px;width: 120px;" href='{{route("players.viewplayers")}}'> View all players</a>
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
                                        <h5>Edit Players</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="{{route('players.editplayer',['id'=>base64_encode(serialize($player->pid))])}}" method="post" enctype="multipart/form-data">
                                                {{csrf_field()}}

                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Player key :-
                                                    </label>
                                                    <?php echo $player->player_key;?>

                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Player Name<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  value="<?php echo $player->fullname;?>" placeholder="enter player name here" name="player_name" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Batting style<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  value="<?php echo $player->batting_style;?>" placeholder="enter batting style of player here" name="batting_style" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Bowling style<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  value="<?php echo $player->bowling_style;?>" placeholder="enter bowling style of player here" name="bowling_style" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Date of Birth<span class="required">*</span>
                                                    </label>
                                                    <?php
                                                    if($player->dob!="0000-00-00"){
                                                    ?>
                                                    <input type="text" name="dob"  value="<?php echo date('M/d/Y',strtotime($player->dob));?>" class="form-control select2in-datepicker" placeholder="Enter date of birth">
                                                    <?php
                                                    } else{
                                                    ?>
                                                    <input type="text" name="dob"  value="" class="form-control select2in-datepicker" placeholder="Enter date of birth">
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Country<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  value="<?php echo $player->country;?>" placeholder="enter country player here" name="country" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Credit<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" type="text" value="<?php echo $player->credit;?>" onkeypress="return isNumberKey(event)" placeholder="enter player credit here" name="credit" aria-describedby="inputSuccess2Status2" required="">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Select Role<span class="required">*</span>
                                                    </label>
                                                    <select class="form-control" name="role">
                                                        <option value="">Select Role</option>
                                                        <option value="batsman" <?php if($player->role=='batsman'){ echo 'selected'; }?>>Batsman</option>
                                                        <option value="bowler" <?php if($player->role=='bowler'){ echo 'selected'; }?>>Bowler</option>
                                                        <option value="allrounder" <?php if($player->role=='allrounder'){ echo 'selected'; }?>>All rounder</option>
                                                        <option value="keeper" <?php if($player->role=='keeper'){ echo 'selected'; }?>>Wicket Keeper</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Image<span class="required">*</span>
                                                    </label>
                                                    <input required="" type="file"placeholder="enter your image" name="image" class="form-control">
                                                </div>
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Update Player</button>
                                                        <button class="btn btn-primary" type="button">Cancel</button>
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
