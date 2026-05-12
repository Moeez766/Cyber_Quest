<!-- <?php
// Initialize variables for feedback messages
$feedback_message = "";
$feedback_class = "";

// A simple array of correct flags for testing purposes.
// In your final version, you should fetch these from your database!
$correct_flags = [
    "sql" => "FLAG{DROP_TABLES}",
    "xss" => "FLAG{SCRIPT_KIDDIE}",
    "crypto" => "FLAG{JULIUS_WAS_HERE}",
    "osint" => "FLAG{VIEW_SOURCE_MASTER}",
    "stego" => "FLAG{HIDDEN_IN_PLAIN_SIGHT}"
];

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize the input to prevent XSS on the submission page itself
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));
    $challenge_category = $_POST['challenge'];

    // Check if the submitted flag matches the correct one for that category
    if (isset($correct_flags[$challenge_category]) && $submitted_flag === $correct_flags[$challenge_category]) {
        $feedback_message = "✅ Correct! Points have been awarded.";
        $feedback_class = "success";
        
        // TODO: Here is where you would write the SQL query to update the user's score on the leaderboard.
    } else {
        $feedback_message = "❌ Incorrect flag. Try again!";
        $feedback_class = "error";
    }
}
?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberQuest - Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; text-align: center; }
        .challenge-menu { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .challenge-link { display: block; padding: 15px; margin: 10px 0; background: #0056b3; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .challenge-link:hover { background: #004494; }
    </style>
</head>
<body>

    <div class="challenge-menu">
        <h2>CyberQuest Challenges</h2>
        <p>Select a challenge below. Find the vulnerability, extract the flag, and submit it on the challenge page to earn points!</p>
        
        <!-- Links to your individual challenge pages -->
        <a href="challenge_sqli.php" class="challenge-link">1. SQL Injection (Login Bypass)</a>
        <a href="challenge_xss.php" class="challenge-link">2. Cross-Site Scripting (XSS)</a>
        <a href="challenge_crypto.php" class="challenge-link">3. Cryptography</a>
        <a href="challenge_osint.php" class="challenge-link">4. OSINT Gathering</a>
        <a href="challenge_stego.php" class="challenge-link">5. Steganography</a>
    </div>

</body>
</html>