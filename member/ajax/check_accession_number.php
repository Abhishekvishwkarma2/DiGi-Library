<?php
include_once('../include/config.php');
session_start();
if (isset($_POST['accession_number'])) {
    $inputUsername = mysqli_real_escape_string($conn,$_POST['accession_number']);
    $sql = "SELECT * FROM `books` WHERE `accession_number` LIKE '%$inputUsername%'";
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