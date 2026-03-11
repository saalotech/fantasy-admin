
@extends('layouts.master')
@section('content') 
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="page-header-title">
                            <h4 class="m-b-10">Dashboard</h4>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="index-2.html">
                                    <i class="feather icon-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="#">Dashboard</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <a href="/main-admin/refdash" class="btn btn-info pull-right" style="margin-right: 14px; padding: 10px 29px;">Refresh</a>
                    </div>
                </div>

            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <div class="pcoded-inner-content">
            <div class="main-body">
                <div class="page-wrapper">
                    <div class="page-body">
                        <!-- [ page content ] start -->
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->users }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-c-yellow">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">No. of user resister</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-green">{{ $alldata->panreq }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-hand-o-up" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-c-green">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">NO. of pan requested</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-red">{{ $alldata->panver }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-id-card" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-c-red">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Verified pan</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-blue">{{ $alldata->bankreq }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-university" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-c-blue">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Bank verification request</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 style="color: #b175b1;">{{ $alldata->withreq }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-hand-o-up" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #b175b1;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Pending withdrawal request</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 style="color: #9e6969;">{{ $alldata->tmatches }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-gamepad" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #9e6969;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total number of matches</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 style="color: #ea7373;">{{ $alldata->teams }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-group" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #ea7373;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total number of teams.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 style="color: #a9d468;">{{ $alldata->players }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="feather icon-users" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #a9d468;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total number of players</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 style="color: burlywood;">{{ $alldata->leauges }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-globe" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: burlywood;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total number of global Contest</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->amt_recevied }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-c-yellow">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total amount received</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="red">{{ $alldata->mywinamt }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-c-yellow" style="background: #b175b1;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total withdrawal paid</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->amt_bonus }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer " style="background-color:rgb(122, 31, 31);">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total bonus used</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->rew_bonus }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #9e6969;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total rewards achievers</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->bankver }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #9e6969;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Verified Bank Request</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->app_download }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #9e6969;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total App Downloads</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->affiliate_recevied }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #9e6969;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total Affiliate Commission</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->totalbonus }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #9e6969;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total Bonus distributed</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->afcomffl }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #9e6969;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total First Deposit Offer Bonus</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->withamt }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background: #9e6969;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total pending withdraw amount</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->tafcomm }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background:#6a3ea5;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total 1st Deposit Comm Distributed</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->totcp }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background:#208f64;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total CP Comm Distributed</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->totwin }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background:#ebcb3f;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total Winning Balance</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->totcomm }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background:#208f64;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total Commission Balance</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-block">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h4 class="text-c-yellow">{{ $alldata->totunutilise }}</h4>
                                                    </div>
                                                    <div class="col-4 text-right">
                                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer" style="background:#167c2f;">
                                                <div class="row align-items-center">
                                                    <div class="col-12">
                                                        <p class="text-white m-b-0">Total Unutilize Balance</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- project and updates end -->
                        </div>
                        <!-- [ page content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [ style Customizer ] start -->
    <div id="styleSelector">
    </div>
    <!-- [ style Customizer ] end -->
                </div>
            </div>
        </div>
    </div>
    @endsection
{{--@include('includes.admin-footer')--}}
{{--@include('includes.admin-footer')--}}
