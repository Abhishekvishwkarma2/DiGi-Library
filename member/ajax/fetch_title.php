<?php
include_once('../include/config.php');

if (isset($_POST['title'])) {
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $sql = "SELECT DISTINCT title FROM books WHERE title LIKE '%$title%' ";
    $query=mysqli_query($conn,$sql);

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            echo '<div class="title_suggestion" style="padding:5px; cursor:pointer;">' . $row['title'] . '</div>';
        }
    } else {
        echo '<div style="padding:5px;">No results found</div>';
    }
}
?>
