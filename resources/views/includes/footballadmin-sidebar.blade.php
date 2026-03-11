<!-- [Side navigation menu ] start -->
<?php
$r1 = Route::getCurrentRoute()->getAction();
$r2 = Route::currentRouteAction();
$r3 = Route::currentRouteName();
?>
<style type="text/css">
    .acct{
        color: cornflowerblue !important;
    }
</style>
<nav class="pcoded-navbar">
    <div class="pcoded-inner-navbar main-menu">
        <div class="">
            <div class="main-menu-header">
                <a href="{{ action('DashboardController@index') }}">
                    <img class="img-menu-user img-radius" src="{{URL::asset('images/icon_6.png')}}" alt="User-Profile-Image">
                </a>
                <div class="user-details">
                    <p id="more-details">Settings<i class="feather icon-chevron-down m-l-10"></i></p>
                </div>
            </div>
            <div class="main-menu-content">
                <ul>
                    <li class="more-details">
                        <a href="{{ action('ProfileController@viewprofile') }}">
                            <i class="feather icon-user"></i>Profile
                        </a>
                        <a href="{{ action('ChangepasswordController@admin_changepassword') }}">
                            <i class="feather icon-settings"></i>Change Password
                        </a>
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
        </div>
        <div class="pcoded-navigation-label">Navigation</div>
        <ul class="pcoded-item pcoded-left-item ">
            <li class="pcoded-hasmenu <?php if($r2 == 'App\Http\Controllers\DashboardController@index'){echo "pcoded-trigger";} ?>">
                <a  class="waves-effect waves-dark <?php if($r2 == 'App\Http\Controllers\DashboardController@index' ){ echo 'acct'; } ?>" href="<?php echo action('DashboardController@index');?>">
                    <span class="pcoded-micon"><i class="fa fa-dashboard"></i></span>
                    <span class="pcoded-mtext">Dashboard</span>
                </a>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == 'App\Http\Controllers\Football\FootballMatchesController@footballmatchmapping'){echo "pcoded-trigger";} ?> ">
               <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-gamepad"></i></span>
                    <span class="pcoded-mtext">Series Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == 'App\Http\Controllers\Football\FootballMatchesController@footballmatchmapping'){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a class="waves-effect waves-dark <?php if($r2 == 'App\Http\Controllers\Football\FootballMatchesController@footballmatchmapping' ){ echo 'acct'; } ?>" href="<?php echo action('Football\FootballMatchesController@footballmatchmapping');?>">
                            <span class="pcoded-mtext">View all Upcoming Series</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == 'App\Http\Controllers\Football\FootballMatchesController@footballroundsmapping'){echo "pcoded-trigger";} ?> ">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                     <span class="pcoded-micon"><i class="fa fa-gamepad"></i></span>
                     <span class="pcoded-mtext">Round Manager</span>
                 </a>
                 <ul class="pcoded-submenu" <?php if($r2 == 'App\Http\Controllers\Football\FootballMatchesController@footballroundsmapping'){echo 'style="display:block;"';} ?>>
                     <li class="">
                         <a class="waves-effect waves-dark <?php if($r2 == 'App\Http\Controllers\Football\FootballMatchesController@footballroundsmapping' ){ echo 'acct'; } ?>" href="<?php echo action('Football\FootballMatchesController@footballroundsmapping');?>">
                             <span class="pcoded-mtext">View all Upcoming Rounds</span>
                         </a>
                     </li>
                 </ul>
             </li>

            <li class="pcoded-hasmenu <?php if($r2 == 'App\Http\Controllers\Football\TeamsController@viewteams' ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-group"></i></span>
                    <span class="pcoded-mtext">Teams Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == 'App\Http\Controllers\Football\TeamsController@viewteams' ){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\Football\TeamsController@viewteams' ){ echo 'acct'; } ?>" href="<?php echo action('Football\TeamsController@viewteams')?>">View all Teams</a></li>
                </ul>
            </li>

            <li class="pcoded-hasmenu <?php if($r2 == 'App\Http\Controllers\Football\PlayersController@viewplayers'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-group"></i></span>
                    <span class="pcoded-mtext">Players Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == 'App\Http\Controllers\Football\PlayersController@viewplayers'){echo 'style="display:block;"';} ?>>
                    <li class="active">
                        <a class="waves-effect waves-dark <?php if($r2 == 'App\Http\Controllers\Football\PlayersController@viewplayers'){ echo 'acct'; } ?>" href="<?php echo action('Football\PlayersController@viewplayers');?>">
                            <span class="pcoded-mtext">View all players</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu <?php if($r2 == 'App\Http\Controllers\Football\FootballSeriesController@index' || $r2 == 'App\Http\Controllers\Football\FootballSeriesController@create' ){echo "pcoded-trigger";} ?>">

                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="feather icon-sliders"></i></span>
                    <span class="pcoded-mtext">Series Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == 'App\Http\Controllers\Football\FootballSeriesController@index' || $r2 == 'App\Http\Controllers\Football\FootballSeriesController@create' ){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a class="waves-effect waves-dark <?php if($r2 == 'App\Http\Controllers\Football\FootballSeriesController@create' ){ echo 'acct'; } ?>" href="<?php echo action('Football\FootballSeriesController@create');?>">
                            <span class="pcoded-mtext">Create new Series</span>
                        </a>
                    </li>
                    <li class="">
                        <a class=" waves-effect waves-dark <?php if($r2 == 'App\Http\Controllers\Football\FootballSeriesController@index' ){ echo 'acct'; } ?>" href="<?php echo action('Football\FootballSeriesController@index');?>">
                            <span class="pcoded-mtext">View all Series</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == 'App\Http\Controllers\RegisterusersController@viewregisterusers' || $r2 == 'App\Http\Controllers\RegisterusersController@userswallet' || $r2 == 'App\Http\Controllers\RegisterusersController@verifypan' || $r2 == 'App\Http\Controllers\RegisterusersController@verifybankaccount' || $r2 == 'App\Http\Controllers\RegisterusersController@withdraw_amount' || $r2 == 'App\Http\Controllers\RegisterusersController@adminwalletinfo' || $r2 == 'App\Http\Controllers\RegisterusersController@viewreferalsummary'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-user"></i></span>
                    <span class="pcoded-mtext">User Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == 'App\Http\Controllers\RegisterusersController@viewregisterusers' || $r2 == 'App\Http\Controllers\RegisterusersController@userswallet' || $r2 == 'App\Http\Controllers\RegisterusersController@verifypan' || $r2 == 'App\Http\Controllers\RegisterusersController@verifybankaccount' || $r2 == 'App\Http\Controllers\RegisterusersController@withdraw_amount' || $r2 == 'App\Http\Controllers\RegisterusersController@adminwalletinfo' || $r2 == 'App\Http\Controllers\RegisterusersController@viewreferalsummary'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\RegisterusersController@viewregisterusers' ){ echo 'acct'; } ?>" href="<?php echo action('RegisterusersController@viewregisterusers')?>">View all users</a></li>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\RegisterusersController@userswallet' ){ echo 'acct'; } ?>" href="<?php echo action('RegisterusersController@userswallet')?>">Users Wallet Summary</a></li>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\RegisterusersController@verifypan' ){ echo 'acct'; } ?>" href="<?php echo action('RegisterusersController@verifypan')?>">View all Pan Verification Requests</a></li>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\RegisterusersController@verifybankaccount' ){ echo 'acct'; } ?>" href="<?php echo action('RegisterusersController@verifybankaccount')?>">View all Bank Account Verification Requests</a></li>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\RegisterusersController@withdraw_amount' ){ echo 'acct'; } ?>" href="<?php echo action('RegisterusersController@withdraw_amount')?>">View all Withdraw Requests</a></li>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\RegisterusersController@adminwalletinfo' ){ echo 'acct'; } ?>" href="<?php echo action('RegisterusersController@adminwalletinfo')?>">Admin wallet</a></li>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\RegisterusersController@viewreferalsummary' ){ echo 'acct'; } ?>" href="<?php echo action('RegisterusersController@viewreferalsummary')?>">Refer Summary</a></li>
                    <li><a class="<?php if($r2 == 'App\Http\Controllers\RegisterusersController@verifynetelleraccount' ){ echo 'acct'; } ?>" href="<?php echo action('RegisterusersController@verifynetelleraccount')?>">View all Neteller Account Verification Requests</a></li>
                </ul>
            </li>
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-money"></i></span>
                    <span class="pcoded-mtext">Amount Deduction</span>
                </a>
                <ul class="pcoded-submenu">
                    <li><a class="" href="<?php echo action('DeductionController@findallusers')?>">Find Users</a></li>
                </ul>
            </li>
        </ul>    
    </div>
</nav>
<!-- [ navigation menu ] end -->
