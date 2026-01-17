<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'vendor/autoload.php';
    $msg="";
    $query_card_no=mysqli_query($conn,"SELECT `id` FROM `member` WHERE 1 ORDER BY `id` DESC LIMIT 1");
        $row_card_no=mysqli_fetch_assoc($query_card_no);
        $new_id=$row_card_no['id']+1;
        $formattedValue = str_pad($new_id, 3, "0", STR_PAD_LEFT);
        $current_year = date('Y');
        $card_no= $current_year.$formattedValue;
    if(isset($_POST['register'])){
        echo "<script>  if(confirm('Do you want to proceed ?')){  </script>";
        $group_name=mysqli_real_escape_string($conn,$_POST['group_name']);
        $member_id=mysqli_real_escape_string($conn,$_POST['member_id']);
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $email=mysqli_real_escape_string($conn,$_POST['email']);
        $username=mysqli_real_escape_string($conn,$_POST['username']);
        $password=mysqli_real_escape_string($conn,$_POST['password']);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $address=mysqli_real_escape_string($conn,$_POST['address']);
        $course=mysqli_real_escape_string($conn,$_POST['course']);
        $contact1=mysqli_real_escape_string($conn,$_POST['contact1']);
        $contact2=mysqli_real_escape_string($conn,$_POST['contact2']);
        $remarks=mysqli_real_escape_string($conn,$_POST['remarks']);
        $valid_upto=$_POST['valid_upto'];
        $card_no=mysqli_real_escape_string($conn,$_POST['card_no']);
        $session=mysqli_real_escape_string($conn,$_POST['session']);
        
        $photo = $_FILES['photo']['name'];
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $photo_size = $_FILES['photo']['size'];
        $ext_photo =pathinfo($photo,PATHINFO_EXTENSION);
        $photo_allowed_types = ['jpg', 'jpeg', 'png'];
        $rename_photo=date('Ymdhis').'.'.$ext_photo;
        $folder_photo="images/".$rename_photo;
        $move_photo=move_uploaded_file($photo_tmp,$folder_photo);
        $sql="INSERT INTO `member`(`member_id`,`group_name`, `name`, `email`, `username`, `password`, `address`, `course`, `contact1`, `contact2`, `remarks`,`valid_upto`,`photo`,`card_no`,`session`) VALUES ('$member_id','$group_name','$name','$email','$username','$hashed_password','$address','$course','$contact1','$contact2','$remarks','$valid_upto','$rename_photo','$card_no','$session')";
        $query=mysqli_query($conn,$sql);
        if($query){
            $query_mail=mysqli_query($conn,"SELECT * FROM `email_config` WHERE `id`='1'");
            $row_mail=mysqli_fetch_assoc($query_mail);
            $email_body = '
            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;border:1px solid #ddd;font-family:Arial,Helvetica,sans-serif;color:black;background: #f9fffa;">
                   <tbody>
                           <tr>
                               <td style="padding:10px 15px;font-family:Arial,Helvetica,sans-serif">
                                   <p style="color:black;font-size:14px">Dear '.$name.',</p>
                                   <p style="color:black;font-size:14px">Your account has been successfully created.</p>
                                   <p style="color:black;font-size:14px">Here are your account details:</p>
                                   <p style="color:black;font-size:14px">Username: <b>'.$username.'</b></p>
                                   <p style="color:black;font-size:14px">Registered Email: <b>'.$email.'</b></p>
                                   <p style="color:black;font-size:14px">Password: <b>'.$password.'</b></p>
                                   <p style="color:black;font-size:14px">Member Added Successfully!</p>
                                   <p style="color:black;font-size:14px"><a href="https://online-library.in/digi_library/member/index.php">Login to Your Account</a></p>
                                   <p style="color:black;font-size:10px">Note:  Please don’t reply this email. This is system generated email. </p>
                               </td>
                           </tr>
                                       </tbody>
                                   </table>
                               </td>
                           </tr>
                       </tbody>
                   </table>
               ';
        //Mail
        $mail = new PHPMailer(true);   
        try {
            //Server settings
           $mail->SMTPDebug = false;                      //Enable verbose debug output
            $mail->isSMTP();
            $mail->SMTPAuth   = true;  
            $mail->SMTPSecure = "ssl";                                         //Send using SMTP
            $mail->Host       = $row_mail['host'];         //Set the SMTP server to
            $mail->Username   = $row_mail['username'];                     //SMTP username
            $mail->Password   = $row_mail['password'];                                  //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
        
            //Recipients
            $mail->setFrom($row_mail['username'], "SSLNT Library");
            $mail->addAddress($email, $name);     //Add a recipient
            // $mail->addAddress('ellen@example.com');               //Name is optional
            $mail->addReplyTo($row_mail['username'], 'SSLNT Library');
            // $mail->addCC('cc@example.com');
            // $mail->addBCC('bcc@example.com');
        
            //Attachments
            // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
            // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
        
            //Content
            $content = '';
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Member Added  Successfully! ';
            $mail->Body    = $email_body;
            // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
        
            if($mail->send()){
                echo '<p style="color: white;">Mail Sent</p>';
            }
            else{
                echo '<p style="color: white;">Mail Not Sent</p>';
            }
        } catch (Exception $e) {
            echo '<p style="color: white;">Mail Not Sent</p>';
           // echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }

        
            echo  "<script>window.location.href = 'member.php';alert('Member Added Successfully!');</script>";
        }else{
            $msg = '<div class="alert alert-danger">Member Not Added</div>';    
        }
        echo "<script>  } </script>";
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
                                <h4 class="text-center mt-3">Add Member</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <!-- <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                </div> -->
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="bg-primary mb-4" style="padding:20px;"><h6 class="text-white">Personal Information</h6></div>
                <div class="form-group">
                    <label>Card Number</label>
                    <input type="text" class="form-control" name="card_no" id="card_no" placeholder="Enter Card Number" value="<?php echo $card_no;?>" readonly>    
                </div>
                <div class="form-group">
                    <label>Photo<span>(Upload Only JPG,JPEG,PNG)</span><span>(File Size Max 200 KB)</span></label></br>
                    <!-- <img src="images/img_avatar.png" id="previewImage" style="width:150px;height:150px;" > -->
                    <br><input type="file" id="myFile" name="photo"  accept="image/jpg, image/jpeg, image/png" onchange="validateFile_photo()">
                </div>
                <div class="form-group">
                    <label>Session</label>
                    <input type="text" class="form-control" name="session" id="session" placeholder="Enter Session">    
                </div>
                <div class="form-group">
                    <label>Group<span class="text text-danger">*</span></label>
                    <select class="form-control" name="group_name" id="group_name" required>
                        <option label="Choose Group"></option>
                        <?php
                            $query=mysqli_query($conn,"SELECT `group_name` FROM `group_fine_master` WHERE 1");
                            while($row=mysqli_fetch_assoc($query)){
                        ?>
                        <option value="<?php echo $row['group_name']?>"><?php echo $row['group_name']?></option>
                        <?php
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Member ID <span class="text text-danger">*</span><span id="availability_check_member_id"></span></label>
                    <input type="text" class="form-control" name="member_id" id="member_id" placeholder="Enter Member ID" required>    
                </div>
                <div class="form-group">
                    <label>Name</label><span class="text-danger">*</span>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" required>    
                </div>
                <div class="form-group">
                    <label>Email</label><span class="text-danger">*</span></span><span id="availability_email_check"></span>
                    <input type="text" class="form-control" name="email" id="email" placeholder="Enter Email" required>    
                </div>
                <div class="form-group">
                    <label>Username</label><span class="text-danger">*</span></span><span id="availability_check"></span>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Enter Username" required>    
                </div>
                <div class="form-group">
                    <label>Password</label><span class="text-danger">*</span>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter Password" required>  
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea  class="form-control" name="address" id="address" placeholder="Enter Address"></textarea>
                </div>
                <div class="form-group">
                    <label>Department/Course</label>
                    <input type="text" class="form-control" name="course" id="course" placeholder="Enter Department/Course">  
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Contact Number</label><span class="text-danger">*</span>
                        <input type="text" class="form-control" name="contact1" id="contact_number" placeholder="Enter Contact Number" required>  
                        <span id="mobile_validate"></span>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Alternate Contact Number</label>
                        <input type="text" class="form-control" name="contact2" id="contact_number" placeholder="Enter Alternate Contact Number">
                        <span id="mobile_validate"></span>  
                    </div>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea  class="form-control" name="remarks" id="remarks" placeholder="Enter Remarks"></textarea>
                </div>
                <div class="form-group">
                    <label>Valid Upto<span class="text text-danger">*</span></label>
                    <input type="date" class="form-control" name="valid_upto" id="valid_upto" placeholder="Enter Valid Upto" required>
                </div>
                <button name="register" class="btn btn-info btn-user btn-block">Add Member</button>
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
  if (file_photo.size > 204800) { // 200KB limit
    alert('File is too large! Please select a file smaller than 5MB.');
    fileInput_photo.value = ''; 
    return false;
  }

  return true;
}
        $(document).ready(function() {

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

            $("#email").on("keyup", function() {
                var email = $(this).val();

                if (email.length >= 3) { // Only check when the username is at least 3 characters long
                    $.ajax({
                        url: "ajax/check_email.php",
                        type: "POST",
                        data: { email: email },
                        success: function(response) {
                            if (response == 'taken') {
                                $("#availability_email_check").text("Email already Exist!").css("color", "red");
                               
                            } else {
                                $("#availability_email_check").text("Email is available.").css("color", "green");
                            }
                        }
                    });
                } else {
                    $("#availability_email_check").text(""); // Clear status if username is less than 3 characters
                }
            });


            function validateMobile() {
            let mobile = document.getElementById("contact_number").value;
            let message = document.getElementById("mobile_validate");
            
            if (/^\d{10}$/.test(mobile)) {
                message.innerText = "";
            } else {
                message.style.color = "red";
                message.innerText = "Invalid Mobile Number! Please Enter 10 Digit Mobile Number";
            }
        }
        
            $('#contact_number').keyup(function(){
                validateMobile();
            });
            $("#member_id").on("keyup", function() {
                var member_id = $(this).val();

                if (member_id.length >= 1) { // Only check when the username is at least 3 characters long
                    $.ajax({
                        url: "ajax/check_member_id.php",
                        type: "POST",
                        data: { member_id: member_id },
                        success: function(response) {
                            if (response == 'taken') {
                                $("#availability_check_member_id").text("Member ID is not available.").css("color", "red");
                               
                            } else {
                                $("#availability_check_member_id").text("Member ID is available.").css("color", "green");
                            }
                        }
                    });
                } else {
                    $("#availability_check").text(""); // Clear status if username is less than 3 characters
                }
            });
        });
               
    </script>

</body>

</html>