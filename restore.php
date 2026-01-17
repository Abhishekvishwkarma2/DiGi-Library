<?php
include_once('include/config.php');

$msg="";
if (isset($_FILES["sql_file"])) {
    $file_tmp = $_FILES["sql_file"]["tmp_name"];
    $file_name = $_FILES["sql_file"]["name"];
    
    // Validate file type
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    if ($file_ext != "sql") {
        die("Only .sql files are allowed.");
    }

    // Read SQL file
    $sql = file_get_contents($file_tmp);

    // Split into individual SQL statements
    $queries = explode(";", $sql);
    $success = 0;
    $error = 0;

    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            if ($conn->query($query)) {
                $success++;
            } else {
                echo "Error: " . $conn->error . "<br>";
                $error++;
            }
        }
    }

    echo "<p>SQL import completed.</p>";
    echo "<p>Successful queries: $success</p>";
    echo "<p>Failed queries: $error</p>";
} else {
    echo "No file uploaded.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
     <style>
        
        @media print {
            footer{
                display : none;    
            }
            #hidebuttons{
                display : none;
            }
            #hidealert{
                display : none;
            }
        }
    </style>
</head>
<body>
	<div class="wrapper">
		<!-- Sidebar -->
		<!-- End Sidebar -->

		<div class="main-panel">
			
			<div class="container">
				<div class="page-inner">
					<div class="page-header">
						<h3 class="fw-bold mb-3">Restore</h3>
						<ul class="breadcrumbs mb-3">
							<li class="nav-home">
								<a href="#">
									<i class="icon-home"></i>
								</a>
							</li>
                            <li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Restore</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<!-- <div class="card-header">
									<div class="card-title">Form Elements</div>
								</div> -->
                  				<div class="card-body">
                                       <?php echo $msg; ?>
                            <div class="table-responsive">
                               <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                              <input type="file" name="sql_file" accept=".sql" required>
    <button name="restore" class="btn btn-info btn-user btn-block mt-2" id="restore">Restore Database</button>
                            </form>
                            </div>
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<?php include_once('include/footer.php'); ?>
		</div>
		
		<!-- Custom template | don't include it in your project! -->
		<?php include_once('include/custom_template.php'); ?>
		<!-- End Custom template -->

</div>


	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
    
</body>
</html>