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

// Fetch all customers (users) for admin management
$sql_users = "SELECT * FROM users";
$stmt_users = $pdo->prepare($sql_users);
$stmt_users->execute();
$users = $stmt_users->fetchAll(PDO::FETCH_ASSOC);

// Handle delete user
if (isset($_GET['delete_user'])) {
    $user_id = $_GET['delete_user'];
    // Prevent deleting the admin account (you can change the condition if needed)
    if ($user_id != $_SESSION['user_id']) {
        $sql_delete = "DELETE FROM users WHERE user_id = :user_id";
        $stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->bindParam(':user_id', $user_id);
        $stmt_delete->execute();
    }
    header('Location: manageuser.php');
    exit();
}

// Handle update role
if (isset($_POST['update_role'])) {
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];

    $sql_update = "UPDATE users SET role = :role WHERE user_id = :user_id";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindParam(':role', $role);
    $stmt_update->bindParam(':user_id', $user_id);
    $stmt_update->execute();
    header('Location: manageuser.php'); // Redirect to refresh the page after role update
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Berry'z Shop</title>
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
        .users-container {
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

    <!-- Manage Users Section -->
    <div class="users-container">
        <h2>Manage Users</h2>
        
        <!-- Display all users -->
        <table class="table table-dark table-bordered">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <!-- Form to update user role -->
                            <form action="manageuser.php" method="POST" style="display: inline-block;">
                                <select name="role" class="form-select" required>
                                    <option value="customer" <?php echo $user['role'] === 'customer' ? 'selected' : ''; ?>>Customer</option>
                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                <button type="submit" name="update_role" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                        <td>
                            <!-- Delete user link -->
                            <a href="manageuser.php?delete_user=<?php echo $user['user_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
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
