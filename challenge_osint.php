<?php
$flag_message = "";
$correct_osint_flag = "FLAG{VIEW_SOURCE_MASTER}";

// Handle Flag Submission (Right Side)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['flag_submit'])) {
    $submitted_flag = htmlspecialchars(trim($_POST['flag']));

    if ($submitted_flag === $correct_osint_flag) {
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
    <title>OSINT Challenge</title>
    <style>
        /* Consistent UI Styling */
        body { font-family: Arial, sans-serif; background: #222; color: #fff; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; display: flex; gap: 20px; flex-wrap: wrap; }
        .box { background: #333; padding: 20px; border: 1px solid #555; border-radius: 8px; flex: 1; min-width: 300px; }
        .hack-box { border-color: #0f0; background: #fff; color: #333; } /* Making it look like a normal public page */
        h2 { margin-top: 0; color: #0f0; }
        .hack-box h2 { color: #0056b3; } /* Corporate styling for the target */
        input { width: 100%; margin: 10px 0; padding: 10px; box-sizing: border-box; background: #111; color: #0f0; border: 1px solid #555; }
        button { background: #0f0; color: #000; padding: 10px; width: 100%; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #0c0; }
        .success-box { color: #fff; background: green; padding: 10px; margin-top: 15px; border-radius: 4px; }
        .error-box { color: #fff; background: darkred; padding: 10px; margin-top: 15px; border-radius: 4px; }
        .nav-link { color: #aaa; text-decoration: none; display: block; margin-bottom: 20px; }
        .nav-link:hover { color: #fff; }
        
        /* Corporate profile styles */
        .profile { border-bottom: 1px solid #ccc; padding-bottom: 15px; margin-bottom: 15px; }
        .profile strong { display: block; font-size: 1.2em; }
        .profile em { color: #666; }
    </style>
</head>
<body>

<a href="index.php" class="nav-link">&larr; Back to Challenges</a>

<div class="container">
    
    <!-- LEFT SIDE: The Public-Looking Target -->
    <!-- Notice we changed the background to white to make it look like a standard company page -->
    <div class="box hack-box">
        <h2>About Our Company</h2>
        <p>Welcome to the public directory of our executive team.</p>
        
        <div class="profile">
            <strong>Alice Chen</strong>
            <em>Chief Executive Officer</em>
            <p>Alice has over 20 years of experience in leading tech startups to global success.</p>
        </div>

        <div class="profile">
            <strong>Bob Smith</strong>
            <em>Lead Systems Administrator</em>
            <p>Bob handles our server infrastructure and security. He is currently migrating our internal systems.</p>
            
            <!-- THE VULNERABILITY IS HIDDEN HERE -->
            <!-- Developers often leave notes for themselves in HTML comments, forgetting that anyone can read them! -->
            <!-- TODO (Bob): Remove this temporary admin backup code before we go live! FLAG{VIEW_SOURCE_MASTER} -->
        </div>

    </div>

    <!-- RIGHT SIDE: The Flag Submission -->
    <div class="box">
        <h2 style="color: #fff;">Submit Flag</h2>
        <p>Information is hidden somewhere on this page. Can you dig it up?</p>
        
        <!-- Submission Form -->
        <form method="POST" action="challenge_osint.php">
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