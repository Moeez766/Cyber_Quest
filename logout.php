<?php
// Start the session so we can access it
session_start();

// Unset all session variables
session_unset();

// Destroy the session entirely
session_destroy();

// Redirect back to the login page
header("Location: index.php");
exit;
?>