# Online Fashion Shopping Website

This project is a full-stack online fashion shopping website developed for the CS2111 final project. The website allows general shoppers to browse fashion products across different categories, add items to the shopping cart or wishlist, register and log in, and interact with a simple e-commerce interface.

The project includes front-end pages for product browsing and user interaction, along with PHP back-end files connected to a MySQL database for managing users, products, cart items, wishlist records, and admin-related operations.

## Project Overview

The website is designed for general shoppers looking for fashion products such as clothing, accessories, and shoes. It includes multiple product categories, an interactive shopping cart, a wishlist feature, user authentication, and admin/user role management.

## Key Details

- **Course:** CS2111
- **Project Type:** Full-stack web development project
- **Topic:** Online shopping site
- **Tools and Technologies:** HTML, CSS, JavaScript, Bootstrap, PHP, MySQL
- **Total Pages:** 14 pages
- **Main Pages:** Home, About Us, Contact, Cart, Wishlist, Privacy Policy
- **Product Pages:** Men, Women, Kids, Shoes, Accessories, Black Friday deals, Product Details
- **Interactivity:** Dynamic shopping cart using JavaScript and `localStorage`
- **Database Features:** Users, products, cart, wishlist
- **CRUD Operations:** Create, read, update, and delete records
- **Access Control:** Admin/user role system using the `role` column in the users table

## Main Features

- Browse fashion products by category
- View product categories such as men, women, kids, shoes, accessories, and Black Friday deals
- Add products to the shopping cart
- Remove products from the shopping cart
- Add products to the wishlist
- Remove products from the wishlist
- User registration and login
- Admin/user role system
- Admin-only access check for admin pages
- Product management through database operations
- Responsive layout using Bootstrap
- User-friendly interface for browsing and managing shopping actions

## Front-End

The front-end includes multiple HTML and PHP pages for browsing the website and interacting with the shopping features.

### Examples of front-end files

- `home.html`
- `pag1.html`
- `products.html`
- `aboutus.html`
- `contact.html`
- `cart.html`
- `wishlist.html`
- `PrivacyPolicy.html`
- `InfoSMR.html`
- `man.php`
- `woman.php`
- `kids.php`
- `shoes.php`
- `accessories.php`
- `blackfriday.php`

The project uses Bootstrap for layout and navigation styling. It also includes custom images and product visuals used throughout the website.

## JavaScript Interactivity

The website includes JavaScript functionality for cart interaction.

### Main JavaScript files

- `cart.js`
- `script.js`

The shopping cart uses JavaScript and `localStorage` to manage cart items dynamically. Users can add products to the cart, update cart display, and remove items through interactive actions.

## Back-End

The back-end uses PHP files to connect the website with the database and handle user, cart, wishlist, and admin operations.

### Examples of back-end files

- `db.php`
- `login.php`
- `signup.php`
- `admin.php`
- `add_to_cart.php`
- `get_cart.php`
- `remove_cart_item.php`
- `add_to_wishlist.php`
- `fetch_wishlist.php`
- `remove_from_wishlist.php`
- `edit_product.php`
- `contact_handler.php`

## Database and CRUD Functionality

The project uses MySQL database functionality for storing and managing website data.

### Create

Records can be inserted into the database, such as products and user-related shopping actions.

### Read

The project retrieves and displays records from the database, including wishlist items, cart data, and product/admin information.

### Update

The project supports updating shopping-related records, such as changes made to cart or wishlist items.

### Delete

The project supports deleting records, including removing items from the wishlist, removing cart items, deleting products through admin functionality, and deleting user accounts through admin access.

## Admin/User Role System

The project includes an admin/user role system. The `role` column in the users table identifies whether a user is an admin or a normal user. Admin-only pages check the logged-in user’s role before allowing access.

## Project Files

- `projweb/` — Main website folder containing front-end pages, PHP files, JavaScript files, images, and uploaded product images.
- `project_summary_template.docx` — Final project report including project summary, front-end details, back-end functionality, CRUD explanation, and screenshots.
- `proj_presentation.pptx.pdf` — Project presentation PDF.
- `.gitignore` — Git ignore file used to exclude unnecessary local/system/database files.

## How to Run

1. Install a local server environment such as XAMPP.
2. Place the project folder inside the server directory, such as `htdocs`.
3. Start Apache and MySQL.
4. Import or create the required MySQL database according to the project database structure.
5. Update the database connection settings in `db.php` if needed.
6. Open the website through the browser using the local server path.

## Project Scope

This project demonstrates a full-stack e-commerce website for fashion shopping. It focuses on product browsing, cart and wishlist interaction, user authentication, role-based access, and database-driven CRUD operations.

## Authors

Sana Rahmani 
Rama M. Zuhair Alkusair  
Mona Albarqi  
 

Effat University – CS2111
