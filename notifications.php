<?php
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$uid = $_SESSION['user_id'];

/* Mark all notifications as read */
mysqli_query($conn,"
    UPDATE notifications 
    SET is_read = 1 
    WHERE user_id = $uid
");

/* Fetch notifications */
$nq = mysqli_query($conn,"
    SELECT * FROM notifications
    WHERE user_id = $uid
    ORDER BY id DESC
");
?>
<!doctype html>
<html>
<head>
    <title>Notifications</title>
    <meta charset="utf-8">

    <!-- COMMON THEME -->
    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/notifications.css">
</head>

<body class="theme-bg">

<!-- 🔔 NAVBAR -->
<div class="topbar">
    <div class="logo">🔔 Helpdesk</div>
    <a href="dashboard.php" class="back-btn">← Dashboard</a>
</div>

<!-- CONTENT -->
<div class="notify-container fade-in">

    <h2 class="page-title">Notifications</h2>

    <?php if(mysqli_num_rows($nq) == 0){ ?>
        <div class="notify-empty">
            🎉 No notifications yet
        </div>
    <?php } ?>

    <?php while($n = mysqli_fetch_assoc($nq)){ ?>
        <div class="notify-card">
            <div class="notify-icon">🔔</div>

            <div class="notify-text">
                <?= htmlspecialchars($n['message']) ?>
                <div class="notify-time">
                    <?= date("d M Y, h:i A", strtotime($n['created_at'])) ?>
                </div>
            </div>
        </div>
    <?php } ?>

</div>

</body>
</html>
