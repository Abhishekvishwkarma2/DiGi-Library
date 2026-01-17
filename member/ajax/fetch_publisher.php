<?php
include_once('../include/config.php');

if (isset($_POST['publisher'])) {
    $publisher = mysqli_real_escape_string($conn,$_POST['publisher']);
    $sql = "SELECT DISTINCT publisher FROM books WHERE publisher LIKE '%$publisher%' ";
    $query=mysqli_query($conn,$sql);

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            echo '<div class="publisher_suggestion" style="padding:5px; cursor:pointer;">' . $row['publisher'] . '</div>';
        }
    } else {
        echo '<div style="padding:5px;">No results found</div>';
    }
}
?>
