<?php
session_start();
include 'db.php'; // Include database connection file

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "You need to log in first."]);
    exit;
}

$user_id = $_SESSION['user_id'];  // Get user ID from session
$product_id = $_POST['product_id'];  // Get product ID from request

// Check if product is already in wishlist
$query = "SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Product already in wishlist."]);
} else {
    // Add product to wishlist
    $insert_query = "INSERT INTO wishlist (user_id, product_id, added_at) VALUES (?, ?, NOW())";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("ii", $user_id, $product_id);
    if ($insert_stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Product added to wishlist."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to add product to wishlist."]);
    }
}
?>
