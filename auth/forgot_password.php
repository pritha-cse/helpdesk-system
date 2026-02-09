<?php
include("../config/db.php");

$msg = "";

if (isset($_POST['send'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $q = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($q) == 1) {
        $msg = "success";
    } else {
        $msg = "invalid";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../assets/css/forgot_password.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card fade-in">

        <h2>🔐 Forgot Password</h2>
        <p class="desc">
            Don’t worry! Enter your registered email and we’ll help you reset your password.
        </p>

        <form method="POST">
            <label>Email ID</label>
            <input type="email" name="email" placeholder="Enter your email id" required>

            <button name="send">Send Reset Link</button>
        </form>

        <?php if ($msg == "success") { ?>
            <div class="toast success">📩 Reset link sent successfully</div>
        <?php } elseif ($msg == "invalid") { ?>
            <div class="toast error">❌ Email not found</div>
        <?php } ?>

        <a href="login.php" class="back-link">← Back to Login</a>

    </div>
</div>

</body>
</html>
