<?php
include_once('../include/config.php');

if (isset($_POST['subject'])) {
    $subject = mysqli_real_escape_string($conn,$_POST['subject']);
    $sql = "SELECT DISTINCT `subject` FROM books WHERE `subject` LIKE '%$subject%' ";
    $query=mysqli_query($conn,$sql);

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            echo '<div class="subject_suggestion" style="padding:5px; cursor:pointer;">' . $row['subject'] . '</div>';
        }
    } else {
        echo '<div style="padding:5px;">No results found</div>';
    }
}
?>
