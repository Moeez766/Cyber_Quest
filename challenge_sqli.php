<?php
// --- 1. Database Connection for the Vulnerable Login ---
$host = "localhost";
$db_user = "root";
$db_pass = ""; 
$db_name = "cyberquest"; 

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Variables to hold messages for the UI
$login_message = "";
$flag_message = "";
$correct_sqli_flag = "FLAG{DROP_TABLES_LIKE_ITS_HOT}";

// --- 2. Check which form was submitted ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // A. Did they click the "Login" button? (Vulnerability Testing)
    if (isset($_POST['login_submit'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        try{
        // THE VULNERABLE QUERY
        $query = "SELECT * FROM challenge_sqli_users WHERE username = '$username' AND password = '$password'";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $login_message = "<div class='success-box'>Access Granted! Your flag is: <strong>" . $correct_sqli_flag . "</strong></div>";
        } else {
            $login_message = "<div class='error-box'>Access Denied. Invalid credentials.</div>";
        }
        }catch (mysqli_sql_exception $e) {
            // CATCH the error if the SQL syntax is broken (e.g. missing space after --)
            // Instead of breaking the page, we show a controlled error message!
            
            $login_message = "<div class='error-box' style='background: #550000; border-color: red;'>
                                ⚠️ <strong>Database Error!</strong><br>
                                Your query caused a syntax error in the database. Close your strings properly and check your comments!
                              </div>";
        }
    }

    // B. Did they click the "Submit Flag" button? (Scoring)
    if (isset($_POST['flag_submit'])) {
        $submitted_flag = htmlspecialchars(trim($_POST['flag']));

        if ($submitted_flag === $correct_sqli_flag) {
            $flag_message = "<div class='success-box'>✅ Correct! Points have been awarded to your profile.</div>";
            // TODO: Here you write the query to update the user's score in your REAL users table
        } else {
            $flag_message = "<div class='error-box'>❌ Incorrect flag. Keep trying!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SQLi Challenge</title>
    <style>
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
    </style>
</head>
<body>

<a href="index.php" class="nav-link">&larr; Back to Challenges</a>

<div class="container">
    
    <!-- LEFT SIDE: The Vulnerable Target -->
    <div class="box hack-box">
        <h2>Admin Portal Target</h2>
        <p>Bypass this login form to reveal the flag.</p>
        
        <!-- Target Form (Notice name="login_submit") -->
        <form method="POST" action="">
            <label>Username:</label>
            <input type="text" name="username" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <button type="submit" name="login_submit">Attempt Login</button>
        </form>
        
        <!-- Display Login Results -->
        <?php echo $login_message; ?>
    </div>

    <!-- RIGHT SIDE: The Flag Submission -->
    <div class="box">
        <h2 style="color: #fff;">Submit Flag</h2>
        <p>Did you find the flag? Submit it here to claim your points.</p>
        
        <!-- Submission Form (Notice name="flag_submit") -->
        <form method="POST" action="">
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