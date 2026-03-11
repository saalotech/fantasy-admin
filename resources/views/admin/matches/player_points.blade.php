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
                            <h4 class="m-b-10">Update <?php echo $val1->matchplayers_name; ?> Points</h4>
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
                                <a href="#!">Update <?php echo $val1->matchplayers_name; ?> Points</a>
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
                                        Update <?php echo $val1->matchplayers_name; ?> Points
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <div class="col-md-5">
                                                <table class="table table-striped table-bordered dataTable no-footer" style="margin-right:30px;">
                                                    <thead>
                                                    <tr>
                                                        <td >
                                                            MatchKey
                                                        </td>
                                                        <td>
                                                            <?php echo $val1->matchplayers_matchkey; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td >
                                                            TeamKey
                                                        </td>
                                                        <td>
                                                            <?php echo $val1->teams_team_key; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td >
                                                            TeamName
                                                        </td>
                                                        <td>
                                                            <?php echo $val1->teams_team; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td >
                                                            PlayerKey
                                                        </td>
                                                        <td>
                                                            <?php echo $val1->players_player_key; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td >
                                                            PlayerName
                                                        </td>
                                                        <td>
                                                            <?php echo $val1->matchplayers_name; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td >
                                                            PlayerRole
                                                        </td>
                                                        <td>
                                                            <?php echo $val1->matchplayers_role; ?>
                                                        </td>
                                                    </tr>
                                                </table>

                                            </div>
                                            <div class="col-md-6">
                                                <form id="demo-form2" action="{{route('matches.player_points',['id'=>$val1->matchplayers_matchkey,'pid'=>$val1->matchplayers_playerid])}}" method="post" class="form-horizontal form-label-left" novalidate="">
                                                    {{csrf_field()}}
                                                    <table class="table table-striped table-bordered dataTable no-footer">
                                                        <thead>
                                                        <tr>
                                                            <th style="width: 146px;text-transform: capitalize;">
                                                                startpoint
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control" class="form-control"  value="<?php echo $val1->starting11; ?>" name="starting11" onkeypress="return isNumberKey(event)" >
                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                DismisalInfo
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control" class="form-control"  value="<?php echo $val1->out_str; ?>" name="out_str" onkeypress="return isNumberKey(event)" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                BattingRun
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control" class="form-control"  value="<?php echo $val1->runs; ?>" name="runs" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                BattingBall
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control" class="form-control"  value="<?php echo $val1->bball; ?>" name="bball" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Fours
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control" class="form-control"  value="<?php echo $val1->fours; ?>" name="fours" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Sixs
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->six; ?>" name="six" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Overs
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->overs; ?>" name="overs" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Maidens
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->maiden_over; ?>" name="maiden_over" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                BallingBalls
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->balls; ?>" name="balls" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                BallingRuns
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->grun; ?>" name="grun" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Wickets
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->wicket; ?>" name="wicket" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Zeros
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->balldots; ?>" name="balldots" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Extra
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->extra; ?>" name="extra" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Catch
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->catch; ?>" name="catch" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                Stumbed
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->stumbed; ?>" name="stumbed" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                RunOuts
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->runouts; ?>" name="runouts" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                ManOfMatch
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->man_of_match; ?>" name="man_of_match" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                BattingPoints
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->batting_points; ?>" name="batting_points" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                BowlingPoints
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->bowling_points; ?>" name="bowling_points" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                FieldingPoints
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->fielding_points; ?>" name="fielding_points" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                ExtraPoints
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->extra_points; ?>" name="extra_points" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                NegativePoints
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->negative_points; ?>" name="negative_points" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                StrikeRate
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->strike_rate; ?>" name="strike_rate" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                EconomyRate
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->economy_rate; ?>" name="economy_rate" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th >
                                                                TotalPoints
                                                            </th>
                                                            <td>
                                                                <input type="text" class="form-control"  value="<?php echo $val1->total_points; ?>" name="total_points" onkeypress="return isNumberKey(event)" >
                                                            </td>
                                                        </tr>
                                                        </thead>
                                                    </table>
                                                    <button type="submit" class="btn btn-success pull-right">Update match details</button>
                                                </form>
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
