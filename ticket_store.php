<?php

include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$subject = mysqli_real_escape_string($conn, $_POST['subject']);
$department_id = $_POST['department_id'];
$priority = $_POST['priority'];
$message = mysqli_real_escape_string($conn, $_POST['message']);

$status = 'Open';
$ticket_code = 'TCK' . time();

$fileName = NULL;

/* ---------- FILE UPLOAD ---------- */
if(!empty($_FILES['attachment']['name'])){
    $dir = "uploads/";
    if(!is_dir($dir)){
        mkdir($dir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES['attachment']['name']);
    $target = $dir . $fileName;

    move_uploaded_file($_FILES['attachment']['tmp_name'], $target);
}

/* ---------- INSERT TICKET ---------- */
$q = "INSERT INTO tickets 
      (ticket_code, subject, department_id, priority, message, attachment, status, user_id, created_at)
      VALUES
      ('$ticket_code', '$subject', '$department_id', '$priority', '$message', '$fileName', '$status', '$user_id', NOW())";

if(mysqli_query($conn,$q)){

    mysqli_query($conn,"
INSERT INTO notifications (user_id,message)
VALUES ('$user_id','New ticket ($ticket_code) created')
");

    header("Location: tickets.php");
    exit;
}else{
    echo "Error: " . mysqli_error($conn);
}

?>
