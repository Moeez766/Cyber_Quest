<?php
session_start();
require_once 'db.php';

// Silent exit if a guest tries to access the API directly
if (!isset($_SESSION['user_id'])) { exit; }

$chat_query = $conn->query("
    SELECT m.message, m.created_at, u.username, u.role 
    FROM messages m 
    JOIN users u ON m.user_id = u.id 
    ORDER BY m.id DESC 
    LIMIT 50
");

$messages = [];
if ($chat_query) {
    while ($row = $chat_query->fetch_assoc()) { $messages[] = $row; }
    $messages = array_reverse($messages); 
}

if (empty($messages)) {
    echo "<div style='text-align: center; color: var(--text-muted); margin-top: auto; margin-bottom: auto;'>[Comms channel is currently silent]</div>";
} else {
    foreach ($messages as $msg) {
        $alias_class = ($msg['role'] === 'admin') ? 'role-admin' : 'role-user';
        $time = date("H:i:s", strtotime($msg['created_at']));
        $username = htmlspecialchars($msg['username']);
        $text = nl2br(htmlspecialchars($msg['message'])); // Prevents XSS attacks

        echo "
        <div class='chat-message'>
            <div class='chat-meta'>
                <span class='{$alias_class}'>{$username}</span>
                <span class='chat-time'>{$time}</span>
            </div>
            <div class='chat-text'>{$text}</div>
        </div>";
    }
}
?>