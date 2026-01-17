 <?php

include_once('include/config.php');
$sql="SELECT * FROM `admin` WHERE 1";
$query=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($query)){
    print_r($row);
}
?> 