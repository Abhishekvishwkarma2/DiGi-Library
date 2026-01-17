<?php

include('../include/config.php');
session_start();
$id = $_POST['id'];
$member_id=$_SESSION['id'];
$query_member=mysqli_query($conn,"SELECT `name` FROM `admin` WHERE `id`='$member_id'");
$row_member=mysqli_fetch_assoc($query_member);
$deleted_by=$row_member['name'];
$query_member_id=mysqli_query($conn,"SELECT * FROM `member` WHERE `id`='$id'");
$row_member_id=mysqli_fetch_assoc($query_member_id);
$member_id=$row_member_id['member_id'];
$query_member=mysqli_query($conn,"SELECT * FROM `books_transaction` WHERE `member_id`='$member_id' && `book_return_date` IS NULL;");
if(mysqli_num_rows($query_member) > 0){
    $data = array(
        'status'=>'Member Already Issued Book ! Please return first',
      
    );

}else{
// $sql_image = "SELECT `photo` FROM `member` WHERE `id`='$id'";
// $query_image = mysqli_query($conn, $sql_image);
// $row_image = mysqli_fetch_assoc($query_image);

// if ($row_image['photo'] != '') {
//     unlink('../images/'.$row_image['photo']);
// }
$group_name=$row_member_id['group_name'];
$member_id=$row_member_id['member_id'];
$name=$row_member_id['name'];
$username=$row_member_id['username'];
$password=$row_member_id['password'];
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$address=$row_member_id['address'];
$course=$row_member_id['course'];
$contact1=$row_member_id['contact1'];
$contact2=$row_member_id['contact2'];
$remarks=$row_member_id['remarks'];
$valid_upto=$row_member_id['valid_upto'];
$card_no=$row_member_id['card_no'];
$photo=$row_member_id['photo'];
// $photo = $_FILES['photo']['name'];
// $photo_tmp = $_FILES['photo']['tmp_name'];
// $photo_size = $_FILES['photo']['size'];
// $ext_photo =pathinfo($photo,PATHINFO_EXTENSION);
// $photo_allowed_types = ['jpg', 'jpeg', 'png'];
// $rename_photo=date('Ymdhis').'.'.$ext_photo;
// $folder_photo="images/".$rename_photo;
// $move_photo=move_uploaded_file($photo_tmp,$folder_photo);
$sql_deleted_logs="INSERT INTO `member_deleted_logs`(`member_id`,`group_name`, `name`, `username`, `password`, `address`, `course`, `contact1`, `contact2`, `remarks`,`valid_upto`,`photo`,`card_no`,`deleted_by`) VALUES ('$member_id','$group_name','$name','$username','$hashed_password','$address','$course','$contact1','$contact2','$remarks','$valid_upto','$photo','$card_no','$deleted_by')";
$query_deleted_logs=mysqli_query($conn,$sql_deleted_logs);
if($query_deleted_logs){
$sql = "DELETE FROM `member` WHERE `id`='$id'";
$delQuery =mysqli_query($conn,$sql);
if($delQuery==true)
{
	 $data = array(
        'status'=>'Member Deleted Successfully!',
       
    );

}
else
{
     $data = array(
        'status'=>'Member Not Deleted!',
      
    );

}
}
}
echo json_encode($data);
?>