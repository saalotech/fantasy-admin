<nav class="navbar header-navbar pcoded-header">
    <div class="navbar-wrapper">
        <div class="navbar-logo">
            <a class="mobile-menu waves-effect waves-light" id="mobile-collapse" href="#!">
                <i class="feather icon-toggle-right"></i>
            </a>
            <a href="index-2.html">
                <?php /*echo Config::get('constants.PROJECT_NAME');*/?>
                {{ env('APP_NAME') }}
            </a>
            <a class="mobile-options waves-effect waves-light">
                <i class="feather icon-more-horizontal"></i>
            </a>
        </div>
        <div class="navbar-container container-fluid">

            <ul class="nav-right">

                <li class="user-profile header-notification">
                    <div class="dropdown">
                        <div>
                            <img src="{{URL::asset('images/icon_6.png')}}" class="img-radius" alt="User-Profile-Image">
                            <i class="feather text-white icon-chevron-down"></i>
                        </div>
                        <ul class="show-notification profile-notification dropdown-menu">
                            <li>
                                <a class="dropdown-item" href='{{route("viewprofile")}}'>
                                    <i class="feather icon-user"></i>Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ action('ChangepasswordController@admin_changepassword') }}">
                                    <i class="feather icon-settings"></i>Change Password
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">
                                    <i class="feather icon-log-out"></i> {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- [ Header ] end -->

