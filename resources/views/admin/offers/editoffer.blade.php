{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--  .btn{--}}
{{--    padding: 3px 6px;--}}
{{--  }--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--  @include('includes.admin-header')--}}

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
                            <h4 class="m-b-10">Edit offer</h4>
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
                                <a href="#!">Edit offer</a>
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
                                            <a class="pull-right btn btn-primary" href="<?php echo action('OffersController@getOffers')?>"> View all offers</a>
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
                                        <h5>Edit offer</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('OffersController@editoffer',base64_encode(serialize($ofers->id)))?>" method="post" enctype="multipart/form-data">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">CODE<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  value="<?php echo $ofers->code; ?>" placeholder="Enter offer code here" name="code" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Amount Type<span class="required">*</span>
                                                    </label>
                                                    <input type="radio" <?php if($ofers->amount_type == 'fixed'){ echo 'checked'; } ?> name="amount_type" value="fixed" selected>Fixed
                                                    <input type="radio" <?php if($ofers->amount_type == 'greater'){ echo 'checked'; } ?> name="amount_type" value="greater">Greater than
                                                </div>
                                                <div id="apppendd">
                                                    <?php $countdaata = explode(',',$ofers->minamount); $countdaata1 = explode(',',$ofers->bonus); $ggg = 0; $gg = 1;
                                                    if($countdaata != ''){ foreach($countdaata as $val){ ?>
                                                    <div id="fghj<?php echo $gg; ?>">
                                                        <div class="col-md-12" style="padding:0px;" >
                                                            <div class="row">
                                                                <div class="form-group col-md-6">
                                                                    <label class="control-label" for="first-name">Amount<span class="required">*</span>
                                                                    </label>
                                                                    <input id="first-name" required="" value="<?php echo $val; ?>" type="number"  placeholder="Enter amount here" name="minamount[]" class="form-control">
                                                                </div>
                                                                <div class="form-group col-md-5">
                                                                    <label class="control-label" for="first-name">Bonus Amount<span class="required">*</span>
                                                                    </label>
                                                                    <input id="first-name" required="" type="number"  value="<?php echo $countdaata1[$ggg]; ?>"  placeholder="Enter bonus amount here" name="bonus[]" class="form-control">
                                                                </div>
                                                                <div class="col-md-1" style="justify-content: center;align-items: center;display: inline-flex;">
                                                                    <a href"javascript::void()" class="pull-right btn btn-danger" onclick="deuuuuuldiv(<?php echo $gg; ?>);"><i class="fa fa-trash" style="color:white;"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php $ggg++;$gg++; }}else{ ?>
                                                    <div class="col-md-12" style="padding:0px;" >
                                                        <div class="row">
                                                            <div class="form-group col-md-6">
                                                                <label class="control-label" for="first-name">Amount<span class="required">*</span>
                                                                </label>
                                                                <input id="first-name" required="" type="number"  placeholder="Enter amount here" name="minamount[]" class="form-control">
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="control-label" for="first-name">Bonus Amount<span class="required">*</span>
                                                                </label>
                                                                <input id="first-name" required="" type="number"  placeholder="Enter bonus amount here" name="bonus[]" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-md-12" style="padding:0px;" >
                                                        <button class="btn btn-info pull-right" type="button" id="add_more" onclick="add_mmmore();">Add More</button>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Bonus type<span class="required">*</span>
                                                    </label>
                                                    <input type="radio" <?php if($ofers->btype == 'one'){ echo 'checked'; } ?> name="btype" value="one" selected> One time
                                                    <input type="radio" <?php if($ofers->btype == 'all'){ echo 'checked'; } ?> name="btype" value="all"> Every time
                                                    <input type="radio" <?php if($ofers->btype == 'limited'){ echo 'checked'; } ?> name="btype" value="limited" onclick=""> Limited time
                                                </div>
                                                <div class="form-group" id="pert" style="display: none;">
                                                    <label class="control-label" for="first-name">Limited Time<span class="required">*</span>
                                                    </label>
                                                    <input type="number" disabled="" id="ch1" class="form-control"  min="0" placeholder="Enter limited time"  name="limited" required="" value="<?php echo $ofers->limited; ?>" autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Bonus Amount Type<span class="required">*</span>
                                                    </label>
                                                    <input type="radio" <?php if($ofers->bonus_type == 'per'){ echo 'checked'; } ?>  name="bonus_type" value="per" selected> %
                                                    <input type="radio" <?php if($ofers->bonus_type == 'rs'){ echo 'checked'; } ?>  name="bonus_type" value="rs"> Rs
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Start date<span class="required">*</span>
                                                    </label>
                                                    <input type="text" name="start_date" value="<?php echo $ofers->start_date; ?>" autocomplete="off" class="form-control datepicker" placeholder="Enter start date here">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Expire date<span class="required">*</span>
                                                    </label>
                                                    <input type="text" name="expire_date" value="<?php echo $ofers->expire_date; ?>" autocomplete="off" class="form-control datepicker" placeholder="Enter expire date here">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Description<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text" value="<?php echo $ofers->description; ?>"  placeholder="Description" name="description" class="form-control">
                                                </div>
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Edit offer</button>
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
        if ($('input[name=btype]:checked').val() == "limited") {
            $('#pert').show();
            $("#ch1").prop('disabled', false);
            document.getElementById("ch1").style.display = "block";
        }
        $("input[name=btype]").change(function () {
            if ($('input[name=btype]:checked').val() == "one") {
                $('#pert').hide();
                $("#ch1").prop('disabled', true);
            }
            if ($('input[name=btype]:checked').val() == "all") {
                $('#pert').hide();
                $("#ch1").prop('disabled', true);
            }
            if ($('input[name=btype]:checked').val() == "limited") {
                $('#pert').show();
                $('#max_user').hide();
                $("#ch1").prop('disabled', false);
            }
        });
    </script>
    <script>
        var i = 2;
        function add_mmmore(){
            $('#apppendd').append('<div id="rreediv'+i+'"><div class="col-md-12" style="padding:0px;" ><div class="row"><div class="form-group col-md-6"><label class-="control-label" for="first-name">Amount<span class="required">*</span></label><input id="first-name" required="" type="number"  placeholder="Enter amount here" name="minamount[]" class="form-control"></div><div class="form-group col-md-5"><label class="control-label" for="first-name">Bonus Amount<span class="required">*</span></label><input id="first-name" required="" type="number"  placeholder="Enter bonus amount here" name="bonus[]" class="form-control"></div><div class="col-md-1" style="justify-content: center;align-items: center;display: inline-flex;"><a href"javascript::void()" class="pull-right btn btn-danger" onclick="deldiv('+i+');"><i class="fa fa-trash" style="color:white;"></i></a></div></div></div></div>');
            i++;
        }
        function deldiv(id){
            $('#rreediv'+id).remove();
        }
        function deuuuuuldiv(id){
            $('#fghj'+id).remove();
        }
    </script>
@endsection
