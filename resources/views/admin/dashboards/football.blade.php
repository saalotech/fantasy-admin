
@extends('layouts.footballmaster')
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
