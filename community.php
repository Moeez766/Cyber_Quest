<?php
session_start();
require_once 'db.php';

// THE BOUNCER
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$current_user_id = $_SESSION['user_id'];

// --- 1. HANDLE NEW MESSAGES ---
if (isset($_POST['send_message']) && !empty(trim($_POST['message']))) {
    $message_text = trim($_POST['message']);
    
    // Insert into database safely
    $insert = $conn->prepare("INSERT INTO messages (user_id, message) VALUES (?, ?)");
    $insert->bind_param("is", $current_user_id, $message_text);
    $insert->execute();
    
    // Redirect to prevent form resubmission on refresh
    header("Location: community.php");
    exit;
}

// --- 2. FETCH CHAT LOG ---
// We join the users table to get the username and role for each message.
// We fetch the last 50 messages, ordered by newest first, then reverse them in the array so they read top-to-bottom.
$chat_query = $conn->query("
    SELECT m.message, m.created_at, u.username, u.role 
    FROM messages m 
    JOIN users u ON m.user_id = u.id 
    ORDER BY m.id DESC 
    LIMIT 50
");

$messages = [];
if ($chat_query) {
    while ($row = $chat_query->fetch_assoc()) {
        $messages[] = $row;
    }
    $messages = array_reverse($messages); // Flip so newest is at the bottom
}

$page_title = "Global Comms - CyberQuest";
$show_back_btn = false;
include 'header.php';
?>

    <main class="container" style="max-width: 900px; margin: 40px auto; padding: 0 20px;">
        
        <h1 class="page-title"><span class="blue">&gt;</span> Global_Comms_</h1>
        <p class="page-subtitle">Encrypted relay channel. Broadcast to all active operatives.</p>

        <div class="chat-container">
            
            <div class="chat-log" id="chatWindow">
                <?php if (empty($messages)): ?>
                    <div style="text-align: center; color: var(--text-muted); margin-top: auto; margin-bottom: auto;">
                        [Comms channel is currently silent]
                    </div>
                <?php else: ?>
                    <?php foreach ($messages as $msg): 
                        // Style admins in red, users in blue
                        $alias_class = ($msg['role'] === 'admin') ? 'role-admin' : 'role-user';
                    ?>
                        <div class="chat-message">
                            <div class="chat-meta">
                                <span class="<?php echo $alias_class; ?>">
                                    <?php echo htmlspecialchars($msg['username']); ?>
                                </span>
                                <span class="chat-time">
                                    <?php echo date("H:i:s", strtotime($msg['created_at'])); ?>
                                </span>
                            </div>
                            <div class="chat-text">
                                <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <form method="POST" class="chat-input-box">
                <input type="text" name="message" class="chat-input" placeholder="Type your broadcast..." required autocomplete="off" autofocus>
                <button type="submit" name="send_message" class="btn-send">TRANSMIT</button>
            </form>

        </div>
    </main>

    <script>
        var chatWindow = document.getElementById("chatWindow");
        chatWindow.scrollTop = chatWindow.scrollHeight;
    </script>

</body>
</html>