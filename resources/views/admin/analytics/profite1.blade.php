{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding: 3px 6px;--}}
{{--	}--}}

{{--#usertable_filter {--}}
{{--    display: block !important;--}}
{{--}--}}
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
        #usertable_filter {
            display: block !important;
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
                            <h4 class="m-b-10">All Profit Report</h4>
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
                                <a href="#!">All Profit Report</a>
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

                                        <h5>All Profit Report</h5>
                                        <a class="pull-right btn btn-primary" href="{{ action('AnalyticsController@updatereportdata') }}">Refresh</a>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center"  role="grid" aria-describedby="datatable_info" id="usertable">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">ID</th>
                                                    <th class="sorting_asc">Match Key</th>
                                                    <th class="sorting_asc">Match Name</th>
                                                    <th class="sorting_asc">Match Date</th>
                                                    <th class="sorting_asc">Series Name</th>
                                                    <th class="sorting_asc">Total Unique User Count</th>
                                                    <th class="sorting_asc">Total Joined Team Count</th>
                                                    <th class="sorting_asc">Total Refund Team Count</th>
                                                    <th class="sorting_asc">Total Refund Amt</th>
                                                    <th class="sorting_asc">Total Entry Fees Amt</th>
                                                    <th class="sorting_asc">Total Win Amt</th>
                                                    <th class="sorting_asc">Actual Entry Amt</th>
                                                    <th class="sorting_asc">Actual Bonus Entry Count</th>
                                                    <th class="sorting_asc">Actual Bonus Used Amt</th>
                                                    <th class="sorting_asc">Actual Total Bonus Used %</th>
                                                    <th class="sorting_asc">Actual Money Received</th>
                                                    <th class="sorting_asc">CpCommDist</th>
                                                    <th class="sorting_asc">Profit Amt w/bonus</th>
                                                    <th class="sorting_asc">Profit Amt</th>
                                                    <th class="sorting_asc">Margin %</th>
                                                    <th class="sorting_asc">GST</th>
                                                    <th class="sorting_asc">Net P/L Amt</th>
                                                    <th class="sorting_asc">Net P/L %</th>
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
            $('#usertable').DataTable({
                "processing": true,
                "serverSide": true,
                "lengthMenu": [[10, 25, 50,100,1000,10000 ], [10, 25, 50,100,1000,10000]],
                "ajax":{
                    "url": '<?php echo asset('/main-admin/viewprofitetable');?>',
                    "dataType": "json",
                    "type": "POST",
                    "data":{ _token: "{{csrf_token()}}"}
                },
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
                ],
                "columns": [
                    { "data": "id" },
                    { "data": "matchkey" },
                    { "data": "matchname" },
                    { "data": "startdate" },
                    { "data": "series" },
                    { "data": "totalunique" },
                    { "data": "totaljoined" },
                    { "data": "totalrefund" },
                    { "data": "totalrefundamt" },
                    { "data": "totalentryfee" },
                    { "data": "totalwin" },
                    { "data": "actualentry" },
                    { "data": "bonusenrtycount" },
                    { "data": "bonusenrtyamt" },
                    { "data": "bonusused" },
                    { "data": "moneyreceived" },
                    { "data": "totalcp" },
                    { "data": "proffitb" },
                    { "data": "proffit" },
                    { "data": "margin" },
                    { "data": "gst" },
                    { "data": "netpay" },
                    { "data": "netpayper" },
                ]

            });

        });
    </script>
@endsection
