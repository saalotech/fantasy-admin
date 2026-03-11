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
    <style type="text/css">
        .btn{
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
                                            <a class="pull-right btn btn-primary" href="{{route('allregisterusers')}}"> View all users</a>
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
                                            <form action="{{route('adminwalletaction')}}" method="get">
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
                                                    <a href="{{route('adminwalletaction')}}" class="btn btn-info">Reset</a>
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
                                                    <td class="sorting_1"><a href="{{route('details',['id'=>$player->id])}}" style="text-decoration:underline;"><?php echo $player->id;?></td>
                                                    <td class="sorting_1"><?php echo $player->team;?></td>
                                                    <td class="sorting_1"><?php echo $player->username;?></td>
                                                    <td class="sorting_1"><?php echo $player->email;?></td>
                                                    <td><a data-toggle="modal" data-target="#addmoneymodal<?php echo $player->id;?>" class="editbtn" style="cursor:pointer;"><i class="fa fa-plus-circle"></i> Add Money </a></td>
                                                    <div id="addmoneymodal<?php echo $player->id;?>" class="modal fade abc" role="dialog" style="z-index: 0.2%;">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Add Money in wallet of <?php echo $player->email;?> (UserId:- <?php echo $player->id;?>)</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form action="{{route('addmoneyinwallet')}}" id="add-balance_{{$player->id}}" method="post">
                                                                        {{csrf_field()}}
                                                                        <input type="hidden" value="<?php echo $player->id; ?>" name="userid" id="userid">
                                                                        <input type="hidden"  name="master" id="master" value="asdsa" class="form-control" placeholder="Enter password here" required="required">
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label>  Amount </label>
                                                                        <input type="number"  name="amount" class="form-control" placeholder="Enter amount here" id="amount" required="required">
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12">
                                                                            <label> Select Bonus Type </label>
                                                                            <select class="form-control" id="Sel_BankApproval" name="bonustype" required="required">
                                                                                <option value="">Select Bonus Type</option>
                                                                                <option value="addfund">AddFund</option>
                                                                                <option value="specialbonus">SpecialBonus</option>
                                                                                <option value="winning">Winning adjustment</option>
                                                                                <option value="commission">Commission adjustment</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <label> Description </label>
                                                                            <textarea class="form-control" id="description" name="description" required="required"></textarea>
                                                                        </div>
                                                                     
                                                                        <div class="col-md-12 col-sm-12 form-group">
                                                                            <!--<input type="button" class="btn btn-info ab" value="Submit" data-toggle="modal" data-target="#key<?//php echo $player->id;?>"> -->
                                                                            <input type="button" onclick="$('#add-balance_{{$player->id}}').submit()" class="btn btn-info ab" value="Submit">
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Modal -->
                                                    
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
            var d = $('#userid').val() ;
            var e = $('#master').val() ;
                if(a != '' && b != '' && c != '' && d != '' && e != ''){
                $('.abc').modal("hide");
            }
        });

    </script>
@endsection
