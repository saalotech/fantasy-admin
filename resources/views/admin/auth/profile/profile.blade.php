@include('includes.mainheader')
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
                                        <h4 class="m-b-10">Update Profile</h4>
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
                                            <a href="#!">Update Profile</a>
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
                                                        <h5>Update Profile</h5>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                          <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                                          <?php echo App\Helpers\Helpers::flashMessage();?>
                                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('ProfileController@updateprofile',base64_encode(serialize($data->id)))?>" method="post">
                                                           {{csrf_field()}}
                                                            <div class="form-group">
                                                            <label class="control-label" for="first-name">Admin Name <span class="required">*</span>
                                                              </label>
                                                            <input id="first-name" required="required" value="<?php echo $data->name?>" name="name" class="form-control" type="text" placeholder="Enter Your Name">
                                                            </div>

                                                             <div class="form-group">
                                                            <label class="control-label" for="first-name">Mobile Number <span class="required">*</span>
                                                              </label>
                                                            <input id="first-name" required="required" value="<?php echo $data->name?>" name="mobile" class="form-control" type="number" placeholder="Enter Your Mobile No">
                                                            </div>

                                                             <div class="form-group">
                                                            <label class="control-label" for="first-name">Email Address <span class="required">*</span>
                                                              </label>
                                                            <input id="first-name" required="required" value="<?php echo $data->email?>" name="email" class="form-control" type="email" placeholder="Enter Your Email">
                                                            </div>
                                                            <div class="ln_solid"></div>
                                                            <div class="form-group">
                                                              <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                                <button type="submit" class="btn btn-success">Update Profile</button>
                                                              </div>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@include('includes.admin-footer')
