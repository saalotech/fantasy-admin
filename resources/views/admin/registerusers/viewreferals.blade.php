{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding: 3px 6px;--}}
{{--	}--}}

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
                            <h4 class="m-b-10">All Referals</h4>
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
                                <a href="#!">All Referals</a>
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
                                            <form action="{{route('viewreferals',['id'=>$id])}}" method="get">
                                                <?php
                                                $status="";$name="";$email="";$userid="";$mobile="";
                                                if(isset($_GET['email'])){
                                                    $email = $_GET['email'];
                                                }
                                                if(isset($_GET['name'])){
                                                    $name = $_GET['name'];
                                                }
                                                if(isset($_GET['userid'])){
                                                    $userid = $_GET['userid'];
                                                }
                                                if(isset($_GET['mobile'])){
                                                    $mobile= $_GET['mobile'];
                                                }
                                                ?>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="name"  value="<?php echo $name;?>" class="form-control" placeholder="Search By team Name" id="name">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="email"  value="<?php echo $email;?>" class="form-control" placeholder="Search By Email" id="email">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="userid"  value="<?php echo $userid;?>" class="form-control" placeholder="Search By userid" id="userid">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="mobile"  value="<?php echo $mobile;?>" class="form-control" placeholder="Search By mobile no." id="mobile">
                                                </div>
                                                <input type="hidden" name="id"  value="<?php echo $id;?>" class="form-control" placeholder="Search By mobile no." id="id">
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search">
                                                    <a href="<?php echo route('allregisterusers');?>" class="btn btn-info">Reset</a>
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
                                        <h5>All Referal Users</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center"  role="grid" aria-describedby="datatable_info" id="usertable">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">Sno</th>
                                                    <th class="sorting_asc">Refered ID</th>
                                                    <th class="sorting_asc">Date</th>
                                                    <th class="sorting_asc">Refered User Name </th>
                                                    <th class="sorting_asc">Refered User Email Address</th>
                                                    <th class="sorting_asc">Refered User Mobile Number</th>
                                                    <th class="sorting_asc">IsVerified</th>
                                                    <th class="sorting_asc">IsDeposit</th>
                                                    <th class="sorting_asc">IsAppDwlnd</th>
                                                    <th class="sorting_asc">IsuniqueApp</th>
                                                    <th class="sorting_asc">1st Deposit Amt</th>
                                                    <th class="sorting_asc">Total AddCash</th>
                                                    <th class="sorting_asc">FirstLevelCommission</th>
                                                    <th class="sorting_asc">SecondLevelCommission</th>
                                                    <th class="sorting_asc">ThirdLevelCommission</th>
                                                    <th class="sorting_asc">TotalFirstDepositCommission</th>
                                                    <th class="sorting_asc">FirstLevelContestProfit</th>
                                                    <th class="sorting_asc">SecondLevelContestProfit</th>
                                                    <th class="sorting_asc">ThirdLevelContestProfit</th>
                                                    <th class="sorting_asc">TotalContestProfit</th>
                                                    <th class="sorting_asc">TotalCommission</th>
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
    <script>
        $(document).ready(function() {

            var name = document.getElementById('name').value;
            var email = document.getElementById('email').value;
            var userid = document.getElementById('userid').value;
            var mobile = document.getElementById('mobile').value;
            var id = document.getElementById('id').value;
            $.fn.dataTable.ext.errMode = 'none';

            $('#usertable').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('main-admin/viewreferals_table');?>?userid='+userid+'&name='+name+'&email='+email+'&mobile='+mobile+'&id='+id,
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
