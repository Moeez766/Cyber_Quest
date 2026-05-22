<?php
session_start();
require_once 'db.php';

// --- 1. THE ROOT ACCESS BOUNCER ---
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$admin_check = $conn->prepare("SELECT role FROM users WHERE id = ?");
$admin_check->bind_param("i", $_SESSION['user_id']);
$admin_check->execute();
$admin_role = $admin_check->get_result()->fetch_assoc()['role'];

if ($admin_role !== 'admin') {
    die("
        <!DOCTYPE html><html><head><title>Access Denied</title><link rel='stylesheet' href='style.css'></head>
        <body class='error-body'><div class='error-box'><h1>ERROR 403</h1><p>ACCESS DENIED. INCIDENT LOGGED.</p><a href='index.php' class='error-link'>&lt;&lt; Return to Hub</a></div></body></html>
    ");
}

// --- 2. COMMAND PROCESSING ---
$system_message = "";

// A. Delete User
if (isset($_POST['delete_user'])) {
    $target_id = (int)$_POST['target_id'];
    if ($target_id !== $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id = $target_id");
        $conn->query("DELETE FROM solves WHERE user_id = $target_id");
        $conn->query("DELETE FROM hint_unlocks WHERE user_id = $target_id");
        $system_message = "<div class='alert-success'>Operative footprint successfully erased.</div>";
    } else {
        $system_message = "<div class='alert-error'>Action Aborted: Cannot terminate root access.</div>";
    }
}

// B. Force Password Reset
if (isset($_POST['update_password'])) {
    $target_id = (int)$_POST['target_id'];
    $new_password = trim($_POST['new_password']);
    
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update_pass->bind_param("si", $hashed_password, $target_id);
        $update_pass->execute();
        $system_message = "<div class='alert-success'>Target password successfully overridden.</div>";
    }
}

// C. Toggle Challenge Status (Active/Offline)
if (isset($_POST['toggle_challenge'])) {
    $target_id = (int)$_POST['challenge_id'];
    $conn->query("UPDATE challenges SET is_active = NOT is_active WHERE id = $target_id");
    $system_message = "<div class='alert-success'>Target grid status updated.</div>";
}

// D. Edit Challenge (Points/Difficulty)
if (isset($_POST['edit_challenge'])) {
    $target_id = (int)$_POST['challenge_id'];
    $new_points = (int)$_POST['new_points'];
    $new_diff = $_POST['new_difficulty'];
    
    $update_chal = $conn->prepare("UPDATE challenges SET points = ?, difficulty = ? WHERE id = ?");
    $update_chal->bind_param("isi", $new_points, $new_diff, $target_id);
    $update_chal->execute();
    $system_message = "<div class='alert-success'>Target parameters updated successfully.</div>";
}

// --- 3. FETCH NETWORK DATA ---
$all_users = $conn->query("SELECT id, username, score, role, created_at FROM users ORDER BY score DESC");
$all_challenges = $conn->query("SELECT * FROM challenges ORDER BY id ASC");

$page_title = "Command Center - CyberQuest";
$show_back_btn = false;
include 'header.php';
?>

<main class="container" style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    
    <h1 class="admin-title text-danger"><span class="text-white">&gt;</span> Root_Access_</h1>
    <p style="color: var(--text-muted); margin-bottom: 30px;">Total network oversight and target management.</p>

    <?php echo $system_message; ?>

    <div class="terminal admin-terminal" style="border-color: var(--accent-blue); margin-bottom: 40px;">
        <div class="terminal-header">
            <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
            <span class="terminal-title">sys ~ target_grid_operations</span>
        </div>
        <div class="terminal-body" style="padding: 20px; overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Target Name</th>
                        <th>Status</th>
                        <th>Difficulty</th>
                        <th>Points</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($chal = $all_challenges->fetch_assoc()): ?>
                    <tr>
                        <td style="color: var(--text-muted);">#<?php echo $chal['id']; ?></td>
                        <td style="color: #fff; font-weight: bold;"><?php echo htmlspecialchars($chal['display_name']); ?></td>
                        
                        <td>
                            <form method="POST" style="margin: 0;">
                                <input type="hidden" name="challenge_id" value="<?php echo $chal['id']; ?>">
                                <button type="submit" name="toggle_challenge" style="background:none; border:none; cursor:pointer; padding:0;">
                                    <?php if($chal['is_active']): ?>
                                        <span class="badge-active">ACTIVE</span>
                                    <?php else: ?>
                                        <span class="badge-offline">OFFLINE</span>
                                    <?php endif; ?>
                                </button>
                            </form>
                        </td>

                        <td colspan="3">
                            <form method="POST" style="margin: 0; display: flex; gap: 10px; justify-content: flex-end; align-items: center;">
                                <input type="hidden" name="challenge_id" value="<?php echo $chal['id']; ?>">
                                
                                <select name="new_difficulty" class="admin-select">
                                    <option value="EASY" <?php echo ($chal['difficulty'] == 'EASY') ? 'selected' : ''; ?>>EASY</option>
                                    <option value="MEDIUM" <?php echo ($chal['difficulty'] == 'MEDIUM') ? 'selected' : ''; ?>>MEDIUM</option>
                                    <option value="HARD" <?php echo ($chal['difficulty'] == 'HARD') ? 'selected' : ''; ?>>HARD</option>
                                </select>
                                
                                <input type="number" name="new_points" value="<?php echo $chal['points']; ?>" class="admin-input" style="width: 80px;">
                                <button type="submit" name="edit_challenge" class="btn-update">Save</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="terminal admin-terminal">
        <div class="terminal-header">
            <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
            <span class="terminal-title">sys ~ operative_registry</span>
        </div>
        <div class="terminal-body" style="padding: 20px; overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Alias</th>
                        <th>Clearance</th>
                        <th>Score</th>
                        <th>Override Password</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while($user = $all_users->fetch_assoc()): 
                        $role_class = ($user['role'] == 'admin') ? 'role-admin' : 'text-white';
                        $clearance_class = ($user['role'] == 'admin') ? 'role-admin' : 'role-user';
                    ?>
                    <tr>
                        <td class="<?php echo $role_class; ?>"><?php echo htmlspecialchars($user['username']); ?></td>
                        <td class="<?php echo $clearance_class; ?>">[<?php echo strtoupper($user['role']); ?>]</td>
                        <td style="color: var(--accent-green);"><?php echo $user['score']; ?> pts</td>
                        
                        <td>
                            <form method="POST" style="margin: 0; display: flex; gap: 5px;">
                                <input type="hidden" name="target_id" value="<?php echo $user['id']; ?>">
                                <input type="text" name="new_password" placeholder="New pass..." class="admin-input" required>
                                <button type="submit" name="update_password" class="btn-update">Set</button>
                            </form>
                        </td>
                        
                        <td style="text-align: right;">
                            <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                <form method="POST" style="margin: 0;" onsubmit="return confirm('WARNING: Erase this operative?');">
                                    <input type="hidden" name="target_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user" class="btn-danger">Terminate</button>
                                </form>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 0.8rem;">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>
</body>
</html>