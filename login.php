<?php
session_start();

// Database Connection
$host = "localhost";
$db_user = "root";
$db_pass = ""; 
$db_name = "cyberquest"; 

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_message = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // SECURE QUERY: Using Prepared Statements prevents SQL Injection
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify the hashed password 
        if (password_verify($password, $user['password'])) {
            // Password is correct, start the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // Redirect to the challenges dashboard
            header("Location: index.php");
            exit;
        } else {
            $error_message = "Invalid password.";
        }
    } else {
        $error_message = "User not found.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberQuest - System Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 <div style="max-width: 1100px; margin: 30px auto 0; padding: 0 20px;">
        <a href="index.php" class="btn btn-outline" style="display: inline-block; font-family: 'Fira Code', monospace; font-size: 0.85rem; padding: 8px 15px; text-transform: uppercase;">
            &lt;&lt; Abort Engagement (Back to Hub)
        </a>
    </div>
<div class="auth-wrapper">
    <div class="terminal" style="max-width: 450px; margin: 0;">
        <div class="terminal-header">
            <div class="dot red"></div>
            <div class="dot yellow"></div>
            <div class="dot green"></div>
            <span class="terminal-title">cyberquest ~ authenticate</span>
        </div>
        
        <div class="terminal-body" style="padding: 40px 30px;">
            <h2 style="margin-top: 0; color: var(--accent-blue); text-align: center; font-family: 'Fira Code', monospace; font-size: 2rem;">
                Player Login<span class="blinking-cursor">_</span>
            </h2>
            <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px; font-size: 0.95rem; font-family: 'Inter', sans-serif;">
                Enter your credentials to access the challenges.
            </p>

            <?php if (!empty($error_message)): ?>
                <div style="color: #ef4444; background: rgba(239, 68, 68, 0.1); padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; border: 1px solid #7f1d1d; font-size: 0.9rem;">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <label class="auth-label">Username</label>
                <input type="text" name="username" class="auth-input" required autocomplete="off">
                
                <label class="auth-label">Password</label>
                <input type="password" name="password" class="auth-input" required>
                
                <button type="submit" class="auth-btn">Access System</button>
            </form>

            <a href="register.php" class="auth-link">No account detected? <span style="color: var(--accent-blue);">Register here.</span></a>
        </div>
    </div>
</div>

</body>
</html>