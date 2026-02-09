<?php

include("config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    echo "Access denied";
    exit;
}

$id = intval($_GET['id']);

mysqli_query($conn,"
UPDATE users 
SET status = IF(status=1,0,1)
WHERE id = $id
");

header("Location: users.php");
exit;
