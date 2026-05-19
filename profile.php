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

$user_id = $_SESSION['user_id'];

// --- 2. FETCH USER STATS & RANK ---
// Get username and score
$stmt = $conn->prepare("SELECT username, score FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();

// Calculate Global Rank
$rank_stmt = $conn->prepare("SELECT COUNT(*) + 1 AS 'rank' FROM users WHERE score > ?");
$rank_stmt->bind_param("i", $user_data['score']);
$rank_stmt->execute();
$rank_result = $rank_stmt->get_result();
$rank_data = $rank_result->fetch_assoc();
$global_rank = $rank_data['rank'];
$rank_stmt->close();

// --- 3. FETCH SOLVED CHALLENGES ---
$solves_stmt = $conn->prepare("SELECT challenge_name, solved_at FROM solves WHERE user_id = ? ORDER BY solved_at DESC");
$solves_stmt->bind_param("i", $user_id);
$solves_stmt->execute();
$solves_result = $solves_stmt->get_result();
$solves_stmt->close();

// Configure header
$page_title = "Operator Profile - CyberQuest";

$show_back_btn = false;
include 'header.php';
?>

    <div class="container" style="display: flex; gap: 30px; max-width: 1100px; margin: 50px auto; align-items: flex-start; padding: 0 20px;">
        
        <div class="terminal" style="flex: 1; margin: 0;">
            <div class="terminal-header">
                <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
                <span class="terminal-title">sys ~ whoami</span>
            </div>
            <div class="terminal-body" style="padding: 40px 30px; text-align: center;">
                
                <div style="width: 100px; height: 100px; background: rgba(0, 191, 255, 0.1); border: 2px solid var(--accent-blue); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    🕵️
                </div>

                <h2 style="color: #fff; margin: 0 0 5px 0; font-family: 'Fira Code', monospace; font-size: 2rem;">
                    <?php echo htmlspecialchars($user_data['username']); ?>
                </h2>
                <p style="color: var(--accent-green); margin-bottom: 30px; font-family: 'Fira Code', monospace;">[ Active Operative ]</p>
                
                <div style="display: flex; justify-content: center; gap: 20px;">
                    <div style="background: rgba(10, 10, 15, 0.8); padding: 15px 25px; border: 1px solid var(--border-color); border-radius: 4px;">
                        <div style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Total Score</div>
                        <div style="color: var(--accent-green); font-size: 1.8rem; font-weight: bold; font-family: 'Fira Code', monospace;"><?php echo $user_data['score']; ?></div>
                    </div>
                    
                    <div style="background: rgba(10, 10, 15, 0.8); padding: 15px 25px; border: 1px solid var(--border-color); border-radius: 4px;">
                        <div style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Global Rank</div>
                        <div style="color: var(--accent-blue); font-size: 1.8rem; font-weight: bold; font-family: 'Fira Code', monospace;">#<?php echo $global_rank; ?></div>
                    </div>
                </div>

            </div>
        </div>

        <div class="terminal" style="flex: 1; margin: 0; border-color: var(--accent-green);">
            <div class="terminal-header">
                <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
                <span class="terminal-title">sys ~ compromised_targets</span>
            </div>
            <div class="terminal-body" style="padding: 30px;">
                <h2 style="color: var(--accent-green); margin-top: 0; font-family: 'Fira Code', monospace;">Solve History</h2>
                
                <?php if ($solves_result->num_rows > 0): ?>
                    <ul style="list-style-type: none; padding: 0; margin: 0;">
                        <?php while ($solve = $solves_result->fetch_assoc()): ?>
                            <li style="padding: 15px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong style="color: #fff; font-family: 'Fira Code', monospace;"><?php echo htmlspecialchars($solve['challenge_name']); ?></strong>
                                    <div style="color: var(--text-muted); font-size: 0.85rem; margin-top: 5px;">
                                        Compromised: <?php echo date("M d, Y - H:i", strtotime($solve['solved_at'])); ?>
                                    </div>
                                </div>
                                <span style="color: var(--accent-green);">✅</span>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px 0; color: var(--text-muted);">
                        <div style="font-size: 2rem; margin-bottom: 10px;">📉</div>
                        No targets compromised yet.<br>
                        <a href="challenges.php" style="color: var(--accent-blue); text-decoration: none; margin-top: 15px; display: inline-block;">Browse Available Targets &rarr;</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div>

</body>
</html>