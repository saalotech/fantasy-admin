<!-- [Side navigation menu ] start -->
<?php
$r1 = Route::getCurrentRoute()->getAction();
$r2 = $_SERVER['REQUEST_URI'];
$r3 = Route::currentRouteName();

use App\Http\Controllers\Admin\Admin\DashboardController;
use App\Http\Controllers\Admin\MatchesController;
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
                <a href="{{ route('dashboard') }}">
                    <img class="img-menu-user img-radius" src="{{URL::asset('images/icon_6.png')}}" alt="User-Profile-Image">
                </a>
                <div class="user-details">
                    <p id="more-details">Settings<i class="feather icon-chevron-down m-l-10"></i></p>
                </div>
            </div>
            <div class="main-menu-content">
                <ul>
                    <li class="more-details">
                        <a href="{{ route('viewprofile') }}">
                            <i class="feather icon-user"></i>Profile
                        </a>
                        <a href="{{ route('admin_changepassword') }}">
                            <i class="feather icon-settings"></i>Change Password
                        </a>
                        <a class="dropdown-item" href=""
                                    onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">
                                    <i class="feather icon-log-out"></i> {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="" method="POST" style="display: none;">
                                    @csrf
                                </form>
                    </li>
                </ul>
            </div>
        </div>
        <div class="pcoded-navigation-label">Navigation<br>{{$r2}}</div>



        <ul class="pcoded-item pcoded-left-item ">

            <li class="pcoded-hasmenu <?php if($r2 == "{{ route('dashboard') }}"){echo "pcoded-trigger";} ?>">

                <a  class="waves-effect waves-dark <?php if($r2 == '{{ route("dashboard") }}' ){ echo 'acct'; } ?>" href="{{ route('dashboard') }}">
                    <span class="pcoded-micon"><i class="fa fa-dashboard"></i></span>
                    <span class="pcoded-mtext">Dashboard</span>
                </a>
            </li>

{{-- 
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-gift"></i></span>
                    <span class="pcoded-mtext">Referal Program</span>
                </a>
                <ul class="pcoded-submenu">
                     <li class="">
                     <a  href="{{url('referal')}}" class="waves-effect waves-dark">
                            <span class="pcoded-mtext">New Referal</span>
                        </a>
                    </li>

                </ul>
            </li> --}}
            <li class="pcoded-hasmenu <?php if($r2 == '/dashboard/series' || $r2 == '/dashboard/series/create' ){echo "pcoded-trigger";} ?>">

                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="feather icon-sliders"></i></span>
                    <span class="pcoded-mtext">Series Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/dashboard/series/create'  || $r2 == '/dashboard/series'  ){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a class=" waves-effect waves-dark <?php if($r2 == '/dashboard/series/create' ){ echo 'acct'; } ?>" href='{{ route("series.create") }}'>
                         <span class="pcoded-mtext">Create New Series</span>
                         </a>
                    </li>
                    <li class="">
                        <a class=" waves-effect waves-dark <?php if($r2 == '/dashboard/series' ){ echo 'acct'; } ?>" href='{{ route("series.index") }}'>
                            <span class="pcoded-mtext">View all Series</span>
                        </a>
                    </li>
                </ul>
            </li>
            {{-- State List --}}
            <li class="pcoded-hasmenu <?php if($r2 == '/dashboard/states' || $r2 == '/dashboard/states/create' ){echo "pcoded-trigger";} ?>">

                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="feather icon-sliders"></i></span>
                    <span class="pcoded-mtext">State Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/dashboard/states' || $r2 == '/dashboard/states/create' ){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a class="waves-effect waves-dark <?php if($r2 == '/dashboard/states/create' ){ echo 'acct'; } ?>" href='{{route("states.create")}}'>
                            <span class="pcoded-mtext">Create new State</span>
                        </a>
                    </li>
                    <li class="">
                        <a class=" waves-effect waves-dark <?php if($r2 == '/dashboard/states' ){ echo 'acct'; } ?>" href='{{route("states.index")}}'>
                            <span class="pcoded-mtext">View all States</span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/view-all-team' ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-group"></i></span>
                    <span class="pcoded-mtext">Teams Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/view-all-team' ){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '/main-admin/view-all-team' ){ echo 'acct'; } ?>" href='{{ route("team.viewteams") }}'>View all Teams</a></li>
                </ul>
            </li>



            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/allplayer' ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-group"></i></span>
                    <span class="pcoded-mtext">Players Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/allplayer' ){echo 'style="display:block;"';} ?>>
                    <li class="active">
                        <a class="waves-effect waves-dark <?php if($r2 == '/main-admin/allplayer' ){ echo 'acct'; } ?>" href='{{ route("players.viewplayers") }}'>
                            <span class="pcoded-mtext">View all players</span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="pcoded-hasmenu <?php if($r2 == '/matchmapping' || $r2 == '/all_matches'|| $r2 == '/orderupcomingmatch'|| $r2 == '/updateplaying'){echo "pcoded-trigger";} ?> ">

                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-gamepad"></i></span>
                    <span class="pcoded-mtext">Match Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '{{ route("matches.matchmapping") }}' || $r2 == '/all_matches'|| $r2 == '/orderupcomingmatch'|| $r2 == '/updateplaying'){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a class="waves-effect waves-dark <?php if($r2 == '/matchmapping' ){ echo 'acct'; } ?>" href='{{ route("all.matches.matchmapping") }}'>
                            <span class="pcoded-mtext">View all Upcoming Matches</span>
                        </a>
                    </li>
                    <li class="">
                        <a class="waves-effect waves-dark <?php if($r2 == '/all_matches' ){ echo 'acct'; } ?>" href='{{ route("all.matches.all_matches") }}'>
                            <span class="pcoded-mtext">View all Matches</span>
                        </a>
                    </li>
                    <li class="">
                        <a class="waves-effect waves-dark <?php if($r2 == '/orderupcomingmatch' ){ echo 'acct'; } ?>" href='{{ route("all-orderupcomingmatch") }}'>
                            <span class="pcoded-mtext">Update Matches Orders</span>
                        </a>
                    </li>
                    <li class="">
                        <a class="waves-effect waves-dark <?php if($r2 == '/updateplaying' ){ echo 'acct'; } ?>" href='{{route("playing.updateplaying11")}}'>
                            <span class="pcoded-mtext">Update Playing XI</span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="pcoded-hasmenu <?php if($r2 == '/view_contest_category' || $r2 == "/main-admin/add-new-master-contest" || $r2 == "/main-admin/viewcontests" || $r2 == "/main-admin/createcontest" ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-laptop"></i></span>
                    <span class="pcoded-mtext">Contest Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/view_contest_category' || $r2 == "/main-admin/add-new-master-contest" || $r2 == "/main-admin/viewcontests" || $r2 == "/main-admin/createcontest" ){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '/view_contest_category' ){ echo 'acct'; } ?>" href='{{ route("contest.view_contest_category") }}'>View all Contest Category</a></li>
                    <li><a class="<?php if($r2 == "/main-admin/add-new-master-contest" ){ echo 'acct'; } ?>" href="{{route('challenges.addglobalchallenge')}}">Create New Master Contest</a></li>
                    <li><a class="<?php if($r2 == "/main-admin/viewcontests" ){ echo 'acct'; } ?>"href="{{route('challenges.viewchallenges')}}">All Master Contest</a></li>
                    <li><a  class="<?php if($r2 == "/main-admin/createcontest" ){ echo 'acct'; } ?>" href="{{route('challenges.createchallenge')}}">Import Contests In Match</a></li>
                </ul>
            </li>


            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/allregisterusers' || $r2 == '/main-admin/userswallet' || $r2 == '/main-admin/verifypan' || $r2 =='/main-admin/verifybankaccount' || $r2 =='/main-admin/withdraw_amount' || $r2 == '/main-admin/adminwalletinfo' || $r2 == '/main-admin/viewreferalsummary' || $r2 == '/main-admin/verifynetelleraccount'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-user"></i></span>
                    <span class="pcoded-mtext">User Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/allregisterusers' || $r2 == '/main-admin/userswallet' || $r2 == '/main-admin/verifypan' || $r2 == '/main-admin/verifybankaccount' || $r2 == '/main-admin/withdraw_amount' || $r2 == '/main-admin/adminwalletinfo' || $r2 == '/main-admin/viewreferalsummary' || $r2 == '/main-admin/verifynetelleraccount'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '/main-admin/allregisterusers' ){ echo 'acct'; } ?>" href= '{{route("allregisterusers")}}'>View all users</a></li>
                     <li>
                        <a class="<?php if($r2 == '/main-admin/verifynetelleraccount' ){ echo 'acct'; } ?>" href='{{route("view-qr")}}'>View QR Code</a>
                    </li><li>
                        <a class="<?php if($r2 == '/main-admin/verifynetelleraccount' ){ echo 'acct'; } ?>" href='{{route("add-qr")}}'>Add QR Code</a>
                    </li>
                    <li><a class="<?php if($r2 == '/main-admin/userswallet' ){ echo 'acct'; } ?>" href='{{route("userswallet")}}'>Users Wallet Summary</a></li>

                    <li><a class="<?php if($r2 == '/main-admin/verifypan' ){ echo 'acct'; } ?>" href='{{route("verifypan")}}'>View all Pan Verification Requests</a></li>
                    
                    <li><a class="<?php if($r2 == '/main-admin/verifybankaccount'){ echo 'acct'; } ?>" href='{{route("verifybankaccount")}}'>View all Bank Account Verification Requests</a></li>
                    
                    <li><a class="<?php if($r2 == '/main-admin/withdraw_amount' ){ echo 'acct'; } ?>" href='{{route("withdraw_amount")}}'>View all Withdraw Requests</a></li>
                    <li><a class="<?php if($r2 == '/main-admin/adminwalletinfo' ){ echo 'acct'; } ?>" href='{{route("adminwalletinfo")}}')?>Admin wallet</a></li>
                    <li><a class="<?php if($r2 == '/main-admin/viewreferalsummary' ){ echo 'acct'; } ?>" href='{{route("viewreferalsummary")}}'>Refer Summary</a></li>
                    <li><a class="<?php if($r2 == '/main-admin/verifynetelleraccount' ){ echo 'acct'; } ?>" href='{{route("verifynetelleraccount")}}'>View all Neteller Account Verification Requests</a></li>

                </ul>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/deduction-findusers' || $r2 == '/main-admin/deduction-winningadjust'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-money"></i></span>
                    <span class="pcoded-mtext">Amount Deduction</span>
                </a>
    
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/deduction-findusers' || $r2 == '/main-admin/deduction-winningadjust'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '/main-admin/deduction-findusers' ){ echo 'acct'; } ?>" href='{{route("/deduction-findusers")}}'>Find Users</a></li>
                    <li><a class="<?php if($r2 == '/main-admin/deduction-winningadjust' ){ echo 'acct'; } ?>" href='{{route("/deduction-winningadjust")}}'>Match Winning Reversal</a></li>
                </ul>
            </li>



            <li class="pcoded-hasmenu <?php if($r2 == '/report' ||$r2 == '{{route("Via-Paytm")}}' || $r2 == '{{route("Via-Netbanking")}}' || $r2 == '{{route("Via-Card")}}' || $r2 == '{{route("Via-Upi")}}'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-gift"></i></span>
                    <span class="pcoded-mtext">Received Fund</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/report' ||$r2 == '{{route("Via-Paytm")}}' || $r2 == '{{route("Via-Netbanking")}}' || $r2 == '{{route("Via-Card")}}' || $r2 == '{{route("Via-Upi")}}'){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a class="<?php if($r2 == '/report' ){ echo 'acct'; } ?>" href="{{route('report')}}" class="waves-effect waves-dark">
                            <span class="pcoded-mtext">Receive Report</span>
                        </a>
                    </li>
                    <!--<li class="">-->
                <!--    <a class="<?php if($r2 == '{{route("Via-Paytm")}}' ){ echo 'acct'; } ?>" href="{{route('Via-Paytm')}}" class="waves-effect waves-dark">-->
                    <!--        <span class="pcoded-mtext">Via Paytm</span>-->
                    <!--    </a>-->
                    <!--</li>-->
                    <!-- <li class="">-->
                <!--    <a class="<?php if($r2 == '{{route("Via-Netbanking")}}' ){ echo 'acct'; } ?>" href="{{route('Via-Netbanking')}}" class="waves-effect waves-dark">-->
                    <!--        <span class="pcoded-mtext">Via NetBanking</span>-->
                    <!--    </a>-->
                    <!--</li>-->
                    <!-- <li class="">-->
                <!--    <a  class="<?php if($r2 == '{{route("Via-Card")}}' ){ echo 'acct'; } ?>" href="{{route('Via-Card')}}" class="waves-effect waves-dark">-->
                    <!--        <span class="pcoded-mtext">Via Debit/Credit Card </span>-->
                    <!--    </a>-->
                    <!--</li>-->
                    <!-- <li class="">-->
                <!--    <a class="<?php if($r2 == '{{route("Via-Upi")}}' ){ echo 'acct'; } ?>" href="{{route('Via-Upi')}}" class="waves-effect waves-dark">-->
                    <!--        <span class="pcoded-mtext">Via UPI</span>-->
                    <!--    </a>-->
                    <!--</li>-->
                </ul>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/addoffers' || $r2 == '/main-admin/getOffers' || $r2 == '/main-admin/getdeposit' ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-gift"></i></span>
                    <span class="pcoded-mtext">Offers Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/addoffers' || $r2 == '/main-admin/getOffers'  || $r2 == '/main-admin/getdeposit' ){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a  class="<?php if($r2 == '/main-admin/addoffers' ){ echo 'acct'; } ?>"  href='{{route("addoffers")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">Add New Offer</span>
                        </a>
                    </li>
                    <!--<li class="">-->
                    <!--    <a href="<php echo action('OffersController@offerhistory');?>" class="waves-effect waves-dark">-->
                    <!--        <span class="pcoded-mtext">Offer Utilization History</span>-->
                    <!--    </a>-->
                    <!--</li>-->
                    <li class="">
                        <a class="<?php if($r2 == '/main-admin/getOffers' ){ echo 'acct'; } ?>"  href='{{route("getOffers")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">View All Offers</span>
                        </a>
                    </li>
                    <li  class="">
                        <a class="<?php if($r2 == '/main-admin/getdeposit' ){ echo 'acct'; } ?>" href='{{route("getdeposit")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">View All Cashback Offers</span>
                        </a>
                    </li>

                </ul>
            </li>


            <li class="pcoded-hasmenu <?php if($r2 == '/amount_offer' || $r2 == '/view_amount_offer' ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-money"></i></span>
                    <span class="pcoded-mtext">1<sup>st</sup> Time Deposit Offer</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/amount_offer' || $r2 == '/view_amount_offer' ){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a class="<?php if($r2 == '/amount_offer' ){ echo 'acct'; } ?>" href='{{route("amount-offer")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">Create 1<sup>st</sup> Time Deposit Offer</span>
                        </a>
                        <a class="<?php if($r2 == '/view_amount_offer' ){ echo 'acct'; } ?>" href='{{route("view-amount-offer")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">View all 1<sup>st</sup> Time Deposit Offer</span>
                        </a>
                    </li>
                </ul>
            </li>


        <!--<li class="pcoded-hasmenu <?php if($r2 == 'App\Http\Controllers\Admin\CmsController@create_new' || $r2 == 'App\Http\Controllers\Admin\CmsController@cms_pages' ){echo "pcoded-trigger";} ?>">-->
            <!--    <a href="javascript:void(0)" class="waves-effect waves-dark">-->
            <!--        <span class="pcoded-micon"><i class="fa fa-file-text-o"></i></span>-->
            <!--        <span class="pcoded-mtext">CMS Pages</span>-->
            <!--    </a>-->
            <!--    <ul class="pcoded-submenu" <php if($r2 == 'App\Http\Controllers\Admin\CmsController@create_new' || $r2 == 'App\Http\Controllers\Admin\CmsController@cms_pages' ){echo 'style="display:block;"';} ?>>-->
            <!--        <li class="">-->
            <!--             <a  class="<php if($r2 == 'App\Http\Controllers\Admin\CmsController@create_new' ){ echo 'acct'; } ?>" href="<php echo action('CmsController@create_new');?>" class="waves-effect waves-dark">-->
            <!--             <span class="pcoded-mtext">Create New CMS Page</span>-->
            <!--            </a>-->
            <!--            <a class="<php if($r2 == 'App\Http\Controllers\Admin\CmsController@cms_pages' ){ echo 'acct'; } ?>" href="<php echo action('CmsController@cms_pages');?>" class="waves-effect waves-dark">-->
            <!--                <span class="pcoded-mtext">View all CMS Category</span>-->
            <!--            </a>-->
            <!--        </li>-->
            <!--     </ul>-->
            <!--</li>-->


            <li class="pcoded-hasmenu <?php if($r2 == '/add_module' || $r2 =='/update_referral' || $r2 == '/all_modules' ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-user-plus"></i></span>
                    <span class="pcoded-mtext">Reward Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/add_module' || $r2 == '/update_referral' || $r2 == '/all_modules' ){echo 'style="display:block;"';} ?>>
                    <li class="">
                        <a class="<?php if($r2 == '/add_module' ){ echo 'acct'; } ?>" href='{{route("add_module")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">Add New Rewards</span>
                        </a>
                        <a class="<?php if($r2 == '/update_referral' ){ echo 'acct'; } ?>" href='{{route("update_referral")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">Rewards Achievers Report</span>
                        </a>
                        <a class="<?php if($r2 == '/all_modules' ){ echo 'acct'; } ?>" href='{{route("all_modules")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">View all rewards</span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="pcoded-hasmenu <?php if($r2 == '/FAQ' || $r2 == '/All_FAQ' ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-question"></i></span>
                    <span class="pcoded-mtext">FAQ</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/FAQ' || $r2 == '/All_FAQ' ){echo 'style="display:block;"';} ?> >
                    <li class="">
                        <a class="<?php if($r2 == '/FAQ' ){ echo 'acct'; } ?>" href='{{route("FAQ")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">Add New Faq</span>
                        </a>
                        <a class="<?php if($r2 == '/All_FAQ' ){ echo 'acct'; } ?>" href='{{route("All_FQ")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">View all Faq</span>
                        </a>
                    </li>
                </ul>
            </li>
             <li class="pcoded-hasmenu <?php if($r2 == '/All_review'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-question"></i></span>
                    <span class="pcoded-mtext">Review Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/All_review'  ){echo 'style="display:block;"';} ?> >
                    <li class="">
                        <a class="<?php if($r2 == '/All_review' ){ echo 'acct'; } ?>" href='{{route("All_review")}}' class="waves-effect waves-dark">
                            <span class="pcoded-mtext">View All Reviews</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu <?php if($r2 == '/all_partners' || $r2 == '/all_my_partners' || $r2 == '/main-admin/viewreferreport'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-handshake-o"></i></span>
                    <span class="pcoded-mtext">Partners</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/all_partners' || $r2 == '/all_my_partners' || $r2 == '/main-admin/viewreferreport'){echo 'style="display:block;"';} ?>>
                    <li class="">
                    <li><a class="<?php if($r2 == '/all_partners' ){ echo 'acct'; } ?>"  href='{{route("/all_partners")}}'>View All Partner Request</a></li>
                    </li>
                    <li class="">
                    <li><a class="<?php if($r2 == '/all_my_partners' ){ echo 'acct'; } ?>"  href='{{route("/all_my_partners")}}'>View All My Partner</a></li>
                    </li>
                    <li class="">
                    <li><a class="<?php if($r2 == '/main-admin/viewreferreport' ){ echo 'acct'; } ?>"  href='{{route("viewreferreport")}}'>View All Affiliate link Report</a></li>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu <?php if($r2 == '/add_autosupport' || $r2 == '/view_autosupport'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-question"></i></span>.
                    <span class="pcoded-mtext">Auto Support Q&A</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/add_autosupport' || $r2 == '/view_autosupport'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '/add_autosupport' ){ echo 'acct'; } ?>" href='{{route("add_autosupport")}}'>Add Auto Support Q&A</a></li>
                    <li><a class="<?php if($r2 == '/view_autosupport' ){ echo 'acct'; } ?>" href='{{route("view_autosupport")}}'>View Auto Support Q&A</a></li>
                </ul>
            </li>

            <li class="pcoded-hasmenu <?php if($r2 == '/add_offerpromo' || $r2 == '/view_offerpromo'){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-cogs"></i></span>
                    <span class="pcoded-mtext">Offers & Promo Tools</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 ==  '/add_offerpromo' || $r2 ==  '/view_offerpromo'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 ==  '/add_offerpromo'){ echo 'acct'; } ?>" href= '{{route("add_offerpromo")}}'>Add Offers & Promo Tools</a></li>
                    <li><a class="<?php if($r2 == '/view_offerpromo' ){ echo 'acct'; } ?>" href='{{route("view_offerpromo")}}'>View Offers & Promo Tools</a></li>
                </ul>
            </li>

            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/match_result' || $r2 == '/main-admin/match_underReview' ){echo "pcoded-trigger";} ?>">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-registered"></i></span>
                    <span class="pcoded-mtext">Results Manager</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/match_result' || $r2 == '/main-admin/match_underReview'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '/main-admin/match_result' ){ echo 'acct'; } ?>" href="{{route('matches.match_result')}}">Match Result</a></li>
                    <li><a class="<?php if($r2 == '/main-admin/match_underReview' ){ echo 'acct'; } ?>" href="{{route('matches.match_underReview')}}">Under Review Matches</a></li>
                </ul>
            </li>


            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/gstreport' || $r2 == '/main-admin/profitloss' || $r2 == '/extrafunding'){echo "pcoded-trigger";} ?> ">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-file-o"></i></span>
                    <span class="pcoded-mtext">Reports</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/gstreport' || $r2 == '/main-admin/profitloss' || $r2 == '/extrafunding'){echo 'style="display:block;"';} ?>>

                    <li><a class="<?php if($r2 == '/main-admin/gstreport' ){ echo 'acct'; } ?>" href='{{route("gstreport")}}'>GST report</a></li>
                    <li><a class="<?php if($r2 == '/main-admin/profitloss' ){ echo 'acct'; } ?>" href='{{route("profitloss")}}'>Profit loss report</a></li>
                    <li><a class="<?php if($r2 == '/extrafunding' ){ echo 'acct'; } ?>" href='{{route("extrafunding")}}'>Extra Funding report</a></li>
                    <!--<li><a class="<php if($r2 == 'App\Http\Controllers\Admin\AnalyticsController@paymnetInOut' ){ echo 'acct'; } ?>" href="<php echo action('AnalyticsController@paymnetInOut')?>">Payment IN & Out</a></li>-->
                </ul>
            </li>

            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/viewprofit'){echo "pcoded-trigger";} ?> ">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-file-o"></i></span>
                    <span class="pcoded-mtext">Fund Management</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/viewprofit'){echo 'style="display:block;"';} ?>>

                    <li><a class="<?php if($r2 == '/main-admin/viewprofit' ){ echo 'acct'; } ?>" href='{{route("viewprofit")}}'>Net P/L Report</a></li>
                </ul>
            </li>




            <li class="pcoded-hasmenu <?php if($r2 == '/main-admin/pushnotifications' || $r2 == '/main-admin/emailnotifications' ||  $r2 == '/main-admin/smsnotification'){echo "pcoded-trigger";} ?> ">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-bell"></i></span>
                    <span class="pcoded-mtext">Notifications</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '/main-admin/pushnotifications' || $r2 == '/main-admin/emailnotifications' ||  $r2 == '/main-admin/smsnotification'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 =='/main-admin/pushnotifications' ){ echo 'acct'; } ?>" href='{{route("pushnotifications")}}'>Send Android App Notifications</a></li>
                    <li><a class="<?php if($r2 == '/main-admin/emailnotifications' ){ echo 'acct'; } ?>" href='{{route("emailnotifications")}}'>Send Email Notifications</a></li>
                    <li><a class="<?php if($r2 =='/main-admin/smsnotification' ){ echo 'acct'; } ?>" href='{{route("smsnotification")}}'>Send SMS Notifications</a>
                    </li>

                </ul>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == '{{route("view_page")}}'){echo "pcoded-trigger";} ?>">

                <a  class="waves-effect waves-dark <?php if($r2 == '{{route("view_page")}}e' ){ echo 'acct'; } ?>" href='{{route("view_page")}}'>
                    <span class="pcoded-micon"><i class="fa fa-dashboard"></i></span>
                    <span class="pcoded-mtext">Change Master password</span>
                </a>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == '{{route(add-slider")}}' || $r2 =='{{route("view-slide")}}'){echo "pcoded-trigger";} ?> ">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-bell"></i></span>
                    <span class="pcoded-mtext">Slider</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '{{route(add-slider")}}' || $r2 == '{{route("view-slide")}}'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '{{route(add-slider")}}' ){ echo 'acct'; } ?>" href='{{route("add-slider")}}'>Add Slider</a></li>
                    <li><a class="<?php if($r2 == '{{route("view-slide")}}' ){ echo 'acct'; } ?>" href='{{route("view-slide")}}'>View Slider</a></li>
                    </li>

                </ul>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == '{{route("bannernotifications")}}'){echo "pcoded-trigger";} ?>">

                <a  class="waves-effect waves-dark <?php if($r2 == '{{route("bannernotifications")}}' ){ echo 'acct'; } ?>" href='{{route("bannernotifications")}}'>
                    <span class="pcoded-micon"><i class="fa fa-dashboard"></i></span>
                    <span class="pcoded-mtext">Banner Notification</span>
                </a>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == '{{route("transaction_report")}}'){echo "pcoded-trigger";} ?>">

                <a  class="waves-effect waves-dark <?php if($r2 == '{{route("transaction_report")}}' ){ echo 'acct'; } ?>" href='{{route("transaction_report")}}'>
                    <span class="pcoded-micon"><i class="fa fa-dashboard"></i></span>
                    <span class="pcoded-mtext">Transaction Report</span>
                </a>
            </li>
            <li class="pcoded-hasmenu <?php if($r2 == '{{route("points")}}'){echo "pcoded-trigger";} ?>">

                <a  class="waves-effect waves-dark <?php if($r2 == '{{route("points")}}' ){ echo 'acct'; } ?>" href='{{route("points")}}'>
                    <span class="pcoded-micon"><i class="fa fa-dashboard"></i></span>
                    <span class="pcoded-mtext">Update Point</span>
                </a>
            </li>
            <!-- Referal System start-->
            <li class="pcoded-hasmenu <?php if($r2 == '{{route("viewreferal")}}'){echo "pcoded-trigger";} ?> ">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-cog"></i></span>
                    <span class="pcoded-mtext">Referral System</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 =='{{route("viewreferal")}}'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 =='{{route("viewreferal")}}' ){ echo 'acct'; } ?>" href='{{route("viewreferal")}}'>Referral System</a></li>
                    <li><a class="<?php if($r2 == '{{route("usersviewreferal")}}' ){ echo 'acct'; } ?>" href='{{route("usersviewreferal")}}'>User Referral System</a></li>
                </ul>
            </li>

            <li class="pcoded-hasmenu <?php if($r2 == '{{route("usersviewreferal")}}'){echo "pcoded-trigger";} ?> ">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-cog"></i></span>
                    <span class="pcoded-mtext">Deposit Commission</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '{{route("usersviewreferal")}}'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '{{route("usersviewreferal")}}' ){ echo 'acct'; } ?>" href='{{route("usersviewreferal")}}'>Deposit Commission</a></li>
                    <li><a class="<?php if($r2 == '{{route("foroneuser")}}' ){ echo 'acct'; } ?>" href='{{route("foroneuser")}}'>User Deposit Commission</a></li>
                </ul>
            </li>
            <!-- Referal System End-->
            <li class="pcoded-hasmenu <?php if($r2 == '{{route("general-tabs")}}'){echo "pcoded-trigger";} ?> ">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="fa fa-cog"></i></span>
                    <span class="pcoded-mtext">Setting</span>
                </a>
                <ul class="pcoded-submenu" <?php if($r2 == '{{route("general-tabs")}}'){echo 'style="display:block;"';} ?>>
                    <li><a class="<?php if($r2 == '{{route("general-tabs")}}' ){ echo 'acct'; } ?>" href='{{route("general-tabs")}}'>General Features</a></li>
                    <li><a class="<?php if($r2 == '{{route("aupaymentmodeth")}}' ){ echo 'acct'; } ?>" href='{{route("aupaymentmodeth")}}'>Paymet Mode</a></li>
                    <li><a class="<?php if($r2 == '{{route("forcelogout")}}' ){ echo 'acct'; } ?>" href='{{route("forcelogout")}}'>Force Logout</a></li>
                </ul>
            </li>
            
        </ul>

    </div>
</nav>
<!-- [ navigation menu ] end -->
