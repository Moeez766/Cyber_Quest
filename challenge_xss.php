<?php
// Disable legacy browser XSS filters (just in case you are testing on an older browser)
header("X-XSS-Protection: 0");

$flag_message = "";
$correct_xss_flag = "FLAG{ALERTS_ARE_ANNOYING}";

// Handle Flag Submission (Right Side)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['flag_submit'])) {
    // We sanitize the FLAG submission so they can't hack the right side of the page!
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));

    if ($submitted_flag === $correct_xss_flag) {
        $flag_message = "<div class='success-box'>✅ Correct! Points have been awarded to your profile.</div>";
        // TODO: Update user score in database
    } else {
        $flag_message = "<div class='error-box'>❌ Incorrect flag. Keep trying!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>XSS Challenge</title>
    <style>
        /* Same styling as your SQLi page */
        body { font-family: Arial, sans-serif; background: #222; color: #fff; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; display: flex; gap: 20px; flex-wrap: wrap; }
        .box { background: #333; padding: 20px; border: 1px solid #555; border-radius: 8px; flex: 1; min-width: 300px; }
        .hack-box { border-color: #0f0; }
        h2 { margin-top: 0; color: #0f0; }
        input { width: 100%; margin: 10px 0; padding: 10px; box-sizing: border-box; background: #111; color: #0f0; border: 1px solid #555; }
        button { background: #0f0; color: #000; padding: 10px; width: 100%; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #0c0; }
        .success-box { color: #fff; background: green; padding: 10px; margin-top: 15px; border-radius: 4px; }
        .error-box { color: #fff; background: darkred; padding: 10px; margin-top: 15px; border-radius: 4px; }
        .nav-link { color: #aaa; text-decoration: none; display: block; margin-bottom: 20px; }
        .nav-link:hover { color: #fff; }
        .search-results { margin-top: 20px; padding: 10px; background: #111; border-left: 4px solid #0f0; }
    </style>
</head>
<body>

<a href="index.php" class="nav-link">&larr; Back to Challenges</a>

<div class="container">
    
    <!-- LEFT SIDE: The Vulnerable Target -->
    <div class="box hack-box">
        <h2>User Search Target</h2>
        <p>This search bar is vulnerable to Cross-Site Scripting (XSS). Can you execute a script to reveal the hidden flag variable?</p>
        
        <!-- We hide the flag inside a JavaScript variable on the page -->
        <script>
            // The goal is for the player to execute an alert() that prints this variable.
            const hidden_system_flag = "<?php echo $correct_xss_flag; ?>";
        </script>

        <!-- Target Form (Notice we use GET for search forms) -->
        <form method="GET" action="">
            <label>Search for a user:</label>
            <input type="text" name="search_query" placeholder="Enter username..." required>
            <button type="submit">Search</button>
        </form>
        
        <!-- THE VULNERABILITY -->
        <?php
        // We check if a search query was submitted via the URL (?search_query=...)
        if (isset($_GET['search_query'])) {
            $search_term = $_GET['search_query'];
            
            echo "<div class='search-results'>";
            // DANGER! We are echoing the user input without using htmlspecialchars().
            // This allows HTML and JavaScript to be injected directly into the page.
            echo "Results for: " . $search_term;
            echo "</div>";
            
            echo "<p style='color: #aaa; font-size: 0.9em;'>No users found matching that query.</p>";
        }
        ?>
    </div>

    <!-- RIGHT SIDE: The Flag Submission -->
    <div class="box">
        <h2 style="color: #fff;">Submit Flag</h2>
        <p>Did you find the flag? Submit it here to claim your points.</p>
        
        <!-- Submission Form -->
        <form method="POST" action="challenge_xss.php">
            <label>Found Flag:</label>
            <input type="text" name="flag" placeholder="FLAG{...}" required>
            <button type="submit" name="flag_submit" style="background: #0056b3; color: white;">Submit Flag</button>
        </form>
        
        <!-- Display Submission Results -->
        <?php echo $flag_message; ?>
    </div>

</div>

</body>
</html>