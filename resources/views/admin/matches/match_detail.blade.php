
<?php
use Carbon\Carbon;
?>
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
                            <h4 class="m-b-10">Match List</h4>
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
                                <a href="#!">Match List</a>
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
                                        <h5>All Match List</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">S No.</th>
                                                    <th class="sorting">Match Name </th>
                                                    <th class="sorting">Match Status </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php $sno=0;?>
                                                <?php foreach($findalllistmatches as $fmatch){
                                                   
                                                $sno++; ?>
                                                <?php $locktime = Carbon::now()->addHours(1); ?>
                                                <tr role="row" class="odd" >
                                                    <td class="sorting_1"><?php echo $sno; ?></td>
                                                     <td class="sorting_1">
                                                        <p><u><a  href="{{route('matches.match_points',['id'=>$fmatch->listmatches_matchkey])}}"><?php echo $fmatch->listmatches_title; ?></a></u></p>
                                                        <p><?php echo date('l, d-M-y h:i:s a',strtotime($fmatch->listmatches_start_date)); ?></p>
                                                        <p><u><a href="<?php  echo URL::asset('main-admin/createchallenge?matchid='.$fmatch->listmatches_matchkey) ?>">Total Contests : <?php echo $fmatch->total_challenge; ?></a></p>
                                                        <p><a href="{{route('matches.join_users',['id'=>$fmatch->listmatches_matchkey])}}">Contest Profit/loss Report : <?php echo $fmatch->total_joinedusers; ?></a></p>
                                                        <p><a >Match status : <?php echo $fmatch->listmatches_final_status; ?></a></p>
                                                    </td>
                                                    <td>
                                                    <?php
                                                    if($fmatch->listmatches_final_status!='winnerdeclared'){
                                                    ?>
                                          
                                                    <?php } ?>
                                                    <?php
                                                    if($fmatch->listmatches_final_status=='IsCanceled'){

                                                    ?>
                                                    <p><u style="color:red;">CANCELED</u></p>
                                                    <p><a class="btn btn-info" onclick="return confirm('Are you sure?')" href="{{route('matches.viewwinners',['id'=>$fmatch->listmatches_matchkey])}}"><i class="fa fa-eye"></i> View Results</a></p>
                                                    <?php
                                                    }

                                                    else	if($fmatch->listmatches_final_status=='pending'){
                                                    ?>
                                                        <p><u><a style="color:red;"   data-toggle="modal" data-target="#key2<?php echo $fmatch->listmatches_matchkey;?>">IsAbandoned</a></u></p>
                                                        <p><u><a style="color:red;"  data-toggle="modal" data-target="#key1<?php echo $fmatch->listmatches_matchkey;?>">IsCanceled</a></u></p>
                                                        <?php if($fmatch->listmatches_status=='started'){ ?>
                                                        <p><u><a style="color:red;" onclick="return confirm('Are you sure?')" href="{{route('matches.updatematchfinalstatus',['id'=>$fmatch->listmatches_matchkey,'status'=>'IsClosed'])}}">IsClosed</a></u></p>
                                                        <?php } ?>
                                                        <?php } else if($fmatch->listmatches_status == 'completed' && $fmatch->listmatches_final_status!='IsReviewed'&& $fmatch->listmatches_final_status!='winnerdeclared'){
                                                        ?>
                                                        <p><u><a style="color:red;"  data-toggle="modal" data-target="#key1<?php echo $fmatch->listmatches_matchkey;?>">IsCanceled</a></u></p>
                                                        <p><u><a style="color:red;" onclick="return confirm('Are you sure?')" href="{{route('matches.match_points',['id'=>$fmatch->listmatches_matchkey])}}">IsReviwed</a></u></p>
                                                        <?php
                                                        }
                                                        else if($fmatch->listmatches_status == 'completed' && $fmatch->listmatches_final_status=='IsReviewed'){
                                                        ?>
                                                        <p><u><a style="color:red;" onclick="return confirm('Are you sure?')" href="{{route('matches.match_points',['id'=>$fmatch->listmatches_matchkey])}}">IsReviwed</a></u></p>
                                                        <p><u><a style="color:red;" data-toggle="modal" data-target="#key<?php echo $fmatch->listmatches_matchkey;?>">IsWinnerDeclared</a></u></p>
                                                        <p><u><a style="color:red;" data-toggle="modal" data-target="#key1<?php echo $fmatch->listmatches_matchkey;?>">IsCanceled</a></u></p>

                                                        <?php
                                                        }
                                                        else if ($fmatch->listmatches_status == 'completed' && $fmatch->listmatches_final_status=='IsClosed'){
                                                        ?>
                                                        <p><u><a style="color:red;"  data-toggle="modal" data-target="#key1<?php echo $fmatch->listmatches_matchkey;?>">IsCanceled</a></u></p>
                                                        <p><u><a style="color:red;" onclick="return confirm('Are you sure?')" href="{{route('matches.match_points',['id'=>$fmatch->listmatches_matchkey])}}">IsReviwed</a></u></p>
                                                        <?php
                                                        } else if ($fmatch->listmatches_final_status=='winnerdeclared'){
                                                        ?>
                                                        <p style="color:green"> Winner Declared</p>
                                                        <p><a class="btn btn-info" onclick="return confirm('Are you sure?')" href="{{route('matches.viewwinners',['id'=>$fmatch->listmatches_matchkey])}}"><i class="fa fa-eye"></i> View winners </a><a style="margin-left: 6px;" class="btn btn-info" href="{{route('matches.downloadWinner',['id'=>$fmatch->listmatches_matchkey])}}"><i class="fa fa-download" aria-hidden="true"></i></a></p>
                                                        <p><a class="btn btn-info" onclick="return confirm('Are you sure?')" href="{{route('viewcontestreport',['matchkey'=>$fmatch->listmatches_matchkey])}}"><i class="fa fa-eye"></i> View Contest </a></p>
                                                 
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <div id="key<?php echo $fmatch->listmatches_matchkey;?>" class="modal fade" role="dialog" style="z-index: 500%;">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">IsWinnerDeclared</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <div class="modal-body abcd">
                                                                    <form action="{{route('matches.updatematchfinalstatus',['id'=>$fmatch->listmatches_matchkey,'status'=>'winnerdeclared'])}}" method="post">
                                                                        {{csrf_field()}}
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label> Enter Your Master Password </label>
                                                                            <input type="password"  name="master" class="form-control" placeholder="Enter password here">
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <input type="submit" class="btn btn-info" value="Submit">
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default" >Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="key1<?php echo $fmatch->listmatches_matchkey;?>" class="modal fade" role="dialog" style="z-index: 500%;">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">IsCanceled</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <div class="modal-body abcd">
                                                                    <form action="{{route('matches.updatematchfinalstatus',['id'=>$fmatch->listmatches_matchkey,'status'=>'IsCanceled'])}}" method="post">
                                                                        {{csrf_field()}}
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label> Enter Your Master Password </label>
                                                                            <input type="password"  name="master" class="form-control" placeholder="Enter password here">
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <input type="submit" class="btn btn-info" value="Submit">
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default" >Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="key2<?php echo $fmatch->listmatches_matchkey;?>" class="modal fade" role="dialog" style="z-index: 500%;">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">IsAbandoned</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <div class="modal-body abcd">
                                                                    <form action="{{route('matches.updatematchfinalstatus',['id'=>$fmatch->listmatches_matchkey,'status'=>'IsAbandoned'])}}" method="post">
                                                                        {{csrf_field()}}
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label> Enter Your Master Password </label>
                                                                            <input type="password"  name="master" class="form-control" placeholder="Enter password here">
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <input type="submit" class="btn btn-info" value="Submit">
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default" >Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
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
@endsection
