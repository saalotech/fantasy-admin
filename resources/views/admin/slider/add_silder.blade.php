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
                            <h4 class="m-b-10">Add New Slider</h4>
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
                                <a href="#!">Add New Slider</a>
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
                                            <a class="pull-right btn btn-primary" href='{{route("view-slide")}}' > View all Slider </a>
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
                                        <h5>Add New Slider</h5>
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
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form enctype="multipart/form-data" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="{{route('add-slider')}}" method="post">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Select Type
                                                    </label>
                                                    <input type="radio" name="type" value="web" checked=""> For website
                                                    <input type="radio" name="type" value="app"> For application
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Type</label>
                                                    <select  name="type_app" class="form-control">
                                                        <option value=''>Select Page</option>
                                                        <option value='AddBalance'>AddBalance</option>
                                                        <option value='Profile'>Profile</option>
                                                        <option value='InviteFriend'>InviteFriend</option>
                                                        <option value='Telegram'>Telegram</option>
                                                        <option value='Other'>Other</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Slider Url
                                                    </label>
                                                    <input  name="url" class="form-control" type="url" placeholder="Please enter url">
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="first-name">Image
                                                    </label>
                                                    <input required name="image" class="form-control" type="file">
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
