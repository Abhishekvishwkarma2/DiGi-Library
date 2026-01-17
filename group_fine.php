<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    if(isset($_POST['add'])){
        $group_name=mysqli_real_escape_string($conn,$_POST['group_name']);
        $fine_per_day=mysqli_real_escape_string($conn,$_POST['fine_per_day']);
        $allowed_books=mysqli_real_escape_string($conn,$_POST['allowed_books']);
        $days_allowed=mysqli_real_escape_string($conn,$_POST['days_allowed']);
        $check_query=mysqli_query($conn,"SELECT * FROM `group_fine_master` WHERE `group_name`='$group_name'");
        if(mysqli_num_rows($check_query) > 0){
            $sql="UPDATE `group_fine_master` SET `group_name`='$group_name',`fine_per_day`='$fine_per_day',
            `allowed_books`='$allowed_books',`days_allowed`='$days_allowed' WHERE `group_name`='$group_name'";
        }else{
            $sql="INSERT INTO `group_fine_master`(`group_name`, `fine_per_day`, `allowed_books`, `days_allowed`) VALUES ('$group_name','$fine_per_day','$allowed_books','$days_allowed')";
        }
        $query=mysqli_query($conn,$sql);
        if($query){
            $msg='<div class="alert alert-success">Group/Fine Added Successfully!</div>';
        }else{
            $msg='<div class="alert alert-danger">Group/Fine Not Added!</div>';    
        }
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
						<h3 class="fw-bold mb-3">Group/Fine Master</h3>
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
								<a href="#">Group/Fine Master</a>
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
                                <div class="" style="float:right;">
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_group_fine"><i class="fas fa-plus"></i> Group/Fine</button>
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
			</div>
			
			<?php include_once('include/footer.php'); ?>
		</div>
		
		<!-- Custom template | don't include it in your project! -->
		<?php include_once('include/custom_template.php'); ?>
		<!-- End Custom template -->

	</div>



	 <!-- Import Books Modal -->
    <div class="modal" id="add_group_fine">
    <div class="modal-dialog">
        <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h4 class="modal-title">Add Group/Fine</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
          
        </div>

        </div>
    </div>
    </div>



	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
 <script>
             $(document).ready(function() {
            $(document).on('click','#delete', function(){
                var id = $(this).data('id');
                var dataTable =  $('#example').DataTable();
                if(confirm("Are you sure want to delete this Group?"))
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