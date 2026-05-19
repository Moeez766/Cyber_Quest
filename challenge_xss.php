
<?php
// Disable legacy browser XSS filters just in case
header("X-XSS-Protection: 0");
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// --- 1. SYSTEM SETUP ---
$host = "localhost";
$db_user = "root";
$db_pass = ""; 
$db_name = "cyberquest"; 

$user_id = $_SESSION['user_id'];
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try { $conn = new mysqli($host, $db_user, $db_pass, $db_name); } 
catch (Exception $e) { die("Database connection failed."); }

$flag_message = ""; 
$correct_xss_flag = "FLAG{ALERTS_ARE_ANNOYING}"; 
$challenge_id = "xss_reflected"; 
$points_awarded = 50; 

// --- 2. THE SECURE SCORING LOGIC ---
if (isset($_POST['flag_submit'])) {
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));
    
    if ($submitted_flag === $correct_xss_flag) {
        
        $check_stmt = $conn->prepare("SELECT id FROM solves WHERE user_id = ? AND challenge_name = ?");
        $check_stmt->bind_param("is", $user_id, $challenge_id);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $flag_message = "<div class='alert-success' style='color: #f59e0b; border-color: #f59e0b; background: rgba(245, 158, 11, 0.1);'>
                             ⚠️ Flag accepted, but you have already claimed the points for this target.
                             </div>";
        } else {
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
$hint_text = "The server is blindly reflecting your input back to the page without sanitizing it. What happens if you type raw HTML or JavaScript tags, like <script>alert('hacked')</script>?";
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
$page_title = "XSS Target - CyberQuest";
$is_challenge = true; 

$show_back_btn = true;
include 'header.php';
?>

    <div class="container" style="display: flex; gap: 30px; max-width: 1100px; margin: 20px auto 50px; align-items: flex-start; padding: 0 20px;">
        
        <div class="terminal" style="flex: 1; margin: 0;">
            <div class="terminal-header">
                <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
                <span class="terminal-title">target ~ rogue_script</span>
            </div>
            <div class="terminal-body" style="padding: 30px;">
                <h2 style="color: var(--accent-blue); margin-top: 0; font-family: 'Fira Code', monospace;">User Directory Target</h2>
                <p style="color: var(--text-muted); margin-bottom: 25px;">This search function reflects input blindly. Execute a client-side alert to reveal the system variable.</p>
                
                <script>
                    const hidden_system_flag = "<?php echo $correct_xss_flag; ?>";
                </script>

                <form method="GET" action="challenge_xss.php">
                    <label class="auth-label">Search User Records:</label>
                    <input type="text" name="search_query" class="auth-input" placeholder="Enter username..." required autocomplete="off">
                    <button type="submit" class="btn btn-outline" style="width: 100%;">Execute Search</button>
                </form>
                
                <?php
                if (isset($_GET['search_query'])) {
                    // DANGER: We are intentionally NOT using htmlspecialchars() here!
                    $search_term = $_GET['search_query']; 
                    
                    echo "<div style='margin-top: 20px; padding: 15px; border-left: 3px solid var(--accent-blue); background: rgba(0, 191, 255, 0.05); border-radius: 4px;'>";
                    echo "<span style='color: var(--text-muted); font-family: monospace;'>Results for: </span>";
                    echo "<span style='color: #fff; font-weight: bold;'>" . $search_term . "</span>";
                    echo "</div>";
                    
                    echo "<p style='color: var(--text-muted); font-size: 0.85em; margin-top: 10px;'>No records found matching query.</p>";
                }
                ?>
            </div>
        </div>

        <?php include 'submit_flag.php'; ?>

    </div>

</body>
</html>