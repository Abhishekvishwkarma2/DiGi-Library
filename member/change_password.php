<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    if(isset($_POST['update'])){
        echo "<script>  
                if(confirm('Do you want to proceed to Change Password? ')){
            </script>";
        $role=mysqli_real_escape_string($conn,$_POST['role']);
        $user=mysqli_real_escape_string($conn,$_POST['user']);
        $password=mysqli_real_escape_string($conn,$_POST['password']);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $confirm_password=mysqli_real_escape_string($conn,$_POST['confirm_password']);
        $query=mysqli_query($conn,"UPDATE `member` SET `password`='$hashed_password' WHERE `id`='$user'");
        if($query){
            $msg='<div class="alert alert-success">Password Changed Successfully!</div>';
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
                                <h4 class="text-center mt-3">Change Password</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" autocomplete="off" onsubmit="return confirmChange();">
                                
                                <div class="form-group">
                                    <label>Role Type</label>
                                    <select name="role" id="role" class="form-control">
                                        <option label="Choose Group Name"></option>
                                        <?php
                                            $query_role=mysqli_query($conn,"SELECT `group_name` FROM `group_fine_master` WHERE 1");
                                            while($row_role=mysqli_fetch_assoc($query_role)){
                                        ?>
                                        <option value="<?php echo $row_role['group_name'];?>"><?php echo $row_role['group_name'];?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>User</label>
                                    <select name="user" id="user" class="form-control">

                                    </select>
                                </div>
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