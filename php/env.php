<?php
    date_default_timezone_set('Asia/Dhaka');
    // Database Connection
    $databaseName="getify";
    $databaseUser="root";
    $databasePass="";
    $databaseServer="localhost";
    $dbc=mysqli_connect($databaseServer,$databaseUser,$databasePass,$databaseName);
    if($dbc){

    }
    else{
        echo"Database connection failed.!";
    }
    function user($userid){
        global $dbc;
        return $User=mysqli_fetch_array(mysqli_query($dbc,"SELECT * FROM `users` WHERE `id`='$userid'"));
    }
    function admin($userid){
        global $dbc;
        return $User=mysqli_fetch_array(mysqli_query($dbc,"SELECT * FROM `systemadmin` WHERE `id`='$userid'"));
    }
    function LostP($user_id){
        global $dbc;
        return $User=mysqli_fetch_array(mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE `lostBy`='$user_id' order by id desc"));
    }
    function LostPD($postId){
        global $dbc;
        return $User=mysqli_fetch_array(mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE `id`='$postId' order by id desc"));
    }
    function countPost(){
        global $dbc;
        return mysqli_num_rows(mysqli_query($dbc,"SELECT * FROM `lostpost`"));
    }
    function FounDPost(){
        global $dbc;
        return mysqli_num_rows(mysqli_query($dbc,"SELECT * FROM `lostpost` where FoundBy!=''"));
    }
    function pendingPost(){
        global $dbc;
        return mysqli_num_rows(mysqli_query($dbc,"SELECT * FROM `lostpost` where FoundBy=''"));
    }
?>