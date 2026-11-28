<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'] ?? '';

    if (empty($password)) {
        $error = "Please enter your password to confirm.";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $del_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $del_stmt->bind_param("i", $user_id);
            $del_stmt->execute();

            session_destroy();
            header("Location: signup.php?msg=Account deleted successfully");
            exit();
        } else {
            $error = "Incorrect password. Account deletion failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Account | SK Jewellers</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .sk-action-container { max-width: 500px; margin: 80px auto; font-family: inherit; }
        .sk-action-card { background: #fff; padding: 40px; border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-top: 4px solid #e74c3c; text-align: center; }
        .sk-action-title { font-size: 20px; font-weight: 700; color: #e74c3c; text-transform: uppercase; margin-bottom: 15px; }
        .sk-action-desc { font-size: 14px; color: #666; margin-bottom: 25px; line-height: 1.5; }
        .sk-input { width: 100%; height: 45px; padding: 10px 15px; border: 1px solid #ddd; border-radius: 4px; font-size: 15px; margin-bottom: 20px; box-sizing: border-box; }
        .sk-btn-danger { background: #e74c3c; color: #fff; border: none; padding: 12px 30px; font-size: 14px; font-weight: 700; text-transform: uppercase; border-radius: 4px; cursor: pointer; width: 100%; transition: 0.3s; }
        .sk-btn-danger:hover { background: #c0392b; }
        .sk-btn-cancel { display: block; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; font-weight: 600; }
        .sk-btn-cancel:hover { color: #000; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 4px; font-size: 14px; text-align: left; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="sk-action-container">
        <div class="sk-action-card">
            <h2 class="sk-action-title">Delete Account</h2>
            <p class="sk-action-desc"><strong>Warning:</strong> This action is permanent and cannot be undone. All your order history, saved addresses, and profile details will be permanently erased.</p>
            <?php if(!empty($error)): ?>
                <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form action="delete_account.php" method="POST">
                <input type="password" name="password" class="sk-input" placeholder="Enter your password to confirm" required>
                <button type="submit" class="sk-btn-danger">Permanently Delete Account</button>
            </form>
            <a href="profile.php" class="sk-btn-cancel">Cancel and return to Profile</a>
        </div>
    </div>
</body>
</html>