

@extends('layouts.master')
@section('style')
    <style type="text/css">
        .btn {
            padding: 7px;
        }
    </style>
@endsection
@section('content')
<div class="pcoded-inner-content">
    <!-- Main-body start -->
    <div class="main-body">
        <div class="page-wrapper">
            <!-- Page-body start -->
            <div class="page-body">
                <div class="row" style="margin-left:250px">
                    <div class="col-sm-12">
                        <!-- tabs start -->
                        <div class="card scorecard">
                            <div class="card-block">
                                 <ul class="nav nav-pills" id="myTab" role="tablist">
                                      <li class="nav-item">
                                        <a class="nav-link active" id="srilankan-tab" data-toggle="tab" href="#srilankan" role="tab" aria-controls="srilankan" aria-selected="true">
                                    {{$result['team1']}}</a>
                                      </li>
                                      <li class="nav-item">
                                        <a class="nav-link" id="blackcaps-tab" data-toggle="tab" href="#blackcaps" role="tab" aria-controls="blackcaps" aria-selected="false">
                                            {{$result['team2']}}</a>
                                      </li> 
                                    </ul>
                                    <div class="tab-content" id="myTabContent">
                                      <div class="tab-pane fade show active" id="srilankan" role="tabpanel" aria-labelledby="srilankan-tab">...{{$result['team1']}} </div> <!-- tabpane -->
                                      <div class="tab-pane fade" id="blackcaps" role="tabpanel" aria-labelledby="blackcaps-tab">..{{$result['team2']}}</div>
                                      <h6>{{$result['result']}}</h6>
                                      <h6>{{$result['toss']}}</h6>
                                        <!-- tab pane -->
                                    </div>
                            </div>
                        </div>

                        <!-- batsman start -->
                        <div class="card scorecard">
                            <div class="card-header " data-toggle="collapse" data-target="#collapseScore" aria-expanded="true">  
                                <div>
                                    <p class="h6">Batsman</span> /
                                    <p class="h6">Bowlers</span> /
                                    <p class="h6">Allrounder</span> /
                                    <p class="h6">Keeper</span> 
                                </div>
                                <!-- <div>
                                     110<span>/2 (9.1) </span>
                                    <img class="scorecard-accordion-arrow" src="https://staticg.sportskeeda.com/cricket_images/ic-down-arrow.svg"> 
                                </div> -->
                            </div>
                            <div class="card-block collapse show" id="collapseScore">
                                <div class="dt-responsive table-responsive">
                                    <table class="text-center table table-striped " role="grid" aria-describedby="datatable_info" id="">
                                        <thead>
                                            <tr role="row">
                                                <th>BATSMEN</th> 
                                                <th title="Runs made">R</th>
                                                <th title="Balls taken">B</th>
                                                <th title="Fours">4s</th>
                                                <th title="Sixes">6s</th>
                                                <th title="Strike Rate">SR</th>
                                            </tr>
                                        </thead>
                                        <tbody> 
                                            <tr>
                                                <?php if(!empty($match_scores)){ 
                                                    foreach($match_scores as $val1){ 
                                                    if((ucwords($val1->matchplayers_role) == 'Batsman') && (!empty($val1->out_str))){ ?>
                                                    <tr>
                                                <td>
                                                    <a href="{{route('playerinfos',$val1->player_key)}}" class="h6"><?php echo $val1->matchplayers_name; ?></a>
                                                    <p><span><?php if(!empty($val1->out_str)){ echo $val1->out_str; }else { echo "Not Playing";}?></span></p>
                                            </td>
                                            
                                                <td class="h6"><?php echo $val1->runs; ?></td>
                                                <td><?php echo $val1->bball; ?></td>
                                                <td><?php echo $val1->fours; ?></td>
                                                <td><?php echo $val1->six; ?></td>
                                                <td><?php echo $val1->strike_rate; ?></td>
                                            </tr>
                                            <?php }
                                            } } ?> 
                                            </tbody>
                                        </table>
    
                                    </div>
                                </div>
                            </div>

                        
                        <!-- bowlers start -->
                        <div class="card scorecard">
                            <div class="card-block collapse show" id="collapseScore">
                                <div class="dt-responsive table-responsive">
                                    <table class="text-center table table-bordered " role="grid" aria-describedby="datatable_info" id="">
                                        <thead>
                                            <tr role="row">
                                                <th>BOWLERS</th>                                    
                                                <th title="Overs">OV</th>
                                                <th title="Maiden overs">M</th>
                                                <th title="Runs given">R</th>
                                                <th title="Wickets taken">W</th>
                                                <th title="Economy">ECO</th>

                                            </tr>
                                        </thead>
                                        <tbody> 
                                            <?php if(!empty($match_scores)){ 
                                                foreach($match_scores as $val1){ 
                                                if((ucwords($val1->matchplayers_role) == 'Bowler') && (!empty($val1->out_str))) { ?> 
                                            <tr>
                                                <td>
                                                    <a href="#" class="h6"><?php echo $val1->matchplayers_name; ?></a>
                                                    <p><span><?php if(!empty($val1->out_str)){ echo $val1->out_str; }else { echo "Not Playing";}?></span></p>
                                                </td> 
                                                <td><?php echo $val1->overs; ?></td>
                                                <td><?php echo $val1->maiden_over; ?></td>
                                                <td><?php echo $val1->grun; ?></td>
                                                <td><?php echo $val1->wicket; ?></td>
                                                <td><?php echo $val1->economy_rate; ?></td>
                                            </tr> 
                                            <?php } } }?>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                         <!-- AllRounder start -->
                         <div class="card scorecard">
                            <div class="card-block collapse show" id="collapseScore">
                                <div class="dt-responsive table-responsive">
                                    <table class="text-center table table-bordered " role="grid" aria-describedby="datatable_info" id="">
                                        <thead>
                                            <tr role="row">
                                                <th>Allrounder</th>
                                                <th title="Runs made">R</th>
                                                <th title="Balls taken">B</th>
                                                <th title="Fours">4s</th>
                                                <th title="Sixes">6s</th>          
                                                <th title="Overs">OV</th>
                                                <th title="Maiden overs">M</th>
                                                <th title="Runs given">R</th>
                                                <th title="Wickets taken">W</th>
                                                <th title="Strike Rate">SR</th> 
                                                <th title="Economy">ECO</th>

                                            </tr>
                                        </thead>
                                        <tbody> 
                                            <?php if(!empty($match_scores)){ 
                                                foreach($match_scores as $val1){ 
                                                if((ucwords($val1->matchplayers_role) == 'Allrounder') && (!empty($val1->out_str))) { ?> 
                                            <tr>
                                                <td>
                                                    <a href="#" class="h6"><?php echo $val1->matchplayers_name; ?></a>
                                                    <p><span><?php if(!empty($val1->out_str)){ echo $val1->out_str; }else { echo "Not Playing";}?></span></p>
                                                </td> 
                                                <td class="h6"><?php echo $val1->runs; ?></td>
                                                <td><?php echo $val1->bball; ?></td>
                                                <td><?php echo $val1->fours; ?></td>
                                                <td><?php echo $val1->six; ?></td>
                                                <td><?php echo $val1->overs; ?></td>
                                                <td><?php echo $val1->maiden_over; ?></td>
                                                <td><?php echo $val1->grun; ?></td>
                                                <td><?php echo $val1->wicket; ?></td>
                                                <td><?php echo $val1->strike_rate; ?></td>
                                                <td><?php echo $val1->economy_rate; ?></td>
                                            </tr> 
                                            <?php } } }?>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                        <!-- AllRounder start -->
                        <div class="card scorecard">
                            <div class="card-block collapse show" id="collapseScore">
                                <div class="dt-responsive table-responsive">
                                    <table class="text-center table table-bordered " role="grid" aria-describedby="datatable_info" id="">
                                        <thead>
                                            <tr role="row">
                                                <th>Keeper</th> 
                                                <th title="Runs made">R</th>
                                                <th title="Balls taken">B</th>
                                                <th title="Fours">4s</th>
                                                <th title="Sixes">6s</th>
                                                <th title="Strike Rate">SR</th>
                                            </tr>
                                        </thead>
                                        <tbody> 
                                            <tr>
                                                <?php if(!empty($match_scores)){ 
                                                    foreach($match_scores as $val1){ 
                                                    if((ucwords($val1->matchplayers_role) == 'Keeper') && (!empty($val1->out_str))) { ?>
                                                    <tr>
                                                <td>
                                                    <a href="#" class="h6"><?php echo $val1->matchplayers_name; ?></a>
                                                    <p><span><?php if(!empty($val1->out_str)){ echo $val1->out_str; }else { echo "Not Playing";}?></span></p>
                                                </td>
                                                <td class="h6"><?php echo $val1->runs; ?></td>
                                                <td><?php echo $val1->bball; ?></td>
                                                <td><?php echo $val1->fours; ?></td>
                                                <td><?php echo $val1->six; ?></td>
                                                <td><?php echo $val1->strike_rate; ?></td>
                                            </tr>
                                            <?php }
                                            } } ?> 
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                        
                
            </div>
            <!-- Page-body end -->
        </div>
    </div>
</div>
@endsection