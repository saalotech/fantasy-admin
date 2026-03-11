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
                            <h4 class="m-b-10">Show Partner Request</h4>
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
                                <a href="#!">Partner Request</a>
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
                                        <h5>Partner Request</h5>
                                        <?php $id= base64_encode(serialize($data->id)); ?>
                                        <a href="{{ action('PartnerController@view_partner') }}" class="btn btn-primary pull-right" style="margin-left: 5px;">View all partner request</a>
                                        @if($data->status=="0")
                                            <a href="{{ action('PartnerController@reject_partner',$id) }}" class="btn-danger btn pull-right" style="margin-left:5px;">Reject</a>
                                            <a href="{{ action('PartnerController@approve_partner',$id) }}" class="btn-info btn pull-right" data-toggle="modal" data-target="#myModal">Approve</a>

                                        @endif
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Name:</strong>
                                                    {{ $data->name }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Email:</strong>
                                                    {{ $data->email }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">User id:</strong>
                                                    {{ $data->userid }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">DOB:</strong>
                                                    {{ $data->dob }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Country:</strong>
                                                    {{ $data->country }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">State:</strong>
                                                    {{ $data->state }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">City:</strong>
                                                    {{ $data->city }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Address:</strong>
                                                    {{ $data->address }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Pincode:</strong>
                                                    {{ $data->pincode }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Website:</strong>
                                                    {{ $data->website }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Number:</strong>
                                                    {{ $data->number }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Description:</strong>
                                                    {{ $data->description }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Facebook:</strong>
                                                    {{ $data->facebook }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Twitter:</strong>
                                                    {{ $data->twitter }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Instagram:</strong>
                                                    {{ $data->instagram }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Youtube:</strong>
                                                    {{ $data->youtube }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Partner Code:</strong>
                                                    {{ $data->partnercode }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Status:</strong>
                                                    @if($data->status=="0")
                                                        Not Approve
                                                    @endif
                                                    @if($data->status=="1")
                                                        Approved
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
                                                            <a href="{{ action('PartnerController@approve_partner',$id) }}" class="btn-primary btn">Approve</a>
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
