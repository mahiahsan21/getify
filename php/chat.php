<?php
session_start();
  if(isset($_SESSION['user_id'])){
   $user_id=$_SESSION['user_id'];
   include("env.php");
   $postId=$_REQUEST['postId'];
  }?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  </head>
  <body>
    
                      <!-- post by messages-->
                      <?php
                    if(!empty($user_id)){
                      $posTBy=LostPD($postId)['lostBy'];
                      $selectPost=mysqli_query($dbc,
                      "SELECT * FROM `messegelog` WHERE `PostBy`='$posTBy' AND `PostId`='$postId' AND (`messageTo`='$user_id' or messageBy='$user_id') and(`messageTo`='$posTBy' or messageBy='$posTBy')  ORDER BY id ASC");
                      while($chatRow=mysqli_fetch_array($selectPost)){

                    ?>
                    <?php
                      if($chatRow['messageBy']==$posTBy){
                    ?>   
                     <div class="PostByM mb-1"> 
                      <div class="d-flex gap-3">
                        <img src="assets/img/users/<?=  user($chatRow['PostBy'])['avatar'];?>" style="width:20px;height:20px;border-radius:50%">
                        <p class="m-0 p-0"><?=$chatRow['Messege']?></p>
                      </div>
                        <b style="font-size:10px;" class="badge bg-secondary"><?= date("h:i:s A d/m/Y",$chatRow['MessegeTime'])?></b>
                     </div>
                    <?php } elseif($chatRow['messageBy']==$user_id) { ?>
                      <div class="userSM mb-1 d-flex justify-content-end"> 
                      <div>
                        <div class="d-flex gap-3">
                          <p class="m-0 p-0"><?=$chatRow['Messege']?></p>
                          <img src="assets/img/users/<?=  user($user_id)['avatar'];?>" style="width:20px;height:20px;border-radius:50%">
                        </div>
                        <div class="d-flex justify-content-end">
                          <b style="font-size:10px;" class="badge bg-success"><?= date("h:i:s A",$chatRow['MessegeTime'])?></b>
                        </div>
                      </div>
                     </div>
                    <?php }}}?>
  </body>
</html>