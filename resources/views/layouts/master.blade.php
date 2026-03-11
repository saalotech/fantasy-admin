<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>

    <?php
    $geturl = explode('/admin/main-admin/viewwinners/', $_SERVER['REQUEST_URI']);
    $geturl1 = explode('/admin/main-admin/match_points/', $_SERVER['REQUEST_URI']);
    $ttt = 'Sports Inning | Fantasy Cricket | | ADMIN';

    if (!empty($geturl)) {
        if (!empty($geturl[1])) {
            $ttt = 'View Winner Report - ' . $geturl[1];
        }
    }
    if (isset($listmatches)) {
        $ttt = 'Contest PL Report - ' . $listmatches->title;
    }
    if (!empty($geturl1)) {
        if (!empty($geturl1[1])) {
            $ttt = 'Master Api - Match Point ' . $geturl1[1];
        }
    }
    ?>

    <title>{{ $ttt }}</title>


    <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/waves/css/waves.min.css') }}" type="text/css" media="all">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/css_admin/admin/jquery.datetimepicker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/feather/css/feather.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/themify-icons/themify-icons.css') }}">
    {{--<link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/icofont/css/icofont.css') }}">--}}<!-- not working -->
    {{-- <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/font-awesome/css/font-awesome.min.css') }}">--}}
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/css_admin/admin/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/css_admin/admin/pages.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/css_admin/admin/widget.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/datepicker.css') }}">


    <style>
        body {
            overflow-x: hidden;
        }

        #styleSelector {
            display: none;
        }

        .fixed-button {
            display: none;
        }

        .btn {
            padding: 7px;
        }

        .slimScrollBar {
            width: 8px !important;
        }

        .alert-success {
            background: #5dda5d;
            color: white;
        }

        .alert-danger {
            background: red;
            color: white;
        } 

        tfoot {
            display: none;
        }
    </style>

    @yield('style')
</head>
<body>
<div id="pcoded" class="pcoded">
    <div class="pcoded-overlay-box"></div>
    <div class="pcoded-container navbar-wrapper">

    @include('includes.admin-header')
    <!-- [ chat message ] end -->
        <div class="pcoded-main-container">
            <div class="pcoded-wrapper">
                @include('includes.admin-sidebar')
                @yield('content')
            </div>
        </div>
    </div>
</div>

{{--Extend Admin Footer--}}
@include('includes.admin-footer')
@yield('javascript')

</body>
</html>>
