<?php
// Start the session
session_start();

// Include the database connection
// Make sure 'dbconnect.php' exists and has a valid database connection
include('dbconnect.php');

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    $username = $_SESSION['username'];
    $user_role = $_SESSION['role'];
} else {
    $username = null;
    $user_role = null;
}

// Get the number of items in the cart
$cart_item_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    // Redirect to the index page after logging out
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laptop Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
/* Layout Fix for Footer */
html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
    color: #fff;
    background-image: url('uploads/bg.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}
main {
    flex: 1;
}

/* Navbar */
.navbar {
    background-color: #333;
}
.navbar-nav .nav-link {
    color: #fff;
}

/* Corrected Cart Button Alignment */
.navbar-nav .nav-item .nav-link.cart-link {
    display: flex; /* Makes the nav link a flex container */
    align-items: center; /* Vertically centers the icon and text */
}

.cart-count {
    background-color: #ffc107;
    color: #000;
    font-size: 0.75rem;
    font-weight: bold;
    border-radius: 50%;
    padding: 2px 6px;
    margin-left: 5px; /* Adds space between the icon/text and the count */
}

/* Section Styles */
.hero-section {
    padding: 80px 20px;
}
.categories-section {
    padding: 60px 20px;
}
.featured-section {
    padding: 60px 20px;
    background-color: #222;
}
.category-box {
    background-color: #333;
    padding: 20px;
    border-radius: 10px;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-blend-mode: overlay;
    transition: transform 0.3s ease-in-out;
}
.category-box:hover {
    transform: scale(1.05);
}

/* Specific background images for each category */
.gaming-bg {
    background-image: url('uploads/gaming.png');
    background-color: rgba(51, 51, 51, 0.7);
}
.business-bg {
    background-image: url('uploads/business.png');
    background-color: rgba(51, 51, 51, 0.7);
}
.student-bg {
    background-image: url('uploads/student.png');
    background-color: rgba(51, 51, 51, 0.7);
}

/* Footer */
.footer {
    background-color: #333;
    padding: 30px;
    text-align: center;
    color: #fff;
}
.footer .social-links a {
    color: #fff;
    margin: 0 10px;
}
</style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Berry'z Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="aboutus.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="review.php">Reviews</a>
                    </li>

                    <?php if ($username): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php"><?php echo htmlspecialchars($username); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php?logout=true">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link cart-link" href="cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <span class="cart-count"><?php echo $cart_item_count; ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero-section text-center">
            <div class="container">
                <h1 class="display-4 fw-bold">Welcome to Berry'z Laptop Store</h1>
                <p class="lead mt-3">
                    Find the perfect laptop for gaming, work, or study — all at unbeatable prices!
                </p>
                <a href="shop.php" class="btn btn-primary btn-lg mt-3">Shop Now</a>
            </div>
        </section>

        <section class="categories-section">
            <div class="container text-center">
                <h2 class="mb-4">Shop by Category</h2>
                <div class="row justify-content-center">
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="category-box p-4 rounded gaming-bg">
                            <h4>Gaming Laptops</h4>
                            <p>Powerful performance for an immersive gaming experience.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="category-box p-4 rounded business-bg">
                            <h4>Business Laptops</h4>
                            <p>Reliable and efficient laptops to boost your productivity.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="category-box p-4 rounded student-bg">
                            <h4>Student Laptops</h4>
                            <p>Affordable and versatile laptops for everyday learning.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="featured-section text-center text-white">
            <div class="container">
                <h2 class="mb-4">Why Choose Us?</h2>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <i class="fas fa-laptop fa-3x mb-3"></i>
                        <h5>Wide Selection</h5>
                        <p>Choose from top laptop brands with the latest features.</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <i class="fas fa-shipping-fast fa-3x mb-3"></i>
                        <h5>Fast Delivery</h5>
                        <p>Get your laptop delivered quickly and securely.</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <i class="fas fa-headset fa-3x mb-3"></i>
                        <h5>24/7 Support</h5>
                        <p>We’re here to help with any questions or technical support.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Laptop Store. All rights reserved.</p>
        <p>123 Laptop Street, Tech City, Myanmar</p>
        <p>Phone: +95 123 456 789 | Email: info@laptopstore.com</p>

        <div class="social-links">
            <a href="#">Facebook</a> |
            <a href="#">Instagram</a> |
            <a href="#">Twitter</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>