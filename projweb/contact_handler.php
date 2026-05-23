<?php
require 'db.php'; // Include the database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $comment = $_POST['comment'];

    // Validate the data (basic validation)
    if (empty($name) || empty($email)) {
        echo "<script>alert('Name and Email are required.'); window.history.back();</script>";
        exit();
    }

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO contact (name, email, phone, comment) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $comment);

    if ($stmt->execute()) {
        echo "<script>
            alert('Thank you for contacting us!');
            window.location.href = 'home.html'; // Redirect to the contact page or another page
        </script>";
    } else {
        echo "<script>
            alert('An error occurred. Please try again.');
            window.history.back();
        </script>";
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}
?>
