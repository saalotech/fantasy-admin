{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding: 3px 6px;--}}
{{--	}--}}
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
                            <h4 class="m-b-10">Admin wallet action</h4>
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
                                <a href="#!">Admin wallet action</a>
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
                                            <a class="pull-right btn btn-primary" href="{{route('/deduction-findusers')}}"> View all users</a>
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
                                            <form action="{{route('/deduction-findusers')}}" method="get">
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
                                                    <a href='{{("adminwalletaction")}}' class="btn btn-info">Reset</a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Page-body end -->ss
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
                                            <form action="{{route('/deduction-uploadmoneydeductcsv')}}" method="POST" enctype="multipart/form-data" class="pull-left">
                                                {{csrf_field()}}
                                                <input type="file" required="" name="file" class="pull-left">
                                                <button type="submit" class="btn btn-info pull-left"><i class="fa fa-file-excel-o"></i> Upload CSV</button>
                                            </form>
                                            {{-- <div class="col-md-3 col-sm-3" style="float: left;">
                                                <a style="margin-left: 30px;" class="btn btn-info" href="{{route('/deduction-deductAllMoney')}}"><i class="fa fa-download" aria-hidden="true"></i>Download CSV</a>
                                        </div> --}}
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
                            if(isset($allplayers)){
                            if(!empty($allplayers)){
                            ?>
                            <div class="col-sm-12">
                                <!-- Zero config.table start -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Admin wallet action</h5>
                                        <div class="pull-right">Showing {{($allplayers->currentpage()-1)*$allplayers->perpage()+1}} to {{$allplayers->currentpage()*$allplayers->perpage()}}
                                            of  {{$allplayers->total()}} entries
                                        </div>

                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">User ID</th>
                                                    <th class="sorting_asc">Team</th>
                                                    <th class="sorting_asc">User Name</th>
                                                    <th class="sorting_asc">Email</th>
                                                    <th class="sorting_asc">Add fund amount</th>
                                                    <th class="sorting_asc">Winning amount</th>
                                                    <th class="sorting_asc">Bonus amount</th>
                                                    <th class="sorting_asc">Commission amount</th>
                                                    <th class="sorting">Action</th>

                                                </tr>
                                                </thead>

                                                <tbody>
                                                <?php if($allplayers->first()){ ?>
                                                <?php $sno=($allplayers->currentpage()-1)*$allplayers->perpage()+1;?>
                                                <?php foreach($allplayers as $player){
                                                $sno++;
                                                ?>
                                                <tr role="row" class="odd" style="<?php if($player->activation_status!='activated'){ echo 'color:red;'; } ?>">
                                                    <td class="sorting_1"><a href="<?php echo route('details',['id'=>$player->id])?>" style="text-decoration:underline;"><?php echo $player->id;?></td>
                                                    <td class="sorting_1"><?php echo $player->team;?></td>
                                                    <td class="sorting_1"><?php echo $player->username;?></td>
                                                    <td class="sorting_1"><?php echo $player->email;?></td>
                                                    <td class="sorting_1"><?php echo $player->balance;?></td>
                                                    <td class="sorting_1"><?php echo $player->winning;?></td>
                                                    <td class="sorting_1"><?php echo $player->bonus;?></td>
                                                    <td class="sorting_1"><?php echo $player->commission;?></td>
                                                    <td><a data-toggle="modal" data-target="#deductmoneymodal<?php echo $player->id;?>" class="btn btn-primary" style="cursor:pointer;color:white"><i class="fa fa-minus-circle"></i> Deduct Money </a></td>
                                                    <div id="deductmoneymodal<?php echo $player->id;?>" class="modal fade abc" role="dialog" style="z-index: 0.2%;">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Deduct Money from wallet of <?php echo $player->email;?> (UserId:- <?php echo $player->id;?>)</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Currennt balance in add fund wallet :Rs. <?php echo $player->balance;?></p>
                                                                    <p>Currennt balance in winning wallet :Rs. <?php echo $player->winning;?></p>
                                                                    <p>Currennt balance in bonus wallet :Rs. <?php echo $player->bonus;?></p>
                                                                    <p>Currennt balance in Commission wallet :Rs. <?php echo $player->commission;?></p>
                                                                    
                                                                    <form action="<?php echo route('/deduction-deductmoney')?>" method="post">
                                                                        {{csrf_field()}}
                                                                        <input type="hidden" value="<?php echo $player->id?>" name="userid" id="userid">
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label>  Amount </label>
                                                                            <input type="text" onkeypress="return isNumberKey(event)" name="amount" id="amount" class="form-control" placeholder="Enter amount here" id="amount" required="required">
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label> Select  Type </label>
                                                                            <select class="form-control" id="Sel_BankApproval" name="type" required="required"
                                                                            >
                                                                                <option value="">Select  Type</option>
                                                                                <option value="addfund">AddFund</option>
                                                                                <option value="bonus">Bonus</option>
                                                                                <option value="winning">Winning</option>
                                                                                <option value="commission">Commission</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label> Transaction Reason </label>
                                                                            <textarea class="form-control" id="description" name="description" required="required"></textarea>
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label> Enter Your Master Password </label>
                                                                            <input type="password"  name="master" id="master" class="form-control" placeholder="Enter password here" required="required">
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <input type="submit" class="btn btn-info ab" value="Submit" id = "submit" data-toggle="modal" data-target="#key<?php echo $player->id;?>">
                                                                        </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </tr>
                                                <?php } ?>
                                                <?php } else{
                                                ?>
                                                <tr role="row" class="odd">
                                                    <td colspan="7" style="text-align:center">No Results Available</td>
                                                </tr>
                                                <?php
                                                }?>
                                                </tbody>
                                            </table>
                                            {{$allplayers->appends(Request::except('page'))->links() }}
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

@section('javascript')
    <script type="text/javascript">

        $(document).on("click", ".ab", function () {
            var a = $('#amount').val();
            var c = $('#description').val() ;
            var b = $('#Sel_BankApproval').val() ;
            var d = $('#master').val() ;
            if(a != '' && b != '' && c != '' && d != ''){
                $('.abc').modal("hide");
            }

            $(".abcd #amount").val(a);
            $(".abcd #bonustype").val(b);
            $(".abcd #description").val(c);
            $(".abcd #userid").val(d);
        });
    </script>
@endsection
