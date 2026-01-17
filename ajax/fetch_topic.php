<?php
include_once('../include/config.php');

if (isset($_POST['topic'])) {
    $topic = mysqli_real_escape_string($conn,$_POST['topic']);
    $sql = "SELECT DISTINCT topic FROM books WHERE topic LIKE '%$topic%' ";
    $query=mysqli_query($conn,$sql);

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            echo '<div class="topic_suggestion" style="padding:5px; cursor:pointer;">' . $row['topic'] . '</div>';
        }
    } else {
        echo '<div style="padding:5px;">No results found</div>';
    }
}
?>
