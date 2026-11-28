<?php
session_start();
include "db.php";

// -----------------------------
// Security Check
// -----------------------------
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// -----------------------------
// Validate Inputs
// -----------------------------
if(!isset($_GET['product_id']) || !isset($_GET['order_id'])){
    die("Invalid request. Product or Order ID missing.");
}

$product_id = intval($_GET['product_id']);
$order_id = intval($_GET['order_id']);

// NEW: Catch the rating passed from orders.php (defaults to 0 if they didn't click a star)
$selected_rating = isset($_GET['rating']) ? intval($_GET['rating']) : 0;

// -----------------------------
// Fetch Product Details
// -----------------------------
$stmt = $conn->prepare("SELECT name, image, description FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Product not found.");
}
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Review Product</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ----------------------------
Matching Existing SK Jewellers Theme
---------------------------- */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-image: url('login-bg.jpg'); 
    background-size: cover;
    background-position: center;
    min-height: 100vh;
}

.page-title {
    text-align: center;
    margin-top: 120px; 
    font-family: 'Cormorant Garamond', serif;
    font-size: 50px;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: #222;
}

/* ----------------------------
Review Card (White Box)
---------------------------- */
.review-card {
    width: 600px;
    margin: 40px auto;
    background: white;
    border-radius: 30px;
    padding: 40px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    position: relative;
    box-sizing: border-box;
}

/* Header & Close Icon */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.card-header h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 30px;
    margin: 0;
    font-weight: 600;
}

.close-btn {
    font-size: 22px;
    color: #333;
    text-decoration: none;
    cursor: pointer;
}

/* ----------------------------
Product Info Section
---------------------------- */
.product-info {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
}

.product-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 15px;
    border: 1px solid #ddd;
}

.product-details {
    flex: 1;
}

.product-name {
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 5px;
}

.product-desc {
    font-size: 13px;
    color: #777;
    margin: 0;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 3; 
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* ----------------------------
Form Elements
---------------------------- */
.form-group {
    margin-top: 25px;
}

.form-label {
    font-weight: 600;
    font-size: 15px;
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

/* Star Rating */
.star-rating {
    display: flex;
    gap: 8px;
    flex-direction: row-reverse; 
    justify-content: flex-end;
}

.star-rating input {
    display: none;
}

.star-rating label {
    font-size: 28px;
    color: #ddd;
    cursor: pointer;
    transition: 0.2s;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #FFD700; 
}

/* Photo Upload Box */
.photo-upload-container {
    display: flex;
    gap: 15px;
    margin-top: 10px;
}

.upload-box {
    width: 100%;
    height: 120px;
    border: 2px dashed #bbb;
    border-radius: 15px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    color: #777;
    transition: 0.3s;
    background: #fcfcfc;
    position: relative; 
    overflow: hidden;
}

.upload-box:hover {
    border-color: #333;
    background: #f5f5f5;
}

.upload-box i.fa-camera {
    font-size: 32px;
    margin-bottom: 10px;
}

.upload-box span {
    font-size: 14px;
    font-weight: 500;
}

#image-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: none; 
}

.remove-photo-btn {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(0, 0, 0, 0.6);
    color: white;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: none; 
    justify-content: center;
    align-items: center;
    cursor: pointer;
    z-index: 10;
    transition: 0.2s;
}

.remove-photo-btn:hover {
    background: #B71C1C; 
    transform: scale(1.1);
}

/* Textarea */
.instruction-text {
    font-size: 13px;
    color: #666;
    line-height: 1.6;
    margin-top: -5px;
    margin-bottom: 15px;
}

.text-area {
    width: 100%;
    height: 180px;
    border: 1px solid #ddd;
    border-radius: 15px;
    padding: 15px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    box-sizing: border-box;
    resize: none;
    background: #fcfcfc;
}

.text-area:focus {
    outline: none;
    border-color: #aaa;
}

.char-count {
    text-align: right;
    font-size: 12px;
    color: #888;
    margin-top: 5px;
}

/* Submit Button */
.submit-btn {
    margin-top: 40px;
    width: 100%;
    background: #C9A45C; 
    color: white;
    border: none;
    padding: 15px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 30px;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: #B71C1C; 
    transform: translateY(-2px);
}

.separator {
    border: none;
    border-top: 1px solid #eee;
    margin: 25px 0;
}
</style>
</head>
<body>

<?php include "navbar.php"; ?>

<h1 class="page-title">Rate the product</h1>

<div class="review-card">
    
    <div class="card-header">
        <h2>Review product</h2>
        <a href="orders.php" class="close-btn"><i class="fa-solid fa-xmark"></i></a>
    </div>

    <div class="product-info">
        <img class="product-image" src="PICS/<?php echo htmlspecialchars($product['image']); ?>" alt="Product">
        <div class="product-details">
            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
            <p class="product-desc"><?php echo htmlspecialchars($product['description']); ?></p>
        </div>
    </div>

    <hr class="separator">

    <form action="submit_review.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

        <div class="form-group">
            <div class="form-label">Overall Rating</div>
            <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5" <?php echo ($selected_rating == 5) ? 'checked' : ''; ?> required /><label for="star5" title="5 stars"><i class="fa-solid fa-star"></i></label>
                <input type="radio" id="star4" name="rating" value="4" <?php echo ($selected_rating == 4) ? 'checked' : ''; ?> /><label for="star4" title="4 stars"><i class="fa-solid fa-star"></i></label>
                <input type="radio" id="star3" name="rating" value="3" <?php echo ($selected_rating == 3) ? 'checked' : ''; ?> /><label for="star3" title="3 stars"><i class="fa-solid fa-star"></i></label>
                <input type="radio" id="star2" name="rating" value="2" <?php echo ($selected_rating == 2) ? 'checked' : ''; ?> /><label for="star2" title="2 stars"><i class="fa-solid fa-star"></i></label>
                <input type="radio" id="star1" name="rating" value="1" <?php echo ($selected_rating == 1) ? 'checked' : ''; ?> /><label for="star1" title="1 star"><i class="fa-solid fa-star"></i></label>
            </div>
        </div>

        <div class="form-group">
            <div class="form-label">Add photo</div>
            <div class="photo-upload-container">
                <input type="file" id="review-photo" name="review_photo" accept="image/*" style="display: none;">
                
                <div class="upload-box" id="upload-box" onclick="document.getElementById('review-photo').click();">
                    <i class="fa-solid fa-camera" id="upload-icon"></i>
                    <span id="upload-text">Click here</span>
                    <img id="image-preview" src="#" alt="Image Preview">
                    
                    <button type="button" class="remove-photo-btn" id="remove-photo-btn" onclick="removePhoto(event)">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="form-label">Write detailed review</div>
            <p class="instruction-text">
                (Max 500 characters, please provide your review on below aspects - <br>
                1. Material quality 2. Product weight 3. Quality consistency 4. Finish 5. Others)
            </p>
            <textarea name="review_text" class="text-area" id="review_text" maxlength="500" placeholder="Type your review here..."></textarea>
            <div class="char-count" id="char-count">0/500</div>
        </div>

        <button type="submit" class="submit-btn">SUBMIT</button>

    </form>
</div>

<script>
    // Character Counter Logic
    const textArea = document.getElementById('review_text');
    const charCount = document.getElementById('char-count');

    textArea.addEventListener('input', () => {
        const textLength = textArea.value.length;
        charCount.innerText = `${textLength}/500`;
    });

    // Image Preview & Remove Logic
    const photoInput = document.getElementById('review-photo');
    const imagePreview = document.getElementById('image-preview');
    const uploadIcon = document.getElementById('upload-icon');
    const uploadText = document.getElementById('upload-text');
    const removeBtn = document.getElementById('remove-photo-btn');

    photoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                removeBtn.style.display = 'flex';
                
                uploadIcon.style.display = 'none';
                uploadText.style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    });

    // Function to remove the photo
    function removePhoto(event) {
        event.stopPropagation(); 
        
        photoInput.value = ""; 
        
        imagePreview.src = "#";
        imagePreview.style.display = 'none';
        removeBtn.style.display = 'none';
        
        uploadIcon.style.display = 'block';
        uploadText.style.display = 'block';
    }
</script>

</body>
</html>