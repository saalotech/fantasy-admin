{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--    .btn{--}}
{{--        padding: 3px 6px;--}}
{{--    }--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--	@include('includes.admin-header')--}}
{{-- --}}
{{--        <!-- [ chat message ] end -->--}}
{{--        <div class="pcoded-main-container">--}}
{{--            <div class="pcoded-wrapper">--}}
{{--                @include('includes.admin-sidebar')--}}
@extends('layouts.master')
@section('style')
    <style type="text/css">--}}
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
                            <h4 class="m-b-10">Change Password</h4>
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
                                <a href="#!">Change Password</a>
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
                                        <h5>Change Password</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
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
                                            <p id="error" class="alert alert-danger" style="display: none;"></p>
                                            <p id="success" class="alert alert-success" style="display: none;"></p>
                                            <form enctype="multipart/form-data" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('ChangepasswordController@changepassword_action')?>" method="post">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Email<span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="email" id="email" class="form-control" type="email" placeholder="Enter your valid email" >
                                                </div>
                                                <div style="display: none;" id="fomm">
                                                    <div class="form-group">
                                                        <label class="control-label" for="first-name">Old Password<span class="required">*</span>
                                                        </label>
                                                        <input type="password" class="form-control"placeholder="Enter Your old password" name="opassword" id="opassword">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" for="first-name">New Password<span class="required">*</span>
                                                        </label>
                                                        <input type="password" class="form-control"placeholder="Enter Your New password" name="npassword" id="npassword">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" for="first-name">Confirm Paaword<span class="required">*</span>
                                                        </label>
                                                        <input type="password" class="form-control"placeholder="Enter Your Confirm Password" name="cpassword" id="cpassword">
                                                    </div>
                                                </div>
                                                <div class="form-group" id="first">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="button" onclick="changepassword()" class="btn btn-success">Submit</button>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: none;" id="second">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="button" onclick="recoverypassword()" class="btn btn-success">Submit</button>
                                                    </div>
                                                </div>

                                            </form>
                                            <div id="myModal" class="modal fade" role="dialog">
                                                <div class="modal-dialog">

                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">OTP Confirmation</h4>

                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="alert alert-danger" id="err" style="display: none;"></p>
                                                            <input class="form-control" placeholder="Enter OTP" type="text" name="otp" id="otp">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" onclick="confirmotp();" class="btn btn-default">Submit</button>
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
    </div>
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
    <script type="text/javascript">
        $(document).on("ajaxComplete", function(){
            $('.alert').delay(5000).fadeOut();
        });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function changepassword(){
            var email = $('#email').val();
            if(email!=""){
                $.ajax({
                    type:'POST',
                    url:'<?php echo asset('/change_password_action') ?>',
                    data:'_token = <?php echo csrf_token() ?>&email='+email,
                    success:function(data){
                        if(data==1){
                            alert('OTP for changepassword is send to your email');
                            $('#myModal').modal('show');
                        }
                        if(data==2){
                            $('#error').show();
                            $('#error').html('Not your email address.');
                        }
                    }
                });
            }else{
                alert('Please fill email field');
            }
        }
    </script>
    <script>
        function confirmotp(){
            var otp = $('#otp').val();
            if(email!=""){
                $.ajax({
                    type:'POST',
                    url:'<?php echo asset('/recovery_password') ?>',
                    data:'_token = <?php echo csrf_token() ?>&otp='+otp,
                    success:function(data){
                        if(data==1){
                            $('#email').attr('readonly','=','true');
                            $('#fomm').show();
                            $('#first').hide();
                            $('#second').show();
                            $('#myModal').modal('hide');
                            $('#err').hide();
                        }
                        if(data==2){
                            $('#err').show();
                            $('#err').html('OTP Not Match.');
                        }
                    }
                });
            }else{
                alert('Please fill email field');
            }
        }
    </script>
    <script>
        function recoverypassword(){
            var email = $('#email').val();
            var opassword = $('#opassword').val();
            var npassword = $('#npassword').val();
            var cpassword = $('#cpassword').val();
            if(npassword.length < 6 || cpassword.length < 6){
                $('#error').show();
                $('#error').html('New Password or confirm password enter more than 6');
                return false;
            }
            if(email!="" || opassword!="" || npassword !="" || cpassword !="" ){
                $.ajax({
                    type:'POST',
                    url:'<?php echo asset('/recovery_password_act') ?>',
                    data:'_token=<?php echo csrf_token() ?>&email='+email+'&opassword='+opassword+'&npassword='+npassword+'&cpassword='+cpassword,
                    success:function(data){
                        if(data==1){
                            $('#error').show();
                            $('#error').html('Old Password is incorrect.');
                        }
                        if(data==2){
                            $('#error').show();
                            $('#error').html('New Password or Confirm Password not match.');
                        }
                        if(data==3){
                            $('#success').show();
                            $('#error').hide();
                            $('#success').html('Password change successfully.');
                            var opassword = $('#opassword').val('');
                            var npassword = $('#npassword').val('');
                            var cpassword = $('#cpassword').val('');
                        }
                    }
                });
            }else{
                alert('Please fill email field');
            }
        }
    </script>
    <script type="text/javascript">
        $(".alert").delay(3000).fadeOut();
    </script>
@endsection
