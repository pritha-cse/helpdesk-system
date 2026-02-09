<?php
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$profile = NULL;   // ✅ SMALL ADD (default)

/* ---------- PROFILE UPLOAD (MOVED UP) ---------- */
if(!empty($_FILES['profile']['name'])){
    if(!is_dir("uploads/users")){
        mkdir("uploads/users", 0777, true);
    }

    $profile = time().'_'.basename($_FILES['profile']['name']);

    move_uploaded_file(
        $_FILES['profile']['tmp_name'],
        "uploads/users/".$profile
    );
}
/* ------------------------------------------------ */

if(isset($_POST['add_user'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);
    $role  = $_POST['role'];

    mysqli_query($conn,"
        INSERT INTO users (name,email,password,role,status,profile,created_at)
        VALUES ('$name','$email','$pass','$role',1,'$profile',NOW())
    ");

    header("Location: users.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
    <title>Add User</title>
    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/users.css">
</head>

<body>

<!-- NAVBAR -->
<div class="topbar">
    <div class="logo">👥 Helpdesk</div>
    <a href="users.php">← Back</a>
</div>

<!-- PAGE -->
<div class="page-center fade-in">
    <div class="card user-card">
        <h2>Add New User</h2>

        <form method="POST" enctype="multipart/form-data">

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Profile Image</label>
            <input type="file" name="profile" accept="image/*">

            <label>Role</label>
            <select name="role">
                <option value="USER">👤 User</option>
                <option value="AGENT">🎧 Agent</option>
                <option value="ADMIN">👑 Admin</option>
            </select>

            <button name="add_user" class="btn-primary">➕ Add User</button>
        </form>
    </div>
</div>

</body>
</html>
