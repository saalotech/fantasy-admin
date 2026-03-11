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
@extends('layouts.footballmaster')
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
                            <h4 class="m-b-10">Edit Team</h4>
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
                                <a href="#!">Edit Team</a>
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
                                            <a class="pull-right btn btn-primary" href="<?php echo action('Football\TeamsController@viewteams')?>"> View all Teams </a>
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
                                        <h5>Edit Team</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" enctype="multipart/form-data" action="<?php echo action('Football\TeamsController@editteams',base64_encode(serialize($series->id)))?>" method="post">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Team Name <span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="required" value="<?php echo $series->teamname; ?>" name="teamname" class="form-control" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Team Short Name <span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="required" value="<?php echo $series->teamcode; ?>" name="teamcode" class="form-control" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Team Key <span class="required">*</span>
                                                    </label>
                                                    <p><?php echo $series->teamkey; ?></p>
                                                    <input id="first-name" required="required" value="<?php echo $series->teamkey; ?>" name="teamkey" class="form-control" type="hidden">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Team Logo <span class="required">*</span>
                                                    </label>
                                                    <input type="file" name="image">
                                                    <?php if($series->logo!=""){
                                                        $storage = Storage::disk('s3');
                                                         ?>
                                                    <img src="<?php echo $storage->url($series->logo)?>" style="width:100px;height:100px;margin:10px;">
                                                    <?php
                                                    }else{
                                                    ?>
                                                    <img src="<?php echo URL::asset('images/icon_6.png')?>" style="width:100px;height:100px;">
                                                    <?php
                                                    } ?>

                                                </div>
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Update team</button>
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
