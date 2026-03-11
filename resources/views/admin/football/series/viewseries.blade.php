@extends('layouts.footballmaster')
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
                                        <h4 class="m-b-10">All series list</h4>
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
                                            <a href="#!">All series list</a>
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
                                                        <a class="pull-right btn btn-primary"
                                                           style="height: 35px;padding: 5px;width: 120px;"
                                                           href="<?php echo action('SeriesController@create')?>"> Add
                                                            New Series </a>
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
                                                        <form action="<?php echo action('SeriesController@index');?>"
                                                              method="get">
                                                            <?php
                                                            $name = "";$start_date = "";$end_date = "";
                                                            if (isset($_GET['name'])) {
                                                                $name = $_GET['name'];
                                                            }
                                                            if (isset($_GET['start_date'])) {
                                                                $start_date = $_GET['start_date'];
                                                            }
                                                            if (isset($_GET['end_date'])) {
                                                                $end_date = $_GET['end_date'];
                                                            }
                                                            ?>
                                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                                <input type="text" name="name"
                                                                       value="<?php echo $name;?>" class="form-control"
                                                                       value="" placeholder="Search By Name">
                                                            </div>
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
                                                                <a href="<?php echo action('SeriesController@index');?>"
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
                                                    <h5>All series list</h5>
                                                    <div class="pull-right">
                                                        Showing {{($getlist->currentpage()-1)*$getlist->perpage()+1}}
                                                        to {{$getlist->currentpage()*$getlist->perpage()}}
                                                        of {{$getlist->total()}} entries
                                                    </div>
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
                                                                <th style="width:40px;">S No.</th>
                                                                <th>Action</th>
                                                                <th>Series Name</th>
                                                                <th>Start date</th>
                                                                <th>End Date</th>
                                                                <th>Total Matches</th>
                                                                <!--<th class="sorting">Matches Pending(Winner Declare)</th>-->
                                                                <th>Series Status</th>

                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            <?php if($getlist->first()){ ?>
                                                            <?php $sno = ($getlist->currentpage() - 1) * $getlist->perpage() + 1;?>
                                                            <?php foreach($getlist as $fmatch){ ?>
                                                            <?php $currentdate = date('Y-m-d h:i:s');?>
                                                            <?php $findpendingmatches = DB::table('listmatches')->where('series', $fmatch->id)->where('final_status', '!=', 'winnerdeclared')->count();?>
                                                            <?php $findmatches = DB::table('listmatches')->where('series', $fmatch->id)->count();?>
                                                            <?php $dt = new DateTime();
                                                            $dt = $dt->format('Y-m-d H:i:s');

                                                            $start_date = $fmatch->start_date;
                                                            $end_date = $fmatch->end_date;
                                                            if ($dt < $start_date) {
                                                                if ($fmatch->series_status == 'closed') {
                                                                    $class = "#ecdc2d";
                                                                } else {
                                                                    $class = "#cab900";
                                                                }
                                                            }
                                                            if ($dt > $end_date) {
                                                                if ($fmatch->series_status == 'closed') {
                                                                    $class = "#de6464";
                                                                } else {
                                                                    $class = "red";
                                                                    $status = "Completed";
                                                                }
                                                            }
                                                            if ($start_date < $dt) {
                                                                if ($dt < $end_date) {
                                                                    if ($fmatch->series_status == 'closed') {
                                                                        $class = "#33bf33";
                                                                    } else {
                                                                        $class = "green";
                                                                    }
                                                                }
                                                            }
                                                            ?>

                                                            <tr role="row" class="odd"
                                                                style="background:<?php echo $class;?>;color:white;">
                                                                <td style="width:40px;"><?php echo $sno; ?></td>
                                                                <td>
                                                                    <div class="btn-group">
                                                                        <button data-toggle="dropdown"
                                                                                class="btn btn-default dropdown-toggle"
                                                                                type="button" aria-expanded="true">
                                                                            Action <span class="caret"></span>
                                                                        </button>
                                                                        <ul role="menu" class="dropdown-menu">
                                                                            <li style="padding-left: 10px;"><a
                                                                                    href="<?php echo action('SeriesController@edit', base64_encode(serialize($fmatch->id)));?>">
                                                                                    Edit </a>
                                                                            </li style="padding-left: 10px
                                                                            ;">
                                                                            <?php
                                                                            if($fmatch->series_status == 'closed'){
                                                                            ?>
                                                                            <li style="padding-left: 10px;"><a
                                                                                    href="<?php echo action('SeriesController@updateseriesstatus', [base64_encode(serialize($fmatch->id)), 'opened']);?>">
                                                                                    Activate Series</a></li>
                                                                            <?php }else{
                                                                            ?>
                                                                            <li style="padding-left: 10px;"><a
                                                                                    href="<?php echo action('SeriesController@updateseriesstatus', [base64_encode(serialize($fmatch->id)), 'closed']);?>">
                                                                                    Inactive Series</a></li>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                            <li style="padding-left: 10px;"><a href="#"
                                                                                                               data-toggle='modal'
                                                                                                               data-target="#myModal<?php echo $fmatch->id; ?>">
                                                                                    Delete </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <div id="myModal<?php echo $fmatch->id; ?>"
                                                                         class=" modal fade" role="dialog">
                                                                        <div class="modal-dialog modal-sm">
                                                                            <!-- Modal content-->
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h4 class="modal-title"
                                                                                        style="color:black;">Delete
                                                                                        Request</h4>
                                                                                    <button type="button" class="close"
                                                                                            data-dismiss="modal">&times;
                                                                                    </button>

                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <p style="color:black;">Are You Sure
                                                                                        To Delete This Request.</p>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <form method="post"
                                                                                          action="{{  action('SeriesController@destroy',base64_encode(serialize($fmatch->id))) }}">
                                                                                        @csrf
                                                                                        @method('delete')
                                                                                        <button class="btn btn-primary">Delete</button>
                                                                                    </form>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td><?php echo ucwords($fmatch->name);?></td>
                                                                <td><?php echo date('d M, Y H:i:s', strtotime($fmatch->start_date));?></td>
                                                                <td><?php echo date('d M, Y H:i:s', strtotime($fmatch->end_date));?></td>
                                                                <td><?php echo $findmatches;?></td>
                                                            <!--<td><?php echo $findpendingmatches;?></td>-->
                                                                <td style="text-transform:uppercase"><?php if ($dt > $end_date) {
                                                                        echo $fmatch->series_status;
                                                                    } else {
                                                                        echo $fmatch->series_status;
                                                                    } ?></td>
                                                            </tr>
                                                            <?php $sno++; } ?>
                                                            <?php } else{
                                                            ?>
                                                            <tr role="row" class="odd">
                                                                <td colspan="5" style="text-align:center">No Results
                                                                    Available
                                                                </td>
                                                            </tr>
                                                            <?php
                                                            }?>

                                                            </tbody>
                                                        </table>
                                                        {{$getlist->appends(Request::except('page'))->links() }}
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
