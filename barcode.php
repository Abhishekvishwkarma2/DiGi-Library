<?php
require 'vendor/autoload.php'; // Load Composer packages
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lms";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch barcode from database
$sql = "SELECT barcode FROM books WHERE id = 12"; // Change ID as needed
$query = mysqli_query($conn,$sql);

if (mysqli_num_rows($query) > 0) {
    $row = mysqli_fetch_assoc($query);
    $barcode_text = $row['barcode'];
} else {
    die("No barcode found.");
}

// Generate Barcode
use Picqer\Barcode\BarcodeGeneratorPNG;
$generator = new BarcodeGeneratorPNG();
header('Content-Type: image/png');
$barcode = $generator->getBarcode($barcode_text, $generator::TYPE_CODE_128);
echo $barcode;
?>
