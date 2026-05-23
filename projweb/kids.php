<?php
include 'db.php'; 

$category = 'kids'; // Adjust this if needed
$stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kids Clothing</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        .product-row {
            margin-top: 80px;
        }

        .navbar {
            margin-bottom: 50px;
            border-radius: 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .jumbotron {
            margin-bottom: 0;
            background-color: #e7e6e6;
            color: #101010;
        }

        footer {
            background-color: #f2f2f2;
            padding: 25px;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .panel-footer {
            font-style: italic;
            text-align: center;
        }

        .product-row {
            margin-bottom: 30px;
        }

        .product-row .panel {
            transition: transform 0.3s;
        }

        .product-row .panel:hover {
            transform: scale(1.05);
        }

        .navbar {
            margin-bottom: 50px;
            border-radius: 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .jumbotron {
            margin-bottom: 0;
        }

        footer {
            background-color: #f2f2f2;
            padding: 25px;

        }

        body {
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #333;
            padding: 10px;
            text-align: center;
        }

        header nav a {
            color: #fff;
            margin: 0 15px;
            text-decoration: none;
            padding: 10px;
        }

        .dropdown {
            position: relative;
            display: inline-block;
            padding: 0;
            margin: 0;
        }


        header nav a,
        .dropbtn {
            padding: 15px 15px;
            color: #fff;
            text-decoration: none;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #aaa6a6;
        }

        header nav a:link,
        header nav a:visited,
        header nav a:active,
        .dropbtn:link,
        .dropbtn:visited,
        .dropbtn:hover,

        header nav a:active,
        header nav a:focus,
        .dropbtn:active,
        .dropbtn:focus {
            color: #ece9e9;
        }

        .dropbtn:active {
            color: #a19f9f;
        }

        .panel-heading {
            text-align: center;
            font-weight: bold;
            background-color: #574d7e;
            color: white;
        }

        .panel-body img {
            border-radius: 8px;
        }

        .panel-footer {
            text-align: center;
            background-color: #f7f7f7;
        }

        .btn-danger,
        .btn-primary {
            margin: 5px;
        }

        body {
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #333;
            padding: 10px;
            text-align: center;
        }

        header nav a {
            color: #fff;
            margin: 0 15px;
            text-decoration: none;
            padding: 10px;
        }

        .footer {
            background-color: #333;
            padding: 70px 0;
        }

        .footer-col h4 {
            font-size: 18px;
            color: #ffffff;
            text-transform: capitalize;
            margin-bottom: 35px;
            font-weight: 500;
            position: relative;
        }

        .footer-col ul li a {
            font-size: 16px;
            text-transform: capitalize;
            color: #bbbbbb;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
        }

        .footer-col ul li a:hover {
            color: #ffffff;
            padding-left: 8px;
        }

        .footer-col .social-links a {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 40px;
            width: 40px;
            background-color: rgba(255, 255, 255, 0.2);
            margin: 0 10px 10px 0;
            border-radius: 50%;
            color: #ffffff;
            transition: all 0.5s ease;
        }

        .footer-col .social-links a:hover {
            color: #24262b;
            background-color: #ffffff;
        }

        .btn-danger {
            background-color: #ff6b6b;
            color: white;
            border: none;
        }

        .btn-danger:hover {
            background-color: #7c0a02;
        }

        .btn-primary {
            background-color: #4caf50;
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #008000;
        }

        .btn-danger,
        .btn-primary {
            margin: 5px;
            border-radius: 5px;
        }

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            line-height: 1.5;
            font-family: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container {
            max-width: 1170px;
            margin: auto;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
        }

        ul {
            list-style: none;
        }

        .footer {
            background-color: #333;
            padding: 7% 0;
        }

        .footer-col {
            width: 25%;
            padding: 0 15px;
        }

        .footer-col h4 {
            font-size: 18px;
            color: #ffffff;
            text-transform: capitalize;
            margin-bottom: 35px;
            font-weight: 500;
            position: relative;
        }

        .footer-col h4::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: -10px;
            background-color: #2c3e50;
            height: 2px;
            box-sizing: border-box;
            width: 50px;
        }

        .footer-col ul li:not(:last-child) {
            margin-bottom: 10px;
        }

        .footer-col ul li a {
            font-size: 16px;
            text-transform: capitalize;
            color: #ffffff;
            text-decoration: none;
            font-weight: 300;
            color: #bbbbbb;
            display: block;
            transition: all 0.3s ease;
        }

        .footer-col ul li a:hover {
            color: #ffffff;
            padding-left: 8px;
        }

        .footer-col .social-links a {
            display: inline-block;
            height: 40px;
            width: 40px;
            background-color: rgba(255, 255, 255, 0.2);
            margin: 0 10px 10px 0;
            text-align: center;
            line-height: 40px;
            border-radius: 50%;
            color: #ffffff;
            transition: all 0.5s ease;
        }

        .footer-col .social-links a:hover {
            color: #24262b;
            background-color: #ffffff;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-inverse">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#"><i>S M R</i></a>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
                <ul class="nav navbar-nav">
                    <li><a href="pag1.html">Home</a></li>
                    <li>
                        <div class="dropdown">
                            <a href="products.html" class="dropbtn">Products ▼</a>
                            <div class="dropdown-content">
                                <a href="man.php">Man</a>
                                <a href="woman.php">Woman</a>
                                <a href="kids.php">Kids</a>
                            </div>
                        </div>
                    </li>
                    <li><a href="aboutus.html">About Us</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="wishlist.html"><span class="glyphicon glyphicon-heart"></span> Wishlist</a></li>
                    <li><a href="acount.php"><span class="glyphicon glyphicon-user"></span> Your Account</a></li>
                    <li><a href="cart.html"><span class="glyphicon glyphicon-shopping-cart"></span> Cart</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Kids Products Section -->
    <div class="container">
        <h2 style="text-align: center; font-weight: bold; margin-bottom: 30px;">Kids Clothing</h2>
        <div class="row">
        <?php
            // Loop through the fetched products and display them
            while ($row = $result->fetch_assoc()) {
                echo '<div class="col-sm-4">';
                echo '  <div class="panel panel-man">';
                echo '      <div class="panel-heading">' . htmlspecialchars($row['name']) . ' - $' . htmlspecialchars($row['price']) . '</div>';
                echo '      <div class="panel-body">';
                echo '          <img src="' . htmlspecialchars($row['image_url']) . '" class="img-responsive" alt="' . htmlspecialchars($row['name']) . '">';
                echo '      </div>';
                echo '      <div class="panel-footer">';
                echo '          <button class="btn btn-danger" onclick="addToWishlist(' . $row['id'] . ', \'' . addslashes($row['name']) . '\', ' . addslashes($row['price']) . ', \'' . addslashes($row['image_url']) . '\')">❤ Wishlist</button>';

                //echo '          <button class="btn btn-danger" onclick="addToWishlist(\'' . htmlspecialchars($row['name']) . '\', ' . htmlspecialchars($row['price']) . ', \'' . htmlspecialchars($row['image_url']) . '\')">❤ Wishlist</button>';
                //echo '          <button class="btn btn-primary" onclick="addToCart(\'' . htmlspecialchars($row['name']) . '\', ' . htmlspecialchars($row['price']) . ', \'' . htmlspecialchars($row['image_url']) . '\')">Add to Cart</button>';
                echo '          <button class="btn btn-primary" onclick="addToCart(' . $row['id'] . ', \'' . addslashes($row['name']) . '\', ' . addslashes($row['price']) . ', \'' . addslashes($row['image_url']) . '\')">Add to Cart</button>';
                echo '      </div>';
                echo '  </div>';
                echo '</div>';
            }
            ?>
            <!-- Product 1 -->
            <!-- <div class="col-sm-4">
                <div class="panel panel-kids">
                    <div class="panel-heading">T-shirt - $20</div>
                    <div class="panel-body">
                        <img src="Tshirtk.jpg" class="img-responsive" style="width:100%" alt="T-shirt">
                    </div>
                    <div class="panel-footer">
                        <button class="btn btn-danger" onclick="addToWishlist('T-shirt', 20, 'Tshirtk.jpg')">❤
                            Wishlist</button>
                        <button class="btn btn-primary" onclick="addToCart('T-shirt ', 20, 'Tshirtk.jpg')">Add to
                            Cart</button>
                    </div>
                </div>
            </div> -->

            <!-- Product 2 -->
            <!-- <div class="col-sm-4">
                <div class="panel panel-kids">
                    <div class="panel-heading">Shoes - $40</div>
                    <div class="panel-body">
                        <img src="Shosesk.jpg" class="img-responsive" style="width:100%" alt="Shoes">
                    </div>
                    <div class="panel-footer">
                        <button class="btn btn-danger" onclick="addToWishlist('T-shirt', 20, 'Shosesk.jpg')">❤
                            Wishlist</button>
                        <button class="btn btn-primary" onclick="addToCart('Shoes ', 40, 'Shosesk.jpg')">Add to
                            Cart</button>
                    </div>
                </div>
            </div> -->

            <!-- Product 3 -->
            <!-- <div class="col-sm-4">
                <div class="panel panel-kids">
                    <div class="panel-heading">Pants - $30</div>
                    <div class="panel-body">
                        <img src="pantk.jpg" class="img-responsive" style="width:100%" alt="Pants">
                    </div>
                    <div class="panel-footer">
                        <button class="btn btn-danger" onclick="addToWishlist('Pants ', 30, 'pantk.jpg')">❤
                            Wishlist</button>
                        <button class="btn btn-primary" onclick="addToCart('Pants  ', 30, 'pantk.jpg')">Add to
                            Cart</button>
                    </div>
                </div> -->
                <div id="notification"
                    style="display: none; background-color: #090909; color: white; padding: 10px; position: fixed; bottom: 10px; left: 50%; transform: translateX(-50%); border-radius: 5px;">
                    Item has been added to your wishlist!
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="footer-col col-md-3">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="aboutus.html">About Us</a></li>
                        <li><a href="PrivacyPolicy.html">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="footer-col col-md-3">
                    <h4>Get Help</h4>
                    <ul>
                        <li><a href="InfoSMR.html">Information on SMR products</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col col-md-3">
                    <h4>Online Shop</h4>
                    <ul>
                        <li><a href="woman.php">Woman</a></li>
                        <li><a href="man.php">Man</a></li>
                        <li><a href="kids.php">Kids</a></li>
                    </ul>
                </div>
                <div class="footer-col col-md-3">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="https://www.instagram.com/smr.shopp?igsh=d2ZramZ1ZGxhYTEz&utm_source=qr"><i
                                class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>

</html>

<script>

function addToWishlist(productId, name, price, image) {
    // Check if the user is logged in (using localStorage as an example)
    let isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';

    if (!isLoggedIn) {
        alert('You need to log in before adding items to the wishlist.');
        window.location.href = 'acount.php'; // Redirect to the login page
        return;
    }

    // Send a POST request to the PHP backend
    fetch('add_to_wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded', // Ensure proper content type
        },
        body: `product_id=${productId}`, // Send the product ID
    })
    .then(response => response.json()) // Handle the response as JSON
    .then(data => {
        if (data.status === 'success') {
            var notification = document.getElementById('notification');
            notification.innerText = `${name} has been added to your wishlist!`;
            notification.style.display = 'block'; // Show the notification
            setTimeout(() => {
                notification.style.display = 'none'; // Hide it after 3 seconds
            }, 3000);
        } else {
            alert(data.message || 'Error adding to wishlist');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function removeFromWishlist(productId) {
    fetch('remove_from_wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            displayWishlist(); // Refresh the wishlist after successful removal
        } else {
            alert(data.message || 'Error removing from wishlist.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}



    function addToCart(productId, name, price, image) {
    let isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';

    if (!isLoggedIn) {
        alert('You need to log in before adding items to the cart.');
        window.location.href = 'acount.php';
        return;
    }

    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=1`,
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                var notification = document.getElementById('notification');
                notification.innerText = `${name} has been added to your cart!`;
                notification.style.display = 'block';

                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            } else {
                alert(data.message || 'Error adding to cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}
function removeFromCart(cartId) {
    fetch('remove_cart_item.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ cart_id: cartId }),
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCart(); // Refresh the cart after successful removal
            } else {
                alert(data.message || 'Error removing item from cart.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error removing item from cart.');
        });
}
</script>

</body>

</html>


</body>

</html>