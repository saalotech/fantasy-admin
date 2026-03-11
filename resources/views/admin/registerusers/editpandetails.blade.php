{{--@include('includes.mainheader')--}}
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
                            <h4 class="m-b-10">Edit Pan card details</h4>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="javascript::void(0)">
                                    <i class="feather icon-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="#!">Edit Pan card details</a>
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
                                            <a class="pull-right btn btn-primary" href="{{route('verifypan')}}"><i class="fa fa-eye"></i> View all Pan card requests</a>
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
                                    <div class="card-block">
                                        <div class="dt-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="firstform" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="{{route('updatepantatus')}}" method="post" enctype="multipart/form-data">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name"> Name on PAN Cad<span class="required">*</span>
                                                    </label>

                                                    <input id="pancardname" required="" type="text"  value="<?php echo $editpandetails->pan_name;?>" placeholder="enter PAN Card name here" name="pan_name" class="form-control" style="text-transform:uppercase;">

                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name"> PAN Card number<span class="required">*</span>
                                                    </label>
                                                    <input id="pancardnumber" required="" type="text"  value="<?php echo $editpandetails->pan_number;?>" placeholder="enter PAN Card number here" name="pan_number" 	class="form-control" style="text-transform:uppercase;">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name"> PAN Card DOB<span class="required">*</span>
                                                    </label>
                                                    <input id="pancarddob" required="" type="text"  value="<?php echo $editpandetails->pan_dob;?>" placeholder="enter date of birth here" name="pan_dob" 	class="form-control datepicker">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name"> Uploaded Image
                                                    </label>
                                                    <?php
                                                    $storage = Storage::disk('s3');
                                                    ?>
                                                    <a href="<?php echo $storage->url($editpandetails->image); ?>" target="_blank"><?php
                                                        $ext = pathinfo($editpandetails->image, PATHINFO_EXTENSION);
                                                        if($ext=='pdf'){
                                                        ?>
                                                        <i class="fa fa-file-pdf-o" style="color:red;font-size:30px;"></i>
                                                        <?php
                                                        }else{
                                                            $storage = Storage::disk('s3');
                                                        ?>
                                                        <img src="<?php echo $storage->url($editpandetails->image);?>" style="max-width:100px;">
                                                        <?php
                                                        }
                                                        ?></a>
                                                    <input type="file" name="image" id ="panimage" class="form-control" style="margin-top:20px;">
                                                    <span id="panerror" style="color:red;font-size:15px;display:none">Image Size should not be greater than 2MB</span>
                                                    <input type="hidden" name="oldimage" value="<?php echo $editpandetails->image?>">
                                                </div>
                                                <input name="id" type="hidden" value="<?php echo $editpandetails->id?>">
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name" style="text-align:right;"> Approval status<span class="required">*</span>
                                                    </label>
                                                    <select class="form-control" id="panstatus" required="" name="status">
                                                        <option value=""> Select status </option>
                                                        <option value="1" <?php if($editpandetails->status==1){ echo 'selected'; }?>> Approved </option>
                                                        <option value="2" <?php if($editpandetails->status==2){ echo 'selected'; }?>> Reject </option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name"> Description <span class="required">*</span>
                                                    </label>
                                                    <textarea type="text" rows="3" class="form-control" required="" name="comment" placeholder="Comment" id="commentpan"><?php echo  $editpandetails->comment;?></textarea>
                                                </div>
                                            
                                            <div class="ln_solid"></div>
                                            <div class="form-group">
                                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                    <button type="button" id="onclickbtn" class="btn btn-success" onclick="pandetailsupdate()"><i class="fa fa-pencil-square-o" aria-hidden="true"></i>Update PAN Card Details</button>
                                                </div>
                                            </div>
                                        </form>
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
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
    <script>
        function pandetailsupdate(){
            var pancardname = $("#pancardname").val();
            var pancardnumber = $("#pancardnumber").val();
            var pancarddob = $("#pancarddob").val();
            if(pancardname!="" && pancardnumber!="" && pancarddob!=""){
                var getstatus = $("#panstatus").val();
                if(getstatus!=""){
                    if(getstatus==2){
                        var getcomment = $("#commentpan").val();
                        if(getcomment==""){
                            alert('Please Enter comment first.');
                            return false;
                        }
                    }
                    document.getElementById("firstform").submit();
                    //document.getElementById("formId").submit();
                }else{
                    alert('Please select approval status.');
                            return false;   
                }
            }
            else{
                alert('Please fill out all the fields');
            }
        }
        $(document).ready(function() {       
                $('#panimage').bind('change', function() {
                    $('#panerror').hide();
                    var a=(this.files[0].size);
                    if(a > 2000000) {
                        $('#panerror').show();
                    };
                });
            });
    </script>
@endsection
