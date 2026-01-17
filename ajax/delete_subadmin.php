<?php

include('../include/config.php');
session_start();
$id = $_POST['id'];
$sql = "DELETE FROM `admin` WHERE `id`='$id'";
$delQuery =mysqli_query($conn,$sql);
if($delQuery==true)
{
	 $data = array(
        'status'=>'Subadmin Deleted Successfully!',
       
    );

}
else
{
     $data = array(
        'status'=>'Subadmin Not Deleted!',
      
    );

}
echo json_encode($data);
?>