<?php
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

/* Tickets by status */
$statusQ = mysqli_query($conn,"
    SELECT status, COUNT(*) AS total 
    FROM tickets 
    GROUP BY status
");

/* Tickets by priority */
$priorityQ = mysqli_query($conn,"
    SELECT priority, COUNT(*) AS total 
    FROM tickets 
    GROUP BY priority
");
?>
<!doctype html>
<html>
<head>
<title>Reports</title>

<link rel="stylesheet" href="assets/css/common.css">
<link rel="stylesheet" href="assets/css/reports.css">

<style>
/* PAGE */
.page{
    padding:40px;
    animation:fadeIn .8s ease;
}

/* NAVBAR */
.topbar{
    background:linear-gradient(135deg,#2b1055,#1b1b3a);
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.topbar .logo{
    color:#fff;
    font-size:22px;
    font-weight:600;
}
.topbar a{
    color:#c77dff;
    text-decoration:none;
    font-weight:500;
}
.topbar a:hover{ text-decoration:underline }

/* TITLE */
.page h1{
    color:#fff;
    margin:30px 0 10px;
}
.page p{
    color:#bdbdbd;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:25px;
    margin-top:30px;
}

/* CARD */
.card{
    background:rgba(255,255,255,.08);
    border-radius:18px;
    padding:25px;
    box-shadow:0 15px 40px rgba(0,0,0,.4);
    backdrop-filter:blur(10px);
    transition:.3s;
}
.card:hover{
    transform:translateY(-6px);
}

/* CARD HEADER */
.card h3{
    color:#fff;
    margin-bottom:15px;
}

/* ITEM */
.item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px solid rgba(255,255,255,.1);
    color:#eee;
}
.item:last-child{border:none}

/* BADGES */
.badge{
    padding:6px 14px;
    border-radius:30px;
    font-weight:600;
    font-size:14px;
}
.open{background:#3b82f6}
.closed{background:#6b7280}
.high{background:#ef4444}
.medium{background:#f59e0b}
.low{background:#22c55e}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:translateY(0)}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="topbar">
    <div class="logo">📊 Helpdesk Reports</div>
    <a href="dashboard.php">← Back</a>
</div>

<!-- PAGE -->
<div class="page">

<h1>Reports & Analytics</h1>
<p>Visual summary of tickets status and priority</p>

<div class="grid">

<!-- STATUS CARD -->
<div class="card">
    <h3>📌 Tickets by Status</h3>

    <?php while($s=mysqli_fetch_assoc($statusQ)){ ?>
    <div class="item">
        <span><?= htmlspecialchars($s['status']) ?></span>
        <span class="badge <?= strtolower($s['status']) ?>">
            <?= $s['total'] ?>
        </span>
    </div>
    <?php } ?>
</div>

<!-- PRIORITY CARD -->
<div class="card">
    <h3>🔥 Tickets by Priority</h3>

    <?php while($p=mysqli_fetch_assoc($priorityQ)){ ?>
    <div class="item">
        <span><?= htmlspecialchars($p['priority']) ?></span>
        <span class="badge <?= strtolower($p['priority']) ?>">
            <?= $p['total'] ?>
        </span>
    </div>
    <?php } ?>
</div>

</div>
</div>

</body>
</html>
