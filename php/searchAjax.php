
<?php
    include("env.php");
?>

<?php
    if(isset($_REQUEST['data'])){
    $data=$_POST['data'];
    // exit($data);
    if(!empty($data)){
?>
<?php 
        // getting lost post data from database with php
          $seLP= mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE `status`='1' and (`title` LIKE '%$data%' OR `description` LIKE '%$data%'  OR `category` LIKE '%$data%' ) ORDER BY `lostpost`.`id` DESC ");
          if(mysqli_num_rows($seLP)>0){
          while($lPRow=mysqli_fetch_array($seLP)){
              
          ?>
      
        <div class="card" onclick="location.href='view_post.php?PostId=<?php echo base64_encode($lPRow['id']); ?>'">
          <div class="card__header">
            <img src="./assets/img/lostImg/<?=$lPRow['Picture']?>" alt="card__image" class="card__image" width="600">
          </div>
          <div class="card__body">
            <span class="tag tag-blue" style="background: linear-gradient(to bottom, #ff773b, #ff0000);">Lost</span>
            <h4><?=$lPRow['title']?></h4>
            <p style="overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;"><?=$lPRow['description']?></p>
          </div>
          <div class="card__footer">
            <div class="user">
              <img src="assets/img/users/<?=user($lPRow['lostBy'])['avatar']?>" alt="user__image" class="user__image" width="60px" height="60px">
              <div class="user__info">
                <h5><?=user($lPRow['lostBy'])['name']?></h5>
                <small><?= date("d/m/Y A",$lPRow['PostTime'])?></small>
              </div>
            </div>
          </div>
        </div>
      <?php } }else { ?>
        No Post found.!
        <?php } ?>
<?php } elseif(empty($data)){ ?>
        <?php 
        // getting lost post data from database with php
          $seLP= mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE `status`='1'  ORDER BY `lostpost`.`id` DESC Limit 10");
          while($lPRow=mysqli_fetch_array($seLP)){
              
          ?>
      
        <div class="card" onclick="location.href='view_post.php?PostId=<?php echo base64_encode($lPRow['id']); ?>'">
          <div class="card__header">
            <img src="./assets/img/lostImg/<?=$lPRow['Picture']?>" alt="card__image" class="card__image" width="600">
          </div>
          <div class="card__body">
            <span class="tag tag-blue" style="background: linear-gradient(to bottom, #ff773b, #ff0000);">Lost</span>
            <h4><?=$lPRow['title']?></h4>
            <p style="overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;"><?=$lPRow['description']?></p>
          </div>
          <div class="card__footer">
            <div class="user">
              <img src="assets/img/users/<?=user($lPRow['lostBy'])['avatar']?>" alt="user__image" class="user__image" width="60px" height="60px">
              <div class="user__info">
                <h5><?=user($lPRow['lostBy'])['name']?></h5>
                <small><?= date("d/m/Y A",$lPRow['PostTime'])?></small>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
<?php }}?>

<?php

    if(isset($_POST['categorySearch'])){
        $categorySearch =$_POST['categorySearch'];
        if(!empty($categorySearch)){

?>
    <?php 
        if($categorySearch!="All"){
        // getting lost post data from database with php
          $seLP= mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE `status`='1' and `category`='$categorySearch' ORDER BY `lostpost`.`id` DESC");
          if(mysqli_num_rows($seLP)>0){
          while($lPRow=mysqli_fetch_array($seLP)){
              
          ?>
      
        <div class="card" onclick="location.href='view_post.php?PostId=<?php echo base64_encode($lPRow['id']); ?>'">
          <div class="card__header">
            <img src="./assets/img/lostImg/<?=$lPRow['Picture']?>" alt="card__image" class="card__image" width="600">
          </div>
          <div class="card__body">
            <span class="tag tag-blue" style="background: linear-gradient(to bottom, #ff773b, #ff0000);">Lost</span>
            <h4><?=$lPRow['title']?></h4>
            <p style="overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;"><?=$lPRow['description']?></p>
          </div>
          <div class="card__footer">
            <div class="user">
              <img src="assets/img/users/<?=user($lPRow['lostBy'])['avatar']?>" alt="user__image" class="user__image" width="60px" height="60px">
              <div class="user__info">
                <h5><?=user($lPRow['lostBy'])['name']?></h5>
                <small><?= date("d/m/Y A",$lPRow['PostTime'])?></small>
              </div>
            </div>
          </div>
        </div>
      <?php } }else { ?>
        No Post found.!
        <?php }} elseif($categorySearch=="All"){ ?>
            <?php 
        // getting lost post data from database with php
          $seLP= mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE `status`='1'  ORDER BY `lostpost`.`id` DESC Limit 10");
          while($lPRow=mysqli_fetch_array($seLP)){
              
          ?>
      
        <div class="card" onclick="location.href='view_post.php?PostId=<?php echo base64_encode($lPRow['id']); ?>'">
          <div class="card__header">
            <img src="./assets/img/lostImg/<?=$lPRow['Picture']?>" alt="card__image" class="card__image" width="600">
          </div>
          <div class="card__body">
            <span class="tag tag-blue" style="background: linear-gradient(to bottom, #ff773b, #ff0000);">Lost</span>
            <h4><?=$lPRow['title']?></h4>
            <p style="overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;"><?=$lPRow['description']?></p>
          </div>
          <div class="card__footer">
            <div class="user">
              <img src="assets/img/users/<?=user($lPRow['lostBy'])['avatar']?>" alt="user__image" class="user__image" width="60px" height="60px">
              <div class="user__info">
                <h5><?=user($lPRow['lostBy'])['name']?></h5>
                <small><?= date("d/m/Y A",$lPRow['PostTime'])?></small>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
        <?php }?>
<?php } else{?>

<?php } ?>
<?php }?>