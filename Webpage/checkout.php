<?php
session_start();
include('dbconnect.php');

// Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check cart
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: shop.php');
    exit();
}

// Confirm order
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_order'])) {
    try {
        $pdo->beginTransaction();

        // Calculate total
        $total_price = 0;
        foreach ($_SESSION['cart'] as $cart_item) {
            $total_price += $cart_item['price'] * $cart_item['quantity'];
        }

        // Insert into orders
        $sql_order = "INSERT INTO orders (user_id, total_price, order_status, shipping_address, order_date) 
                      VALUES (:user_id, :total_price, 'pending', :shipping_address, NOW())";
        $stmt_order = $pdo->prepare($sql_order);
        $stmt_order->execute([
            ':user_id' => $_SESSION['user_id'],
            ':total_price' => $total_price,
            ':shipping_address' => $_POST['shipping_address']
        ]);
        $order_id = $pdo->lastInsertId();

        // Insert order_items & update stock
        foreach ($_SESSION['cart'] as $cart_item) {
            // Insert order item
            $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                         VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt_item = $pdo->prepare($sql_item);
            $stmt_item->execute([
                ':order_id' => $order_id,
                ':product_id' => $cart_item['product_id'],
                ':quantity' => $cart_item['quantity'],
                ':price' => $cart_item['price']
            ]);

            // Deduct stock
            $sql_stock = "UPDATE products SET stock = stock - :qty WHERE product_id = :product_id AND stock >= :qty";
            $stmt_stock = $pdo->prepare($sql_stock);
            $stmt_stock->execute([
                ':qty' => $cart_item['quantity'],
                ':product_id' => $cart_item['product_id']
            ]);

            if ($stmt_stock->rowCount() == 0) {
                throw new Exception("Not enough stock for product: " . $cart_item['name']);
            }
        }

        $pdo->commit();

        // Clear cart
        unset($_SESSION['cart']);

        header('Location: shop.php?order_id=' . $order_id);
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Order failed: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Berry'z Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #000; color: #fff; }
        .checkout-container { padding: 40px; }
        .checkout-card { background-color: #333; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Confirm Your Order</h2>
    <div class="checkout-card">
        <h4>Order Summary</h4>
        <ul>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $cart_item): 
                $subtotal = $cart_item['price'] * $cart_item['quantity'];
                $total += $subtotal;
            ?>
                <li>
                    <?php echo htmlspecialchars($cart_item['name']); ?> 
                    (x<?php echo $cart_item['quantity']; ?>) - 
                    $<?php echo number_format($subtotal, 2); ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><strong>Total: $<?php echo number_format($total, 2); ?></strong></p>

        <form method="POST">
            <div class="mb-3">
                <label for="shipping_address" class="form-label">Shipping Address</label>
                <textarea name="shipping_address" id="shipping_address" class="form-control" required></textarea>
            </div>
            <button type="submit" name="confirm_order" class="btn btn-success">Confirm Order</button>
            <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
        </form>
    </div>
</div>

</body>
</html>
