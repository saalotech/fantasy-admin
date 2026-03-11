{{--@include('includes.mainheader')--}}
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
                            <h4 class="m-b-10">Add offer</h4>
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
                                <a href="#!">Add offer</a>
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
                                            <a class="pull-right btn btn-primary" href='{{route("getOffers")}}'> View all offers</a>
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
                                        <h5>Add offer</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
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
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action='{{route("addoffers")}}' method="post" enctype="multipart/form-data">
                                                {{csrf_field()}}


                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">CODE<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  value="" placeholder="Enter offer code here" name="code" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Amount Type<span class="required">*</span>
                                                    </label>
                                                    <input type="radio" checked name="amount_type" value="fixed" selected>Fixed
                                                    <input type="radio" name="amount_type" value="greater">Greater than
                                                </div>
                                                <div id="apppendd">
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
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-md-12" style="padding:0px;" >
                                                        <button class="btn btn-info pull-right" type="button" id="add_more" onclick="add_mmmore();">Add More</button>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Bonus type<span class="required">*</span>
                                                    </label>
                                                    <input type="radio" checked name="btype" value="one" selected> One time
                                                    <input type="radio" name="btype" value="all"> Every time
                                                    <input type="radio" name="btype" value="limited" onclick=""> Limited time
                                                </div>
                                                <div class="form-group" id="pert" style="display: none;">
                                                    <label class="control-label" for="first-name">Limited Time<span class="required">*</span>
                                                    </label>
                                                    <input type="number" disabled="" id="ch1" class="form-control"  min="0" placeholder="Enter limited time"  name="limited" required="" value="" autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Bonus Amount Type<span class="required">*</span>
                                                    </label>
                                                    <input type="radio" checked name="bonus_type" value="per" selected> %
                                                    <input type="radio" name="bonus_type" value="rs"> Rs
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Start date<span class="required">*</span>
                                                    </label>
                                                    <input type="text" name="start_date" autocomplete="off" class="form-control datepicker" placeholder="Enter start date here">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Expire date<span class="required">*</span>
                                                    </label>
                                                    <input type="text" name="expire_date" autocomplete="off" class="form-control datepicker" placeholder="Enter expire date here">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Description<span class="required">*</span>
                                                    </label>
                                                    <input id="first-name" required="" type="text"  placeholder="Description" name="description" class="form-control">
                                                </div>
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class="col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Add offer</button>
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
    </script>
@endsection
