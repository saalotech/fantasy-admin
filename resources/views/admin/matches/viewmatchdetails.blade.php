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
{{-- --}}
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
                            <h4 class="m-b-10">Details of match</h4>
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
                                <a href="#!">Details of match</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php $matchkey = $getdetails['data']['card']['key'];?>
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
                                            <a class="pull-right btnsss" href="<?php echo action('MatchesController@recentmatches')?>"> Go back </a>
                                            <a class="pull-right btnsss" href="<?php echo action('MatchesController@activatematch',$matchkey)?>"> Activate Match </a>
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
                                        <h2><?php echo ucwords($getdetails['data']['card']['name']);?></h2>
                                        <div class="col-md-12 col-sm-12" style="margin:10px 0px;padding:0px;">
                                            <p><?php echo ucwords($getdetails['data']['card']['title']);?></p>
                                        </div>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">

                                            <div class="col-sm-12">
                                                <h4> Match Details:- </h4>
                                                <table class="table table-bordered">
                                                    <thead>
                                                    <tr>
                                                        <th>Match ID</th>
                                                        <th>Match Date</th>
                                                        <th>Team 1</th>
                                                        <th>Team 2</th>
                                                        <th>Match Started</th>
                                                        <th>Match Type</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td><?php echo $getdetails['data']['card']['key'];?></td>
                                                        <td><?php echo date('Y-m-d',strtotime($getdetails['data']['card']['start_date']['iso']));?></td>
                                                        <td><?php echo $getdetails['data']['card']['teams']['a']['name']?> ( <?php echo $getdetails['data']['card']['teams']['a']['short_name'];?> )</td>
                                                        <td><?php echo $getdetails['data']['card']['teams']['b']['name']?> ( <?php echo $getdetails['data']['card']['teams']['b']['short_name'];?> )</td>
                                                        <td><?php echo $getdetails['data']['card']['status'];?></td>
                                                        <td><?php echo $getdetails['data']['card']['format'];?></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-sm-12">
                                                <h4> Teams:- </h4>
                                                <table class="table table-bordered">
                                                    <thead>
                                                    <tr>
                                                        <th>Team 1</th>
                                                        <th>Team 2</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td><?php echo $getdetails['data']['card']['teams']['a']['name']?> ( <?php echo $getdetails['data']['card']['teams']['a']['short_name'];?> ) </td>
                                                        <td><?php echo $getdetails['data']['card']['teams']['b']['name']?> ( <?php echo $getdetails['data']['card']['teams']['b']['short_name'];?> ) </td>

                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-sm-12">
                                                <h4> Players Details:- </h4>
                                                <div class="col-md-6 col-sm-6">
                                                    <p> Team 1
                                                        <?php echo $getdetails['data']['card']['teams']['a']['name']?> ( <?php echo $getdetails['data']['card']['teams']['a']['short_name'];?> ) </p>
                                                    <?php
                                                    $team1players = $getdetails['data']['card']['teams']['a']['match']['players'];
                                                    ?>
                                                    <table class="table table-bordered">
                                                        <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Player Key</th>
                                                            <th>Player Name</th>
                                                            <th>Player Role</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
                                                        if(!empty($team1players)){
                                                        $t1=0;
                                                        $getpldetails = $getdetails['data']['card']['players'];
                                                        foreach($team1players as $playerde){
                                                        $t1++;
                                                        $playerkey = $playerde;
                                                        ?>
                                                        <tr>
                                                            <th scope="row"><?php echo $t1;?></th>
                                                            <td><?php echo $playerde;?></td>
                                                            <td><?php echo $getpldetails[$playerde]['fullname']?></td>
                                                            <td><?php echo $getpldetails[$playerde]['seasonal_role']?></td>
                                                        </tr>
                                                        <?php
                                                        }
                                                        }
                                                        ?>


                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <p> Team 2
                                                        <?php echo $getdetails['data']['card']['teams']['b']['name']?>( <?php echo $getdetails['data']['card']['teams']['b']['short_name'];?> )</p>
                                                    <?php
                                                    $team1players = $getdetails['data']['card']['teams']['b']['match']['players'];
                                                    ?>
                                                    <table class="table table-bordered">
                                                        <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Player Key</th>
                                                            <th>Player Name</th>
                                                            <th>Player Role</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
                                                        if(!empty($team1players)){
                                                        $t1=0;
                                                        $getpldetails = $getdetails['data']['card']['players'];
                                                        foreach($team1players as $playerde){
                                                        $t1++;
                                                        $playerkey = $playerde;
                                                        ?>
                                                        <tr>
                                                            <th scope="row"><?php echo $t1;?></th>
                                                            <td><?php echo $playerde;?></td>
                                                            <td><?php echo $getpldetails[$playerde]['fullname']?></td>
                                                            <td><?php echo $getpldetails[$playerde]['seasonal_role']?></td>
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
