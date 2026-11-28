<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include "db.php";

$user_initial = 'U';
$cart_count = 0;
$wish_count = 0;

if(isset($_SESSION['user_id'])){
    $u_id = $_SESSION['user_id'];
    
    // Profile Initial
    $stmt = $conn->prepare("SELECT name FROM users WHERE id=?");
    $stmt->bind_param("i", $u_id);
    $stmt->execute();
    $userData = $stmt->get_result()->fetch_assoc();
    if($userData) $user_initial = strtoupper(substr($userData['name'], 0, 1));

    // Cart Count from Database
    $c_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM carts WHERE user_id = ?");
    $c_stmt->bind_param("i", $u_id);
    $c_stmt->execute();
    $cart_count = $c_stmt->get_result()->fetch_assoc()['total'];

    // Wishlist Count from Database
    $w_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
    $w_stmt->bind_param("i", $u_id);
    $w_stmt->execute();
    $wish_count = $w_stmt->get_result()->fetch_assoc()['total'];
}
?>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* ==========================================
       MASTER NAVBAR STYLES
    ========================================== */
    .main-navbar {
        display: flex;
        justify-content: space-between; 
        align-items: center; 
        padding: 25px 60px;
        background: #F5F1EC; /* Warm, Natural Cream */
        width: 100%;
        box-sizing: border-box;
        position: fixed; 
        top: 0; left: 0; z-index: 1000;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06); 
        border-bottom: 1px solid #E6DFD5; 
    }

    /* ===== BRAND LOGO ===== */
    .nav-logo-wrap {
        display: flex;
        align-items: center;
        gap: 15px; 
        text-decoration: none;
    }

    .nav-logo {
        width: 58px; 
        height: auto;
    }

    .nav-brand-text {
        font-family: 'Cormorant Garamond', serif;
        font-size: 28px; 
        font-weight: 700;
        letter-spacing: 4px; 
        color: #2E2E2E; 
        text-transform: uppercase;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.05); 
    }

    /* ===== SEARCH BAR MOVED TO LEFT ===== */
    .nav-center {
        flex: 1;
        display: flex;
        justify-content: flex-start; 
        padding-left: 50px; 
    }

    .search-box {
        width: 100%; 
        max-width: 600px; 
        display: flex; 
        background: #FFFFFF; 
        border: 1px solid #000000; /* Crisp Black Border */
        border-radius: 15px;
        padding: 12px 25px; 
        align-items: center;
        transition: border-color 0.3s ease;
    }

    .search-box:focus-within {
        border-color: #C9A45C; /* Keeps the gold highlight when active */
    }

    .search-box input {
        border: none; background: none; outline: none;
        padding: 0 15px; width: 100%; font-family: 'Poppins', sans-serif;
        font-size: 16px; 
        font-weight: 500;
        color: #2E2E2E;
    }

    .search-box i { color: #888; font-size: 20px; }

    /* ===== RIGHT ICONS ===== */
    .nav-right {
        display: flex;
        align-items: center;
        gap: 45px;
        justify-content: flex-end;
    }

    .nav-icon-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        color: #2E2E2E;
        transition: 0.3s;
        position: relative;
        cursor: pointer;
        background: none;
        border: none;
        padding: 0;
    }

    .nav-icon-link span { 
        font-family: 'Poppins', sans-serif;
        font-size: 13px; 
        font-weight: 600; 
        text-transform: capitalize;
        margin-top: 8px;
    }

    /* THE BLACK CIRCLE */
    .icon-circle {
        background-color: #2E2E2E; 
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex; 
        justify-content: center; 
        align-items: center;
        transition: 0.3s ease;
        position: relative; 
        padding: 0;
        margin: 0;
    }

    .icon-circle i, .icon-circle span.initial {
        color: #C9A45C; 
        font-size: 18px;
        line-height: 1;
        display: block;
        margin: 0;
        padding: 0;
    }

    .nav-icon-link:hover .icon-circle {
        background-color: #B71C1C; 
        transform: scale(1.1);
    }

    .nav-icon-link:hover .icon-circle i, 
    .nav-icon-link:hover .icon-circle span.initial,
    .nav-icon-link:hover span {
        color: white; 
    }

    /* RED COUNT BADGE */
    .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: #B71C1C;
        color: white;
        font-size: 10px;
        font-weight: 700;
        min-width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 2px solid #F5F1EC; 
        font-family: 'Poppins', sans-serif;
    }

    /* DROPDOWN */
    .profile-box {
        position: absolute;
        top: 80px; right: 0;
        background: white; padding: 20px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        width: 220px; display: none; z-index: 1001;
        text-align: left;
        border: 1px solid #E6DFD5;
    }
    .profile-box.active { display: block; }
    .profile-box a { display: block; padding: 12px 0; text-decoration: none; color: #2E2E2E; font-size: 15px; border-bottom: 1px solid #f1f1f1; transition: color 0.2s; }
    .profile-box a:hover { color: #C9A45C; }
</style>

<nav class="main-navbar">
    
    <a href="home.php" class="nav-logo-wrap">
        <img src="assets/sk-logo.png" class="nav-logo" alt="Logo">
        <span class="nav-brand-text">Jewellers</span>
    </a>

    <div class="nav-center">
        <form action="search.php" method="GET" class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="query" placeholder="Search for jewelry...">
        </form>
    </div>

    <div class="nav-right">
        <a href="home.php" class="nav-icon-link">
            <div class="icon-circle"><i class="fa-solid fa-house"></i></div>
            <span>Home</span>
        </a>

        <a href="support.php" class="nav-icon-link">
            <div class="icon-circle"><i class="fa-solid fa-headset"></i></div>
            <span>Support</span>
        </a>

        <a href="wishlist.php" class="nav-icon-link">
            <div class="icon-circle">
                <i class="fa-solid fa-heart"></i>
                <span class="badge" id="wishlist-badge" style="<?php echo ($wish_count > 0) ? '' : 'display:none;'; ?>"><?php echo $wish_count; ?></span>
            </div>
            <span>Wishlist</span>
        </a>

        <a href="orders.php" class="nav-icon-link">
            <div class="icon-circle"><i class="fa-solid fa-box-archive"></i></div>
            <span>Orders</span>
        </a>

        <a href="cart.php" class="nav-icon-link">
            <div class="icon-circle">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="badge" id="cart-badge" style="<?php echo ($cart_count > 0) ? '' : 'display:none;'; ?>"><?php echo $cart_count; ?></span>
            </div>
            <span>Cart</span>
        </a>

        <div style="position: relative;">
            <button class="nav-icon-link" onclick="toggleProfile(event)">
                <div class="icon-circle">
                    <span class="initial" style="font-weight:700;"><?php echo $user_initial; ?></span>
                </div>
                <span>Profile</span>
            </button>
            <div class="profile-box" id="profileBox">
    <p style="margin:0 0 5px 0; font-size: 13px; color: #888; font-weight: 600;">MY ACCOUNT</p>
    
    <a href="profile.php" class="nav-link">Profile</a>
    

    <?php if(isset($_SESSION['admin_id'])): ?>
        <a href="admin_dashboard.php" style="color: #C9A45C; font-weight: 600;">
            <i class="fa-solid fa-gauge-high"></i> Admin Dashboard
        </a>
    <?php endif; ?>

    <a href="logout.php" style="color: #B71C1C; border-bottom: none;">Logout</a>
</div>
        </div>
    </div>
</nav>

<script>
function toggleProfile(event) {
    event.stopPropagation();
    document.getElementById('profileBox').classList.toggle('active');
}
window.onclick = function(event) {
    var box = document.getElementById('profileBox');
    if (box && box.classList.contains('active')) {
        box.classList.remove('active');
    }
}
</script>

<div style="height: 120px;"></div>