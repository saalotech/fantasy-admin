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
<script type="text/javascript" src="{{ asset('admin/assets/jquery/js/jquery.min.js') }}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/datatables.min.css') }}">
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<!-- <script type="text/javascript" src="< //echo URL::asset('public/admin/assets/datatables.min.js') }}"></script> -->
<script type="text/javascript" src="{{ asset('admin/js_admin/admin/jquery.datetimepicker.full.js') }}"></script>

<script type="text/javascript" src="{{ asset('admin/assets/jquery-ui/js/jquery-ui.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/popper.js/js/popper.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/bootstrap/js/bootstrap.min.js') }}"></script>
<!-- waves js -->
<script src="{{ asset('admin/assets/waves/js/waves.min.js') }}"></script>
<!-- jquery slimscroll js -->
<script type="text/javascript"
        src="{{ asset('admin/assets/jquery-slimscroll/js/jquery.slimscroll.js') }}"></script>
<!-- modernizr js -->
<script type="text/javascript" src="{{ asset('admin/assets/modernizr/js/modernizr.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/modernizr/js/css-scrollbars.js') }}"></script>
<!-- i18next.min.js -->
<script type="text/javascript" src="{{ asset('admin/assets/i18next/js/i18next.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('admin/assets/i18next-xhr-backend/js/i18nextXHRBackend.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('admin/assets/i18next-browser-languagedetector/js/i18nextBrowserLanguageDetector.min.js') }}"></script>
<!--<script type="text/javascript" src="<php echo URL::asset('admin/assets/jquery-i18next/js/jquery-i18next.min.js') }}"></script>-->
<script type="text/javascript" src="{{ asset('admin/js_admin/admin/common-pages.js') }}"></script>
<script src="{{ asset('admin/js_admin/admin/pcoded.min.js') }}"></script>
<script src="{{ asset('admin/js_admin/admin/vertical/vertical-layout.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/js_admin/admin/custom-dashboard.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/js_admin/admin/script.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/datepicker.js') }}"></script>
<script src="{{ asset('admin/assets/ckeditor/ckeditor.js') }}"></script>
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
        });
    });
    $(".alert").delay(3000).fadeOut();
</script>
<script type="text/javascript">
    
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
