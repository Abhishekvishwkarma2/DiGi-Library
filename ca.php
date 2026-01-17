<?php
    include_once('include/config.php');
    session_start();
    $msg="";
    if(isset($_POST['register'])){
        $accession_number=mysqli_real_escape_string($conn,$_POST['accession_number']);
        $title=mysqli_real_escape_string($conn,$_POST['title']);
        $author=mysqli_real_escape_string($conn,$_POST['author']);
        $subject=mysqli_real_escape_string($conn,$_POST['subject']);
        $publisher=mysqli_real_escape_string($conn,$_POST['publisher']);
        $edition=mysqli_real_escape_string($conn,$_POST['edition']);
        $year=mysqli_real_escape_string($conn,$_POST['year']);
        $pages=mysqli_real_escape_string($conn,$_POST['pages']);
        $vol=mysqli_real_escape_string($conn,$_POST['vol']);
        $source=mysqli_real_escape_string($conn,$_POST['source']);
        $bill_no=mysqli_real_escape_string($conn,$_POST['bill_no']);
        $cost=mysqli_real_escape_string($conn,$_POST['cost']);
        $class=mysqli_real_escape_string($conn,$_POST['class']);
        $book_number=mysqli_real_escape_string($conn,$_POST['book_number']);
        $withdrawal_number=mysqli_real_escape_string($conn,$_POST['withdrawal_number']);
        $remarks=mysqli_real_escape_string($conn,$_POST['remarks']);
        $location=mysqli_real_escape_string($conn,$_POST['location']);
        $rack=mysqli_real_escape_string($conn,$_POST['rack']);
        $shelf=mysqli_real_escape_string($conn,$_POST['shelf']);
        $topic=mysqli_real_escape_string($conn,$_POST['topic']);
        $isbn=mysqli_real_escape_string($conn,$_POST['isbn']);
        $barcode=mysqli_real_escape_string($conn,$_POST['barcode']);
        $status="Available";
        $sql="INSERT INTO `books`(`accession_number`, `title`, `author`, `subject`, `publisher`, `edition`, `year`, `pages`, `vol`, `source`, `bill_no`, `cost`, `class`, `book_number`, `withdrawal_number`, `remarks`, `location`, `rack`, `shelf`, `topic`, `isbn`, `barcode`,`status`) VALUES ('$accession_number','$title','$author','$subject','$publisher','$edition','$year','$pages','$vol','$source','$bill_no','$cost','$class','$book_number','$withdrawal_number','$remarks','$location','$rack','$shelf','$topic','$isbn','$barcode','$status')";
        $query=mysqli_query($conn,$sql);
        if($query){
            $msg = '<div class="alert alert-success">Book Inserted Successfully</div>';
        }else{
            $msg = '<div class="alert alert-danger">Book Not Inserted</div>';    
        }
    }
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
                                <h4 class="text-center mt-3">Add Books</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <!-- <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                </div> -->
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Basic Details</h6></div>
                <div class="form-group">
                    <label>Accession Number <span class="text text-danger">*</span><span id="availability_check"></span></label>
                    <input type="text" class="form-control" name="accession_number" id="accession_number" placeholder="Enter Accession Number" required>    
                </div>
                <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" class="form-control" name="barcode" id="barcode" placeholder="Enter Barcode Number" readonly>    
                </div>
                <div class="form-group">
                    <label>Title</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="title" id="title" placeholder="Enter Title" required>    
                </div>
                <div class="form-group">
                    <label>Author</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="author" id="author" placeholder="Enter Author" required>  
                </div>
                <div class="form-group">
                    <label>Publisher</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="publisher" id="publisher" placeholder="Enter Publisher" required>    
                </div>
                <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Topic Info</h6></div>
                <div class="form-group">
                    <label>Subject</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Enter Subject" required>    
                </div>
                <div class="form-group">
                    <label>Topic</label>
                    <input type="text" class="form-control" name="topic" id="topic" placeholder="Enter Topic">  
                </div>
                <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Edition & Volume</h6></div>
                <div class="form-group">
                    <label>Edition</label>
                    <input type="text" class="form-control" name="edition" id="edition" placeholder="Enter Edition">  
                </div>
                <div class="form-group">
                    <label>Year</label>
                    <input type="text" class="form-control" name="year" id="year" placeholder="Enter Year">    
                </div>
                <div class="form-group">
                    <label>No of Pages</label>
                    <input type="text" class="form-control" name="pages" id="pages" placeholder="Enter No of pages">    
                </div>
                <div class="form-group">
                    <label>Volume</label>
                    <input type="text" class="form-control" name="vol" id="vol" placeholder="Enter Vol">  
                </div>
                <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Book Purchased from Where</h6></div>
                <div class="form-group">
                    <label>Source</label>
                    <input type="text" class="form-control" name="source" id="source" placeholder="Enter Source">    
                </div>
                <div class="form-group">
                    <label>Bill no.</label>
                    <input type="text" class="form-control" name="bill_no" id="bill_no" placeholder="Enter Bill Number">    
                </div>
                <div class="form-group">
                    <label>Cost</label>
                    <input type="text" class="form-control" name="cost" id="cost" placeholder="Enter Cost">    
                </div>
                <div class="form-group">
                    <label>Class</label>
                    <input type="text" class="form-control" name="class" id="class" placeholder="Enter Class"> 
                </div>
                <div class="form-group">
                    <label>Book No.</label>
                    <input type="text" class="form-control" name="book_number" id="book_number" placeholder="Enter Book Number">    
                </div>
                <div class="form-group">
                    <label>Withdrawal Number</label>
                    <input type="text" class="form-control" name="withdrawal_number" id="withdrawal_number" placeholder="Enter Withdrawal Number">    
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea class="form-control" name="remarks" id="remarks"></textarea>
                </div>
                <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Help me easily locate this book</h6></div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Enter Location">    
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Rack</label><span class="text text-danger">*</span>
                        <input type="text" class="form-control" name="rack" id="rack" placeholder="Enter Rack Number" required>    
                    </div>
                    <div class="form-group col-md-6">
                        <label>Shelf</label><span class="text text-danger">*</span>
                        <input type="text" class="form-control" name="shelf" id="shelf" placeholder="Enter Shelf Number" required>    
                    </div>
                </div>
                <div class="form-group">
                    <label>ISBN</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="isbn" id="isbn" placeholder="Enter ISBN" required>    
                </div>
                
                
                <button name="register" class="btn btn-info btn-user btn-block">Register</button>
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
            function updateBarcode() {
      let accession_number = $('#accession_number').val();
      $('#barcode').val(accession_number);
    }

    $('#accession_number').on('input', updateBarcode);

            $("#accession_number").on("keyup", function() {
                var accession_number = $(this).val();

                if (accession_number.length >= 3) { // Only check when the username is at least 3 characters long
                    $.ajax({
                        url: "ajax/check_accession_number.php",
                        type: "POST",
                        data: { accession_number: accession_number },
                        success: function(response) {
                            if (response == 'taken') {
                                $("#availability_check").text("Accession Number is not available.").css("color", "red");
                               
                            } else {
                                $("#availability_check").text("Accession Number is available.").css("color", "green");
                            }
                        }
                    });
                } else {
                    $("#availability_check").text(""); // Clear status if username is less than 3 characters
                }
            });
        });
               
    </script>

</body>

</html>