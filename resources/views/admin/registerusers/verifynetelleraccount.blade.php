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
                            <h4 class="m-b-10">Neteller/Skrill Account verification requests</h4>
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
                                <a href="#!">Neteller/Skrill Account verification requests</a>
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
                                            <form action='{{route("verifynetelleraccount")}}' method="get">
                                                <?php
                                                $status=0;$name="";$email="";$txn_amount="";$currency="";$mobile="";
                                                if(isset($_GET['email'])){
                                                    $email = $_GET['email'];
                                                }
                                                if(isset($_GET['name'])){
                                                    $name = $_GET['name'];
                                                }
                                                if(isset($_GET['status'])){
                                                    $status = $_GET['status'];
                                                }
                                                if(isset($_GET['txn_amount'])){
                                                    $txn_amount = $_GET['txn_amount'];
                                                }
                                                if(isset($_GET['currency'])){
                                                    $currency = $_GET['currency'];
                                                }
                                                if(isset($_GET['mobile'])){
                                                    $mobile = $_GET['mobile'];
                                                }
                                                ?>
                                                <div class="col-md-2 col-sm-2" style="float: left;">
                                                    <select class="form-control " name="status" id="status">
                                                        <option value="">Select Status</option>
                                                        <option value="1" <?php if($status=='1'){ echo 'selected'; }?>>Approved</option>
                                                        <option value="0" <?php if($status=='0'){ echo 'selected'; }?>>Pending</option>
                                                        <option value="2" <?php if($status=='2'){ echo 'selected'; }?>>Rejected</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2 col-sm-2" style="float: left;">
                                                    <input type="text" name="name"  value="<?php echo $name;?>" class="form-control" placeholder="Search By Name" id="name">
                                                </div>
                                                <div class="col-md-2 col-sm-2" style="float: left;">
                                                    <input type="text" name="email"  value="<?php echo $email;?>" class="form-control" placeholder="Search By Email" id="email">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="mobile"  value="<?php echo $mobile;?>" class="form-control" placeholder="Search By mobile" id="mobile">
                                                </div>
                                                <div class="col-md-2 col-sm-2" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search">
                                                    <a href='{{route("verifynetelleraccount")}}' class="btn btn-info">Reset</a>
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
                                        <h5>Neteller/Skrill Account verification requests</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info" id="datatable">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">UID</th>
                                                    <th class="sorting_asc">Name</th>
                                                    <th class="sorting_asc">Registered Email</th>
                                                    <th class="sorting_asc">Neteller/Skrill email</th>
                                                    <th class="sorting_asc">Mobile No.</th>
                                                    <th class="sorting_asc">Deposit Amt</th>
                                                    <th class="sorting_asc">Currency</th>
                                                    <th class="sorting_asc">Transaction Id</th>
                                                    <th class="sorting_asc">Txn Proof Image</th>
                                                    <th class="sorting_asc">Status</th>
                                                    <th class="sorting_asc">Transaction Date</th>
                                                    <th class="sorting_asc">Request Date/Time</th>
                                                    <th class="sorting_asc">Action</th>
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
            var status = $('#status').val();
            var name = $('#name').val();
            var email = $('#email').val();
            var mobile = $('#mobile').val();
            $.fn.dataTable.ext.errMode = 'none';

            $('#datatable').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/verifyneteller_table');?>?status='+status+'&name='+name+'&email='+email+'&mobile='+mobile,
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
