<?php
session_start();

$show_back_btn = false;

// --- 1. DATABASE CONNECTION ---
$host = "localhost";
$db_user = "root";
$db_pass = ""; 
$db_name = "cyberquest"; 

try {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);
} catch (Exception $e) {
    die("Database connection failed.");
}

// --- 2. FETCH LIVE STATS ---
// Total Hackers
$res_users = $conn->query("SELECT COUNT(*) as total FROM users");
$stat_hackers = $res_users->fetch_assoc()['total'];

// Total Challenges (Hardcoded for now as 5, or query your challenges table if you have one)
$stat_challenges = 5; 

// Total Flags Captured (Count every row in the solves table)
$res_solves = $conn->query("SELECT COUNT(*) as total FROM solves");
$stat_flags = $res_solves->fetch_assoc()['total'];

$stat_categories = 5;

// Set title for the header.php
$page_title = "Mission Hub - CyberQuest";
include 'header.php';
?>


    <main class="hero">
        <h1 class="hero-title">
            <span class="blue">&gt;</span> Cyber<span class="blue">Q</span>uest<span class="blinking-cursor">_</span>
        </h1>
        
        <p class="hero-subtitle">
            <span>Build</span> challenges. <span>Break</span> systems. <span>Learn</span> security.
        </p>

        <div class="hero-buttons">
            <button class="btn btn-primary" onclick="window.location.href='challenges.php'">View Challenges</button>
            <button class="btn btn-outline" onclick="window.location.href='leaderboard.php'">Leaderboard</button>
        </div>

        <div class="terminal">
            <div class="terminal-header">
                <div class="dot red"></div>
                <div class="dot yellow"></div>
                <div class="dot green"></div>
                <span class="terminal-title">cyberquest ~ terminal</span>
            </div>
            <div class="terminal-body">
                <span class="prompt">$</span> <span class="cmd">./cyberquest --start</span><br>
                Loading challenge environment...<br>
                <span class="success">✓ 5 categories loaded: SQLi, XSS, Crypto, OSINT, Stego</span><br>
                Ready. Good luck, hacker.<br>
                <span class="prompt">$</span> <span class="blinking-cursor" style="background-color: var(--accent-blue); color: var(--accent-blue);">█</span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number"><?php echo $stat_challenges; ?></span>
                <span class="stat-label">Challenges</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $stat_hackers; ?></span>
                <span class="stat-label">Hackers</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $stat_flags; ?></span>
                <span class="stat-label">Flags Captured</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $stat_categories; ?></span>
                <span class="stat-label">Categories</span>
            </div>
        </div>
    </main>

</body>
</html>