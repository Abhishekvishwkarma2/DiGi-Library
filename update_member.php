<?php
    include_once('include/config.php');
    require 'vendor/autoload.php'; // Load Composer packages
    session_start();
    include_once('login_check.php');
    $msg="";
    if(isset($_POST['update'])){
        echo "<script>  
        if(confirm('Do you want to proceed ?')){
    </script>";
        $id=$_POST['id'];
        $member_id=mysqli_real_escape_string($conn,$_POST['member_id']);
        $group_name=mysqli_real_escape_string($conn,$_POST['group_name']);
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $username=mysqli_real_escape_string($conn,$_POST['username']);
        
        if($_POST['password'] == ""){
            $hashed_password = $_POST['password_check'];
        }else{
            $password=mysqli_real_escape_string($conn,$_POST['password']);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $address=mysqli_real_escape_string($conn,$_POST['address']);
        $course=mysqli_real_escape_string($conn,$_POST['course']);
        $contact1=mysqli_real_escape_string($conn,$_POST['contact1']);
        $contact2=mysqli_real_escape_string($conn,$_POST['contact2']);
        $remarks=mysqli_real_escape_string($conn,$_POST['remarks']);
        $valid_upto=mysqli_real_escape_string($conn,$_POST['valid_upto']);
        $session=mysqli_real_escape_string($conn,$_POST['session']);
        if($photo = $_FILES['photo']['name'] != ''){
            $photo = $_FILES['photo']['name'];
            $photo_tmp = $_FILES['photo']['tmp_name'];
            $photo_size = $_FILES['photo']['size'];
            $ext_photo =pathinfo($photo,PATHINFO_EXTENSION);
            $photo_allowed_types = ['jpg', 'jpeg', 'png'];
            $rename_photo=date('ymdhis').'.'.$ext_photo;
            $folder_photo="images/".$rename_photo;
            $move_photo=move_uploaded_file($photo_tmp,$folder_photo);
        }else{
            $rename_photo=$_POST['photo_name'];
        }

        $sql="UPDATE `member` SET `group_name`='$group_name',`name`='$name',`username`='$username',`password`='$hashed_password',`address`='$address',`course`='$course',`contact1`='$contact1',`contact2`='$contact2',`remarks`='$remarks',`valid_upto`='$valid_upto',`photo`='$rename_photo',`session`='$session' WHERE `id`='$id'";
        $query=mysqli_query($conn,$sql);
        if($query){
            $msg = '<div class="alert alert-success">Member Updated Successfully!</div>';
        }else{
            $msg = '<div class="alert alert-danger">Member Not Updated</div>';    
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
						<h3 class="fw-bold mb-3">Update Member</h3>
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
								<a href="#">Member</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Update Member</a>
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
                                    $id=$_REQUEST['id'];
                                    $sql="SELECT * FROM `member` WHERE `id`='$id'";
                                     $query=mysqli_query($conn,$sql);
                                        $row=mysqli_fetch_assoc($query);
                                        if($row['photo'] != ''){
                                            $photo=$row['photo'];
                                        }else{
                                            $photo="avatar.png";
                                        }

                                    ?>
             <input type="hidden" name="id" value="<?php echo $id; ?>">
             <input type="hidden" name="password_check" class="form-control" value="<?php echo $row['password']; ?>">
                <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Personal Information</h6></div>
                <div class="form-group">
                    <label>Card Number</label>
                    <input type="text" class="form-control" name="card_no" id="card_no" placeholder="Enter Card Number" value="<?php echo $row['card_no']; ?>" readonly>    
                </div>
                <div class="form-group">
                    <!-- <label>Photo<span class="text text-danger">*</span><span>(Upload Only JPG,JPEG,PNG)</span></label></br> -->
                    <img src="images/<?php echo $photo; ?>" id="previewImage" style="width:150px;height:150px;" >
                    <br><input type="file" id="myFile" name="photo"  accept="image/jpg, image/jpeg, image/png" onchange="validateFile_photo()">
                </div>
                <div class="form-group">
                    <label>Session</label>
                    <input type="text" class="form-control" name="session" id="session" placeholder="Enter Session" value="<?php echo $row['session']; ?>">    
                </div>
                <div class="form-group">
                    <label>Group<span class="text text-danger">*</span></label>
                    <select class="form-control" name="group_name" id="group_name" required>
                    <option value="<?php echo $row['group_name']; ?>" selected><?php echo $row['group_name']; ?></option>
                        <?php
                            $query_group=mysqli_query($conn,"SELECT `group_name` FROM `group_fine_master` WHERE 1");
                            while($row_group=mysqli_fetch_assoc($query_group)){
                                echo $group_name=$row_group['group_name'];
                        ?>
                            <option value="<?php echo $group_name; ?>"><?php echo $group_name; ?></option>
                        <?php
                            }
                        ?>
                       
                    </select>
                </div>
                <div class="form-group">
                    <label>Member ID <span class="text text-danger">*</span><span id="availability_check_member_id"></span></label>
                    <input type="text" class="form-control" name="member_id" id="member_id" placeholder="Enter Member ID" value="<?php echo $row['member_id']; ?>" readonly>    
                </div>
                <div class="form-group">
                    <label>Name</label><span class="text-danger">*</span>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" value="<?php echo $row['name']; ?>" required>    
                </div>
                <div class="form-group">
                    <label>Email</label><span class="text-danger">*</span>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email" value="<?php echo $row['email']; ?>" readonly>    
                </div>
                <div class="form-group">
                    <label>Username</label><span class="text-danger">*</span></span><span id="availability_check"></span>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Enter Username" value="<?php echo $row['username']; ?>" readonly>    
                </div>
                <div class="form-group">
                    <label>Change Password</label></span>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Type Password to Change Password">    
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea  class="form-control" name="address" id="address" placeholder="Enter Address"><?php echo $row['address']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course</label>
                    <input type="text" class="form-control" name="course" id="course" placeholder="Enter Course" value="<?php echo $row['course']; ?>">  
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Contact Number</label><span class="text-danger">*</span>
                        <input type="text" class="form-control" name="contact1" id="contact_number" placeholder="Enter Contact Number" value="<?php echo $row['contact1']; ?>" required>  
                        <span id="mobile_validate"></span>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Alternate Contact Number</label>
                        <input type="text" class="form-control" name="contact2" id="contact_number" placeholder="Enter Alternate Contact Number" value="<?php echo $row['contact2']; ?>">
                        <span id="mobile_validate"></span>  
                    </div>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea  class="form-control" name="remarks" id="remarks" placeholder="Enter Remarks"><?php echo $row['remarks']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Valid Upto</label>
                    <input type="date" class="form-control" name="valid_upto" id="valid_upto" placeholder="Enter Valid Upto" value="<?php echo $row['valid_upto']; ?>" required>
                </div>
                <!-- <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Password Update</h6></div>
                <div class="form-group">
                    <label>Password</label><span class="text-danger">*</span>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter Password" required>  
                </div> -->
                <!-- <div class="form-group">
                    <label>Confirm Password</label><span class="text-danger">*</span>
                    <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>  
                </div>
                <input type="text" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>  -->
                <button name="update" class="btn btn-info btn-user btn-block">Update</button>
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
        //});

        });
               
    </script>

</body>
</html>