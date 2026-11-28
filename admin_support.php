<?php
session_start();
include "db.php";

// Admin Auth Check
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

$adminStmt = $conn->prepare("SELECT * FROM admin WHERE id = ?");
$adminStmt->bind_param("i", $_SESSION['admin_id']);
$adminStmt->execute();
$currentAdmin = $adminStmt->get_result()->fetch_assoc();
$admin_email = $currentAdmin['email'];

// Fetch all support tickets
$ticketStmt = $conn->prepare("SELECT * FROM support_tickets ORDER BY created_at DESC");
$ticketStmt->execute();
$all_tickets = $ticketStmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Support Management | SK Jewellers</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* Exact CSS matches from your admin_dashboard.php */
body{ margin:0; font-family:'Poppins', sans-serif; background-image:url('login-bg.jpg'); background-size:cover; background-position:center; min-height:100vh; display:flex; justify-content:center; align-items:center; }
h1,h2{ font-family:'Cormorant Garamond', serif; }
.container{ background: rgba(255,255,255,0.96); padding: 50px; margin: 30px auto; border-radius: 22px; box-shadow:0 25px 60px rgba(0,0,0,.18); max-width: 1200px; width:95%; animation: scaleIn 0.4s ease forwards; }
@keyframes scaleIn { from { opacity:0; transform: scale(0.9); } to { opacity:1; transform: scale(1); } }

table{ width:100%; border-collapse:collapse; margin-top:20px; font-size: 14px; }
table th, table td{ border:1px solid #ccc; padding:12px; text-align:left; }
table th{ background:#C9A45C; color:#2E2E2E; font-weight: 600; text-transform: uppercase; }
table tr:nth-child(even){ background:#f9f9f9; }

.status-badge { padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px; text-transform: uppercase; }
.status-open { background: #FFF3E0; color: #E65100; }
.status-resolved { background: #E8F5E9; color: #2E7D32; }

button{ padding:8px 16px; border:none; border-radius:25px; background:#C9A45C; font-weight:600; cursor:pointer; transition: 0.25s; color: #2E2E2E; }
button:hover{ transform: scale(1.05); background:#B71C1C; color:white; }

.back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #C9A45C; font-weight: 600; }
</style>
</head>
<body>

<div class="container">
    <a href="admin_dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h1>Support Ticket Management</h1>

    <table>
        <tr>
            <th>Date</th>
            <th>Customer Details</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach($all_tickets as $ticket): ?>
        <tr>
            <td><?php echo date("d M Y", strtotime($ticket['created_at'])); ?></td>
            <td>
                <strong><?php echo htmlspecialchars($ticket['name']); ?></strong><br>
                <small><?php echo htmlspecialchars($ticket['email']); ?></small>
            </td>
            <td><?php echo htmlspecialchars($ticket['subject']); ?></td>
            <td style="max-width: 300px; line-height: 1.4;"><?php echo nl2br(htmlspecialchars($ticket['message'])); ?></td>
            <td>
                <span class="status-badge <?php echo ($ticket['status'] == 'Open') ? 'status-open' : 'status-resolved'; ?>">
                    <?php echo $ticket['status']; ?>
                </span>
            </td>
            <td>
                <form method="POST" action="update_ticket_status.php">
                    <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                    <select name="status" style="padding: 5px; border-radius: 5px; margin-bottom: 5px; display: block; width: 100%;">
                        <option value="Open" <?php if($ticket['status'] == 'Open') echo 'selected'; ?>>Mark Open</option>
                        <option value="Resolved" <?php if($ticket['status'] == 'Resolved') echo 'selected'; ?>>Mark Resolved</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($all_tickets)): ?>
            <tr><td colspan="6" style="text-align:center; padding: 30px; color: #888;">No support tickets found.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>