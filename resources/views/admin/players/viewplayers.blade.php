{{--@include('includes.mainheader')--}}
{{--<div id="pcoded" class="pcoded">--}}
{{--        <div class="pcoded-overlay-box"></div>--}}
{{--        <div class="pcoded-container navbar-wrapper">--}}
{{--	@include('includes.admin-header')--}}
{{-- --}}
{{--        <!-- [ chat message ] end -->--}}
{{--        <div class="pcoded-main-container">--}}
{{--            <div class="pcoded-wrapper">--}}
{{--                @include('includes.admin-sidebar')--}}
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
                            <h4 class="m-b-10">All Players list</h4>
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
                                <a href="#!">All Players list</a>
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
                                            <form action= '{{route("players.viewplayers")}}' method="get">
                                                <?php
                                                $team="";$playername="";$role="";
                                                if(isset($_GET['team'])){
                                                    $team = $_GET['team'];
                                                }
                                                if(isset($_GET['playername'])){
                                                    $playername = $_GET['playername'];
                                                }
                                                if(isset($_GET['role'])){
                                                    $role = $_GET['role'];
                                                }
                                                ?>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <select class="form-control " name="role" id="role">
                                                        <option value="">Select Role</option>
                                                        <option value="batsman" <?php if($role=='batsman'){ echo 'selected'; }?>>Batsman</option>
                                                        <option value="bowler" <?php if($role=='bowler'){ echo 'selected'; }?>>Bowler</option>
                                                        <option value="allrounder" <?php if($role=='allrounder'){ echo 'selected'; }?>>All rounder</option>
                                                        <option value="keeper" <?php if($role=='keeper'){ echo 'selected'; }?>>Wicket Keeper</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="text" name="playername"  value="<?php echo $playername;?>" class="form-control" placeholder="Search By Name" id="name">
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <select class="form-control " name="team" id="team">
                                                        <option value="">Select Team</option>
                                                        <?php
                                                        if(!empty($findallteams)){
                                                        foreach($findallteams as $teams){
                                                        ?>
                                                        <option value="<?php echo $teams->id;?>" <?php if($team==$teams->id){ echo 'selected'; }?>><?php echo ucwords($teams->team);?></option>
                                                        <?php
                                                        }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 col-sm-3" style="float: left;">
                                                    <input type="submit" class="btn btn-info" value="Search Players">
                                                    <a href='{{route("players.viewplayers")}}' class="btn btn-info">Reset</a>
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
                            <div class="col-sm-12">
                                <!-- Zero config.table start -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5>All Players list</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <table id="simpletable" class="table table-striped table-bordered nowrap" id="simpletable">
                                                <thead>
                                                <tr>
                                                    <th>S No.</th>
                                                    <th>Player Name</th>
                                                    <th>Player Key</th>
                                                    <th>Role</th>
                                                    <th>Image</th>
                                                    <th>Credit</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>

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
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}


@endsection
{{--@include('includes.admin-footer')--}}
@section('javascript')
<script>
    function updateplayer(id,role,credit){
        $("#credittd"+id).html('<input type="text" value="'+credit+'" name="role" id="getcredittd'+id+'" onkeypress="return isNumberKey(event)">');
        $("#updateplayer"+id).hide();
        $("#saveplayer"+id).show();
    }

    function saveplayer(id){
        var credit= $("#getcredittd"+id).val();
        if(credit>10){
            alert('You cannot enter credit of a player more than 10.');
        }else{
            $.ajax({
                type:'POST',
                url:'<?php echo asset('ajax/saveplayerroles');?>',
                data:'_token=<?php echo csrf_token();?>&id='+id+'&credit='+credit,
                success:function(data){
                    if(data==1){
                        $("#credittd"+id).html(credit);
                        $("#updateplayer"+id).show();
                        $("#saveplayer"+id).hide();
                    }
                }
            });
        }
    }
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var name = $('#name').val();
        var team = $('#team').val();
        var role = $('#role').val();
        $.fn.dataTable.ext.errMode = 'none';


        $('#simpletable').DataTable({
            "processing": true,
            "sAjaxSource":'<?php echo asset('main-admin/allplayers');?>?playername='+name+'&team='+team+'&role='+role,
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
@endsection
