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

// Handle product insertion
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];
    
    // Handle file upload
    $image_url = null; // Default to null if no image is uploaded
    if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] == 0) {
        // Set the upload directory
        $upload_dir = 'uploads/';
        
        // Get the file's extension
        $file_ext = pathinfo($_FILES['image_url']['name'], PATHINFO_EXTENSION);
        
        // Generate a unique name for the file
        $file_name = uniqid() . '.' . $file_ext;
        
        // Move the uploaded file to the server directory
        if (move_uploaded_file($_FILES['image_url']['tmp_name'], $upload_dir . $file_name)) {
            $image_url = $upload_dir . $file_name; // Store the file path in the database
        } else {
            $error_message = "Failed to upload image.";
        }
    } else {
        $error_message = "No image uploaded or there was an error with the upload.";
    }

    // If no error, insert the product into the database
    if (!isset($error_message)) {
        $sql = "INSERT INTO products (name, description, price, stock, category, image_url) 
                VALUES (:name, :description, :price, :stock, :category, :image_url)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':stock', $stock);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':image_url', $image_url);

        // Execute the query
        if ($stmt->execute()) {
            $success_message = "Product added successfully!";
        } else {
            $error_message = "There was an error adding the product.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Product - Berry'z Shop</title>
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
        .insert-container {
            flex: 1;
            padding: 40px;
        }
        .form-label {
            color: #fff;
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

    <!-- Insert Product Form Section -->
    <div class="insert-container">
        <h2 class="text-center">Insert New Product</h2>

        <!-- Display success or error message -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
            </div>
        <?php elseif (isset($error_message)): ?>
            <div class="alert alert-danger">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="insertproducts.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock" required>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <input type="text" class="form-control" id="category" name="category" required>
            </div>
            <div class="mb-3">
                <label for="image_url" class="form-label">Product Image</label>
                <input type="file" class="form-control" id="image_url" name="image_url" required>
                <small class="form-text text-muted">Upload an image for the product (JPEG, PNG, etc.)</small>
            </div>
            <button type="submit" class="btn btn-primary w-100">Insert Product</button>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
