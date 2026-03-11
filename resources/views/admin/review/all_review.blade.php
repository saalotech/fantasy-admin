{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding: 3px 6px;--}}
{{--	}--}}
{{--	td, th{--}}
{{--    white-space: inherit;--}}
{{--  }--}}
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
        td, th{
            white-space: inherit;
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
                            <h4 class="m-b-10">All Reviews</h4>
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
                                <div class="card">
                                    <div class="card-block">
                                        <div class="dt-esponsive">
                                            <form action='{{route("All_review")}}' method="get">
                                                <?php
                                                $userid="";
                                                if(isset($_GET['userid'])){
                                                    $userid = $_GET['userid'];
                                                }
                                                ?>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="userid" value="<?php echo $userid;?>" class="form-control" value="" placeholder="Search By User Id" id="userid">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search Review">
                                                    <a href='{{route("All_review")}}' class="btn btn-info">Reset</a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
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
                                        <h5>All Reviews</h5>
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
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info" id="datatable">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc" style="width:40px;">S No.</th>
                                                    <th class="sorting_asc">User Id</th>
                                                    <th class="sorting_asc">Team Name</th>
                                                    <th class="sorting_asc">Rate</th>
                                                    <th class="sorting_asc">Review</th>
                                                    <th class="sorting_asc">Status</th>
                                                    <th class="sorting_asc">Review date</th>
                                                    <th class="sorting">Approve</th>
                                                    <th class="sorting">Action</th>
                                                </tr>
                                                </thead>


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
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            var userid = $('#userid').val();
            $.fn.dataTable.ext.errMode = 'none';


            $('#datatable').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/reviews');?>?userid='+userid,
                "dom": 'lBfrtip',
                "buttons": [
                    {
                        extend: 'collection',
                        text: 'Export',
                        buttons: [
                            'copy',
                            'excel',
                            'csv',
                            'pdf',
                            'print'
                        ]
                    }
                ]
            });

        });
    </script>
@endsection
