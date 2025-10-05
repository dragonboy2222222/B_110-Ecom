<?php
// Start the session
session_start();

// Include the database connection
include('dbconnect.php');

// Check if the cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: shop.php'); // Redirect if cart is empty
    exit();
}

// Handle quantity update in the cart
if (isset($_POST['update_cart'])) {
    foreach ($_SESSION['cart'] as &$cart_item) {
        $product_id = $cart_item['product_id'];
        if (isset($_POST['quantity_' . $product_id])) {
            $new_quantity = intval($_POST['quantity_' . $product_id]);
            // Ensure quantity is not less than 1 and does not exceed stock
            if ($new_quantity > 0 && $new_quantity <= $cart_item['stock']) {
                $cart_item['quantity'] = $new_quantity;
            }
        }
    }
    header('Location: cart.php'); // Redirect after updating cart
    exit();
}

// Handle remove item from cart
if (isset($_GET['remove_item'])) {
    $product_id = $_GET['remove_item'];
    foreach ($_SESSION['cart'] as $key => $cart_item) {
        if ($cart_item['product_id'] == $product_id) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    // Re-index the array to prevent issues
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header('Location: cart.php'); // Redirect after removing item
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Berry'z Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212; /* Darker background */
            color: #e0e0e0; /* Lighter text for contrast */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;
        }
        .cart-container {
            padding-top: 50px;
            padding-bottom: 50px;
        }
        .cart-card {
            background-color: #1e1e1e; /* Dark card background */
            color: #e0e0e0;
            border: 1px solid #333;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center; /* Vertically align items in the card */
            padding: 15px;
        }
        .cart-card img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: #222;
            border-radius: 8px;
            margin-right: 20px;
        }
        .product-info {
            flex-grow: 1; /* Allows this section to take up available space */
        }
        .quantity-control {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
        }
        .quantity-control input {
            width: 60px;
            text-align: center;
            background-color: #2a2a2a;
            color: #fff;
            border: 1px solid #444;
            border-radius: 5px;
        }
        .btn-update, .btn-checkout {
            margin-top: 20px;
        }
        .btn-back {
            background-color: #555;
            color: #fff;
            border: none;
            margin-top: 20px;
        }
        .summary-card {
            background-color: #1e1e1e;
            border: 1px solid #333;
            border-radius: 10px;
            padding: 25px;
        }
        .summary-card h4 {
            border-bottom: 1px solid #333;
            padding-bottom: 15px;
        }
        .summary-card .d-flex {
            justify-content: space-between;
        }
    </style>
</head>
<body>

    <div class="main-content">
        <div class="container cart-container">
            <h2 class="mb-4">Your Shopping Cart</h2>
            <div class="row">
                <div class="col-lg-8">
                    <form action="cart.php" method="POST">
                        <?php
                            $total_price = 0;
                            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])):
                                foreach ($_SESSION['cart'] as $cart_item):
                                    $item_total = $cart_item['price'] * $cart_item['quantity'];
                                    $total_price += $item_total;
                        ?>
                            <div class="cart-card">
                                <img src="<?php echo htmlspecialchars($cart_item['image_url']); ?>" alt="Product Image">
                                <div class="product-info">
                                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($cart_item['name']); ?></h5>
                                    <p class="mb-1 text-muted">Price: $<?php echo number_format($cart_item['price'], 2); ?></p>
                                    <p class="mb-2 text-muted">Stock: <?php echo $cart_item['stock']; ?></p>
                                    <div class="quantity-control d-flex align-items-center">
                                        <label for="quantity_<?php echo $cart_item['product_id']; ?>" class="me-2">Qty:</label>
                                        <input type="number" id="quantity_<?php echo $cart_item['product_id']; ?>" name="quantity_<?php echo $cart_item['product_id']; ?>" min="1" max="<?php echo $cart_item['stock']; ?>" value="<?php echo $cart_item['quantity']; ?>" required>
                                    </div>
                                </div>
                                <div class="text-end ms-auto">
                                    <h5 class="fw-bold mb-1">$<?php echo number_format($item_total, 2); ?></h5>
                                    <a href="cart.php?remove_item=<?php echo $cart_item['product_id']; ?>" class="btn btn-danger btn-sm mt-2">Remove</a>
                                </div>
                            </div>
                        <?php endforeach;
                            else: ?>
                            <div class="alert alert-info text-center" role="alert">
                                Your cart is empty. <a href="shop.php">Go to shop</a>.
                            </div>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-between">
                            <button type="submit" name="update_cart" class="btn btn-primary btn-update">Update Cart</button>
                            <a href="shop.php" class="btn btn-secondary btn-back">Continue Shopping</a>
                        </div>
                    </form>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="summary-card">
                        <h4 class="mb-3">Order Summary</h4>
                        <div class="d-flex mb-2">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($total_price, 2); ?></span>
                        </div>
                        <div class="d-flex mb-2">
                            <span>Shipping</span>
                            <span>$5.00</span>
                        </div>
                        <div class="d-flex fw-bold fs-5 mb-4">
                            <span>Total</span>
                            <span>$<?php echo number_format($total_price + 5.00, 2); ?></span>
                        </div>
                        <a href="checkout.php" class="btn btn-success btn-checkout w-100">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>