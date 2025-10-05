<?php
// Start the session
session_start();

// Include the database connection
include('dbconnect.php');

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php'); // Redirect to home if not logged in or not an admin
    exit();
}

// Fetch all products for admin management
$sql_products = "SELECT * FROM products";
$stmt_products = $pdo->prepare($sql_products);
$stmt_products->execute();
$products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);

// Handle delete product
if (isset($_GET['delete_product'])) {
    $product_id = $_GET['delete_product'];
    $sql_delete = "DELETE FROM products WHERE product_id = :product_id";
    $stmt_delete = $pdo->prepare($sql_delete);
    $stmt_delete->bindParam(':product_id', $product_id);
    $stmt_delete->execute();
    header('Location: viewproducts.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products - Berry'z Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #000;
            color: #fff;
            display: flex;
        }
        .sidebar {
            background-color: #333;
            width: 250px;
            height: 100vh;
            padding-top: 20px;
            padding-left: 10px;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 15px;
            text-decoration: none;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background-color: #555;
        }
        .products-container {
            flex: 1;
            padding: 40px;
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
    </style>
</head>
<body>

    <!-- Sidebar Section -->
    <div class="sidebar">
        <h4 class="text-center text-white">Berry'z Shop</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="insertproducts.php">Insert Product</a>
        <a href="manageuser.php">Manage Users</a>
        <a href="viewproducts.php">View Products</a>
        <a href="viewreviews.php">View Reviews</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- View Products Section -->
    <div class="products-container">
        <h2>Manage Products</h2>
        <a href="insertproduct.php" class="btn btn-primary mb-3">Add New Product</a>
        
        <!-- Display all products -->
        <table class="table table-dark table-bordered">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['product_id']); ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td><?php echo htmlspecialchars(string: $product['price']); ?></td>
                        <td><?php echo htmlspecialchars($product['stock']); ?></td>
                        <td>
                            <a href="editproducts.php?product_id=<?php echo $product['product_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="viewproducts.php?delete_product=<?php echo $product['product_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
