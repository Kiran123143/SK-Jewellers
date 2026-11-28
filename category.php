<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include "db.php";
include "navbar.php";

$category_slug = $_GET['name'] ?? '';

// Grab the user_id if logged in, otherwise default to 0
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

$slug_map = [
    'phone_charms_holder' => 'Holder Charms',
    'phone_charms_single' => 'Single Charm',
    'bracelets_clay'      => 'Bracelets Clay',
    'bracelets_gemstone'  => 'Bracelets Gemstone',
    'bracelets_glass'     => 'Bracelets Glass Beaded'
];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo ucwords(str_replace('_', ' ', $category_slug)); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background-image: url('login-bg.jpg'); background-size: cover; background-position: center; min-height: 100vh; }
        .page-title { text-align: center; margin-top: 100px; font-family: 'Cormorant Garamond', serif; font-size: 64px; letter-spacing: 6px; text-transform: uppercase; }

        .product-wrapper { width: calc(100vw - 150px); margin: 60px auto; display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; justify-items: center; }

        .category-item { width: 280px; position: relative; display: flex; flex-direction: column; align-items: center; background: white; border-radius: 30px; padding: 20px; box-shadow: 0 12px 30px rgba(0,0,0,0.15); transition: transform .3s ease; }
        .category-item:hover { transform: translateY(-10px) scale(1.03); }

        .product-image { width: 260px; height: 260px; object-fit: cover; border-radius: 20px; border: 2px solid #3a3a3a; }
        .category-title { font-family: 'Cormorant Garamond', serif; font-size: 22px; margin: 10px 0; text-align: center; }
        
        .sub-link { text-decoration: none; color: inherit; }

        .wishlist-heart {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.8);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            z-index: 10;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .wishlist-heart i { color: #B71C1C; font-size: 18px; transition: 0.2s; }
        .wishlist-heart:hover { transform: scale(1.2); background: white; }
        /* When liked, the heart stays filled and bold */
        .wishlist-heart.liked i { font-weight: 900; }

        .stats-badge {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(255, 255, 255, 0.95);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: #222;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            pointer-events: none; 
        }

        .description-box { text-align: center; max-width: 240px; margin-bottom: 10px; }
        .description { font-size: 13px; color: #666; line-height: 1.4; transition: 0.3s; margin: 0; }
        .short { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .more-btn { display: none; background: none; border: none; color: #B71C1C; cursor: pointer; font-size: 12px; font-weight: 600; margin-top: 5px; }

        .card-pricing-container {
            text-align: center;
            margin-bottom: 15px;
            width: 100%;
        }
        .card-mrp-row {
            font-size: 13px;
            color: #888;
            margin-bottom: 2px;
        }
        .card-price {
            font-size: 22px;
            color: #222;
            font-weight: 700;
        }
        .card-savings {
            color: #388e3c;
            font-size: 12px;
            font-weight: 600;
        }

        .button-group { display: flex; gap: 10px; width: 100%; justify-content: center; }
        .add-cart { background: #2E2E2E; color: white; border: none; padding: 10px 15px; border-radius: 25px; cursor: pointer; font-weight: 600; font-size: 12px; }
        .buy-now { background: #8B5E3C; color: white; border: none; padding: 10px 15px; border-radius: 25px; cursor: pointer; font-weight: 600; font-size: 12px; }
        
        .no-results { grid-column: 1 / -1; text-align: center; padding: 50px; font-family: 'Cormorant Garamond', serif; font-size: 32px; }
    </style>
</head>
<body>

<?php
if($category_slug === 'bracelets'): ?>
    <h1 class="page-title">Bracelets</h1>
    <div class="product-wrapper">
        <a href="category.php?name=bracelets_clay" class="sub-link">
            <div class="category-item">
                <img src="PICS/bc (41).jpg" class="product-image">
                <h3 class="category-title">Clay Bracelets</h3>
            </div>
        </a>
        <a href="category.php?name=bracelets_gemstone" class="sub-link">
            <div class="category-item">
                <img src="PICS/bg (46).jpg" class="product-image">
                <h3 class="category-title">Gemstone Bracelets</h3>
            </div>
        </a>
        <a href="category.php?name=bracelets_glass" class="sub-link">
            <div class="category-item">
                <img src="PICS/bgm (48).jpg" class="product-image">
                <h3 class="category-title">Glass Beaded Bracelets</h3>
            </div>
        </a>
    </div>

<?php elseif($category_slug === 'phone_charms'): ?>
    <h1 class="page-title">Phone Charms</h1>
    <div class="product-wrapper">
        <a href="category.php?name=phone_charms_holder" class="sub-link">
            <div class="category-item">
                <img src="PICS/pc2 (40).jpg" class="product-image">
                <h3 class="category-title">Holder Charms</h3>
            </div>
        </a>
        <a href="category.php?name=phone_charms_single" class="sub-link">
            <div class="category-item">
                <img src="PICS/pc (43).jpg" class="product-image">
                <h3 class="category-title">Single Charms</h3>
            </div>
        </a>
    </div>

<?php else: 
    // ==========================================
    // UPDATED QUERY TO CHECK WISHLIST STATUS
    // ==========================================
    if(isset($slug_map[$category_slug])){
        $exact_match = $slug_map[$category_slug]; // e.g. "Bracelets Clay"
        $raw_slug = $category_slug; // e.g. "bracelets_clay"
        
        // Extract the core word (e.g., 'clay', 'gemstone') to catch any format
        $parts = explode('_', $category_slug);
        $wildcard_match = '%' . end($parts) . '%'; 

        $stmt = $conn->prepare("
            SELECT p.*, 
                   (SELECT IFNULL(AVG(rating), 0) FROM reviews WHERE product_id = p.id) AS avg_rating,
                   (SELECT COUNT(id) FROM reviews WHERE product_id = p.id) AS review_count,
                   (SELECT COUNT(id) FROM wishlist WHERE product_id = p.id AND user_id = ?) AS in_wishlist
            FROM products p 
            WHERE TRIM(p.subcategory) = ? 
               OR TRIM(p.subcategory) = ? 
               OR p.subcategory LIKE ?
        ");
        $stmt->bind_param("isss", $user_id, $exact_match, $raw_slug, $wildcard_match);
        
    } else {
        $search_val = str_replace('_', ' ', $category_slug);
        $wildcard_cat = '%' . $search_val . '%';
        
        $stmt = $conn->prepare("
            SELECT p.*, 
                   (SELECT IFNULL(AVG(rating), 0) FROM reviews WHERE product_id = p.id) AS avg_rating,
                   (SELECT COUNT(id) FROM reviews WHERE product_id = p.id) AS review_count,
                   (SELECT COUNT(id) FROM wishlist WHERE product_id = p.id AND user_id = ?) AS in_wishlist
            FROM products p 
            WHERE TRIM(p.category) = ? 
               OR p.category LIKE ?
        ");
        $stmt->bind_param("iss", $user_id, $search_val, $wildcard_cat);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
?>
    <h1 class="page-title"><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $category_slug))); ?></h1>
    
    <div class="product-wrapper">
        <?php 
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()): 
                $in_stock = ($row['quantity'] > 0);
                
                // Check if product is in wishlist
                $is_wished = ($row['in_wishlist'] > 0);
                
                // MATH FOR PRICING
                $discount_pct = 15 + ($row['id'] % 25); 
                $selling_price = $row['price'];
                $mrp = round($selling_price / (1 - ($discount_pct / 100)));
                $savings = $mrp - $selling_price;
        ?>
                <div class="category-item">
                    <div class="wishlist-heart <?php echo $is_wished ? 'liked' : ''; ?>" onclick="toggleWishlist(<?php echo $row['id']; ?>, this)">
                        <i class="<?php echo $is_wished ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                    </div>

                    <a href="product_details.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; width: 100%;">
                        
                        <div style="position: relative;">
                            <img class="product-image" src="PICS/<?php echo htmlspecialchars($row['image']); ?>" onerror="this.src='PICS/no-image.png';">
                            
                            <div class="stats-badge">
                                <?php echo $row['avg_rating'] > 0 ? number_format($row['avg_rating'], 1) : 'New'; ?> 
                                <i class="fa-solid fa-star" style="color: #FFD700; font-size: 10px;"></i> 
                                <span style="color: #ccc;">|</span> 
                                <?php echo $row['review_count']; ?>
                            </div>
                        </div>

                        <h3 class="category-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                    </a>
                    
                    <div class="description-box">
                        <p class="description short desc-text" id="desc<?php echo $row['id']; ?>">
                            <?php echo htmlspecialchars($row['description']); ?>
                        </p>
                        <button class="more-btn" id="btn<?php echo $row['id']; ?>" onclick="toggleDesc(<?php echo $row['id']; ?>)">More...</button>
                    </div>

                    <div class="card-pricing-container">
                        <div class="card-mrp-row">
                            <del>₹<?php echo number_format($mrp, 2); ?></del> 
                            <span style="color: #388e3c; font-weight: 700; margin-left: 5px;"><?php echo $discount_pct; ?>% off</span>
                        </div>
                        <div class="card-price">₹<?php echo number_format($selling_price, 2); ?></div>
                        <div class="card-savings">Save ₹<?php echo number_format($savings, 2); ?>!</div>
                    </div>

                    <?php if($in_stock): ?>
                        <div class="button-group">
                            <form action="add_to_cart.php" method="POST"><input type="hidden" name="product_id" value="<?php echo $row['id']; ?>"><button class="add-cart">Add to Cart</button></form>
                            <form action="buy_now.php" method="POST"><input type="hidden" name="product_id" value="<?php echo $row['id']; ?>"><button class="buy-now">Buy Now</button></form>
                        </div>
                    <?php else: ?>
                        <button style="background:#9e9e9e; color:white; border:none; padding:12px 30px; border-radius:25px; cursor:not-allowed;" disabled>Out of Stock</button>
                    <?php endif; ?>
                </div>
            <?php endwhile; 
        } else {
            echo '<div class="no-results" style="grid-column: 1 / -1; text-align: center; padding: 50px; font-family: \'Cormorant Garamond\', serif; font-size: 32px;">No products found in this category.</div>';
        }
        ?>
    </div>
<?php endif; ?>

<script>
function toggleDesc(id){
    let desc = document.getElementById("desc" + id);
    let btn = document.getElementById("btn" + id);
    if(desc.classList.contains("short")){ 
        desc.classList.remove("short"); 
        btn.innerText = "Less...";
    } else { 
        desc.classList.add("short"); 
        btn.innerText = "More...";
    }
}

function toggleWishlist(productId, element) {
    fetch('add_to_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'login_required') {
            window.location.href = 'login.php';
        } else if (data.status === 'wishlist_full') {
            alert('Wishlist is full! You can only have up to 8 products.');
        } else {
            element.classList.toggle('liked');
            let icon = element.querySelector('i');
            icon.className = element.classList.contains('liked') ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
            
            let badge = document.getElementById('wishlist-badge');
            if(badge) {
                badge.innerText = data.new_count;
                badge.style.display = data.new_count > 0 ? 'flex' : 'none';
            }
        }
    });
}

document.querySelectorAll('form[action="add_to_cart.php"]').forEach(form => {
    form.onsubmit = function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        formData.append('ajax', '1'); 
        
        fetch('add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'login_required') {
                window.location.href = 'login.php';
            } else if(data.status === 'cart_full') {
                alert('Cart is full! You can only have up to 10 products.');
            } else {
                let badge = document.getElementById('cart-badge');
                if(badge) {
                    badge.innerText = data.new_count;
                    badge.style.display = 'flex';
                }
                
                let btn = this.querySelector('button');
                let originalText = btn.innerText;
                btn.innerText = "Added!";
                setTimeout(() => btn.innerText = originalText, 1500);
            }
        });
    };
});

document.addEventListener("DOMContentLoaded", function() {
    let descriptions = document.querySelectorAll('.desc-text');
    descriptions.forEach(function(desc) {
        let id = desc.id.replace('desc', '');
        let btn = document.getElementById('btn' + id);
        if (desc.scrollHeight > desc.clientHeight) {
            btn.style.display = "inline-block";
        }
    });
});
</script>
</body>
</html>