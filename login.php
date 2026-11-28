<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);

if(empty($email) || empty($password)){
    die("All fields required");
}

/* FETCH USER */
$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows !== 1){
    die("User not found");
}

$user = $result->fetch_assoc();

/* OPTIONAL EMAIL VERIFICATION */
if(isset($user['is_verified']) && $user['is_verified'] == 0){
    die("Account not verified. Check your email.");
}

/* ACCOUNT LOCK CHECK */
if(!empty($user['lock_until']) && strtotime($user['lock_until']) > time()){
    die("Account locked until ".$user['lock_until']);
}

/* PASSWORD VERIFY */
if(password_verify($password, $user['password'])){

    // --- NEW DEACTIVATION CHECK ---
    if (isset($user['account_status']) && $user['account_status'] === 'deactivated') {
        die("Your account is deactivated. Please contact support to reactivate.");
    }
    // ------------------------------

    // RESET FAILED ATTEMPTS
    $stmt2 = $conn->prepare("UPDATE users SET failed_attempts=0, lock_until=NULL WHERE id=?");
    $stmt2->bind_param("i", $user['id']);
    $stmt2->execute();

    session_regenerate_id(true);

    unset($_SESSION['admin_id'], $_SESSION['admin_email']);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['name'] = $user['name'] ?? '';
    $_SESSION['role'] = $user['role'];

    header("Location: home.php");
    exit();

} else {

    // WRONG PASSWORD
    $failed = $user['failed_attempts'] + 1;
    $lockUntil = NULL;

    if($failed >= 5){
        $lockUntil = date("Y-m-d H:i:s", strtotime("+15 minutes"));
        $stmt3 = $conn->prepare("UPDATE users SET failed_attempts=?, lock_until=? WHERE id=?");
        $stmt3->bind_param("isi", $failed, $lockUntil, $user['id']);
        $stmt3->execute();
        die("Too many failed attempts. Account locked for 15 minutes.");
    } else {
        $stmt3 = $conn->prepare("UPDATE users SET failed_attempts=? WHERE id=?");
        $stmt3->bind_param("ii", $failed, $user['id']);
        $stmt3->execute();
        die("Incorrect password. Attempt $failed of 5.");
    }
}
?>