@include('includes.mainheader')
<style type="text/css">
	.btn{
		padding: 3px 6px;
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
                                        <h4 class="m-b-10">Netbanking Report</h4>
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
                                            <a href="#!">Netbanking Report</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--<div class="pcoded-inner-content">
                            <!-- Main-body start
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <div class="page-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="card">
                                                    <div class="card-block">
                                                        <div class="dt-responsive">
                                                           <a class="pull-right btn btn-primary" href=""> Add New Paytm Report </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>-->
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
                                                           <form action=" " method="post">

                                                                   <div class="col-md-2 col-sm-2" style="float: left;">
                                                                    <input type='text' class="form-control datepicker"  placeholder="Start Date" />
                                                                    <span class="input-group-addon">
                                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                                    </span>
                                                                    </div>
                                                                     <div class="col-md-2 col-sm-2" style="float: left;">
                                                                    <input type='text' class="form-control datepicker" placeholder="End Date" />
                                                                    <span class="input-group-addon">
                                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                                    </span>
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-2" style="float: left;">
                                                                        <input type="text" name="playername"  value="" class="form-control" placeholder="Search By Name">
                                                                    </div>

                                                                      <div class="col-md-2 col-sm-2" style="float: left;">
                                                                        <input type="text" name="playername" placeholder="Search By Moblie No" value="" class="form-control" >
                                                                    </div>

                                                                    <div class="col-md-3 col-sm-3" style="float: left;">
                                                                        <input type="submit" class="btn btn-info" value="Search Report" >
                                                                        <a href="" class="btn btn-info">Reset</a>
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
                                                        <h5>All Netbanking Reports</h5>
                                                         <div class="dt-responsive">
                                                           <a class="pull-right btn btn-primary" href=""> Add New Netbanking Report </a>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
															<?php echo App\Helpers\Helpers::flashMessage();?>
																<table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
											                      <thead>
											                        <tr role="row">
																		<th class="sorting_asc" style="width:40px;">S No.</th>
																		<th class="sorting_asc">User Id</th>
																		<th class="sorting_asc">Name</th>
																		<th class="sorting_asc">Mobile no.</th>
                                                                        <th class="sorting">Transaction Method</th>
																		<th class="sorting">Transaction Id</th>
                                                                        <th class="sorting">Transaction Date</th>
                                                                        <th class="sorting">Transaction Amount</th>

																	</tr>
											                      </thead>

											                       <tfoot>
	                                                                   <tr role="row">
                                                                        <th class="sorting_asc" style="width:40px;">S No.</th>
                                                                        <th class="sorting_asc">User Id</th>
                                                                        <th class="sorting_asc">Name</th>
                                                                        <th class="sorting_asc">Mobile no.</th>
                                                                        <th class="sorting">Transaction Method</th>
                                                                        <th class="sorting">Transaction Id</th>
                                                                        <th class="sorting">Transaction Date</th>
                                                                        <th class="sorting">Transaction Amount</th>

                                                                    </tr>
	                                                                </tfoot>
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
