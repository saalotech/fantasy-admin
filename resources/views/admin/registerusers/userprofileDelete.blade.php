{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--    .btn{--}}
{{--        padding: 3px 6px;--}}
{{--    }--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--    @include('includes.admin-header')--}}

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
                            <h4 class="m-b-10">User Transactions</h4>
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
                                <a href="#!">Delete User Email - {{$user->email}} Delete User Mobile - {{$user->mobile}}</a>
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
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form action="{{route('deletetransactions',['id'=>$uid])}}" method="get">
                                                <?php
                                                $name="";$start_date="";$end_date="";
                                                if(isset($_GET['start_date'])){
                                                    $start_date = $_GET['start_date'];
                                                }
                                                if(isset($_GET['end_date'])){
                                                    $end_date = $_GET['end_date'];
                                                }
                                                ?>

                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="start_date"  value="<?php echo $start_date;?>" class="form-control datepicker" autocomplete="off" placeholder="Search By Start Date" id="start_date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="end_date" value="<?php echo $end_date;?>" class="form-control datepicker" autocomplete="off" placeholder="Search By End date" id="end_date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Delete">
                                                    <a href="{{route('viewtransactions',['id'=>$uid])}}" class="btn btn-info">Reset</a>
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
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            $.fn.dataTable.ext.errMode = 'none';

            $('#example').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/viewtransactions_table/'. $uid .'/' );?>?start_date='+start_date+'&end_date='+end_date,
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
        function getSubmit() {
            
        }
    </script>
@endsection
