<?php
include_once('../include/config.php');

if (isset($_POST['member_id'])) {
    $member_id = mysqli_real_escape_string($conn,$_POST['member_id']);
    $sql = "SELECT `member_id`,`name` FROM `member` WHERE `member_id` LIKE '%$member_id%' ";
    $query=mysqli_query($conn,$sql);

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            echo '<div class="member_suggestion" style="padding:5px; cursor:pointer;">' . $row['member_id'] . '</div>';
        }
    } else {
        echo '<div style="padding:5px;">No results found</div>';
    }
}
?>
