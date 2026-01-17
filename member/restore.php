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
                            <h4 class="mt-2 text-center">Database Restore</h4></h4>
                        </div>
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
