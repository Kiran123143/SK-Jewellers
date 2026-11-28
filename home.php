<?php 
// Include the global navbar first
include "navbar.php"; 

// ==========================================
// SESSION & DB SETUP
// ==========================================
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include_once "db.php";

// Redirect to login if the user isn't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];

// ------------------ FETCH USER INFO ------------------
$stmt = $conn->prepare("SELECT name, email FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// ------------------ WELCOME MESSAGE LOGIC ------------------
$show_welcome = false;
if(!isset($_SESSION['has_seen_welcome'])){
    $show_welcome = true;
    $_SESSION['has_seen_welcome'] = true; 
}

// ------------------ FETCH CATEGORIES ------------------
$catStmt = $conn->prepare("SELECT * FROM categories ORDER BY id ASC");
$catStmt->execute();
$categories = $catStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Home - Sk Jewellers</title>

<style>
/* =========================
   GENERAL STYLES
========================= */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-image: url('login-bg.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    min-height: 100vh;
}

/* ================= HOME HERO BANNER ================= */
.home-container {
    width: calc(100vw - 150px);
    height: 650px; 
    margin: 0 auto; 
    border: 2px solid #000000;
    border-radius: 60px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    background-color: #000; 
}

/* ===== SLIDER BACKGROUNDS ===== */
.slider-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0; 
    transition: opacity 1s ease-in-out; 
    z-index: 0; 
}

.slider-bg.active {
    opacity: 1; 
}

/* ===== SLIDER ARROWS ===== */
.slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    color: rgba(255, 255, 255, 0.7);
    border: none;
    font-size: 40px; 
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
    text-shadow: 0 2px 10px rgba(0,0,0,0.5); 
    padding: 20px;
}

.slider-arrow:hover {
    color: #ffffff;
    transform: translateY(-50%) scale(1.15); 
}

.arrow-left {
    left: 20px;
}

.arrow-right {
    right: 20px;
}

/* ===== SLIDER DOTS (Pagination) ===== */
.slider-dots {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    z-index: 10;
}

.dot {
    width: 10px; 
    height: 10px; 
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.4);
    border: 2px solid rgba(0, 0, 0, 0.5);
    cursor: pointer;
    transition: 0.3s ease;
}

.dot.active {
    background-color: #FFFFFF; 
    border-color: #000000;
    transform: scale(1.3);
}

/* ================= CENTER HERO TEXT ================= */
.hero {
    position: absolute; 
    top: 60px; 
    left: 0;
    width: 100%; 
    z-index: 10; 
    text-align: center;
    color: #FFFFFF; 
}

.hero h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 50px; 
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 5px;
    color: #FFFFFF; 
    text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7), 0px 0px 20px rgba(0, 0, 0, 0.5); 
}

.hero p {
    font-size: 20px;
    letter-spacing: 1px;
    font-weight: 600;
    margin-top: 0;
    color: #FFFFFF; 
    text-shadow: 1px 1px 8px rgba(0, 0, 0, 0.7);
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-up-animation {
    animation: fadeUp 1s ease-out forwards;
}

/* ================= LUXURY SNAKE DIVIDER ================= */
.section-divider {
    width: calc(100vw - 150px);
    margin: 80px auto 50px auto;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 25px;
}

.section-divider h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 50px;
    letter-spacing: 8px;
    font-weight: 700;
    color: #000000;
    margin: 0;
    white-space: nowrap;
    text-transform: uppercase;
}

.snake-line {
    flex: 1;
    height: 40px;
}

.snake-line path {
    stroke: #C9A45C; 
    stroke-width: 4;   
    stroke-linecap: round;
}

/* ================= CATEGORIES SECTION ================= */
.categories-wrapper {
    width: calc(100vw - 150px); 
    margin: 0 auto 80px auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 70px; 
}

.category-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    text-decoration: none;
    width: 280px; 
}

.category-card {
    width: 280px;  
    height: 280px; 
    border-radius: 50%; 
    border: 3px solid #000000;
    background-color: #f4f4f4; 
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    transition: all 0.4s ease;
}

.category-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 24px;
    font-weight: 600;
    letter-spacing: 2px;
    color: #000000;
    margin: 0;
    transition: all 0.3s ease;
    text-transform: uppercase;
}

.category-item:hover .category-title {
    transform: translateY(-5px);
    color: #B71C1C; 
}
.category-item:hover .category-card {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    border-color: #C9A45C; 
}

/* ===== CATEGORY BACKGROUND IMAGES ===== */
.neckpieces { background-image: url('assets/categories/card_neckpiece.jpg'); }
.charms  { background-image: url('assets/categories/card_charms.jpg'); }
.earrings { background-image: url('assets/categories/card_earring.jpg'); }
.bracelets { background-image: url('assets/categories/card_bracelet.jpg'); }
.phone_charms { background-image: url('assets/categories/card_phone_charms.jpg'); }

</style>
</head>

<body>

<div class="home-container">

    <div class="slider-bg active" style="background-image: url('assets/slide1.jpg');"></div>
    <div class="slider-bg" style="background-image: url('assets/slide2.jpg');"></div>
    <div class="slider-bg" style="background-image: url('assets/slide3.jpg');"></div>
    <div class="slider-bg" style="background-image: url('assets/slide4.jpg');"></div>

    <button class="slider-arrow arrow-left" onclick="prevSlide()"><i class="fa-solid fa-chevron-left"></i></button>
    <button class="slider-arrow arrow-right" onclick="nextSlide(true)"><i class="fa-solid fa-chevron-right"></i></button>

    <?php if($show_welcome): ?>
        <div class="hero fade-up-animation" id="welcome-text">
            <h1>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
            <p>Let's find something beautiful today.</p>
        </div>
        
        <script>
            // Vanishing Welcome Text Logic
            setTimeout(() => {
                let welcome = document.getElementById('welcome-text');
                welcome.style.transition = 'opacity 1.5s ease';
                welcome.style.opacity = '0';
                setTimeout(() => {
                    welcome.style.display = 'none';
                }, 1500); 
            }, 3500); 
        </script>
    <?php endif; ?>

    <div class="slider-dots">
        <span class="dot active" onclick="goToSlide(0)"></span>
        <span class="dot" onclick="goToSlide(1)"></span>
        <span class="dot" onclick="goToSlide(2)"></span>
        <span class="dot" onclick="goToSlide(3)"></span>
    </div>

</div>
    
<div class="section-divider">
    <svg class="snake-line" viewBox="0 0 1200 60" preserveAspectRatio="none">
        <path d="M0,30 Q150,5 300,30 T600,30 T900,30 T1200,30" fill="none"/>
    </svg>
    <h2>Categories</h2>
    <svg class="snake-line" viewBox="0 0 1200 60" preserveAspectRatio="none">
        <path d="M0,30 Q150,55 300,30 T600,30 T900,30 T1200,30" fill="none"/>
    </svg>
</div>

<div class="categories-wrapper">
    <?php while($cat = $categories->fetch_assoc()): 
        $css_class = str_replace(' ', '_', strtolower(htmlspecialchars($cat['name'])));
    ?>
    <a href="category.php?name=<?php echo urlencode($css_class); ?>" class="category-item">
        <div class="category-card <?php echo $css_class; ?>"></div>
        <h3 class="category-title"><?php echo htmlspecialchars($cat['name']); ?></h3>
    </a>
    <?php endwhile; ?>
</div>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slider-bg');
    const dots = document.querySelectorAll('.dot');
    const totalSlides = slides.length;
    let slideInterval;

    function updateSlider() {
        slides.forEach((slide, index) => {
            slide.classList.remove('active');
            dots[index].classList.remove('active');
            
            if (index === currentSlide) {
                slide.classList.add('active');
                dots[index].classList.add('active');
            }
        });
    }

    // Move to the next slide
    function nextSlide(manual = false) {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSlider();
        if(manual) resetInterval();
    }

    // Move to the previous slide
    function prevSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateSlider();
        resetInterval();
    }

    // Jump to specific slide
    function goToSlide(index) {
        currentSlide = index;
        updateSlider();
        resetInterval(); 
    }

    // Reset the interval timer
    function resetInterval() {
        clearInterval(slideInterval);
        slideInterval = setInterval(() => nextSlide(false), 3000);
    }

    // Start the loop immediately
    slideInterval = setInterval(() => nextSlide(false), 3000);
</script>

</body>
</html>