<?php
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}
$uid = $_SESSION['user_id'];
$uq = mysqli_query($conn,"SELECT name, profile FROM users WHERE id='$uid'");
$u  = mysqli_fetch_assoc($uq);


$profileImg = !empty($u['profile']) 
    ? "uploads/users/".$u['profile'] 
    : "assets/img/default.png";

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>
<body>


<link rel="stylesheet" href="assets/css/common.css">
<link rel="stylesheet" href="assets/css/dashboard.css">

<div class="dash-wrapper">

  <!-- TOP NAVBAR -->
  <header class="topbar">
    <div class="brand">Helpdesk</div>

    <div class="top-actions">
      <a href="notifications.php" class="icon-btn">🔔</a>
      <a href="auth/logout.php" class="logout-btn">Logout</a>
    </div>
  </header>

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <a class="menu active">🏠 Dashboard</a>
    <a href="tickets.php" class="menu">🎫 Tickets</a>
    <a href="notifications.php" class="menu">🔔 Notifications</a>
    <a href="users.php" class="menu">👥 Users</a>
    <a href="reports.php" class="menu">📊 Reports</a>
    <a href="auth/logout.php" class="menu logout">🚪 Logout</a>
  </aside>
<div class="dashboard-bg">
  <!-- MAIN -->
  <main class="main-content">

  <div class="welcome-card">
    <div class="profile-pic">
  <img src="<?= $profileImg ?>" alt="Profile">
</div>


    <h2>Welcome 👋</h2>

<p class="username">
  <?= htmlspecialchars($u['name']) ?>
</p>


<p class="role">
  Role:
  <span><?= strtoupper($_SESSION['role']) ?></span>
</p>

  </div>

 
  </div>


</main>


  </div>
  

</div>

</body>
</html>
