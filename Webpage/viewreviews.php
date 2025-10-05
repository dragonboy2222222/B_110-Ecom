<?php
session_start();
include('dbconnect.php');

// Check if admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Fetch all reviews with user details
$sql = "SELECT r.review_id, r.page_name, r.review_text, r.rating, r.created_at, 
                u.username
        FROM page_reviews r
        JOIN users u ON r.user_id = u.user_id
        ORDER BY r.created_at DESC";

$stmt = $pdo->query($sql);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berry'z Shop - View Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #000;
            color: #fff;
            display: flex; /* Use flexbox for the sidebar and main content layout */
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
        .main-content {
            flex: 1; /* Allows the main content to take up the remaining space */
            padding: 40px;
        }
        .table {
            color: #fff;
        }
        .table-bordered {
            border: 1px solid #444;
        }
        .table thead th {
            background-color: #555;
            border-color: #444;
        }
        .table tbody tr {
            background-color: #333;
        }
        .table tbody td {
            border-color: #444;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4 class="text-center text-white">Berry'z Shop</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="insertproducts.php">Insert Product</a>
        <a href="manageuser.php">Manage Users</a>
        <a href="viewproducts.php">View Products</a>
        <a href="viewreviews.php">View Reviews</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main-content">
        <h2>All User Reviews</h2>

        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>Review ID</th>
                    <th>User</th>
                    <th>Page</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($reviews as $review): ?>
                    <tr>
                        <td><?php echo $review['review_id']; ?></td>
                        <td><?php echo htmlspecialchars($review['username']); ?></td>
                        <td><?php echo htmlspecialchars($review['page_name']); ?></td>
                        <td><?php echo $review['rating']; ?></td>
                        <td><?php echo htmlspecialchars($review['review_text']); ?></td>
                        <td><?php echo $review['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>