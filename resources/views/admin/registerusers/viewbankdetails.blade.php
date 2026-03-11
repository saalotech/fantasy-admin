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
                            <h4 class="m-b-10">Bank Verify</h4>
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
                                <a href="#!">Bank Verify</a>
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
                                            <form id="formId" class="form-horizontal form-label-left" action="{{route('updatebanktatus')}}" method="post">
                                                {{csrf_field()}}
                                                <input name="status" type="hidden" value="" id="panstatus">
                                                <input name="id" type="hidden" value="<?php echo $pancarddetails->id?>" id="panstatus">
                                                <table class="table table-bordered">
                                                    <thead>
                                                    <tr>
                                                        <th colspan="4">Bank approval Page</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td></td>
                                                        <td>User ID</td>
                                                        <td><?php echo $pancarddetails->userid?></td>
                                                        <td><a class="btn btn-info" href="{{route('editbankdetails',['id'=>$pancarddetails->id])}}" style="curor:pointer"><i class="fa fa-edit"></i> Edit Bank details</a></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>username</td>
                                                        <td style="text-transform:uppercase;"><?php echo $pancarddetails->username;?></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>Account Holder Name</td>
                                                        <td style="text-transform:uppercase;"><?php echo $pancarddetails->accountholder;?></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>Email</td>
                                                        <td><?php echo $pancarddetails->email;?></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Account No.</td>
                                                        <td><?php echo $pancarddetails->accno?></td>
                                                        <td><input type="hidden" id="accno" name="accno" value="<?php echo $pancarddetails->accno?>"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>IFSC Code</td>
                                                        <td style="text-transform:uppercase;"><?php echo $pancarddetails->ifsc?></td>
                                                        <td><input type="hidden" id="ifsc" name="ifsc" value="<?php echo $pancarddetails->ifsc?>"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bank Name</td>
                                                        <td style="text-transform:uppercase;"><?php echo $pancarddetails->bankname?></td>
                                                        <td><input type="hidden" id="bankname" name="bankname" value="<?php echo $pancarddetails->bankname?>"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bank Branch</td>
                                                        <td style="text-transform:uppercase;"><?php echo $pancarddetails->bankbranch?></td>
                                                        <td><input type="hidden" id="bankbranch" name="bankbranch" value="<?php echo $pancarddetails->bankbranch?>"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>State</td>
                                                        <td style="text-transfor:uppercase;"><?php echo $pancarddetails->state?></td>
                                                        <td><input type="hidden" id="state" name="state" value="<?php echo $pancarddetails->state?>"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Request Date</td>
                                                        <td style="text-transfor:uppercase;"><?php echo $pancarddetails->created; ?></td>
                                                        <td></td>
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
                                                            ?>   
                                                            <img src="https://sports-inning-bucket.s3.ap-south-1.amazonaws.com/<?php echo $pancarddetails->image;?>" style="max-width:100px;">
                                                            <?php
                                                            }
                                                            ?>

                                                        </td>
                                                        <td><a href="https://sports-inning-bucket.s3.ap-south-1.amazonaws.com/<?php echo $pancarddetails->image;?>" target="_blank" class="btn btn-info"> View Image </a></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="commentbox" colspan="3" rowspan="3">
                                                            <textarea type="text" rows="3" class="form-control" required="" name="comment" placeholder="Comment" id="commentpan" style="width:100%;float:left;margin-right:15px;"><?php echo $pancarddetails->comment;?></textarea>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            if($pancarddetails->status==1){
                                                            ?>
                                                            <a  style="color:green"> Request Aproved</a>
                                                            <?php } else{
                                                            if($pancarddetails->pan_verify!=1){
                                                            ?>
                                                            <button type="button"  onclick="clickpan('3');" class="btn btn-info" style="curor:pointer"> Request Aproved</button>
                                                            <?php
                                                            }else{ ?>
                                                            <a  onclick="clickpan('1');" class="btn btn-info" style="curor:pointer"> Request Aproved</a>
                                                            <?php }
                                                            }?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <?php
                                                        if($pancarddetails->status==2){
                                                        ?>
                                                        <td><a style="color:red;"> Request Rejected </a></td>
                                                        <?php
                                                        }
                                                        else{
                                                        ?>
                                                        <td><a  onclick="clickpan('2');" class="btn btn-danger" style="curor:pointer"> Reject Request </a></td>
                                                        <?php } ?>
                                                    </tr>

                                                    </tbody>
                                                </table>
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
            if(value==3){
                alert('Please verify pan request of this user first.');
                return false;
            }
            $("#panstatus").val(value);
            $("#formId").submit();
        }
    </script>
@endsection
