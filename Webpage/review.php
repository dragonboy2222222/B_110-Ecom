<?php
session_start();
include('dbconnect.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle review submission
if (isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user_id'];   // User ID
    $review_text = $_POST['review_text']; // Review text
    $rating = $_POST['rating']; // Rating value

    // Insert review into database
    $sql = "INSERT INTO page_reviews (user_id, review_text, rating) 
            VALUES (:user_id, :review_text, :rating)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':review_text', $review_text);
    $stmt->bindParam(':rating', $rating);
    $stmt->execute();

    $success = "Your review has been submitted!";
}
$cart_item_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;$cart_item_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Page Review - Berry'z Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #000;
            color: #fff;
        }
        .navbar {
            background-color: #333;
        }
        .navbar a {
            color: #fff;
        }
        .footer {
            background-color: #333;
            padding: 30px;
            text-align: center;
            color: #fff;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        .container {
            margin-top: 60px;
        }
        .cart-count {
    background-color: #ffc107; /* Bootstrap's warning color */
    color: #000;
    font-size: 0.75rem;
    font-weight: bold;
    border-radius: 50%; /* Makes it circular */
    padding: 2px 6px;
    position: relative;
    top: -10px;
    right: 5px;
}
    </style>
</head>
<body>

    <!-- Navbar Section -->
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
                        <a class="nav-link" href="aboutus.php">About Us</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link active" href="reviews.php">Reivews</a>
                    </li>
                
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                   
                   <li class="nav-item">
    <a class="nav-link cart" href="cart.php">
        <i class="fas fa-shopping-cart"></i> Cart
        <span class="cart-count"><?php echo $cart_item_count; ?></span>
    </a>
</li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Review Submission Form Section -->
    <div class="container mt-5">
        <h2>Submit a Review for the Page</h2>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="review_text" class="form-label">Your Review</label>
                <textarea class="form-control" name="review_text" id="review_text" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating (1-5)</label>
                <select class="form-control" name="rating" id="rating" required>
                    <option value="1">1 - Poor</option>
                    <option value="2">2 - Fair</option>
                    <option value="3">3 - Good</option>
                    <option value="4">4 - Very Good</option>
                    <option value="5">5 - Excellent</option>
                </select>
            </div>

            <button type="submit" name="submit_review" class="btn btn-primary">Submit Review</button>
        </form>
    </div>

    <!-- Footer Section -->
    <div class="footer">
        <p>&copy; 2025 Berry'z Shop. All rights reserved.</p>
        <p>123 Berry'z Street, Tech City, Myanmar</p>
        <p>Phone: +95 123 456 789 | Email: info@berryzshop.com</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
