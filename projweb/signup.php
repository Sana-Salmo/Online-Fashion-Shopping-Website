<?php
// Start the session
session_start();


require 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if the username or email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Username or email already exists
        $_SESSION['signup_error'] = "Username or email already exists. Please log in.";
        header("Location: acount.php");
        exit();
    } else {
        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert the user data into the database
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);

        if ($stmt->execute()) {
            // Redirect to the home page after successful signup
            $_SESSION['signup_success'] = "Account created successfully. Please log in.";
            header("Location: acount.php");
            exit();
        } else {
            $_SESSION['signup_error'] = "An error occurred. Please try again later.";
            header("Location: acount.php");
            exit();
        }
    }

    $stmt->close();
} else {
    echo "No form data received.";
}


?>