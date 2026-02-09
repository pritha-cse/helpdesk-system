<?php
include("config/db.php");

$token = $_POST['token'];
$pass  = md5($_POST['password']);

mysqli_query($conn,"
    UPDATE users 
    SET password='$pass',
        reset_token=NULL,
        reset_expires=NULL
    WHERE reset_token='$token'
");

header("Location: auth/login.php");
exit;
