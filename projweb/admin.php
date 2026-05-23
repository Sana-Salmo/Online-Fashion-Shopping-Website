<?php
session_start();

// Ensure only admin can access the page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: acount.php");
    exit();
}

require 'db.php';

// Handle adding a new product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $imageName = $_FILES['image']['name'];
        $uploadDir = 'uploads/';
        $imagePath = $uploadDir . time() . '_' . $imageName;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($imageTmpPath, $imagePath)) {
            $stmt = $conn->prepare("INSERT INTO products (name, price, description, image_url, category, stock) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sdsssi", $name, $price, $description, $imagePath, $category, $stock);
            $stmt->execute();
        }
    }
}

// Handle deleting a product
if (isset($_GET['delete_id'])) {
    $productId = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

// Handle editing a product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    $productId = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $imageName = $_FILES['image']['name'];
        $uploadDir = 'uploads/';
        $imagePath = $uploadDir . time() . '_' . $imageName;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        move_uploaded_file($imageTmpPath, $imagePath);
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, description = ?, image_url = ?, category = ?, stock = ? WHERE id = ?");
        $stmt->bind_param("sdsssii", $name, $price, $description, $imagePath, $category, $stock, $productId);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, description = ?, category = ?, stock = ? WHERE id = ?");
        $stmt->bind_param("sdssii", $name, $price, $description, $category, $stock, $productId);
    }
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

// Fetch all products
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Products</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body {
            margin: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .container {
            max-width: 800px;
            margin: auto;
        }
        .product-table {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin - Manage Products</h2>

        <!-- Add Product Form -->
        <form method="POST" enctype="multipart/form-data">
            <h3>Add New Product</h3>
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="category">Category:</label>
                <select class="form-control" id="category" name="category" required>
                    <option value="man">Man</option>
                    <option value="woman">Woman</option>
                    <option value="kids">Kids</option>
                    <option value="accessories">Accessories</option>
                    <option value="sale">Sale</option>
                    <option value="shoes">Shoes</option>
                </select>
            </div>
            <div class="form-group">
                <label for="stock">Stock Quantity:</label>
                <input type="number" class="form-control" id="stock" name="stock" required>
            </div>
            <div class="form-group">
                <label for="image">Product Image:</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
            </div>
            <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
        </form>

        <!-- Product List -->
        <h3>Existing Products</h3>
        <table class="table table-bordered product-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td>$<?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo ucfirst($row['category']); ?></td>
                        <td><?php echo $row['stock']; ?></td>
                        <td><img src="<?php echo $row['image_url']; ?>" alt="<?php echo $row['name']; ?>" style="width: 50px; height: auto;"></td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?delete_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
