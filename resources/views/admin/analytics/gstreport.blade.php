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
                            <h4 class="m-b-10">GST Report</h4>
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
                                <a href="#!">GST Report</a>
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
                                        <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form action='{{route("downloadgstreport")}}' method="get">
                                                <?php
                                                $matchkey="";$start_date="";$end_date="";
                                                if(isset($_GET['start_date'])){
                                                    $start_date = $_GET['start_date'];
                                                }
                                                if(isset($_GET['end_date'])){
                                                    $end_date = $_GET['end_date'];
                                                }

                                                ?>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input name="start_date" value="<?php echo $start_date;?>" autocomplete="off" required="" class="form-control datepicker" placeholder="Search By Start Date" type="text" id="start_date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input name="end_date" value="<?php echo $end_date;?>" autocomplete="off" required="" class="form-control datepicker" placeholder="Search By End date" type="text" id="end_date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input class="btn btn-info" value="GST Report Download" type="submit">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                 {{-- delete from gst --}}
                                 <div class="card">
                                    <div class="card-block">
                                        <div class="dt-responsive">
                                            <form action='{{route("rmvfrmgst")}}' method="post">
                                                @csrf
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input name="matchkey" placeholder="Matchkey" type="text" class="form-control">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input class="btn btn-info" value="Delete" type="submit">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Upload Csv for gstGeneratiom -->
                                <div class="card">
                                    <div class="card-block">
                                        <div class="dt-responsive">
                                            <form action="{{url('/gst/uploadgstcsv')}}" method="POST" enctype="multipart/form-data" class="pull-left">
                                                {{csrf_field()}}
                                                <input type="file" required="" name="file" class="pull-left">
                                                <button type="submit" class="btn btn-info pull-left"><i class="fa fa-file-excel-o"></i> Upload CSV for GST Generatiom</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-block">
                                        <div class="dt-responsive">
                                            <form action="{{url('/generate-gst-by-cron')}}" method="GET" enctype="multipart/form-data" class="pull-left">
                                                {{csrf_field()}}
                                                <button type="submit" class="btn btn-info pull-left"><i class="fa fa-file-excel-o"></i>GenerateGST</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-block">
                                        <div class="dt-responsive">
                                            <form action="{{url('/gst/deleteGstCSV')}}" method="POST" enctype="multipart/form-data" class="pull-left">
                                                {{csrf_field()}}
                                                <button type="submit" class="btn btn-info pull-left"><i class="fa fa-file-excel-o"></i>Delete Uploaded Match and GST Recored</button>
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
                                        <h5>GST Report</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info" id="example">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">SN</th>
                                                    <th class="sorting_asc">Invoice No</th>
                                                    <th class="sorting_asc">Invoice Date</th>
                                                    <th class="sorting_asc">User Name</th>
                                                    <th class="sorting_asc">Match Key</th>
                                                    <th class="sorting_asc">Transaction Id</th>
                                                    <th class="sorting_asc">Series Name</th>

                                                    <th class="sorting_asc">Contest Id</th>
                                                    <th class="sorting_asc">Match Status</th>
                                                    <th class="sorting_asc">Entry Fee</th>
                                                    <th class="sorting_asc">Joined Users</th>
                                                    <th class="sorting_asc">Max Allowed Users</th>
                                                    <th class="sorting_asc">Win Amount</th>
                                                    <th class="sorting_asc">Pool Prize</th>
                                                    <th class="sorting_asc">Discount/Bonus</th>
                                                    <th class="sorting_asc">Ratio</th>
                                                    <th class="sorting_asc">Commission Amt (Win Amt * Ratio)</th>
                                                    <th class="sorting_asc">Total_CPC</th>
                                                    <th class="sorting_asc">GST Rate</th>
                                                    <th class="sorting_asc">GST Amt</th>
                                                    <th class="sorting_asc">iGST</th>
                                                    <th class="sorting_asc">CGST</th>
                                                    <th class="sorting_asc">SGST</th>
                                                    <th class="sorting_asc">User ID</th>
                                                    <th class="sorting_asc">User State</th>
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
    {{--@include('includes.admin-footer')--}}
@endsection
@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            $.fn.dataTable.ext.errMode = 'none';

            $('#example').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax":{
                    "url": '<?php echo asset('/gstreport_table');?>?start_date='+start_date+'&end_date='+end_date,
                    "dataType": "json",
                    "type": "POST",
                    "data":{ _token: "{{csrf_token()}}"}
                },
                "dom": 'lBfrtip',
                lengthMenu: [ 10, 20, 50, 100, 200, 500,1000,5000],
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
                ],
                "columns": [
                    { "data": "id",orderable:false },
                    { "data": "invoiceno" },
                    { "data": "invoicedate" },
                    { "data": "username" },
                    { "data": "matchkey" },
                    { "data": "transation_id" },
                    { "data": "seriesname" },
                    { "data": "challengeid" },
                    { "data": "matchstatus" },
                    { "data": "entry_fees" },
                    { "data": "joinedusers" },
                    { "data": "maximumusers" },
                    { "data": "win_amount" },
                    { "data": "pool_prize" },
                    { "data": "bonus" },
                    { "data": "ratio" },
                    { "data": "mrg_ratio" },
                    { "data": "Total_CPC" },
                    { "data": "gstrate" },
                    { "data": "gstamt" },
                    { "data": "igst" },
                    { "data": "cgst" },
                    { "data": "sgst" },
                    { "data": "userid" },
                    { "data": "state" }
                ]

            });

        });
    </script>
@endsection
