<?php
session_start();
include "db.php";

if(!isset($_GET['id'])){
    header("Location: home.php");
    exit();
}

$product_id = intval($_GET['id']);

// 1. Fetch the product from the database
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Product not found");
}

$product = $result->fetch_assoc();

// --- PRICING & DISCOUNT LOGIC ---
$selling_price = $product['price'];
$discount_pct = 15 + ($product['id'] % 25); 
$mrp = round($selling_price / (1 - ($discount_pct / 100)));
$savings = $mrp - $selling_price;

// 2. Fetch all reviews for this product
$rev_stmt = $conn->prepare("
    SELECT r.*, u.name AS user_name 
    FROM reviews r 
    LEFT JOIN users u ON r.user_id = u.id 
    WHERE r.product_id = ? 
    ORDER BY r.created_at DESC
");
$rev_stmt->bind_param("i", $product_id);
$rev_stmt->execute();
$reviews_result = $rev_stmt->get_result();

$reviews = [];
$total_stars = 0;

while($row = $reviews_result->fetch_assoc()){
    $reviews[] = $row;
    $total_stars += $row['rating'];
}

$review_count = count($reviews);
$avg_rating = $review_count > 0 ? round($total_stars / $review_count, 1) : 0;

// --- PARSE SPECIFICATIONS FOR GRID LAYOUT ---
$specs_array = [];
if (!empty($product['specification'])) {
    $lines = explode("\n", $product['specification']);
    foreach ($lines as $line) {
        $parts = explode(":", $line, 2); 
        if (count($parts) == 2) {
            $specs_array[trim($parts[0])] = trim($parts[1]);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($product['name']); ?> - SK Jewellers</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ----------------------------
Matching SK Jewellers Theme
---------------------------- */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-image: url('login-bg.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    min-height: 100vh;
}

.product-container {
    max-width: 1100px;
    height: 750px; 
    max-height: 85vh; 
    margin: 120px auto 60px auto; 
    background: white;
    border-radius: 30px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    display: flex;
    overflow: hidden; 
}

.image-section {
    flex: 1;
    padding: 40px;
    display: flex;
    justify-content: center;
    align-items: center; 
    background: #fdfdfd;
    border-right: 1px solid #eee;
}

.product-image {
    width: 100%;
    max-width: 450px;
    height: auto;
    object-fit: cover;
    border-radius: 20px;
    border: 2px solid #333;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.info-section {
    flex: 1;
    padding: 50px 40px;
    display: flex;
    flex-direction: column;
    overflow-y: auto; 
}

.info-section::-webkit-scrollbar { width: 8px; }
.info-section::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; margin: 20px 0; }
.info-section::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
.info-section::-webkit-scrollbar-thumb:hover { background: #C9A45C; }

.product-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 42px;
    font-weight: 700;
    color: #222;
    margin: 0 0 10px 0;
    line-height: 1.1;
}

.pricing-wrapper { margin-bottom: 25px; }
.mrp-price { font-size: 18px; color: #888; text-decoration: line-through; margin-right: 10px; }
.product-price { font-size: 32px; font-weight: 600; color: #222; margin-right: 12px; }
.discount-pct { font-size: 20px; font-weight: 700; color: #388e3c; }
.savings-text { font-size: 14px; font-weight: 600; color: #388e3c; margin-top: 4px; }

.action-buttons { display: flex; gap: 15px; margin-bottom: 40px; }
.add-cart-btn { flex: 1; background: white; color: #2E2E2E; border: 2px solid #2E2E2E; padding: 15px; border-radius: 30px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
.add-cart-btn:hover { background: #f5f5f5; }
.buy-now-btn { flex: 1; background: #C9A45C; color: white; border: none; padding: 15px; border-radius: 30px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
.buy-now-btn:hover { background: #B71C1C; }

/* ----------------------------
Accordions & Tabs
---------------------------- */
.all-details-container { border-top: 1px solid #eee; margin-top: auto; }
.details-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; cursor: pointer; font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 600; color: #222; }
.details-header i { font-size: 18px; color: #777; transition: transform 0.3s ease; }
.details-header.active i { transform: rotate(180deg); }
.details-body { display: none; padding-bottom: 20px; }

.tab-container { display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; }
.tab-btn { padding: 8px 18px; border-radius: 20px; border: 1px solid #ddd; background: white; color: #555; cursor: pointer; font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 500; transition: 0.2s; }
.tab-btn.active { background: #2E2E2E; color: white; border-color: #2E2E2E; }
.tab-content { display: none; animation: fadeIn 0.3s ease; }
.tab-content.active { display: block; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

/* ----------------------------
Flipkart-Style Specifications Grid
---------------------------- */
.specs-title { 
    font-size: 18px; 
    font-weight: 600; 
    margin-bottom: 20px; 
    color: #222; 
}
.specs-grid { 
    display: grid; 
    grid-template-columns: 1fr 1fr; 
    column-gap: 40px; 
    row-gap: 0; 
}
.spec-item { 
    display: flex; 
    flex-direction: column; 
    padding-bottom: 12px;
    margin-bottom: 12px;
    border-bottom: 1px solid #f0f0f0; 
}
.spec-item.full-width {
    grid-column: 1 / -1; 
}
.spec-label { 
    font-size: 13px; 
    color: #888; 
    margin-bottom: 4px; 
}
.spec-value { 
    font-size: 15px; 
    color: #222; 
    font-weight: 400; 
    line-height: 1.4;
}

/* Review Styles */
.review-summary { display: flex; align-items: center; gap: 15px; margin-bottom: 25px; }
.avg-badge { background: #388e3c; color: white; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 18px; display: flex; align-items: center; gap: 5px; }
.avg-badge i { font-size: 14px; }
.total-ratings-text { color: #777; font-size: 14px; }
.review-card { border-top: 1px solid #eee; padding: 20px 0; }
.review-header { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
.star-badge { background: #388e3c; color: white; padding: 2px 8px; border-radius: 5px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 4px; }
.star-badge i { font-size: 10px; }
.reviewer-name { font-weight: 600; font-size: 14px; color: #222; }
.review-date { font-size: 12px; color: #999; margin-left: auto; }
.review-text { font-size: 14px; color: #444; line-height: 1.5; margin: 0 0 15px 0; }
.review-photo { width: 90px; height: 90px; object-fit: cover; border-radius: 12px; border: 1px solid #ddd; transition: 0.3s; cursor: pointer; }
.review-photo:hover { transform: scale(1.05); }

.raw-text { font-size: 14px; color: #555; line-height: 1.6; }

@media (max-width: 900px) {
    .product-container { flex-direction: column; height: auto; max-height: none; }
    .image-section { border-right: none; border-bottom: 1px solid #eee; }
    .action-buttons { flex-direction: column; }
    .info-section { overflow-y: visible; }
    .specs-grid { grid-template-columns: 1fr; } 
}
</style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="product-container">
    
    <div class="image-section">
        <img class="product-image" src="PICS/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
    </div>

    <div class="info-section">
        
        <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
        
        <div class="pricing-wrapper">
            <div>
                <span class="mrp-price">₹<?php echo number_format($mrp, 2); ?></span>
                <span class="product-price">₹<?php echo number_format($selling_price, 2); ?></span>
                <span class="discount-pct"><?php echo $discount_pct; ?>% OFF</span>
            </div>
            <div class="savings-text">
                <i class="fa-solid fa-tag"></i> You save ₹<?php echo number_format($savings, 2); ?>!
            </div>
        </div>

        <div class="action-buttons">
            <?php if($product['quantity'] > 0): ?>
                <form action="add_to_cart.php" method="POST" style="flex: 1; display: flex;">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="add-cart-btn">Add to cart</button>
                </form>
                <form action="checkout.php" method="POST" style="flex: 1; display: flex;">
                    <input type="hidden" name="direct_buy_product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="buy-now-btn">Buy at ₹<?php echo number_format($product['price'], 0); ?></button>
                </form>
            <?php else: ?>
                <button class="add-cart-btn" style="background: #999; border-color: #999; color: white; cursor: not-allowed; width: 100%;" disabled>Out of Stock</button>
            <?php endif; ?>
        </div>

        <div class="all-details-container">
            <div class="details-header" onclick="toggleAccordion('details-body', 'details-icon', this)">
                <span>All details</span>
                <i class="fa-solid fa-chevron-down" id="details-icon"></i>
            </div>
            
            <div class="details-body" id="details-body">
                <div class="tab-container">
                    <button class="tab-btn active" onclick="switchTab('showcase', this)">Showcase</button>
                    <button class="tab-btn" onclick="switchTab('specifications', this)">Specifications</button>
                    <button class="tab-btn" onclick="switchTab('manufacturer', this)">Manufacturer info</button>
                </div>

                <div class="tab-content active" id="showcase">
                    <p class="raw-text"><?php echo !empty($product['description']) ? nl2br(htmlspecialchars($product['description'])) : "Experience the elegance of SK Jewellers."; ?></p>
                </div>

                <div class="tab-content" id="specifications">
                    <div class="specs-title">General</div>
                    
                    <div class="specs-grid">
                        <div class="spec-item">
                            <span class="spec-label">Brand</span>
                            <span class="spec-value">SK Jewellers</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Category</span>
                            <span class="spec-value"><?php echo htmlspecialchars(ucfirst($product['category'] ?? 'Jewellery')); ?></span>
                        </div>
                        
                        <?php 
                        if (!empty($specs_array)) {
                            foreach ($specs_array as $label => $val) {
                                $span_class = (strlen($val) > 40) ? 'full-width' : '';
                                
                                echo '<div class="spec-item ' . $span_class . '">';
                                echo '<span class="spec-label">' . htmlspecialchars($label) . '</span>';
                                echo '<span class="spec-value">' . htmlspecialchars($val) . '</span>';
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="tab-content" id="manufacturer">
                    <div class="specs-grid">
                        <div class="spec-item">
                            <span class="spec-label">Generic Name</span>
                            <span class="spec-value">Handcrafted Jewellery</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Country of Origin</span>
                            <span class="spec-value">India</span>
                        </div>
                        <div class="spec-item full-width">
                            <span class="spec-label">Name and Address of the Manufacturer</span>
                            <span class="spec-value">SK JEWELLERS, #664, Ajamalppa Layout, 2nd A Main Road, Kacharakanahalli, Bengaluru, Karnataka - 560084</span>
                        </div>
                        <div class="spec-item full-width">
                            <span class="spec-label">Name and Address of the Packer</span>
                            <span class="spec-value">SK JEWELLERS, #664, Ajamalppa Layout, 2nd A Main Road, Kacharakanahalli, Bengaluru, Karnataka - 560084</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="all-details-container" style="border-bottom: 1px solid #eee;">
            <div class="details-header" onclick="toggleAccordion('reviews-body', 'reviews-icon', this)">
                <span>Ratings and reviews</span>
                <i class="fa-solid fa-chevron-down" id="reviews-icon"></i>
            </div>
            
            <div class="details-body" id="reviews-body">
                <?php if($review_count > 0): ?>
                    <div class="review-summary">
                        <div class="avg-badge"><?php echo $avg_rating; ?> <i class="fa-solid fa-star"></i></div>
                        <div class="total-ratings-text">based on <?php echo $review_count; ?> ratings</div>
                    </div>

                    <div class="reviews-list">
                        <?php foreach($reviews as $rev): ?>
                            <div class="review-card">
                                <div class="review-header">
                                    <div class="star-badge"><?php echo $rev['rating']; ?> <i class="fa-solid fa-star"></i></div>
                                    <div class="reviewer-name"><?php echo htmlspecialchars($rev['user_name'] ?? 'Guest'); ?></div>
                                    <div class="review-date"><?php echo date("d M Y", strtotime($rev['created_at'])); ?></div>
                                </div>
                                <p class="review-text"><?php echo nl2br(htmlspecialchars($rev['review_text'])); ?></p>
                                
                                <?php if(!empty($rev['photo'])): ?>
                                    <img src="PICS/<?php echo htmlspecialchars($rev['photo']); ?>" class="review-photo" alt="Customer Photo">
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="raw-text">No reviews yet. Purchase this item to be the first to review it!</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
function toggleAccordion(bodyId, iconId, headerElement) {
    let body = document.getElementById(bodyId);
    let icon = document.getElementById(iconId);
    
    if (body.style.display === "block") {
        body.style.display = "none";
        headerElement.classList.remove("active");
    } else {
        body.style.display = "block";
        headerElement.classList.add("active");
    }
}

function switchTab(tabId, element) {
    let buttons = document.querySelectorAll(".tab-btn");
    buttons.forEach(btn => btn.classList.remove("active"));
    element.classList.add("active");
    
    let contents = document.querySelectorAll(".tab-content");
    contents.forEach(content => content.classList.remove("active"));
    document.getElementById(tabId).classList.add("active");
}
</script>

</body>
</html>