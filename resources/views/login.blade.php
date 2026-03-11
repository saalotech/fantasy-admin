<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="" type="image/x-icon">
    <link rel="shortcut icon" href="" type="image/x-icon">
    <title></title>
    <link rel="stylesheet" type="text/css" href="{{asset('admin/css/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/css/waves.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/css/feather.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/css/pages.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/css/style.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/css/waves.min.css')}}">
  </head>
  <body>
    <!-- login page start-->
   <section class="login-block">
  <!-- Container-fluid starts -->
    <div classweb.php="container" style="margin-top: 100px;">
            <div class="row">
                <div class="col-sm-12">
                    <!-- Authentication card start -->
                    <form class="md-float-material form-material" role="form" method="POST" action="{{route('adminAuthenticate')}}"><!-- old url: me11/aplogin/me-aplogin -->
                          @csrf
                            <div class="auth-box card">
                                <div class="card-block">
                                                                    <div class="row m-b-20">
                                        <div class="col-md-12">
                                            <h3 class="text-center">SPORTSINNING</h3>
                                        </div>
                                    </div>
                                    <div class="form-group form-primary">
                      <label class="">Your Email Address</label>
                                        <input type="text" name="email" value="" class="form-control" required="">
                                        <span class="form-bar"></span>

                                                        </div>
                                    <div class="form-group form-primary">
                  <label class="">Password</label>
                                        <input type="password" name="password" class="form-control" required="">
                                        <span class="form-bar"></span>
                                                            <div class="row m-t-30">
                      <div class="col-md-12">
                        <button type="submit" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20">Sign in</button>
                        <a href="http://test.sportsinning.com/forgot_password" class="pull-right">Forgot Password</a>
                      </div>
                    </div>
                    <hr/>
                    <div class="row">
                      <div class="col-md-10">
                        <p class="text-inverse text-left m-b-0">Thank you.</p>
                      </div>
                   </div>
                                </div>
                            </div>
                        </form>
          <!-- end of form -->
                </div>
                <!-- end of col-sm-12 -->
            </div>
            <!-- end of row -->
        </div>
        <!-- end of container-fluid -->
    </section>
      <!-- latest jquery-->
        <script type="text/javascript" src="{{asset('admin/js/jquery.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/jquery.flot.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/jquery-ui.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/popper.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/bootstrap.min.js')}}"></script>
        <!-- waves js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.15/amcharts.js" integrity="sha512-PEzmoGmMqKKBVwfe025/Qs9fx7FHwfUzuAqUIwad/t10LOMkY/9ULED7/w8rzZ7FhhEDhmPKr1qs08sEB3bZoQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="{{asset('admin/js/waves.min.js')}}"></script>
        <!-- jquery slimscroll js -->
        <script type="text/javascript" src="{{asset('admin/js/jquery.slimscroll.js')}}"></script>
        <!-- modernizr js -->
        <script type="text/javascript" src="{{asset('admin/js/modernizr.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/css-scrollbars.js')}}"></script>
        <!-- i18next.min.js -->
        <script type="text/javascript" src="{{asset('admin/js/i18next.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/i18nextXHRBackend.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/i18nextBrowserLanguageDetector.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/common-pages.js')}}"></script>
        <script src="{{asset('admin/js/pcoded.min.js')}}"></script>
        <script src="{{asset('admin/js/vertical-layout.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/custom-dashboard.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('admin/js/script.min.js')}}"></script>
        
      </script>
    </div>
  </body>
</html>