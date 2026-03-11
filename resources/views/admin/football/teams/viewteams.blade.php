{{--@include('includes.mainheader')--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--	@include('includes.admin-header')--}}

{{--        <!-- [ chat message ] end -->--}}
{{--        <div class="pcoded-main-container">--}}
{{--            <div class="pcoded-wrapper">--}}
{{--                @include('includes.admin-sidebar')--}}
@extends('layouts.footballmaster')
@section('style')
    <style type="text/css">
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
                            <h4 class="m-b-10">All Team list</h4>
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
                                <a href="#!">All Team list</a>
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
                                            <form action="<?php echo action('TeamsController@viewteams');?>" method="get">
                                                <?php
                                                $name="";
                                                if(isset($_GET['name'])){
                                                    $name = $_GET['name'];
                                                }
                                                ?>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="name" value="<?php echo $name;?>" class="form-control" value="" placeholder="Search By Team Name" id="name">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search Team">
                                                    <a href="<?php echo action('TeamsController@viewteams');?>" class="btn btn-info">Reset</a>
                                                </div>
                                            </form>
                                            <a href="{{ url('addteam') }}" class="btn btn-info" style="float:right;">Add Team</a>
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
                                        <h5>All Team list</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="text-center table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info" id="teamtable">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">S No.</th>
                                                    <th class="sorting_asc">Tournamentkey</th>
                                                    <th class="sorting_asc">Number Of Round</th>
                                                    <th class="sorting_asc">Round Name</th>
                                                    <th class="sorting_asc">Round Key</th>
                                                    <th class="sorting_asc">Team Key</th>
                                                    <th class="sorting_asc">Team Code</th>
                                                    <th class="sorting_asc">Team Name</th>
                                                    <th class="sorting_asc">Start Date/Time</th>
                                                    <th class="sorting_asc">End Date/Time</th>
                                                    <th class="sorting_asc">Team Logo</th>
                                                    <th class="sorting">Edit Team</th>
                                                    <th class="sorting">Import Player</th>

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
            var name = $('#name').val();
            $.fn.dataTable.ext.errMode = 'none';


            $('#teamtable').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('main-admin/football-view-all-teamss');?>?name='+name,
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
