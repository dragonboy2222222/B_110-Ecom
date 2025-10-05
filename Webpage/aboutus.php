<?php
// Start the session
session_start();

// Include the database connection
include('dbconnect.php');

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    // If logged in, store the user information
    $username = $_SESSION['username'];
    $user_role = $_SESSION['role'];
} else {
    // If not logged in, set default values
    $username = null;
    $user_role = null;
}
$cart_item_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Berry'z Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            background-color: #121212; /* Dark background for a modern feel */
            color: #e0e0e0; /* Light gray text for readability */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;
        }

        /* Navbar */
        .navbar {
            background-color: #333;
        }
        .navbar-nav .nav-link {
            color: #fff;
            padding: 10px 15px; /* Adjust padding for a better look */
        }
        .navbar-nav .nav-item .nav-link.cart-link {
            display: flex;
            align-items: center;
        }
        .cart-count {
            background-color: #ffc107;
            color: #000;
            font-size: 0.75rem;
            font-weight: bold;
            border-radius: 50%;
            padding: 2px 6px;
            margin-left: 5px;
        }

        /* About Us Sections */
        .about-section {
            padding: 80px 0;
        }
        .about-section h1, .about-section h2 {
            font-weight: 700;
            color: #fff;
        }
        .about-section h1 {
            font-size: 2.5rem;
        }
        .about-section h2 {
            font-size: 2rem;
            margin-bottom: 20px;
        }
        .section-box {
            background-color: #1e1e1e; /* Darker box for content */
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            height: 100%; /* Ensures all boxes have the same height */
            transition: transform 0.3s ease-in-out;
        }
        .section-box:hover {
            transform: translateY(-10px); /* Subtle lift on hover */
        }
        .section-box p {
            font-size: 1rem;
            line-height: 1.6;
        }
        .section-box i {
            font-size: 3rem;
            color: #0d6efd; /* Bootstrap primary blue color */
            margin-bottom: 15px;
        }

        /* Image Section */
        .image-section img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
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
            text-decoration: none;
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="aboutus.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="review.php">Reviews</a>
                    </li>
                    <?php if ($username): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><?php echo htmlspecialchars($username); ?></a>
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

    <div class="main-content">
        <section class="about-section text-center py-5">
            <div class="container">
                <h1>Our Story</h1>
                <p class="lead">From a small idea to a trusted name in tech, here's how we built Berry'z Shop.</p>
            </div>
        </section>

        <section class="about-section py-5 bg-dark">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <div class="section-box">
                            <i class="fas fa-bullseye"></i>
                            <h2>Our Mission</h2>
                            <p>To empower customers with cutting-edge technology by providing a seamless shopping experience and a curated selection of high-quality laptops for every need.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="section-box">
                            <i class="fas fa-eye"></i>
                            <h2>Our Vision</h2>
                            <p>To become the leading online retailer for laptops in the region, recognized for our commitment to customer satisfaction, innovation, and ethical business practices.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section text-center py-5">
            <div class="container">
                <h2>Our Core Values</h2>
                <div class="row mt-4">
                    <div class="col-lg-4 mb-4">
                        <div class="section-box">
                            <i class="fas fa-handshake"></i>
                            <h4>Integrity</h4>
                            <p>We believe in honesty and transparency in all our dealings, from product descriptions to customer interactions.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="section-box">
                            <i class="fas fa-star"></i>
                            <h4>Quality</h4>
                            <p>We meticulously select our products to ensure they meet the highest standards of performance and reliability.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="section-box">
                            <i class="fas fa-headset"></i>
                            <h4>Customer Focus</h4>
                            <p>Your satisfaction is our top priority. We are dedicated to providing excellent support and service at every step.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="about-section py-5 bg-dark">
            <div class="container text-center">
                <h2>Meet the Team</h2>
                <p class="lead">We're a team of tech enthusiasts passionate about helping you find the perfect device.</p>
                <div class="row mt-4 justify-content-center">
                    <div class="col-md-4 mb-4">
                        <img src="uploads/team.jpg" alt="Team Member" class="img-fluid rounded-circle mb-3">
                        <h5>ZAY YA PHYO</h5>
                        <p class="text-muted">Founder & CEO</p>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Berry'z Shop. All rights reserved.</p>
            <p>123 Berry'z Street, Tech City, Myanmar</p>
            <p>Phone: +95 123 456 789 | Email: info@berryzshop.com</p>
            <div class="social-links">
                <a href="#">Facebook</a> | 
                <a href="#">Instagram</a> | 
                <a href="#">Twitter</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>