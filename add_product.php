<?php
session_start();
include "db.php";

// Make sure an admin is doing this
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// PRG Pattern: Only process if it's a POST request
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    // Extract the ID of the admin currently logged in
    $admin_id = $_SESSION['admin_id']; 
    
    // 1. Gather Basic Inputs
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '0';
    $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : '0';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    // 2. Gather the new details (Only specification now)
    $specification = isset($_POST['specification']) ? trim($_POST['specification']) : '';

    // 3. Handle Subcategory Logic (Robust fix to catch the missing subcategory bug)
    $subcategory = "";
    if (isset($_POST['subcategory']) && trim($_POST['subcategory']) !== "") {
        // Catches standard single-dropdown setups
        $subcategory = trim($_POST['subcategory']);
    } elseif (strtolower($category) === "bracelets" && isset($_POST['subcategory_bracelets'])) {
        // Catches explicitly named bracelet dropdowns
        $subcategory = trim($_POST['subcategory_bracelets']);
    } elseif (strpos(strtolower($category), "phone") !== false && isset($_POST['subcategory_phone'])) {
        // Catches explicitly named phone charm dropdowns
        $subcategory = trim($_POST['subcategory_phone']);
    }

    // 4. Handle the Image Upload
    $image_name = "no-image.png"; // Default fallback
    if(isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK){
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        $file_name = $_FILES['image']['name'];
        $file_tmp = $_FILES['image']['tmp_name'];
        
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if(in_array($file_ext, $allowed_extensions)){
            // Create a unique name to prevent overwriting
            $new_image_name = "prod_" . time() . "_" . rand(1000, 9999) . "." . $file_ext;
            $upload_path = "PICS/" . $new_image_name;
            
            if(move_uploaded_file($file_tmp, $upload_path)){
                $image_name = $new_image_name;
            }
        } else {
            // PRG Redirect: Stop processing if they uploaded a weird file format
            header("Location: admin_dashboard.php?error=invalid_image_format");
            exit();
        }
    }

    // 5. Insert into Database 
    $query = "INSERT INTO products (admin_id, name, category, subcategory, price, quantity, description, image, specification) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    
    // Error check for prepare (PRG REDIRECT)
    if (!$stmt) {
        header("Location: admin_dashboard.php?error=db_prepare_fail");
        exit();
    }

    // Binding 9 variables
    $stmt->bind_param("sssssssss", $admin_id, $name, $category, $subcategory, $price, $quantity, $description, $image_name, $specification);
    
    // 6. Execute and check for failures (PRG REDIRECT)
    if (!$stmt->execute()) {
        header("Location: admin_dashboard.php?error=db_execute_fail");
        exit();
    }
    
    // 7. PRG Redirect: Success!
    header("Location: admin_dashboard.php?success=product_added");
    exit();

} else {
    // PRG Redirect: Kick out stray GET requests
    header("Location: admin_dashboard.php");
    exit();
}
?>