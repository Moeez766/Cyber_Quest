 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberQuest - Mission Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 
 <nav class="navbar">
        <div class="nav-logo">
            <img src="pic/logo-icon.png" alt="Icon" style="width: 20px; vertical-align: middle; margin-right: 5px;">
           <a href="index.php">Cyber<span class="blue">Quest</span></a>
        </div>
        <div class="nav-links">
    <?php 
        // Get the current filename
        $current_page = basename($_SERVER['PHP_SELF']); 
        
        // --- ROLE CHECK FOR THE NAVBAR ---
        $is_admin = false;
        if(isset($_SESSION['user_id'])) {
            require_once 'db.php';
            $role_check = $conn->prepare("SELECT role FROM users WHERE id = ?");
            $role_check->bind_param("i", $_SESSION['user_id']);
            $role_check->execute();
            $user_role = $role_check->get_result()->fetch_assoc()['role'];
            if ($user_role === 'admin') {
                $is_admin = true;
            }
        }
    ?>

    <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
    <a href="challenges.php" class="<?php echo ($current_page == 'challenges.php' || strpos($current_page, 'challenge_') !== false) ? 'active' : ''; ?>">Challenges</a>
    <a href="leaderboard.php" class="<?php echo ($current_page == 'leaderboard.php') ? 'active' : ''; ?>">Leaderboard</a>

    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="community.php" class="<?php echo ($current_page == 'community.php') ? 'active' : ''; ?>">Comms</a>
        <a href="stats.php" class="<?php echo ($current_page == 'stats.php') ? 'active' : ''; ?>">Stats</a>
        <a href="profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
        
        <?php if($is_admin): ?>
            <a href="admin.php" class="admin <?php echo ($current_page == 'admin.php') ? 'active' : ''; ?>">Admin</a>
        <?php endif; ?>

        <a href="logout.php" class="logout">Logout</a>
    <?php else: ?>
        <a href="login.php" class="logout">Login</a>
    <?php endif; ?>
</div>
    </nav>

    <?php if ($show_back_btn): ?>
    <div style="max-width: 1100px; margin: 30px auto 0; padding: 0 20px;">
        <a href="challenges.php" class="btn btn-outline" style="display: inline-block; font-family: 'Fira Code', monospace; font-size: 0.85rem; padding: 8px 15px; text-transform: uppercase;">
            &lt;&lt; Abort Engagement (Back to Hub)
        </a>
    </div>
    <?php endif; ?>