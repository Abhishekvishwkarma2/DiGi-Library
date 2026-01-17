<?php
include_once('../include/config.php');

if (isset($_POST["role"])) {
    $role= mysqli_real_escape_string($conn,$_POST["role"]);
    $sql = "SELECT * FROM `member` WHERE `group_name`='$role'";
    $query=mysqli_query($conn,$sql);
    
    echo '<option label="Select User"></option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo "<option value='{$row['id']}'>{$row['name']}</option>";
    }
}
?>