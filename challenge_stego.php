<?php
$flag_message = "";
$correct_stego_flag = "FLAG{HIDDEN_IN_PLAIN_SIGHT}";

// Handle Flag Submission (Right Side)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['flag_submit'])) {
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));

    if ($submitted_flag === $correct_stego_flag) {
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
    <title>Steganography Challenge</title>
    <style>
        /* Consistent UI Styling */
        body { font-family: Arial, sans-serif; background: #222; color: #fff; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; display: flex; gap: 20px; flex-wrap: wrap; }
        .box { background: #333; padding: 20px; border: 1px solid #555; border-radius: 8px; flex: 1; min-width: 300px; }
        .hack-box { border-color: #0f0; text-align: center; } 
        h2 { margin-top: 0; color: #0f0; }
        input { width: 100%; margin: 10px 0; padding: 10px; box-sizing: border-box; background: #111; color: #0f0; border: 1px solid #555; }
        button, .download-btn { background: #0f0; color: #000; padding: 10px; width: 100%; border: none; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; box-sizing: border-box; }
        button:hover, .download-btn:hover { background: #0c0; }
        .success-box { color: #fff; background: green; padding: 10px; margin-top: 15px; border-radius: 4px; }
        .error-box { color: #fff; background: darkred; padding: 10px; margin-top: 15px; border-radius: 4px; }
        .nav-link { color: #aaa; text-decoration: none; display: block; margin-bottom: 20px; }
        .nav-link:hover { color: #fff; }
        
        /* Stego specific */
        .preview-image { max-width: 100%; height: auto; border: 2px solid #555; border-radius: 4px; margin: 15px 0; }
    </style>
</head>
<body>

<a href="index.php" class="nav-link">&larr; Back to Challenges</a>

<div class="container">
    
    <!-- LEFT SIDE: The Downloadable Asset -->
    <div class="box hack-box">
        <h2>Data Intercept</h2>
        <p>We caught a hacker transmitting this image file. We suspect there is secret data hidden inside it, but it looks completely normal.</p>
        
        <!-- Displaying the image (Make sure secret.jpg is in the same folder!) -->
        <img src="secret.jpg" alt="Suspicious Image" class="preview-image">
        
        <!-- Download link -->
        <a href="secret.jpg" download="secret_intercept.jpg" class="download-btn">⬇️ Download Image File</a>
        
        <p style="color: #888; font-size: 0.9em; margin-top: 20px; text-align: left;">
            <em>Hint: Sometimes you just need to pull a few strings to get what you want...</em>
        </p>
    </div>

    <!-- RIGHT SIDE: The Flag Submission -->
    <div class="box">
        <h2 style="color: #fff;">Submit Flag</h2>
        <p>Did you extract the hidden message? Submit it here.</p>
        
        <!-- Submission Form -->
        <form method="POST" action="challenge_stego.php">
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