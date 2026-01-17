<?php
    include_once('include/config.php');
    require 'vendor/autoload.php'; // Load Composer packages
    session_start();
    include_once('login_check.php');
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
        $topic=mysqli_real_escape_string($conn,$_POST['topic']);
        $isbn=mysqli_real_escape_string($conn,$_POST['isbn']);
        $barcode=mysqli_real_escape_string($conn,$_POST['barcode']);
        $sql="INSERT INTO `books`(`accession_number`, `title`, `author`, `subject`, `publisher`, `edition`, `year`, `pages`, `vol`, `source`, `bill_no`, `cost`, `class`, `book_number`, `withdrawal_number`, `remarks`, `location`, `topic`, `isbn`, `barcode`) VALUES ('$accession_number','$title','$author','$subject','$publisher','$edition','$year','$pages','$vol','$source','$bill_no','$cost','$class','$book_number','$withdrawal_number','$remarks','$location','$topic','$isbn','$barcode')";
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
                                <h4 class="text-center mt-3">View Member</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                    <?php
                                $id=$_REQUEST['id'];
                                    $sql="SELECT * FROM `member` WHERE `id`='$id'";
                                     $query=mysqli_query($conn,$sql);
                                        $row=mysqli_fetch_assoc($query);
                                            $photo=$row['photo'];
                                    ?>
             <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Personal Information</h6></div>
                <div class="form-group">
                    <label>Card Number</label>
                    <input type="text" class="form-control" name="card_no" id="card_no" placeholder="Enter Card Number" value="<?php echo $row['card_no']; ?>" readonly>    
                </div>
                <div class="form-group">
                    <!-- <label>Photo<span class="text text-danger">*</span><span>(Upload Only JPG,JPEG,PNG)</span></label></br> -->
                    <img src="images/<?php echo $photo; ?>" id="previewImage" style="width:150px;height:150px;" >
                  
                </div>
                <div class="form-group">
                    <label>Session</label>
                    <input type="text" class="form-control" name="session" id="session" placeholder="Enter Session" value="<?php echo $row['session']; ?>" readonly>    
                </div>
                <div class="form-group">
                    <label>Group<span class="text text-danger">*</span></label>
                    <select class="form-control" name="group_name" id="group_name" readonly>
                    <option value="<?php echo $row['group_name']; ?>" selected><?php echo $row['group_name']; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Member ID <span class="text text-danger">*</span><span id="availability_check_member_id"></span></label>
                    <input type="text" class="form-control" name="member_id" id="member_id" placeholder="Enter Member ID" value="<?php echo $row['member_id']; ?>" readonly>    
                </div>
                <div class="form-group">
                    <label>Name</label><span class="text-danger">*</span>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" value="<?php echo $row['name']; ?>" readonly>    
                </div>
                <div class="form-group">
                    <label>Username</label><span class="text-danger">*</span></span><span id="availability_check"></span>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Enter Username" value="<?php echo $row['username']; ?>" readonly>    
                </div>
               
                <div class="form-group">
                    <label>Address</label>
                    <textarea  class="form-control" name="address" id="address" placeholder="Enter Address" readonly><?php echo $row['address']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course</label>
                    <input type="text" class="form-control" name="course" id="course" placeholder="Enter Course" value="<?php echo $row['course']; ?>" readonly>  
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Contact Number</label><span class="text-danger">*</span>
                        <input type="text" class="form-control" name="contact1" id="contact_number" placeholder="Enter Contact Number" value="<?php echo $row['contact1']; ?>" readonly>  
                        <span id="mobile_validate"></span>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Alternate Contact Number</label>
                        <input type="text" class="form-control" name="contact2" id="contact_number" placeholder="Enter Alternate Contact Number" value="<?php echo $row['contact2']; ?>" readonly>
                        <span id="mobile_validate"></span>  
                    </div>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea  class="form-control" name="remarks" id="remarks" placeholder="Enter Remarks" readonly><?php echo $row['remarks']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Valid Upto</label>
                    <input type="date" class="form-control" name="vaid_upto" id="valid_upto" placeholder="Enter Valid Upto" value="<?php echo $row['valid_upto']; ?>" readonly>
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