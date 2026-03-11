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
                            <h4 class="m-b-10">Receive Report</h4>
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
                                <a href="#!">Receive Report</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--<div class="pcoded-inner-content">
                <!-- Main-body start
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="page-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-block">
                                            <div class="dt-responsive">
                                               <a class="pull-right btn btn-primary" href=""> Add New Paytm Report </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>-->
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

                                            <form action='{{route("report")}}' method="get">
                                                <?php
                                                $id="";$name="";$startdate="";$mobile="";$enddate="";
                                                if(isset($_GET['startdate'])){
                                                    $startdate = $_GET['startdate'];
                                                }
                                                if(isset($_GET['name'])){
                                                    $name = $_GET['name'];
                                                }
                                                if(isset($_GET['mobile'])){
                                                    $mobile = $_GET['mobile'];
                                                }if(isset($_GET['enddate'])){
                                                    $enddate = $_GET['enddate'];
                                                }
                                                ?>
                                                {{ csrf_field() }}
                                                <div class="col-md-2 col-sm-2" style="float: left;">
                                                    <input type='text' class="form-control datepicker" value="<?php echo $startdate; ?>" placeholder="Start Date" name="startdate" id="startdate"/>
                                                    <span class="input-group-addon">
                                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                                    </span>
                                                </div>
                                                <div class="col-md-2 col-sm-2" style="float: left;">
                                                    <input type='text' class="form-control datepicker" value="<?php echo $enddate; ?>" placeholder="End Date" name="enddate" id="enddate"/>
                                                    <span class="input-group-addon">
                                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                                    </span>
                                                </div>
                                                <div class="col-md-2 col-sm-2" style="float: left;">
                                                    <input type="text" name="name"  value="<?php echo $name; ?>" class="form-control" placeholder="Search By Name" id="name">
                                                </div>

                                                <div class="col-md-2 col-sm-2" style="float: left;">
                                                    <input type="text" name="mobile" placeholder="Search By Moblie No" value="<?php echo $mobile; ?>" class="form-control" id="mobile" >
                                                </div>

                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search Report" >
                                                    <a href='{{route("report")}}' class="btn btn-info">Reset</a>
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
                                        <h5>All UPI Reports</h5>
                                        <div class="dt-responsive">
                                            <!--<a class="pull-right btn btn-primary" href=""> Add New UPI Report </a>-->
                                        </div>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info" id="datatable12">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc" style="width:40px;">S No.</th>
                                                    <th class="sorting_asc">User Id</th>
                                                    <th class="sorting">Status</th>
                                                    <th class="sorting_asc">Name</th>
                                                    <th class="sorting_asc">Mobile no.</th>
                                                    <th class="sorting">Paymentmethod</th>
                                                    <th class="sorting">Amount</th>
                                                    <th class="sorting">Orderid</th>
                                                    <th class="sorting">Returnid</th>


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
            var startdate = $('#startdate').val();
            var enddate = $('#enddate').val();
            var name = $('#name').val();
            var mobile = $('#mobile').val();
            $('#datatable12').DataTable({
                processing: true,
                serverSide: true,
                ajax: '<?php echo asset('/reporttable');?>?startdate='+startdate+'&enddate='+enddate+'&name='+name+'&mobile='+mobile,
                "dom": 'lBfrtip',
                "lengthMenu": [[10, 25, 50,100,1000,10000 ], [10, 25, 50,100,1000,10000]],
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
                columns: [
                    {data: 's_no', name: 's_no',orderable:false},
                    {data: 'id', name: 'id'},
                    { data: 'status', name: 'status' },
                    { data: 'name', name: 'name' },
                    { data: 'mobile', name: 'mobile' },
                    { data: 'paymentmethod', name: 'paymentmethod' },
                    { data: 'amount', name: 'amount' },
                    { data: 'orderid', name: 'orderid' },
                    { data: 'returnid', name: 'returnid' },

                ]
            });
        });
    </script>
@endsection
