<?php
session_start();

// --- 1. DRY DATABASE CONNECTION ---
require_once 'db.php';

// THE BOUNCER
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- 2. FETCH ONLY ACTIVE TARGETS ---
$challenges_query = $conn->query("SELECT * FROM challenges WHERE is_active = 1 ORDER BY id ASC");

// Set up the header
$page_title = "Active Targets - CyberQuest";
$show_back_btn = false;
include 'header.php';
?>

    <main class="container challenges-main">
        
        <h1 class="page-title">
            <span class="blue">&gt;</span> Active Targets_
        </h1>
        <p class="page-subtitle">Select a vulnerability class below. Extract the flag and submit it on the target page.</p>

        <div class="target-grid">
            
            <?php 
            $file_map = [
                'sql_bypass' => 'challenge_sqli.php',
                'xss_rogue' => 'challenge_xss.php',
                'crypto_caesar' => 'challenge_crypto.php',
                'osint_employee' => 'challenge_osint.php',
                'stego_strings' => 'challenge_stego.php'
            ];

            if ($challenges_query && $challenges_query->num_rows > 0): 
                while ($chal = $challenges_query->fetch_assoc()): 
                    
                    // Assign pure CSS classes instead of hardcoded colors
                    $diff_class = 'diff-easy'; 
                    if ($chal['difficulty'] === 'MEDIUM') $diff_class = 'diff-medium'; 
                    if ($chal['difficulty'] === 'HARD') $diff_class = 'diff-hard'; 
                    
                    $target_file = isset($file_map[$chal['internal_name']]) ? $file_map[$chal['internal_name']] : '#';
            ?>
                <div class="challenge-card">
                    <div class="card-header-row">
                        <h2 class="card-title">
                            <?php echo htmlspecialchars($chal['display_name']); ?>
                        </h2>
                        
                        <span class="diff-badge <?php echo $diff_class; ?>">
                            <?php echo htmlspecialchars($chal['difficulty']); ?>
                        </span>
                    </div>

                    <div class="card-meta">
                        CATEGORY: <span class="meta-value"><?php echo htmlspecialchars($chal['category']); ?></span><br>
                        REWARD: <span class="meta-reward"><?php echo $chal['points']; ?> PTS</span>
                    </div>

                    <a href="<?php echo $target_file; ?>" class="btn btn-outline btn-block">
                        Initiate Breach
                    </a>
                </div>

            <?php 
                endwhile; 
            else: 
            ?>
                <div class="lockdown-box">
                    <h3 class="lockdown-title">NETWORK LOCKDOWN</h3>
                    <p class="lockdown-text">The Grid Admin has temporarily taken all targets offline. Please stand by.</p>
                </div>
            <?php endif; ?>

        </div>
    </main>

</body>
</html>