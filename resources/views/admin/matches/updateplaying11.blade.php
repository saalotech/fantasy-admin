{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding:7px;--}}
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
            padding: 7px;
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
                            <h4 class="m-b-10">Update Playing 11</h4>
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
                                <a href="#!">Update Playing 11</a>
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
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <?php

                                                    $mkey = $matchkey = '';$team1 = 0;$team2 = 0;
                                                    if(!empty($_GET['matchkey'])){
                                                        $mkey = $matchkey = $_GET['matchkey'];
                                                    }
                                                    if(isset($teamdata)){
                                                        $team1 = $teamdata->team1;
                                                        $team2 = $teamdata->team2;
                                                    }
                                                    ?>
                                                    <input type="hidden" name="team1" value="{{ $team1 }}" id="team1">
                                                    <input type="hidden" name="team2" value="{{ $team2 }}" id="team2">
                                                    <form enctype="multipart/form-data" data-parsley-validate="" class="form-horizontal form-label-left" id="matform" novalidate="" action="{{route('playing.updateplaying11')}}" method="get">

                                                        <div class="form-group">

                                                            <label class="control-label" for="first-name">Subtitle Visibilty<span class="required">*</span></label>
                                                            <select required="required" name="matchkey" class="form-control" id="matckey" onchange="matcke();">
                                                                <option value="">Select match</option>
                                                                @if(!empty($listmatch))
                                                                    @foreach($listmatch as $val)
                                                                    @endphp
                                                                        <option <?php if($matchkey == $val->matchkey)
                                                                        { echo 'selected'; } ?> value="{{ $val->matchkey }}">
                                                                        {{ $val->short_name }} ({{Carbon\Carbon::parse($val->start_date)->diffForHumans()}})</option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                                <button type="submit" class="btn btn-success">Submit</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="col-md-6">
                                                    @if(!empty($matchkey))
                                                        <a href="{{ route('playing.launchplaying',$matchkey) }}" class="btn btn-primary pull-left" style="margin-right: 10px;">Launch Playing 11</a>
                                                        {{-- <a href="{{ asset('main-admin/refreshplayingdata') }}" class="btn btn-primary pull-left">Refresh Playing 11</a> --}}
                                                        <a href="{{ route('matches.refreshPlaying',['matchkey'=>$matchkey]) }}" class="btn btn-primary pull-left">Refresh Playing 11</a>
                                                        <a href="{{ route('playing.unlaunchplaying',$matchkey) }}" class="btn btn-primary pull-left" style="margin-left: 2%">UnLaunch Playing 11</a>
                                                    @endif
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
                                        <div class="dt-responsive table-responsive">
                                            <div class="row">
                                                <div style="text-align:center">
                                                    @if ($message = Session::get('success'))
                                                        <div class="alert alert-success">
                                                            <p>{{ $message }}</p>
                                                        </div>
                                                    @elseif($message = Session::get('warning'))
                                                        <div class="alert alert-warning">
                                                            <p>{{ $message }}</p>
                                                        </div>
                                                    @elseif($message = Session::get('danger'))
                                                        <div class="alert alert-danger">
                                                            <p>{{ $message }}</p>
                                                        </div>
                                                    @endif
                                                </div>

                                            </div>
                                            <div class="row" style="margin-top:20px;">
                                                <div class="col-md-6 col-sm-6 text-center">
                                                    <div class="col-md-12 col-sm-12" style="border:1px solid #ddd;padding:15px;">
                                                        <form method="post" action="{{ route('playing.upp1',[$mkey,$team1]) }}">
                                                            {{csrf_field()}}
                                                            @if(!empty($team1))
                                                                <button type="submit" class="btn btn-primary pull-right">Update</button>
                                                                <button type="button" class="btn btn-primary pull-right" style="margin-right: 2%;" onclick="clearPlaying1();">Clear Playing</button>
                                                            @endif
                                                            <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info" id="player1table" >
                                                                <thead>
                                                                <tr role="row">
                                                                    <th>S No.</th>
                                                                    <th>Player Name</th>
                                                                    <th>Player Role</th>
                                                                    <th>Player Credit</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                                </thead>

                                                            </table>
                                                        </form>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6 text-center">
                                                    <div class="col-md-12 col-sm-12" style="border:1px solid #ddd;padding:15px;">
                                                        <form method="post" action="{{ route('playing.upp2',[$mkey,$team2]) }}">
                                                            {{csrf_field()}}
                                                            @if(!empty($team2))
                                                                <button type="submit" class="btn btn-primary pull-right">Update</button>
                                                                <button type="button" class="btn btn-primary pull-right" style="margin-right: 2%;" onclick="clearPlaying2();">Clear Playing</button>
                                                            @endif
                                                            <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info" id="player2table">
                                                                <thead>
                                                                <tr role="row">
                                                                    <th>S No.</th>
                                                                    <th>Player Name</th>
                                                                    <th>Player Role</th>
                                                                    <th>Player Credit</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                                </thead>
                                                            </table>
                                                        </form>
                                                    </div>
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
    {{--    </div> --}}
@endsection
{{-- @include('includes.admin-footer') --}}
@section('javascript')
    <script type="text/javascript">
    function clearPlaying1(){
        //alert('hello');
    $('.ch1').prop("checked", false);
    //$('input[type="checkbox"]', table.cells().nodes()).prop('checked',false);
}

function clearPlaying2(){
    $('.ch2').prop("checked", false);
}
        function matcke(){
            $('#matform').submit();
        }
        $(document).ready(function() {

            $.fn.dataTable.ext.errMode = 'none';

            $('#player1table').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/match_player1/'.$mkey.'/'.$team1);?>',
                "dom": 'lBfrtip',
                "lengthMenu": [[25, 50,100,1000,10000 ], [25, 50,100,1000,10000]],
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
    </script><script type="text/javascript">
        $(document).ready(function() {

            $.fn.dataTable.ext.errMode = 'none';

            $('#player2table').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/match_player2/'.$mkey.'/'.$team2);?>',
                "dom": 'lBfrtip',
                "lengthMenu": [[25, 50,100,1000,10000 ], [25, 50,100,1000,10000]],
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
