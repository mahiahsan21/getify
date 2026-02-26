<?php 
  include("../php/env.php");
?>
<?php $page = isset($_GET['page']) ? $_GET['page'] : 'home';  ?>
<?php 
$pageSplit = explode("/",$page);  
if(isset($pageSplit[1]))
$pageSplit[1] = (strtolower($pageSplit[1]) == 'list') ? $pageSplit[0].' List' : $pageSplit[1];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  	<title>Dashboard</title>
    
    <!-- Favicons -->
    <link href="../assets/img/getify_logo.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">
        <link href="assets/vendor/select2-4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">

    <!-- jQUery -->
    <script src="assets/js/jquery-3.6.4.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script src="../assets/js/sweetalert.min.js"></script>
        <script src="assets/vendor/select2-4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- <script>
    </script> -->
    <script src="assets/js/script.js"></script>
  </head>
  <body>
     
     <?php require_once('inc/topBarNav.php') ?>
     <?php require_once('inc/navigation.php') ?>   
      <!-- Content Wrapper. Contains page content -->
      <main id="main" class="main">
        <div class="pagetitle">
          <h1><?= ucwords(str_replace(['_', '/'], ' ', ($pageSplit[1] ?? $page))) ?></h1>
          <nav>
              <ol class="breadcrumb">
                <li class="breadcrumb-item <?= $page == 'home' ? 'selected' : '' ?>"><a href="./">Dashboard</a></li>
                <?php if($page != 'home'): ?>
                <li class="breadcrumb-item active"><?= ucwords(str_replace(['_', '/'], ' ', ($pageSplit[1] ?? $page))) ?></li>
                <?php endif; ?>
              </ol>
          </nav>
        </div>
        <div id="msg-container">
          
        </div>
        <?php 
          if(!file_exists($page.".php") && !is_dir($page)){
              include '404.html';
          }else{
            if(is_dir($page))
              include $page.'/index.php';
            else
              include $page.'.php';

          }
        ?>
      </main>
      <div class="modal fade" id="uni_modal_right" role='dialog'>
        <div class="modal-dialog modal-full-height  modal-md rounded-0" role="document">
          <div class="modal-content rounded-0">
            <div class="modal-header">
            <h5 class="modal-title"></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span class="fa fa-arrow-right"></span>
            </button>
          </div>
          <div class="modal-body">
          </div>
          </div>
        </div>
      </div>
    <?php require_once('inc/footer.php') ?>
    
  </body>
</html>
