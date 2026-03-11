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
{{-- --}}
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
                            <h4 class="m-b-10">Pan verify</h4>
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
                                <a href="#!">Pan verify</a>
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
                                            <form id="formId" class="form-horizontal form-label-left" action="{{route('updatepantatus')}}" method="post">
                                                {{csrf_field()}}
                                                <input name="status" type="hidden" value="" id="panstatus">
                                                <input name="id" type="hidden" value="<?php echo $pancarddetails->id?>" id="panstatus">
                                                <table class="table table-bordered">
                                                    <thead>
                                                    <tr>
                                                        <th colspan="3">PAN Card Approval Request</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>User ID</td>
                                                        <td><?php echo $pancarddetails->userid?></td>
                                                        <td>
                                                            <a href="{{ route('editpandetails',['id'=>$pancarddetails->id])}}" class="btn btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit Pan Detail</a>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Email</td>
                                                        <td><?php echo $pancarddetails->email;?></td>
                                                        <td></td>
                                                    </tr>

                                                    <tr>
                                                        <td>Name</td>
                                                        <td style="text-transform:uppercase;"><?php echo $pancarddetails->pan_name?></td>
                                                        <td><input type="hidden" id="custId" name="pan_name" value="<?php echo $pancarddetails->pan_name?>"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>DoB</td>
                                                        <td><?php echo $pancarddetails->pan_dob?></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>PAN No.</td>
                                                        <td><?php echo $pancarddetails->pan_number?></td>
                                                        <td><input type="hidden" id="custId" name="pan_number" value="<?php echo $pancarddetails->pan_number?>"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Request Date</td>
                                                        <td><?php echo $pancarddetails->created; ?></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Image</td>
                                                        <td>
                                                            <?php
                                                            $ext = pathinfo($pancarddetails->image, PATHINFO_EXTENSION);
                                                            if($ext=='pdf'){
                                                            ?>
                                                            <i class="fa fa-file-pdf-o" style="color:red;font-size:30px;"></i>
                                                            <?php
                                                            }else{
                                                            $storage = Storage::disk('s3');
                                                            ?>
                                                            <a href="<?php echo $storage->url($pancarddetails->image);?>" target="_blank" class="btn btn-info"><img src="<?php echo $storage->url($pancarddetails->image);?>" style="max-width:100px;"></a>
                                                            <?php
                                                            }
                                                            ?>

                                                        </td>
                                                        <td><a href="<?php echo $storage->url($pancarddetails->image);?>" target="_blank" class="btn btn-info"> View Image </a></td>
                                                        <td></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                                <textarea type="text" rows="3" class="form-control" required="" name="comment" placeholder="Comment" id="commentpan" style="width:100%;float:left;margin-right:15px;"><?php echo $pancarddetails->comment; ?></textarea>
                                                <div style="float : right; padding:10px;">
                                                    <?php if($pancarddetails->status==1){
                                                    ?>
                                                    <a  style="color:green"> Request Aproved</a>
                                                    <?php } else{
                                                    ?>
                                                    <a  onclick="clickpan('1');" class="btn btn-info" style="curor:pointer"> Approve Request </a>
                                                    <?php
                                                    }?>
                                                </div>
                                                <div style="float : right; padding:10px;">
                                                    <?php if($pancarddetails->status==2){
                                                    ?>
                                                    <td><a style="color:red;"> Request Rejected </a></td>
                                                    <?php
                                                    }else{
                                                    ?>
                                                    <td><a  onclick="clickpan('2');" class="btn btn-danger" style="curor:pointer"> Reject Request </a></td>
                                                    <?php } ?>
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
        function clickpan(value){
            if(value==2){
                var getcomment = $("#commentpan").val();
                if(getcomment==""){
                    alert('Please Enter comment first.');
                    return false;
                }
            }
            $("#panstatus").val(value);
            $("#formId").submit();
        }
    </script>
@endsection
