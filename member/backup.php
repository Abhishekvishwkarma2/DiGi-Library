<?php
include_once('include/config.php');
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
$backup_file_name = 'resources/backup_jmada '.'_' . date("Y-m-d_H-i-s") . '.sql';
file_put_contents($backup_file_name, $sqlScript);

$msg='<div class="alert alert-success"> Backup Saved Successfully under Resources Folder !</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
            <?php include_once('include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include_once('include/topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="card shadow mb-4 mt-2">
                        <div class="card-header py-3">
                            <h4 class="mt-2 text-center">Database Backup</h4></h4>
                        </div>
                        <div class="card-body">
                            <?php echo $msg; ?>
                            <div class="table-responsive">
                               <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                               <button name="backup" class="btn btn-info btn-user btn-block" id="backup">Backup Database</button>
                            </form>
                            </div>
                        </div>
                    </div>
                    <!-- Blank Page -->
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
                <?php include_once('include/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
</body>
</html>
