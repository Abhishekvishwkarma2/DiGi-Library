<?php
include_once('../include/config.php');

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $sql = "SELECT * FROM `books_transaction` WHERE `accession_number`='$id'";
    $query = mysqli_query($conn,$sql);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        echo json_encode($row); // Send data as JSON
    } else {
        echo json_encode([]);
    }
}
?>
