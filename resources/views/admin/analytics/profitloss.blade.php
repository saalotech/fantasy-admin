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
                                        <h4 class="m-b-10">Profit and loss report</h4>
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
                                            <a href="#!">Profit and loss report</a>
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
                                                        <?php echo App\Helpers\Helpers::flashMessage();?>
                                                           <form action='{{route("profitloss")}}' method="get">
											 				<?php
																$matchkey="";$start_date="";$end_date="";
																if(isset($_GET['start_date'])){
																	$start_date = $_GET['start_date'];
																}
																if(isset($_GET['end_date'])){
																	$end_date = $_GET['end_date'];
																}
																if(isset($_GET['matchkey'])){
																	$matchkey = $_GET['matchkey'];
																}
																	?>
															<div class="col-md-3 col-sm-3" style="float: left;">
																<input name="start_date" value="<?php echo $start_date;?>" required="" class="form-control select2in-datepicker" placeholder="Search By Start Date" type="text" id="start_date">
															</div>
															<div class="col-md-3 col-sm-3" style="float: left;">
																<input name="end_date" value="<?php echo $end_date;?>" required="" class="form-control select2in-datepicker" placeholder="Search By End date" type="text" id="end_date">
															</div>
															<div class="col-md-3 col-sm-3" style="float: left;">
																<input name="matchkey" value="<?php echo $matchkey;?>" class="form-control" placeholder="Search By Match key" type="text" id="matchkey">
															</div>
															<div class="col-md-3 col-sm-3" style="float: left;">
																<input class="btn btn-info" value="Get Profit & Loss Report" type="submit">
															</div></form>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- delete from gst --}}
                                                <div class="card">
                                                    <div class="card-block">
                                                        <div class="dt-responsive">
                                                            <form action='{{route("rmvfrmprftlos")}}' method="post">
                                                                @csrf
                                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                                    <input name="matchkey" placeholder="Matchkey" type="text" class="form-control">
                                                                </div>
                                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                                    <input class="btn btn-info" value="Delete" type="submit">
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
                                                        <h5>Profit and loss report</h5>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info" id="example">
										                      <thead>
										                        <tr role="row">
																	<th class="sorting_asc">Match Key</th>
																	<th class="sorting_asc">Challenge Id</th>
																	<th class="sorting_asc">No of users</th>
																	<th class="sorting_asc">Bonus(Total)</th>
																	<th class="sorting_asc">Un Utilized(Total)</th>
																	<th class="sorting_asc">Winnings(Total)</th>
																	<th class="sorting_asc">Total Amount</th>
																	<th class="sorting_asc">winnings</th>
																	<th class="sorting_asc">%age GM</th>
																	<th class="sorting_asc">Bonus %age</th>
																	<th class="sorting_asc">Paid By S2W</th>
																</tr>
										                      </thead>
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
                    </div>
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
                @endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
<script type="text/javascript">
    $(document).ready(function() {
    var start_date = $('#start_date').val();
    var end_date = $('#end_date').val();
    var matchkey = $('#matchkey').val();
    $.fn.dataTable.ext.errMode = 'none';

        $('#example').DataTable({
             "processing": true,
             "sAjaxSource":'<?php echo asset('/profitloss_table');?>?start_date='+start_date+'&end_date='+end_date+'&matchkey='+matchkey,
             "dom": 'lBfrtip',
             "buttons": [
                {
                    extend: 'collection',
                    text: 'Export',
                    buttons: [
                        'copy',
                        'excel',
                        'csv',
                        'pdf',
                        'print'
                    ]
                }
            ]
        });

});
</script>
    @endsection
