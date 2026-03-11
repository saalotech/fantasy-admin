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
                
                <!-- [ navigation menu ] end -->
                <div class="">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="page-header-title">
                                        <h4 class="m-b-10">Forgot Password</h4>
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
                                            <a href="#!">Forgot password</a>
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
                                    <div class="page-body" style="justify-content: center;width: 60%;margin: auto;">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <!-- Zero config.table start -->
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>Forgot Password</h5>
                                                        <a href="{{ url('/login') }}" class="pull-right btn btn-primary">Login</a>
                                                    </div>
                                                    <div class="card-block">
                                                    	<div style="text-align:center">
														   @if ($message = Session::get('success'))
														       <div class="alert alert-success">
														           <p>{{ $message }}</p>
														       </div>
														   @elseif($message = Session::get('warning'))
														       <div class="alert alert-warning">
														           <p>{{ $message }}</p>
														       </div>
														   @elseif($message = Session::get('danger'))
														       <div class="alert alert-danger">
														           <p>{{ $message }}</p>
														       </div>
														   @endif      
														</div>
                                                        <div class="dt-responsive">
                                                        	<form method="POST" action="{{ route('password.email') }}">
                                                                @csrf
                                        
                                                                <div class="form-group row">
                                                                    <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>
                                        
                                                                    <div class="col-md-6">
                                                                        <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="sportsinning@gmail.com" readonly="readonly" required>
                                        
                                                                        @if ($errors->has('email'))
                                                                            <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $errors->first('email') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                        
                                                                <div class="form-group row mb-0">
                                                                    <div class="col-md-6 offset-md-4">
                                                                        <button type="submit" class="btn btn-primary">
                                                                            {{ __('Send Password Reset Link') }}
                                                                        </button>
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