<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sports Inning | Fantasy Football | | ADMIN</title>
    <link rel="stylesheet" type="text/css" href="<?php echo URL::asset('assets/bootstrap/css/bootstrap.min.css')?>">
    <!-- waves.css -->
    <link rel="stylesheet" href="<?php echo URL::asset('assets/waves/css/waves.min.css')?>" type="text/css" media="all">
    <!-- feather icon -->
    <link rel="stylesheet" type="text/css" href="<?php echo URL::asset('assets/feather/css/feather.css')?>">
    <!-- themify-icons line icon -->
    <link rel="stylesheet" type="text/css" href="<?php echo URL::asset('assets/themify-icons/themify-icons.css')?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" type="text/css" href="<?php echo URL::asset('assets/font-awesome/css/font-awesome.min.css')?>">
    <!-- Style.css -->
    <link rel="stylesheet" type="text/css" href="<?php echo URL::asset('css/admin/style.css')?>">
    <link rel="stylesheet" type="text/css" href="<?php echo URL::asset('css/admin/pages.css')?>">
    <link rel="stylesheet" type="text/css" href="<?php echo URL::asset('css/admin/widget.css')?>">
</head>
<style>
    body{
        overflow-x:hidden;
    }
    #styleSelector{
        display:none;
    }
    .fixed-button{
        display:none;
    }
</style>
<body>
    @yield('content')

    <script type="text/javascript" src="<?php echo URL::asset('assets/jquery/js/jquery.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('assets/jquery-ui/js/jquery-ui.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('assets/popper.js/js/popper.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('assets/bootstrap/js/bootstrap.min.js')?>"></script>
    <!-- waves js -->
    <script src="<?php echo URL::asset('assets/waves/js/waves.min.js')?>"></script>
    <!-- jquery slimscroll js -->
    <script type="text/javascript" src="<?php echo URL::asset('assets/jquery-slimscroll/js/jquery.slimscroll.js')?>"></script>
    <!-- modernizr js -->
    <script type="text/javascript" src="<?php echo URL::asset('assets/modernizr/js/modernizr.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('assets/modernizr/js/css-scrollbars.js')?>"></script>
    <!-- i18next.min.js -->
    <script type="text/javascript" src="<?php echo URL::asset('assets/i18next/js/i18next.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('assets/i18next-xhr-backend/js/i18nextXHRBackend.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('assets/i18next-browser-languagedetector/js/i18nextBrowserLanguageDetector.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('assets/jquery-i18next/js/jquery-i18next.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('js/admin/common-pages.js')?>"></script>
    <script src="<?php echo URL::asset('js/admin/pcoded.min.js')?>"></script>
    <script src="<?php echo URL::asset('js/admin/vertical/vertical-layout.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('js/admin/custom-dashboard.min.js')?>"></script>
    <script type="text/javascript" src="<?php echo URL::asset('js/admin/script.min.js')?>"></script>
    <script>
        $(".error-message").delay(5000).fadeOut();
    </script>
</body>
</html>

