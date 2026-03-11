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
                                        <h4 class="m-b-10">All Affiliate link Report</h4>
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
                                            <a href="#!">All Affiliate link Report</a>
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
                                                        <h5>All Affiliate link Report</h5>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
															<?php echo App\Helpers\Helpers::flashMessage();?>
																<table class="table table-striped table-bordered dataTable no-footer text-center" id="usertable2"  role="grid" aria-describedby="datatable_info">
                                                                  <thead>
                                                                    <tr role="row">
                                            							<th class="sorting_asc">SNO</th>
                                            							<th class="sorting_asc">Userid</th>
                                            							<th class="sorting_asc">Email ID</th>
                                            							<th class="sorting_asc">Mobile no</th>
                                            							<th class="sorting_asc">Refer Code</th>
                                            							<th class="sorting_asc">Total Refer</th>
                                            							<th class="sorting_asc">Date</th>
                                            							<th class="sorting_asc">Click</th>
                                            							<th class="sorting_asc">Sign up</th>
                                            							<th class="sorting_asc">App Download</th>
                                            							<th class="sorting_asc">Invite Link</th>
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

@section('content')

{{--@include('includes.admin-footer')--}}
<script type="text/javascript">
   $(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';
        $('#usertable2').DataTable({
        "processing": true,
            "serverSide": true,
            "ajax":{
                     "url": '<?php echo URL::asset('/main-admin/viewreferreporttable');?>',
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
                { "data": "userid" },
                { "data": "emailid" },
                { "data": "mobile" },
                { "data": "refer" },
                { "data": "trefer" },
                { "data": "jdate" },
                { "data": "userclick" },
                { "data": "registerclick" },
                { "data": "appclick" },
                { "data": "invitelink" }
            ]

        });
});

</script>
@endsection
