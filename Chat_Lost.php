<?php
      
    if($_SERVER['REQUEST_METHOD']=='POST'){
        include("../php/env.php");
        session_start();
        $user_id = $_SESSION['user_id'];
        $message = mysqli_real_escape_string($dbc, $_POST['message']);
        $MessegeUser = mysqli_real_escape_string($dbc, $_POST['user_id']);
        $postId = mysqli_real_escape_string($dbc, $_POST['PostId']);
        if (empty($message)) {
            exit("done");
        } else {

            $postBy = LostPD($postId)['lostBy'];
            // if ($postBy == $MessegeUser) {
            //     exit("You can not message.! because it your post.!");
            // }
            $time = time();
            mysqli_query($dbc, "INSERT INTO `messegelog`(`PostBy`, `Messege`, `PostId`, `messageBy`, `messageTo`, `MessegeTime`, `Status`) 
        VALUES ('$postBy','$message','$postId','$user_id','$MessegeUser','$time','0')");
            exit("done");
        }
    }
    if(isset($_REQUEST['PostId'])){
    $postId=$_REQUEST['PostId'];
     $MessegeUser=$_REQUEST['MessegeUser'];
    }
?>
  <style>
    .chatBox{
      position:relative;
      border:5px solid #00000017;
      border-radius: 5px;
      padding:20px;
    }
    .PostByM{
     width: 100%;
      font-size: 14px;
      font-family: math;
      text-align: left;
    }
    .userSM{
      font-size: 14px;
      font-family: math;
      text-align: left;
      /* float:right; */

    }
    .PostByM p{
      background: #2586a1;
      padding: 2px 20px !important;
      color: white;
      border-radius: 18px;
      margin-bottom: 5px !important;
    }
    .userSM p{
      background: #109c74;
      padding: 2px 20px !important;
      color: white;
      border-radius: 18px;
      margin-bottom: 5px !important;
    }
    .SendMessageBox{
      position:absolute;
      bottom:0;
      left:0;
      z-index: 20;
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      background: #20807bba;
    }
    .SendMessageBox input{
      padding: 10px 20px;
      width: 100%;
      border-radius: 20px;
      border: 0px;
      outline: none;
      text-transform: capitalize;
    }
    .smsReader{
      height:370px;
      overflow-y: scroll;
    }
  </style>
<div class="chatBox w-sm-100 w-md-75 my-3 mx-auto">
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="userInfo d-flex gap-2 align-items-center">
                        <img src="../assets/img/users/<?php  if(!empty(user(LostPD($postId)['lostBy'])['avatar'])){echo user(LostPD($postId)['lostBy'])['avatar']; }else{
                            echo "default_user.jpeg";
                        };?>" style="width:50px;height:50px;border-radius:50%">
                        <span><b><?= user($MessegeUser)['name']; ?></b></span>
                      </div>
                      <div class="doneFoundBTn">
                        <?php
                            if(LostPD($postId)['Status']!='5'){
                        ?>
                            <a href="foundItem.php?postId=<?=$postId ?>&&foundBy=<?=$MessegeUser;?>" style="text-decoration:none">
                                <button class="btn btn-primary">Received</button>
                            </a>
                        <?php }?>
                      </div>
                    </div>
                      <hr>
                  <div class="smsReader" id="ChatLoad">
                     
                  </div>
                  <div class="clearfix">&nbsp;</div>
                  <div class="clearfix">&nbsp;</div>
                     <div class="SendMessageBox">
                      <form class="d-flex justify-content-between align-items-center w-100 gap-4" id="MessageSent">
                        <input type="text" id="Message" name="message" placeholder="Write a message...">
                        <input type="hidden" name="user_id" value="<?=$MessegeUser; ?>">
                        <input type="hidden" name="PostId" value="<?=$postId; ?>">
                        <button class="btn btn-success" style="width: 90px;" id="Send">Send</button>
                      </form>
                     </div>
                </div>
<!-- script -->
<script>
    $(document).ready(function(){
    function scrollToBottom() {
        var container = $('#ChatLoad');
        container.scrollTop(container.prop("scrollHeight"));
    }

    function isScrolledToBottom() {
        var container = $('#ChatLoad');
        return container.scrollTop() + container.innerHeight() >= container.prop('scrollHeight');
    }

    $.ajax({
        url: 'chatRead.php',
        method: 'POST',
        data: { "postId": <?=$postId?>,"MessegeUser":<?= $MessegeUser;?> },
        success: function(response) {
            $('#ChatLoad').html(response); 
            // if (isScrolledToBottom()) {
                scrollToBottom();
            // }
        }
    });

    setInterval(function(){
        $.ajax({
            url: 'chatRead.php',
            method: 'POST',
            data: { "postId": <?=$postId?>,"MessegeUser":<?= $MessegeUser;?> },
            success: function(response) {
                var container = $('#ChatLoad');
                var isAtBottom = isScrolledToBottom();
                $('#ChatLoad').html(response);
                if (isAtBottom) {
                    scrollToBottom();
                }
            }
        });
    }, 1000);

    $('#Message').focus();

    $('#MessageSent').on("submit",function(e){
        e.preventDefault();
    });

    $('#Send').click(function(){
        var userId='<?= $user_id; ?>';
        if(userId==" "){
            swal("Failed! Send message","Please login first.!","error");
        }
        else{
            var data=new FormData($('#MessageSent')[0]);
            $.ajax({
                url:'Chat_Lost.php',
                method:'post',
                data:data,
                processData:false,
                contentType:false,
                success:function(st){
                    if(st=="done"){
                        $('#Message').val("").focus();
                        scrollToBottom();
                    }
                    else{
                        swal("failed.!",st,"error");
                    }
                }
            });
        }
    });
});
</script>