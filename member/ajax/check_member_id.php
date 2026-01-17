<?php
include_once('../include/config.php');
session_start();
if (isset($_POST['member_id'])) {
    $inputUsername = mysqli_real_escape_string($conn,$_POST['member_id']);
    $sql = "SELECT * FROM `member` WHERE `member_id` LIKE '%$inputUsername%'";
    $query = mysqli_query($conn,$sql);
    $rowcount = mysqli_num_rows($query);

    $sql_transaction = "SELECT `member_id` FROM `books_transaction` WHERE `member_id` LIKE '%$inputUsername%'";
    $query_transaction = mysqli_query($conn,$sql_transaction);
    $rowcount_transaction = mysqli_num_rows($query_transaction);
    // Check if a record is found
    if ($rowcount > 0 || $rowcount_transaction > 0) {
        echo 'taken'; // Username is already taken
    } else {
        echo 'available'; // Username is available
    }
}
?>