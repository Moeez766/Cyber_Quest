<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// --- 1. SYSTEM SETUP ---
$host = "localhost";
$db_user = "root";
$db_pass = ""; 
$db_name = "cyberquest"; 

$user_id = $_SESSION['user_id'];
// We MUST turn on exceptions for the try...catch block to work!
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);
} catch (Exception $e) {
    die("Database connection failed.");
}

$login_message = "";
$flag_message = ""; 
$correct_sqli_flag = "FLAG{DROP_TABLE_RESPECT}"; // The flag they win
$challenge_id = "sqli_bypass"; // Used for the solves table
$points_awarded = 50; 

// --- 2. THE VULNERABLE TARGET LOGIC (Left Terminal) ---
if (isset($_POST['login_submit'])) {
    // Notice we do NOT use htmlspecialchars() or prepared statements here! 
    // We intentionally leave it vulnerable.
    $username = $_POST['username'];
    $password = $_POST['password'];

    // The inherently flawed query
    $query = "SELECT * FROM target_admin_users WHERE username = '$username' AND password = '$password'";
    
    try {
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            // Bypass Successful! Reveal the flag.
            $login_message = "<div class='alert-success'>
                                🔓 <strong>Authentication Bypassed.</strong><br>
                                Welcome, Administrator. Your system flag is: <br>
                                <span style='font-family: monospace; color: #fff;'>$correct_sqli_flag</span>
                              </div>";
        } else {
            $login_message = "<div class='alert-error'>❌ Access Denied. Invalid credentials.</div>";
        }
    } catch (mysqli_sql_exception $e) {
        // If they type a broken payload like `admin' --` (missing the space)
        $login_message = "<div class='alert-error' style='background: #450a0a; border-color: #ef4444;'>
                            ⚠️ <strong>Database Syntax Error!</strong><br>
                            Your payload broke the query structure. Check your quotes and comments.
                          </div>";
    }
}

// --- 3. THE SECURE SCORING LOGIC (Right Terminal) ---
if (isset($_POST['flag_submit'])) {
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));
    
    if ($submitted_flag === $correct_sqli_flag) {
        
        // Check if already solved
        $check_stmt = $conn->prepare("SELECT id FROM solves WHERE user_id = ? AND challenge_name = ?");
        $check_stmt->bind_param("is", $user_id, $challenge_id);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $flag_message = "<div class='alert-success' style='color: #f59e0b; border-color: #f59e0b; background: rgba(245, 158, 11, 0.1);'>
                             ⚠️ Flag accepted, but you have already claimed the points for this target.
                             </div>";
        } else {
            // Award points
            $insert_solve = $conn->prepare("INSERT INTO solves (user_id, challenge_name) VALUES (?, ?)");
            $insert_solve->bind_param("is", $user_id, $challenge_id);
            $insert_solve->execute();
            
            $update_score = $conn->prepare("UPDATE users SET score = score + ? WHERE id = ?");
            $update_score->bind_param("ii", $points_awarded, $user_id);
            $update_score->execute();
            
            $flag_message = "<div class='alert-success'>✅ Target Compromised! <strong>+{$points_awarded} Points</strong> awarded.</div>";
            $insert_solve->close();
            $update_score->close();
        }
        $check_stmt->close();
    } else {
        $flag_message = "<div class='alert-error'>❌ Incorrect flag signature.</div>";
    }
}
// --- 3. SECURE HINT SYSTEM ---
$hint_cost = 10;
$hint_text = "Authentication forms often check if 'username = X AND password = Y'. What happens if you inject a statement that is universally true, like ' OR 1=1 ? Don't forget to comment out the rest of the query with -- !";
$hint_unlocked = false;
$hint_message = "";

// Check if the user already unlocked this hint in the past
$hint_check = $conn->prepare("SELECT id FROM hint_unlocks WHERE user_id = ? AND challenge_name = ?");
$hint_check->bind_param("is", $user_id, $challenge_id);
$hint_check->execute();
$hint_check->store_result();

if ($hint_check->num_rows > 0) {
    $hint_unlocked = true; // They already bought it!
}
$hint_check->close();

// Handle the "Buy Hint" button click
if (isset($_POST['buy_hint']) && !$hint_unlocked) {
    // Check if they have enough points
    $score_check = $conn->prepare("SELECT score FROM users WHERE id = ?");
    $score_check->bind_param("i", $user_id);
    $score_check->execute();
    $score_result = $score_check->get_result();
    
    // THE FIX: Fetch the row safely first
    $row = $score_result->fetch_assoc();
    $user_score = $row ? $row['score'] : 0; // If row exists, get score. Else, 0.
    
    $score_check->close();

    if ($user_score >= $hint_cost) {
        // Deduct points
        $deduct = $conn->prepare("UPDATE users SET score = score - ? WHERE id = ?");

        $deduct->bind_param("ii", $hint_cost, $user_id);
        $deduct->execute();
        $deduct->close();

        // Record the purchase
        $record = $conn->prepare("INSERT INTO hint_unlocks (user_id, challenge_name) VALUES (?, ?)");
        $record->bind_param("is", $user_id, $challenge_id);
        $record->execute();
        $record->close();

        $hint_unlocked = true;
        $hint_message = "<div class='alert-success'>Hint unlocked! -{$hint_cost} points.</div>";
    } else {
        $hint_message = "<div class='alert-error'>⚠️ Insufficient points. You need at least {$hint_cost} points to buy this hint.</div>";
    }
}

// Configure the header
$page_title = "SQLi Target - CyberQuest";
$is_challenge = true; 

// 1. INJECT THE HEADER (Navbar, CSS, Return Button)
$show_back_btn = true;
include 'header.php';
?>
    <div class="container" style="display: flex; gap: 30px; max-width: 1100px; margin: 20px auto 50px; align-items: flex-start; padding: 0 20px;">
        
        <div class="terminal" style="flex: 1; margin: 0;">
            <div class="terminal-header">
                <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
                <span class="terminal-title">target ~ sqli_bypass</span>
            </div>
            <div class="terminal-body" style="padding: 30px;">
                <h2 style="color: var(--accent-blue); margin-top: 0; font-family: 'Fira Code', monospace;">Admin Target</h2>
                <p style="color: var(--text-muted); margin-bottom: 25px;">Bypass this login form to reveal the flag.</p>
                
                <form method="POST" action="">
                    <label class="auth-label">Username</label>
                    <input type="text" name="username" class="auth-input" required>
                    <label class="auth-label">Password</label>
                    <input type="password" name="password" class="auth-input" required>
                    <button type="submit" name="login_submit" class="btn btn-outline" style="width: 100%;">Attempt Login</button>
                </form>
                
                <div style="margin-top: 20px;"><?php echo $login_message; ?></div>
            </div>
        </div>

        <?php include 'submit_flag.php'; ?>

    </div>

</body>
</html>