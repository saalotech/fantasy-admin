{{--@include('includes.mainheader')--}}
{{--<style>--}}
{{--.btn{--}}
{{--  padding: 3px 6px;--}}
{{--}--}}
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
                            <h4 class="m-b-10">View All Utilized Offers</h4>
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
                                <a href="#!">View All Utilized Offers</a>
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
                                        <h5>View All Utilized Offers</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">S No.</th>
                                                    <th class="sorting_asc">User ID</th>
                                                    <th class="sorting_asc">Name</th>
                                                    <th class="sorting">Mobile No</th>
                                                    <th class="sorting">Email</th>
                                                    <th class="sorting">Offer Code</th>
                                                    <th class="sorting">Claim Date</th>
                                                    <th class="sorting">Deposite Amount</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                <?php if(!empty($findoffers)){ ?>
                                                <?php $sno=1;?>

                                                <?php foreach($findoffers as $player){

                                                ?>
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1"></td>
                                                    <td class="sorting_1"></td>
                                                    <td class="sorting_1"></td>
                                                    <td class="sorting_1"></td>
                                                    <td class="sorting_1"></td>
                                                    <td class="sorting_1"></td>
                                                    <td class="sorting_1"></td>
                                                    <td class="sorting_1"></td>

                                                </tr>
                                                <?php $sno++; } ?>
                                                <?php } else{
                                                ?>
                                                <tr role="row" class="odd">
                                                    <td colspan="8" style="text-align:center">No Results Available</td>
                                                </tr>
                                                <?php
                                                }?>
                                                </tbody>
                                                <tfoot>
                                                <tr role="row">
                                                    <th class="sorting_asc">S No.</th>
                                                    <th class="sorting_asc">User ID</th>
                                                    <th class="sorting_asc">Name</th>
                                                    <th class="sorting">Mobile No</th>
                                                    <th class="sorting">Email</th>
                                                    <th class="sorting">Offer Code</th>
                                                    <th class="sorting">Claim Date</th>
                                                    <th class="sorting">Deposite Amount</th>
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
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
