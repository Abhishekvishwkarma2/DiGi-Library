<?php
include_once('../include/config.php');

if (isset($_POST['author'])) {
    $author = mysqli_real_escape_string($conn,$_POST['author']);
    $sql = "SELECT DISTINCT author FROM books WHERE author LIKE '%$author%' ";
    $query=mysqli_query($conn,$sql);

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            echo '<div class="author_suggestion" style="padding:5px; cursor:pointer;">' . $row['author'] . '</div>';
        }
    } else {
        echo '<div style="padding:5px;">No results found</div>';
    }
}
?>
