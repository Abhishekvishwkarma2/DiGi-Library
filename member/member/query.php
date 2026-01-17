<?php
include_once('include/config.php');
// $sql="CREATE TABLE `books_master` (
//   `id` int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//   `accession_number` varchar(100) NOT NULL,
//   `title` varchar(50) DEFAULT NULL,
//   `author` varchar(50) DEFAULT NULL,
//   `subject` varchar(100) DEFAULT NULL,
//   `publisher` varchar(100) DEFAULT NULL,
//   `edition` varchar(100) DEFAULT NULL,
//   `year` varchar(10) DEFAULT NULL,
//   `pages` varchar(10) DEFAULT NULL,
//   `vol` varchar(100) DEFAULT NULL,
//   `source` varchar(100) DEFAULT NULL,
//   `bill_no` varchar(100) DEFAULT NULL,
//   `cost` varchar(10) DEFAULT NULL,
//   `class` varchar(10) DEFAULT NULL,
//   `book_number` varchar(100) DEFAULT NULL,
//   `withdrawal_number` varchar(100) DEFAULT NULL,
//   `remarks` varchar(100) DEFAULT NULL,
//   `location` varchar(10) DEFAULT NULL,
//   `topic` varchar(10) DEFAULT NULL,
//   `isbn` varchar(100) DEFAULT NULL,
//   `barcode` varchar(100) DEFAULT NULL,
//   `status` varchar(100) DEFAULT NULL,
//   `created_at` datetime DEFAULT current_timestamp()
// ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

// // create Admin Table
// "CREATE TABLE `admin` (
//   `id` int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//   `name` varchar(100) NOT NULL,
//   `username` varchar(100) DEFAULT NULL,
//   `password` varchar(200) DEFAULT NULL,
//   `role` varchar(10) DEFAULT NULL,
//   `status` varchar(100) DEFAULT NULL,
//   `created_at` datetime DEFAULT current_timestamp()
// ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

// // create Member Table
// "CREATE TABLE `member` (
//   `id` int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//   `name` varchar(100) NOT NULL,
//   `username` varchar(100) NOT NULL,
//   `password` varchar(200) NOT NULL,
//   `address` text DEFAULT NULL,
//   `course` varchar(100) DEFAULT NULL,
//   `contact1` varchar(50) DEFAULT NULL,
//   `contact2` varchar(50) DEFAULT NULL,
//   `remarks` varchar(100) DEFAULT NULL,
//   `valid_upto` varchar(100) DEFAULT NULL,
//   `created_at` datetime DEFAULT current_timestamp()
// ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

// // create Book Transaction Table
// "CREATE TABLE `books_transaction` (
//   `id` int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//   `accession_number` varchar(100) NOT NULL,
//   `member_id` varchar(100) NOT NULL,
//   `book_issue_date` date NOT NULL,
//   `book_return_date` date DEFAULT NULL,
//   `fine` varchar(50) DEFAULT NULL,
//   `remarks` text DEFAULT NULL,
//   `extra_days` varchar(50) DEFAULT NULL,
//   `book_issued_by` varchar(100) DEFAULT NULL,
//   `book_return_by` varchar(100) DEFAULT NULL
// ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

// // create Group  Table
// "CREATE TABLE `group_fine_master` (
//   `id` int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//   `group_name` varchar(100) NOT NULL,
//   `fine_per_day` varchar(100) NOT NULL,
//   `allowed_books` varchar(50) NOT NULL,
//   `days_allowed` varchar(50) DEFAULT NULL,
//    `created_at` datetime DEFAULT current_timestamp()
// ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

echo $sql="SELECT accession_number, book_issue_date, book_return_date, DATEDIFF(CURDATE(), book_issue_date) AS days_issued, CASE WHEN DATEDIFF(CURDATE(), book_issue_date) > 7 THEN (DATEDIFF(CURDATE(), book_issue_date) - 7) ELSE 0 END AS overdue_days, CASE WHEN DATEDIFF(CURDATE(), book_issue_date) > 7 THEN (DATEDIFF(CURDATE(), book_issue_date) - 7) * 10 ELSE 0 END AS fine_amount FROM `books_transaction` WHERE `book_return_date` IS NULL";
$query = mysqli_query($conn,$sql);
// if($query){
//     echo "Updated";
// }else{
//     echo "Not Updated";
// }
while($row=mysqli_fetch_assoc($query)){
    print_r($row);
}

// // admin
// // select all
// $sql = "SELECT * FROM `admin`";
// // select one
// $sql = "SELECT * FROM `admin` WHERE `id`='1'";
// // Insert
// $sql = "INSERT INTO `admin`(`id`, `name`, `email`, `contact_number`, `password`, `usertype`, `status`, `created_at`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]')";
// // Update
// $sql = "UPDATE `admin` SET `id`='[value-1]',`name`='[value-2]',`email`='[value-3]',`contact_number`='[value-4]',`password`='[value-5]',`usertype`='[value-6]',`status`='[value-7]',`created_at`='[value-8]' WHERE `id`='1'";
// // delete
// $sql = "DELETE FROM `admin` WHERE `id`='1'";
// // admin

// // Doctors
// // select all
// $sql = "SELECT * FROM `doctors`";
// // select one
// $sql = "SELECT * FROM `doctors` WHERE `id`='1'";
// // Insert
// $sql = "INSERT INTO `doctors`(`id`, `name`, `email`, `username`, `password`, `contact_number`, `usertype`, `fathers_name`, `certificate_number`, `certificate_type`, `doctor_type`, `qualification`, `authority_granting_qualification`, `passing_year`, `registration_number`, `registration_date`, `additional_qualification`, `due_date`, `photo`, `status`, `qls`, `created_at`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]','[value-10]','[value-11]','[value-12]','[value-13]','[value-14]','[value-15]','[value-16]','[value-17]','[value-18]','[value-19]','[value-20]','[value-21]','[value-22]')";
// // Update
// $sql = "UPDATE `doctors` SET `id`='[value-1]',`name`='[value-2]',`email`='[value-3]',`username`='[value-4]',`password`='[value-5]',`contact_number`='[value-6]',`usertype`='[value-7]',`fathers_name`='[value-8]',`certificate_number`='[value-9]',`certificate_type`='[value-10]',`doctor_type`='[value-11]',`qualification`='[value-12]',`authority_granting_qualification`='[value-13]',`passing_year`='[value-14]',`registration_number`='[value-15]',`registration_date`='[value-16]',`additional_qualification`='[value-17]',`due_date`='[value-18]',`photo`='[value-19]',`status`='[value-20]',`qls`='[value-21]',`created_at`='[value-22]' WHERE `id`='1'";
// // delete
// $sql = "DELETE FROM `doctors` WHERE `id`='1'";
// // Doctors

// // Doctors Temporary
// // select all
// $sql = "SELECT * FROM `doctors_temporary`";
// // select one
// $sql = "SELECT * FROM `doctors_temporary` WHERE `id`='1'";
// // Insert
// $sql = "INSERT INTO `doctors_temporary`(`id`, `registration_number`, `email`, `contact_number`, `photo`, `admin_status_change_date`, `status`, `password_change`, `created_at`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]')";
// // Update
// $sql = "UPDATE `doctors_temporary` SET `id`='[value-1]',`registration_number`='[value-2]',`email`='[value-3]',`contact_number`='[value-4]',`photo`='[value-5]',`admin_status_change_date`='[value-6]',`status`='[value-7]',`password_change`='[value-8]',`created_at`='[value-9]' WHERE `id`='1'";
// // delete
// $sql = "DELETE FROM `doctors_temporary` WHERE `id`='1'";
// // Doctors Temporary

// // Renewal Transaction
// // select all
// $sql = "SELECT * FROM `renewal_certificate`";
// // select one
// $sql = "SELECT * FROM `renewal_certificate` WHERE `id`='1'";
// // Insert
// $sql = "INSERT INTO `renewal_certificate`(`id`, `registration_number`, `doctor_name`, `certificate_number`, `status`, `issued_date_time`, `ip_address`, `created_at`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]')";
// // Update
// $sql = "UPDATE `renewal_certificate` SET `id`='[value-1]',`registration_number`='[value-2]',`doctor_name`='[value-3]',`certificate_number`='[value-4]',`status`='[value-5]',`issued_date_time`='[value-6]',`ip_address`='[value-7]',`created_at`='[value-8]' WHERE `id`='1'";
// // delete
// $sql = "DELETE FROM `renewal_certificate` WHERE `id`='1'";
// // Renewal Transaction

// //Transaction
// // select all
// $sql = "SELECT * FROM `transaction`";
// // select one
// $sql = "SELECT * FROM `transaction` WHERE `id`='1'";
// // Insert
// $sql = "INSERT INTO `transaction`(`id`, `transaction_id`, `order_id`, `amount`, `fine`, `total_amount`, `status`, `payment_for`, `description`, `registration_number`, `doctor_name`, `contact_number`, `email`, `document1`, `document2`, `document3`, `photo`, `adminstatus`, `transaction_date`, `created_at`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]','[value-10]','[value-11]','[value-12]','[value-13]','[value-14]','[value-15]','[value-16]','[value-17]','[value-18]','[value-19]','[value-20]')";
// // Update
// $sql = "UPDATE `transaction` SET `id`='[value-1]',`transaction_id`='[value-2]',`order_id`='[value-3]',`amount`='[value-4]',`fine`='[value-5]',`total_amount`='[value-6]',`status`='[value-7]',`payment_for`='[value-8]',`description`='[value-9]',`registration_number`='[value-10]',`doctor_name`='[value-11]',`contact_number`='[value-12]',`email`='[value-13]',`document1`='[value-14]',`document2`='[value-15]',`document3`='[value-16]',`photo`='[value-17]',`adminstatus`='[value-18]',`transaction_date`='[value-19]',`created_at`='[value-20]' WHERE `id`='1'";
// // delete
// $sql = "DELETE FROM `transaction` WHERE `id`='1'";
// //Transaction

?>