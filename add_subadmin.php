<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    if(isset($_POST['add'])){
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $username=mysqli_real_escape_string($conn,$_POST['username']);
        $password=mysqli_real_escape_string($conn,$_POST['password']);
        $role="subadmin";
        $status="Active";
        $sql="INSERT INTO `admin`(`name`, `username`, `password`, `role`, `status`) VALUES ('$name','$username','$password','$role','$status')";
        $query=mysqli_query($conn,$sql);
        if($query){
            $msg='<div class="alert alert-success">Subadmin Added Successfully!</div>';
        }else{
            $msg='<div class="alert alert-danger">Subadmin Not Added!</div>';    
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>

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
						<h3 class="fw-bold mb-3">Add Subadmin</h3>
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
								<a href="#">Add Subadmin</a>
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
                                    <div id="msg"><?php echo $msg; ?>
                                        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                                            <div class="row mb-3">
                                                <div class="col-md-12 ms-md-auto py-2 py-md-0">
                                                    <button TYPE="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#add_group_fine"><i class="fas fa-plus"></i> Add Subadmin</button>
                                                    <!-- <a href="import.php" name="imaport" class="btn btn-primary mt-1 float-right"><i class="fas fa-file-import"></i> Import as Excel </a> -->
                                                    <!-- <a href="resources/export.xlsx" name="imaport" class="btn btn-primary mt-1 float-right" download><i class="fas fa-file-import"></i> Export as Excel </a> -->
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered display nowrap" id="salaryTable" class="display">
                                                    <thead>
                                                        <tr class="bg-dark text-white">
                                                            <th>ID</th>
                                                            <th>Name</th>
                                                            <th>Username</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $query=mysqli_query($conn,"SELECT * FROM `admin` WHERE `role`='subadmin' ORDER BY `id` DESC");
                                                            while($row=mysqli_fetch_assoc($query)){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $row['id']; ?></td>
                                                            <td><?php echo $row['name']; ?></td>
                                                            <td><?php echo $row['username']; ?></td>
                                                            <td>
                                                                <a href="update_subadmin.php?id=<?php echo $row['id']; ?>" type="button" id="update" class="btn btn-xs btn-warning"><i class="fas fa-edit"></i></a>
                                                                <a href="" type="button" id="delete" class="btn btn-xs btn-danger" data-id="<?php echo $row['id']; ?>"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                            }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </form>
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
            <h4 class="modal-title">Add Subadmin</h4>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="row">
                    <div class="form-group col-xs-6 col-sm-6 col-md-6">
                        <label>Name<span class="text text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" required>    
                    </div>
                    <div class="form-group col-xs-6 col-sm-6 col-md-6">
                        <label>Username<span class="text text-danger">*</span></br><span id="availability_check"></span></label>
                        <input type="text" class="form-control" name="username" id="username" placeholder="Enter Username" required>    
                    </div>
                    <div class="form-group col-xs-6 col-sm-6 col-md-6">
                                            <label>Password<span class="text text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter Password" required />
                                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', 'eye1')">
                                                    <i id="eye1" class="fas fa-eye-slash"></i>
                                                </button>
                                            </div>    
                                        </div>
                                        <div class="form-group col-xs-6 col-sm-6 col-md-6">
                                            <label>Confirm Password<span class="text text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm Password" required />
                                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password', 'eye2')">
                                                    <i id="eye2" class="fas fa-eye-slash"></i>
                                                </button>
                                            </div>
                                        </div>
                </div>
                
                <button name="add" class="btn btn-info btn-user btn-block">Add Subadmin</button>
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
        function confirmChange() {
    return confirm("Are you sure you want to change the password?");
}
         function togglePassword(inputId, eyeId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(eyeId);

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        }
    }
             $(document).ready(function() {
            $(document).on('click','#delete', function(){
                var id = $(this).data('id');
                var dataTable =  $('#example').DataTable();
                if(confirm("Are you sure want to delete this Subadmin?"))
                {
                    $.ajax({
                        url:"ajax/delete_subadmin.php",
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
            
            $("#username").on("keyup", function() {
                var username = $(this).val();

                if (username.length >= 3) { // Only check when the username is at least 3 characters long
                    $.ajax({
                        url: "ajax/check_username.php",
                        type: "POST",
                        data: { username: username },
                        success: function(response) {
                            if (response == 'taken') {
                                $("#availability_check").text("Username is not available.").css("color", "red");
                               
                            } else {
                                $("#availability_check").text("Username is available.").css("color", "green");
                            }
                        }
                    });
                } else {
                    $("#availability_check").text(""); // Clear status if username is less than 3 characters
                }
            });
            $('#confirm_password').keyup(function(){
            var password = $('#password').val();
            var confirm_password = $('#confirm_password').val();
            if(password == confirm_password){;
                $('#confirm_password').css('border-color', 'green');
            }else{
                $('#confirm_password').css('border-color', 'red');
            }
        });
        });
    </script>
</body>
</html>