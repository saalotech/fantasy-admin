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
                            <h4 class="m-b-10">Bank Details</h4>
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
                                <a href="#!">Bank Details</a>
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
                                        <br>
                                        <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                        <?php echo App\Helpers\Helpers::flashMessage();?>
                                        <form id="firstform" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="{{route('updatebanktatus')}}" method="post" enctype="multipart/form-data">
                                            {{csrf_field()}}
                                            <div class="form-group">
                                                <label class="control-label" for="first-name"> Account holder name<span class="required">*</span>
                                                </label>
                                                <input required="" id="accountholder" type="text"  value="<?php echo $editpandetails->accountholder; ?>" placeholder="Enter Account Holder Name Here" name="accountholder" class="form-control" style="text-transform:uppercase;">

                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="first-name"> Account number<span class="required">*</span>
                                                </label>
                                                <input required="" id="accno" type="text"  value="<?php echo $editpandetails->accno;?>" placeholder="Enter Account Number Here" name="accno" class="form-control" style="text-transform:uppercase;">

                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="first-name"> IFSC Code<span class="required">*</span>
                                                </label>
                                                <input id="ifsc" required="" type="text"  value="<?php echo $editpandetails->ifsc;?>" placeholder="Enter IFSC Code Here" name="ifsc" 	class="form-control" style="text-transform:uppercase;">

                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="first-name"> Bank Name<span class="required">*</span>
                                                </label>
                                                <input id="bankname" required="" type="text"  value="<?php echo $editpandetails->bankname;?>" placeholder="Enter Bank Name Here" name="bankname" 	class="form-control" style="text-transform:uppercase;">
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="first-name"> Bank Branch<span class="required">*</span>
                                                </label>
                                                <input id="bankbranch" required="" type="text"  value="<?php echo $editpandetails->bankbranch;?>" placeholder="Enter Bank Branch Here" name="bankbranch" 	class="form-control" style="text-transform:uppercase;">

                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="first-name"> State<span class="required">*</span>
                                                </label>
                                                <select class="form-control" name="state" id="state" placeholder="-- Select Status --">
                                                    <option value="">Select State</option>
                                                    <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                                    <option value="Bihar">Bihar</option>
                                                    <option value="Chandigarh">Chandigarh</option>
                                                    <option value="Chhattisgarh">Chhattisgarh</option>
                                                    <option value="Dadra and Nagar Haveli">Dadra and Nagar Haveli</option>
                                                    <option value="Daman and Diu">Daman and Diu</option>
                                                    <option value="Delhi">Delhi</option>
                                                    <option value="Goa">Goa</option>
                                                    <option value="Gujarat">Gujarat</option>
                                                    <option value="Haryana">Haryana</option>
                                                    <option value="Himachal Pradesh">Himachal Pradesh</option>
                                                    <option value="Jammu & Kashmir">Jammu & Kashmir</option>
                                                    <option value="Jharkhand">Jharkhand</option>
                                                    <option value="Karnataka">Karnataka</option>
                                                    <option value="Kerala">Kerala</option>
                                                    <option value="Lakshadweep">Lakshadweep</option>
                                                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                                                    <option value="Maharashtra">Maharashtra</option>
                                                    <option value="Manipur">Manipur</option>
                                                    <option value="Meghalaya">Meghalaya</option>
                                                    <option value="Mizoram">Mizoram</option>
                                                    <option value="Nagaland">Nagaland</option>
                                                    <option value="Orissa">Orissa</option>
                                                    <option value="Pondicherry">Pondicherry</option>
                                                    <option value="Punjab">Punjab</option>
                                                    <option value="Rajasthan">Rajasthan</option>
                                                    <option value="Sikkim">Sikkim</option>
                                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                                    <option value="Telangana">Telangana</option>
                                                    <option value="Tripura">Tripura</option>
                                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                                    <option value="Uttaranchal">Uttaranchal</option>
                                                    <option value="West Bengal">West Bengal</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="first-name"> Uploaded Image
                                                </label>
                                                <?php $storage = Storage::disk('s3');?>
                                                <a href="<?php echo $storage->url($editpandetails->image);?>" target="_blank"><?php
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
                                                <input type="file" class="form-control" id = "bankimage" name="image" style="margin-top:20px;">
                                                <span id="bankerror" style="color:red;font-size:15px;display:none">Image Size should not be greater than 2MB</span>
                                                <input type="hidden" name="oldimage" value="<?php echo $editpandetails->image?>">
                                            </div>
                                            <input name="id" type="hidden" value="<?php echo $editpandetails->id?>">
                                            <div class="form-group" style="width:100%;float:left;">
                                                <label class="control-label" for="first-name" style="text-align:right;"> Approval status<span class="required">*</span>
                                                </label>
                                                <select class="form-control" id="panstatus" required="" name="status">
                                                    <option value=""> Select status </option>
                                                    <option value="1" <?php if($editpandetails->status==1){ echo 'selected'; }?>> Approved </option>
                                                    <option value="2" <?php if($editpandetails->status==2){ echo 'selected'; }?>> Reject </option>
                                                </select>
                                            </div>
                                            <div class="form-group" style="width:100%;">
                                                <label class="control-label" for="first-name"> Description <span class="required">*</span>
                                                </label>
                                                <textarea type="text" rows="3" class="form-control" required="" name="comment" placeholder="Comment" id="commentpan"><?php echo  $editpandetails->comment;?></textarea>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-6 col-sm-6 col-xs-12 ">
                                                    <button type="button" id="onclickbtn" class="btn btn-success" onclick="pandetailsupdate()">Update  Details</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endsection
                    @section('javascript')
                        <script>
                            var element = document.getElementById('state');
                            element.value = '<?php echo $editpandetails->state;?>';
                        </script>
                        <script>
                            function pandetailsupdate(){
                                var accno = $("#accno").val();
                                var ifsc = $("#ifsc").val();
                                var bankbranch = $("#bankbranch").val();
                                var bankname = $("#bankname").val();
                                var state = $("#state").val();
                                if(accno!="" && ifsc!="" && bankbranch!="" && bankname!="" && state!=""){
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
                $('#bankimage').bind('change', function() {
                    $('#bankerror').hide();
                    var a=(this.files[0].size);
                    if(a > 2000000) {
                        $('#bankerror').show();
                    };
                });
            });
                        </script>
@endsection
{{--@include('includes.admin-footer')--}}
