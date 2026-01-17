<?php
include_once('include/config.php');
session_start();
$msg="";
if(isset($_POST['backup'])){
// Get all tables
$tables = [];
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_row()) {
    $tables[] = $row[0];
}

$sqlScript = "";

// Loop through tables
foreach ($tables as $table) {
    // Get CREATE TABLE statement
    $result = $conn->query("SHOW CREATE TABLE $table");
    $row = $result->fetch_assoc();
    $sqlScript .= "\n\nDROP TABLE IF EXISTS `$table`;\n"; // <== Add this line
    $sqlScript .= "\n\n" . $row['Create Table'] . ";\n\n";

    // Get data
    $result = $conn->query("SELECT * FROM $table");
    $columnCount = $result->field_count;

    while ($row = $result->fetch_row()) {
        $sqlScript .= "INSERT INTO $table VALUES(";
        for ($i = 0; $i < $columnCount; $i++) {
            $row[$i] = $conn->real_escape_string($row[$i]);
            $row[$i] = isset($row[$i]) ? "'$row[$i]'" : "NULL";
            $sqlScript .= $row[$i];
            if ($i < ($columnCount - 1)) {
                $sqlScript .= ",";
            }
        }
        $sqlScript .= ");\n";
    }
    $sqlScript .= "\n";
}

// Save to .sql file
$backup_file_name = 'resources/backup_digi_library '.'_' . date("Y-m-d_H-i-s") . '.sql';
file_put_contents($backup_file_name, $sqlScript);

$msg='<div class="alert alert-success"> Backup Saved Successfully under Resources Folder !</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
    <style>
        .school_logo{
        width:50px;
    }
    </style>
</head>
<body>
	<div class="wrapper">
		<!-- Sidebar -->
		<?php include_once('include/sidebar.php'); ?>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="main-header">
				<div class="main-header-logo">
					<!-- Logo Header -->
					<?php include_once('include/logo_header.php'); ?>
					<!-- End Logo Header -->
				</div>
				<!-- Navbar Header -->
				<?php include_once('include/topbar.php'); ?>
				<!-- End Navbar -->
			</div>
			
			<div class="container">
				<div class="page-inner">
					<div class="page-header">
						<h3 class="fw-bold mb-3">Backup</h3>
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
								<a href="#">Backup</a>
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
                                            <button name="backup" class="btn btn-info btn-user btn-block" id="backup">Backup Database</button>
                                        </form>
                                    </div>
									<div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table id="basic-datatables" class="display table table-striped table-hover" >
													    <thead>
                                                <tr>
                                                    <th>Files</th>
                                                    <th>Date</th>
                                               </tr>
                                            </thead>
<tbody>
<?php
$folder = "resources/";  

if (is_dir($folder)) {

    $files = glob($folder . "*.sql");

    if (!empty($files)) {

        foreach ($files as $file) {

            $filename = basename($file); // only file name
            $date = date("d-M-Y h:i A", filemtime($file)); // file date

            echo "
                <tr>
                    <td>
                        <a href='download.php?file=" . urlencode($filename) . "' 
                           class='btn btn-sm btn-primary'>
                            Download
                        </a> 
                        &nbsp; $filename
                    </td>
                    <td>$date</td>
                </tr>
            ";
        }

    } else {
        echo "<tr><td colspan='2' class='text-center text-danger'>No SQL files found</td></tr>";
    }

} else {
    echo "<tr><td colspan='2' class='text-center text-danger'>Resources folder not found</td></tr>";
}
?>
</tbody>

                        						</table>
                                              
											</div>
										</div>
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