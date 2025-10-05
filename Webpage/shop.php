<?php
// Start the session
session_start();

// Include the database connection
include('dbconnect.php');

// Handle product search
$search_query = '';
$category_filter = '';

// Check if search is triggered
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
}

// Check if category filter is applied
if (isset($_GET['category'])) {
    $category_filter = $_GET['category'];
}

// Fetch filtered products from the database
$sql_products = "SELECT * FROM products WHERE name LIKE :search_query";
$params = [':search_query' => '%' . $search_query . '%'];

if ($category_filter) {
    $sql_products .= " AND category = :category_filter";
    $params[':category_filter'] = $category_filter;  // Only add category if set
}

$stmt_products = $pdo->prepare($sql_products);
$stmt_products->execute($params); // Pass the parameters array
$products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    $username = $_SESSION['username'];
    $user_role = $_SESSION['role'];
} else {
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
    <meta name="description" content="Berry'z Shop - The best online shopping experience with a wide variety of products.">
    <meta name="keywords" content="Berry'z Shop, online shopping, products, electronics, accessories, fashion">
    <meta name="author" content="Berry'z Shop">
    <title>Shop - Berry'z Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        /* Layout fix */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            background-color: #000;
            color: #fff;
        }
        main {
            flex: 1;
        }

        /* Navbar */
        .navbar {
            background-color: #333;
        }
        .navbar a {
            color: #fff;
        }

        /* Product section */
        .product-container {
            padding: 40px;
        }
        .product-card {
            background-color: #333;
            color: #fff;
            border-radius: 10px;
            margin-bottom: 30px;
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border-bottom: 1px solid #444;
        }

        /* Footer */
        .footer {
            background-color: #333;
            padding: 30px;
            text-align: center;
            color: #fff;
        }

        .cart-count {
            background-color: #ffc107; /* Bootstrap's warning color */
            color: #000;
            font-size: 0.75rem;
            font-weight: bold;
            border-radius: 50%;
            padding: 2px 6px;
            position: relative;
            top: -10px;
            right: 5px;
        }

        .search-bar {
            padding: 15px;
            background-color: #444;
            margin-top: 20px;
            border-radius: 5px;
        }

        .filter-btn {
            background-color: #555;
            border: none;
            padding: 8px 15px;
            color: #fff;
            cursor: pointer;
        }

        .filter-btn:hover {
            background-color: #444;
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
                        <a class="nav-link active" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="aboutus.php">About Us</a>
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
                        <a class="nav-link cart" href="cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <span class="cart-count"><?php echo $cart_item_count; ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- SEO Search Bar Section -->
    <div class="container search-bar">
        <form method="GET" action="shop.php">
            <input type="text" name="search" class="form-control" placeholder="Search for products..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit" class="filter-btn mt-2">Search</button>
        </form>
    </div>

    <!-- Product Listing Section -->
    <main>
        <div class="product-container">
            <h2 class="text-center mb-5">Our Products</h2>
            
            <div class="row">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card product-card">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Product Image">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                                <p class="card-text"><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
                                <p class="card-text"><strong>Price:</strong> $<?php echo number_format($product['price'], 2); ?></p>
                                <p class="card-text"><strong>Stock:</strong> <?php echo $product['stock']; ?> units</p>
                                <a href="viewproduct.php?product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer class="footer">
        <p>&copy; 2025 Berry'z Shop. All rights reserved.</p>
        <p>123 Berry'z Street, Tech City, Myanmar</p>
        <p>Phone: +95 123 456 789 | Email: info@berryzshop.com</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
