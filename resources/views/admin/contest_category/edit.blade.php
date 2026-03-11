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
                            <h4 class="m-b-10">Edit Contest Category</h4>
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
                                <a href="#!">Edit Contest Category</a>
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
                                            <a class="pull-right btn btn-primary" href="{{route('contest.view_contest_category')}}" > View all Contest Category</a>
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
                                        <h5>Edit Contest Category</h5>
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
<form enctype="multipart/form-data" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="{{route('contest.update_contest_category',['id'=>base64_encode(serialize($contest->id))])}}" method="post">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Contest Category Name <span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="name" class="form-control" value="<?php echo $contest->name; ?>" type="text">
                                                </div>
                                                <input type="hidden" name="old_order" value="{{ $contest->order_no }}">
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Sub Title<span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="sub_title" value="{{ $contest->sub_title }}" class="form-control" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Short Name<span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="shortname" value="{{ $contest->shortname }}" class="form-control" type="text">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Category Order<span class="required">*</span>
                                                    </label>
                                                    <select id="userselect" name="order_no" required="required" class="form-control">
                                                        @foreach ($orders as $order)
                                                        @if($order->order_no == $contest->order_no)
                                                        <option value="{{ $contest->order_no }}">{{ $contest->order_no}}</option>
                                                        @endif
                                                          <option value="{{ $order->order_no }}">{{ $order->order_no}}</option>
                                                        @endforeach
                                                       </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Contest Order<span class="required">*</span></label>
                                                    <select required="required" name="order_by" class="form-control">
                                                        <option <?php if($contest->order_by == 'ASC'){ echo'selected'; } ?> value="ASC">Ascending</option>
                                                        <option <?php if($contest->order_by == 'DESC'){ echo'selected'; } ?> value="DESC">Descending</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Subtitle Visibilty<span class="required">*</span></label>
                                                    <select required="required" name="displaystatus" class="form-control">
                                                        <option <?php if($contest->displaystatus == 'enable'){ echo'selected'; } ?> value="enable">Enable</option>
                                                        <option <?php if($contest->displaystatus == 'disable'){ echo'selected'; } ?> value="disable">Disable</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Image<span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="image" class="form-control" type="file">
                                                    <img style="width: 100px; height: 100px;" src="{{ asset('public/images_contest_category/'.$contest->image) }}">
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Update Info</button>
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
