<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// --- 1. SYSTEM SETUP ---
$host = "localhost";
$db_user = "root";
$db_pass = ""; 
$db_name = "cyberquest"; 

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try { $conn = new mysqli($host, $db_user, $db_pass, $db_name); } 
catch (Exception $e) { die("Database connection failed."); }

$flag_message = ""; 
$correct_osint_flag = "FLAG{VIEW_SOURCE_MASTER}"; 
$challenge_id = "osint_source"; 
$points_awarded = 45; 

// --- 2. THE SECURE SCORING LOGIC ---
if (isset($_POST['flag_submit'])) {
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));
    
    if ($submitted_flag === $correct_osint_flag) {
        $user_id = $_SESSION['user_id'];
        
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

// Configure the header
$page_title = "OSINT Target - CyberQuest";
$is_challenge = true; 

$show_back_btn = true;
include 'header.php';
?>

    <div class="container" style="display: flex; gap: 30px; max-width: 1100px; margin: 20px auto 50px; align-items: flex-start; padding: 0 20px;">
        
        <div class="terminal" style="flex: 1; margin: 0;">
            <div class="terminal-header">
                <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
                <span class="terminal-title">target ~ corporate_directory</span>
            </div>
            <div class="terminal-body" style="padding: 30px;">
                <h2 style="color: var(--accent-blue); margin-top: 0; font-family: 'Fira Code', monospace;">Executive Roster</h2>
                <p style="color: var(--text-muted); margin-bottom: 25px;">A sloppy developer left sensitive backup codes on this public directory. Dig them up.</p>
                
                <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 15px;">
                    <strong style="color: #fff; font-size: 1.1rem; display: block;">Alice Chen</strong>
                    <em style="color: var(--accent-blue); font-size: 0.9rem;">Chief Executive Officer</em>
                    <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 5px;">Alice has over 20 years of experience in leading tech startups to global success.</p>
                </div>

                <div style="padding-bottom: 15px; margin-bottom: 15px;">
                    <strong style="color: #fff; font-size: 1.1rem; display: block;">Bob Smith</strong>
                    <em style="color: var(--accent-blue); font-size: 0.9rem;">Lead Systems Administrator</em>
                    <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 5px;">Bob handles our server infrastructure and security. He is currently migrating our internal systems.</p>
                   <!--TODO (Bob): Remove this temporary admin backup code before we go live! FLAG{VIEW_SOURCE_MASTER}-->
                    </div>

            </div>
        </div>

        <?php include 'submit_flag.php'; ?>

    </div>

</body>
</html>