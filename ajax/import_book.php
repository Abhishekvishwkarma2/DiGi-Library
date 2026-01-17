<?php


include_once('../include/config.php');
require '../vendor/autoload.php'; // PhpSpreadsheet Library

use PhpOffice\PhpSpreadsheet\IOFactory;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["import_file"])) {
        $file = $_FILES["import_file"]["tmp_name"];
        $uploadType = $_POST["upload_type"];

        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray();
        $totalRowsInExcel = count($data) - 1; // assuming first row is header

        if ($uploadType == "new") {
            foreach (array_slice($data, 1) as $row) {
                $accession_number=mysqli_real_escape_string($conn,$row[0]);
                $title=mysqli_real_escape_string($conn,$row[1]);
                $author=mysqli_real_escape_string($conn,$row[2]);
                $subject=mysqli_real_escape_string($conn,$row[3]);
                $publisher=mysqli_real_escape_string($conn,$row[4]);
                $edition=mysqli_real_escape_string($conn,$row[5]);
                $year=mysqli_real_escape_string($conn,$row[6]);
                $pages=mysqli_real_escape_string($conn,$row[7]);
                $vol=mysqli_real_escape_string($conn,$row[8]);
                $source=mysqli_real_escape_string($conn,$row[9]);
                $bill_no=mysqli_real_escape_string($conn,$row[10]);
                $cost=mysqli_real_escape_string($conn,$row[11]);
                $class=mysqli_real_escape_string($conn,$row[12]);
                $book_number=mysqli_real_escape_string($conn,$row[13]);
                $withdrawal_number=mysqli_real_escape_string($conn,$row[14]);
                $remarks=mysqli_real_escape_string($conn,$row[15]);
                $location=mysqli_real_escape_string($conn,$row[16]);
                $rack=mysqli_real_escape_string($conn,$row[17]);
                $shelf=mysqli_real_escape_string($conn,$row[18]);
                $topic=mysqli_real_escape_string($conn,$row[19]);
                $isbn=mysqli_real_escape_string($conn,$row[20]);
                $barcode=mysqli_real_escape_string($conn,$row[0]);
                $status="Available";
                $sql="INSERT INTO `books`(`accession_number`, `title`, `author`, `subject`, `publisher`, `edition`, `year`, `pages`, `vol`, `source`, `bill_no`, `cost`, `class`, `book_number`, `withdrawal_number`, `remarks`, `location`, `rack`, `shelf`, `topic`, `isbn`, `barcode`,`status`) VALUES ('$accession_number','$title','$author','$subject','$publisher','$edition','$year','$pages','$vol','$source','$bill_no','$cost','$class','$book_number','$withdrawal_number','$remarks','$location','$rack','$shelf','$topic','$isbn','$barcode','$status')";
                $query=mysqli_query($conn,$sql);
            }
            echo '<div class="alert alert-success">New Record Inserted Successfully!</div>';
        } elseif ($uploadType == "existing") {
            $sql = "SELECT id FROM books ORDER BY id DESC LIMIT $totalRowsInExcel";
            $query=mysqli_query($conn,$sql);
    
            $dbIds = [];
            while ($row = mysqli_fetch_assoc($query)) {
                $dbIds[] = $row['id'];
            }
            $dbIds = array_reverse($dbIds);

                // Get only the Excel rows (skip header)
    $excelRows = array_slice($data, 1);

    foreach ($excelRows as $index => $row) {
        if (!isset($dbIds[$index])) break;

        $id = $dbIds[$index];
               // print_r($dbIds = array_reverse($dbIds)); //
                $accession_number=mysqli_real_escape_string($conn,$row[0]);
                $title=mysqli_real_escape_string($conn,$row[1]);
                $author=mysqli_real_escape_string($conn,$row[2]);
                $subject=mysqli_real_escape_string($conn,$row[3]);
                $publisher=mysqli_real_escape_string($conn,$row[4]);
                $edition=mysqli_real_escape_string($conn,$row[5]);
                $year=mysqli_real_escape_string($conn,$row[6]);
                $pages=mysqli_real_escape_string($conn,$row[7]);
                $vol=mysqli_real_escape_string($conn,$row[8]);
                $source=mysqli_real_escape_string($conn,$row[9]);
                $bill_no=mysqli_real_escape_string($conn,$row[10]);
                $cost=mysqli_real_escape_string($conn,$row[11]);
                $class=mysqli_real_escape_string($conn,$row[12]);
                $book_number=mysqli_real_escape_string($conn,$row[13]);
                $withdrawal_number=mysqli_real_escape_string($conn,$row[14]);
                $remarks=mysqli_real_escape_string($conn,$row[15]);
                $location=mysqli_real_escape_string($conn,$row[16]);
                $rack=mysqli_real_escape_string($conn,$row[17]);
                $shelf=mysqli_real_escape_string($conn,$row[18]);
                $topic=mysqli_real_escape_string($conn,$row[19]);
                $isbn=mysqli_real_escape_string($conn,$row[20]);
                $barcode=mysqli_real_escape_string($conn,$row[0]);
                $status="Available";
                $sql="UPDATE `books` SET `accession_number`='$accession_number',`title`='$title',`author`='$author',`subject`='$subject',`publisher`='$publisher',`edition`='$edition',`year`='$year',`pages`='$pages',`vol`='$vol',`source`='$source',`bill_no`='$bill_no',`cost`='$cost',`class`='$class',`book_number`='$book_number',`withdrawal_number`='$withdrawal_number',`remarks`='$remarks',`location`='$location',`rack`='$rack',`shelf`='$shelf',`topic`='$topic',`isbn`='$isbn',`barcode`='$barcode',`status`='$status' WHERE `id`='$id'";
                $query=mysqli_query($conn,$sql);
            }
        //}
            echo '<div class="alert alert-success">Existing record Updated Successfully!</div>';

        }
    } else {
        echo "No file uploaded.";
    }
}
?>