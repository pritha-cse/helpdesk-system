<?php
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$users = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
    <title>User Management</title>
    <meta charset="utf-8">

    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/users.css">
</head>

<body class="theme-bg">

<!-- 🔹 NAVBAR -->
<div class="topbar">
    <div class="logo">👥 Helpdesk</div>
    <a href="dashboard.php" class="back-btn">← Dashboard</a>
</div>

<!-- 🔹 CONTENT -->
<div class="users-container fade-in">

    <div class="users-header">
        <h2>User Management</h2>
        <a href="user_add.php" class="add-btn">➕ Add User</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php while($u = mysqli_fetch_assoc($users)){ ?>
                <tr>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>

                    <td>
<?php
$role = strtoupper($u['role']);

if($role === "ADMIN"){
    echo "👑 ADMIN";
}elseif($role === "AGENT"){
    echo "🎧 AGENT";
}else{
    echo "👤 USER";
}
?>
</td>


                    <td>
                        <?php if($u['status']==1){ ?>
                            <span class="status active">🟢 Active</span>
                        <?php } else { ?>
                            <span class="status inactive">🔴 Inactive</span>
                        <?php } ?>
                    </td>

                    <td>
                        <?php if($u['status']==1){ ?>
                            <a class="action deactivate" href="user_toggle.php?id=<?= $u['id'] ?>&s=0">Deactivate</a>
                        <?php } else { ?>
                            <a class="action activate" href="user_toggle.php?id=<?= $u['id'] ?>&s=1">Activate</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
