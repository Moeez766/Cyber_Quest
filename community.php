<?php
session_start();
require_once 'db.php';

// THE BOUNCER
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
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
                <div style="text-align: center; color: var(--text-muted); margin-top: auto; margin-bottom: auto;">
                    Establishing encrypted connection...
                </div>
            </div>

            <form id="chatForm" class="chat-input-box">
                <input type="text" id="chatInput" class="chat-input" placeholder="Type your broadcast..." required autocomplete="off" autofocus>
                <button type="submit" class="btn-send">TRANSMIT</button>
            </form>

        </div>
    </main>

    <script>
        const chatWindow = document.getElementById('chatWindow');
        const chatForm = document.getElementById('chatForm');
        const chatInput = document.getElementById('chatInput');
        
        let isScrolledToBottom = true;

        // 1. SMART SCROLLING
        // If the user scrolls up to read old messages, we stop auto-scrolling to the bottom!
        chatWindow.addEventListener('scroll', () => {
            isScrolledToBottom = chatWindow.scrollHeight - chatWindow.clientHeight <= chatWindow.scrollTop + 10;
        });

        // 2. FETCH MESSAGES SILENTLY
        function loadMessages() {
            fetch('fetch_chat.php')
                .then(response => response.text())
                .then(html => {
                    chatWindow.innerHTML = html;
                    
                    // Only yank the scrollbar to the bottom if they were already at the bottom
                    if (isScrolledToBottom) {
                        chatWindow.scrollTop = chatWindow.scrollHeight;
                    }
                });
        }

        // 3. SEND MESSAGES SILENTLY
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault(); // STOPS THE PAGE FROM RELOADING

            const msg = chatInput.value.trim();
            if (msg === '') return;

            chatInput.value = ''; // Clear the input box instantly for a snappy feel

            const formData = new FormData();
            formData.append('message', msg);

            // Send to our write API
            fetch('send_chat.php', {
                method: 'POST',
                body: formData
            }).then(() => {
                isScrolledToBottom = true; // Force scroll to bottom for our own message
                loadMessages(); // Instantly pull the new chat log so we see our message
            });
        });

        // 4. THE HEARTBEAT
        // Ping the server every 2 seconds (2000ms) to check for new messages
        setInterval(loadMessages, 2000);
        
        // Load messages immediately when the page first opens
        loadMessages();
    </script>

</body>
</html>