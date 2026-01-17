<?php

include('../include/config.php');
$group_id = $_POST['id'];
$check_query=mysqli_query($conn,"SELECT `group_name` FROM `group_fine_master` WHERE `id`='$group_id'");
$row_query=mysqli_fetch_assoc($check_query);
$group_name=$row_query['group_name'];
$query_member=mysqli_query($conn,"SELECT * FROM `member` WHERE `group_name`='$group_name'");
if(mysqli_num_rows($query_member) > 0){
    $data = array(
        'status'=>'Group Name already exist in Member Table!',
      
    );

}else{
$sql = "DELETE FROM `group_fine_master` WHERE `id`='$group_id'";
$delQuery =mysqli_query($conn,$sql);
if($delQuery==true)
{
	 $data = array(
        'status'=>'Group/Fine Deleted Successfully!',
       
    );

}
else
{
     $data = array(
        'status'=>'GRoup/Fine Not Deleted!',
      
    );

}
}
echo json_encode($data);
?>