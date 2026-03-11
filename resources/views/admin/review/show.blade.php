{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding: 3px 6px;--}}
{{--	}--}}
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
                            <h4 class="m-b-10">Show Reviews</h4>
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
                                <a href="#!">Reviews</a>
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
                                    <div class="card-header">
                                        <h5>Review</h5>
                                        <?php $id= base64_encode(serialize($data->id)); ?>
                                        <a href="{{ action('ReviewController@all_review') }}" class="btn btn-primary pull-right" style="margin-left: 5px;">View all review</a>
                                        <a href="{{ action('ReviewController@delete_review',$id) }}" class="btn btn-danger pull-right" style="margin-left: 5px;">Delete</a>
                                        @if($data->status=="pending")

                                            <a href="{{ action('ReviewController@approve_review',$id) }}" class="btn-info btn pull-right" data-toggle="modal" data-target="#myModal">Approve</a>
                                        @else
                                            <a href="{{ action('ReviewController@reject_review',$id) }}" class="btn btn-danger pull-right">Reject</a>
                                        @endif
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">User id:</strong>
                                                    {{ $data->userid }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Rate:</strong>
                                                    {{ $data->rate }}
                                                </div>
                                            </div>
                                            <?php
                                            $teammname = '';
                                            $userrdatta = DB::table('registerusers')->where('id',$data->userid)->first();
                                            if(!empty($userrdatta)){
                                                $teammname = $userrdatta->team;
                                            }
                                            ?>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Team Name:</strong>
                                                    {{ $teammname }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Review:</strong>
                                                    {{ $data->review }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Status:</strong>
                                                    {{ $data->status }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Image:</strong>
                                                    @if(!empty($data->image))
                                                        <a href="{{ asset('uploads/reviews/'.$data->image) }}" target="blank"><img width="100px" height="100px" src="{{ asset('uploads/reviews/'.$data->image) }}"></a>
                                                    @endif
                                                    @if(empty($data->image))
                                                        <a href="{{ asset('images/not-available.png') }}" target="blank"><img width="100px" height="100px" src="{{ asset('images/not-available.png') }}"></a>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Youtube:</strong>
                                                    <?php
                                                    $link_array = explode('//',$data->youtube);
                                                    $linkarray = explode('/',$data->youtube);
                                                    $page = end($linkarray);
                                                    ?>
                                                    @if(empty($data->youtube))
                                                        <a href="{{ asset('images/not-available.png') }}" target="blank"><img width="100px" height="100px" src="{{ asset('images/not-available.png') }}"></a>
                                                    @endif
                                                    @if(!empty($data->youtube))
                                                        <a href="<?php echo $data->youtube; ?>" target="blank"><iframe width="150" height="100" src="https://www.youtube.com/embed/<?php echo $page ?>"  frameborder="0"></iframe></a>
                                                    @endif
                                                </div>
                                            </div>
                                            <div id="myModal" class=" modal fade" role="dialog">
                                                <div class="modal-dialog modal-sm">

                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Approve Request</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>

                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Are You Confirm To Approve This Review Request.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <a href="{{ action('ReviewController@approve_review',$id) }}" class="btn-primary btn">Approve</a>
                                                        </div>
                                                    </div>

                                                </div>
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
