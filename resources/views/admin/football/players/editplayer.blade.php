@extends('layouts.footballmaster')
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
                            <h4 class="m-b-10">Edit Players</h4>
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
                                <a href="#!">Edit Players</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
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
                                            <a class="pull-right btn btn-primary" style="height: 35px;padding: 5px;width: 120px;" href="<?php echo action('Football\PlayersController@viewplayers')?>"> View all players</a>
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
                                        <h5>Edit Players</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('Football\PlayersController@editplayer',base64_encode(serialize($player->id)))?>" method="post" enctype="multipart/form-data">
                                                {{csrf_field()}}

                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Player key :-
                                                    </label>
                                                    <?php echo $player->playerKey;?>

                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Player Name<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  value="<?php echo $player->playerName;?>" placeholder="enter player name here" name="playerName" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Date of Birth<span class="required">*</span>
                                                    </label>
                                                    <?php
                                                    if($player->date_of_birth!="0000-00-00"){
                                                    ?>
                                                    <input type="text" name="date_of_birth"  value="<?php echo date('M/d/Y',strtotime($player->date_of_birth));?>" class="form-control select2in-datepicker" placeholder="Enter date of birth">
                                                    <?php
                                                    } else{
                                                    ?>
                                                    <input type="text" name="date_of_birth"  value="" class="form-control select2in-datepicker" placeholder="Enter date of birth">
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Country<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  value="<?php echo $player->playerNationalName;?>" placeholder="enter country player here" name="country" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Credit<span class="required">*</span>
                                                    </label>
                                                    <input class="form-control" type="text" value="<?php echo $player->credit;?>" onkeypress="return isNumberKey(event)" placeholder="enter player credit here" name="credit" aria-describedby="inputSuccess2Status2" required="">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Select Role<span class="required">*</span>
                                                    </label>
                                                    <select class="form-control" name="playerRole">
                                                        <option value="">Select Role</option>
                                                        <option value="goalkeeper" <?php if($player->playerRole=='goalkeeper'){ echo 'selected'; }?>>Goalkeeper</option>
                                                        <option value="midfielder" <?php if($player->playerRole=='midfielder'){ echo 'selected'; }?>>Midfielder</option>
                                                        <option value="defender" <?php if($player->playerRole=='defender'){ echo 'selected'; }?>>Defender</option>
                                                        <option value="striker" <?php if($player->playerRole=='striker'){ echo 'selected'; }?>>Striker</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Image<span class="required">*</span>
                                                    </label>
                                                    <input required="" type="file"placeholder="enter your image" name="image" class="form-control">
                                                </div>
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Update Player</button>
                                                        <button class="btn btn-primary" type="button">Cancel</button>
                                                    </div>
                                                </div>

                                            </form>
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
