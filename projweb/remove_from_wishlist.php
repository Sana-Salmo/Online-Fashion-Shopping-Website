<?php

session_start();  // Start session to access user_id from session
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User is not logged in']);
    exit;
}

$user_id = $_SESSION['user_id']; // Get user ID from session
$data = json_decode(file_get_contents("php://input"));
$product_id = $data->product_id;

// Prepare and execute the query to delete from wishlist
$sql = "DELETE FROM wishlist WHERE product_id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $product_id, $user_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to remove item']);
}

$stmt->close();
$conn->close();
?>

