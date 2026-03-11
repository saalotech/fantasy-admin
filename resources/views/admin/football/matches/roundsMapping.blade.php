@extends('layouts.footballmaster')
@section('style')
    <style>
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
        .btn{
            padding: 3px 6px;
        }
        .dataTable.table td, .dataTable.table th {

            padding: 8px;
            max-width: 120px;
            overflow: hidden;
            white-space: inherit;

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
                            <h4 class="m-b-10">All Rounds</h4>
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
                                <a href="#!">All Rounds</a>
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
                                        <h5>All Rounds</h5>
                                        <div style="margin-top: 15px;">
                                            <div class="dt-responsive table-responsive">
                                                <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                                <?php echo App\Helpers\Helpers::flashMessage();?>
                                                <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                                    <thead>
                                                    <tr role="row">
                                                        <th class="sorting_asc" style="width:20px;">S No.</th>
                                                        <th class="sorting" >Series Name</th>
                                                        <th class="sorting" >Series Key</th>
                                                        <th class="sorting" >Round Name</th>
                                                        <th class="sorting" >Round Key</th>
                                                        <th class="sorting" >Start Date/Time</th>
                                                        <th class="sorting" >Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $sno=0;?>
                                                    <?php foreach($findalllistmatchesRounds as $fmatch){
                                                    $sno++;
                                                    $currentdate = date('Y-m-d H:i:s');
                                                    ?>
                                                    <tr role="row" class="odd" <?php echo 'style="background:#07797e;color:white;"';?>>
                                                        <td class="sorting_1" style="width:20px;"><?php echo $sno;?></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->Seriesname);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->tournamentkey);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->roundname);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->roundkey);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->starttime);?></b></td>
                                                        <td>
                                                            <a href="<?php echo action('Football\FootballMatchesController@importThisroundMatch',[$fmatch->tournamentkey,$fmatch->roundkey])?>" class="btn btn-info" style="background:#ba1414;border:1px solid #ba1414;">Import Match</a>
                                                        </td>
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
@endsection
{{--@include('includes.admin-footer')--}}
