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

// Fetch user data for the logged-in user
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch all products for admin management
$sql_products = "SELECT * FROM products";
$stmt_products = $pdo->prepare($sql_products);
$stmt_products->execute();
$products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);

// Fetch order data for charts
$sql_orders = "SELECT * FROM orders";
$stmt_orders = $pdo->prepare($sql_orders);
$stmt_orders->execute();
$orders = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);

// Handle delete product
if (isset($_GET['delete_product'])) {
    $product_id = $_GET['delete_product'];
    $sql_delete = "DELETE FROM products WHERE product_id = :product_id";
    $stmt_delete = $pdo->prepare($sql_delete);
    $stmt_delete->bindParam(':product_id', $product_id);
    $stmt_delete->execute();
    header('Location: dashboard.php');
    exit();
}

// Process order data for charts
$order_dates = [];
$order_status_counts = ['pending' => 0, 'completed' => 0, 'cancelled' => 0];

foreach ($orders as $order) {
    // Process order date for the Order Overview chart (monthly)
    $month = date('Y-m', strtotime($order['order_date']));
    if (!isset($order_dates[$month])) {
        $order_dates[$month] = 0;
    }
    $order_dates[$month]++;

    // Count orders based on their status for the Order Status Distribution chart
    $order_status_counts[$order['order_status']]++;
}

// Sort order dates to display in chronological order for the chart
ksort($order_dates);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berry'z Shop - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .dashboard-container {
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
        .chart-container {
            margin-top: 40px;
            display: flex;
            gap: 40px;
        }
        .chart-box {
            width: 100%;
            height: 400px;
            background-color: #333;
            margin-left: 30px;
            padding: 20px;
            border-radius: 10px;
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

    <!-- Dashboard Section -->
    <div class="dashboard-container">
        <h1>Welcome, Admin <?php echo htmlspecialchars($user['username']); ?></h1>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        <p>Role: <?php echo htmlspecialchars($user['role']); ?></p>

        <!-- Static Chart Section -->
        <div class="chart-container">
            <!-- Order Overview Bar Chart -->
            <div class="chart-box">
                <h3>Order Overview (Monthly)</h3>
                <canvas id="orderOverviewChart"></canvas>
            </div>

            <!-- Order Status Distribution Pie Chart -->
            <div class="chart-box">
                <h3>Order Status Distribution</h3>
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>
    </div>

  

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Order Overview Bar Chart (Number of Orders Per Month)
        const ctx1 = document.getElementById('orderOverviewChart').getContext('2d');
        const orderOverviewChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($order_dates)); ?>, // Order months
                datasets: [{
                    label: 'Number of Orders',
                    data: <?php echo json_encode(array_values($order_dates)); ?>, // Orders count per month
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Order Status Distribution Pie Chart
        const ctx2 = document.getElementById('orderStatusChart').getContext('2d');
        const orderStatusChart = new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Pending', 'Completed', 'Cancelled'], // Order statuses
                datasets: [{
                    label: 'Order Status Distribution',
                    data: [<?php echo $order_status_counts['pending']; ?>, <?php echo $order_status_counts['completed']; ?>, <?php echo $order_status_counts['cancelled']; ?>], // Status count
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(75, 192, 192, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(75, 192, 192, 1)'
                    ],
                    borderWidth: 1
                }]
            }
        });
    </script>
</body>
</html>
