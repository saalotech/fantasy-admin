<!DOCTYPE html>

<html>
<head>
<link rel="stylesheet" type="text/css" href="<?php echo URL::asset('css/admin/bootstrap.min.css')?>">
<style>
table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
}

td, th {
    border: 1px solid #a9a4a4;
    text-align: left;
    padding: 8px;
}
tr:nth-child(odd) {
    background-color: #f8f8f8;
}

</style>
</head>
<body>
<div class="col-md-12 col-sm-12" style="margin-top:20px;">
	<div class="col-md-12 col-sm-12 text-center">
		<img src="<?php echo URL::asset('images/logo.png')?>">
		
	</div>
	<div class="col-md-12 col-sm-12 text-center" style="margin-top:20px;">
		<div class="col-md-12 col-sm-12">
			<p> Select2win Fantasy Pvt Ltd </p>
		</div>
		<div class="col-md-12 col-sm-12">
			<p> <strong>Email Address: </strong> <?php echo $finduserdetails->email;?></p>
		</div>
		
	</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top:20px;">
<table style="width:100%">
 <tr style="background:#3C7CC4;color:#fff;text-align:center">
	<?php
		$challengename = "";
		if($findchallenge->name==""){
			if($findchallenge->win_amount==0){
				$challengename = 'Net Practice';
			}else{
				$challengename = 'Win-'.$findchallenge->win_amount;
			}
		}else{
			$challengename = $findchallenge->name;
		}
	?>
    <th colspan="<?php echo count($findmatchplayers)+1?>"><?php echo $challengename; ?>( <?php echo $findmatchdetails->short_name ?> <?php echo $findmatchdetails->format ?> <?php echo $findmatchdetails->start_date ?>)</th>
	
  </tr>
  <tr style="background:#ccc;color:#333;text-align:center">
    <th>Display User Name</th>
	<?php
		if(!empty($findmatchplayers)){
			foreach($findmatchplayers as $player1){
				?>
				 <th><?php echo ucwords($player1->name);?></th>
				<?php
			}
		}
	?>
  </tr>
  <?php
	if(!empty($findjoinedleauges)){
		foreach($findjoinedleauges as $joinleauge){
			?>
			<tr>
				<td>
				<?php if($joinleauge->team!=""){ ?>
					<?php echo ucwords($joinleauge->team);?>
				<?php } else{
					?>
					<?php echo ucwords($joinleauge->email);?>
					<?php
				}?>
				</td>
				<?php
					$jointeam = $joinleauge->players;
					$explodeplayers = explode(',',$jointeam);
				?>
				<?php
					foreach($findmatchplayers as $player2){
				?>
				<td class="text-center"><?php
					if(in_array($player2->playerid,$explodeplayers)){
						echo '<img src="'.URL::asset('images/tick_green.png').'" style="width:30px;">';
					}
				?></td>
				<?php } ?>
			  </tr>
			<?php
		}
	}
  ?>
 
</table>
</div>
</body>
</html>
