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
                            <h4 class="m-b-10">All Users</h4>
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
                                <a href="#!">All Users</a>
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
                                            <form action='{{route("allregisterusers")}}' method="get">
                                                <?php
                                                $status="";$name="";$email="";$userid="";$mobile="";$start="";$end="";$refercode="";
                                                if(isset($_GET['email'])){
                                                    $email = $_GET['email'];
                                                }
                                                if(isset($_GET['name'])){
                                                    $name = $_GET['name'];
                                                }
                                                if(isset($_GET['status'])){
                                                    $status = $_GET['status'];
                                                }
                                                if(isset($_GET['userid'])){
                                                    $userid = $_GET['userid'];
                                                }
                                                if(isset($_GET['mobile'])){
                                                    $mobile= $_GET['mobile'];
                                                }
                                                if(isset($_GET['start'])){
                                                    $start= $_GET['start'];
                                                }
                                                if(isset($_GET['end'])){
                                                    $end= $_GET['end'];
                                                }
                                                if(isset($_GET['refercode'])){
                                                    $refercode= $_GET['refercode'];
                                                }
                                                ?>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <select class="form-control " name="status" id="status">
                                                        <option value="">Select Status</option>
                                                        <option value="activated" <?php if($status=='activated'){ echo 'selected'; }?>>Activated</option>
                                                        <option value="deactivated" <?php if($status=='deactivated'){ echo 'selected'; }?>>Block</option>
                                                    <!--<option value="block" <?php if($status=='block'){ echo 'selected'; }?>>Block</option>-->
                                                    </select>
                                                </div>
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
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="start"  value="<?php echo $start;?>" class="form-control datepicker" autocomplete="off" placeholder="Enter Start Date." id="start">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="end"  value="<?php echo $end;?>" class="form-control datepicker" autocomplete="off" placeholder="Enter End Date" id="end">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="refercode"  value="<?php echo $refercode;?>" class="form-control" placeholder="Enter refercode" id="refercode">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search">
                                                    <a href='{{route("allregisterusers")}}' class="btn btn-info">Reset</a>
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
                                    <div class="card-block">
                                        <div class="dt-responsive">
                                            <form action='{{route("downloadusers")}}' method="get">
                                                <input type="hidden" name="email"  value="<?php echo $email;?>">
                                                <input type="hidden" name="name"  value="<?php echo $name;?>">
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="start" class="form-control datepicker" autocomplete="off" placeholder="Enter Start Date." id="start" required>
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="end" class="form-control datepicker" autocomplete="off" placeholder="Enter End Date" id="end" required>
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <button type="submit" style="margin-bottom: 5px;" class="btn btn-info"><i class="fa fa-file-excel-o"></i> Download All Users Details</a></button>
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
                                        <h5>All Users</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center"  role="grid" aria-describedby="datatable_info" id="usertable">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">ID</th>
                                                    <th class="sorting_asc">Team Name</th>
                                                    <th class="sorting_asc">Email</th>
                                                    <th class="sorting_asc">Mobile No.</th>
                                                    <th class="sorting_asc">Verification</th>
                                                    <th class="sorting_asc">Unique App download</th>
                                                    <th class="sorting_asc">Wallet Balance</th>
                                                    <th class="sorting_asc">Referal Code</th>
                                                    <th class="sorting_asc">Total Referals</th>
                                                    <th class="sorting_asc">Days</th>

                                                    <th class="sorting_asc">Refered By</th>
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
            var name = document.getElementById('name').value;
            var email = document.getElementById('email').value;
            var userid = document.getElementById('userid').value;
            var mobile = document.getElementById('mobile').value;
            var status = document.getElementById('status').value;
            var start = document.getElementById('start').value;
            var end = document.getElementById('end').value;
            var refercode = document.getElementById('refercode').value;
            $.fn.dataTable.ext.errMode = 'none';
            $('#usertable').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax":{
                    "url": '<?php echo asset('/viewregisterusers_table');?>?userid='+userid+'&name='+name+'&email='+email+'&mobile='+mobile+'&status='+status+'&start_da='+start+'&end_da='+end+'&refercode='+refercode,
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
                    { "data": "team" },
                    { "data": "email" },
                    { "data": "mobile" },
                    { "data": "verification" },
                    { "data": "uniqueid" },
                    { "data": "totalbalance" },
                    { "data": "refercode" },
                    { "data": "findreferals" },
                    { "data": "rewarddays" },
                    { "data": "referedby" },
                    { "data": "action" },
                ]

            });

        });

        // setInterval(function(){ getmatchlist(); }, 10);
        // function getmatchlist(){
        //     $.ajax({
        //         type:'POST',
        //         url:'<?php echo asset('myexpert11/api/Testgetmatchlist');?>',
        //         data:'_token=<?php echo csrf_token();?>',
        //         dataType: 'json',
        //         success:function(data){
        //             //  alert(data);
        //         }
        //     });
        // }

    </script>
@endsection
