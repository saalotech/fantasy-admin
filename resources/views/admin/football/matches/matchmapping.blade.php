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
                            <h4 class="m-b-10">All matches</h4>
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
                                        <a href="<?php echo action('Football\FootballMatchesController@importdatafromapiforfootball')?>" class="pull-right btn btn-primary" style="margin-bottom: 5px; margin-top: 0px;"> Import Football Matches </a>
                                        <div style="margin-top: 15px;">
                                            <div class="dt-responsive table-responsive">
                                                <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                                <?php echo App\Helpers\Helpers::flashMessage();?>
                                                <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                                    <thead>
                                                    <tr role="row">
                                                        <th class="sorting_asc" style="width:20px;">S No.</th>
                                                        <th class="sorting" >Name</th>
                                                        <th class="sorting" >Legal Name</th>
                                                        <th class="sorting" >Short Name</th>
                                                        <th class="sorting" >Start Date</th>
                                                        <th class="sorting" >End Date</th>
                                                        <th class="sorting" >Key</th>
                                                        <th class="sorting" >Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $sno=0;?>
                                                    <?php foreach($findalllistmatches as $fmatch){
                                                    $sno++;
                                                    $currentdate = date('Y-m-d H:i:s');
						                        	$getcurrentdate = date('Y-m-d H:i:s', strtotime('-30 second',strtotime($currentdate)));
                                                    ?>
                                                    <tr role="row" class="odd" <?php echo 'style="background:#07797e;color:white;"';?>>
                                                        <td class="sorting_1" style="width:20px;"><?php echo $sno;?></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->name);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->name1);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->shortname);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->startdate);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->enddate);?></b></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->key2);?></b></td>
                                                        <td>
                                                            <?php if($fmatch->imptms =='no'){ ?>
                                                            <a href="<?php echo action('Football\FootballMatchesController@gettournamentdetail',$fmatch->key2)?>" class="btn btn-info" style="background:#ba1414;border:1px solid #ba1414;">Import Teams</a>
                                                            <?php } ?>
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
