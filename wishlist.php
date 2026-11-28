<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
include "db.php";
include "navbar.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT p.*,
           (SELECT IFNULL(AVG(rating), 0) FROM reviews WHERE product_id = p.id) AS avg_rating,
           (SELECT COUNT(id) FROM reviews WHERE product_id = p.id) AS review_count
    FROM products p 
    JOIN wishlist w ON p.id = w.product_id 
    WHERE w.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background-image: url('login-bg.jpg'); background-size: cover; min-height: 100vh; }
        .page-title { text-align: center; margin-top: 100px; font-family: 'Cormorant Garamond'; font-size: 50px; text-transform: uppercase; }
        .product-wrapper { width: calc(100vw - 150px); margin: 40px auto; display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; justify-items: center; }
        .category-item { width: 280px; position: relative; display: flex; flex-direction: column; align-items: center; background: white; border-radius: 30px; padding: 20px; box-shadow: 0 12px 30px rgba(0,0,0,0.15); transition: 0.3s; }
        .product-image { width: 260px; height: 260px; object-fit: cover; border-radius: 20px; border: 2px solid #3a3a3a; }
        .remove-wish { position: absolute; top: 15px; right: 15px; background: white; width: 35px; height: 35px; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; color: #B71C1C; z-index: 20; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .stats-badge { position: absolute; bottom: 12px; left: 12px; background: rgba(255, 255, 255, 0.95); padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; color: #222; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); pointer-events: none; }

        .product-desc { font-size: 13px; color: #777; text-align: center; margin-bottom: 10px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-desc.expanded { -webkit-line-clamp: unset; }
        .read-more-btn { font-size: 12px; color: #B71C1C; cursor: pointer; font-weight: 600; display: block; text-align: center; margin-bottom: 10px; }
        
        /* NEW PRICING CSS FOR CARDS */
        .card-pricing-container { text-align: center; margin-bottom: 15px; width: 100%; }
        .card-mrp-row { font-size: 13px; color: #888; margin-bottom: 2px; }
        .card-price { font-size: 22px; color: #222; font-weight: 700; }
        .card-savings { color: #388e3c; font-size: 12px; font-weight: 600; }

        .add-cart { background: #2E2E2E; color: white; border: none; padding: 10px 25px; border-radius: 25px; cursor: pointer; font-weight: 600; width: 100%; transition: 0.3s; }
        .add-cart:hover { background: #000; transform: translateY(-2px); }
        .no-items { grid-column: 1/-1; text-align: center; font-size: 24px; padding: 50px; background: rgba(255,255,255,0.8); border-radius: 20px; font-family: 'Cormorant Garamond', serif; }
    </style>
</head>
<body>
    <h1 class="page-title">My Wishlist</h1>
    <div class="product-wrapper">
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): 
                // MATH FOR PRICING
                $discount_pct = 15 + ($row['id'] % 25); 
                $selling_price = $row['price'];
                $mrp = round($selling_price / (1 - ($discount_pct / 100)));
                $savings = $mrp - $selling_price;
            ?>
                <div class="category-item">
                    <a href="remove_wish.php?id=<?php echo $row['id']; ?>" class="remove-wish"><i class="fa-solid fa-trash"></i></a>
                    
                    <a href="product_details.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; width: 100%;">
                        <div style="position: relative;">
                            <img class="product-image" src="PICS/<?php echo htmlspecialchars($row['image']); ?>">
                            
                            <div class="stats-badge">
                                <?php echo $row['avg_rating'] > 0 ? number_format($row['avg_rating'], 1) : 'New'; ?> 
                                <i class="fa-solid fa-star" style="color: #FFD700; font-size: 10px;"></i> 
                                <span style="color: #ccc;">|</span> 
                                <?php echo $row['review_count']; ?>
                            </div>
                        </div>

                        <h3 style="font-family:'Cormorant Garamond'; margin: 15px 0 5px 0; font-size: 24px; text-align: center;"><?php echo htmlspecialchars($row['name']); ?></h3>
                    </a>
                    
                    <div style="width: 100%;">
                        <p class="product-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                        <span class="read-more-btn" onclick="toggleDesc(this)">Read more</span>
                    </div>

                    <div class="card-pricing-container">
                        <div class="card-mrp-row">
                            <del>₹<?php echo number_format($mrp, 2); ?></del> 
                            <span style="color: #388e3c; font-weight: 700; margin-left: 5px;"><?php echo $discount_pct; ?>% off</span>
                        </div>
                        <div class="card-price">₹<?php echo number_format($selling_price, 2); ?></div>
                        <div class="card-savings">Save ₹<?php echo number_format($savings, 2); ?>!</div>
                    </div>
                    
                    <?php if($row['quantity'] > 0): ?>
                        <form action="add_to_cart.php" method="POST" style="width:100%;">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="from_wishlist" value="1"> 
                            <button type="submit" class="add-cart">Move to Cart</button>
                        </form>
                    <?php else: ?>
                        <button class="add-cart" style="background: #999; color: #fff; cursor: not-allowed;" disabled>
                            Out of Stock
                        </button>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-items">Your wishlist is empty. <br><a href="home.php" style="color:#B71C1C; font-size: 18px; text-decoration: none; font-family: 'Poppins', sans-serif;">Go Shopping</a></div>
        <?php endif; ?>
    </div>

    <script>
    function toggleDesc(btn) {
        var desc = btn.previousElementSibling;
        desc.classList.toggle('expanded');
        
        if (desc.classList.contains('expanded')) {
            btn.innerText = "Read less";
        } else {
            btn.innerText = "Read more";
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        var descriptions = document.querySelectorAll('.product-desc');
        descriptions.forEach(function(desc) {
            if(desc.scrollHeight <= desc.clientHeight) {
                desc.nextElementSibling.style.display = 'none'; 
            }
        });
    });
    </script>
</body>
</html>