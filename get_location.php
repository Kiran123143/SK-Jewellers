<?php
include "db.php";

// Set header to return JSON data
header('Content-Type: application/json');

if (isset($_GET['pincode'])) {
    $pincode = mysqli_real_escape_string($conn, trim($_GET['pincode']));
    
    // Fetch city and state from the master table we just populated
    $query = "SELECT city, state FROM pincodes_master WHERE pincode = '$pincode' LIMIT 1";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        // Return success with formatting (e.g., "MUMBAI" becomes "Mumbai")
        echo json_encode([
            'status' => 'success', 
            'city' => ucwords(strtolower($data['city'])), 
            'state' => ucwords(strtolower($data['state']))
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Pincode']);
    }
}
?>