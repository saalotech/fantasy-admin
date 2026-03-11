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
                            <h4 class="m-b-10">Users Wallet List</h4>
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
                                <a href="#!">Users Wallet List</a>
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
                                            <form action='{{route("userswallet")}}' method="get">
                                                <?php
                                                $id="";$name="";$email="";$mobile="";
                                                if(isset($_GET['email'])){
                                                    $email = $_GET['email'];
                                                }
                                                if(isset($_GET['name'])){
                                                    $name = $_GET['name'];
                                                }
                                                if(isset($_GET['id'])){
                                                    $id = $_GET['id'];
                                                }
                                                if(isset($_GET['mobile'])){
                                                    $mobile = $_GET['mobile'];
                                                }
                                                if(isset($_GET['wallet'])){
                                                    $wallet = $_GET['wallet'];
                                                }
                                                ?>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="id" value="<?php echo $id?>" class="form-control" placeholder="Search By user id" id="userid">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="name"  value="<?php echo $name;?>" class="form-control" placeholder="Search By Name" id="name">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="email"  value="<?php echo $email;?>" class="form-control" placeholder="Search By Email" id="email">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="mobile"  value="<?php echo $mobile;?>" class="form-control" placeholder="Search By mobile" id="mobile">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <select class="form-control" name="wallet" id="Wallet">
                                                       <option>Select sort order for Wallet</option> 
                                                       <option value="1" @isset($wallet) @if($wallet == 1) selected @endif @endisset>Max Wining</option> 
                                                       <option value="2" @isset($wallet) @if($wallet == 2) selected @endif @endisset>Max Balance</option> 
                                                    </select>
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search">
                                                    <a href='{{route("userswallet")}}' class="btn btn-info">Reset</a>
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
                                    <div class="card-block">
                                        <div class="dt-responsive">
                                            <form action='{{route("downloadwalletcsv")}}' method="get">
                                                <input type="hidden" name="email"  value="<?php echo $email;?>">
                                                <input type="hidden" name="name"  value="<?php echo $name;?>">
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="start" class="form-control datepicker" autocomplete="off" placeholder="Enter Start Date." id="start" required>
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="end" class="form-control datepicker" autocomplete="off" placeholder="Enter End Date" id="end" required>
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <button type="submit" class="btn btn-info" style="margin-bottom: 5px;"><i class="fa fa-file-excel-o"></i> Download CSV</a></button>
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
                                        <h5>Users Wallet List</h5>
                                    </div>
                                    <div class="card-block">
                                        
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTables no-footer"  aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">User ID</th>
                                                    <th class="sorting_asc">Name</th>
                                                    <th class="sorting_asc">Email Id</th>
                                                    <th class="sorting_asc">Mobile No.</th>
                                                    <th class="sorting_asc">Current Date</th>
                                                    <th class="sorting_asc">Unutilized</th>
                                                    <th class="sorting_asc">Winnings</th>
                                                    <th class="sorting_asc">Commission</th>
                                                    <th class="sorting_asc">Cash Bonus</th>
                                                    
                                                    <th class="sorting_asc">Total Balance</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                        @foreach($jsonFinal1 as $key=>$value)
                                                            <tr>
                                                            <td>{{$value->id}}</td>
                                                            <td>{{$value->id}}</td>
                                                            <td>{{$value->email}}</td>
                                                            <td>{{$value->mobile}}</td>
                                                            <td>{{$value->created_at}}</td>
                                                            <td>{{$value->balance}}</td>
                                                            <td>{{$value->winning}}</td>
                                                            <td>{{$value->commission}}</td>
                                                            <td>{{$value->bonus}}</td>
                                                            <td>{{$value->bonus + $value->winning + $value->bonus}}</td>
                                                            </tr>
                                                        @endforeach
                                                </tbody>
                                            </table>
                                            <div class="dataTables_info" id="teamtable_info" role="status" aria-live="polite">Showing <b>{{count($jsonFinal1)}}</b> to <b>{{$jsonFinal1->total()}}</b> of  entries.
                                            </div>
                                            <div class="dataTables_paginate paging_simple_numbers" id="teamtable_paginate">
                                                <a class="paginate_button previous disabled" aria-controls="teamtable" data-dt-idx="0" tabindex="0" id="teamtable_previous" href="{{ $jsonFinal1->previousPageUrl() }}">
                                                        Previous
                                                </a>
                                                <span>
                                                   {{$jsonFinal1->links()}}
                                                   
                                                </span>
                                                <a class="paginate_button next" aria-controls="teamtable" data-dt-idx="7" tabindex="0" id="teamtable_next" href="{{ $jsonFinal1->nextPageUrl() }}">
                                                        Next
                                                </a>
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
@section('javascript')
   
@endsection
