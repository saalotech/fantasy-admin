{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--    .btn{--}}
{{--        padding: 3px 6px;--}}
{{--    }--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--    @include('includes.admin-header')--}}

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
                                <!-- Zero config.table start -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Add New CMS Page</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form enctype="multipart/form-data" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('CmsController@add_page')?>" method="post">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Select Your CMS Page<span class="required">*</span>
                                                    </label><br><br>
                                                    <select class="form-control" name="title">
                                                        <option value="about" name="about">About Us</option>
                                                        <option value="term_and_policy" name="term_and_policy">Term And Policy</option>
                                                        <option value="contact_us" name="contact_us">Contact Us</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Description<span class="required">*</span>
                                                    </label>
                                                    <textarea class="form-control ckeditor" name="description">

                                                                  </textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Image<span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="image" class="form-control" type="file">
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Submit</button>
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
