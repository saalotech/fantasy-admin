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
                            <h4 class="m-b-10">User Transactions</h4>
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
                                <a href="#!">User Transactions</a>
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
                                            <form action="{{route('viewtransactions',['id'=>$uid])}}" method="get">
                                                <?php
                                                $name="";$start_date="";$end_date="";
                                                if(isset($_GET['start_date'])){
                                                    $start_date = $_GET['start_date'];
                                                }
                                                if(isset($_GET['end_date'])){
                                                    $end_date = $_GET['end_date'];
                                                }
                                                ?>

                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="start_date"  value="<?php echo $start_date;?>" class="form-control datepicker" autocomplete="off" placeholder="Search By Start Date" id="start_date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="end_date" value="<?php echo $end_date;?>" class="form-control datepicker" autocomplete="off" placeholder="Search By End date" id="end_date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search">
                                                    <a href="{{route('viewtransactions',['id'=>$uid])}}" class="btn btn-info">Reset</a>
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
                                        <h5>User Transactions</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" id="example" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">User Id</th>
                                                    <th class="sorting_asc">Email Id</th>
                                                    <th class="sorting_asc">Date</th>
                                                    <th class="sorting_asc">Time</th>
                                                    <th class="sorting_asc">Match key</th>
                                                    <th class="sorting_asc">Contest key</th>
                                                    <th class="sorting_asc">Add Bonus</th>
                                                    <th class="sorting_asc">Add Unutilized</th>
                                                    <th class="sorting_asc">Add Winings</th>
                                                    <th class="sorting_asc">Total Add Fund</th>
                                                    <th class="sorting_asc">Consumed Bonus</th>
                                                    <th class="sorting_asc">Consumed unutilized</th>
                                                    <th class="sorting_asc">Consumed winnings</th>
                                                    <th class="sorting_asc">Total Consumed</th>
                                                    <th class="sorting_asc">Total Avilable Amount</th>
                                                    <th class="sorting_asc">Total Avilable Bonus</th>

                                                    <th class="sorting_asc">Transaction ID</th>
                                                    <th class="sorting_asc">Transaction Type</th>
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
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            $.fn.dataTable.ext.errMode = 'none';

            $('#example').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/viewtransactions_table/'. $uid .'/' );?>?start_date='+start_date+'&end_date='+end_date,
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
        function getSubmit() {
            
        }
    </script>
@endsection
