<?php

include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$deps = mysqli_query($conn,"SELECT * FROM departments WHERE status=1");
?>
<!doctype html>
<html>
<head>
    <title>Create Ticket</title>
    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/ticket-create.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Helpdesk</div>
    <a href="tickets.php" class="nav-back">⬅ Back</a>
</div>

<!-- PAGE -->
<div class="page-wrapper">

    <div class="ticket-card animate-pop">

        <h2>Create Ticket</h2>

        <form method="POST" action="ticket_store.php" enctype="multipart/form-data">

            <label>Subject</label>
            <input name="subject" placeholder="Enter subject" required>

            <label>Department</label>
            <select name="department_id" required>
                <?php while($d=mysqli_fetch_assoc($deps)){ ?>
                    <option value="<?= $d['id'] ?>">
<?php
    switch($d['name']){
        case 'Technical': echo "🛠 Technical"; break;
        case 'Billing': echo "💳 Billing"; break;
        case 'Accounts': echo "📒 Accounts"; break;
        case 'Customer Support': echo "🎧 Customer Support"; break;
        case 'Network': echo "🌐 Network"; break;
        case 'Hardware': echo "🖥 Hardware"; break;
        case 'Software': echo "💻 Software"; break;
        default: echo "📌 ".$d['name'];
    }
?>
</option>

                <?php } ?>
            </select>

            <label>Priority</label>
            <select name="priority" class="priority-select" required>
                <option value="High">🔥 High</option>
                <option value="Medium" selected>⚠️ Medium</option>
                <option value="Low">⬇️ Low</option>
            </select>

            <label>Message</label>
            <textarea name="message" placeholder="Describe your issue..." required></textarea>

            <label>Attachment</label>
            <input type="file" name="attachment" class="file-input">

            <button type="submit" class="btn-glow">
                Submit Ticket
            </button>

        </form>

    </div>

</div>

</body>
</html>
