<?php
include_once('include/config.php');
session_start();
include_once('login_check.php');
// Fetch data from database
echo $sql = "SELECT * FROM `books_transaction` WHERE `book_return_date` IS NOT NULL"; // Modify as per your table
$start_date=$_POST['start_date'];
$end_date=$_POST['end_date'];
if($start_date != ''){
    if ($start_date && $end_date) {
        $sql .= " AND DATE(`book_issue_date`) BETWEEN '$start_date' AND '$end_date'";
    }elseif ($start_date){
        $sql .= " AND DATE(`book_issue_date`)  = '$start_date' ";    
    }else{
        $sql .= " AND DATE(`book_issue_date`)  = '$end_date' ";
    }
}
$query=mysqli_query($conn,$sql);

if (mysqli_num_rows($query) > 0) {
    $filename = "export_book_return" . date('Y-m-d') . ".xls";

    // Set headers to download the file
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    // Output column headers
    echo "Accession Number\tMember ID\tBook Issue Date\tBook Return Date\tFine\tRemarks\tExtra Days\tBook Issue By\tBook Return By\n";

    // Output data rows
    while ($row = mysqli_fetch_assoc($query)) {
        echo $row['accession_number'] . "\t" . 
             $row['member_id'] . "\t" . 
             $row['book_issue_date'] . "\t" . 
             $row['book_return_date'] . "\t" . 
             $row['fine'] . "\t" . 
             $row['remarks'] . "\t" . 
             $row['extra_days'] . "\t" . 
             $row['book_issue_by'] . "\t" . 
             $row['book_return_by'] . "\n" ;
    }
} else {
    echo "No records found";
}
?>
