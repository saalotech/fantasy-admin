@extends('layouts.master')
@section('style')
    <style type="text/css">--}}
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
                            <h4 class="m-b-10">Winning Adjustment</h4>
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
                                <a href="#!">Winning Adjustment</a>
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
                                            <a class="pull-right btn btn-primary" href="<?php echo action('DeductionController@winningadjust')?>"> Winning Adjustment</a>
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
                                        <form action="<?php echo action('DeductionController@findallusers');?>" method="get">
                                            <?php
                                            $id="";$name="";$email="";
                                            if(isset($_GET['email'])){
                                                $email = $_GET['email'];
                                            }
                                            if(isset($_GET['name'])){
                                                $name = $_GET['name'];
                                            }
                                            if(isset($_GET['id'])){
                                                $id = $_GET['id'];
                                            }
                                            ?>
                                            <input type="hidden" name="searchuser" value="1">
                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                <input type="text" name="name"  value="<?php echo $name;?>" class="form-control" placeholder="Search By Team name">
                                            </div>
                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                <input type="text" name="id"  value="<?php echo $id;?>" class="form-control" placeholder="Search By Userid">
                                            </div>
                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                <input type="text" name="email"  value="<?php echo $email;?>" class="form-control" placeholder="Search By Email">
                                            </div>
                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                <input type="submit" class="btn btn-info" value="Search User">
                                                <a href="<?php echo action('RegisterusersController@adminwalletaction');?>" class="btn btn-info">Reset</a>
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
                                        <form action="{{url('/deduction/uploadmoneydeductcsv')}}" method="POST" enctype="multipart/form-data" class="pull-left">
                                            {{csrf_field()}}
                                            <input type="file" required="" name="file" class="pull-left">
                                            <button type="submit" class="btn btn-info pull-left"><i class="fa fa-file-excel-o"></i> Upload CSV</button>
                                        </form>
                                        <div class="col-md-3 col-sm-3" style="float: left;">
                                            <a data-toggle="modal" data-target="#deductmoneymodal" class="btn btn-primary" style="cursor:pointer;color:white"><i class="fa fa-minus-circle"></i> Deduct All</a>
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
                        <?php
                        if(isset($users)){
                        if(!empty($users)){
                        ?>
                        <div class="col-sm-12">
                            <!-- Zero config.table start -->
                            <div class="card">
                                <div class="card-header">
                                    <h5>Winning Adjustment</h5>

                                </div>
                               
                                <div class="card-block">
                                    <div class="dt-responsive table-responsive">
                                        <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                        <?php echo App\Helpers\Helpers::flashMessage();?>
                                        <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                            <thead>
                                            <tr role="row">
                                                <th class="sorting_asc">UserId</th>
                                                <th class="sorting_asc">Deduction Amount</th>
                                                <th class="sorting_asc">Wallet Name</th>
                                                <th class="sorting_asc">Reason</th>

                                            </tr>
                                            </thead>
                                            <?php $n = 1; ?>
                                            <tbody>
                                            <?php if($users->first()){ ?>
                                            <?php $sno=($users->currentpage()-1)*$users->perpage()+1;?>
                                            <?php foreach($users as $user){
                                            $sno++;
                                            ?>
                                            <tr role="row" class="odd" style="color:black;">
                                                <td class="sorting_1"><?php echo $user->userid;?></td>
                                                <td class="sorting_1"><?php $newmoney = 0; if($user->duductamount > 0) {$newmoney = $user->duductamount;}echo $newmoney;?></td>
                                                <td class="sorting_1"><?php $walletname = 'NA'; if($user->deductwallet != ''){$walletname = $user->deductwallet;}echo $walletname;?></td>
                                                <td class="sorting_1"><?php echo $user->reason;?></td>
                                            </tr>
                                            <?php $n++; } ?>
                                            <?php } else{
                                            ?>
                                            <tr role="row" class="odd">
                                                <td colspan="7" style="text-align:center">No Results Available</td>
                                            </tr>
                                            <?php
                                            }?>
                                            <div id="deductmoneymodal" class="modal fade abc" role="dialog" style="z-index: 0.2%;">
                                                <div class="modal-dialog">
                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Deduct Money on wrong money distribution</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?php echo action('DeductionController@deductAllMoney');?>" method="post">
                                                                {{csrf_field()}}
                                                                <div class="col-md-12 col-sm-12 form-group">
                                                                    <label> Enter Your Master Password </label>
                                                                    <input type="password"  name="master" class="form-control" placeholder="Enter password here" required="required">
                                                                </div>
                                                                <div class="col-md-12 col-sm-12 form-group">
                                                                    <input type="submit" class="btn btn-info ab" value="Submit" data-toggle="modal" data-target="#key">
                                                                </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            </tbody>
                                        </table>
                                        {{$users->appends(Request::except('page'))->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <?php } ?>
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

