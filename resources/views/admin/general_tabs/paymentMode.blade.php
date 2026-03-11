@extends('layouts.master')
@section('style')
    <style type="text/css">
    </style>
@endsection
@section('content')
    <!-- [ navigation menu ] end -->
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="page-header-title">
                            <h4 class="m-b-10">Add Payment Mode</h4>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="javascript::void(0)">
                                    <i class="feather icon-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item"><a href='{{route("dashboard")}}'>Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="#!">Add Payment Mode</a>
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
                    <div class="page-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <!-- Zero config.table start -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Add Payment Mode</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                            <?php echo App\Helpers\Helpers::flashMessage();?>
                                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action='{{route("updatePaymentmode")}}' method="post" enctype="multipart/form-data">
                                                {{csrf_field()}}
                                                <div class="form-group">
                                                    <label class="control-label">Select Type</label>
                                                    @php
                                                    foreach($dataa as $paymodedataa)
                                                    $paymode[] = $paymodedataa->paymentmode;
                                                    @endphp
                                                    <input class="form-control" type="checkbox" name =paymentmode[] value="1" @php if(in_array(1,$paymode)) {echo "checked=checked";} else{ echo "";}@endphp >Paytm
                                                    <input class="form-control" type="checkbox" name =paymentmode[] value="2" @php if(in_array(2,$paymode)) {echo "checked=checked";} else{ echo "";}@endphp>RazorPay
                                                    <input class="form-control" type="checkbox" name =paymentmode[] value="3" @php if(in_array(3,$paymode)) {echo "checked=checked";} else{ echo "";}@endphp>CashFree
                                                
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                        <button type="submit" class="btn btn-success"><i class="fa fa-floppy-o" aria-hidden="true"></i>Submit</button>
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

        <!-------- end of banner view ----->
    </div>
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
