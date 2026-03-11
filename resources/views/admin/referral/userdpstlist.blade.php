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
                                        <h4 class="m-b-10">Deposit Commission Users List</h4>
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
                                            <a href="#!">Deposit Commission Users List</a>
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
                                                           href="{{route('foroneuserdpstcomm')}}">Add User To Deposit Commission</a>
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
                                                <div class="card-header">
                                                    <h5>Referral</h5>
                                                    <div class="pull-right">
                                                        Showing {{($rfrllst->currentpage()-1)*$rfrllst->perpage()+1}}
                                                        to {{$rfrllst->currentpage()*$rfrllst->perpage()}}
                                                        of {{$rfrllst->total()}} entries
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
                                                                <th>User ID</th>
                                                                <th>First Level Referral Commission</th>
                                                                <th>Second Level Referral Commission</th>
                                                                <th>Third  Level Referral Commission</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            @if($rfrllst)
                                                            <?php $sno = ($rfrllst->currentpage() - 1) * $rfrllst->perpage() + 1;?>
                                                            <?php foreach($rfrllst as $rfrllstdata){ ?>
                                                            <tr role="row" class="odd"
                                                                style="">
                                                                <td style="width:40px;"><?php echo $sno; ?></td>
                                                                <td>
                                                                    <div class="btn-group">
                                                                        <button data-toggle="dropdown"
                                                                                class="btn btn-default dropdown-toggle"
                                                                                type="button" aria-expanded="true">
                                                                            Action <span class="caret"></span>
                                                                        </button>
                                                                        <ul role="menu" class="dropdown-menu">
                                                                            <li style="padding-left: 10px;"><a href="#"
                                                                                data-toggle='modal'
                                                                                data-target="#myModal<?php echo $rfrllstdata->id; ?>">Delete </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <div id="myModal<?php echo $rfrllstdata->id; ?>"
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
                                                                                          action="{{  route('foroneuserdpstcommdestroy',['id'=>base64_encode(serialize($rfrllstdata->id))]) }}">
                                                                                        @csrf
                                                                                        @method('delete')
                                                                                        <button class="btn btn-primary">Delete</button>
                                                                                    </form>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>{{ $rfrllstdata->userid }}</td>
                                                                <td>{{ $rfrllstdata->fstref }}</td>
                                                                <td>{{ $rfrllstdata->scndref }}</td>
                                                                <td>{{ $rfrllstdata->thrdref }}</td>
                                                            </tr>
                                                            <?php $sno++; } ?>
                                                            @else 
                                                            <tr role="row" class="odd">
                                                                <td colspan="5" style="text-align:center">No Results
                                                                    Available
                                                                </td>
                                                            </tr>
                                                            @endif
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
