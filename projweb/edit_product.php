<?php
session_start();

// Ensure only admin can access the page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: account.php");
    exit();
}

require 'db.php';

// Check if the product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$productId = $_GET['id'];

// Fetch product data for the given ID
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    // If no product found, redirect to admin page
    header("Location: admin.php");
    exit();
}

// Handle form submission to update the product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    // Handle image upload if a new image is provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $imageName = $_FILES['image']['name'];
        $uploadDir = 'uploads/';
        $imagePath = $uploadDir . time() . '_' . $imageName;

        // Create uploads directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Move uploaded file to the server directory
        move_uploaded_file($imageTmpPath, $imagePath);

        // Update product with the new image
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, description = ?, image_url = ?, category = ?, stock = ? WHERE id = ?");
        $stmt->bind_param("sdsssii", $name, $price, $description, $imagePath, $category, $stock, $productId);
    } else {
        // Update product without changing the image
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, description = ?, category = ?, stock = ? WHERE id = ?");
        $stmt->bind_param("sdssii", $name, $price, $description, $category, $stock, $productId);
    }

    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        $message = "<p style='color: red;'>Error updating the product: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body {
            margin: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Product</h2>

        <!-- Display success or error message -->
        <?php if (isset($message)) echo $message; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($product['price']); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="category">Category:</label>
                <select class="form-control" id="category" name="category" required>
                    <option value="man" <?php echo ($product['category'] === 'man') ? 'selected' : ''; ?>>Man</option>
                    <option value="woman" <?php echo ($product['category'] === 'woman') ? 'selected' : ''; ?>>Woman</option>
                    <option value="kids" <?php echo ($product['category'] === 'kids') ? 'selected' : ''; ?>>Kids</option>
                    <option value="accessories" <?php echo ($product['category'] === 'accessories') ? 'selected' : ''; ?>>Accessories</option>
                    <option value="sale" <?php echo ($product['category'] === 'sale') ? 'selected' : ''; ?>>Sale</option>
                    <option value="shoes" <?php echo ($product['category'] === 'shoes') ? 'selected' : ''; ?>>Shoes</option>
                </select>
            </div>
            <div class="form-group">
                <label for="stock">Stock Quantity:</label>
                <input type="number" class="form-control" id="stock" name="stock" value="<?php echo htmlspecialchars($product['stock']); ?>" required>
            </div>
            <div class="form-group">
                <label for="image">Product Image:</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <p>Current Image:</p>
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Current Image" style="width: 100px; height: auto;">
            </div>
            <button type="submit" name="edit_product" class="btn btn-success">Update Product</button>
        </form>
    </div>
</body>
</html>
