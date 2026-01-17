<?php
    include_once('include/config.php');
    require 'vendor/autoload.php'; // Load Composer packages
    session_start();
    include_once('login_check.php');
    $msg="";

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
                                <h4 class="text-center mt-3">View Deleted Books</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                <?php
                                    $id=$_REQUEST['id'];
                                    $sql="SELECT * FROM `books_deleted_log` WHERE `id`='$id'";
                                    $query=mysqli_query($conn,$sql);
                                    $row=mysqli_fetch_assoc($query);
                                ?>
                <div class="form-group">
                    <label>Accession Number</label>
                    <input type="text" class="form-control" name="accession_number" id="accession_number" value="<?php echo $row['accession_number']; ?>" placeholder="Enter Accession Number" readonly>    
                </div>
                <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" class="form-control" name="barcode" id="barcode" value="<?php echo $row['barcode']; ?>" placeholder="Enter Barcode Number" readonly>    
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" class="form-control" name="title" id="title" value="<?php echo $row['title']; ?>" placeholder="Enter Title" readonly>    
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" class="form-control" name="author" id="author" value="<?php echo $row['author']; ?>" placeholder="Enter Author" readonly>  
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" class="form-control" name="subject" id="subject" value="<?php echo $row['subject']; ?>" placeholder="Enter Subject" readonly>    
                </div>
                <div class="form-group">
                    <label>Publisher</label>
                    <input type="text" class="form-control" name="publisher" id="publisher" value="<?php echo $row['publisher']; ?>" placeholder="Enter Publisher" readonly>    
                </div>
                <div class="form-group">
                    <label>Edition</label>
                    <input type="text" class="form-control" name="edition" id="edition" value="<?php echo $row['edition']; ?>" placeholder="Enter Edition" readonly>  
                </div>
                <div class="form-group">
                    <label>Year</label>
                    <input type="text" class="form-control" name="year" id="year" value="<?php echo $row['year']; ?>" placeholder="Enter Year" readonly>    
                </div>
                <div class="form-group">
                    <label>Pages</label>
                    <input type="text" class="form-control" name="pages" id="pages" value="<?php echo $row['pages']; ?>" placeholder="Enter No of pages" readonly>    
                </div>
                <div class="form-group">
                    <label>Vol</label>
                    <input type="text" class="form-control" name="vol" id="vol" value="<?php echo $row['vol']; ?>" placeholder="Enter Vol" readonly>  
                </div>
                <div class="form-group">
                    <label>Source</label>
                    <input type="text" class="form-control" name="source" id="source" value="<?php echo $row['source']; ?>" placeholder="Enter Source" readonly>    
                </div>
                <div class="form-group">
                    <label>Bill no.</label>
                    <input type="text" class="form-control" name="bill_no" id="bill_no" value="<?php echo $row['bill_no']; ?>" placeholder="Enter Bill Number" readonly>    
                </div>
                <div class="form-group">
                    <label>Cost</label>
                    <input type="text" class="form-control" name="cost" id="cost" value="<?php echo $row['cost']; ?>" placeholder="Enter Cost" readonly>    
                </div>
                <div class="form-group">
                    <label>Class</label>
                    <input type="text" class="form-control" name="class" id="class" value="<?php echo $row['class']; ?>" placeholder="Enter Class" readonly> 
                </div>
                <div class="form-group">
                    <label>Book No.</label>
                    <input type="text" class="form-control" name="book_number" id="book_number" value="<?php echo $row['book_number']; ?>" placeholder="Enter Book Number" readonly>    
                </div>
                <div class="form-group">
                    <label>Withdrawal Number</label>
                    <input type="text" class="form-control" name="withdrawal_number" id="withdrawal_number" value="<?php echo $row['withdrawal_number']; ?>" placeholder="Enter Withdrawal Number" readonly>    
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea class="form-control" name="remarks" id="remarks" readonly><?php echo $row['remarks']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" class="form-control" name="location" id="location" value="<?php echo $row['location']; ?>" placeholder="Enter Location" readonly>    
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Rack</label>
                        <input type="text" class="form-control" name="rack" id="rack" value="<?php echo $row['rack']; ?>" placeholder="Enter Rack Number" readonly>    
                    </div>    
                    <div class="form-group col-md-6">
                        <label>Shelf</label>
                        <input type="text" class="form-control" name="shelf" id="shelf" value="<?php echo $row['shelf']; ?>" placeholder="Enter Shelf Number" readonly>    
                    </div>
                </div>
                <div class="form-group">
                    <label>Topic</label>
                    <input type="text" class="form-control" name="topic" id="topic" value="<?php echo $row['topic']; ?>" placeholder="Enter Topic" readonly>  
                    <ul id="authoresult"></ul>  
                </div>
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" class="form-control" name="isbn" id="isbn" value="<?php echo $row['isbn']; ?>" placeholder="Enter ISBN" readonly>    
                </div>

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
        });
               
    </script>

</body>

</html>