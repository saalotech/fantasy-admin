{{--@include('includes.mainheader')--}}
{{--<style type="text/css">--}}
{{--    .btn{--}}
{{--        padding: 3px 6px;--}}
{{--    }--}}
{{--</style>--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--    @include('includes.admin-header')--}}
{{-- --}}
{{--        <!-- [ chat message ] end -->--}}
{{--        <div class="pcoded-main-container">--}}
{{--            <div class="pcoded-wrapper">--}}
{{--                @include('includes.admin-sidebar')--}}
@extends('layouts.master')
@section('style')
    <style type="text/css">--}}
        .btn{
            padding: 3px 6px;
        }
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
                            <h4 class="m-b-10">All Contest list</h4>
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
                                <a href="#!">All Contest list</a>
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
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Contest Detail</h5>
                                        <?php $id= base64_encode(serialize($data->id)); ?>
                                        <a href="{{ route('challenges.vieweye',['id'=>$id]) }}" class="btn btn-primary pull-right" style="margin-left: 5px;">View all contests</a>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Winning Amount:</strong>
                                                    {{ $data->win_amount }}
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Entry Fee:</strong>
                                                    {{ $data->entryfee }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Maximum Users:</strong>
                                                    {{ $data->maximum_user }}
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Multiple Entry:</strong>
                                                    <?php if($data->multi_entry==1){ echo "Yes"; }else{ echo "Not Allowed"; };?>
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Is Running:</strong>
                                                    <?php if($data->is_running==1){ echo "Yes"; }else{ echo "No"; };?>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Confirm Contest:</strong>
                                                    <?php if($data->confirmed_challenge==1){ echo "Yes"; }else{ echo "No"; };?>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;">Is Bonus Allowed:</strong>
                                                    <?php if($data->is_bonus==1){ echo "Yes"; }else{ echo "	Not Allowed"; };?>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="form-group">
                                                    <strong style="margin-right: 10px;"> Bonus Percentage:</strong>
                                                    <?php if($data->is_bonus==1){
                                                        echo ($data->bonus_type == 'Amount') ? '₹'.$data->bonus_percentage : $data->bonus_percentage.'%';}
                                                    else{
                                                        echo "Bonus Is Not Allowed";}?>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Page-body end -->
            </div>
        </div>
        <?php $findallpricecards=DB::table('pricecards')->where('challenge_id',$data->id)->get(); ?>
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
                                        <div class="dt-responsive table-responsive">

                                            <table class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
                                                <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc">S No.</th>
                                                    <th class="sorting_asc">Min Position</th>
                                                    <th class="sorting_asc">Max Position</th>
                                                    <th class="sorting">wining users</th>
                                                    <th class="sorting">Each winner amount </th>
                                                    <th class="sorting">Each winner %</th>
                                                    <th class="sorting">Total amount</th>
                                                    <th class="sorting">Total % Amt</th>
                                                    <th class="sorting">Action</th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php $per = 0;
                                                $tper = 0;
                                                $tamt = 0;
                                                $twin = 0;
                                                if(!empty($findallpricecards)){
                                                $snoo=0;
                                                $countpricecards = count($findallpricecards);
                                                ?>
                                                <?php
                                                foreach($findallpricecards as $pricecars){
                                                $snoo++;
                                                ?>
                                                <tr role="row" class="odd">
                                                    <td><?php echo $snoo; ?></td>
                                                    <td><?php echo $pricecars->min_position; ?></td>
                                                    <td><?php echo $pricecars->max_position; ?></td>
                                                    <td><?php echo $pricecars->winners; ?></td>
                                                    <td><?php echo $pricecars->price; ?></td>
                                                    <td><?php echo $pricecars->price_per; ?></td>
                                                    <td><?php echo $pricecars->total; ?></td>
                                                    <?php $wamt = $data->win_amount; $ttt = $pricecars->total;
                                                    $totalper = 0;
                                                    if($ttt>0){
                                                        $totalper = ($ttt/$wamt)*100;
                                                    }
                                                    $tper = $tper+$totalper;
                                                    $tamt = $tamt+$ttt;
                                                    $twin = $twin+$pricecars->winners;
                                                    ?>
                                                    <td><?php echo $totalper; ?></td>
                                                    <!--	<td><php echo $pricecars->description; ?></td>-->
                                                    <?php if($snoo==$countpricecards){ ?>
                                                    <td><a class="delbtn" href="{{route('challenges.deletepricecard',['id'=>base64_encode(serialize($pricecars->id))])}}" onclick="return confirm('Do you really want to delete?');" > Delete </a></td>
                                                    <?php } ?>
                                                </tr>

                                                <?php
                                                }
                                                ?>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td>Total</td>
                                                    <?php ?>
                                                    <td><?php echo $twin; ?></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td><?php echo $tamt; ?></td>
                                                    <td><?php echo $tper; ?></td>
                                                    <td></td>
                                                </tr>
                                                <?php
                                                }
                                                ?>
                                                </tbody>
                                            </table>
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
    </div>
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}
