<?php
$flag_message = "";
$correct_crypto_flag = "FLAG{JULIUS_WAS_HERE}";

// Handle Flag Submission (Right Side)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['flag_submit'])) {
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));

    // Convert to uppercase to be forgiving if they submit lowercase
    if (strtoupper($submitted_flag) === $correct_crypto_flag) {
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
    <title>Cryptography Challenge</title>
    <style>
        /* Consistent styling */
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
        
        /* Specific to Crypto */
        .ciphertext { background: #111; padding: 15px; font-family: monospace; font-size: 1.2em; color: yellow; border-left: 4px solid #0f0; word-wrap: break-word; }
        .hint { color: #888; font-style: italic; margin-top: 20px; font-size: 0.9em; }
    </style>
</head>
<body>

<a href="index.php" class="nav-link">&larr; Back to Challenges</a>

<div class="container">
    
    <!-- LEFT SIDE: The Puzzle -->
    <div class="box hack-box">
        <h2>Secure Comm Intercept</h2>
        <p>We intercepted a message from a rogue Roman general. It seems to be encoded. Can you decrypt the ciphertext and find the flag?</p>
        
        <div class="ciphertext">
            IODJ{MXOLXV_ZDV_KHUH}
        </div>
        
        <div class="hint">
            Intelligence suggests the general always preferred to shift his troops forward by exactly 3 positions.
        </div>
    </div>

    <!-- RIGHT SIDE: The Flag Submission -->
    <div class="box">
        <h2 style="color: #fff;">Submit Flag</h2>
        <p>Did you decrypt the message? Submit the flag here.</p>
        
        <!-- Submission Form -->
        <form method="POST" action="challenge_crypto.php">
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