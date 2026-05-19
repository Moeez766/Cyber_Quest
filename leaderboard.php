<?php
session_start();

$show_back_btn = false;
// --- 1. DATABASE CONNECTION ---
// Make sure your $conn connection is established here!
$host = "localhost";
$db_user = "root";
$db_pass = ""; 
$db_name = "cyberquest"; 

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);
} catch (Exception $e) {
    die("Database connection failed.");
}

// Fetch all users, ordered by score from highest to lowest
$query = "SELECT username, score FROM users WHERE score > 0 ORDER BY score DESC, id ASC";
$result = $conn->query($query);

// Set the page title for the header
$page_title = "Leaderboard - CyberQuest";
include 'header.php'; 
?>

    <main class="container" style="max-width: 800px; margin-top: 40px; text-align: left; width: 100%;">
        
        <h1 style="font-family: 'Fira Code', monospace; font-size: 2.5rem; margin-bottom: 10px;">
            <span class="blue">&gt;</span> Hall of Fame_
        </h1>
        <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 1.1rem;">
            Global rankings of all active operatives.
        </p>

        <div class="table-container">
            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">Rank</th>
                        <th style="width: 60%;">Hacker Alias</th>
                        <th style="width: 25%;">Total Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result && $result->num_rows > 0) {
                        $rank = 1;
                        while ($row = $result->fetch_assoc()) {
                            // Assign special classes for the top 3 spots
                            $rank_class = "";
                            if ($rank == 1) $rank_class = "rank-1";
                            elseif ($rank == 2) $rank_class = "rank-2";
                            elseif ($rank == 3) $rank_class = "rank-3";

                            // SECURE CHECK: Only try to highlight if a session exists
                            $is_current_user = "";
                            if (isset($_SESSION['username']) && $row['username'] === $_SESSION['username']) {
                                $is_current_user = "current-user-row";
                            }

                            echo "<tr class='{$is_current_user}'>";
                            echo "  <td class='{$rank_class}'>#" . $rank . "</td>";
                            echo "  <td class='hacker-name'>" . htmlspecialchars($row['username']) . "</td>";
                            echo "  <td class='score-col'>" . htmlspecialchars($row['score']) . " pts</td>";
                            echo "</tr>";
                            
                            $rank++;
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align: center; color: var(--text-muted);'>No scores recorded yet. Be the first!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>