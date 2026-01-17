<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    $query_software_licensing=mysqli_query($conn,"SELECT * FROM `registrations_software` LIMIT 1");
    $row_software_licensing=mysqli_fetch_assoc($query_software_licensing);

    if($row_software_licensing['photo'] != ''){
        $photo=$row_software_licensing['photo'];
    }else{
        $photo="img_avatar.png";    
    }
    if($row_software_licensing['id_header_logo'] != ''){
        $id_header_logo=$row_software_licensing['id_header_logo'];
    }else{
        $id_header_logo="img_avatar.png";    
    }
    if($row_software_licensing['reg_user_name'] != ''){
        $reg_user_name=$row_software_licensing['reg_user_name'];
    }else{
        $reg_user_name="";  
    }
    if($row_software_licensing['authorized_signatory'] != ''){
        $authorized_signatory=$row_software_licensing['authorized_signatory'];
    }else{
        $authorized_signatory="img_avatar.png";    
    }
    if($row_software_licensing['client_name'] != ''){
        $client_name=$row_software_licensing['client_name'];
    }else{
        $client_name="";  
    }
    if(isset($_POST['register'])){
        $check=mysqli_query($conn,"SELECT * FROM `registrations_software` LIMIT 1");
        $check_count=mysqli_num_rows($check);
        $check_row=mysqli_fetch_assoc($check);
            $reg_user_name=mysqli_real_escape_string($conn,$_POST['reg_user_name']);
            $client_name=mysqli_real_escape_string($conn,$_POST['client_name']);
            if(isset($_FILES['photo']) && $_FILES['photo']['error'] === 0){
                $photo = $_FILES['photo']['name'];
                $photo_tmp = $_FILES['photo']['tmp_name'];
                $ext_photo = pathinfo($photo, PATHINFO_EXTENSION);
                $photo_allowed_types = ['jpg', 'jpeg', 'png'];
                if(in_array($ext_photo, $photo_allowed_types)){
                    $rename_photo = date('Ymdhis') . '_login_logo.' . $ext_photo;
                    $folder_photo = "images/" . $rename_photo;
                    move_uploaded_file($photo_tmp, $folder_photo);
                } else {
                    $rename_photo = $check_row['photo'];
                }
            } else {
                $rename_photo = $check_row['photo'];
            }
            
            if(isset($_FILES['id_header_logo']) && $_FILES['id_header_logo']['error'] === 0){
                $id_header_logo = $_FILES['id_header_logo']['name'];
                $id_header_logo_tmp = $_FILES['id_header_logo']['tmp_name'];
                $ext_id_header_logo = pathinfo($id_header_logo, PATHINFO_EXTENSION);
                $id_header_logo_allowed_types = ['jpg', 'jpeg', 'png'];
                if(in_array($ext_id_header_logo, $id_header_logo_allowed_types)){
                    $rename_id_header_logo = date('Ymdhis'). '_id_logo.' . $ext_id_header_logo;
                    $folder_id_header_logo = "images/" . $rename_id_header_logo;
                    move_uploaded_file($id_header_logo_tmp, $folder_id_header_logo);
                } else {
                    $rename_id_header_logo = $check_row['id_header_logo'];
                }
            } else {
                $rename_id_header_logo = $check_row['id_header_logo'];
            }
            if(isset($_FILES['authorized_signatory']) && $_FILES['authorized_signatory']['error'] === 0){
                $authorized_signatory = $_FILES['authorized_signatory']['name'];
                $authorized_signatory_tmp = $_FILES['authorized_signatory']['tmp_name'];
                $ext_authorized_signatory = pathinfo($authorized_signatory, PATHINFO_EXTENSION);
                $authorized_signatory_allowed_types = ['jpg', 'jpeg', 'png'];
                if(in_array($ext_authorized_signatory, $authorized_signatory_allowed_types)){
                    $rename_authorized_signatory = date('Ymdhis') . '_auth_sign.' . $ext_authorized_signatory;
                    $folder_authorized_signatory = "images/" . $rename_authorized_signatory;
                    move_uploaded_file($authorized_signatory_tmp, $folder_authorized_signatory);
                } else {
                    $rename_authorized_signatory = $check_row['authorized_signatory'];
                }
            } else {
                $rename_authorized_signatory = $check_row['authorized_signatory'];
            }
        if($check_count > 0){
            $sql="UPDATE `registrations_software` SET `reg_user_name`='$reg_user_name',`photo`='$rename_photo',`id_header_logo`='$rename_id_header_logo',`client_name`='$client_name',`authorized_signatory`='$rename_authorized_signatory' WHERE id='1'";
        }else{
            $sql="INSERT INTO `registrations_software`(`reg_user_name`, `photo`,`id_header_logo`,`client_name`, `authorized_signatory`) VALUES ('$reg_user_name','$rename_photo','$rename_id_header_logo','$client_name','$rename_authorized_signatory')";
        }
        $query=mysqli_query($conn,$sql);
        if($query){
            echo '<script>
        alert("Licensing Registered Successfully !");
        window.location.href = "software_licensing.php";
    </script>';
        }else{
            $msg = '<div class="alert alert-danger">Username Not Register!</div>';    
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
                                <h4 class="text-center mt-3">Software Licensing</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                <div class="form-group">
                                    <label>Photo<span>(Upload Only JPG,JPEG,PNG)</span><span>(File Size Max 3 MB)</span></label></br>
                                    <img src="images/<?php echo $photo; ?>" id="previewImage" style="width:150px;height:150px;" >
                                    <br><input type="file" id="myFile" name="photo"  accept="image/jpg, image/jpeg, image/png" onchange="validateFile_photo()">
                                </div>
                                <div class="form-group">
                                    <label>ID Header Logo<span>(Upload Only JPG,JPEG,PNG)</span><span>(File Size Max 3 MB)</span></label></br>
                                    <img src="images/<?php echo $id_header_logo; ?>" id="previewImage" style="width:150px;height:150px;" >
                                    <br><input type="file" id="myFile" name="id_header_logo"  accept="image/jpg, image/jpeg, image/png" onchange="validateFile_photo()">
                                </div>
                                <div class="form-group">
                                    <label>Authorized Signatory<span>(Upload Only JPG,JPEG,PNG)</span><span>(File Size Max 3 MB)</span></label></br>
                                    <img src="images/<?php echo $authorized_signatory; ?>" id="previewImage" style="width:150px;height:150px;" >
                                    <br><input type="file" id="myFile" name="authorized_signatory"  accept="image/jpg, image/jpeg, image/png" onchange="validateFile_photo()">
                                </div>
                                <div class="form-group">
                                    <label>Registered UserName<span class="text text-danger">*</span></label>
                                    <input type="text" class="form-control" name="reg_user_name" id="reg_user_name" placeholder="Enter Registered User Name" value="<?php echo $reg_user_name; ?>" required>    
                                </div>
                                <div class="form-group">
                                    <label>Client Name<span class="text text-danger">*</span></label>
                                    <input type="text" class="form-control" name="client_name" id="client_name" placeholder="Enter Registered User Name" value="<?php echo $client_name; ?>" required>    
                                </div>
                                    <button name="register" class="btn btn-info btn-user btn-block">Update Details</button>
                                </form>
                                <div class="table-responsive mt-3">
                                    <table id="example" class="table table-bordered display" style="width:100%">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th>Image</th>
                                                <th>Reg Username</th>
                                                <th>ID Header Logo</th>
                                                <th>Auth Sign</th>
                                                <th>Client Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $query=mysqli_query($conn,"SELECT * FROM `registrations_software`");
                                                while($row=mysqli_fetch_assoc($query)){
                                            ?>
                                                <tr>
                                                    <td><img src="<?php echo "images/".$row['photo'];?>"></td>
                                                    <td><?php echo $row['reg_user_name'];?></td>
                                                    <td><img src="<?php echo "images/".$row['id_header_logo'];?>"></td>
                                                    <td><img src="<?php echo "images/".$row['authorized_signatory'];?>"></td>
                                                    <td><?php echo $row['client_name'];?></td>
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
    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            function validateFile_photo() {
                const fileInput_photo = document.getElementById('myFile');
                const file_photo = fileInput_photo.files[0];
                const allowedExtensions_photo = [ 'jpeg', 'jpg', 'png'];

                if (!file_photo) {
                    alert('Please select a file.');
                    return false;
                }

                const fileExt_photo = file_photo.name.split('.').pop().toLowerCase();
                if (!allowedExtensions_photo.includes(fileExt_photo)) {
                    alert('Invalid file type! Only JPEG, JPG, and PNG are allowed.');
                    fileInput_photo.value = '';
                    return false;
                }

                if (file.size > 3000000) { // 5MB limit
                    alert('File is too large! Please select a file smaller than 5MB.');
                    return false;
                }

                return true;
                }
            });
    </script>
</body>

</html>