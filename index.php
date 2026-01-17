<?php
    include_once('include/config.php');
     date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
     session_start();
     $msg="";
     if(isset($_POST['login'])){
         
         $username=mysqli_real_escape_string($conn,$_POST['username']);
         $password=mysqli_real_escape_string($conn,$_POST['password']);
         $sql_rs1="SELECT * FROM `admin` WHERE username='$username' AND password='$password'";
         $query_rs1=mysqli_query($conn,$sql_rs1);
         if(mysqli_num_rows($query_rs1)>0){
             $row=mysqli_fetch_assoc($query_rs1);
                 // $verify=password_verify($password,$row['password']);
             // if($verify==1){
                $_SESSION['id']=$row['id'];
                header('Location:dashboard.php');
             // }
             // else{
             //     $msg='<div class="alert alert-danger">Pls Enter Correct Password</div>';
             // }
         }
         else{
             $msg='<div class="alert alert-danger">Pls Check Email and PAssowrd</div>';
         }
     }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <style>
        body {
      background: linear-gradient(135deg, #0e0d0e, #f8f1f8);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }
        .login-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
            width: 400px;
            transition: transform 0.3s;
        }
        .login-container:hover {
            transform: scale(1.05);
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.3);
        }
        .welcome-section {
            color: white;
            padding: 30px;
            text-align: left;
        }
        .form-control {
            border: 2px solid #6a11cb;
            border-radius: 25px;
            padding: 10px 15px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 10px rgba(37, 117, 252, 0.5);
        }
        .btn-primary {
            background: #6a11cb;
            border: none;
            border-radius: 25px;
            padding: 10px;
            transition: background 0.3s;
        }
        .btn-primary:hover {
            background: #2575fc;
        }
        #loginrow {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(10px);
      text-align: center;
      width: 450px;
    }
    .user-icon {
      width: 150px;
      height: 80px;
      /* background-color: #0d2c56 ; */
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: -60px auto 30px auto;
      font-size: 40px;
      color: white;
    }
    .form-control {
      background-color: #0d2c56 !important;
      border: none;
      border-radius: 5px;
      color: white !important;
      margin-bottom: 15px;
      border-radius:50px;
    }
    .form-control::placeholder {
      color: #aaa;
    }
    .login-btn {
      width: 100%;
      padding: 10px;
      border-radius: 25px;
      background-color: white;
      color: #0d2c56;
      font-weight: bold;
      border: none;
      margin-top: 10px;
    }
    .remember-me {
      text-align: left;
    }
    .forgot-password {
      text-align: right;
    }
    .form-check-input:checked {
      background-color: #0d2c56;
      border-color: #0d2c56;
    }
    </style>
</head>
<body>
  <?php
    $query_licensing=mysqli_query($conn,"SELECT `reg_user_name`,`photo` FROM `registrations_software` WHERE 1");
    $row_licensing=mysqli_fetch_assoc($query_licensing);
  ?>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="row" id="loginrow">
        <div class="user-icon">  
      <img src="<?php echo "images/".$row_licensing['photo'];?>" class="img rounded-circle">
    </div>
    <h5 class="text-white">Library Management System | </br>DiGi-Library (1.0)</h5>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" autocomplete="off">
      <p class="text-center text-white" style="font-size:10px;"><?php echo $row_licensing['reg_user_name']; ?></h>
      <div class="form-group">
        <input type="text" class="form-control" placeholder="Email ID" name="username" required />
      </div>
      <div class="form-group input-group">
        <input type="password" class="form-control" placeholder="Password" name="password" id="password" required />
        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', 'eye1')" style="height:45px;background-color:#0d2c56;">
          <i id="eye1" class="fas fa-eye-slash"></i>
        </button>
      </div>
      <!-- <div class="d-flex justify-content-between mb-3 text-white-50">
        <div class="form-check remember-me">
          <input class="form-check-input" type="checkbox" id="rememberMe" />
          <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>
        <div class="forgot-password">
          <a href="#" class="text-white-50 text-decoration-none">Forgot Password?</a>
        </div>
      </div> -->

      <button class="btn btn-primary w-100 mt-3" name="login">Login</button>
    </form>
    <div class="mt-2"><?php echo $msg;?></div>
            <!-- <div class="col-md-6 login-container">
                <h4 class="text-center">Login</h4>
                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" autocomplete="off">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="#">Forgot password?</a>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" name="login">Login</button>
                </form>
            </div> -->
        </div>
    </div>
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
    </script>
</body>
</html>
