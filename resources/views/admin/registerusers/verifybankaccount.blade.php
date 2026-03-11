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
                            <h4 class="m-b-10">Bank Account verification requests</h4>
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
                                <a href="#!">Bank Account verification requests</a>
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
                                            <form action='{{route("verifybankaccount")}}' method="get">
                                                <?php
                                                $status=0;$name="";$email="";$accnumber="";$ifcnumber="";$mobile="";
                                                if(isset($_GET['email'])){
                                                    $email = $_GET['email'];
                                                }
                                                if(isset($_GET['name'])){
                                                    $name = $_GET['name'];
                                                }
                                                if(isset($_GET['status'])){
                                                    $status = $_GET['status'];
                                                }
                                                if(isset($_GET['accnumber'])){
                                                    $accnumber = $_GET['accnumber'];
                                                }
                                                if(isset($_GET['ifcnumber'])){
                                                    $ifcnumber = $_GET['ifcnumber'];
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
                                                    <a href='{{route("verifybankaccount")}}' class="btn btn-info">Reset</a>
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
                                        <h5>Bank Account verification requests</h5>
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
                                                    <th class="sorting_asc">Account Holder Name</th>
                                                    <th class="sorting_asc">Email</th>
                                                    <th class="sorting_asc">Mobile No.</th>
                                                    <th class="sorting_asc">Account Number</th>
                                                    <th class="sorting_asc">IFSC Code</th>
                                                    <th class="sorting_asc">Bank Name</th>
                                                    <th class="sorting_asc">Branch</th>
                                                    <th class="sorting_asc">State</th>
                                                    <th class="sorting_asc">Image</th>
                                                    <th class="sorting_asc">Status</th>
                                                    <th class="sorting_asc">Request Date</th>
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
            alert(mobile);
            $.fn.dataTable.ext.errMode = 'none';

            $('#datatable').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/verifybankaccount_table');?>?status='+status+'&name='+name+'&email='+email+'&mobile='+mobile,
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
