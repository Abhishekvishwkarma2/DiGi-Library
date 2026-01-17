<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #e09, #d0e);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }
    .login-container {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(10px);
      text-align: center;
      width: 350px;
    }
    .user-icon {
      width: 80px;
      height: 80px;
      background-color: #0d2c56;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: -60px auto 30px auto;
      font-size: 40px;
      color: white;
    }
    .form-control {
      background-color: #0d2c56;
      border: none;
      border-radius: 5px;
      color: white;
      margin-bottom: 15px;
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
  <div class="login-container">
    <div class="user-icon">
      <img src="images/avatar.png" class="img rounded-circle" style="width:100px;">
    </div>
    <h5>Library Management System | DiGiLibrary</h5>
    <form>
      <input type="email" class="form-control" placeholder="Email ID" required />
      <input type="password" class="form-control" placeholder="Password" required />

      <div class="d-flex justify-content-between mb-3 text-white-50">
        <div class="form-check remember-me">
          <input class="form-check-input" type="checkbox" id="rememberMe" />
          <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>
        <div class="forgot-password">
          <a href="#" class="text-white-50 text-decoration-none">Forgot Password?</a>
        </div>
      </div>

      <button type="submit" class="login-btn">LOGIN</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.js"></script>
</body>
</html>
