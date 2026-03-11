@include('includes.mainheader')
<style type="text/css">
    .btn{
        padding:7px;
    }

</style> 
<div id="pcoded" class="pcoded">
    <div class="pcoded-overlay-box"></div>
    <div class="pcoded-container navbar-wrapper">
    @include('includes.admin-header')

    <!-- [ chat message ] end -->
        <div class="pcoded-main-container">
            <div class="pcoded-wrapper">
            @include('includes.admin-sidebar')

            <!-- [ navigation menu ] end -->
                <div class="pcoded-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="page-header-title">
                                        <h4 class="m-b-10">Match Info</h4>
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
                                            <a href="#!">Match Info</a>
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
                                                        <a class="pull-right btn btn-primary" href="{{route('all.matches.matchmapping')}}">View all mapped matches</a>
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
                                                    <h5>Match Info</h5>
                                                </div>
                                                <div class="card-block">
                                                    <div class="dt-responsive table-responsive">
                                                        <?php echo \App\Helpers\Helpers::errormessage($errors);?>
                                                        <?php echo \App\Helpers\Helpers::flashMessage();?>
                                                        <?php $mkey = base64_encode(serialize($findmatchdetails->matchkey));
                                                        $team1 =  base64_encode(serialize($findmatchdetails->team1));
                                                        $team2 =  base64_encode(serialize($findmatchdetails->team2)); ?>
                                                        <?php if($findmatchdetails->launch_status!='launched'){ ?>
                                                        <div class="text-right">
                                                            <p> To launch this match click here </p>
                                                            <a href="#" class="btn btn-info" data-toggle="modal" data-target="#keylaunch"> launch match </a>
                                                            <a href="{{route('matches.importsquad',['id'=>$findmatchdetails->matchkey])}}" class="btn btn-info"> Import players </a>
                                                            <a href="{{route('matches.deletenewimport',['matchkey'=>$findmatchdetails->matchkey])}}" class="btn btn-info"> Delete players </a>
                                                            <a href="{{route('matches.deletethismatch',['matchkey'=>$findmatchdetails->matchkey])}}" class="btn btn-info"> Delete Match </a>

                                                        </div>
                                                        <?php } else{
                                                        ?>
                                                        <div class="text-right">
                                                            <button class="btn btn-success" style="margin-top:50px;">Match Launched</button>
                                                            <a href="{{route('matches.deletethismatch',['matchkey'=>$findmatchdetails->matchkey])}}" class="btn btn-info" style="margin-top:50px;"> Delete Match </a>
                                                        </div>
                                                        <?php
                                                        }?>

                                                        <div class="row">
                                                            <div class="col-md-4 col-sm-4">
                                                                <div class="col-md-12 col-sm-12" style="border:1px solid #ddd;padding:15px; height:234px">
                                                                    <p><strong>Match Name :- </strong><?php echo ucwords($findmatchdetails->short_name);?> (<?php echo ucwords($findmatchdetails->name);?>) </p>
                                                                    <p><strong>Team1 Display Name :- </strong><?php echo ucwords($findmatchdetails->team1display);?> (<?php echo ucwords($findmatchdetails->team1name);?>) </p>
                                                                    <p><strong>Team2 Display Name :- </strong><?php echo ucwords($findmatchdetails->team2display);?> (<?php echo ucwords($findmatchdetails->team2name);?>)</p>
                                                                    <p><strong>Date and time :- </strong><?php echo date('d F, Y h:i a',strtotime($findmatchdetails->start_date))?> </p>
                                                                    <p><strong>Format :- </strong><?php echo $findmatchdetails->format?> Match</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 col-sm-4 text-center">
                                                                <div class="col-md-12 col-sm-12" style="border:1px solid #ddd;padding:15px;">
                                                                    <h5><strong> <?php echo ucwords($findmatchdetails->team1name);?> </strong></h5>
                                                                    <?php
                                                                    if($findmatchdetails->team1logo!=""){
                                                                    ?>
                                                                    <img src="<?php $storage = Storage::disk('s3'); echo $storage->url($findmatchdetails->team1logo)?>" style="width:100px;height:100px;">
                                                                    <br>
                                                                    <br>
                                                                    <a class="logobtn" data-toggle="modal" data-target="#team1modallogo"> Update Logo </a>
                                                                    <?php
                                                                    }else{
                                                                    ?>
                                                                    <img src="<?php echo URL::asset('images/icon_6.png')?>" style="width:200px;">
                                                                    <br>
                                                                    <br>
                                                                    <a class="logobtn" data-toggle="modal" data-target="#team1modallogo"> Add Logo </a>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                    <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true" id="team1modallogo">
                                                                        <div class="modal-dialog modal-sm">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                                                    </button>
                                                                                    <h4 class="modal-title" id="myModalLabel2">Update logo of team <?php echo ucwords($findmatchdetails->team1name);?></h4>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <form action="{{route('matches.updatelogo',['id'=>$findmatchdetails->team1id])}}" method="post" enctype="multipart/form-data">
                                                                                        {{csrf_field()}}
                                                                                        <div class="form-group">
                                                                                            <input type="file" name="image">
                                                                                        </div>
                                                                                        <button type="submit" class="btn btn-primary">Update Logo</button>
                                                                                    </form>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 col-sm-4 text-center">
                                                                <div class="col-md-12 col-sm-12" style="border:1px solid #ddd;padding:15px;">
                                                                    <h5><strong> <?php echo ucwords($findmatchdetails->team2name);?> </strong></h5>
                                                                    <?php
                                                                    if($findmatchdetails->team2logo!=""){
                                                                    ?>
                                                                    <img src="<?php $storage = Storage::disk('s3'); echo $storage->url($findmatchdetails->team2logo)?>" style="width:100px;height:100px;">
                                                                    <br>
                                                                    <br>
                                                                    <a class="logobtn" data-toggle="modal" data-target="#team2modallogo"> Update Logo </a>
                                                                    <?php
                                                                    }else{
                                                                    ?>
                                                                    <img src="<?php echo URL::asset('images/icon_6.png')?>" style="width:200px;">
                                                                    <br>
                                                                    <br>
                                                                    <a class="logobtn" data-toggle="modal" data-target="#team2modallogo"> Add Logo </a>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                    <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true" id="team2modallogo">
                                                                        <div class="modal-dialog modal-sm">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                                                    </button>
                                                                                    <h4 class="modal-title" id="myModalLabel2">Update logo of team <?php echo ucwords($findmatchdetails->team2name);?></h4>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <form action="{{route('matches.updatelogo',['id'=>$findmatchdetails->team2id])}}" method="post" enctype="multipart/form-data">
                                                                                        {{csrf_field()}}
                                                                                        <div class="form-group">
                                                                                            <input type="file" name="image">
                                                                                        </div>
                                                                                        <button type="submit" class="btn btn-primary">Update Logo</button>
                                                                                    </form>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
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
                                                                    <?php if($findmatchdetails->launch_status!='launched'){ ?>
                                                                    <a class="pull-right btnsss" style="cursor:pointer;margin-bottom:10px;" data-target="#addplayermanuallyteam1" data-toggle="modal" style=""><i class="fa fa-plus-circle"></i> Add player manually</a>
                                                                    <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true" id="addplayermanuallyteam1">
                                                                        <div class="modal-dialog modal-sm">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                                                    </button>
                                                                                    <h4 class="modal-title" id="myModalLabel2">Add player manually in <?php echo ucwords($findmatchdetails->team1name);?></h4>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <form action="{{route('matches.addplayermanually')}}" method="post" enctype="multipart/form-data">
                                                                                        {{csrf_field()}}
                                                                                        <input type="hidden" value="<?php echo $findmatchdetails->matchkey?>" name="matchkey">
                                                                                        <input type="hidden" value="<?php echo $findmatchdetails->team1?>" name="team">
                                                                                        <div class="form-group">
                                                                                            <input class="form-control" required="" name="player_name" placeholder="Enter Player Name here">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <input class="form-control" required="" name="player_key" placeholder="Enter Player Key here">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <input class="form-control" required="" name="credit" onkeypress="return isNumberKey(event)" placeholder="Enter Player credit here">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <select class="form-control" name="role" required="">
                                                                                                <option value="">Select Role</option>
                                                                                                <option value="batsman">Batsman</option>
                                                                                                <option value="bowler">Bowler</option>
                                                                                                <option value="allrounder">All rounder</option>
                                                                                                <option value="keeper">Wicket Keeper</option>
                                                                                            </select>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <input type="file" name="image[]">
                                                                                        </div>
                                                                                        <button type="submit" class="btn btn-primary">Add Player</button>
                                                                                    </form>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php } ?>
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
                                                                </div>
                                                                <div id="Ctrl_SlctCriteriaTeam1" class="col-md-12 col-sm-12" style="margin-top:20px;padding:0px;">
                                                                    <table style="width:100%;" class="table table-striped table-bordered dataTable no-footer" border="1">
                                                                        <tbody>
                                                                        <tr>
                                                                            <th colspan="5" style="text-align:center">Selection Criteria</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td></td>
                                                                            <td>WK</td>
                                                                            <td>Bat</td>
                                                                            <td>AR</td>
                                                                            <td>Bowl</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Min</th>
                                                                            <td>1</td>
                                                                            <td>3</td>
                                                                            <td>1</td>
                                                                            <td>3</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Max</th>
                                                                            <td>1</td>
                                                                            <td>5</td>
                                                                            <td>3</td>
                                                                            <td>5</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Your Selection</th>
                                                                            <?php
                                                                            if($wk1<1){
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Criteria fulfill for wicket-Keeper" bgcolor="red"><?php echo $wk1;?></td>
                                                                            <?php } else{
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Criteria fulfill for wicket-Keeper" bgcolor="green"><?php echo $wk1;?></td>
                                                                            <?php } ?>
                                                                            <?php
                                                                            if($batsman1<3){
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast three Batsman" bgcolor="red"><?php echo $batsman1;?></td>
                                                                            <?php } else{ ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast three Batsman" bgcolor="green"><?php echo $batsman1;?></td>
                                                                            <?php } ?>
                                                                            <?php
                                                                            if($allrounder1<1){
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast one All-Rounders" bgcolor="red"><?php echo $allrounder1;?></td>
                                                                            <?php } else{ ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast one All-Rounders" bgcolor="green"><?php echo $allrounder1;?></td>
                                                                            <?php } ?>
                                                                            <?php
                                                                            if($bowlers1<1){
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast three Bowlers" bgcolor="green"><?php echo $bowlers1;?></td>
                                                                            <?php } else{ ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast three Bowlers" bgcolor="green"><?php echo $bowlers1;?></td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 col-sm-6 text-center">
                                                                <div class="col-md-12 col-sm-12" style="border:1px solid #ddd;padding:15px;">
                                                                    <?php if($findmatchdetails->launch_status!='launched'){ ?>
                                                                    <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true" id="addplayermanuallyteam2">
                                                                        <div class="modal-dialog modal-sm">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                                                    </button>
                                                                                    <h4 class="modal-title" id="myModalLabel2">Add player manually in <?php echo ucwords($findmatchdetails->team2name);?></h4>
                                                                                </div>
                                                                                <div class="modal-body">


                                                                                    <form action="{{route('matches.addplayermanually')}}" method="post" enctype="multipart/form-data">
                                                                                        {{csrf_field()}}
                                                                                        <input type="hidden" value="<?php echo $findmatchdetails->matchkey?>" name="matchkey">
                                                                                        <input type="hidden" value="<?php echo $findmatchdetails->team2?>" name="team">
                                                                                        <div class="form-group">
                                                                                            <input class="form-control" required="" name="player_name" placeholder="Enter Player Name here">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <input class="form-control" required="" name="player_key"  placeholder="Enter Player Key here">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <input class="form-control" required="" name="credit" onkeypress="return isNumberKey(event)" placeholder="Enter Player credit here">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <select class="form-control" name="role" required="">
                                                                                                <option value="">Select Role</option>
                                                                                                <option value="batsman">Batsman</option>
                                                                                                <option value="bowler">Bowler</option>
                                                                                                <option value="allrounder">All rounder</option>
                                                                                                <option value="keeper">Wicket Keeper</option>
                                                                                            </select>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <input type="file" name="image[]">
                                                                                        </div>
                                                                                        <button type="submit" class="btn btn-primary">Add Player</button>
                                                                                    </form>


                                                                                <!-- <form action="{{route('matches.addplayermanually')}}" method="post" enctype="multipart/form-data">
                              {{csrf_field()}}
                                                                                    <div class="form-group">
                                                                                        <input type="file" name="image[]">
                                </div>
                                <button type="submit" class="btn btn-primary">Add Player</button>
                              </form>-->
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <a class="pull-right btnsss" style="cursor:pointer;margin-bottom:10px;" data-toggle="modal" data-target="#addplayermanuallyteam2"><i class="fa fa-plus-circle"></i> Add player manually</a>
                                                                    <?php } ?>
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
                                                                </div>
                                                                <div id="Ctrl_SlctCriteriaTeam1" class="col-md-12 col-sm-12" style="margin-top:20px;padding:0px;">
                                                                    <table style="width:100%;" class="table table-striped table-bordered dataTable no-footer" border="1">
                                                                        <tbody>
                                                                        <tr>
                                                                            <th colspan="5" style="text-align:center">Selection Criteria</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td></td>
                                                                            <td>WK</td>
                                                                            <td>Bat</td>
                                                                            <td>AR</td>
                                                                            <td>Bowl</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Min</th>
                                                                            <td>1</td>
                                                                            <td>3</td>
                                                                            <td>1</td>
                                                                            <td>3</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Max</th>
                                                                            <td>1</td>
                                                                            <td>5</td>
                                                                            <td>3</td>
                                                                            <td>5</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Your Selection</th>
                                                                            <?php
                                                                            if($wk2<1){
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Criteria fulfill for wicket-Keeper" bgcolor="red"><?php echo $wk2;?></td>
                                                                            <?php } else{
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Criteria fulfill for wicket-Keeper" bgcolor="green"><?php echo $wk2;?></td>
                                                                            <?php } ?>
                                                                            <?php
                                                                            if($batsman2<3){
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast three Batsman" bgcolor="red"><?php echo $batsman2;?></td>
                                                                            <?php } else{ ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast three Batsman" bgcolor="green"><?php echo $batsman2;?></td>
                                                                            <?php } ?>
                                                                            <?php
                                                                            if($allrounder2<1){
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast one All-Rounders" bgcolor="red"><?php echo $allrounder2;?></td>
                                                                            <?php } else{ ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast one All-Rounders" bgcolor="green"><?php echo $allrounder2;?></td>
                                                                            <?php } ?>
                                                                            <?php
                                                                            if($bowlers2<1){
                                                                            ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast three Bowlers" bgcolor="green"><?php echo $bowlers2;?></td>
                                                                            <?php } else{ ?>
                                                                            <td style="cursor:pointer; font-weight: bold;color:white;" title="Please select atleast three Bowlers" bgcolor="green"><?php echo $bowlers2;?></td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                        </tbody>
                                                                    </table>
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
            </div>
        </div>
    </div>
</div>
@include('includes.admin-footer')
<!-- Modal -->
<div id="keylaunch" class="modal fade" role="dialog" style="z-index: 500%;">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Launch Match</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body abcd">
                <form action="{{route('matches.launch',['matchkey'=>$findmatchdetails->matchkey])}}" method="get">
                    <div class="col-md-12 col-sm-12 form-group">
                        <label> Enter Your Master Password </label>
                        <input type="password"  name="master" class="form-control" placeholder="Enter password here">
                    </div>
                    <div class="col-md-12 col-sm-12 form-group">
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
<script type="text/javascript">
    $(document).ready(function() {

        $.fn.dataTable.ext.errMode = 'none';

        $('#player1table').DataTable({
            "processing": true,
            "sAjaxSource":'<?php echo route('matches.launch_player1',['mkey'=>$mkey,'team1'=>$team1]);?>',
            "dom": 'lBfrtip',
            "pageLength": 50,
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
            "sAjaxSource":'<?php echo route('matches.launch_player2',['mkey'=>$mkey,'team2'=>$team2]);?>',
            "dom": 'lBfrtip',
            "pageLength": 50,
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
