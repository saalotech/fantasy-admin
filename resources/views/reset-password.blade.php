<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{asset('storage/'.settingDetails()->favicon)}}" type="image/x-icon">
    <link rel="shortcut icon" href="{{asset('storage/'.settingDetails()->favicon)}}" type="image/x-icon">
    <title>{{settingDetails()->title}}</title>
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('css/adminlte.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/vendors/icofont.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/vendors/themify.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/vendors/flag-icon.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/vendors/feather-icon.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/vendors/bootstrap.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/style.css')}}">
    <link id="color" rel="stylesheet" href="{{asset('css/color-1.css.css')}}" media="screen">
    <link rel="stylesheet" type="text/css" href="{{asset('css/responsive.css')}}">
  </head>
  <body>
    <!-- login page start-->
    <div class="page-wrapper">
      <div class="container-fluid p-0">
        <div class="row">
          <div class="col-12">     
            <div class="login-card">
              <div>
                <div>
                  <a class="logo" href="index.html">
                    <img class="img-fluid for-light" src="{{asset(settingDetails()->logo)}}" alt="looginpage">
                    <img class="img-fluid for-dark" src="{{asset(settingDetails()->logo)}}" alt="looginpage">
                  </a>
                </div>
                <div class="login-main"> 
                  <form class="theme-form" action="{{route('passUpdate')}}" method="post">
                    @csrf
                    <h4>Reset Your Password</h4>
                    <p></p>
                    @if(session('message'))
                      <p class="alert alert-danger alert-link text-white">{{session('message')}}
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                      </p>
                    @endif
                    <div class="form-group">
                      <div class="form-input position-relative">
                        <input class="form-control" type="text" name="password" required="" placeholder="Enter Password">
                      </div>
                    </div>
                    <p></p>
                    <div class="form-group">
                      <input class="form-control" type="text" name="confirmpassword" required="" placeholder="Confirm Password">
                    </div>
                    <p></p>
                    <div class="form-group mb-0">
                      <button class="btn btn-primary btn-block w-100" type="submit">Reset</button>
                    </div>
                    <p></p>
                    <p class="mt-4 mb-0 text-center">Back to Login<a class="ms-2" href="{{route('login')}}">Click here</a></p>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>