<?php
    include('../php/env.php');
    session_start();
    $postId=$_GET['postId'];
    $FoundBy=$_GET['foundBy'];
    $PostBy=$_SESSION['user_id'];
    $FoundTime=time();
    if(empty($postId)){
        header("location:./");
    }
    elseif(empty($FoundBy)){
        header("location:./");
    }
    $updatePost=mysqli_query($dbc,"UPDATE `lostpost` SET `FoundBy`='$FoundBy',`Status`='5',`claimedTime`='$FoundTime' WHERE `id`='$postId' AND `lostBy`='$PostBy'");
    if($updatePost){
        $getPoint=mysqli_query($dbc,"UPDATE `users` SET `Balance`=`Balance`+100 WHERE `id`='$FoundBy'");
        if($getPoint){
            header("Location:./?page=Found_Item_List");
        }
    }

?>