<?php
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
$correct_stego_flag = "FLAG{HIDDEN_BYTES}"; 
$challenge_id = "stego_strings"; 
$points_awarded = 30; 

// --- 2. THE SECURE SCORING LOGIC ---
if (isset($_POST['flag_submit'])) {
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));
    
    // Check uppercase just in case!
    if (strtoupper($submitted_flag) === $correct_stego_flag) {
     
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
$hint_text = "Look closely at the very end of the hex dump. Some letters don't belong to a standard PNG file.";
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
$page_title = "Stego Target - CyberQuest";
$is_challenge = true; 

$show_back_btn = true;
include 'header.php';
?>

    <div class="container" style="display: flex; gap: 30px; max-width: 1100px; margin: 20px auto 50px; align-items: flex-start; padding: 0 20px;">
        
        <div class="terminal" style="flex: 1; margin: 0;">
            <div class="terminal-header">
                <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
                <span class="terminal-title">target ~ hex_dump</span>
            </div>
            <div class="terminal-body" style="padding: 30px;">
                <h2 style="color: var(--accent-blue); margin-top: 0; font-family: 'Fira Code', monospace;">File Intercept</h2>
                <p style="color: var(--text-muted); margin-bottom: 25px;">We intercepted an image file being sent between two targets. The image itself looks normal, but a forensic hex dump reveals anomalies in the file signature. Analyze the raw bytes.</p>
                
                <div style="background: rgba(10, 10, 15, 0.8); padding: 20px; border: 1px solid var(--border-color); border-radius: 4px; font-family: 'Fira Code', monospace; color: var(--text-muted); font-size: 0.85rem; overflow-x: auto; white-space: pre;">
00000000  89 50 4e 47 0d 0a 1a 0a  00 00 00 0d 49 48 44 52  |.PNG........IHDR|
00000010  00 00 04 00 00 00 04 00  08 06 00 00 00 8f 02 2e  |................|
00000020  02 00 00 00 06 62 4b 47  44 00 ff 00 ff 00 ff a0  |.....bKGD.......|
00000030  bd a7 93 00 00 00 09 70  48 59 73 00 00 0b 13 00  |.......pHYs.....|
00000040  00 0b 13 01 00 9a 9c 18  00 00 00 07 74 49 4d 45  |............tIME|
00000050  07 e6 0a 16 11 31 16 88  16 c5 4e 00 00 00 23 74  |.....1....N...#t|
<span style="color: #fff;">00000060  45 58 74 46 4c 41 47 7b  48 49 44 44 45 4e 5f 42  |EXt<span style="color: var(--accent-blue);">FLAG{HIDDEN_B</span>|</span>
<span style="color: #fff;">00000070  59 54 45 53 7d 00 00 00  00 49 45 4e 44 ae 42 60  |<span style="color: var(--accent-blue);">YTES}</span>....IEND.B`|</span>
00000080  82                                                |.|
                </div>

                <p style="color: var(--text-muted); font-size: 0.9em; border-top: 1px solid var(--border-color); padding-top: 15px; margin-top: 20px;">
                    <span style="color: #f59e0b; font-family: 'Fira Code', monospace;">[SYSTEM NOTE]:</span> The right column translates the hexadecimal values into human-readable ASCII text.
                </p>
            </div>
        </div>

        <?php include 'submit_flag.php'; ?>

    </div>

</body>
</html>