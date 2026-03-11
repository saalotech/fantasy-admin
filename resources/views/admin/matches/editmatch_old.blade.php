{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--  .btn{--}}
{{--    padding:7px;--}}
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
        .btn {
            padding: 7px;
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
                            <h4 class="m-b-10">Edit match</h4>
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
                                <a href="#!">Edit match</a>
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
                                            <a class="pull-right btn btn-primary" href="<?php echo action('MatchesController@matchmapping')?>">View mapped match</a>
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
                                        <h5><?php echo $findmatchdetails->title?></h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" action="<?php echo action('MatchesController@editmatch',$findmatchdetails->matchkey)?>" method="post" class="form-horizontal form-label-left" novalidate="">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Match Name <span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="required" name="name" class="form-control" value="<?php echo ucwords($findmatchdetails->name);?>" type="text">
                                                </div>

                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Team1 <span class="required">*</span>
                                                    </label>
                                                    <?php if(!empty($matchplayers) || ($findmatchdetails->launch_status == 'launched')){ ?>
                                                    <input id="first-name" readonly="" required="required" class="form-control" value="<?php echo ucwords($findmatchdetails->team1name);?>" type="text">
                                                    <?php }else{ ?>
                                                    <select name="team1" class="form-control">
                                                        <option value="">Select Team1</option>
                                                        @foreach($allteams as $val)
                                                            <option <?php if($val->id == $findmatchdetails->team1id){ echo 'selected'; } ?> value="{{ $val->id }}">{{ $val->team }}</option>
                                                        @endforeach
                                                    </select>
                                                    <?php } ?>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Team2 <span class="required">*</span>
                                                    </label>
                                                    <?php if(!empty($matchplayers) || ($findmatchdetails->launch_status == 'launched')){ ?>
                                                    <input id="first-name" readonly="" required="required" class="form-control" value="<?php echo ucwords($findmatchdetails->team2name);?>" type="text">
                                                    <?php }else{ ?>
                                                    <select name="team2" class="form-control">
                                                        <option value="">Select Team2</option>
                                                        @foreach($allteams as $val)
                                                            <option <?php if($val->id == $findmatchdetails->team2id){ echo 'selected'; } ?> value="{{ $val->id }}">{{ $val->team }}</option>
                                                        @endforeach
                                                    </select>
                                                    <?php } ?>
                                                </div>
                                            <!-- <div class="form-group">
                                                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Team1 Display Name<span class="required">*</span>
                                                                    </label>
                                                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                                                      <input id="first-name" required="required" name="team1display" value="<?php echo ucwords($findmatchdetails->team1display);?>" class="form-control col-md-7 col-xs-12"  style="text-transform: uppercase;" type="text">
                                                                    </div>
                                                                  </div>

                                                                  <div class="form-group">
                                                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Team1 Display Name<span class="required">*</span>
                                                                    </label>
                                                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                                                      <input id="first-name" required="required" name="team2display" value="<?php echo ucwords($findmatchdetails->team2display);?>" style="text-transform:uppercase;" class="form-control col-md-7 col-xs-12"  type="text">
                                                                    </div>
                                                                  </div>-->
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Match Start Date<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="required" name="start_date" class="form-control datetimepickerget" value="<?php echo ucwords($findmatchdetails->start_date);?>" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Match Message<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="required" name="matchmessage" class="form-control" value="<?php echo ucwords($findmatchdetails->matchmessage);?>" type="text">
                                                </div>
                                            <!-- <div class="form-group">
                                                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Match Sequence
                                                                    </label>
                                                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                                                      <input id="first-name"  name="matchsequence" value="<?php echo ucwords($findmatchdetails->matchsequence);?>" class="form-control col-md-7 col-xs-12"  type="number">
                                                                    </div>
                                                                  </div>
                                                                  <div class="form-group">
                                                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Guru URL
                                                                    </label>
                                                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                                                      <input id="first-name" name="guruurl" value="<?php echo ucwords($findmatchdetails->guruurl);?>" class="form-control col-md-7 col-xs-12" type="text">
                                                                    </div>
                                                                  </div>-->
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Match Format<span class="required">*</span>
                                                    </label>
                                                    <select class="form-control" name="format"  required="">
                                                        <option value="" > Select match format </option>
                                                        <?php
                                                        $matchformat = App\Helpers\Helpers::allmatchformats();
                                                        if(!empty($matchformat)){
                                                        foreach($matchformat as $matchf=>$matchvalue){
                                                        ?>
                                                        <option value="<?php echo $matchf?>" <?php if($findmatchdetails->format==$matchf){ echo 'selected'; }?>><?php echo ucwords($matchvalue);?> </option>
                                                        <?php
                                                        }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Select Series <span class="required">*</span>
                                                    </label>
                                                    <select class="form-control"  name="series" required="">
                                                        <option value="" >Select Series</option>
                                                        <?php
                                                        if(!empty($findmatchseries)){
                                                        foreach($findmatchseries as $matcseries){
                                                        ?>
                                                        <option value="<?php echo $matcseries->id?>"  <?php if($matcseries->id==$findmatchdetails->series){ echo 'selected'; }?>><?php echo ucwords($matcseries->name);?></option>
                                                        <?php
                                                        }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Do you want to show on front</label>
                                                    <input type="radio" name="disapper" <?php if($findmatchdetails->disapper == 1){ echo 'checked'; } ?> value="1">Yes
                                                    <input type="radio" name="disapper" <?php if($findmatchdetails->disapper == 0){ echo 'checked'; } ?> value="0">No
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Do you want to give any order</label>
                                                    <input type="radio" name="order" <?php if($findmatchdetails->order_no != 0){ echo 'checked'; } ?> value="1">Yes
                                                    <input type="radio" name="order" <?php if($findmatchdetails->order_no == 0){ echo 'checked'; } ?> value="0">No
                                                </div>
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Update match details</button>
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
