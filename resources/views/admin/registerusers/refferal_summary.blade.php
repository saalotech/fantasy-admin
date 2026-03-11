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
                            <h4 class="m-b-10">Referal Summary</h4>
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
                                <a href="#!">Referal Summary</a>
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
                                            <form action='{{route("viewreferalsummary")}}' method="get">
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
                                                    </select>
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="name" id="name"  value="<?php echo $name;?>" class="form-control" placeholder="Search By team Name" id="name">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="email"  id="email" value="<?php echo $email;?>" class="form-control" placeholder="Search By Email" id="email">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="userid" id="userid"  value="<?php echo $userid;?>" class="form-control" placeholder="Search By userid" id="userid">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="mobile" id="mobile"  value="<?php echo $mobile;?>" class="form-control" placeholder="Search By mobile no." id="mobile">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="start" id="start"  value="<?php echo $start;?>" class="form-control datepicker" placeholder="Enter Start Date." id="start">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="end" id="end"  value="<?php echo $end;?>" class="form-control datepicker" placeholder="Enter End Date" id="end">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="refercode" id="refercode"  value="<?php echo $refercode;?>" class="form-control" placeholder="Enter refercode" id="refercode">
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
                                <div class="col-sm-6">
                                <form action="{{route('downloadreferusers')}}" method="get">
                                    <input type="hidden" name="email"  value="<?php echo $email;?>">
                                    <input type="hidden" name="name"  value="<?php echo $name;?>">
                                    <button type="submit" style="margin-bottom: 5px;" class="btn btn-info"><i class="fa fa-file-excel-o"></i> Download All Details</a></button>
                                </form>
                                </div>
                                <div class="col-sm-6" style="margin-top: -32px; margin-left: 84%;">
                                <form action="{{route('refreshAllDetail')}}" method="get">
                                    <button type="submit" style="margin-bottom: 5px;" class="btn btn-success">Refresh All Details</a></button>
                                </form>
                                </div>
                                <!-- Zero config.table start -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5>All Users</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table id="example" class="table table-striped table-bordered dataTable no-footer"  role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">ID</th>
                                                    <th class="sorting_asc">Team Name</th>
                                                    <th class="sorting_asc">Email</th>
                                                    <th class="sorting_asc">Mobile No.</th>
                                                    <th class="sorting_asc">Referal Code</th>
                                                    <th class="sorting_asc">Referals Count</th>
                                                    <th class="sorting_asc">PanVerified Count</th>
                                                    <th class="sorting_asc">BankVerified Count</th>
                                                    <th class="sorting_asc">FirstDesposit Count</th>
                                                    <th class="sorting">Total 1st Deposit</th>
                                                    <th class="sorting">Total Added Fund</th>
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
            $('#example').DataTable({
                "processing": true,
                "aLengthMenu": [ 10, 25, 50, 100, 5000, 10000, 50000 ],
                "sAjaxSource":'<?php echo asset('/main-admin/viewreferalsummarytable');?>?userid='+userid+'&name='+name+'&email='+email+'&mobile='+mobile+'&status='+status+'&start_da='+start+'&end_da='+end+'&refercode='+refercode,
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
