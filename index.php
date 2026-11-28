<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Handcrafted Jewelry - Auth</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ==========================================
   GLOBAL STYLES
========================================== */
body {
    margin: 0;
    min-height: 100vh;
    background-image: url('login-bg.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    font-family: 'Poppins', sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* ===== BRAND & HERO TEXT ===== */
.brand {
    text-align: center;
    animation: fadeUp 1s ease forwards;
    margin-top: -80px; 
}

.brand h1 {
    font-size: clamp(40px, 6vw, 64px); 
    font-weight: 700;
    margin: 0;
    color: #2E2E2E;
    font-family: 'Cormorant Garamond', serif;
    text-transform: uppercase;
    letter-spacing: 4px;
}

.brand p {
    font-size: 18px;
    margin-top: 10px;
    color: #5A4A42;
    letter-spacing: 1px;
}

.hero-text {
    text-align: center;
    opacity: 0;
    animation: fadeUp 1s ease forwards;
    animation-delay: 0.3s;
    margin-top: 40px;
}

.hero-text h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(24px, 4vw, 38px);
    color: #2E2E2E;
    margin: 0 0 10px 0;
}

.hero-text p {
    font-size: 16px;
    color: #6B5E57;
    margin: 0;
}

/* ===== ACTION BUTTONS (TOP RIGHT) ===== */
.action-buttons {
    position: fixed;
    top: 25px;
    right: 30px;
    z-index: 100;
}

.action-buttons button {
    padding: 10px 30px;
    font-size: 15px;
    background: #C9A45C;
    color: #ffffff;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 600;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(201,164,92,0.3);
}

.action-buttons button:hover {
    background: #B71C1C;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(183,28,28,0.3);
}

/* ===== AUTH MODAL CONTAINERS ===== */
.container {
    background: rgba(255, 255, 255, 0.92);
    padding: 40px 35px;
    width: 90%;
    max-width: 380px; 
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.5);
    
    display: none; 
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.9);
    z-index: 1000;
    animation: modalPop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}

.container h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 32px;
    color: #2E2E2E;
    margin-top: 0;
    margin-bottom: 25px;
    text-align: center;
}

/* Input Fields */
input {
    width: 100%;
    padding: 14px 15px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
    background: #fdfdfd;
    font-size: 14px;
    font-family: 'Poppins', sans-serif;
    outline: none;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

input:focus {
    border-color: #C9A45C;
    box-shadow: 0 0 0 3px rgba(201, 164, 92, 0.15);
}

/* Container Buttons */
.container button {
    width: 100%;
    padding: 14px;
    background: #2E2E2E;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 15px;
    font-size: 15px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.container button:hover {
    background: #C9A45C;
}

/* Links & Text */
.container a {
    color: #C9A45C;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s;
}

.container a:hover {
    color: #B71C1C;
}

.container p {
    font-size: 13px;
    text-align: center;
    color: #666;
    margin-top: 15px;
}

/* Close Button */
.close-btn {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 28px;
    cursor: pointer;
    color: #aaa;
    line-height: 1;
    transition: color 0.2s;
}

.close-btn:hover {
    color: #B71C1C;
}

/* Success Message */
.success-msg {
    color: #2E7D32; 
    background: #E8F5E9; 
    padding: 10px; 
    border-radius: 8px; 
    margin-bottom: 15px; 
    font-size: 13px; 
    text-align: center; 
    border: 1px solid #C3E6CB;
}

/* ===== ANIMATIONS ===== */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes modalPop {
    to { opacity: 1; transform: translate(-50%, -50%) scale(1); }
}

#pageFade {
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: #000;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.6s ease;
    z-index: 99999;
}
#pageFade.active { opacity: 0.5; }
</style>
</head>

<body>

<div class="main">
    <div class="brand">
        <h1>Handcrafted Jewelry</h1>
        <p>Elegance • Tradition • Beauty</p>
    </div>

    <div class="hero-text">
        <h2>Discover Timeless Handcrafted Jewelry</h2>
        <p>Elegant designs inspired by tradition & beauty</p>
    </div>

    <div class="action-buttons">
        <button onclick="openLogin()">Login</button>
    </div>

    <div class="container" id="loginBox">
        <span class="close-btn" onclick="closeBoxes()">×</span>

        <h2>User Login</h2>

        <?php if(isset($_GET['login_error'])): ?>
            <div style="color: #B71C1C; margin-bottom: 10px; text-align: center; font-size: 14px; font-weight: 600;">
                <?php echo htmlspecialchars($_GET['login_error']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['support_success'])): ?>
            <div class="success-msg">
                <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($_GET['support_success']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" autocomplete="off">
            <input type="email" name="email" autocomplete="off" required placeholder="Email">
            <input type="password" name="password" autocomplete="new-password" required placeholder="Password">
            <button type="submit">Login</button>
        </form>

        <p style="margin-top:15px;">
            <a href="forgot.php">Forgot Password?</a>
        </p>

        <p style="margin-top:15px;">
            Don't have an account?
            <a href="#" onclick="openSignup()">Signup</a>
        </p>

        <hr style="margin:20px 0; border: 0; border-top: 1px solid #ddd;">

        <p style="font-size:13px; color: #666; text-align: center; margin-top: 10px;">
            Account Deactivated? 
            <a href="support.php?type=activation&nav=hide" style="color: #C9A45C; font-weight: 600;">Contact Support to Reactivate</a>
        </p>

        <p style="font-size:14px; margin-top: 10px;">
            Admin?
            <a href="#" onclick="openAdmin()">Login here</a>
        </p>
    </div>

    <div class="container" id="adminBox" style="display: none;">
        <span class="close-btn" onclick="closeBoxes()">×</span>

        <h2>Admin Login</h2>

        <form method="POST" action="admin_login.php" autocomplete="off">
            <input type="email" name="email" autocomplete="off" required placeholder="Admin Email">
            <input type="password" name="password" autocomplete="new-password" required placeholder="Password">
            <button type="submit">Login</button>
        </form>

        <p style="margin-top:15px;">
            <a href="forgot.php">Forgot Password?</a>
        </p>

        <hr style="margin:20px 0; border: 0; border-top: 1px solid #ddd;">

        <p style="font-size:14px; margin-top: 10px;">
            Not an Admin?
            <a href="#" onclick="openLogin()">User Login</a>
        </p>
    </div>

    <div class="container" id="signupBox" style="display: none;">
        <span class="close-btn" onclick="closeBoxes()">×</span>

        <h2>Sign Up</h2>

        <form method="POST" action="signup.php">
            <input type="text" name="name" required placeholder="Full Name">
            <input type="email" name="email" required placeholder="Email">
            <input type="password" name="password" required placeholder="Create Password">
            <button type="submit">Sign Up</button>
        </form>

        <p style="margin-top:15px;">
            Already have an account?
            <a href="#" onclick="openLogin()">Login</a>
        </p>
    </div>

</div> <div id="pageFade"></div>

<script>
function openLogin() {
    document.getElementById("loginBox").style.display = "block";
    document.getElementById("signupBox").style.display = "none";
    document.getElementById("adminBox").style.display = "none";
    
    // Clear inputs
    const inputs = document.querySelectorAll('#loginBox input');
    inputs.forEach(input => input.value = '');
}

function openSignup() {
    document.getElementById("signupBox").style.display = "block";
    document.getElementById("loginBox").style.display = "none";
    document.getElementById("adminBox").style.display = "none";
    
    // Clear inputs
    const inputs = document.querySelectorAll('#signupBox input');
    inputs.forEach(input => input.value = '');
}

function openAdmin() {
    document.getElementById("adminBox").style.display = "block";
    document.getElementById("loginBox").style.display = "none";
    document.getElementById("signupBox").style.display = "none";
    
    // Clear inputs
    const inputs = document.querySelectorAll('#adminBox input');
    inputs.forEach(input => input.value = '');
}

function closeBoxes(){
    document.getElementById("loginBox").style.display = "none";
    document.getElementById("signupBox").style.display = "none";
    document.getElementById("adminBox").style.display = "none";
}

function fadeLogin(){
    document.getElementById("pageFade").classList.add("active");
}

// Auto-open login box if redirected with messages
window.addEventListener('DOMContentLoaded', (event) => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('login_error') || urlParams.has('support_success')) {
        openLogin();
    }
});

// --- FORM LEVEL VALIDATION FOR SIGNUP ---
document.addEventListener('DOMContentLoaded', function() {
    const signupForm = document.querySelector('#signupBox form');

    if (signupForm) {
        signupForm.addEventListener('submit', function(event) {
            
            const passwordInput = signupForm.querySelector('input[name="password"]');
            if (!passwordInput) return;

            const passValue = passwordInput.value;
            
            const hasLetter = /[a-zA-Z]/.test(passValue);
            const hasNumber = /[0-9]/.test(passValue);
            const hasSpecial = /[\W_]/.test(passValue); 
            
            if (passValue.length < 8) {
                event.preventDefault(); 
                alert("Your password must be at least 8 characters long.");
                return;
            }

            if (!hasLetter || !hasNumber || !hasSpecial) {
                event.preventDefault(); 
                alert("For your security, your password must include a combination of alphabets, numbers, and special characters.");
                return;
            }
        });
    }
});
</script>

</body>
</html>