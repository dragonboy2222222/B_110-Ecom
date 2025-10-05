<?php
// dbconnect.php - Database connection using PDO

$host = 'localhost';  // Change to your database host if necessary
$dbname = 'ecom1';  // Name of your database
$username = 'root';  // Your database username
$password = '';  // Your database password, leave empty if not set

try {
    // Create a PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: set character set to UTF-8
    $pdo->exec("SET NAMES 'utf8'");
} catch (PDOException $e) {
    // Handle the error (e.g., connection issue)
    echo "Connection failed: " . $e->getMessage();
    exit();
}
?>
