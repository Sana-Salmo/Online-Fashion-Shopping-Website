<?php
include 'db.php'; // Database connection

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get POST data
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

// Check if the product is already in the cart
$check_query = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
$check_query->bind_param("ii", $user_id, $product_id);
$check_query->execute();
$result = $check_query->get_result();

if ($result->num_rows > 0) {
    // If the product is already in the cart, update the quantity
    $update_query = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
    $update_query->bind_param("iii", $quantity, $user_id, $product_id);
    $update_query->execute();
} else {
    // Insert the new product into the cart
    $insert_query = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $insert_query->bind_param("iii", $user_id, $product_id, $quantity);
    $insert_query->execute();
}

echo json_encode(['status' => 'success', 'message' => 'Product added to cart']);
exit;
?>
