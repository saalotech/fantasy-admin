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
                                        <h4 class="m-b-10">All states list</h4>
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
                                            <a href="#!">All states list</a>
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
                                                           href='{{route("states.create")}}'> Add
                                                            New State </a>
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
                                                        <form action='{{route("states.index")}}'
                                                              method="get">
                                                            <?php
                                                            $name = "";
                                                            if (isset($_GET['name'])) {
                                                                $name = $_GET['name'];
                                                            }
                                                            ?>
                                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                                <input type="text" name="name"
                                                                       value="<?php echo $name;?>" class="form-control"
                                                                       value="" placeholder="Search By Name">
                                                            </div>
                                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                                <input type="submit" class="btn btn-info"
                                                                       value="Search State">
                                                                <a href='{{route("states.index")}}'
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
                                                    <h5>All states list</h5>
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
                                                                <th>State Name</th>

                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            <?php if($getlist->first()){ ?>
                                                            <?php $sno = ($getlist->currentpage() - 1) * $getlist->perpage() + 1;?>
                                                            <?php foreach($getlist as $fmatch){ ?>
                                                            <?php $currentdate = date('Y-m-d h:i:s');?>
                                                            <?php $findpendingmatches = DB::table('listmatches')->where('series', $fmatch->id)->where('final_status', '!=', 'winnerdeclared')->count();?>
                                                            <?php $findmatches = DB::table('listmatches')->where('series', $fmatch->id)->count();?>
                                                            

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
                                                                                data-target="#myModal<?php echo $fmatch->id; ?>">Delete </a>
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
                                                                                          action='{{route("states.destroy",["states"=>base64_encode(serialize($fmatch->id))])}}'>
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
