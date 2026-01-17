<?php
include_once('../include/config.php');
if (isset($_POST['author'])) {
    $author = $_POST['author'];
    $sql="SELECT * FROM `author` WHERE `author` LIKE '%$author%'";
    $query=mysqli_query($conn,$sql);
    $rowcount=mysqli_num_rows($query);
    if ($rowcount > 0) {
        while($row=mysqli_fetch_assoc($query)){
            echo "<li>" . $row['author'] . "</li>";    
        }
    } else {
        echo "<li>No results found</li>";
    }
}
?>
