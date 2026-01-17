<?php
include_once('../include/config.php');
session_start();
if (isset($_POST['username'])) {
    $inputUsername = mysqli_real_escape_string($conn,$_POST['username']);
    $sql = "SELECT * FROM `member` WHERE `username` LIKE '%$inputUsername%'";
    $query = mysqli_query($conn,$sql);
    $rowcount = mysqli_num_rows($query);
    // Check if a record is found
    if ($rowcount > 0) {
        echo 'taken'; // Username is already taken
    } else {
        echo 'available'; // Username is available
    }
}
?>