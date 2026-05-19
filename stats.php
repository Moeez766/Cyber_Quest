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

// --- 2. AGGREGATE GLOBAL DATA ---
// Total Operatives
$res_users = $conn->query("SELECT COUNT(*) as total FROM users");
$total_users = $res_users->fetch_assoc()['total'];

// Total Compromised Targets (Solves)
$res_solves = $conn->query("SELECT COUNT(*) as total FROM solves");
$total_solves = $res_solves->fetch_assoc()['total'];

// --- 3. CHALLENGE DIFFICULTY ANALYTICS ---
// We calculate how many unique users solved each specific challenge
$challenge_stats = $conn->query("
    SELECT challenge_name, COUNT(user_id) as solve_count 
    FROM solves 
    GROUP BY challenge_name 
    ORDER BY solve_count DESC
");

$page_title = "Global Analytics - CyberQuest";

$show_back_btn = false;
include 'header.php';
?>

<main class="container" style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
    
    <h1 style="font-family: 'Fira Code', monospace; font-size: 2.5rem; margin-bottom: 10px;">
        <span class="blue">&gt;</span> Network_Stats_
    </h1>
    <p style="color: var(--text-muted); margin-bottom: 40px;">Real-time telemetry from the CyberQuest grid.</p>

    <div class="stats-grid" style="margin-bottom: 50px;">
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_users; ?></span>
            <span class="stat-label">Registered Operatives</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_solves; ?></span>
            <span class="stat-label">Successful Breaches</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">
                <?php echo ($total_users > 0) ? round($total_solves / $total_users, 1) : 0; ?>
            </span>
            <span class="stat-label">Avg Breaches / User</span>
        </div>
    </div>

    <div class="terminal" style="border-color: var(--accent-blue);">
        <div class="terminal-header">
            <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
            <span class="terminal-title">analytics ~ target_distribution</span>
        </div>
        <div class="terminal-body" style="padding: 30px;">
            <h3 style="color: #fff; margin-top: 0; font-family: 'Fira Code', monospace;">Target Compromise Rate</h3>
            
            <?php if ($challenge_stats->num_rows > 0): ?>
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-family: 'Fira Code', monospace;">
                    <thead>
                        <tr style="text-align: left; color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                            <th style="padding: 10px;">Target Name</th>
                            <th style="padding: 10px;">Solves</th>
                            <th style="padding: 10px;">Success Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $challenge_stats->fetch_assoc()): 
                            $percentage = ($total_users > 0) ? round(($row['solve_count'] / $total_users) * 100) : 0;
                        ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <td style="padding: 15px; color: var(--accent-blue);"><?php echo htmlspecialchars($row['challenge_name']); ?></td>
                            <td style="padding: 15px; color: #fff;"><?php echo $row['solve_count']; ?></td>
                            <td style="padding: 15px;">
                                <div style="width: 100px; background: #1a1a2e; height: 10px; border-radius: 5px; display: inline-block; margin-right: 10px; overflow: hidden;">
                                    <div style="width: <?php echo $percentage; ?>%; background: var(--accent-green); height: 100%;"></div>
                                </div>
                                <span style="color: var(--text-muted); font-size: 0.85rem;"><?php echo $percentage; ?>%</span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: var(--text-muted); text-align: center; padding: 30px;">No forensic data available. Waiting for first breach...</p>
            <?php endif; ?>
        </div>
    </div>
</main>

</body>
</html>