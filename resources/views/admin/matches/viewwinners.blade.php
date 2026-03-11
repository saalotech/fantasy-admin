{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding: 3px 6px;--}}
{{--	}--}}
{{--	#usertable_filter{--}}
{{--	    display:block !important;--}}
{{--	}--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--		@include('includes.admin-header')--}}
{{--		<!-- [ chat message ] end -->--}}
{{--        <div class="pcoded-main-container">--}}
{{--            <div class="pcoded-wrapper">--}}
{{--                @include('includes.admin-sidebar')--}}
@extends('layouts.master')
@section('style')
    <style type="text/css">
        .btn {
            padding: 3px 6px;
        }
        #usertable_filter{
            display:block !important;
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
                            <h4 class="m-b-10">Winner users</h4>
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
                                <a href="#!">Winner users</a>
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
                                        <h5>Winner users list</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <table class="table table-striped table-bordered dataTable no-footer" id="usertable" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">S No.</th>
                                                    <th class="sorting">Matchkey</th>
                                                    <th class="sorting">Transaction Id</th>
                                                    <th class="sorting">Contest Id</th>
                                                    <th class="sorting_asc">IsJoin</th>
                                                    <th class="sorting_asc">IsRefund</th>
                                                    <th class="sorting">Iswin</th>
                                                    <th class="sorting">Userid</th>
                                                    <th class="sorting">JoinDate</th>
                                                    <th class="sorting">RefundDate</th>
                                                    <th class="sorting">WinDate</th>
                                                    <th class="sorting">UserEmail</th>
                                                    <th class="sorting">Username</th>
                                                    <th class="sorting">TeamRank</th>
                                                    <th class="sorting">RefundAmount</th>
                                                    <th class="sorting">Winamount</th>
                                                    <th class="sorting">TotalPoints</th>
                                                    <th class="sorting">ChallengeName</th>
                                                    <th class="sorting">EntryFee</th>
                                                    <th class="sorting">ConfirmedLeauge</th>
                                                    <th class="sorting">Bonus Allowed</th>
                                                    <th class="sorting">Bonus Allowed Amt</th>
                                                    <th class="sorting">IsBonus</th>
                                                    <th class="sorting">Used Bonus Amt</th>
                                                    <th class="sorting">UserTeamName</th>
                                                    <th class="sorting">MaximumUsers</th>
                                                    <th class="sorting">IsPrivate</th>
                                                    <th class="sorting">MaxNumberofwinners</th>
                                                    <th class="sorting">Joined users</th>
                                                    <th class="sorting">Mobile Number</th>
                                                    <th class="sorting">Win Team</th>
                                                    <th class="sorting">Price Pool</th>
                                                    <th class="sorting">Discount/Bonus Amt</th>
                                                    <th class="sorting">Margin Ratio</th>
                                                    <th class="sorting">Margin Amt</th>
                                                    <th class="sorting">ContestCommDist</th>
                                                    <th class="sorting">1stLevelComm</th>
                                                    <th class="sorting">1stLevelUserID</th>
                                                    <th class="sorting">2ndLevelComm</th>
                                                    <th class="sorting">2ndLevelUserID</th>
                                                    <th class="sorting">3rdLevelComm</th>
                                                    <th class="sorting">3rdLevelUserID</th>
                                                    <th class="sorting">GST Amt</th>
                                                </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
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
    <script>
        $(document).ready(function() {

            var matchkey = '<?php echo $matchkey;?>';
            $.fn.dataTable.ext.errMode = 'none';
            $('#usertable').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/viewwinnwers_databasetable');?>?matchkey='+matchkey,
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
