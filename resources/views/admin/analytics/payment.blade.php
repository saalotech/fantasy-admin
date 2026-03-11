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
                            <h4 class="m-b-10">Payment In Out Details</h4>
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
                                <a href="#!">Payment In Out Details</a>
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
                                            <form action="<?php echo action('AnalyticsController@paymnetInOut')?>" method="get">
                                                <?php
                                                $start_date="";$end_date="";$userid="";
                                                if(isset($_GET['start_date'])){
                                                    $start_date = $_GET['start_date'];
                                                }
                                                if(isset($_GET['end_date'])){
                                                    $end_date = $_GET['end_date'];
                                                }
                                                if(isset($_GET['user_id'])){
                                                    $userid = $_GET['user_id'];
                                                }
                                                ?>
                                                <div class="col-md-3 col-sm-3" style="float: left;"s>
                                                    <input name="start_date" value="<?php echo $start_date;?>"  class="form-control select2in-datepicker" autocomplete="off" placeholder="Search By Start Date" type="text">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input name="end_date" value="<?php echo $end_date;?>"  class="form-control select2in-datepicker" autocomplete="off" placeholder="Search By End date" type="text">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input name="user_id" value="<?php echo $userid;?>"  class="form-control " autocomplete="off" placeholder="Search By User id" type="text">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input class="btn btn-info" value="Get Report" type="submit">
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
                                        <h5>Payment In Out Details</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered no-footer text-center" role="grid">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">User_id</th>
                                                    <th class="sorting_asc">Date</th>
                                                    <th class="sorting_asc">Transaction Id</th>
                                                    <th class="sorting_asc">Debit</th>
                                                    <th class="sorting_asc">Credit</th>
                                                    <th class="sorting_asc">Payment From</th>
                                                </tr>
                                                </thead>

                                                <tbody>

                                                <?php foreach($details as $fmatch){
                                                ?>
                                                <tr role="row" class="odd">
                                                    <td><?php echo $fmatch->userid?></td>
                                                    <td><?php echo date('d M,Y',strtotime($fmatch->created)); ?></td>
                                                    <td><?php echo $fmatch->transaction_id;?></td>
                                                    <td><?php if($fmatch->withdraw_amt == 0) echo '₹ '.$fmatch->amount; else echo '-'; ?></td>
                                                    <td><?php if($fmatch->withdraw_amt != 0) echo '₹ '.$fmatch->withdraw_amt; else echo '-'; ?></td>
                                                    <td><?php echo $fmatch->transaction_by;?></td>
                                                </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td colspan=2><strong>Total transaction Amount</strong></td>
                                                    <td colspan=4><strong><?php echo '₹ '.((int)$countDetails->amount - (int)$countDetails->withdrawal); ?></strong></td>
                                                </tr>
                                                <tr>
                                                    <td colspan=2><strong>Total Withdrawal Amount</strong></td>
                                                    <td colspan=4><strong><?php echo '₹ '.$countDetails->withdrawal; ?></strong></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <div class="row paginations home">
                                                <div class="col-md-12">
                                                    {{ $details->links() }}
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
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
