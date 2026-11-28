<?php
// ==========================================
// Admin Dashboard - Fully Restored & Updated
// ==========================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

// ------------------ ADMIN AUTH CHECK ------------------
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

$adminStmt = $conn->prepare("SELECT * FROM admin WHERE id = ?");
$adminStmt->bind_param("i", $_SESSION['admin_id']);
$adminStmt->execute();
$adminResult = $adminStmt->get_result();
$currentAdmin = $adminResult->fetch_assoc();
$admin_email = $currentAdmin['email'];

// ------------------ FETCH USERS ------------------
$userStmt = $conn->prepare("SELECT * FROM users ORDER BY id DESC");
$userStmt->execute();
$users_result = $userStmt->get_result();
$all_users = [];
while($row = $users_result->fetch_assoc()){
    $all_users[] = $row;
}

// ------------------ FETCH PRODUCTS ------------------
$productStmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
$productStmt->execute();
$products_result = $productStmt->get_result();
$all_products = [];
while($row = $products_result->fetch_assoc()){
    $all_products[] = $row;
}

// ------------------ FETCH ORDERS ------------------
$orderStmt = $conn->prepare("
    SELECT 
        orders.id AS order_id, 
        users.name AS user_name, 
        products.name AS product_name, 
        orders.quantity, 
        orders.price AS amount, 
        orders.order_status AS status,
        orders.order_date
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    LEFT JOIN products ON orders.product_id = products.id
    ORDER BY orders.id DESC
");
$orderStmt->execute();
$adminOrders = $orderStmt->get_result();

// ------------------ FETCH CATEGORIES ------------------
$catStmt = $conn->prepare("SELECT * FROM categories ORDER BY id DESC");
$catStmt->execute();
$categories_result = $catStmt->get_result();
$all_categories = [];
while($row = $categories_result->fetch_assoc()){
    $all_categories[] = $row;
}

// ------------------ FETCH REVIEWS ------------------
$revStmt = $conn->prepare("
    SELECT 
        reviews.*, 
        users.name AS user_name, 
        products.name AS product_name 
    FROM reviews
    LEFT JOIN users ON reviews.user_id = users.id
    LEFT JOIN products ON reviews.product_id = products.id
    ORDER BY reviews.created_at DESC
");
$revStmt->execute();
$reviews_result = $revStmt->get_result();
$all_reviews = [];
while($row = $reviews_result->fetch_assoc()){
    $all_reviews[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{ margin:0; font-family:'Poppins', sans-serif; background-image:url('login-bg.jpg'); background-size:cover; background-position:center; min-height:100vh; display:flex; justify-content:center; align-items:center; }
h1,h2,h3,h4,h5,h6{ font-family:'Cormorant Garamond', serif; }
.container{ background: rgba(255,255,255,0.96); padding: 50px; margin: 30px auto; border-radius: 22px; box-shadow:0 25px 60px rgba(0,0,0,.18); max-width: 1350px; width:90%; animation: scaleIn 0.4s ease forwards; }
@keyframes scaleIn { from { opacity:0; transform: scale(0.9); } to { opacity:1; transform: scale(1); } }

.tab{ display: inline-block; padding: 12px 28px; background: #C9A45C; color:#2E2E2E; cursor:pointer; margin-right:10px; margin-bottom: 10px; border-radius: 25px; font-weight:600; transition: all 0.25s ease; }
.tab:hover{ transform: scale(1.05); background:#B71C1C; color: white;}
.tab.active{ background:#2E2E2E; color:#fff; }

table{ width:100%; border-collapse:collapse; margin-top:20px; font-size: 14px; }
table th, table td{ border:1px solid #ccc; padding:10px; text-align:left; }
table th{ background:#C9A45C; color:#2E2E2E; font-weight: 600; }
table tr:nth-child(even){ background:#f3f3f3; }

button{ padding:8px 16px; border:none; border-radius:25px; background:#C9A45C; font-weight:600; cursor:pointer; transition: all 0.25s ease; color: #2E2E2E; }
button:hover{ transform: scale(1.05); background:#B71C1C; color:white; }

.bulk-delete-btn { background: #B71C1C !important; color: white !important; display: none; margin-bottom: 10px; }

.modal{ display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:9999; }
.modal-content{ background:white; padding:30px; border-radius:22px; max-width:500px; width:90%; position:relative; max-height: 90vh; overflow-y: auto; }
.modal-content::-webkit-scrollbar { width: 6px; }
.modal-content::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
.close-btn{ position:absolute; top:15px; right:20px; font-size:22px; cursor:pointer; color:#888; }
.close-btn:hover{ color:#D32F2F; }

.profile-icon{ position:fixed;top:20px;right:20px; background:#C9A45C;width:48px;height:48px; border-radius:50%;display:flex; justify-content:center;align-items:center; font-weight:700;cursor:pointer;z-index:999; color: #2E2E2E;}
.profile-box{ position:fixed;top:80px;right:20px; background:white;padding:25px;border-radius:18px; box-shadow:0 15px 40px rgba(0,0,0,.2);width:260px; display:none;animation:scaleIn .3s ease forwards;z-index:999; }
.profile-box h4{margin:0;font-weight:600;}
.profile-box a{display:block;margin-top:12px;text-decoration:none;color:#C9A45C;font-weight:600;}
.profile-box.active{ display:block; }

.form-field { width: 100%; margin-bottom: 12px; padding: 10px; border: 1px solid #ccc; border-radius: 8px; font-family: 'Poppins', sans-serif; box-sizing: border-box; }
</style>
</head>
<body>

<div class="profile-icon" id="profileToggle"><?php echo strtoupper(substr($admin_email,0,1)); ?></div>
<div class="profile-box" id="profileBox">
    <h4><?php echo htmlspecialchars($admin_email); ?></h4>
    <hr>
    <a href="admin_support.php" style="color: #2E2E2E;">Support Tickets</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="container">
<h1>Welcome, <?php echo htmlspecialchars($currentAdmin['fullname'] ?? 'Admin'); ?>!</h1>

<div>
    <span class="tab active" onclick="showTab('usersTab', this)">User Management</span>
    <span class="tab" onclick="showTab('productsTab', this)">Product Management</span>
    <span class="tab" onclick="showTab('stockTab', this)">Stock Management</span> 
    <span class="tab" onclick="showTab('ordersTab', this)">Order Management</span>
    <span class="tab" onclick="showTab('categoriesTab', this)">Category Management</span>
    <span class="tab" onclick="showTab('reviewsTab', this)">Review Management</span>
</div>

<div id="usersTab" class="tabContent" style="display:block;">
    <h2>User Status Management</h2>
    
    <form id="bulkDeleteUsersForm" method="POST" action="delete_multiple_users.php"></form>
    <button type="button" id="bulkDeleteUsersBtn" class="bulk-delete-btn" onclick="submitBulkAction('bulkDeleteUsersForm')">Delete Selected Users</button>
    
    <table>
        <tr>
            <th><input type="checkbox" id="selectAllUsers"></th>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach($all_users as $user): ?>
        <tr>
            <td><input type="checkbox" name="user_ids[]" value="<?php echo $user['id']; ?>" class="user-check" form="bulkDeleteUsersForm"></td>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['name'] ?? 'Unknown'); ?></td>
            <td><?php echo htmlspecialchars($user['email'] ?? 'Unknown'); ?></td>
            <td>
                <span style="padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px; text-transform: uppercase; 
                    <?php echo ($user['account_status'] ?? 'active') == 'active' ? 'background: #E8F5E9; color: #2E7D32;' : 'background: #FFEBEE; color: #C62828;'; ?>">
                    <?php echo ucfirst($user['account_status'] ?? 'active'); ?>
                </span>
            </td>
            <td>
                <form style="display:inline;" method="POST" action="update_user_status.php">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    <select name="status" style="padding: 5px; border-radius: 5px;">
                        <option value="active" <?php if(($user['account_status'] ?? 'active') == 'active') echo 'selected'; ?>>Activate</option>
                        <option value="deactivated" <?php if(($user['account_status'] ?? '') == 'deactivated') echo 'selected'; ?>>Deactivate</option>
                    </select>
                    <button type="submit">Update Status</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div id="productsTab" class="tabContent" style="display:none;">
    <h2>Product Management</h2>
    
    <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
        
        <button onclick="openModal('productModal')" style="margin: 0;">Add New Product</button>
        
        <form id="bulkDeleteProdForm" method="POST" action="delete_multiple_products.php"></form>
        <button type="button" id="bulkDeleteProdBtn" class="bulk-delete-btn" onclick="submitBulkAction('bulkDeleteProdForm')" style="margin: 0;">Delete Selected Products</button>
        
        <form action="bulk_upload.php" method="POST" enctype="multipart/form-data" style="display:flex; align-items: center; gap: 10px; background: #f8f8f8; padding: 5px 15px; border-radius: 25px; border: 1px solid #ccc; margin: 0;">
            <input type="file" name="csv_file" accept=".csv" required style="font-size: 12px;">
            <button type="submit" style="background: #2E2E2E; color: white; padding: 6px 15px; font-size: 12px; margin: 0;">Upload CSV</button>
        </form>
        
    </div>
    
    <table>
    
    <table>
        <tr><th><input type="checkbox" id="selectAllProd"></th><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Image</th><th>Actions</th></tr>
        <?php foreach($all_products as $product): ?>
        <tr>
            <td><input type="checkbox" name="product_ids[]" value="<?php echo $product['id']; ?>" class="prod-check" form="bulkDeleteProdForm"></td>
            <td><?php echo $product['id']; ?></td>
            <td><?php echo htmlspecialchars($product['name'] ?? 'Unnamed'); ?></td>
            <td><?php echo htmlspecialchars($product['category'] ?? 'None'); ?></td>
            <td>₹<?php echo $product['price'] ?? 0; ?></td>
            <td><img src="PICS/<?php echo htmlspecialchars($product['image']); ?>" width="50" style="border-radius:5px;" onerror="this.src='PICS/no-image.png'"></td>
            <td>
                <form style="display:inline;" method="POST" action="delete_product.php" onsubmit="return confirm('Delete this product?');">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div id="stockTab" class="tabContent" style="display:none;">
    <h2>Stock Management</h2>
    <table>
        <tr><th>ID</th><th>Product</th><th>Category</th><th>Current Stock</th><th>Update</th></tr>
        <?php foreach($all_products as $product): ?>
        <tr>
            <td><?php echo $product['id']; ?></td>
            <td><?php echo htmlspecialchars($product['name']); ?></td>
            <td><?php echo htmlspecialchars($product['category']); ?></td>
            <td>
                <?php $qty = $product['quantity'] ?? 0; $color = ($qty <= 5) ? '#F44336' : (($qty <= 15) ? '#FF9800' : '#4CAF50'); ?>
                <strong style="color:<?php echo $color; ?>;"><?php echo $qty; ?></strong>
            </td>
            <td>
                <form method="POST" action="update_stock.php" style="display:flex; gap:5px;">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="number" name="new_quantity" value="<?php echo $qty; ?>" min="0" style="width:60px;">
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div id="ordersTab" class="tabContent" style="display:none;">
    <h2>Order Management</h2>
    <table>
        <tr><th>Order ID</th><th>User</th><th>Product</th><th>Qty</th><th>Amount</th><th>Status</th></tr>
        <?php while($order = $adminOrders->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo $order['order_id']; ?></td>
            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
            <td><?php echo htmlspecialchars($order['product_name']); ?></td>
            <td><?php echo $order['quantity']; ?></td>
            <td>₹<?php echo $order['amount']; ?></td>
            <td>
                <form method="POST" action="update_order_status.php" style="display:flex; gap:5px;">
                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                    <select name="order_status">
                        <?php $statuses = ["Placed", "Confirmed", "Shipped", "Delivered", "Cancelled"];
                        foreach($statuses as $st) echo "<option value='$st' ".($st == ($order['status'] ?? '') ? 'selected' : '').">$st</option>"; ?>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div id="categoriesTab" class="tabContent" style="display:none;">
    <h2>Category Management</h2>
    <form method="POST" action="add_category.php" style="margin-bottom:20px; background:#f8f8f8; padding:15px; border-radius:12px;">
        <input type="text" name="category_name" placeholder="New Category" required class="form-field" style="width: auto;">
        <button type="submit">Add</button>
    </form>
    <table>
        <tr><th>ID</th><th>Name</th><th>Actions</th></tr>
        <?php foreach($all_categories as $cat): ?>
        <tr><td><?php echo $cat['id']; ?></td><td><?php echo htmlspecialchars($cat['name']); ?></td><td><button>Delete</button></td></tr>
        <?php endforeach; ?>
    </table>
</div>

<div id="reviewsTab" class="tabContent" style="display:none;">
    <h2>Review Management</h2>
    <table>
        <tr>
            <th>Date</th>
            <th>User</th>
            <th>Product</th>
            <th>Rating</th>
            <th>Review Text</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
        <?php foreach($all_reviews as $rev): ?>
        <tr>
            <td><?php echo date("d M Y", strtotime($rev['created_at'])); ?></td>
            <td><?php echo htmlspecialchars($rev['user_name'] ?? 'Unknown'); ?></td>
            <td><?php echo htmlspecialchars($rev['product_name'] ?? 'Unknown'); ?></td>
            <td><strong style="color: #FFD700;"><i class="fa-solid fa-star"></i> <?php echo $rev['rating']; ?>/5</strong></td>
            <td style="max-width: 300px;"><?php echo htmlspecialchars($rev['review_text']); ?></td>
            <td>
                <?php if(!empty($rev['photo'])): ?>
                    <a href="PICS/<?php echo htmlspecialchars($rev['photo']); ?>" target="_blank" style="color: #2874f0; text-decoration: none; font-weight: 600;">View Photo</a>
                <?php else: ?>
                    <span style="color: #999;">No Photo</span>
                <?php endif; ?>
            </td>
            <td>
                <form method="POST" action="delete_review.php" onsubmit="return confirm('Are you sure you want to delete this review?');">
                    <input type="hidden" name="review_id" value="<?php echo $rev['id']; ?>">
                    <button type="submit" style="background: #B71C1C; color: white; padding: 6px 12px; font-size: 12px;">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($all_reviews)): ?>
            <tr><td colspan="7" style="text-align: center; padding: 20px;">No reviews found yet.</td></tr>
        <?php endif; ?>
    </table>
</div>

<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('productModal')">&times;</span>
        <h2>Add Product</h2>
        <form method="POST" action="add_product.php" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required class="form-field">
            
            <select name="category" id="categorySelect" onchange="showSubcategories()" class="form-field">
                <option value="">Select Category</option>
                <?php foreach($all_categories as $cat) echo "<option value='".strtolower($cat['name'])."'>".$cat['name']."</option>"; ?>
            </select>

            <div id="braceletSubcategory" style="display:none;">
                <select name="subcategory_bracelets" class="form-field">
                    <option value="bracelets_clay">Bracelets Clay</option>
                    <option value="bracelets_gemstone">Bracelets Gemstone</option>
                    <option value="bracelets_glass">Bracelets Glass Beaded</option>
                </select>
            </div>

            <div id="phoneCharmsSubcategory" style="display:none;">
                <select name="subcategory_phone" class="form-field">
                    <option value="phone_charms_single">Single Charm</option>
                    <option value="phone_charms_holder">Holder Charms</option>
                </select>
            </div>

            <input type="number" step="0.01" name="price" placeholder="Price (₹)" required class="form-field">
            <input type="number" name="quantity" placeholder="Quantity" required class="form-field">
            
            <textarea name="description" placeholder="Main Description" class="form-field" style="height: 80px;"></textarea>
            
            <textarea name="specification" placeholder="Specifications (e.g. Brand: SK Jewellers, Material: Alloy)" class="form-field" style="height: 80px;"></textarea>
            
            
            <div style="margin-bottom: 15px;">
                <label style="font-size: 14px; font-weight: 600; color: #555;">Product Image:</label><br>
                <input type="file" name="image" required style="margin-top: 5px;">
            </div>

            <button type="submit" style="width:100%; padding: 12px; font-size: 16px;">Add Product</button>
        </form>
    </div>
</div>

</div>

<script>
function openModal(id){ 
    const modal = document.getElementById(id);
    if(modal) modal.style.display = 'flex';
}
function closeModal(id){ 
    const modal = document.getElementById(id);
    if(modal) modal.style.display = 'none';
}

function showTab(tabId, elem){
    var tabs = document.getElementsByClassName('tab');
    for(var i=0; i<tabs.length; i++) tabs[i].classList.remove('active'); 
    elem.classList.add('active');
    var contents = document.getElementsByClassName('tabContent');
    for(var j=0; j<contents.length; j++) contents[j].style.display='none'; 
    document.getElementById(tabId).style.display='block';
}

function setupBulkSelect(selectAllId, checkboxClass, btnId) {
    const selectAll = document.getElementById(selectAllId);
    const checkboxes = document.getElementsByClassName(checkboxClass);
    const btn = document.getElementById(btnId);
    if(!selectAll) return;
    selectAll.addEventListener('click', function() {
        for (let cb of checkboxes) cb.checked = this.checked;
        toggleBtn();
    });
    for (let cb of checkboxes) cb.addEventListener('click', toggleBtn);
    function toggleBtn() {
        let count = 0;
        for (let cb of checkboxes) if (cb.checked) count++;
        btn.style.display = (count > 0) ? 'inline-block' : 'none';
    }
}

document.addEventListener("DOMContentLoaded", function () {
    setupBulkSelect('selectAllUsers', 'user-check', 'bulkDeleteUsersBtn');
    setupBulkSelect('selectAllProd', 'prod-check', 'bulkDeleteProdBtn');
    const profileToggle = document.getElementById("profileToggle");
    const profileBox = document.getElementById("profileBox");
    if (profileToggle) profileToggle.addEventListener("click", (e) => { e.stopPropagation(); profileBox.classList.toggle("active"); });
    document.addEventListener("click", () => profileBox.classList.remove("active"));
});

function submitBulkAction(formId) {
    if (confirm('Delete selected?')) document.getElementById(formId).submit();
}

function showSubcategories(){
    let category = document.getElementById("categorySelect").value;
    let braceletBox = document.getElementById("braceletSubcategory");
    let phoneCharmsBox = document.getElementById("phoneCharmsSubcategory");
    braceletBox.style.display = "none";
    phoneCharmsBox.style.display = "none";
    
    if(category.toLowerCase() === "bracelets") braceletBox.style.display = "block"; 
    else if (category.toLowerCase().includes("phone")) phoneCharmsBox.style.display = "block";
}
</script>
</body>
</html>