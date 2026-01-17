<?php
include_once('include/config.php');
session_start();
include_once('login_check.php');
// Fetch data from database
$sql = "SELECT * FROM `books` WHERE 1"; // Modify as per your table
$query=mysqli_query($conn,$sql);

if (mysqli_num_rows($query) > 0) {
    $filename = "export_" . date('Y-m-d') . ".xls";

    // Set headers to download the file
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    // Output column headers
    echo "Accession Number\ttitle\tAuthor\tsubject\tPublisher\tEdition\tyear\tPages\tVol\tSource\tBill No\tCost\tClass\tBook Number\tWithdrawal Number\tRemarks\tLocation\tRack\tShelf\tTopic\tISBN\tBarcode\tStatus\n";

    // Output data rows
    while ($row = mysqli_fetch_assoc($query)) {
        echo $row['accession_number'] . "\t" . 
             $row['title'] . "\t" . 
             $row['author'] . "\t" . 
             $row['subject'] . "\t" . 
             $row['publisher'] . "\t" . 
             $row['edition'] . "\t" . 
             $row['year'] . "\t" . 
             $row['pages'] . "\t" . 
             $row['vol'] . "\t" . 
             $row['source'] . "\t" . 
             $row['bill_no'] . "\t" . 
             $row['cost'] . "\t" . 
             $row['class'] . "\t" . 
             $row['book_number'] . "\t" . 
             $row['withdrawal_number'] . "\t" . 
             $row['remarks'] . "\t" . 
             $row['location'] . "\t" .
             $row['rack'] . "\t" .
             $row['shelf'] . "\t" . 
             $row['topic'] . "\t" . 
             $row['isbn'] . "\t" . 
             $row['barcode'] . "\t" . 
             $row['status'] . "\n" ;
    }
} else {
    echo "No records found";
}
?>
