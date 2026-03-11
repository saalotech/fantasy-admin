{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--    .btn{--}}
{{--        padding: 3px 6px;--}}
{{--    }--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--	@include('includes.admin-header')--}}
{{-- --}}
{{--        <!-- [ chat message ] end -->--}}
{{--        <div class="pcoded-main-container">--}}
{{--            <div class="pcoded-wrapper">--}}
{{--                @include('includes.admin-sidebar')--}}
@extends('layouts.master')
@section('style')
    <style type="text/css">--}}
        .btn {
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
                            <h4 class="m-b-10">Add New CMS Page</h4>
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
                                <a href="#!">Add New CMS Page</a>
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
                                            <a class="pull-right btn btn-primary" href="<?php echo action('CmsController@cms_pages')?>" > View all CMS Pages </a>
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
                                <div style="text-align:center">
                                    <!-- Zero config.table start -->
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>View CMS Pages</h5>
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
                                                <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                                    <thead>
                                                    <tr>
                                                        <th>
                                                            <b> Sno.</b>
                                                        </th>
                                                        <th>
                                                            <b> Title</b>
                                                        </th>
                                                        <th>
                                                            <b>Description</b>
                                                        </th>
                                                        <th>
                                                            <b>Image</b>
                                                        </th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                    $sno=1;
                                                    foreach($result as $value){
                                                    if(!empty($value)){
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?php echo $sno; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo ucwords($value->title);?>
                                                        </td>
                                                        <td>
                                                            <?php echo strip_tags(substr($value->description,0,50));?> <br><br>
                                                            <button class="btn-primary btn" data-toggle="modal" data-target="#myModal<?php echo $value->title ?>" >View More</button>
                                                        </td>
                                                        <td>
                                                            <img style="width:150px;height:100px;" src="<?php echo asset('public/cms_image/'.$value->image);?> "/>
                                                        </td>
                                                    </tr>
                                                    <div class="modal fade" id="myModal<?php echo $value->title ?>" role="dialog">
                                                        <div class="modal-dialog modal-sm">
                                                            <div class="modal-content">
                                                                <div class="modal-header ">
                                                                    <h4 class="modal-title"><?php echo ucwords($value->title)  ?></h4>
                                                                    <button type="button" class="close" data-dismiss="modal" style="float: right !important;">&times;</button>

                                                                </div>
                                                                <div class="modal-body">
                                                                    <ul>
                                                                        <li>
                                                                            <?php echo $value->description ?>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="modal-footer modl_bor">
                                                                    <div class="col-md-12 col-sm-12 col-sm-12">
                                                                        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                    $sno++;
                                                    }
                                                    else
                                                    {
                                                    ?>

                                                    <tr role="row" class="odd">
                                                        <td colspan="5" style="text-align:center">No Results Available</td>
                                                    </tr>
                                                    <?php
                                                    }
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
    </div>
@endsection
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--@include('includes.admin-footer')--}}
@section('javascript')
    <script type="text/javascript">
        $.datetimepicker.setLocale('en');
        $('.datetimepickerget').datetimepicker({
            lang:'en',
            formatDate:'d.m.Y',
            step:5,
            startDate:  new Date(),
            minDate:    new Date(),
        });
    </script>

@endsection
