<?php
// Start the session
session_start();

// Destroy the session to log out the user
session_destroy();

// Redirect the user to the home page (or any page you want)
header('Location: index.php'); // Change this if you want a different page for redirection
exit();
?>
