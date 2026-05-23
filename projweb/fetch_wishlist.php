<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);  // Return empty array if not logged in
    exit;
}

$user_id = $_SESSION['user_id']; // Get user ID from session
$sql = "SELECT p.id, p.name, p.price, p.image_url 
        FROM wishlist w 
        JOIN products p ON w.product_id = p.id 
        WHERE w.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$wishlist = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($wishlist); // Return products as JSON
?>
