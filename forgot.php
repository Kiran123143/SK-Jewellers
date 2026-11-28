<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body {
    margin: 0;
    min-height: 100vh;
    background-image: url('login-bg.jpg');   /* SAME AS LOGIN */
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
    width: 380px;
    border-radius: 22px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.18);
    text-align: center;
    animation: scaleIn 0.4s ease forwards;
}

/* Title */

h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 32px;
    margin-bottom: 25px;
}

/* Inputs */

input {
    width: 100%;
    padding: 14px 16px;
    margin: 12px 0;
    border-radius: 10px;
    border: 1px solid #E0D3CB;
    font-size: 15px;
    outline: none;
}

input:focus {
    border-color: #C9A45C;
}

/* Button */

button {
    width: 100%;
    padding: 14px;
    background: #C9A45C;
    color: #2E2E2E;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    margin-top: 20px;
    font-weight: 600;
    letter-spacing: 1px;
}

button:hover {
    transform: scale(1.04);
    box-shadow: 0 10px 25px rgba(201,164,92,0.4);
}

/* Link */

a {
    display: inline-block;
    margin-top: 20px;
    color: #C9A45C;
    text-decoration: none;
    font-weight: 500;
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

<h2>Forgot Password</h2>

<form method="POST" action="send_reset.php">
    <input type="email" name="email" placeholder="Enter your registered email" required>
    <button type="submit">Send Reset Link</button>
</form>

<a href="index.php">Back to Login</a>

</div>

</body>
</html>
