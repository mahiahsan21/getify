<?php

  include("./php/env.php");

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

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="./" class="logo d-flex align-items-center">
        <h1>Getify</h1>
      </a>

      <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
      <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
      <nav id="navbar" class="navbar">
        <ul>
          <li><a href="./">Home</a></li>
          <?php
          session_start();
            if(isset($_SESSION['user_id'])){
          ?>
          <li><a href="./dashboard">Dashboard</a></li>
          <?php }?>
          <li><a href="allPost.php" class="active">All Post</a></li>
          <li><a href="about.php">About</a></li>
          <?php
            if(isset($_SESSION['user_id'])){
          ?>
            <li><a class="get-a-quote" style="background:red!important" href="dashboard/logout.php">Logout</a></li>
          <?php } else{?>
          <li><a class="get-a-quote" href="login.php" target="_blank">Login</a></li>
          <?php }?>
        </ul>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->
  <!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="hero d-flex align-items-center">
    <div class="container">
      <div class="row gy-4 d-flex justify-content-between">
        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
          <h2 data-aos="fade-up">"All Post Here"</h2>
          <form action="#" id="searcH" class="form-search d-flex align-items-stretch mb-3" data-aos="fade-up" data-aos-delay="200">
            <input type="text" id="InpuT" class="form-control" placeholder="Search Items Here.">
            <button type="submit" class="btn btn-primary">Search</button>
          </form>
        </div>

        <!-- <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
          <img src="assets/img/heroimg.png" class="img-fluid mb-3 mb-lg-0" alt="">
        </div> -->

      </div>
    </div>
  </section>
  <main id="main">
    <div class="container mt-4">
      <ul class="nav nav-pills row-column justify-content-between">
        <div>
          <li class="nav-item">
          <h4>All posts</h4>
          </li>
        </div>
        <div class="d-flex flex-row gap-2 align-items-center NaVHover" style="font-family: initial">
            <li class="nav-item categorySearch" style="cursor: pointer;">All</li>
            <li class="nav-item dropdown" style="cursor: pointer;">
              <a class="nav-link text-black dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Category</a>
              <ul class="dropdown-menu">
              <?php
                $selectCategory=mysqli_query($dbc,"SELECT `category` FROM `lostpost` GROUP BY `category`");
                while($categoryRow=mysqli_fetch_array($selectCategory)){
              ?>
                <li><a class="dropdown-item categorySearch"><?= $categoryRow['category']?></a></li>
              <?php }?>
              </ul>
            </li>
            <li><input type="text" id="searchInput" class="form-control" placeholder="Search.."></li>
        </div>
      </ul>
      <hr>
    </div>
    <!-- nav -->
    <div class="container card-containerR" id="PostItemShower">
        <?php 
        // getting lost post data from database with php
          $seLP= mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE `status`='1'  ORDER BY `lostpost`.`id` DESC");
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
    </div>
    <!-- <div class="d-flex justify-content-center m-2"><button class="btn btn-primary" onclick="location.href='allPost.php'">See More Post</button></div> -->
<!-- lost post aria -->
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
  <script src="assets/js/jquery.min.js"></script>
  <script>
    $(document).ready(function(){
      $('#searchInput').keyup(function(){
        var data = $(this).val();
        $.ajax({
            url: "php/searchAjax.php",
            method: "post",
            data: {"data": data},
            success: function(st) {
                $('#PostItemShower').html(st);
            }
        });
      });
      // Category Search
      $('.categorySearch').click(function(){
        var categorySearch=$(this).html();
        $.ajax({
            url: "php/searchAjax.php",
            method: "post",
            data: {"categorySearch": categorySearch},
            success: function(st) {
                $('#PostItemShower').html(st);
            }
        });
      });
      $('#searcH').on("submit",function(e){
        e.preventDefault();
        var data = $('#InpuT').val();
        $.ajax({
            url: "php/searchAjax.php",
            method: "post",
            data: {"data": data},
            success: function(st) {
                $('#PostItemShower').html(st);
            }
        });
      });
    });
  </script>
</body>

</html>