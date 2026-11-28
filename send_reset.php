<?php
include "db.php";

$message = "";

if(isset($_POST['email'])){
    $email = trim($_POST['email']);
    $user_id = null;
    $table_name = "";

    // 1. Check users table first
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        $table_name = "users";
    } else {
        // 2. If not found in users, check admin table
        $stmt_admin = $conn->prepare("SELECT id FROM admin WHERE email=?");
        $stmt_admin->bind_param("s", $email);
        $stmt_admin->execute();
        $result_admin = $stmt_admin->get_result();

        if($result_admin->num_rows == 1){
            $admin = $result_admin->fetch_assoc();
            $user_id = $admin['id'];
            $table_name = "admin";
        }
    }

    // 3. If email exists in either table, generate token
    if(!empty($table_name)){
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $update_stmt = $conn->prepare("UPDATE $table_name SET reset_token=?, reset_expires=? WHERE id=?");
        $update_stmt->bind_param("ssi", $token, $expires, $user_id);
        $update_stmt->execute();

        $reset_link = "http://localhost/project/reset.php?token=" . $token;

        // For local testing we display link
        $message = "Password reset link:<br><br><a href='$reset_link'>$reset_link</a>";

    } else {
        $message = "If the email exists, a reset link has been sent.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Password Reset</title>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body {
    margin: 0;
    min-height: 100vh;
    background-image: url('login-bg.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card */

.container {
    background: rgba(255,255,255,0.96);
    padding: 45px 40px;
    width: 420px;
    border-radius: 22px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.18);
    text-align: center;
    animation: scaleIn 0.4s ease forwards;
}

/* Title */

h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 30px;
    margin-bottom: 20px;
}

/* Message */

.msg {
    font-size: 15px;
    line-height: 1.6;
    word-break: break-word;
}

/* Button */

a {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 28px;
    background: #C9A45C;
    color: #2E2E2E;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
}

a:hover {
    transform: scale(1.05);
}

/* Animation */

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

</style>
</head>

<body>

<div class="container">

<h2>Password Reset</h2>

<div class="msg">
<?php echo $message; ?>
</div>

<a href="index.php">Back to Login</a>

</div>

</body>
</html>
