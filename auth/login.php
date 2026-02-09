<?php
include("../config/db.php");


if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass' AND status=1";
    $res = mysqli_query($conn,$sql);

    if(mysqli_num_rows($res)==1){
        $user = mysqli_fetch_assoc($res);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        header("Location: ../dashboard.php");
        exit;
    } else {
        $error = "Invalid login credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Helpdesk Login</title>
<link rel="stylesheet" href="../assets/css/common.css">
<link rel="stylesheet" href="../assets/css/login.css">
</head>

<body>

<div class="login-wrapper">
  <div class="login-box">

    <h2>Helpdesk Login</h2>

    <form method="POST">

  <div class="form-group">
    <label>Email ID</label>
    <input type="email" name="email" placeholder="Enter your email id" required>
  </div>

  <div class="form-group">
    <label>Password</label>
    <input type="password" name="password" placeholder="Enter your password" required>
  </div>

  <a href="forgot_password.php" class="forgot-link">
  Forgot password?
</a>


  <button type="submit" name="login">Login</button>

</form>

  </div>
</div>

<script src="../assets/js/login.js"></script>
</body>
</html>
