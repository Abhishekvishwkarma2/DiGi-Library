<?php 
    include_once('include/config.php');
    session_start();
    $id=$_SESSION['id'];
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
                <div class="card shadow mb-4 mt-2" style="width:100% !important">
                            <div class="card-header py-3">
                                <h4 class="text-center mt-3">Profile</h4>
                            </div>
                            <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 m-auto d-block">
                    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                        <div><?php echo $msg;?></div>
                        <?php 
                            $query=mysqli_Query($conn,"SELECT * FROM `member` WHERE `id`='$id'");
                            $row=mysqli_fetch_assoc($query);
                        ?>
                                        <div class="form-group">
                                            <label>Group</label>
                                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter Your Name" value="<?php echo $row['group_name'];?>" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter Your Name" value="<?php echo $row['name'];?>">    
                                        </div>
                                        <div class="form-group">
                                            <label>Username</label>
                                            <input type="text" class="form-control" name="username" id="username" placeholder="Enter Username" value="<?php echo $row['username'];?>" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Address</label>
                                            <textarea class="form-control" name="address" id="address"><?php echo $row['address'];?></textarea>   
                                        </div>
                                        <div class="form-group">
                                            <label>Course</label>
                                            <input type="text" class="form-control" name="course" id="course" placeholder="Enter Course" value="<?php echo $row['course'];?>">    
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label>Contact Number</label>
                                                <input type="text" class="form-control" name="contact1" id="contact1" placeholder="Enter Course" value="<?php echo $row['contact1'];?>">      
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Alternate Contact Number</label>
                                                <input type="text" class="form-control" name="contact2" id="contact2" placeholder="Enter Course" value="<?php echo $row['contact2'];?>">    
                                            </div>
                                        </div>
                                        <button class="btn btn-info btn-user btn-block" name="update">Update</button>
                                    </form>
</div>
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

</body>

</html>