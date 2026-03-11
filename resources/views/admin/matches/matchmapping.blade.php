@extends('layouts.master')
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
                                        <a href="{{route('matches.importdatafromapi')}}" class="pull-right btn btn-primary" style="margin-bottom: 5px; margin-top: 0px;"> Import data from api </a>
                                        <a href=""  class="pull-right btn btn-primary" style="margin-bottom: 5px; margin-top: 0px;margin-right:3px;"  data-toggle="modal" data-target="#key1"> Import Season Match </a>
                                        <a href="{{route('all.matches.deleteallpending')}}" class="pull-right btn btn-primary" style="margin-bottom: 5px; margin-top: 0px; margin-right: 3px;"> Delete All Pending Matches </a>
                                          <!--Modal Start-->
                                        <div id="key1" class="modal fade" role="dialog" style="z-index: 500%;">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Match Season</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body abcd">
                                                        <form action="{{route('matches.seasonmatchimport')}}" method="post">
                                                            {{csrf_field()}}
                                                            <div class="col-md-12 col-sm-12 form-group">
                                                                <label> Enter Your Match Season </label>
                                                                <input type="text"  name="season" class="form-control" placeholder="Enter Your Match Season" required = "required">
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 form-group">
                                                                <label> Enter Your Master Passwaord </label>
                                                                <input type="password"  name="master" class="form-control" placeholder="Enter password here" required = "required">
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 form-group">
                                                                <input type="submit" class="btn btn-info" value="Submit">
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default close" data-dismiss="modal" >Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!--Modal End-->

                                        <div style="margin-top: 15px;">
                                            <div class="dt-responsive table-responsive">
                                                <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                                <?php echo App\Helpers\Helpers::flashMessage();?>
                                                <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                                    <thead>
                                                    <tr role="row">
                                                        <th class="sorting_asc" style="width:20px;">S No.</th>
                                                        <th class="sorting" >Match</th>
                                                        <th class="sorting" >Time</th>
                                                        <th class="sorting" >Teams</th>
                                                        <th class="sorting" >Squad Available</th>
                                                        <th class="sorting" >Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $sno=0;?>
                                                    <?php foreach($findalllistmatches as $fmatch){
                                                    $sno++;
                                                    ?>
                                                    <tr role="row" class="odd" <?php if($fmatch->launch_status=='launched'){ echo 'style="background:#159f3a;color:white;"'; } else{
                                                        if($fmatch->seriesname != ""){ echo 'style="background:#07797e;color:white;"';} else{
                                                            echo 'style="background:#ff750d;color:white;"';
                                                        }
                                                    }?>>
                                                        <td class="sorting_1" style="width:20px;"><?php echo $sno;?></td>
                                                        <td class="sorting_1" style="font-size: 14px;"><b><?php echo ucwords($fmatch->name);?><?php if($fmatch->seriesname!=""){ ?> ( <?php echo ucwords($fmatch->seriesname);?> ) <?php } ?></b></td>
                                                        <td class="sorting_1"><i class="fa fa-clock-o"></i> <?php echo date('l, d-M-y h:i:s a',strtotime($fmatch->start_date))?></td>
                                                        <td class="sorting_1">
                                                            <div style= "display:flex; align-items:center;">
                                                                <div style="float:left; width:45%">
                                                                    <?php echo $fmatch->team1name; ?><br>
                                                                    <?php if($fmatch->team1logo != ""){?>
                                                                    <img src="<?php $storage = Storage::disk('s3'); echo $storage->url($fmatch->team1logo);?>" style="width:50px;height:50px;">
                                                                    <?php }else{?>
                                                                    <img src="<?php echo URL::asset('images/icon_6.png')?>" style="width:50px;">
                                                                    <?php }?>
                                                                </div>
                                                                <div style="float:left; width:10%"> v/s </div>
                                                                <div style="float:left; width:45%">
                                                                    <?php echo $fmatch->team2name; ?><br>
                                                                    <?php if($fmatch->team2logo != "") {?>
                                                                    <img src="<?php $storage = Storage::disk('s3'); echo $storage->url($fmatch->team2logo);?>" style="width:50px;height:50px;">
                                                                    <?php }else{ ?>
                                                                    <img src="<?php echo URL::asset('images/icon_6.png')?>" style="width:50px;">
                                                                    <?php }?>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <i class="fa fa-users"></i> <?php if($fmatch->squadstatus =='no'){ echo 'NO'; ?>
                                                            <?php if($fmatch->squadstatus =='no'){ ?>
                                                            <a href="{{route('matches.importsquad',['id'=>$fmatch->matchkey])}}" class="btn btn-info" style="background:#ba1414;border:1px solid #ba1414;">Import Players</a>
                                                            <?php } }else{ echo 'YES'; }?>
                                                        </td>
                                                        <td>

                                                            <a href="{{route('matches.editmatch',['id'=>$fmatch->matchkey])}}" class="btn btn-info" style="background: #11995b;
                                            border: 1px solid #11995b;">Edit Match & series</a>
                                                            <?php if($fmatch->seriesname != ""){?>
                                                            <?php if($fmatch->launch_status !='launched'){?>
                                                            <a href="{{route('matches.launchmatch',['id'=>$fmatch->matchkey])}}" class="btn btn-info" style="background: #11995b;
                                            border: 1px solid #11995b;">Launch Match</a>
                                                            <?php }else{ ?>
                                                            <a href="{{route('matches.launchmatch',['id'=>$fmatch->matchkey])}}" class="btn btn-info">View Match</a></button>
                                                            <?php }
                                                            } ?>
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
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
