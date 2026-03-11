@extends('layouts.app')
@section('content')
 <section class="login-block">
	<!-- Container-fluid starts -->
		<div classweb.php="container" style="margin-top: 100px;">
            <div class="row">
                <div class="col-sm-12">
                    <!-- Authentication card start -->
					 <form class="md-float-material form-material" role="form" method="POST" action="{{ url('/login') }}"><!-- old url: me11/aplogin/me-aplogin -->
						{{ csrf_field() }}
                            <!--<div class="text-center">-->
                            <!--    <img src="<php echo URL::asset('images/logo.png')?>" style="width:100px" alt="AVATAR">-->
                            <!--</div>-->
                            <div class="auth-box card">
                                <div class="card-block">
								<?php echo App\Helpers\Helpers::errormessage($errors);?>
								<?php echo App\Helpers\Helpers::flashMessage();?>
                                    <div class="row m-b-20">
                                        <div class="col-md-12">
                                            <h3 class="text-center">SPORTSINNING</h3>
                                        </div>
                                    </div>
                                    <div class="form-group form-primary">
										  <label class="">Your Email Address</label>
                                        <input type="text" name="email" value="{{ old('email') }}" class="form-control" required="">
                                        <span class="form-bar"></span>

										@if ($errors->has('email'))
											<span class="help-block">
												<strong>{{ $errors->first('email') }}</strong>
											</span>
										@endif
                                    </div>
                                    <div class="form-group form-primary">
									<label class="">Password</label>
                                        <input type="password" name="password" class="form-control" required="">
                                        <span class="form-bar"></span>
                                        @if ($errors->has('password'))
											<span class="help-block">
												<strong>{{ $errors->first('password') }}</strong>
											</span>
										@endif
										<div class="row m-t-30">
											<div class="col-md-12">
												<button type="submit" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20">Sign in</button>
												<a href="{{ action('RecoverypasswordController@admin_changepassword') }}" class="pull-right">Forgot Password</a>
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
@endsection
