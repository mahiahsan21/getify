<?php
    include("php/env.php");
    session_start();
    // session_destroy();
    if(isset($_SESSION['user_id'])){
        header("location:dashboard");
    }
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $name=mysqli_real_escape_string($dbc,$_POST['name']);
        $email=mysqli_real_escape_string($dbc,$_POST['email']);
        $pass=mysqli_real_escape_string($dbc,$_POST['pass']);
        $phone=mysqli_real_escape_string($dbc,$_POST['phone']);
        $userIP = $_SERVER['REMOTE_ADDR'];
        if(empty($name)){
            exit("Enter Your name.!");
        }
        elseif(empty($email)){
            exit("Enter Your Email address.!");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            exit("Enter a valid email.!");
        }
        elseif(empty($phone)){
            exit("Enter Your phone number.!");
        }
        elseif(empty($pass)){
            exit("Enter a password.!");
        }
        else{
            $emailSelect=mysqli_query($dbc,"SELECT * FROM `users` WHERE `email`='$email'");
        if(mysqli_num_rows($emailSelect)>0){
            exit("This email already Registered.!");
        }
        $time=time();
        $saveData=mysqli_query($dbc,"INSERT INTO `users`(`name`, `email`, `password`, `registerTime`,`phone`,`userIp`) 
        VALUES ('$name','$email','$pass','$time','$phone','$userIP')");
        if($saveData){
            function LOGin($log_id){
                $_SESSION['user_login'] = true;
                $_SESSION['user_id'] = $log_id;
                }
                $sID=mysqli_query($dbc,"SELECT `id` FROM `users` WHERE `email`='$email' AND `password`='$pass'");
                $idAR=mysqli_fetch_array($sID);
                $userID=$idAR['id'];
                LOGin($userID);
                exit("done");
        }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign Up</title>

    <!-- Font Icon -->
    <link rel="stylesheet" href="assets/fonts/material-icon/css/material-design-iconic-font.min.css">

    <!-- Main css -->
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

    <div class="main">

        <!-- Sing in  Form -->
        <section class="sign-in">
            <div class="container">
                <div class="signin-content">
                    <div class="signin-image">
                        <figure><img src="assets/img/signin-image.jpg" alt="sing up image"></figure>
                        <!-- <a href="#" class="signup-image-link">Create an account</a> -->
                    </div>

                    <div class="signin-form">
                        <h2 class="form-title">Sign up</h2>
                        <form method="POST" class="register-form" id="signUpForm">
                            <div class="form-group">
                                <label for="your_name"><i class="zmdi zmdi-account material-icons-name"></i></label>
                                <input type="text" name="name" id="your_name" placeholder="Your Name"/>
                            </div>
                            <div class="form-group">
                                <label for="your_name"><i class="zmdi zmdi-email material-icons-name"></i></label>
                                <input type="email" name="email" id="your_name" placeholder="Enter Email address"/>
                            </div>
                            <div class="form-group">
                                <label for="your_name"><i class="zmdi zmdi-phone material-icons-name"></i></label>
                                <input type="text" name="phone" id="your_name" placeholder="Enter Phone Number"/>
                            </div>
                            <div class="form-group">
                                <label for="your_pass"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="pass" id="your_pass" placeholder="Enter a Password"/>
                            </div>
                            <div class="form-group">
                                <input type="checkbox" checked name="remember-me" id="remember-me" class="agree-term" />
                                <label for="remember-me" class="label-agree-term"><span><span></span></span>Remember me</label>
                            </div>
                            <div class="form-group form-button" style="text-align: center;">
                                <input type="submit" name="signin" id="signin" class="form-submit" value="Sign Up"/>
                            </div>
                        </form>
                        <div class="social-login">
                            <span class="social-label">Or Sign Up with</span>
                            <ul class="socials">
                                <li><a href="#"><i class="display-flex-center zmdi zmdi-facebook"></i></a></li>
                                <li><a href="#"><i class="display-flex-center zmdi zmdi-twitter"></i></a></li>
                                <li><a href="#"><i class="display-flex-center zmdi zmdi-google"></i></a></li>
                            </ul>
                        </div>
                        <div class="social-login" style='margin-top:10px!important'>
                            <span class='p-0'>All Ready have a account.? <a href="login.php" style="text-decoration: none;">Login</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/sweetalert.min.js">
        
    </script>
    <script>
        $('document').ready(function(){

            $('#signUpForm').on("submit",function(e){
                e.preventDefault();
                var data= $('#signUpForm').serialize();
                
                $.ajax({
                    url:'signUp.php',
                    method:'POST',
                    data:data,
                    processData:false,
                    dataType:false,
                    success:function(result){
                        if(result=="done"){
                            swal("success", "Login Successful!", "success");
                            setTimeout(function(){
                                location.href='dashboard/';
                            },1000);
                        }
                        else{
                            swal("Failed", result, "error");
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>