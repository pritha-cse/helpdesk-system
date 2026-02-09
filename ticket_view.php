<?php
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: tickets.php");
    exit;
}

$id  = intval($_GET['id']);
$uid = $_SESSION['user_id']; // ✅ FIX

/* ================= Ticket Details ================= */
$tq = mysqli_query($conn,"
    SELECT t.*, d.name AS dept, u.name AS uname
    FROM tickets t
    LEFT JOIN departments d ON d.id = t.department_id
    LEFT JOIN users u ON u.id = t.user_id
    WHERE t.id = $id
");
$ticket = mysqli_fetch_assoc($tq);
if(!$ticket){
    echo "Ticket not found";
    exit;
}

/* ================= SLA ================= */
$slaQ = mysqli_query($conn,"
    SELECT hours FROM sla WHERE priority='{$ticket['priority']}'
");
$sla = mysqli_fetch_assoc($slaQ);

$sla_hours = $sla ? $sla['hours'] : 0;
$created   = strtotime($ticket['created_at']);
$deadline  = $created + ($sla_hours * 3600);
$now       = time();

if($now > $deadline){
    $sla_time   = "00:00:00";
    $sla_status = "<span class='sla-breach'>⛔ BREACHED</span>";
} else {
    $remaining  = $deadline - $now;
    $sla_time   = gmdate("H:i:s", $remaining);
    $sla_status = "<span class='sla-running'>⏳ Running</span>";
}

/* ================= Replies ================= */
$replies = mysqli_query($conn,"
    SELECT r.*, u.name 
    FROM ticket_replies r
    LEFT JOIN users u ON u.id = r.user_id
    WHERE r.ticket_id = $id
    ORDER BY r.id ASC
");

/* ================= Add Reply ================= */
if(isset($_POST['reply'])){
    $reply = mysqli_real_escape_string($conn,$_POST['reply']);

    mysqli_query($conn,"
        INSERT INTO ticket_replies (ticket_id,user_id,reply,created_at)
        VALUES ($id,$uid,'$reply',NOW())
    ");

    mysqli_query($conn,"
        INSERT INTO notifications (user_id,message)
        VALUES ('$uid','New reply added to ticket {$ticket['ticket_code']}')
    ");

    header("Refresh:0");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Ticket</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/ticket-view.css">
</head>
<body>

<div class="page-wrapper">

    <!-- TOP NAV -->
    <div class="top-nav">
        <div class="brand">Helpdesk</div>
        <a href="tickets.php" class="back-btn">← Back</a>
    </div>

    <!-- TICKET CARD -->
    <div class="ticket-card">

        <h2 class="ticket-title"><?= htmlspecialchars($ticket['subject']) ?></h2>

        <div class="ticket-meta">
            <div><b>Ticket Code:</b> <?= $ticket['ticket_code'] ?></div>
            <div><b>Department:</b> <?= $ticket['dept'] ?></div>
            <div><b>Created By:</b> <?= $ticket['uname'] ?></div>
        </div>

        <div class="badge-row">
            <?php if($ticket['priority']=="High"){ ?>
                <span class="priority high">🔥 High</span>
            <?php } elseif($ticket['priority']=="Medium"){ ?>
                <span class="priority medium">⚠️ Medium</span>
            <?php } else { ?>
                <span class="priority low">⬇️ Low</span>
            <?php } ?>

            <span class="status <?= strtolower($ticket['status']) ?>">
                <?= $ticket['status'] ?>
            </span>
        </div>

        <div class="sla">
            <div><b>SLA Time Remaining:</b> <?= $sla_time ?></div>
            <?= $sla_status ?>
        </div>

        <div class="message-box">
            <h4>Message</h4>
            <p><?= nl2br(htmlspecialchars($ticket['message'])) ?></p>
        </div>

        <?php if(!empty($ticket['attachment'])){ ?>
        <div class="attachment-box">
            <h4>Attachment</h4>
            <a class="download-btn" href="uploads/<?= $ticket['attachment'] ?>" download>
                ⬇ Download File
            </a>
        </div>
        <?php } ?>

    </div>

    <!-- REPLIES -->
    <div class="reply-section">
        <h3>Replies</h3>

        <?php while($r=mysqli_fetch_assoc($replies)){ ?>
            <div class="reply-box">
                <b><?= htmlspecialchars($r['name']) ?></b>
                <p><?= nl2br(htmlspecialchars($r['reply'])) ?></p>
            </div>
        <?php } ?>

        <form method="POST" class="reply-form">
            <textarea name="reply" placeholder="Write your reply..." required></textarea>
            <button type="submit">Send Reply</button>
        </form>
    </div>

</div>

</body>
</html>
