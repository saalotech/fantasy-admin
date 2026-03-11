@extends('layouts.master')
@section('style')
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
                            <h4 class="m-b-10">All matches</h4>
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
                                <a href="#!">All matches</a>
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
                                            <form action="{{route('all.matches.all_matches')}}" method="get">
                                                <?php
                                                $start="";$end="";
                                                if(isset($_GET['start'])){
                                                    $start = $_GET['start'];
                                                }
                                                if(isset($_GET['end'])){
                                                    $end = $_GET['end'];
                                                }


                                                ?>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                     <input type="text" name="start" value="{{$start}}" class="form-control datepicker" autocomplete="off" placeholder="Enter Start Date." id="start">
                                                </div>

                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                     <input type="text" name="end" value="{{$end}}" class="form-control datepicker" autocomplete="off" placeholder="Enter End Date." id="end">
                                                </div>



                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search Matches">
                                                    <a href="{{route('all.matches.all_matches')}}" class="btn btn-info">Reset</a>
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
                                        <h5>All matches</h5>

                                        <div style="margin-top: 15px;">
                                            <div class="dt-responsive table-responsive">
                                                <?php echo App\Helpers\Helpers::errormessage($errors); ?>
                                                <?php echo App\Helpers\Helpers::flashMessage(); ?>
                                                <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info" id="all_urls">
                                                    <thead>
                                                    <tr role="row">
                                                        <th class="sorting_asc" style="width:20px;">S No.</th>
                                                        <th class="sorting" >Match</th>
                                                        <th class="sorting" >Teams</th>
                                                        <th class="sorting" >Status</th>
                                                        <th class="sorting" >View Details</th>
                                                    </tr>
                                                    </thead>

                                                    <tfoot>
                                                    <tr role="row">
                                                        <th class="sorting_asc" style="width:20px;">S No.</th>
                                                        <th class="sorting" >Match</th>
                                                        <th class="sorting" >Teams</th>
                                                        <th class="sorting" >Status</th>
                                                        <th class="sorting" >View Details</th>
                                                    </tr>
                                                    </tfoot>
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
    </div> 
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    {{--@include('includes.admin-footer')--}}
@endsection
@section('javascript')
    <script>
        $(document).ready(function() {
          var start = $('#start').val();
          var end = $('#end').val();

            $.fn.dataTable.ext.errMode = 'none';

            $('#all_urls').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/all_matches_table');?>?start='+start+'&end='+end,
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
