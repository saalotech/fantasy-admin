{{--@include('includes.mainheader')--}}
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
                            <h4 class="m-b-10">Add Banner Notification</h4>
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
                                <a href="#!">Add Banner Notification</a>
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
                                        <h5>Banner Notification</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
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
                                                @if ($errors->any())
                                                    <div class="alert alert-danger">
                                                        <ul style="list-style:none;">
                                                            @foreach ($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                                <?php if(!empty($dataa1)){
                                                    $where_to_shows = $dataa1->where_to_show;
                                                    $typews = $dataa1->type;
                                                    $tstart_date = $dataa1->start_date;
                                                    $tmyurl = $dataa1->url;
                                                    $tmyend_date = $dataa1->end_date;
                                                    $timage = $dataa1->image;
                                                }else{
                                                    $where_to_shows = '';
                                                    $typews = '';
                                                    $timage = '';
                                                    $tmyurl = '';
                                                    $tstart_date = '';
                                                    $tmyend_date = '';
                                                }
                                                ?>
                                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action='{{route("bannernotifications")}}' method="post" enctype="multipart/form-data">
                                                    {{csrf_field()}}

                                                    <div class="form-group">
                                                        <label class="control-label">Where to show</label>
                                                        <select name="where_to_show" class="form-control" required>
                                                            <option <?php if($where_to_shows == 'home'){ echo 'selected'; } ?> value='home'>Home</option>
                                                            <option <?php if($where_to_shows == 'profile'){ echo 'selected'; } ?> value='profile'>Profile</option>
                                                            <option <?php if($where_to_shows == 'match'){ echo 'selected'; } ?> value='match'>Match</option>
                                                            <option <?php if($where_to_shows == 'contest'){ echo 'selected'; } ?> value='contest'>Contest</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label">Banner Type</label>
                                                        <select name="type" class="form-control" placeholder="Enter Banner Type" required='' onchange="mytype();" id="mtype">
                                                            <option value=''>Select Type</option>
                                                            <option <?php if($typews == 'custom_url'){ echo 'selected'; } ?> value='custom_url'>Custom Url</option>
                                                            <option <?php if($typews == 'add_cash'){ echo 'selected'; } ?> value='add_cash'>Add Cash</option>
                                                            <option <?php if($typews == 'invite_friend'){ echo 'selected'; } ?> value='invite_friend'>Invite Friend</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group" id='myurl' style="display:none;">
                                                        <label class="control-label">Url</label>
                                                        <input value="<?php echo $tmyurl; ?>" type="url" name="url" class="form-control" placeholder="Enter url">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label">Start Date</label>
                                                        <input value="<?php echo $tstart_date; ?>" type="text" name="start_date" class="form-control datepicker" autocomplete="off" placeholder="Enter start date" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label">End Date</label>
                                                        <input value="<?php echo $tmyend_date; ?>" type="text" name="end_date" class="form-control datepicker" autocomplete="off" placeholder="Enter end date" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label" for="first-name">Banner Image<span class="required">*</span>
                                                        </label>
                                                        <input name="image" class="form-control" type="file">
                                                    </div>
                                                    @if(!empty($timage)){
                                                    <div class="form-group">
                                                        <img src="{{ asset('public/banner_notification/'.$timage) }}" width="100px" height="100px">
                                                    </div>
                                                    @endif
                                                    <div class="form-group">
                                                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                            <button type="submit" class="btn btn-success"><i class="fa fa-floppy-o" aria-hidden="true"></i>Submit</button>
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

        <!------- view banners ------->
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
                                        <h5>Banner Notification</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <table class="table table-striped table-bordered dataTable no-footer text-center" >
                                                <thead>
                                                <th>Sno</th>
                                                <th>Where to show</th>
                                                <th>Banner Type</th>
                                                <th>Url</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Banner Imager</th>
                                                <th>Action</th>
                                                </thead>
                                                <tbody>
                                                <?php if(!empty($dataa)){ $i=0;
                                                foreach($dataa as $val){  ?>
                                                <tr>
                                                    <td>{{ ++$i }}</td>
                                                    <td>{{$val->where_to_show}}</td>
                                                    <td>{{$val->type}}</td>
                                                    <td>{{$val->url}}</td>
                                                    <td>{{$val->start_date}}</td>
                                                    <td>{{$val->end_date}}</td>
                                                    <td><img src="<?php echo asset('public/banner_notification/'.$val->image) ?>" style='width:100px;height:100px;'></td>
                                                    <td> <a href="{{route('bannernotifications',['id'=>$val->id])}}" class="btn-info btn"><i class="fa fa-trash"></i> Edit</a>
                                                        <a href="{{route('deletebanner',['id'=>$val->id])}}" class="btn-danger btn"><i class="fa fa-trash"></i> Delete</a></td>
                                                </tr>
                                                <?php } }else{ ?>
                                                <tr>
                                                    <td colspan="8">No result available</td>
                                                </tr>
                                                <?php } ?>
                                                </tbody>
                                            </table>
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
        <!-------- end of banner view ----->
    </div>
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
    <script>
        function mytype(){
            var va = $('#mtype').val();
            if(va == 'custom_url'){
                $('#myurl').show();
            }else{
                $('#myurl').hide();
            }
        }
    </script>
@endsection
