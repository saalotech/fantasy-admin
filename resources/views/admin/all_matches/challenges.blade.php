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
                            <h4 class="m-b-10">All Contest list</h4>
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
                                <a href="#!">All Contest</a>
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
                                            <form action="{{route('series.viewseries')}}" method="get">
                                                <?php
                                                $name="";$start_date="";$end_date="";
                                                if(isset($_GET['name'])){
                                                    $name = $_GET['name'];
                                                }
                                                if(isset($_GET['start_date'])){
                                                    $start_date = $_GET['start_date'];
                                                }
                                                if(isset($_GET['end_date'])){
                                                    $end_date = $_GET['end_date'];
                                                }
                                                ?>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="name" value="<?php echo $name;?>" class="form-control" value="" placeholder="Search By Name">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="start_date"  value="<?php echo $start_date;?>" class="form-control datepicker" placeholder="Search By Start Date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="end_date" value="<?php echo $end_date;?>" class="form-control datepicker" placeholder="Search By End date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search series">
                                                    <a href="{{route('series.viewseries')}}" class="btn btn-info">Reset</a>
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
                                        <h5>All contest list</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info" id="datatable">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc" style="width:40px;">S No.</th>
                                                    <th class="sorting">Category Name</th>
                                                    <th class="sorting_asc">Contest Type</th>
                                                    <th class="sorting_asc">Winning Percentage</th>
                                                    <th class="sorting">Entry Fee</th>
                                                    <th class="sorting">Maximum User</th>
                                                    <th class="sorting">Joined User</th>
                                                    <th class="sorting">Multi Entry</th>
                                                    <th class="sorting">Confirm Contest</th>
                                                    <th class="sorting">Is running</th>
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

            $.fn.dataTable.ext.errMode = 'none';

            $('#datatable').DataTable({
                "processing": true,
                "sAjaxSource":"{{route('challenges.key',['matchkey'=>$matchkey])}}",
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
