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

        if ($uploadType == "new") {
            foreach (array_slice($data, 1) as $row) {
                $group_name=mysqli_real_escape_string($conn,$_POST['group_name']);
                $name=mysqli_real_escape_string($conn,$_POST['name']);
                $username=mysqli_real_escape_string($conn,$_POST['username']);
                $password=mysqli_real_escape_string($conn,$_POST['password']);
                $address=mysqli_real_escape_string($conn,$_POST['address']);
                $course=mysqli_real_escape_string($conn,$_POST['course']);
                $contact1=mysqli_real_escape_string($conn,$_POST['contact1']);
                $contact2=mysqli_real_escape_string($conn,$_POST['contact2']);
                $remarks=mysqli_real_escape_string($conn,$_POST['remarks']);
                $sql="INSERT INTO `member`(`group_name`, `name`, `username`, `password`, `address`, `course`, `contact1`, `contact2`, `remarks`) VALUES ('$group_name','$name','$username','$password','$address','$course','$contact1','$contact2','$remarks')";
                $query=mysqli_query($conn,$sql);
            }
            echo '<div class="alert alert-success">New Record Inserted Successfully!</div>';
        } elseif ($uploadType == "existing") {
            foreach (array_slice($data, 1) as $row) {
                $group_name=mysqli_real_escape_string($conn,$row[0]);
                $name=mysqli_real_escape_string($conn,$row[1]);
                $username=mysqli_real_escape_string($conn,$row[2]);
                $password=mysqli_real_escape_string($conn,$row[3]);
                $address=mysqli_real_escape_string($conn,$row[4]);
                $course=mysqli_real_escape_string($conn,$row[5]);
                $contact1=mysqli_real_escape_string($conn,$row[6]);
                $contact2=mysqli_real_escape_string($conn,$row[7]);
                $remarks=mysqli_real_escape_string($conn,$row[8]);
                $sql="UPDATE `member` SET `group_name`='$group_name',`name`='$name',`username`='$username',`password`='$password',`address`='$address',`course`='$course',`contact1`='$contact1',`contact2`='$contact2',`remarks`='$remarks' WHERE 1";
                $query=mysqli_query($conn,$sql);
            }
            echo '<div class="alert alert-success">Existing record Updated Successfully!</div>';

        }
    } else {
        echo "No file uploaded.";
    }
}
?>