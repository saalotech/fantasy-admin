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
                            <h4 class="m-b-10">Withdrawl requests</h4>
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
                                <a href="#!">Withdrawl requests</a>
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
                                            <form action='{{route("withdraw_amount")}}' method="get">
                                                <?php
                                                $email="";$start_date="";$end_date="";$status='0';$mobile="";$type="";$paytm_mobile="";
                                                if(isset($_GET['start_date'])){
                                                    $start_date = $_GET['start_date'];
                                                }
                                                if(isset($_GET['end_date'])){
                                                    $end_date = $_GET['end_date'];
                                                }
                                                if(isset($_GET['email'])){
                                                    $email = $_GET['email'];
                                                }
                                                if(isset($_GET['mobile'])){
                                                    $mobile = $_GET['mobile'];
                                                }
                                                if(isset($_GET['status'])){
                                                    $status = $_GET['status'];
                                                }if(isset($_GET['type'])){
                                                    $type = $_GET['type'];
                                                }
                                                if(isset($_GET['paytm_mobile'])){
                                                    $paytm_mobile = $_GET['paytm_mobile'];
                                                }
                                                ?>

                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="start_date"  value="<?php echo $start_date;?>" class="form-control datepicker" autocomplete="off" placeholder="Search By Start Date" id="start_date">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="end_date" value="<?php echo $end_date;?>" class="form-control datepicker" autocomplete="off" placeholder="Search By End date" id="end_date">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="email" value="<?php echo $email;?>" class="form-control" placeholder="Search By Email" id="email">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <select class="form-control" name="type" id="type">
                                                        {{-- <option value="">Bank</option> --}}
                                                        <option value="Bank" <?php if($type=='Bank'){ echo 'selected'; }?>>Bank</option>
                                                        <option value="Paytm" <?php if($type=='Paytm'){ echo 'selected'; }?>>Paytm</option>
                                                        <option value="upi" <?php if($type=='upi'){ echo 'selected'; }?>>UPI</option>

                                                    </select>
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <select class="form-control" name="status" id="status">
                                                        <option value="">Select Status </option>
                                                        <option value="1" <?php if($status=='1'){ echo 'selected'; }?>>Approved</option>
                                                        <option value="0" <?php if($status=='0'){ echo 'selected'; }?>>Pending</option>
                                                        <option value="2" <?php if($status=='2'){ echo 'selected'; }?>>Rejected</option>
                                                        <option value="3" <?php if($status=='3'){ echo 'selected'; }?>>Under Process</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="mobile"  value="<?php echo $mobile;?>" class="form-control" placeholder="Search By mobile" id="mobile">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="text" name="paytm_mobile"  value="<?php echo $paytm_mobile;?>" class="form-control" placeholder="Search By paytm_mobile" id="paytm_mobile">
                                                </div>
                                                <div class="col-md-2 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search">
                                                    <a href='{{route("withdraw_amount")}}' class="btn btn-info">Reset</a>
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
                            <div style="margin-bottom: 5px;margin-left: 20px;">
                                <form action="{{route('uploadwithdrawlexcel')}}" method="POST" enctype="multipart/form-data" class="pull-left">
                                    {{csrf_field()}}
                                    <input type="file" required="" name="file" class="pull-left">
                                    <button type="submit" class="btn btn-info pull-left"><i class="fa fa-file-excel-o"></i> Upload CSV</a></button>
                                </form>
                            </div>
                            <div style="margin-bottom: 5px;margin-left: 30px;">
                            <a style="margin-left: 30px;" class="btn btn-info" href="<?php echo action('RegisterusersController@downloadWithdrawAmount')?>"><i class="fa fa-download" aria-hidden="true"></i>Export in Razorpay format</a>   
                        </div>
                        <div style="margin-bottom: 5px;margin-left: 30px;">
                            <select class="form-control" name="status" id="withdrwstatus">
                                <option value="">Change  Status </option>
                                <option value="1">Approved</option>
                                <option value="0">Pending</option>
                                <option value="2" >Rejected</option>
                                <option value="3" >Under Process</option>
                            </select>
                        </div>
                        <div style="margin-bottom: 5px;margin-left: 30px; display:none;" id="comment">
                            <input type="text" name="comnt"  class="form-control" placeholder="Comment" >
                        </div>
                        <div style="margin-bottom: 5px;margin-left: 30px; display:none;" id="utr">
                            <input type="text" name="utr"  class="form-control" placeholder="UTR/Ref NO" >
                        </div>
                        <div style="margin-bottom: 5px;margin-left: 30px;">
                            <a style="margin-left: 30px;" class="btn btn-info"  id = "upstatus"></i>Update Status</a>   
                        </div>
                            <div class="col-sm-12">

                                <!-- Zero config.table start -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Withdrawl requests</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <table class="table table-striped table-bordered dataTable no-footer" id="example" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc"><input  id="btn" type="checkbox"></th>
                                                    <th class="sorting_asc">User Id</th>
                                                    <th class="sorting_asc">Account Number</th>
                                                    <th class="sorting_asc">Paytm Number</th>
                                                    <th class="sorting_asc">Type</th>
                                                    <th class="sorting_asc">Withdrawl Amount</th>
                                                    <th class="sorting_asc">Net Withdrawl Amount</th>
                                                    <th class="sorting_asc">Account Holder Name</th>
                                                    <th class="sorting_asc">Withdraw RequestId</th>
                                                    <th class="sorting_asc">Bank IFSC Code</th>
                                                    <th class="sorting_asc">Bank Name</th>
                                                    <th class="sorting_asc">Bank Branch</th>
                                                    <th class="sorting_asc">User Email</th>
                                                    <th class="sorting_asc">User Mobile No.</th>
                                                    <th class="sorting_asc">Requested Date</th>
                                                    <th class="sorting_asc">Approved Date</th>
                                                    <th class="sorting_asc">UTR/Ref No</th>
                                                    <th class="sorting_asc">NetellerEmail</th>
                                                    <th class="sorting_asc">SkrillEmail</th>
                                                    <th class="sorting_asc">Admin Comment</th>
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
        $(document).ready(function(){
            var status = $('#status').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var email = $('#email').val();
            var mobile = $('#mobile').val();
            var type = $('#type').val();
            var paytm_mobile = $('#paytm_mobile').val();
            $.fn.dataTable.ext.errMode = 'none';

            $('#example').DataTable({
                "processing": true,
                "sAjaxSource":'<?php echo asset('/withdrawl_amount_table');?>?status='+status+'&start_date='+start_date+'&email='+email+'&mobile='+mobile+'&end_date='+end_date+'&type='+type+'&paytm_mobile='+paytm_mobile,
                "dom": 'lBfrtip',
                "lengthMenu": [[25, 50,100,1000,10000 ], [25, 50,100,1000,10000]],
                exportOptions: {
                    format: {
                        body: function ( data, row, column, node ) {
                            return "" + data;
                        }
                    }
                },
                "buttons": [
                    {
                        extend: 'collection',
                        text: 'Export',
                        customize: function(xlsx) {
                            var sheet = xlsx.xl.worksheets['sheet1.xml'];
                            $('row', sheet).each( function () { $(this).attr( 's', '0' ); });
                        },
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
    <script>
    const btn = document.querySelector('#btn');
    btn.onclick = checkAll;
        function check(checked = true) {
            const cbs = document.querySelectorAll('input[name="accept"]');
            cbs.forEach((cb) => {
                cb.checked = checked;
            });
        }
    function checkAll() {
        check();
        // reassign click event handler
        this.onclick = uncheckAll;
    }
    function uncheckAll() {
        check(false);
        // reassign click event handler
        this.onclick = checkAll;
    }
    $(document).ready(function(){
        $('#withdrwstatus').on('change', function()
        {
            if(this.value == 1 || this.value == 2){
            $('#comment').show();
            }
            if(this.value == 3){
            $('#comment').hide();
            }

            if(this.value == 1 || this.value == 2){
            $('#utr').show();
            }
            if(this.value == 3){
            $('#utr').hide();
            }
        });
        var selected = new Array();
        $('#upstatus').click(function(){
            var withdrwstatus = $('#withdrwstatus :selected').val();
            $("input:checkbox[name=accept]:checked").each(function() {
                selected.push($(this).val());
                }); 
           // alert(withdrwstatus);
           // console.log(selected);
            if(comment === null){
                comment = 'Under Process';
            }
            if(utr === null){
                utr = 'Under Process';
            }
           $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        var type = "POST";
        var ajaxurl = '{{ url('main-admin/updatests') }}';
        $.ajax({
            type: type,
            url: ajaxurl,
            data: {selected : selected, withdrwstatus:withdrwstatus},
            dataType: 'json',
            success: function (data) {
                window.location.reload();
            }
            // ,
            // error: function (data) {
            //     console.log(data);
            // }
        });




            });
    });
        </script>
@endsection
