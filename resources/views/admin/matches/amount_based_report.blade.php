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
                            <h4 class="m-b-10">Amount Based Profit/Loss Report( <?php echo $listmatches->title;   ?> )</h4>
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
                                <a href="#!">Amount Based Profit/Loss Report</a>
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
                                        Amount Based Profit/Loss Report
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
                                                    <th class="sorting_asc" style="width:40px;">SNo.</th>
                                                    <th class="sorting_asc">Contest Name</th>
                                                    <th class="sorting_asc">Contest ID</th>
                                                    <th class="sorting_asc">Match Key</th>
                                                    <th class="sorting_asc">Contest type</th>
                                                    <th class="sorting_asc">Win%</th>
                                                    <th class="sorting_asc">Entry Fees</th>
                                                    <th class="sorting">Price Pool</th>
                                                    <th class="sorting">Joined Users</th>
                                                    <th class="sorting">Max Users</th>
                                                    <th class="sorting">IsRefund</th>
                                                    <th class="sorting">IsBonus</th>
                                                    <th class="sorting">Confirm Challenge</th>
                                                    <th class="sorting">Used Bonus Amt</th>
                                                    <th class="sorting">Total Entry Fee</th>
                                                    <th class="sorting">Actual Received Amt</th>
                                                    <th class="sorting">Discount/bonus Amt</th>
                                                    <th class="sorting">Margin Amt</th>
                                                    <th class="sorting">Margin Ratio</th>
                                                    <th class="sorting">Margin %</th>
                                                    <th class="sorting">Gst Amt</th>
                                                    <th class="sorting">Gst %</th>
                                                    <th class="sorting">Profit/Loss</th>
                                                    <th class="sorting">Profit/Loss %</th>

                                                </tr>

                                                </thead>
                                                <span></span>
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
                "sAjaxSource":'<?php echo URL::asset('amount_based_table/'.$matchkey);?>',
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
        $('tbody').append('rth');
    </script>
@endsection
