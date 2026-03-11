@include('includes.mainheader')
<style type="text/css">
	.btn{
		padding: 3px 6px;
	}

}
</style>
<div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
	@include('includes.admin-header')

        <!-- [ chat message ] end -->
        <div class="pcoded-main-container">
            <div class="pcoded-wrapper">
                @include('includes.admin-sidebar')

                <!-- [ navigation menu ] end -->
                <div class="pcoded-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="page-header-title">
                                        <h4 class="m-b-10">Winning User Report</h4>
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
                                            <a href="#!">Winning User Report</a>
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
                                                        <h5>Winning User Report</h5>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
															<?php echo App\Helpers\Helpers::flashMessage();?>
																<table class="table table-striped table-bordered dataTable no-footer text-center"  role="grid" aria-describedby="datatable_info" id="usertable">
                                                                      <thead>
                                                                        <tr role="row">
                                                							<th class="sorting_asc">Sno</th>
                                                                            <th class="sorting_asc">User ID</th>
                                                                            <th class="sorting_asc">User Name</th>
                                                                            <th class="sorting_asc">Email</th>
                                                                            <th class="sorting_asc">Amount</th>
                                                                            <th class="sorting_asc">Withdraw Amount</th>
                                                                            <th class="sorting_asc">Points</th>
                                                                            <th class="sorting_asc">Joined id</th>
                                                							<th class="sorting_asc">Challenge id</th>

                                                						</tr>
                                                                      </thead>
                                                                      <tbody>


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
                    </div>
                </div>
            </div>
        </div>
    </div>
@include('includes.admin-footer')

<script>
     $(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';

    $('#usertable').DataTable({
             "processing": true,
             "sAjaxSource":'<?php echo asset('/winningusertable');?>',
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
