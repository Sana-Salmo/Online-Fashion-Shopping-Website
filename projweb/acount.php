<?php
session_start();
$error = ''; 

// Check if there's an error message in the session
if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error']; 
    unset($_SESSION['login_error']);    
}


$signupError = '';
$signupSuccess = '';

// Check if there's an error or success message in the session
if (isset($_SESSION['signup_error'])) {
    $signupError = $_SESSION['signup_error'];
    unset($_SESSION['signup_error']); 
}

if (isset($_SESSION['signup_success'])) {
    $signupSuccess = $_SESSION['signup_success'];
    unset($_SESSION['signup_success']); 
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <title>Login / Signup</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Body Styles */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f8f8f8;
        }

        /* Main Container */
        .container {
            width: 400px;
            padding: 20px;
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        /* Logo */
        .logo {
            font-size: 32px;
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Form Title */
        h2 {
            font-size: 24px;
            color: #555;
            margin-bottom: 20px;
        }

        /* Form Group */
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            font-size: 14px;
            color: #555;
            margin-bottom: 5px;
            display: block;
        }

        /* Input Fields */
        .form-group input {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #333;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #333;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #555;
        }

        /* Toggle Link */
        .toggle-link {
            margin-top: 15px;
            display: block;
            color: #777;
            cursor: pointer;
            text-decoration: underline;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Logo -->
        <div class="logo"><i>S M R</i></div>
          

        <!-- Form Title -->
        <h2 id="form-title">Login</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="color: red; margin-bottom: 20px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
         <!-- Display Signup Messages -->
         <?php if (!empty($signupError)): ?>
            <div class="alert alert-danger" style="color: red; margin-bottom: 20px;">
                <?php echo htmlspecialchars($signupError); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($signupSuccess)): ?>
            <div class="alert alert-success" style="color: green; margin-bottom: 20px;">
                <?php echo htmlspecialchars($signupSuccess); ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="login-form" action="login.php" method="POST">
            <div class="form-group">
                <label for="login-email">Email:</label>
                <input type="email" id="login-email" name="email" required>
            </div>
            <div class="form-group">
                <label for="login-password">Password:</label>
                <input type="password" id="login-password" name="password" required>
            </div>
            <button type="submit" class="submit-btn">Login</button>
            <span class="toggle-link" onclick="toggleForms()">Don't have an account? Sign Up</span>
            
        </form>

        
        <!-- Sign-Up Form -->
        <form id="signup-form" action="signup.php" method="POST" style="display: none;">
            <div class="form-group">
                <label for="signup-username">Username:</label>
                <input type="text" id="signup-username" name="username" required>
            </div>
            <div class="form-group">
                <label for="signup-email">Email:</label>
                <input type="email" id="signup-email" name="email" required>
            </div>
            <div class="form-group">
                <label for="signup-password">Password:</label>
                <input type="password" id="signup-password" name="password" required>
            </div>
            <button type="submit" class="submit-btn">Sign Up</button>
            <span class="toggle-link" onclick="toggleForms()">Already have an account? Login</span>
        </form>
    </div>

    <script>
        function toggleForms() {
            const loginForm = document.getElementById('login-form');
            const signupForm = document.getElementById('signup-form');
            const formTitle = document.getElementById('form-title');

            if (loginForm.style.display === 'none') {
                loginForm.style.display = 'block';
                signupForm.style.display = 'none';
                formTitle.textContent = 'Login';
            } else {
                loginForm.style.display = 'none';
                signupForm.style.display = 'block';
                formTitle.textContent = 'Sign Up';
            }
        }

        
    </script>
</body>

</html>


<script>
    // Ensure this script runs after the DOM is fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        
        const productItems = document.querySelectorAll('.product-item');

        
        productItems.forEach(item => {
            item.addEventListener('click', function() {
               
                window.location.href = "cart.html"; // Change "cart.html" to your actual cart page URL
            });
        });
    });
</script>





