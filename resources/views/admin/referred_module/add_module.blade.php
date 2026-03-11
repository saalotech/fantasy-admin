{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--    .btn{--}}
{{--        padding: 3px 6px;--}}
{{--    }--}}
{{--    .help-block{--}}
{{--        color:red;--}}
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
    <style type="text/css">
        .btn{
            padding: 3px 6px;
        }
        .help-block{
            color:red;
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
                            <h4 class="m-b-10">Add New Rewards</h4>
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
                                <a href="#!">Add New Rewards</a>
                            </li>
                        </ul>
                    </div>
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
                                            <a class="pull-right btn btn-primary" href='{{route("all_modules")}}' > View all Rewards</a>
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
                                        <h5>Add New Rewards</h5>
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
                                            <form enctype="multipart/form-data" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action='{{route("add_details")}}' method="post">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label " for="first-name">No. Of Referrals <span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="no_of_referral" class="form-control {{ $errors->has('no_of_referral') ? ' has-error' : '' }}" type="text">
                                                    @if ($errors->has('no_of_referral'))
                                                        <span class="help-block">
                                                                     <strong>{{ $errors->first('no_of_referral') }}</strong>
                                                                 </span>
                                                    @endif
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Type<span class="required">*</span>
                                                    </label>
                                                    <select required name="type" class="form-control" id="typeval" onchange="tyypeval()">
                                                        <option value="limited">Limited</option>
                                                        <option value="lifetime">Lifetime</option>
                                                    </select>
                                                </div>
                                                <div class="form-group" id="gghgfh">
                                                    <label class="control-label" for="first-name">Time Duration(days)<span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="time" class="form-control " type="number" min="1">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Referral Price<span class="required">*</span>
                                                    </label>
                                                    <input required="required" name="price" class="form-control {{ $errors->has('price') ? ' has-error' : '' }}" type="text">
                                                    @if ($errors->has('price'))
                                                        <span class="help-block">
                                                                  <strong>{{ $errors->first('price') }}</strong>
                                                                 </span>
                                                    @endif
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success">Submit</button>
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
        function tyypeval(){
            var sele = $('#typeval').val();
            alert(sele);
            if(sele == 'limited'){
                $('#gghgfh').show();
            }else{
                $('#gghgfh').hide();
            }
        }
    </script>
    <script type="text/javascript">
        $.datetimepicker.setLocale('en');
        $('.datetimepickerget').datetimepicker({
            lang:'en',
            formatDate:'d.m.Y',
            step:5,
            startDate:  new Date(),
            minDate:    new Date(),
        });
    </script>
@endsection
