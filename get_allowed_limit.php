<?php
require_once("../include/config.php");
session_start();

// $group = $_GET['group'];

// $response = ['allowed' => 0];

// if ($group != '') {
    $query = mysqli_query($conn, "SELECT `allowed_books` FROM `group_fine_master` WHERE `group_name`='Student'");
    if ($data = mysqli_fetch_assoc($query)) {
        $response['allowed'] = (int)$data['allowed_books'];
    }
// }

echo json_encode($response);
?>