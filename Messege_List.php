<?php
   if(isset($_REQUEST['postId'])) {
    $postId=base64_decode($_REQUEST['postId']);
   }
?>
<style>
    .MessegeItem:hover{
        background: #239ec8;
    color: white;
    }
    .MMS{
        max-width:500px;
        overflow: hidden;
    }
    @media screen and (max-width:600px){
        .MMS{
            max-width:180px;
            overflow: hidden;
        }
    }
</style>
<div class="chatListTable" style="border:1px solid #ECCED3;border-radius: 6px;">
<?php
    $selectChatUser=mysqli_query($dbc,
    "SELECT * FROM `messegelog` WHERE `PostBy`='$user_id' AND `PostId`='$postId' AND `messageBy`!='$user_id' GROUP BY `messageBy` ORDER BY id desc");
    while($chatListRow=mysqli_fetch_array($selectChatUser)){

?>
    <div class="d-flex justify-content-between align-items-center px-3 py-2 px-2  rounded-2 MessegeItem" onclick="location.href='?page=Chat_Lost&&PostId=<?=$postId?>&&MessegeUser=<?=$chatListRow['messageBy']?>'">
        <div class="chatUserDetails d-flex align-items-center gap-3">
            <div class="userImage">
                <img src="../assets/img/users/<?php if(!empty(user($chatListRow['messageBy'])['avatar'])){ echo user($chatListRow['messageBy'])['avatar'];}else{ echo "default_user.jpeg";} ?>" style="width:50px;height:50px;border-radius:50%">
            </div>
            <div class="d-flex flex-column gap-1">
                <div class="userUserName"><b><?= user($chatListRow['messageBy'])['name']?></b></div>
                <span class="MMS"><?= $chatListRow['Messege']?></span>
            </div>
        </div>
        
        <div class="userMessages&time">
            <p class="m-0 p-0"></p>
            <b style="font-size:10px"><?= date("h:i:s A",$chatListRow['MessegeTime'])?></b>
        </div>
    </div>
    <hr class="m-0 p-0">
<?php }?>
</div>