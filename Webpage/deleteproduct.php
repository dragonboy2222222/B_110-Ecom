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

// Handle product deletion
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Delete the product from the database
    $sql_delete = "DELETE FROM products WHERE product_id = :product_id";
    $stmt_delete = $pdo->prepare($sql_delete);
    $stmt_delete->bindParam(':product_id', $product_id);

    if ($stmt_delete->execute()) {
        header('Location: viewproducts.php'); // Redirect to the products list page after deletion
        exit();
    } else {
        echo "Error deleting the product.";
    }
} else {
    header('Location: viewproducts.php'); // Redirect to products list if no product_id is provided
    exit();
}
