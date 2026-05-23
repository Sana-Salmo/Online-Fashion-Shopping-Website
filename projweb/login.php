<?php

session_start();
require 'db.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];  // Email entered by the user
    $password = $_POST['password']; // Password entered by the user

    // Fetch user data from the database
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Store user info in the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: home.html"); // Redirect for regular users
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Incorrect password."; // Set error message
            header("Location: acount.php"); // Redirect back to login form
            exit();
        }
    } else {
        $_SESSION['login_error'] = "No user found with that email address."; // Set error message
        header("Location: acount.php"); // Redirect back to login form
        exit();
    }
}

?>



