<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    if(isset($_POST['update'])){
        echo "<script>  
        if(confirm('Do you want to Change Password ?')){
    </script>";
        $user=$_POST['user_id'];
        $password=mysqli_real_escape_string($conn,$_POST['password']);
        $confirm_password=mysqli_real_escape_string($conn,$_POST['confirm_password']);
        $query=mysqli_query($conn,"UPDATE `admin` SET `password`='$password' WHERE `id`='$user'");
        if($query){
            echo '<script>alert("Password Changed Successfully!");
            window.location.href = "add_subadmin.php";
   </script>';
        }else{
            $msg='<div alert alert-danger>Password Not Changed!</div>';    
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
						<h3 class="fw-bold mb-3">Update Subadmin</h3>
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
								<a href="#">Subadmin</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Update Subadmin</a>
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
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" autocomplete="off">
                                <input type="hidden" id="user_id" name="user_id" class="form-control" value="<?php echo $_REQUEST['id']; ?>"/>
                                <div class="form-group">
                                            <label>Password<span class="text text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter Password" required />
                                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', 'eye1')">
                                                    <i id="eye1" class="fas fa-eye-slash"></i>
                                                </button>
                                            </div>    
                                        </div>
                                        <div class="form-group">
                                            <label>Confirm Password<span class="text text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm Password" required />
                                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password', 'eye2')">
                                                    <i id="eye2" class="fas fa-eye-slash"></i>
                                                </button>
                                            </div>
                                        </div>
                                <button name="update" class="btn btn-primary btn-user btn-block">Change Password</button>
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

	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
	 <script>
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
    $(document).ready(function(){
        $('#role').on('change', function(){
            var role = $(this).val();
            if(role){
                $.ajax({
                    type: 'POST',
                    url: 'ajax/get_user.php',
                    data: {role: role},
                    success: function(html){
                        $('#user').html(html);
                    }
                });
            } else {
                $('#user').html('<option label="Select User"></option>');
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