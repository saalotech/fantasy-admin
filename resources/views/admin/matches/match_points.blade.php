@extends('layouts.master')
@section('style')
    <style type="text/css">
        .btn{
            padding: 3px 6px;
        }
        .table td, .table th {

            padding: 5px;

        }
        .table-fixed {
            width: 100%;
            background-color: #f3f3f3;
        }
        .table-fixed tbody {
            height: 600px;
            overflow-y: auto;
            width: 100%;
        }
        .table-fixed thead, .table-fixed tbody, .table-fixed tr {
            width: 100%;
            display: block;
        }
        .table-fixed tbody td, .table-fixed thead th {
            min-width: 90px;
            max-width: 90px;
        }
        .table-fixed thead tr th {
            background-color: #f39c12;
            border-color: #e67e22;
        }

        .table-fixed thead tr th:first-child, .table-fixed tbody td:first-child{
            min-width: 150px;
            max-width: 150px;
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
                            <h4 class="m-b-10">API Master (<?php echo $findmatchdetails->title;  ?>)</h4>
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
                                <a href="#!">API Master </a>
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
                                        <div class="dt-responsive text-right">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <?php $match = base64_encode(serialize($findmatchdetails->matchkey));?>
                                            <button type="button"  class="btn btn-info" data-toggle="modal" data-target="#changeDate">Change Start Date</button>
                                            <button type="button"  class="btn btn-info" data-toggle="modal" data-target="#myModal1">Update Status</button>
                                            <button type="button"  class="btn btn-info" data-toggle="modal" data-target="#myModal">Upload CSV</button>
                                            <a href="{{route('matches.player_points',['id'=>$findmatchdetails->matchkey,'pid'=>$findmatchdetails->format,'is_manual'=>1])}}" class="btn btn-info"> Update player point </a>
                                            <?php
                                            if($findmatchdetails->status=='started' || $findmatchdetails->status=='completed'){
                                            ?>
                                            <a href="{{route('matches.refund_amount',['id'=>$findmatchdetails->matchkey])}}" class="btn btn-info"> Refund Amount </a>
                                            <?php }?>
                                            <a href="{{ url('addplayer', $findmatchdetails->matchkey) }}" class="btn btn-info"> Update Result Match player </a>
                                            <a href="{{url('downloadMatchPoint',$findmatchdetails->matchkey)}}" class="btn btn-info"> Download CSV </a>
                                            <a href="{{ route('insert.manual',$findmatchdetails->matchkey) }}" class="btn btn-info"> Insert Manual </a>
                                            <?php
                                            if($findmatchdetails->status=='started' || $findmatchdetails->status=='completed'){
                                            ?>
                                            <a href="{{route('matches.updatescores',['id'=>$findmatchdetails->matchkey])}}" class="btn btn-info"> Refresh Scores </a>
                                            <?php }
                                            if($findmatchdetails->final_status=='IsReviewed' ){
                                            ?>
                                            <a href="" class="btn btn-info" data-toggle="modal" data-target="#key<?php echo $findmatchdetails->matchkey;?>"> Decalre Winner Now </a>
                                            <?php }?>
                                            <?php
                                            if($findmatchdetails->status=='started' || $findmatchdetails->status=='completed'){
                                            ?>
                                            <a href="{{route('matches.getscore',['id'=>$findmatchdetails->matchkey])}}" class="btn btn-info"> Get Scores </a>
                                            <?php }?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="key<?php echo $findmatchdetails->matchkey;?>" class="modal fade" role="dialog" style="z-index: 500%;">
                                <div class="modal-dialog">

                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">IsWinnerDeclared</h4>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body abcd">
                                            <form action="{{route('matches.updatematchfinalstatus',['id'=>$findmatchdetails->matchkey,'status'=>'winnerdeclared'])}}" method="post">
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


                        </div>
                    </div>
                    <!-- Page-body end -->
                </div>
            </div>
        </div>
        <div id="myModal" class="modal fade" role="dialog">
          <div class="modal-dialog">
        
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                  <h4 class="modal-title">Upload CSV for Update Score</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">
                <form action="{{ url('/admin/upload-file') }}" method="post"  enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" class="form-control" name="matchkey" value="<?php echo $findmatchdetails->matchkey;?>">
                    <input type="file" class="form-control" name="file">
                    <button class="btn btn-success">Submit</button>
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </div>
            </div>
        
          </div>
        </div>
        <!------Change Start Date Start---->
        <div id="changeDate" class="modal fade" role="dialog">
            <div class="modal-dialog">
          
              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Change Satrt Date</h4>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                  <form action="{{ url('changeStartDate') }}" method="post">
                      {{ csrf_field() }}
                      <input type="hidden" class="form-control" name="matchkey" value="<?php echo $findmatchdetails->matchkey;?>">
                      <input type='text' class="form-control" id='datetimepicker1' name ="startDateTime" placeholder="Change Start Date"/>
                        <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                     </div>
                      <button class="btn btn-success">Submit</button>
                  </form>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
              </div>
          
            </div>
          <!----change Strat Date End--->
        <div id="myModal1" class="modal fade" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                  <h4 class="modal-title">Update Status</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">
                <form action="{{ route('matches.updatesquadstatus') }}" method="post">
                    {{ csrf_field() }}
                    <input type="hidden" class="form-control" name="matchkey" value="<?php echo $findmatchdetails->matchkey;?>">
                    <select name="status" class="form-control">
                        <option value="started">Started</option>
                        <option value="notstarted">Not Started</option>
                        <option value="IsReviewed">Under Reviewed</option>
                        <option value="completed">Completed</option>
                    </select>
                    <button class="btn btn-success">Submit</button>
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </div>
            </div>
        
          </div>
        </div>
    </div>
        <div class="pcoded-inner-content">
            <!-- Main-body start -->
            <div class="main-body">

                <div class="page-wrapper">
                    <!-- Page-body start -->
                    <div class="page-body" style="padding-left:17%">
                        <div class="row">
                            <div class="col-sm-12">
                                <!-- Zero config.table start -->
                                <div class="card">
                                    <div class="card-header">
                                        <ul class="nav nav-justified">
                                            <li class="active"><a data-toggle="tab" href="#BatStats" aria-expanded="true">Match Score</a></li>
                                            <li class=""><a style="margin-left: 20px;" data-toggle="tab" href="#PointStats" aria-expanded="false">Match Points</a></li>
                                            <li class=""><a style="margin-left: 20px;" data-toggle="tab" href="#BATTING" aria-expanded="false">BATTING</a></li>
                                            <li class=""><a style="margin-left: 20px;" data-toggle="tab" href="#BOWLING" aria-expanded="false">BOWLING</a></li>
                                            <li class=""><a style="margin-left: 20px;" data-toggle="tab" href="#FIELDING" aria-expanded="false">FIELDING</a></li>
                                            <li class=""><a style="margin-left: 20px;" data-toggle="tab" href="#TEAM" aria-expanded="false">TEAM</a></li>
                                        </ul>
                                    </div>
                                    <div class="card-block" style="padding:5px;">
                                        <div class="dt-responsive table-responsive">

                                            <div class="tab-content">
                                                <div id="BatStats" class="tab-pane  active in">
                                                    <div class="box-body  no-padding">
                                                        <table class="table  table-fixed" >
                                                            <thead>
                                                            <tr>
                                                                <th style="border-bottom: 1px solid black">
                                                                    PlayerName
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    SecondName
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    startpoint
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    BattingRun
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    BattingBall
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Fours
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Sixs
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    30s
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    50s
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    100s
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Duck
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Overs
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Maidens
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    BallingBalls
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    BallingRuns
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Wickets
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    LBWBowled
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Catch
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Stumbed
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    run out <br> (thrower)
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    run out <br>(hitter)
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    StrikeRate
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    EconomyRate
                                                                </th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            <?php if(!empty($match_scores)){ ?>
                                                            <?php foreach($match_scores as $val1){ ?>
                                                            <tr>

                                                                <td>
                                                                    <?php echo $val1->matchplayers_name; ?>
                                                                    <br>
                                                                    <?php echo strtoupper($val1->team_short_name); ?>
                                                                    <br>
                                                                    <?php echo ucwords($val1->matchplayers_role); ?>
                                                                </td>
                                                            <td>
                                                                <?php 
                                                                    $str = $val1->matchplayers_name;
                                                                    $split = explode(" ", $str);
                                                                    echo  $split[count($split)-1];?>
                                                            </td>

                                                                <?php   if($findmatchdetails->final_status!='winnerdeclared'){ ?>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->starting11; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','starting11',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>

                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->runs; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','runs',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->bball; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','bball',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->fours; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','fours',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->six; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','six',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->thirty; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','thirty',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->halfcentury; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','halfcentury',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->century; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','century',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->duck; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','duck',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->overs; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','overs',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->maiden_over; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','maiden_over',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->balls; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','balls',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->grun; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','grun',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->wicket; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','wicket',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->lbwBowled; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','lbwBowled',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->catch; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','catch',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->stumbed; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','stumbed',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->thrower; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','thrower',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->hitter; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','hitter',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>

                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->strike_rate; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','strike_rate',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <td>
                                                                    <input type="text" value="<?php echo $val1->economy_rate; ?>" onchange="update_points('<?php echo $val1->matchplayers_matchkey; ?>','<?php echo $val1->innings; ?>','<?php echo $val1->matchplayers_playerid; ?>','economy_rate',this.value);" style="width: 30px;text-align: center;" onkeypress="return isNumberKey(event)" >
                                                                </td>
                                                                <?php } else{ ?>

                                                                <td><?php echo $val1->starting11; ?></td>
                                                                <td><?php echo $val1->out_str; ?></td>
                                                                <td><?php echo $val1->runs; ?></td>
                                                                <td><?php echo $val1->bball; ?></td>
                                                                <td><?php echo $val1->fours; ?></td>
                                                                <td><?php echo $val1->six; ?></td>
                                                                <td><?php echo $val1->thirty; ?></td>
                                                                <td><?php echo $val1->halfcentury; ?></td>
                                                                <td><?php echo $val1->century; ?></td>
                                                                <td><?php echo $val1->duck; ?></td>
                                                                <td><?php echo $val1->overs; ?></td>
                                                                <td><?php echo $val1->maiden_over; ?></td>
                                                                <td><?php echo $val1->balls; ?></td>
                                                                <td><?php echo $val1->grun; ?></td>
                                                                <td><?php echo $val1->wicket; ?></td>
                                                                <td><?php echo $val1->lbwBowled; ?></td>
                                                                <td><?php echo $val1->catch; ?></td>
                                                                <td><?php echo $val1->stumbed; ?></td>
                                                                <td><?php echo $val1->thrower; ?></td>
                                                                <td><?php echo $val1->hitter; ?></td>
                                                                <td><?php echo $val1->runouts; ?></td>
                                                                <td><?php echo $val1->man_of_match; ?></td>
                                                                <td><?php echo $val1->batting_points; ?></td>
                                                                <td><?php echo $val1->bowling_points; ?></td>
                                                                <td><?php echo $val1->fielding_points; ?></td>
                                                                <td><?php echo $val1->extra_points; ?></td>
                                                                <td><?php echo $val1->negative_points; ?></td>
                                                                <td><?php echo $val1->strike_rate; ?></td>
                                                                <td><?php echo $val1->economy_rate; ?></td>
                                                                <?php
                                                                }?>
                                                            </tr>
                                                            </tr>
                                                            <?php } ?>
                                                            <?php } ?>
                                                            </tbody>

                                                        </table>
                                                    </div>
                                                </div>
                                                <div id="PointStats" class="tab-pane fade">
                                                    <div class="box-body table-responsive no-padding">
                                                        <table class="table table-hover" id="PointStats_table">
                                                            <thead>
                                                            <tr>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Player Info
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    startpoint
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Run
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Batting Ball
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Fours
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Sixs
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    30s
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    50s
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    100s
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Duck
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    StrikeRate
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Overs
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Balling Run
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Wickets
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    LBWBowled
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Maidens
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    EconomyRate
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Catch
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Stumped
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Thrower
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Hitter
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Total Points
                                                                </th>
                                                            </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div id="BATTING" class="tab-pane fade">
                                                    <div class="box-body table-responsive no-padding">
                                                        <table class="table table-hover" id="batting_table">
                                                            <thead>
                                                            <tr>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Batsman
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    DismisalInfo
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Run
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Ball
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Fours
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Sixs
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Duck
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    SR
                                                                </th>
                                                            </tr>
                                                            </thead>

                                                        </table>
                                                    </div>
                                                </div>
                                                <div id="BOWLING" class="tab-pane fade">
                                                    <div class="box-body table-responsive no-padding">
                                                        <table class="table table-hover" id="bowler_table">
                                                            <thead>
                                                            <tr>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Bowler
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Overs
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Maidens
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Balls
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Runs
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Wickets
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Zeros
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Extra
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Econ
                                                                </th>
                                                            </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div id="FIELDING" class="tab-pane fade">
                                                    <div class="box-body table-responsive no-padding">
                                                        <table class="table table-hover" id="fielding_table">
                                                            <thead>
                                                            <tr>
                                                                <th style="border-bottom: 1px solid black">
                                                                    MatchKey
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    TeamKey
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    TeamName
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    PlayerKey
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    PlayerName
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Catch
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    Stumbed
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    RunOuts
                                                                </th>
                                                            </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div id="TEAM" class="tab-pane fade">
                                                    <div class="box-body table-responsive no-padding">
                                                        <table class="table table-hover" id="team_table">
                                                            <thead>
                                                            <tr>
                                                                <th style="border-bottom: 1px solid black">
                                                                    MatchKey
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    PlayerKey
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    PlayerName
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    TeamKey
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    TeamName
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    IsUnderTeam
                                                                </th>
                                                                <th style="border-bottom: 1px solid black">
                                                                    PlayerRole
                                                                </th>
                                                            </tr>
                                                            </thead>

                                                        </table>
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
    {{--    </div>--}}
    {{--</div>--}}
    {{--</div>--}}
@endsection
@section('javascript')
    <script>
        function update_points(matchkey,innings,playerid,field,value){
            $.ajax({
                type:'POST',
                url:'{{route('matches.updatepoints')}}',
                data:'_token =<?php echo csrf_token();?>&matchkey='+matchkey+'&playerid='+playerid+'&field='+field+'&value='+value+'&innings='+innings,
                success:function(data){
                    //$("#loadingshow").hide();
                    //alert(data);
                    console.log(data);
                    if(data==1){
                        location.reload();
                    }
                }
                
            });
        }


    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $.fn.dataTable.ext.errMode = 'none';


            $('#PointStats_table').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/PointStats_table/'.$match);?>',
                "dom": 'lBfrtip',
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

    <script type="text/javascript">
        $(document).ready(function() {
            $.fn.dataTable.ext.errMode = 'none';


            $('#batting_table').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/batting_table/'.$match);?>',
                "dom": 'lBfrtip',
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
    <script type="text/javascript">
        $(document).ready(function() {
            $.fn.dataTable.ext.errMode = 'none';


            $('#bowler_table').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/bowler_table/'.$match);?>',
                "dom": 'lBfrtip',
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
    <script type="text/javascript">
        $(document).ready(function() {
            $.fn.dataTable.ext.errMode = 'none';


            $('#fielding_table').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/fielding_table/'.$match);?>',
                "dom": 'lBfrtip',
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
    <script type="text/javascript">
        $(document).ready(function() {
            $.fn.dataTable.ext.errMode = 'none';


            $('#team_table').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/team_table/'.$match);?>',
                "dom": 'lBfrtip',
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
    <script>
        $(function () {
          $('#datetimepicker1').datetimepicker();
       });
      </script>
@endsection
