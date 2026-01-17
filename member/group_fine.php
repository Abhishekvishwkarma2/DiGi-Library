<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    if(isset($_POST['add'])){
        echo "<script>  
        if(confirm('Do you want to proceed ?')){
    </script>";
        $group_name=mysqli_real_escape_string($conn,$_POST['group_name']);
        $fine_per_day=mysqli_real_escape_string($conn,$_POST['fine_per_day']);
        $allowed_books=mysqli_real_escape_string($conn,$_POST['allowed_books']);
        $days_allowed=mysqli_real_escape_string($conn,$_POST['days_allowed']);
        $sql="INSERT INTO `group_fine_master`(`group_name`, `fine_per_day`, `allowed_books`, `days_allowed`) VALUES ('$group_name','$fine_per_day','$allowed_books','$days_allowed')";
        $query=mysqli_query($conn,$sql);
        if($query){
            $msg='<div class="alert alert-success">Group/Fine Added Successfully!</div>';
        }else{
            $msg='<div class="alert alert-danger">Group/Fine Not Added!</div>';    
        }
        echo "<script>  
    }
    </script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <style>
        #example_filter{
            float: right;
            margin-top: -82px;
        }
    </style>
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
                                <h4 class="text-center mt-3">Group / Fine Master</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <div class="" style="float:right;">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#add_group_fine"><i class="fas fa-plus"></i> Group/Fine</button>
                                </div>

                                <div class="table-responsive">
                                    <table id="example" class="table table-bordered display" style="width:100%">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th>Group Name</th>
                                                <th>Fine Per Day</th>
                                                <th>No. of Books Allowed</th>
                                                <th>No. of Days Allowed</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $query=mysqli_query($conn,"SELECT * FROM `group_fine_master` WHERE 1");
                                                while($row=mysqli_fetch_assoc($query)){
                                            ?>
                                            <tr>
                                                <td><?php echo $row['group_name']; ?></td>
                                                <td><?php echo $row['fine_per_day']; ?></td>
                                                <td><?php echo $row['allowed_books']; ?></td>
                                                <td><?php echo $row['days_allowed']; ?></td>
                                                <td><a href="" type="button" id="delete" class="btn btn-xs btn-danger" data-id="<?php echo $row['id']; ?>"><i class="fa fa-trash" aria-hidden="true"></i></a></td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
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
      <!-- Import Books Modal -->
    <div class="modal" id="add_group_fine">
    <div class="modal-dialog">
        <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h4 class="modal-title">Add Group/Fine</h4>
            <!-- <button type="button" class="btn-close" data-dismiss="modal">X</button> -->
        </div>

        <!-- Modal body -->
        <div class="modal-body">
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="row">
                    <div class="form-group col-xs-6 col-sm-6 col-md-6">
                        <label>Group Name<span class="text text-danger">*</span></label>
                        <input type="text" class="form-control" name="group_name" id="group_name" placeholder="Enter Group Name" required>    
                    </div>
                    <div class="form-group col-xs-6 col-sm-6 col-md-6">
                        <label>Fine Per Day<span class="text text-danger">*</span></label>
                        <input type="text" class="form-control" name="fine_per_day" id="fine_per_day" placeholder="Enter Fine Per Day" required>    
                    </div>
                    <div class="form-group col-xs-6 col-sm-6 col-md-6">
                        <label>No of Books Allowed<span class="text text-danger">*</span></label>
                        <input type="text" class="form-control" name="allowed_books" id="allowed_books" placeholder="No of Books Allowed" required>    
                    </div>
                    <div class="form-group col-xs-6 col-sm-6 col-md-6">
                        <label>No of Days Allowed<span class="text text-danger">*</span></label>
                        <input type="text" class="form-control" name="days_allowed" id="days_allowed" placeholder="No of Days Allowed" required>    
                    </div>
                </div>
                
                <button name="add" class="btn btn-info btn-user btn-block">Add Group/Fine</button>
            </form>
        </div>

        <!-- Modal footer -->
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>

        </div>
    </div>
    </div>
    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
             $(document).ready(function() {
            $(document).on('click','#delete', function(){
                var id = $(this).data('id');
                var dataTable =  $('#example').DataTable();
                if(confirm("Are you sure want to delete this Book?"))
                {
                    $.ajax({
                        url:"ajax/delete_group_fine.php",
                        method:"POST",
                        data:{id:id},
                        dataType: 'json', // ensures auto parsing
                        success:function(data)
                        {
                            //console.log(data);
                            alert(data.status);
                            dataTable.ajax.reload();
                        }
                    });
                }
                else{
                    return false;
                }
            });
           
        });
    </script>
</body>

</html>