@include('includes.mainheader')
<style type="text/css">
    .btn {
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
                                        <h4 class="m-b-10">All About</h4>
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
                                            <a href="#!">All About</a>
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
                                        </div>
                                    </div>
                                </div>
                                <!-- Page-body end -->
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
                                                        <form action="<?php echo action('DashboardController@allabout');?>"
                                                              method="get">
                                                            <?php
                                                            $start_date = "";
                                                            $end_date = "";
                                                            if (isset($_GET['start_date'])) {
                                                                $start_date = $_GET['start_date'];
                                                            }
                                                            if (isset($_GET['end_date'])) {
                                                                $end_date = $_GET['end_date'];
                                                            }
                                                            ?>
                                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                                <input type="text" name="start_date" autocomplete="off"
                                                                       value="<?php echo $start_date;?>"
                                                                       class="form-control datepicker"
                                                                       placeholder="Search By Start Date">
                                                            </div>
                                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                                <input type="text" name="end_date" autocomplete="off"
                                                                       value="<?php echo $end_date;?>"
                                                                       class="form-control datepicker"
                                                                       placeholder="Search By End date">
                                                            </div>
                                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                                <input type="submit" class="btn btn-info"
                                                                       value="Search series">
                                                                <a href="<?php echo action('DashboardController@allabout');?>"
                                                                   class="btn btn-info">Reset</a>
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
                                                    <h5>All About</h5>
                                                  
                                                </div>
                                                <div class="card-block">
                                                    <div class="dt-responsive table-responsive">
                                                        <div class="errorMessagePopup">
                                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                                        </div>
                                                        <div class="errorMessagePopup">
                                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                                        </div>
                                                         <script>
                                                             var errors = document.querySelectorAll(".errorMessagePopup");
                                                             errors.forEach((error) => {
                                                                setTimeout(() => {
                                                                    error.remove();

                                                                }, 3000);
                                                             })
                                                             </script>
                                                        <table
                                                            class="table table-striped table-bordered dataTable no-footer text-center"
                                                            role="grid" aria-describedby="datatable_info">
                                                            <thead>
                                                            <tr role="row">
                                                                <th>Total Deposit</th>
                                                                <th>Total withdrawal Distribution</th>
                                                                <th>Total Winning Distribution</th>
                                                                <th>Total Refund Distribution</th>
                                                                <th>Total Contest Join</th>
                                                                <th>Total Commission Distribution</th>
                                                                <th>Total Affiliate Commission Distribution</th>

                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            <tr role="row" class="odd"
                                                                style="background:green;color:white;">
                                                                
                                                                <td>{{$totaldeposit->totldpst}}</td>
                                                                
                                                            </tr>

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
