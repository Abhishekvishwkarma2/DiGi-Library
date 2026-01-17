<?php
include_once('../include/config.php');
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST['member_id'];
    $books = $_POST['books'];
    $id=$_SESSION['id'];
    $book_issue_date = date('Y-m-d');
    $query_admin=mysqli_query($conn,"SELECT `id`,`username` FROM `admin` WHERE `id`='$id'");
    $row_admin=mysqli_fetch_assoc($query_admin);
    $username=$row_admin['username'];
    $status="Issued";
    foreach ($books as $book_id) {
        $sql = "INSERT INTO `books_transaction`(`accession_number`, `member_id`, `book_issue_date`,  `book_issued_by`) VALUES ('$book_id','$member_id','$book_issue_date','$username')";
        $query=mysqli_query($conn,$sql);
        
        // Update book status to 'issued'
        $query_book_update=mysqli_query($conn,"UPDATE `books` SET `status`='$status' WHERE `id`='$book_id'");
    }
    echo 'Books issued successfully!';
//    if($query_book_update){
    //     echo 'Books issued successfully!';
    //     echo 'Books issued successfully!';
    // }else{
    //     echo 'Books Not issued!';   
    // }
}
?>
