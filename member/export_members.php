<?php
include_once('include/config.php');
session_start();
include_once('login_check.php');
// Fetch data from database
$sql = "SELECT * FROM `member` WHERE 1"; // Modify as per your table
$query=mysqli_query($conn,$sql);

if (mysqli_num_rows($query) > 0) {
    $filename = "export_" . date('Y-m-d') . ".xls";

    // Set headers to download the file
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    // Output column headers
    echo "Group\tName\tUsername\tAddress\tCourse\tContact Number\tAlternate Contact Number\tRemarks\n";

    // Output data rows
    while ($row = mysqli_fetch_assoc($query)) {
        echo $row['group_name'] . "\t" . 
             $row['name'] . "\t" . 
             $row['username'] . "\t" . 
             $row['address'] . "\t" . 
             $row['course'] . "\t" . 
             $row['contact1'] . "\t" . 
             $row['contact2'] . "\t" . 
             $row['remarks'] . "\n" ;
    }
} else {
    echo "No records found";
}
?>
