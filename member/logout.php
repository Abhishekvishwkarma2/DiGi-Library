<?php
    include_once('include/config.php');
    session_start();
    $id=$_SESSION['id'];
    // $sql_logs=mysqli_query($conn,"INSERT INTO `admin_logs`(`admin_id`,`logs`) VALUES ('$id','logout')");
    unset($_SESSION["id"]);
    header("Location:index.php");
?>