{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--	.btn{--}}
{{--		padding: 3px 6px;--}}
{{--	}--}}

{{--}--}}
{{--</style>--}}
<?php
	$matchkey="";
	if(isset($_GET['matchkey'])){
		$matchkey = $_GET['matchkey'];
    }
    
    $matchname = DB::table('listmatches')->where('matchkey',$matchkey)->select('title')->first();
 ?>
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
                                        <h4 class="m-b-10">All Contest Profit Report( {{$matchname->title}} )</h4>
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
                                            <a href="#!">All Contest Profit Report</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

					 <input type="hidden" name="matchkey" value="{{ $matchkey }}" id="matchkey">
                    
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
                                                        <h5>All Profit Report</h5>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
															<?php echo App\Helpers\Helpers::flashMessage();?>
																<table class="table table-striped table-bordered dataTable no-footer text-center"  role="grid" aria-describedby="datatable_info" id="usertable">
                                                                  <thead>
                                                                    <tr role="row">
                                            							<th class="sorting_asc">SNO</th>
                                            							<th class="sorting_asc">Match Key</th>
                                            							<th class="sorting_asc">Contest Name</th>
                                            							<th class="sorting_asc">Repeation</th>
                                            							<th class="sorting_asc">Entry Fees</th>
                                            							<th class="sorting_asc">Win Amt</th>
                                            							<th class="sorting_asc">Joined Users</th>
                                            							<th class="sorting_asc">Max Users</th>
                                            							<th class="sorting_asc">Is Bonus</th>
                                            							<th class="sorting_asc">IsConfirm</th>
                                            							<th class="sorting_asc">Total Entry Fee</th>
                                            							<th class="sorting_asc">Allowed Bonus</th>
                                            							<th class="sorting_asc">Used Bonus Amt</th>
                                            							<th class="sorting_asc">Used Fund</th>
                                            							<th class="sorting_asc">Total Winning Amt</th>
                                            							<th class="sorting_asc">Profit/Loss</th>
                                            							<th class="sorting_asc">P/L % Margin</th>
                                            							<th class="sorting_asc">Net Profit</th>
                                            							<th class="sorting_asc">Net P/L %</th>
                                            							<th class="sorting_asc">GST</th>
                                            							<th class="sorting_asc">Margin %</th>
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
        var matchkey = $('#matchkey').val();
    $.fn.dataTable.ext.errMode = 'none';
        $('#usertable').DataTable({


        "processing": true,
            "serverSide": true,
            "lengthMenu": [[10, 25, 50,100,1000,10000 ], [10, 25, 50,100,1000,10000]],
            "ajax":{
                     "url": '<?php echo asset('/main-admin/viewcontestreporttable');?>?matchkey='+matchkey,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ _token: "{{csrf_token()}}"}
                   },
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
          ],
            "columns": [
                { "data": "id" },
                { "data": "matchkey" },
                { "data": "contest_name" },
                { "data": "repetation" },
                { "data": "entry_fee" },
                { "data": "win_amt" },
                { "data": "joined_users" },
                { "data": "max_users" },
                { "data": "isbonus" },
                { "data": "isconfirm" },
                { "data": "totalentryfee" },
                { "data": "allowedbonus" },
                { "data": "usedbonusamt" },
                { "data": "usedfund" },
                { "data": "totalwinamt" },
                { "data": "profitlose" },
                { "data": "plmargin" },
                { "data": "netprofit" },
                { "data": "netplmargin" },
                { "data": "gst" },
                { "data": "netmargin" },
            ]

        });

});
</script>
<script>
$.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
});


    function getseriesmatch(){
        var seriesid = $('#seriesid').val();
        $.ajax({
            type:'POST',
            url:'<?php echo asset('getallmatchesbycat') ?>',
            data:'_token=<?php echo csrf_token() ?>?series='+seriesid,
            success:function(data){
            $("#msg").html(data.msg);
            }
        });
    }
</script>
@endsection
