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
                            <h4 class="m-b-10">Edit Series</h4>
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
                                <a href="#!">Edit Series</a>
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
                                            <a class="pull-right btn btn-primary" style="height: 35px;padding: 5px;width: 120px;" href='{{route("series.index")}}'> View all series </a>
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
                                        <h5>Edit Series</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action='{{route("series.update",["series"=>base64_encode(serialize($series->id))])}}' method="post">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Series Name <span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="required" value="<?php echo $series->name?>" name="name" class="form-control" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Start Date <span class="required">*</span>
                                                    </label>
                                                    <input class="form-control has-feedback-left datetimepickerget" autocomplete="off" value="<?php echo $series->start_date?>" placeholder="Start date" name="start_date" aria-describedby="inputSuccess2Status2" type="text">

                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">End Date <span class="required">*</span>
                                                    </label>
                                                    <input class="form-control has-feedback-left datetimepickerget" placeholder="End date"autocomplete="off" value="<?php echo $series->end_date?>" name="end_date" aria-describedby="inputSuccess2Status2" type="text">

                                                </div>
                                                <?php $explode= explode(',',$series->format);?>
                                                <div class="" style="margin-bottom:20px;">
                                                    <input <?php foreach ($explode as $value) { if($value == "t10"){ echo "checked"; } }?> type="checkbox" name="format[]" value="t10"> T10
                                                    <input <?php foreach ($explode as $value) { if($value == "t20"){ echo "checked"; } }?> type="checkbox" name="format[]" value="t20"> T20
                                                    <input <?php foreach ($explode as $value) { if($value == "one-day"){ echo "checked"; } }?> type="checkbox" name="format[]" value="one-day"> One day
                                                    <input <?php foreach ($explode as $value) { if($value == "test"){ echo "checked"; } }?> type="checkbox" name="format[]" value="test"> Test
                                                </div>

                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Update series</button>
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
