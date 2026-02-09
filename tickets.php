<?php

include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$q = "
SELECT 
    t.id,
    t.ticket_code,
    t.subject,
    t.priority,
    t.status,
    d.name AS dept,
    u.name AS uname
FROM tickets t
LEFT JOIN departments d ON d.id = t.department_id
LEFT JOIN users u ON u.id = t.user_id
ORDER BY t.id DESC
";

$res = mysqli_query($conn, $q);

function priorityBadge($p){
  if($p=='High') return "<span class='badge high'>High</span>";
  if($p=='Medium') return "<span class='badge medium'>Medium</span>";
  return "<span class='badge low'>Low</span>";
}

function statusBadge($s){
  if($s=='Open') return "<span class='badge open'>Open</span>";
  return "<span class='badge closed'>Closed</span>";
}

?>
<!doctype html>
<html>
<head>
    <title>Tickets</title>
    <meta charset="utf-8">
</head>
<body>

<link rel="stylesheet" href="assets/css/common.css">
<link rel="stylesheet" href="assets/css/tickets.css">

<div class="page-wrapper">

  <!-- TOP NAVBAR -->
  <header class="topbar">
    <div class="brand">Helpdesk</div>
    <div class="nav-actions">
      <a href="dashboard.php" class="back-btn">⬅ Back</a>
    </div>
  </header>

  <!-- CONTENT -->
  <main class="content">

    <div class="page-header">
      <h2>🎫 Tickets</h2>

      <a href="ticket_create.php" class="create-btn">
         Create Ticket
      </a>
    </div>

    <div class="table-wrapper">
      <table class="tickets-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Subject</th>
            <th>Department</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Created By</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php while($r=mysqli_fetch_assoc($res)){ ?>
          <tr>
            <td><?= $r['ticket_code']?></td>
            <td><?= htmlspecialchars($r['subject'])?></td>
            <td><?= $r['dept']?></td>
            <td><?= priorityBadge($r['priority'])?></td>
            <td><?= statusBadge($r['status'])?></td>
            <td><?= $r['uname']?></td>
            <td>
              <a class="view-btn" href="ticket_view.php?id=<?=$r['id']?>">View</a>
            </td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>

  </main>

</div>

</body>
</html>
