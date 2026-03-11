{{--@include('includes.mainheader')--}}
<?php
use App\Http\Controllers\LeaugesapiController;
?>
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
                            <h4 class="m-b-10">Marathon Results</h4>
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
                                <a href="#!">Marathon Results</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $series="";
        if(isset($_GET['series'])){
            $series = $_GET['series'];
        }
        ?>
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
                                        All Join Persons
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <form action="<?php echo action('MatchesController@marathon_result'); ?>" method="GET">
                                                    <select class="form-control" name="series" onchange="this.form.submit()">
                                                        <option value=""> Select Series </option>
                                                        <?php
                                                        foreach($findallseries as $ser){
                                                        ?>
                                                        <option value="<?php echo $ser->id?>" <?php if($series==$ser->id){ echo 'selected'; }?>> <?php echo ucwords($ser->name);?> </option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </form>
                                            </div>
                                            <?php
                                            if(isset($_GET['series'])){
                                            if(!empty($findmarathon)){
                                            if($findmarathon->status=='pending'){
                                            ?>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <a href="<?php echo action('MatchesController@marathon_winner_declared',$_GET['series']); ?>" class="btn btn-info pull-right"> Declare Winner of this series </a>
                                            </div>
                                            <?php } ?>
                                            <?php } ?>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="x_content">
                                <div class="row">
                                    <?php
                                    if(isset($_GET['series'])){
                                    if(!empty($findmarathon)){
                                    if($findmarathon->status=='pending'){
                                    $findallchallenges = DB::table('matchchallenges')->where('challenge_id',$findmarathon->id)->where('series_id',$_GET['series'])->get();
                                    $challengarary = array();
                                    if(!empty($findallchallenges)){
                                        foreach($findallchallenges as $ch){
                                            $challengarary[] = $ch->id;
                                        }
                                    }
                                    $usersarray = array();
                                    $findjoinedleauges = DB::table('joinedleauges')->whereIn('challengeid',$challengarary)->groupBy('joinedleauges.userid')->get();
                                    if(!empty($findjoinedleauges)){
                                        foreach($findjoinedleauges as $jleaug){
                                            $usersarray[] = $jleaug->userid;
                                        }
                                    }
                                    $ulastrank = 0;$i=0;
                                    $userpointsarray = array();
                                    if(!empty($usersarray)){
                                        foreach($usersarray as $uaray){
                                            $bestscores = 0;
                                            $finduserpoints = DB::table('joinedleauges')->whereIn('joinedleauges.challengeid',$challengarary)->where('joinedleauges.userid',$uaray)->join('jointeam','jointeam.id','=','joinedleauges.teamid')->orderBy('jointeam.points','DESC')->select('jointeam.points')->limit($findbestmatches)->get();
                                            if(!empty($finduserpoints)){
                                                foreach($finduserpoints as $point){
                                                    $bestscores+=$point->points;
                                                }
                                            }
                                            $userpointsarray[$i]['points'] = $bestscores;
                                            $userpointsarray[$i]['userid'] = $uaray;
                                            $i++;
                                        }
                                        $userpointsarray = LeaugesapiController::sortBySubArrayValueStatic($userpointsarray,'points','desc');
                                    }

                                    ?>
                                    <div class="col-sm-12">
                                        <table class="table table-striped table-bordered dataTable no-footer">
                                            <thead>
                                            <tr role="row">
                                                <th class="sorting_asc">User ID</th>
                                                <th class="sorting_asc">Team</th>
                                                <th class="sorting_asc">Marathon Rank</th>
                                                <th class="sorting_asc">Best Scores</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $getpoints = array();
                                            if(!empty($userpointsarray)){
                                            $userrank = 0; $sno=0;
                                            foreach($userpointsarray as $userdetails){
                                            $sno++;
                                            if(in_array($userdetails['points'],$getpoints)) { // search value in the array

                                            }else{
                                                $userrank++;
                                                $getpoints[] = $userdetails['points'];
                                            }

                                            ?>
                                            <tr>
                                                <?php $findregisteruser = DB::table('registerusers')->where('id',$userdetails['userid'])->select('team')->first();?>
                                                <td class="sorting_1"><?php echo $userdetails['userid'];?></td>
                                                <td class="sorting_1" style="text-transform:uppercase"><?php echo $findregisteruser->team;?></td>
                                                <td class="sorting_1" style="text-transform:uppercase"><?php echo $userrank;?></td>
                                                <td class="sorting_1" style="text-transform:uppercase"><?php echo $userdetails['points'];?></td>
                                            </tr>
                                            <?php
                                            $i++;
                                            }
                                            } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php }else{
                                    $findresults = DB::table('finalresults')->where('seriesid',$findmarathon->series)->where('challengeid',$findmarathon->id)->join('registerusers','registerusers.id','=','finalresults.userid')->select('registerusers.team','finalresults.*')->get();

                                    ?>
                                    <div class="col-sm-12">
                                        <table class="table table-striped table-bordered dataTable no-footer">
                                            <thead>
                                            <tr role="row">
                                                <th class="sorting_asc">User ID</th>
                                                <th class="sorting_asc">Team</th>
                                                <th class="sorting_asc">Marathon Rank</th>
                                                <th class="sorting_asc">Best Scores</th>
                                                <th class="sorting_asc">Winning Amount</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $getpoints = array();
                                            if(!empty($findresults)){
                                            $userrank = 0; $sno=0;
                                            foreach($findresults as $fresult){
                                            $sno++;
                                            if(in_array($fresult->points,$getpoints)) { // search value in the array

                                            }else{
                                                $userrank++;
                                                $getpoints[] = $fresult->points;
                                            }

                                            ?>
                                            <tr>
                                                <td class="sorting_1"><?php echo $fresult->userid;?></td>
                                                <td class="sorting_1" style="text-transform:uppercase"><?php echo $fresult->team;?></td>
                                                <td class="sorting_1" style="text-transform:uppercase"><?php echo $userrank;?></td>
                                                <td class="sorting_1" style="text-transform:uppercase"><?php echo $fresult->points;?></td>
                                                <td class="sorting_1" style="text-transform:uppercase"><?php echo $fresult->amount;?></td>
                                            </tr>
                                            <?php
                                            }
                                            } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php
                                    }
                                    }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page-body end -->
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
