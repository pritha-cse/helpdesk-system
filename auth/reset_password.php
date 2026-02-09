<?php
include("config/db.php");

if(!isset($_GET['token'])){
    die("Invalid link");
}

$token = $_GET['token'];

$q = mysqli_query($conn,"
    SELECT id FROM users 
    WHERE reset_token='$token' 
    AND reset_expires > NOW()
");

if(mysqli_num_rows($q)!=1){
    die("Link expired or invalid");
}
?>
