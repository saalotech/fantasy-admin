{{--@include('includes.mainheader')--}}
{{--<style>--}}
{{--.table-striped > tbody > tr:nth-of-type(2n+1) {--}}
{{--    background-color: transparent;--}}
{{--}--}}
{{--.table.dataTable tbody tr {--}}
{{--   background-color: transparent;--}}
{{--}--}}
{{--.btn {--}}
{{--  margin-top:5px;--}}
{{--    border-radius: 3px;--}}
{{--    box-shadow: 0px 4px 2px -1px #fff;--}}

{{--}--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--  @include('includes.admin-header')--}}

{{--        <!-- [ chat message ] end -->--}}
{{--        <div class="pcoded-main-container">--}}
{{--            <div class="pcoded-wrapper">--}}
{{--                @include('includes.admin-sidebar')--}}
@extends('layouts.master')
@section('style')
    <style type="text/css">
        .table-striped > tbody > tr:nth-of-type(2n+1) {
            background-color: transparent;
        }
        .table.dataTable tbody tr {
            background-color: transparent;
        }
        .btn {
            margin-top:5px;
            border-radius: 3px;
            box-shadow: 0px 4px 2px -1px #fff;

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
                            <h4 class="m-b-10">All matches list</h4>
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
                                    <div class="card-header">
                                        <h5>All matches</h5>
                                        <a href="<?php echo action('MatchesController@importdatafromapi')?>" class="pull-right btn btn-primary" style="margin-bottom: 5px; margin-top: 0px;"> Import data from api </a>
                                        <div style="margin-top: 15px;">
                                            <div class="dt-responsive table-responsive">
                                                <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                                <?php echo App\Helpers\Helpers::flashMessage();?>
                                                <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                                                    <thead>
                                                    <tr role="row">
                                                        <th class="sorting_asc">S No.</th>
                                                        <th class="sorting">Action</th>
                                                        <th class="sorting_asc">Match Name</th>
                                                        <th class="sorting">Team1</th>
                                                        <th class="sorting">Team2</th>
                                                        <th class="sorting">Start Date</th>
                                                        <th class="sorting">Players Info</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    <?php $sno=0;?>
                                                    <?php foreach($findalllistmatches as $fmatch){
                                                    $sno++;
                                                    ?>
                                                    <tr role="row" class="odd" <?php if($fmatch->launch_status=='launched'){ echo 'style="background:green;color:white;"'; }?><?php if($fmatch->squadstatus=='no'){ echo 'style="background:orange;color:white;"'; }?>>
                                                        <td class="sorting_1"><?php echo $sno;?></td>
                                                        <td>
                                                            <?php if($fmatch->launch_status!='launched'){  ?>
                                                            <?php if($fmatch->squadstatus=='yes'){ ?>
                                                            <a href="<?php echo action('MatchesController@editmatch',$fmatch->matchkey)?>"><i class="fa fa-download"></i> Import Series</a>
                                                            <?php } else{ ?>
                                                            <a href="<?php echo action('MatchesController@importsquad',$fmatch->matchkey)?>">Import Players</a>
                                                            <?php } ?>
                                                            <?php } ?>

                                                        </td>
                                                        <td class="sorting_1" style="width:200px;"><?php echo $fmatch->name;?></td>
                                                        <td style="width:150px;"><?php echo $fmatch->team1name; ?></td>
                                                        <td style="width:150px;"><?php echo $fmatch->team2name; ?></td>
                                                        <td><?php echo date('l, d-M-y h:i:s a',strtotime($fmatch->start_date))?></td>
                                                        <td><?php echo ucwords($fmatch->squadstatus); ?></td>

                                                    </tr>
                                                    <?php } ?>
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
    </div>
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
