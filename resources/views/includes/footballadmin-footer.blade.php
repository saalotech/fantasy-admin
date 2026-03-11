<style type="text/css">
    div.dt-button-collection button.dt-button, div.dt-button-collection div.dt-button, div.dt-button-collection a.dt-button {
        width: 100%;
    }

    .ellipsis {
        display: none;
    }

    #usertable_filter {
        display: none;
    }
</style>
<script>
    function isNumberKey(evt) {  <!--Function to accept only numeric values-->
        //var e = evt || window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode != 46 && charCode > 31
            && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }
</script>
<script type="text/javascript" src="{{ asset('assets/jquery/js/jquery.min.js') }}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/datatables.min.css') }}">
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<!-- <script type="text/javascript" src="< //echo URL::asset('public/assets/datatables.min.js') }}"></script> -->
<script type="text/javascript" src="{{ asset('js/admin/jquery.datetimepicker.full.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/jquery-ui/js/jquery-ui.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/popper.js/js/popper.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
<!-- waves js -->
<script src="{{ asset('assets/waves/js/waves.min.js') }}"></script>
<!-- jquery slimscroll js -->
<script type="text/javascript"
        src="{{ asset('assets/jquery-slimscroll/js/jquery.slimscroll.js') }}"></script>
<!-- modernizr js -->
<script type="text/javascript" src="{{ asset('assets/modernizr/js/modernizr.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/modernizr/js/css-scrollbars.js') }}"></script>
<!-- i18next.min.js -->
<script type="text/javascript" src="{{ asset('assets/i18next/js/i18next.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/i18next-xhr-backend/js/i18nextXHRBackend.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/i18next-browser-languagedetector/js/i18nextBrowserLanguageDetector.min.js') }}"></script>
<!--<script type="text/javascript" src="<php echo URL::asset('assets/jquery-i18next/js/jquery-i18next.min.js') }}"></script>-->
<script type="text/javascript" src="{{ asset('js/admin/common-pages.js') }}"></script>
<script src="{{ asset('js/admin/pcoded.min.js') }}"></script>
<script src="{{ asset('js/admin/vertical/vertical-layout.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/admin/custom-dashboard.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/admin/script.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/datepicker.js') }}"></script>
<script src="{{ asset('assets/ckeditor/ckeditor.js') }}"></script>
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
        });
    });
    $(".alert").delay(3000).fadeOut();
</script>
<script type="text/javascript">
    $.datetimepicker.setLocale('en');
    $('.datetimepickerget').datetimepicker({
        lang: 'en',
        formatDate: 'd.m.Y',
        step: 5,
        startDate: new Date()
    });
</script>
<script type="text/javascript">
    $('.datepicker').datepicker({
        lang: 'en',
        formatDate: 'd.m.Y',
        step: 5,
    });
</script>
