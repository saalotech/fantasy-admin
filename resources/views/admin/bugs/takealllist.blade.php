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
                            <h4 class="m-b-10">All users who won in the match</h4>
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
                                <a href="#!">All users who won in the match</a>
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
                                                    <th class="sorting_asc">Userid</th>
                                                    <th class="sorting_asc">Name</th>
                                                    <th class="sorting_asc">Email</th>
                                                    <th class="sorting_asc">Mobile.</th>
                                                    <th class="sorting_asc">WinningAmount.</th>
                                                    <th class="sorting_asc">AvailableWinningAmount.</th>
                                                    <th class="sorting_asc">Transaction Id</th>
                                                    <th class="sorting_asc">Action</th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                if(!empty($findallfinalresults)){
                                                foreach($findallfinalresults as $result){
                                                ?>
                                                <tr>
                                                    <td><?php echo $result->userid;?></td>
                                                    <td><?php echo $result->username;?></td>
                                                    <td><?php echo $result->email;?></td>
                                                    <td><?php echo $result->mobile;?></td>
                                                    <td><?php echo $result->gotamount;?></td>
                                                    <td><?php echo $result->available_wining;?></td>
                                                    <td><?php echo $result->transaction_id;?></td>
                                                    <td><?php if($result->available_wining>=$result->gotamount){
                                                        ?>
                                                        <a class="btn btn-info" style="color:white" href="<?php echo action('BugsController@finaldeduction',array($result->transaction_id,$result->gotamount,$result->userid,$result->finalresultid))?>"> Deduct Amount </a>
                                                        <?php
                                                        }?></td>
                                                </tr>
                                                <?php
                                                }
                                                }
                                                ?>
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

            var name = document.getElementById('name').value;
            var email = document.getElementById('email').value;
            var userid = document.getElementById('userid').value;
            var mobile = document.getElementById('mobile').value;
            var status = document.getElementById('status').value;
            $.fn.dataTable.ext.errMode = 'none';

            $('#usertable').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/viewregisterusers_table');?>?userid='+userid+'&name='+name+'&email='+email+'&mobile='+mobile+'&status='+status,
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
