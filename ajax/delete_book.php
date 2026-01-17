<?php

include('../include/config.php');
session_start();
$id = $_POST['id'];
$member_id=$_SESSION['id'];
$query_member=mysqli_query($conn,"SELECT `name` FROM `admin` WHERE `id`='$member_id'");
$row_member=mysqli_fetch_assoc($query_member);
$deleted_by=$row_member['name'];
$query_member=mysqli_query($conn,"SELECT * FROM `books` WHERE `id`='$id'");
$row_member=mysqli_fetch_assoc($query_member);
$status=$row_member['status'];
if($status == "Issued"){
    $data = array(
        'status'=>'Book Not Deleted ! Its already Issued',
    );

}else{
    $accession_number=$row_member['accession_number'];
    $title=$row_member['title'];
    $author=$row_member['author'];
    $subject=$row_member['subject'];
    $publisher=$row_member['publisher'];
    $edition=$row_member['edition'];
    $year=$row_member['year'];
    $pages=$row_member['pages'];
    $vol=$row_member['vol'];
    $source=$row_member['source'];
    $bill_no=$row_member['bill_no'];
    $cost=$row_member['cost'];
    $class=$row_member['class'];
    $book_number=$row_member['book_number'];
    $withdrawal_number=$row_member['withdrawal_number'];
    $remarks=$row_member['remarks'];
    $location=$row_member['location'];
    $rack=$row_member['rack'];
    $shelf=$row_member['shelf'];
    $topic=$row_member['topic'];
    $isbn=$row_member['isbn'];
    $barcode=$row_member['barcode'];
    $status="Available";
    
    //$deleted_by=$_SESSION['id'];
    $query_deleted_logs=mysqli_query($conn,"INSERT INTO `books_deleted_log`(`accession_number`, `title`, `author`, `subject`, `publisher`, `edition`, `year`, `pages`, `vol`, `source`, `bill_no`, `cost`, `class`, `book_number`, `withdrawal_number`, `remarks`, `location`, `rack`, `shelf`, `topic`, `isbn`, `barcode`,`status`,`deleted_by`) VALUES ('$accession_number','$title','$author','$subject','$publisher','$edition','$year','$pages','$vol','$source','$bill_no','$cost','$class','$book_number','$withdrawal_number','$remarks','$location','$rack','$shelf','$topic','$isbn','$barcode','$status','$deleted_by')");
    if($query_deleted_logs){
$sql = "DELETE FROM `books` WHERE `id`='$id'";
$delQuery =mysqli_query($conn,$sql);
if($delQuery==true)
{
	 $data = array(
        'status'=>'Book Deleted Successfully !',
     );

}
else
{
     $data = array(
        'status'=>'Book Not Deleted !',
     );

}
}
}
echo json_encode($data);
?>