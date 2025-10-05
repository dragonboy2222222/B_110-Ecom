<?php
// Start the session
session_start();

// Include the database connection
include('dbconnect.php');

// Check if the product ID is provided in the URL
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Fetch product details from the database
    $sql_product = "SELECT * FROM products WHERE product_id = :product_id";
    $stmt_product = $pdo->prepare($sql_product);
    $stmt_product->bindParam(':product_id', $product_id);
    $stmt_product->execute();
    $product = $stmt_product->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        // If the product is not found, redirect to the shop page
        header('Location: shop.php');
        exit();
    }

    // Handle add to cart
    if (isset($_POST['add_to_cart'])) {
        $product_id = $_POST['product_id'];
        $quantity = 1; // Default quantity set to 1

        // Check if the cart already exists in session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Add product to cart
        $product_in_cart = false;
        foreach ($_SESSION['cart'] as &$cart_item) {
            if ($cart_item['product_id'] == $product_id) {
                // If product already in cart, update quantity
                $cart_item['quantity'] += $quantity;
                $product_in_cart = true;
                break;
            }
        }

        if (!$product_in_cart) {
            // If product is not already in cart, add it
            $_SESSION['cart'][] = [
                'product_id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'image_url' => $product['image_url'],
                'stock' => $product['stock'] // Add stock to the session cart
            ];
        }

        header('Location: cart.php'); // Redirect to cart after adding
        exit();
    }
}
// Initialize the cart item count for the navbar
$cart_item_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Berry'z Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            background-color: #000;
            color: #fff;
        }
        .product-detail-container {
            padding: 40px;
        }
        .product-card {
            background-color: #333;
            color: #fff;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            background: #222;
            border-bottom: 1px solid #444;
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="aboutus.php">About Us</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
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

    <!-- Product Details Section -->
    <div class="product-detail-container">
        <div class="product-card">
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Product Image">
            <div class="card-body">
                <h3 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                <p class="card-text">Category: <?php echo htmlspecialchars($product['category']); ?></p>
                <p class="card-text">Price: $<?php echo number_format($product['price'], 2); ?></p>
                <p class="card-text">Stock: <?php echo $product['stock']; ?> units available</p>

                <!-- Add to Cart Form -->
                <form action="viewproduct.php?product_id=<?php echo $product['product_id']; ?>" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                    <button type="submit" name="add_to_cart" class="btn btn-primary mt-2">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <a href="shop.php" class="btn btn-secondary">Back to Shop</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
