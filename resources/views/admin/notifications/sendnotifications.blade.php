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
                            <h4 class="m-b-10">Send notifications</h4>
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
                                <a href="#!">Send notifications</a>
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
                                        <h5>Send notifications</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="pull-right">
                                            <form method='post' action ='{{route("import")}}'  enctype="multipart/form-data">
                                                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                                                <label for="uploadfile" style="cursor:pointer;margin-bottom: 0px;">
                                                    <span class="btn btn-primary btn-round pull-right">Upload excel sheet</span>
                                                </label>
                                                <input id="uploadfile" type="file"  name="file" style="display: none;" onchange="this.form.submit();" accept=".xls, .xlsx, .csv" >
                                            </form>
                                        </div>
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action='{{route("pushnotifications")}}' method="post" enctype="multipart/form-data">
                                                {{csrf_field()}}
                                                <input type="hidden" id="uservalues" name="uservalues">
                                                <div class="form-group">
                                                    <input type="radio" id='che1' name="usertype" value="all" checked onclick="divshowhide('all')"> All Users
                                                    <input type="radio" id='che2' name="usertype" value="specific" onclick="divshowhide('specific')"> Specific users
                                                </div>
                                                <div class="form-group" id="specificdiv" style="display:none;">
                                                    <input type="text" id="selectusers" class="multipleInputDynamic form-control"  name="users" placeholder="search users" />
                                                    <div id="boxx" class="saerach-box-list" style="width:100%;display:none;">
                                                        <ul id="item_list" style="color:black;display:none;width:100%;"></ul>
                                                    </div>
                                                    <div id="showusers" >
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <select name="cat_type" class="form-control" id="cattype" onchange="catttype();">
                                                        <option value="">Please select</option>
                                                        <option value="pending_withdrawal_request">Pending withdrawal request</option>
                                                        <option value="bank_account_rejected_users">Bank account rejected users</option>
                                                        <option value="pan_rejected_users">Pan rejected users</option>
                                                        <option value="pan_verified_users">Pan verified users</option>
                                                        <option value="bank_verified_users">Bank verified users</option>
                                                        <option value="inactive_users">Inactive Users: (last 15days inactive user)</option>
                                                        <option value="all_partners">All Partners</option>
                                                        <option value="all_reward_achievers">All Reward Achievers</option>
                                                        <option value="all_bonus_holders">All bonus holders (more than 10 rupees)</option>
                                                        <option value="user_id_range">User ID range</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12" style="padding:0px;display:none;" id="rangeid">
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <input required="" type="text" placeholder="Enter userid start from" autocomplete="off" name="start_date" class="form-control datepicker">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input required="" type="text" placeholder="Enter userid upto" autocomplete="off" name="end_date" class="form-control datepicker">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <input id="first-name" required="" type="text" placeholder="enter notification title here" name="title" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <textarea class="form-control" requried="" placeholder="enter message here" name="message"></textarea>
                                                </div>
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Send notification</button>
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
@section('javascript')
    <script>
        var usersarry=[];
        $("#selectusers").keyup(function(){
            var gettypevalue = $("#selectusers").val();
            if(gettypevalue!=""){
                $.ajax({
                    type:'POST',
                    url:'<?php echo Config::get('constants.PROJECT_URL');?>ajax/getusers',
                    data:'_token =<?php echo csrf_token();?>&gettypevalue='+gettypevalue+'&userspresent='+usersarry,
                    success:function(data){
                        $('#item_list').show();
                        document.getElementById('boxx').style.display="block";
                        $("#item_list").html(data);
                    }
                });
            }
        });
        function set_item(item){
            usersarry.push(item);
            $("#uservalues").val(usersarry);
            $("#selectusers").val('');
            $('#item_list').hide();
            var gettext = $('#userid'+item).html();
            $("#showusers").append('<div class="col-md-6 col-sm-6" style="margin:2px 0px;padding:7px;border:1px solid #ddd;float:left"><span style="float:left;">'+gettext+'</span><span style="float:right;color: red;" onclick="deletediv(this,'+item+')">Delete</span></div>');
            document.getElementById('boxx').style.display="none";
        }
        function deletediv(e,item){
            usersarry.splice( usersarry.indexOf(item), 1 );
            $("#uservalues").val(usersarry);
            e.parentNode.parentNode.removeChild(e.parentNode);
        }
        $(function(){
            $(document).click(function(){
                $('#box').hide(); //hide the button
                //$('#boxx').hide(); //hide the button
            });
        });
    </script>
    <script>
        function divshowhide(value){
            if(value == 'csv'){
                $('#mycsv').show();
            }else{
                if(value=='specific'){
                    $("#specificdiv").show();
                    $('#mycsv').hide();
                }else{
                    $("#specificdiv").hide();
                    $('#mycsv').hide();
                }
            }
        }
        function catttype(){
            var cat_type = $('#cattype').val();
            if(cat_type != ''){
                $("#che1").prop("checked", false);
                $("#che2").prop("checked", true);
            }
            if(cat_type == 'user_id_range'){
                $('#rangeid').show();
            }else{
                $('#rangeid').hide();
            }
        }
    </script>
@endsection
