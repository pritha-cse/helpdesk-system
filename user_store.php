<?php

include("config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    echo "Access denied";
    exit;
}

$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$pass = md5($_POST['password']);
$role = $_POST['role'];

mysqli_query($conn,"
INSERT INTO users (name,email,password,role,status,created_at)
VALUES ('$name','$email','$pass','$role',1,NOW())
");

header("Location: users.php");
exit;
