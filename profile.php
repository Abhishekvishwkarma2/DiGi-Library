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
						<h3 class="fw-bold mb-3">Profile</h3>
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
								<a href="#">Profile</a>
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
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                    <?php
                                        $id=$_SESSION['id'];
                                        $sql="SELECT * FROM `admin` WHERE `id`='$id'";
                                        $query=mysqli_query($conn,$sql);
                                        $row=mysqli_fetch_assoc($query);
                                    ?>
                                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                                    <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Personal Information</h6></div>
                                        <div class="form-group">
                                            <label>Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" value="<?php echo $row['name']; ?>" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Username</label><span class="text-danger">*</span></span><span id="availability_check"></span>
                                            <input type="text" class="form-control" name="username" id="username" placeholder="Enter Username" value="<?php echo $row['username']; ?>" readonly>    
                                        </div>
                                    </div>        
                                </form>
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

</body>
</html>