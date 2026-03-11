@extends('layouts.master')
@section('style')
    <style type="text/css">--}}
        .btn {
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
                            <h4 class="m-b-10">Winning Adjustment</h4>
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
                                <a href="#!">Winning Adjustment</a>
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
                                    <div class="card-block">
                                        <div class="dt-responsive">
                                            <a class="pull-right btn btn-primary" href='{{("/deduction-winningadjust")}}'> Winning Adjustment</a>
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
                                        <form action='{{("/deduction-winningadjust")}}' method="get">
                                            <?php
                                            $matchkey="";
                                            if(isset($_GET['matchkey'])){
                                                $email = $_GET['matchkey'];
                                            }
                                            
                                            ?>
                                            <input type="hidden" name="searchmatchkey" value="1">
                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                <input type="text" name="matchkey"  value="<?php echo $matchkey;?>" class="form-control" placeholder="Search By Match Key">
                                            </div>
                                           
                                            <div class="col-md-3 col-sm-3" style="float: left;">
                                                <input type="submit" class="btn btn-info" value="Search Matchkey">
                                                <a href='{{("/deduction-winningadjust")}}' class="btn btn-info">Reset</a>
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
    <div class="pcoded-inner-content">
        <!-- Main-body start -->
        <div class="main-body">
            <div class="page-wrapper">
                <!-- Page-body start -->
                <div class="page-body">
                    <div class="row">
                        <?php
                        if(isset($matches)){
                        if(!empty($matches)){
                        ?>
                        <div class="col-sm-12">
                            <!-- Zero config.table start -->
                            <div class="card">
                                <div class="card-header">
                                    <h5>Winning Adjustment</h5>
                                    <div class="pull-right">Showing {{($matches->currentpage()-1)*$matches->perpage()+1}} to {{$matches->currentpage()*$matches->perpage()}}
                                        of  {{$matches->total()}} entries
                                    </div>

                                </div>
                               
                                <div class="card-block">
                                    <div class="dt-responsive table-responsive">
                                        <?php echo App\Helpers\Helpers::errormessage($errors);?>
                                        <?php echo App\Helpers\Helpers::flashMessage();?>
                                        <table class="table table-striped table-bordered dataTable no-footer text-center" role="grid" aria-describedby="datatable_info">
                                            <thead>
                                            <tr role="row">
                                                <th class="sorting_asc">S. No.</th>
                                                <th class="sorting_asc">Matchkey</th>
                                                <th class="sorting_asc">Match Name</th>
                                                <th class="sorting_asc">Title</th>
                                                <th class="sorting_asc">Series Name</th>
                                                <th class="sorting_asc">Match Date</th>
                                                <th class="sorting_asc">Total Team Count</th>
                                                <th class="sorting_asc">Total Refund</th>
                                                <th class="sorting">Action</th>

                                            </tr>
                                            </thead>
                                            <?php $n = 1; ?>
                                            <tbody>
                                            <?php if($matches->first()){ ?>
                                            <?php $sno=($matches->currentpage()-1)*$matches->perpage()+1;?>
                                            <?php foreach($matches as $matche){
                                            $sno++;
                                            ?>
                                            <tr role="row" class="odd" style="<?php if($matche->final_status!='winnerdeclared'){ echo 'color:red;'; } ?>">
                                                <td class="sorting_1"><?php echo $n;?></td>
                                                <td class="sorting_1"><?php echo $matche->matchkey;?></td>
                                                <td class="sorting_1"><?php echo $matche->short_name;?></td>
                                                <td class="sorting_1"><?php echo $matche->title;?></td>
                                                <td class="sorting_1"><?php echo $matche->season;?></td>
                                                <td class="sorting_1"><?php echo $matche->start_date;?></td>
                                                <td class="sorting_1"><?php echo $matche->totalJoinedTeams;?></td>
                                                <td class="sorting_1"><?php echo $matche->totalrefundamt;?></td>
                                              <td><a data-toggle="modal" data-target="#deductmoneymodal<?php echo $matche->matchkey;?>" class="btn btn-primary" style="cursor:pointer;color:white"><i class="fa fa-minus-circle"></i> Deduct</a></td>
                                                <div id="deductmoneymodal<?php echo $matche->matchkey;?>" class="modal fade abc" role="dialog" style="z-index: 0.2%;">
                                                    <div class="modal-dialog">
                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Deduct Money on wrong money distribution  <?php echo $matche->matchkey;?> (Match Key:- <?php echo $matche->matchkey;?>)</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="<?php echo action('DeductionController@deductnewmoney');?>" method="post">
                                                                    {{csrf_field()}}
                                                                    <input type="hidden" value="<?php echo $matche->matchkey?>" name="matchkey" id="matchkey">
                                                                    <div class="col-md-12 col-sm-12 form-group">
                                                                        <label> Enter Your Master Password </label>
                                                                        <input type="password"  name="master" class="form-control" placeholder="Enter password here" required="required">
                                                                    </div>
                                                                    <div class="col-md-12 col-sm-12 form-group">
                                                                        <input type="submit" class="btn btn-info ab" value="Submit" data-toggle="modal" data-target="#key">
                                                                    </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </tr>
                                            <?php $n++; } ?>
                                            <?php } else{
                                            ?>
                                            <tr role="row" class="odd">
                                                <td colspan="7" style="text-align:center">No Results Available</td>
                                            </tr>
                                            <?php
                                            }?>
                                            </tbody>
                                        </table>
                                        {{$matches->appends(Request::except('page'))->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <?php } ?>
                    </div>
                </div>
                <!-- Page-body end -->
            </div>
        </div>
    </div>
       
    </div>
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
{{--@include('includes.admin-footer')--}}

@section('javascript')
    <script type="text/javascript">

        $(document).on("click", ".ab", function () {
            $('.abc').modal("hide");
            var a = $('#amount').val();
            var c = $('#description').val() ;
            var b = $('#Sel_BankApproval').val() ;
            var d = $('#userid').val() ;

            $(".abcd #amount").val(a);
            $(".abcd #bonustype").val(b);
            $(".abcd #description").val(c);
            $(".abcd #userid").val(d);
        });
    </script>
@endsection
