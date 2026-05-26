<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) { exit; }

// If we receive a POST request with a message, save it to the database
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['message']))) {
    $user_id = $_SESSION['user_id'];
    $message = trim($_POST['message']);
    
    $insert = $conn->prepare("INSERT INTO messages (user_id, message) VALUES (?, ?)");
    $insert->bind_param("is", $user_id, $message);
    $insert->execute();
}
?>