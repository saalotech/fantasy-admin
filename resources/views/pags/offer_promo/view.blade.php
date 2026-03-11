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
                @include('includes.admin-sidebar')
                
                <!-- [ navigation menu ] end -->
                <div class="pcoded-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="page-header-title">
                                        <h4 class="m-b-10">View All Offers & Promo Tools</h4>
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
                                            <a href="#!">Offers & Promo Tools</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ breadcrumb ] end -->
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <!-- Zero config.table start -->
                                                <div class="card">
                                                    <div class="card-block">
                                                        <div class="dt-responsive">
                                                           <a class="pull-right btn btn-primary" href="<?php echo action('Offer_promoController@add')?>" >Add New Offers & Promo Tools</a>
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
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <!-- Zero config.table start -->
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>All Offers & Promo Tools</h5>
                                                    </div>
                                                    <div class="card-block">
                                                       <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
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
                                                                <table id="faqtable" class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                                                  <thead>
                                                                    <tr role="row">
                                                                        <th class="sorting_asc" style="width:40px;">S No.</th>
                                                                        <th class="sorting_asc">Title</th>
                                                                        <th class="sorting_asc">Description</th>
                                                                        <th class="sorting_asc">Youtube</th>
                                                                        <th class="sorting_asc">Image</th>
                                                                        <th class="sorting">Action</th>
                                                                    </tr>
                                                                  </thead>
                                                                </table>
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
<script type="text/javascript">
    $(document).ready(function() {    

    $.fn.dataTable.ext.errMode = 'none';

        $('#faqtable').DataTable({
             "processing": true,
             "sAjaxSource":'<?php echo asset('/vt_offerpromo');?>',
             "dom": 'lBfrtip',
             "buttons": [
                {
                    extend: 'collection',
                    text: 'Export',
                    buttons: [
                        'copy',
                        'excel',
                        'csv',
                        'pdf',
                        'print'
                    ]
                }
            ]
        });
        
});
</script>