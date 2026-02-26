<?php
  session_start();
  if(isset($_SESSION['user_id'])){
   $user_id=$_SESSION['user_id'];
  }
  else{
    $user_id=0;
  }
  include("./php/env.php");
  
if($_SERVER['REQUEST_METHOD']=="POST"){
  $message=mysqli_real_escape_string($dbc,$_POST['message']);
  $user_id=mysqli_real_escape_string($dbc,$_POST['user_id']);
  $postId=mysqli_real_escape_string($dbc,$_POST['postId']);
  if(empty($message)){
    exit("done");
  }
  
  else{
    
    $postBy=LostPD($postId)['lostBy'];
    if($postBy==$user_id){
      exit("You can not message.! because it your post.!");
    }
    $time=time();
    mysqli_query($dbc,"INSERT INTO `messegelog`(`PostBy`, `Messege`, `PostId`, `messageBy`, `messageTo`, `MessegeTime`, `Status`) 
    VALUES ('$postBy','$message','$postId','$user_id','$postBy','$time','0')");
    exit("done");
  }
}
// redirection
if(isset($_GET['PostId'])){
  if(empty(LostPD(base64_decode($_GET['PostId']))['title'])){
    header("Location:index.php");
  }
}
else{
  header("Location:index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Getify</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
  <!--custom css -->
  <link rel="stylesheet" href="assets/css/customcss.css">
  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <!-- Template Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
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
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top" style="background:rgba(14, 29, 52, 0.9)">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="./" class="logo d-flex align-items-center">
        <h1>Getify</h1>
      </a>

      <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
      <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
      <nav id="navbar" class="navbar">
        <ul>
          <li><a href="./" class="active">Home</a></li>
          <li><a href="#">About</a></li>
          <li><a href="#">Services</a></li>
          <li><a href="#">Contact</a></li>
          <li><a class="get-a-quote" href="login.php" target="_blank">Login</a></li>
        </ul>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->
  <!-- End Header -->
<div class="d-block m-5">&nbsp;</div>
<div class="d-block m-1">&nbsp;</div>
  <!-- ======= Hero Section ======= -->
  <main id="main">
    <div class="container">
      <ul class="nav nav-pills row-column justify-content-between">
        <div>
          <li class="nav-item">
          <h4>Post Details</h4>
          </li>
        </div>
      </ul>
      <hr>
    </div>
    <!-- nav -->
    <div class="container mt-2">
        <div class="card w-100">
          <div class="card-header">
           <b style="color: #34aeebd1;"> Title : 
              <?php 
               $postId= base64_decode($_GET['PostId']);
               if(empty(LostPD($postId)['title'])){
                header("location:index.php");
               }
               echo LostPD($postId)['title'];
              ?>
            </b>
          </div>
          <div class="card-body">
                <img src="assets/img/lostImg/<?= LostPD($postId)['Picture']; ?>" style="max-width:250px;max-height:250px;min-width:200px;min-height:200px;border-radius:10px">
                <p class="">Lost item Picture.</p>
                <p class="my-1"><b>Description</b></p>
                <p class="my-1" style="text-align:justify">
                  <?= LostPD($postId)['description']; ?>
                </p>
                <p class="my-1"><b>Lost By :</b> <?= user(LostPD($postId)['lostBy'])['name']; ?></p>
                <p class="my-1"><b>Contact No :</b> <?= user(LostPD($postId)['lostBy'])['phone']; ?></p>
                <p class="my-1"><b>Post Time & Date : </b> <?= date("h:i A d/m/Y",LostPD($postId)['PostTime']); ?>.</p>
                <div class="chatBox w-sm-100 w-md-75 my-3 mx-auto">
                      <div class="userInfo d-flex gap-2 align-items-center">
                        <img src="assets/img/users/<?=  user(LostPD($postId)['lostBy'])['avatar'];?>" style="width:50px;height:50px;border-radius:50%">
                        <span><b><?= user(LostPD($postId)['lostBy'])['name']; ?></b></span>
                      </div>
                      <hr>
                  <div class="smsReader" id="ChatLoad">
                     
                  </div>
                  <div class="clearfix">&nbsp;</div>
                  <div class="clearfix">&nbsp;</div>
                     <div class="SendMessageBox">
                      <form class="d-flex justify-content-between align-items-center w-100 gap-4" id="MessageSent">
                        <input type="text" id="Message" name="message" placeholder="Write a message...">
                        <input type="hidden" name="user_id" value="<?=$user_id; ?>">
                        <input type="hidden" name="postId" value="<?=$postId; ?>">
                        <button class="btn btn-success" style="width: 90px;" id="Send">Send</button>
                      </form>
                     </div>
                </div>
              </div>
          
        </div>
    </div>
<!-- lost post details aria -->
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer" style="padding: 20px!important;">
    <div class="container mt-2">
      <div class="copyright">
        &copy; Copyright <strong><span>Getify 2024</span></strong>. All Rights Reserved Designed by <a href="#">Getify</a>
      </div>
      <div class="credits">
      </div>
    </div>

  </footer><!-- End Footer -->
  <!-- End Footer -->

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
</body>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/sweetalert.min.js"></script>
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
          url: 'php/chat.php',
          method: 'POST',
          data: { "postId": "<?=$postId?>" },
          success: function(response) {
        $('#ChatLoad').html(response); 
        scrollToBottom();
      }});
      setInterval(function(){
        $.ajax({
          url: 'php/chat.php',
          method: 'POST',
          data: { "postId": "<?=$postId?>"},
          success: function(response) {
          $('#ChatLoad').html(response); 
          if (isAtBottom) {
                    scrollToBottom();
                }
      }
        });
      },1000);
          $('#Message').focus();
          $('#MessageSent').on("submit",function(e){
            e.preventDefault();
          });
          $('#Send').click(function(){
            var userId='<?= $user_id; ?>';
            if(userId==0){
              swal("Failed! Send message","Please login first.!","error");
            }
            else{
              var data=new FormData($('#MessageSent')[0]);
              $.ajax({
                url:'view_post.php',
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
              })
            }
          });

        });

</script>
</html>