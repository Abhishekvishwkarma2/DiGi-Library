<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    require 'vendor/autoload.php'; // Load PhpSpreadsheet

    use phpOffice\phpspreadsheet\IOFactory;
    use phpOffice\phpspreadsheet\Spreadsheet;

    session_start();
    $msg="";
    // if(isset($_POST['register'])){
    //     $group_name=mysqli_real_escape_string($conn,$_POST['group_name']);
    //     $name=mysqli_real_escape_string($conn,$_POST['name']);
    //     $username=mysqli_real_escape_string($conn,$_POST['username']);
    //     $password=mysqli_real_escape_string($conn,$_POST['password']);
    //     $address=mysqli_real_escape_string($conn,$_POST['address']);
    //     $course=mysqli_real_escape_string($conn,$_POST['course']);
    //     $contact1=mysqli_real_escape_string($conn,$_POST['contact1']);
    //     $contact2=mysqli_real_escape_string($conn,$_POST['contact2']);
    //     $remarks=mysqli_real_escape_string($conn,$_POST['remarks']);
    //     $sql="INSERT INTO `member`(`group_name`, `name`, `username`, `password`, `address`, `course`, `contact1`, `contact2`, `remarks`) VALUES ('$group_name','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]','[value-10]','[value-11]','[value-12]')";
    //     $query=mysqli_query($conn,$sql);
    //     if($query){
    //         $msg = '<div class="alert alert-success">Book Inserted Successfully</div>';
    //     }else{
    //         $msg = '<div class="alert alert-danger">Book Not Inserted</div>';    
    //     }
    // }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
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
                    <div class="row">
                        <div class="card shadow mb-4 mt-2" style="width:100% !important">
                            <div class="card-header py-3">
                                <h4 class="text-center mt-3">Import Books</h4>
                            </div>
                            <div class="card-body">
                                <div id="msg"><?php echo $msg; ?></div>
                                <form id="uploadForm" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="form-group">
                    <label>Select a file:</label>
                    <input type="file" name="import_file" id="import_file">    
                </div>
                <div class="form-group">
                    <input type="radio" name="upload_type" value="new" checked> Upload as New Record</br>
                    <input type="radio" name="upload_type" value="existing"> Upload as Existing Record
                </div>
                <button type="submit" name="import_btn" class="btn btn-info btn-user btn-block">Import</button>
                <hr>
                <a href="resources/book_sample.xlsx" download>Click Here to Download Sample Excel File</a>
            </form>
                            </div>
                        </div>
                    </div>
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
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#uploadForm").on('submit', function(e){
                e.preventDefault();
                var formData = new FormData(this);
                
                $.ajax({
                    url: "ajax/import_members.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response){
                        $("#msg").html(response);
                    }
                });
            });
        });
               
    </script>

</body>

</html>