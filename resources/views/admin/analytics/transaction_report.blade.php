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
                            <h4 class="m-b-10">User Transaction</h4>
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
                                <a href="#!">User Transaction</a>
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
                                        <!--<form action="<?php //echo action('AnalyticsController@transaction_report');?>" method="get">-->
                                            <?php
                                            $id="";$name="";$email="";$type="";$start_date="";$end_date="";$mobile='';
                                            if(isset($_GET['email'])){
                                                $email = $_GET['email'];
                                            }
                                            // if(isset($_GET['name'])){
                                            // 	$name = $_GET['name'];
                                            // }
                                            if(isset($_GET['id'])){
                                                $id = $_GET['id'];
                                            }
                                            if(isset($_GET['type'])){
                                                $type = $_GET['type'];
                                            }
                                            if(isset($_GET['created'])){
                                                $start_date = $_GET['created'];
                                            }
                                            if(isset($_GET['end_date'])){
                                                $end_date = $_GET['end_date'];
                                            }
                                            ?>
                                            <input type="hidden" name="searchuser" value="1">
                                            <div class="col-md-2 col-sm-2" style="float: left;">
                                                <select name="type" class="form-control" id="type">
                                                    <option value=''>Select Type</option>
                                                    <option value='Sign Up Bonus'<?php if($type=='Sign Up Bonus'){ echo 'selected';}?>>Sign Up Bonus</option>
                                                    <option value='Add Fund Adjustments'<?php if($type=='Add Fund Adjustments'){ echo 'selected';}?>>Add Fund Adjustments</option>
                                                    <option value='Special Bonus'<?php if($type=='Special Bonus'){ echo 'selected';}?>>Special Bonus</option>
                                                    <option value='Withdrawal Cancelled'<?php if($type=='Withdrawal Cancelled'){ echo 'selected';}?>>Withdrawal Cancelled</option>
                                                    <option value='Joined A Contest'<?php if($type=='Joined A Contest'){ echo 'selected';}?>>Joined Contest</option>
                                                    <option value='Contest Cancelled'<?php if($type=='Contest Cancelled'){ echo 'selected';}?>>Challenge Joining Fee Refund</option>
                                                    <option value='Won A Contest'<?php if($type=='Won A Contest'){ echo 'selected';}?>>Challenge Winning Amount</option>
                                                    <option value='Deposited Cash'<?php if($type=='Deposited Cash'){ echo 'selected';}?>>Deposited Cash</option>
                                                    <option value='Bonus Expired'<?php if($type=='Bonus Expired'){ echo 'selected';}?>>Bonus Expired</option>
                                                    <option value='Withdrew Cash'<?php if($type=='Withdrew Cash'){ echo 'selected';}?>>Request Withdrawal</option>
                                                    <option value='1st Deposit Bonus'<?php if($type=='1st Deposit Bonus'){ echo 'selected';}?>>1st Deposit Bonus</option>
                                                    <option value='Affiliate Commission From  First level'<?php if($type=='Affiliate Commission From  First level'){ echo 'selected';}?>>Affiliate Commission From  First level</option>
                                                    <option value='Affiliate Commission From  Second level'<?php if($type=='Affiliate Commission From  Second level'){ echo 'selected';}?>>Affiliate Commission From  Second level</option>
                                                    <option value='Affiliate Commission From  Third level'<?php if($type=='Affiliate Commission From  Third level'){ echo 'selected';}?>>Affiliate Commission From  Third level</option>
                                                    <option value='Cancelled Contest'<?php if($type=='Cancelled Contest'){ echo 'selected';}?>>Cancelled Contest</option>
                                                    <option value='Commission Adjustment'<?php if($type=='Commission Adjustment'){ echo 'selected';}?>>Commission Adjustment</option>
                                                    <option value='CP Commission From  First level'<?php if($type=='CP Commission From  First level'){ echo 'selected';}?>>CP Commission From  First level</option>
                                                    <option value='CP Commission From  Second level'<?php if($type=='CP Commission From  Second level'){ echo 'selected';}?>>CP Commission From  Second level</option>
                                                    <option value='CP Commission From  Third level'<?php if($type=='CP Commission From  Third level'){ echo 'selected';}?>>CP Commission From  Third level</option>
                                                    <option value='Mobile Verification Referral Bonus'<?php if($type=='Mobile Verification Referral Bonus'){ echo 'selected';}?>>Mobile Verification Referral Bonus</option>
                                                    <option value='Refund amount'<?php if($type=='Refund amount'){ echo 'selected';}?>>Refund amount</option>
                                                    <option value='Special Bonus'<?php if($type=='Special Bonus'){ echo 'selected';}?>>Special Bonus</option>
                                                    <option value='Winning Adjustment'<?php if($type=='Winning Adjustment'){ echo 'selected';}?>>Winning Adjustment</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2 col-sm-2" style="float: left;">
                                                <input type="text" name="id" id="userid" value="<?php echo $id;?>" class="form-control" placeholder="Search By Userid" style="margin-left: -10px;margin-right: -17px;">
                                            </div>
                                            <div class="col-md-2 col-sm-2" style="float: left;">
                                                <input type="text" name="email" id="emailid"  value="<?php echo $email;?>" class="form-control" placeholder="Search By Email" style="margin-left: -10px;">
                                            </div>
                                            
                                            <div class="col-md-2 col-sm-2" style="float: left;">
                                                <input type="text" name="mobile" id="mobile"  value="<?php echo $mobile;?>" class="form-control" placeholder="Search By Mobile Number" style="margin-left: -10px;">
                                            </div>
                                            <div class="col-md-2 col-sm-2" style="float: left;">
                                                <input type="text" name="transaction_id" id="transaction_id" value="<?php echo $email;?>" class="form-control" placeholder="Search By Transaction Id" style="margin-left: -10px;">
                                            </div>
                                            <div class="col-md-2 col-sm-2" style="float: left;">
                                                <input type="text" name="created" id="created" value="<?php echo $start_date;?>" class="form-control datetimepickerget" placeholder="Search By Start Date" autocomplete='off' style="margin-left: -10px;">
                                            </div>
                                            <div class="col-md-2 col-sm-2" style="float: left;">
                                                <input type="text" name="end_date" id="end_date" value="<?php echo $end_date;?>" class="form-control datetimepickerget" placeholder="Search By End Date" autocomplete='off' style="margin-left: -10px;">
                                            </div>
                                            <div class="col-md-2 col-sm-2" style="float: left;">
                                                <input type="button" class="btn btn-info" onclick="submit();" value="Search User" style="margin-top: 12px;padding: 5px 6px;">
                                                <a href='{{route("transaction_report")}}' class="btn btn-info" style="margin-top: 12px;padding: 5px 12px;">Reset</a>
                                            </div>
                                            <!--</form> -->
                                        </div>
                                    </div>
                                </div>
                                    <div class="card">
                                        <div class="card-block">
                                            <div class="dt-responsive">
                                                <form action='{{("gnrtCstprft")}}' method="post">
                                                    @csrf
                                                    <div class="col-md-3 col-sm-3" style="float: left;">
                                                        <input name="matchkey" placeholder="Matchkey" type="text" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 col-sm-3" style="float: left;">
                                                        <input class="btn btn-info" value="Generate Contest Profit" type="submit">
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
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" id="transaction" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">User Id</th>
                                                    <th class="sorting_asc">Email Id</th>
                                                    <th class="sorting_asc">Date/Time</th>
                                                    {{-- <th class="sorting_asc">Time</th> --}}
                                                    <th class="sorting_asc">Match key</th>
                                                    <th class="sorting_asc">Contest key</th>
                                                    <th class="sorting_asc">Add Bonus</th>
                                                    <th class="sorting_asc">Add Unutilized</th>
                                                    <th class="sorting_asc">Add Winings</th>
                                                    <th class="sorting_asc">Add Comm</th>
                                                    <th class="sorting_asc">Total Add Fund</th>
                                                    <th class="sorting_asc">Consumed Bonus</th>
                                                    <th class="sorting_asc">Consumed unutilized</th>
                                                    <th class="sorting_asc">Consumed winnings</th>
                                                    <th class="sorting_asc">Consumed Commission</th>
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
{{--    </div>--}}
{{--    </div>--}}
{{--    </div>--}}
{{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
    <script>
        $(document).ready(function(){
            $.ajaxSetup({
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
            });
        });
        // $(document).ready(function() {
        function submit() {
            // alert('hii');
            var transaction_id = $('#transaction_id').val();
            var emailid = $('#emailid').val();
            var mobile = $('#mobile').val();
            var userid = $('#userid').val();
            var type = $('#type').val();
            var created = $('#created').val();
            var end_date = $('#end_date').val();
            $.fn.dataTable.ext.errMode = 'none';
            $('#transaction').DataTable({
                "processing": true,
                "destroy": true,
                "sAjaxSource":'<?php echo asset('main-admin/transaction_report' );?>?transaction_id='+transaction_id+'&emailid='+emailid+'&userid='+userid+'&type='+type+'&created='+created+'&end_date='+end_date+'&mobile='+mobile,
                "dom": 'lBfrtip',
                "lengthMenu": [[10, 25, 50,100,1000,10000,100000 ], [10, 25, 50,100,1000,10000,100000]],
                "pagingType": 'full_numbers',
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
        }
        // });
    </script>
@endsection
