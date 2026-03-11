<?php
if(!empty($playerinfo)){
    $a = url('images/im.png');
$storage = Storage::disk('s3');
if ($playerinfo->image != "") {
    $b = $storage->url($playerinfo->image);
    ?>
     <img src="<?php echo $b;?>" style="width:100px;height:100px;">
               <?php } else { ?>
                    <img src="<?php echo $a;?>" style="width:100px;height:100px;">
             <?php   }
             echo "Name:-".$playerinfo->player_name;
             echo "Role:-".$playerinfo->role;
               }
               if(!empty($matchinfoforplayer)){
             foreach($matchinfoforplayer as $matchinfoforplayerdata){
             echo "Match Key:-".$matchinfoforplayerdata->match_key;
             }}
?>