<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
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
            $deact_stmt = $conn->prepare("UPDATE users SET account_status = 'deactivated' WHERE id = ?");
            $deact_stmt->bind_param("i", $user_id);
            $deact_stmt->execute();

            session_destroy();
            header("Location: index.php?msg=Your account has been deactivated.");
            exit();
        } else {
            $error = "Incorrect password. Account deactivation failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deactivate Account | SK Jewellers</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background-image: url('login-bg.jpg'); /* Matches Home/Index background */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sk-action-container {
            width: 100%;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .sk-action-card {
            background: rgba(255, 255, 255, 0.92); /* Luxury glass effect */
            padding: 40px;
            width: 100%;
            max-width: 450px;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            text-align: center;
            border: 1px solid rgba(255,255,255,0.5);
        }

        .sk-action-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            color: #2E2E2E;
            margin-bottom: 20px;
        }

        .sk-action-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .sk-input {
            width: 100%;
            padding: 14px 15px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .sk-input:focus {
            border-color: #C9A45C;
            box-shadow: 0 0 0 3px rgba(201, 164, 92, 0.15);
        }

        .sk-btn-warning {
            background: #d68910; /* Orange/Gold warning color */
            color: white;
            border: none;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: 0.3s;
        }

        .sk-btn-warning:hover {
            background: #b7760e;
            transform: translateY(-2px);
        }

        .sk-btn-cancel {
            display: inline-block;
            margin-top: 20px;
            color: #C9A45C;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="sk-action-container">
        <div class="sk-action-card">
            <h2 class="sk-action-title">Deactivate Account</h2>
            <p class="sk-action-desc">Deactivating your account will hide your profile. Your data will be kept safe, and you can recover your account later by contacting support.</p>
            
            <?php if(!empty($error)): ?>
                <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form action="deactivate.php" method="POST">
                <input type="password" name="password" class="sk-input" placeholder="Enter password to confirm" required>
                <button type="submit" class="sk-btn-warning">Deactivate My Account</button>
            </form>
            
            <a href="profile.php" class="sk-btn-cancel">Changed my mind, go back</a>
        </div>
    </div>
</body>
</html>