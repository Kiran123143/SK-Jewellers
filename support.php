<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
$name = $_SESSION['name'] ?? '';
$email = $_SESSION['email'] ?? '';
$type = $_GET['type'] ?? '';

// Check if we should hide the navbar
$hide_nav = (isset($_GET['nav']) && $_GET['nav'] == 'hide');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Support | SK Jewellers</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            margin: 0; 
            min-height: 100vh; 
            background-image: url('login-bg.jpg'); /* Matches your index.php */
            background-size: cover; 
            background-position: center;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center; /* Centers the box vertically */
            justify-content: center;
        }
        .support-card { 
            background: rgba(255, 255, 255, 0.96); 
            padding: 40px; 
            border-radius: 22px; 
            max-width: 500px; 
            width: 90%;
            box-shadow: 0 25px 60px rgba(0,0,0,0.18); 
            border-top: 4px solid #C9A45C; 
            animation: scaleIn 0.4s ease forwards;
        }
        @keyframes scaleIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
        
        .support-card h2 { font-family: 'Cormorant Garamond', serif; text-align: center; font-size: 32px; margin-bottom: 25px; }
        .sk-input, .sk-textarea { width: 100%; padding: 12px; margin: 10px 0; border-radius: 10px; border: 1px solid #ddd; box-sizing: border-box; font-family: inherit; }
        .sk-textarea { height: 100px; resize: none; }
        .sk-btn { width: 100%; padding: 14px; background: #C9A45C; border: none; border-radius: 30px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .sk-btn:hover { background: #B71C1C; color: white; transform: scale(1.02); }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

    <?php if(!$hide_nav) include 'navbar.php'; ?>

    <div class="support-card">
        <h2>Support Center</h2>
        <form action="process_support.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            <input type="text" name="name" class="sk-input" placeholder="Your Name" value="<?php echo $name; ?>" required>
            <input type="email" name="email" class="sk-input" placeholder="Your Email" value="<?php echo $email; ?>" required>
            <select name="subject" class="sk-input">
                <option value="Account Activation" <?php if($type=='activation') echo 'selected'; ?>>Account Activation</option>
                <option value="Order Help">Order Help</option>
                <option value="Other">Other</option>
            </select>
            <textarea name="message" class="sk-textarea" placeholder="How can we help?" required></textarea>
            <button type="submit" class="sk-btn">Send Message</button>
        </form>
        
        <?php if($hide_nav): ?>
            <a href="index.php" class="back-link">← Back to Login</a>
        <?php endif; ?>
    </div>

</body>
</html>