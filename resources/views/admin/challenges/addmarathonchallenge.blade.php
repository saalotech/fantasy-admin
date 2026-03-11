@include('includes.admin-header')
<div class="right_col" role="main" style="min-height: 3742.8px;">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Add Marathon Challenge</h3>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <a class="pull-right btnsss" href="<?php echo action('ChallengesController@viewallmarathons')?>">View all Marathon Challenges </a>
                </div>
            </div>
        </div>
        <div class="">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Edit Marathon Challenge</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br>
                    <?php echo App\Helpers\Helpers::errormessage($errors);?>
                    <?php echo App\Helpers\Helpers::flashMessage();?>
                    <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="" action="<?php echo action('ChallengesController@addmarathonchallenge'); ?>" method="post">
                        {{csrf_field()}}
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Select Series<span class="required">*</span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="form-control" name="series_id">
                                    <option value=""> Select Series </option>
                                    <?php
                                    if(!empty($findalllistmatches)){
                                    foreach($findalllistmatches as $match){
                                    ?>
                                    <option value="<?php echo $match->seriesid;?>"> <?php echo $match->seriesname;?> </option>
                                    <?php
                                    }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Marathon challenge Name<span class="required">*</span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input id="first-name" required="required" value="" placeholder="Enter Marathon challenge name here" name="name" class="form-control col-md-7 col-xs-12" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Entry fee<span class="required">*</span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input id="first-name" required="required" value="" placeholder="Enter entry fees here" name="entryfee" class="form-control col-md-7 col-xs-12" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">wining amount <span class="required">*</span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input class="form-control" required="required" value="" placeholder="Enter wining amount here" name="win_amount" aria-describedby="inputSuccess2Status2" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Maximum number of users <span class="required">*</span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input class="form-control" placeholder="Enter maximum number of users" required="required" value="" name="maximum_user" aria-describedby="inputSuccess2Status2" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">No. of best matches<span class="required">*</span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input class="form-control" required="required" placeholder="No. of best matches" value="" name="bestmatches" aria-describedby="inputSuccess2Status2" type="text">
                            </div>
                        </div>


                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <button type="submit" class="btn btn-success">Add Marathon Challenge</button>
                                <a class="btn btn-primary" href="" type="button">Cancel</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@include('includes.admin-footer')
